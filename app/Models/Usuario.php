<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Usuario extends Authenticatable
{
    protected $table = 'usuarios';
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];

    public function persona() { return $this->belongsTo(Persona::class); }
    public function rol() { return $this->belongsTo(Rol::class); }
    public function estado() { return $this->belongsTo(Estado::class); }

    public function tienePermiso(string $permiso): bool
    {
        if ($this->rol?->nombre_rol === 'Administrador') return true;
        return $this->rol?->permisos()->where('nombre_permiso', $permiso)->exists() ?? false;
    }
}
