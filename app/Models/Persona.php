<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Persona extends Model { protected $table = 'personas'; protected $guarded = []; public function getNombreCompletoAttribute() { return "{$this->per_nombre} {$this->per_apellidos}"; } }
