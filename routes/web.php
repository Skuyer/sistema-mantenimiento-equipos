<?php


namespace App\Http\Controllers;

use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EquipoController;
use App\Models\Equipo;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'total'       => Equipo::count(),
        'pendientes'  => Equipo::whereNull('fecha_entregado')->count(),
        'entregados'  => Equipo::whereNotNull('fecha_entregado')->count(),
        'solicitudes' => Equipo::where('eliminacion_solicitada', true)->count(),
        'recientes'   => Equipo::with('cliente')->orderByDesc('fecha_recibido')->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('equipos', EquipoController::class)->except(['show']);
    Route::resource('usuarios', UserController::class)->only(['index', 'create', 'store']);
    Route::patch('equipos/{equipo}/solicitar-eliminacion', [EquipoController::class, 'solicitarEliminacion'])
    ->name('equipos.solicitar');
    Route::patch('equipos/{equipo}/cancelar-solicitud', [EquipoController::class, 'cancelarSolicitud'])
    ->name('equipos.cancelar');
    Route::get('equipos/pdf', [EquipoController::class, 'exportarPdf'])->name('equipos.pdf');
});

require __DIR__.'/auth.php';
