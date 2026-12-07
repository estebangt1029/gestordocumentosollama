<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rol extends Model
{
    protected $table = 'roles';
    public $timestamps = false;
    protected $guarded = [];

    public function permisos() { return $this->belongsToMany(Permiso::class, 'permisos_roles', 'rol_id', 'permiso_id'); }
}
