<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentoVersion extends Model
{
    protected $table = 'documento_versiones';
    public $timestamps = false;
    protected $guarded = [];

    public function documento() { return $this->belongsTo(Documento::class); }
    public function analisis() { return $this->hasMany(Analisis::class, 'documento_version_id'); }

    public function getPesoLegibleAttribute(): string
    {
        $b = $this->peso;
        return $b >= 1048576 ? round($b / 1048576, 2) . ' MB' : round($b / 1024, 1) . ' KB';
    }
}
