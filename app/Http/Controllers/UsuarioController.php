<?php
namespace App\Http\Controllers;

use App\Models\{Estado, Persona, Rol, Usuario};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    public function index(Request $r)
    {
        $q = $r->q;
        $usuarios = Usuario::with(['persona', 'rol', 'estado'])
            ->when($q, fn($x) => $x->where('username', 'like', "$q%")
                ->orWhereHas('persona', fn($p) => $p->where('per_numero_documento', $q)
                    ->orWhere('per_nombre', 'like', "$q%")->orWhere('per_apellidos', 'like', "$q%")))
            ->latest()->simplePaginate(25)->withQueryString();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create() { return view('usuarios.form', $this->datos(new Usuario)); }
    public function edit(Usuario $usuario) { return view('usuarios.form', $this->datos($usuario->load('persona'))); }

    public function store(Request $r)
    {
        $d = $r->validate($this->reglas($r));
        DB::transaction(function () use ($d) {
            $p = Persona::create(collect($d)->only(['per_nombre', 'per_apellidos', 'per_correo', 'per_telefono', 'per_tipo_documento', 'per_numero_documento'])->all());
            Usuario::create(['username' => $d['username'], 'persona_id' => $p->id, 'rol_id' => $d['rol_id'],
                'estado_id' => $d['estado_id'], 'password' => $d['password']]);
        });
        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado.');
    }

    public function update(Request $r, Usuario $usuario)
    {
        $d = $r->validate($this->reglas($r, $usuario));
        DB::transaction(function () use ($d, $usuario) {
            $usuario->persona->update(collect($d)->only(['per_nombre', 'per_apellidos', 'per_correo', 'per_telefono', 'per_tipo_documento', 'per_numero_documento'])->all());
            $usuario->update(collect($d)->only(['username', 'rol_id', 'estado_id'])->all());
            if (!empty($d['password'])) $usuario->update(['password' => $d['password']]);
        });
        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado.');
    }

    private function datos(Usuario $u): array
    {
        return ['usuario' => $u, 'roles' => Rol::all(), 'estados' => Estado::where('ambito', 'usuario')->get()];
    }

    private function reglas(Request $r, ?Usuario $u = null): array
    {
        return [
            'per_nombre' => 'required|string|max:120', 'per_apellidos' => 'required|string|max:120',
            'per_correo' => ['nullable', 'email', Rule::unique('personas', 'per_correo')->ignore($u?->persona_id)],
            'per_telefono' => 'nullable|string|max:20',
            'per_tipo_documento' => 'required|in:CC,CE,TI,PAS,NIT',
            'per_numero_documento' => ['required', 'string', 'max:20',
                Rule::unique('personas', 'per_numero_documento')->where('per_tipo_documento', $r->per_tipo_documento)->ignore($u?->persona_id)],
            'username' => ['required', 'string', 'max:100', Rule::unique('usuarios', 'username')->ignore($u?->id)],
            'rol_id' => 'required|exists:roles,id', 'estado_id' => 'required|exists:estados,id',
            'password' => [$u?->exists ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }
}
