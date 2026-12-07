<?php
namespace Database\Seeders;

use App\Models\{Analisis, Documento, DocumentoVersion, Estado, Persona, Rol, TipoAnalisis, Usuario};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['usuario','Activo'],['usuario','Inactivo'],['documento','Cargado'],['documento','Analizado'],
                  ['documento','Archivado'],['analisis','Pendiente'],['analisis','Procesando'],
                  ['analisis','Completado'],['analisis','Error']] as [$a, $n]) {
            Estado::firstOrCreate(['ambito' => $a, 'nombre_estado' => $n]);
        }
        foreach (['Administrador', 'Analista', 'Lector'] as $r) Rol::firstOrCreate(['nombre_rol' => $r]);

        foreach ([['resumen','Resumen y sugerencias'],['tecnico','Análisis técnico'],['clasificacion','Clasificación'],
                  ['vigencia','Vigencia'],['resolucion','Resolución de parcial']] as [$c, $n]) {
            TipoAnalisis::firstOrCreate(['codigo' => $c], ['nombre' => $n]);
        }

        $p = Persona::firstOrCreate(['per_tipo_documento' => 'CC', 'per_numero_documento' => '1000000001'],
            ['per_nombre' => 'Admin', 'per_apellidos' => 'Sistema', 'per_correo' => 'admin@gestor.test']);
        $u = Usuario::firstOrCreate(['username' => 'admin'], [
            'persona_id' => $p->id, 'rol_id' => Rol::where('nombre_rol', 'Administrador')->value('id'),
            'password' => 'password', 'estado_id' => Estado::where('nombre_estado', 'Activo')->value('id'),
        ]);

        if (Documento::count() === 0) {   // datos demo para ver las vistas
            foreach ([['Contrato de arrendamiento.pdf','pdf','Analizado'],['Parcial Bases de Datos.docx','docx','Cargado'],
                      ['Informe técnico Q3.pdf','pdf','Analizado']] as [$nom, $ext, $est]) {
                $d = Documento::create(['usuario_id' => $u->id, 'nombre' => $nom,
                    'estado_id' => Estado::where('nombre_estado', $est)->value('id')]);
                $v = DocumentoVersion::create(['documento_id' => $d->id, 'numero' => 1, 'extension' => $ext,
                    'mime_type' => 'application/' . $ext, 'peso' => rand(80000, 4000000), 'ruta_archivo' => 'demo/' . $nom,
                    'hash_sha256' => hash('sha256', $nom), 'subido_por' => $u->id]);
                if ($est === 'Analizado') {
                    Analisis::create(['documento_version_id' => $v->id,
                        'tipo_analisis_id' => TipoAnalisis::where('codigo', 'resumen')->value('id'),
                        'estado_id' => Estado::where('nombre_estado', 'Completado')->value('id'), 'modelo' => 'llama3.1:8b',
                        'resultado' => ['resumen' => 'Documento de ejemplo con resumen generado por la IA.',
                                        'sugerencias' => ['Revisar cláusulas de vigencia', 'Agregar anexos faltantes']],
                        'solicitado_por' => $u->id]);
                }
            }
        }
    }
}
