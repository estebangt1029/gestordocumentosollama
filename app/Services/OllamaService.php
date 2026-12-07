<?php
namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class OllamaService
{
    const MAX_CARACTERES = 20000;   // ~5.500 tokens; el resto del documento se descarta

    public function analizar(string $instrucciones, string $texto): array
    {
        $inicio = microtime(true);
        try {
            $r = Http::timeout((int) config('services.ollama.timeout', 300))
                ->post(rtrim(config('services.ollama.url'), '/') . '/api/chat', [
                    'model' => config('services.ollama.model'),
                    'stream' => false,
                    'format' => 'json',
                    'options' => ['temperature' => 0.2, 'num_ctx' => 8192],
                    'messages' => [
                        ['role' => 'system', 'content' => $instrucciones],
                        ['role' => 'user', 'content' => "DOCUMENTO:\n\n" . mb_substr($texto, 0, self::MAX_CARACTERES)],
                    ],
                ])->throw()->json();
        } catch (ConnectionException $e) {
            throw new \RuntimeException('No se pudo conectar con Ollama. Verifica que la aplicación esté abierta.');
        }

        $json = json_decode($r['message']['content'] ?? '', true);
        if (!is_array($json)) throw new \RuntimeException('La IA no devolvió un JSON válido. Intenta de nuevo.');

        return ['resultado' => $json, 'tokens_entrada' => $r['prompt_eval_count'] ?? null,
                'tokens_salida' => $r['eval_count'] ?? null, 'duracion_ms' => (int) ((microtime(true) - $inicio) * 1000)];
    }

    public static function prompt(string $codigo): string
    {
        $base = 'Eres un asistente que analiza documentos en español. Responde ÚNICAMENTE con un objeto JSON válido, '
              . 'sin texto adicional, con exactamente esta estructura: ';
        return $base . match ($codigo) {
            'resumen' => '{"resumen": "texto de 4 a 6 frases", "puntos_clave": ["..."], "sugerencias": ["mejoras concretas al documento"]}',
            'tecnico' => '{"analisis": "evaluación técnica del contenido", "fortalezas": ["..."], "debilidades": ["..."], "recomendaciones": ["..."]}',
            'clasificacion' => '{"tipo_documento": "contrato, informe, parcial, carta, factura, etc.", "categoria": "área temática", "confianza": "alta|media|baja", "justificacion": "por qué"}',
            'vigencia' => '{"fechas_encontradas": [{"fecha": "YYYY-MM-DD o texto", "contexto": "a qué se refiere"}], "vigente": "si|no|indeterminado", "observacion": "explicación"}',
            'resolucion' => '{"es_parcial": true, "preguntas": [{"numero": 1, "pregunta": "...", "respuesta": "respuesta completa y justificada"}], "observacion": "si no es un examen, explícalo aquí y deja preguntas vacío"}',
            default => '{"resultado": "análisis del documento"}',
        } . '. Usa solo información del documento; si algo no aparece, dilo.';
    }
}
