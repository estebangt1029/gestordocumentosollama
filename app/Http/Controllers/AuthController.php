<?php
namespace App\Http\Controllers;

use App\Models\Estado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $d = $r->validate(['username' => 'required|string', 'password' => 'required|string']);
        $activo = Estado::where('ambito', 'usuario')->where('nombre_estado', 'Activo')->value('id');

        if (Auth::attempt(['username' => $d['username'], 'password' => $d['password'], 'estado_id' => $activo], $r->boolean('recordar'))) {
            $r->session()->regenerate();
            return redirect()->intended(route('documentos.index'));
        }
        return back()->withInput($r->only('username'))->withErrors(['username' => 'Usuario o contraseña incorrectos, o usuario inactivo.']);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
