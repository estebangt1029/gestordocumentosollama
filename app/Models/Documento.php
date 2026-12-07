<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Documento extends Model
{
    use SoftDeletes;
    protected $table = 'documentos';
    protected $guarded = [];

    public function usuario() { return $this->belongsTo(Usuario::class); }
    public function estado() { return $this->belongsTo(Estado::class); }
    public function versiones() { return $this->hasMany(DocumentoVersion::class)->orderByDesc('numero'); }
    public function versionActual() { return $this->hasOne(DocumentoVersion::class)->latestOfMany('numero'); }
}
