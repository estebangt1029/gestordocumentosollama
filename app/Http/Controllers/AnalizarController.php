<?php
namespace App\Http\Controllers;

use App\Jobs\AnalizarDocumentoJob;
use App\Models\{Analisis, Documento, Estado};
use Illuminate\Http\Request;

class AnalizarController extends Controller
{
    public function __invoke(Request $r, Documento $documento)
    {
        $r->validate(['tipo_id' => 'required|exists:tipos_analisis,id']);
        $version = $documento->versiones()->first();
        abort_unless($version, 404);

        $enCurso = Analisis::where('documento_version_id', $version->id)->where('tipo_analisis_id', $r->tipo_id)
            ->whereHas('estado', fn($q) => $q->whereIn('nombre_estado', ['Pendiente', 'Procesando']))->exists();
        if ($enCurso) return back()->with('ok', 'Ya hay un análisis de este tipo en proceso.');

        $n = Analisis::where('documento_version_id', $version->id)->where('tipo_analisis_id', $r->tipo_id)->max('version_analisis') + 1;
        $a = Analisis::create([
            'documento_version_id' => $version->id, 'tipo_analisis_id' => $r->tipo_id, 'version_analisis' => $n,
            'estado_id' => Estado::where('ambito', 'analisis')->where('nombre_estado', 'Pendiente')->value('id'),
            'modelo' => config('services.ollama.model'), 'solicitado_por' => $r->user()->id,
        ]);
        AnalizarDocumentoJob::dispatch($a->id);
        if (class_exists(\App\Models\Auditoria::class)) \App\Models\Auditoria::registrar('analizar', 'documentos', $documento->id);

        return back()->with('ok', 'Análisis en cola. La página se actualizará sola.');
    }
}
