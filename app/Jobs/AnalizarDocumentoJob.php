<?php
namespace App\Jobs;

use App\Models\{Analisis, Estado};
use App\Services\{OllamaService, TextExtractorService};
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AnalizarDocumentoJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 600;
    public $tries = 1;

    public function __construct(public int $analisisId) {}

    private function estado(string $n): int
    {
        return Estado::where('ambito', 'analisis')->where('nombre_estado', $n)->value('id');
    }

    public function handle(OllamaService $ollama, TextExtractorService $extractor): void
    {
        $a = Analisis::find($this->analisisId);
        if (!$a) return;

        try {
            $a->update(['estado_id' => $this->estado('Procesando')]);
            $a->load(['tipo', 'version.documento']);

            $v = $a->version;
            if (!$v->texto_extraido) {
                [$texto, $metodo] = $extractor->extraer($v);
                $v->update(['texto_extraido' => $texto, 'metodo_extraccion' => $metodo]);
            }
            $r = $ollama->analizar($a->tipo->prompt_base ?: OllamaService::prompt($a->tipo->codigo), $v->texto_extraido);

            $a->update(['estado_id' => $this->estado('Completado'), 'resultado' => $r['resultado'],
                'tokens_entrada' => $r['tokens_entrada'], 'tokens_salida' => $r['tokens_salida'], 'duracion_ms' => $r['duracion_ms']]);
            $v->documento->update(['estado_id' => Estado::where('ambito', 'documento')->where('nombre_estado', 'Analizado')->value('id')]);
        } catch (\Throwable $e) {
            $a->update(['estado_id' => $this->estado('Error'), 'error' => $e->getMessage()]);
        }
    }
}
