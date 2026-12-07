<?php

use App\Http\Controllers\{AuthController, DocumentoController, UsuarioController};
use App\Http\Middleware\Permiso;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::redirect('/', '/documentos');

    Route::get('documentos', [DocumentoController::class, 'index'])->name('documentos.index')->middleware(Permiso::class . ':documentos.ver');
    Route::get('documentos/crear', [DocumentoController::class, 'create'])->name('documentos.create')->middleware(Permiso::class . ':documentos.crear');
    Route::post('documentos', [DocumentoController::class, 'store'])->name('documentos.store')->middleware(Permiso::class . ':documentos.crear');
    Route::get('documentos/{documento}', [DocumentoController::class, 'show'])->name('documentos.show')->middleware(Permiso::class . ':documentos.ver');
    Route::delete('documentos/{documento}', [DocumentoController::class, 'destroy'])->name('documentos.destroy')->middleware(Permiso::class . ':documentos.eliminar');

    Route::resource('usuarios', UsuarioController::class)->only(['index', 'create', 'store', 'edit', 'update'])
        ->middleware(Permiso::class . ':usuarios.gestionar');
    
    Route::post('documentos/{documento}/analizar', \App\Http\Controllers\AnalizarController::class)
        ->name('documentos.analizar')->middleware(\App\Http\Middleware\Permiso::class . ':analisis.ejecutar');

});
