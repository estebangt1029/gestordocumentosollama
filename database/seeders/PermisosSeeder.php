<?php
namespace Database\Seeders;

use App\Models\{Permiso, Rol};
use Illuminate\Database\Seeder;

class PermisosSeeder extends Seeder
{
    public function run(): void
    {
        $mapa = [
            'usuarios.gestionar' => 'CRUD de usuarios', 'documentos.ver' => 'Ver documentos',
            'documentos.crear' => 'Subir documentos', 'documentos.eliminar' => 'Eliminar documentos',
            'analisis.ejecutar' => 'Lanzar análisis con IA', 'auditoria.ver' => 'Ver auditoría',
        ];
        foreach ($mapa as $n => $d) Permiso::firstOrCreate(['nombre_permiso' => $n], ['descripcion' => $d]);

        $ids = fn(array $n) => Permiso::whereIn('nombre_permiso', $n)->pluck('id');
        Rol::where('nombre_rol', 'Administrador')->first()?->permisos()->sync(Permiso::pluck('id'));
        Rol::where('nombre_rol', 'Analista')->first()?->permisos()->sync($ids(['documentos.ver', 'documentos.crear', 'analisis.ejecutar']));
        Rol::where('nombre_rol', 'Lector')->first()?->permisos()->sync($ids(['documentos.ver']));
    }
}
