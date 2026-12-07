<?php
namespace App\Http\Controllers;

use App\Models\{Documento, DocumentoVersion, Estado, TipoAnalisis, Usuario};
use Illuminate\Http\Request;

class DocumentoController extends Controller
{
    public function index(Request $r)
    {
        $porPagina = in_array((int) $r->por_pagina, [10, 25, 50]) ? (int) $r->por_pagina : 25;
        $docs = Documento::with(['estado', 'versionActual', 'usuario.persona'])
            ->when($r->q, fn($q) => $q->where('nombre', 'like', "%{$r->q}%"))
            ->when($r->estado_id, fn($q) => $q->where('estado_id', $r->estado_id))
            ->latest()->simplePaginate($porPagina)->withQueryString();
        $estados = Estado::where('ambito', 'documento')->get();
        return view('documentos.index', compact('docs', 'estados', 'porPagina'));
    }

    public function create() { return view('documentos.create'); }

    public function store(Request $r)
    {
        $r->validate([
            'archivo' => 'required|file|max:10240|mimes:pdf,docx,txt,png,jpg,jpeg',  // 10 MB
            'nombre' => 'nullable|string|max:255', 'observaciones' => 'nullable|string|max:500',
        ]);
        $f = $r->file('archivo');
        $uid = auth()->id() ?? Usuario::value('id');   // TEMPORAL hasta tener login
        $doc = Documento::create([
            'usuario_id' => $uid, 'nombre' => $r->nombre ?: $f->getClientOriginalName(),
            'observaciones' => $r->observaciones,
            'estado_id' => Estado::where('ambito', 'documento')->where('nombre_estado', 'Cargado')->value('id'),
        ]);
        DocumentoVersion::create([
            'documento_id' => $doc->id, 'numero' => 1, 'extension' => $f->getClientOriginalExtension(),
            'mime_type' => $f->getMimeType(), 'peso' => $f->getSize(),
            'ruta_archivo' => $f->store('documentos'), 'hash_sha256' => hash_file('sha256', $f->getRealPath()),
            'subido_por' => $uid,
        ]);
        return redirect()->route('documentos.show', $doc)->with('ok', 'Documento cargado correctamente.');
    }

    public function show(Documento $documento)
    {
        $documento->load(['estado', 'versiones', 'usuario.persona']);
        $version = $documento->versiones->first();
        $tipos = TipoAnalisis::all();
        $analisis = $version ? $version->analisis()->with('estado')->latest('id')->get()->groupBy('tipo_analisis_id') : collect();
        return view('documentos.show', compact('documento', 'version', 'tipos', 'analisis'));
    }

    public function destroy(Documento $documento)
    {
        $documento->delete();
        return redirect()->route('documentos.index')->with('ok', 'Documento eliminado.');
    }
}
