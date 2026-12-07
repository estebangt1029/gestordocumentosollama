<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Permiso
{
    public function handle(Request $request, Closure $next, string $permiso)
    {
        abort_unless($request->user()?->tienePermiso($permiso), 403, 'No tienes permiso para esta acción.');
        return $next($request);
    }
}
