<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Analisis extends Model
{
    protected $table = 'analisis';
    public $timestamps = false;
    protected $guarded = [];
    protected $casts = ['resultado' => 'array', 'created_at' => 'datetime'];

    public function tipo() { return $this->belongsTo(TipoAnalisis::class, 'tipo_analisis_id'); }
    public function estado() { return $this->belongsTo(Estado::class); }
    public function version() { return $this->belongsTo(DocumentoVersion::class, 'documento_version_id'); }
}