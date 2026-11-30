<?php

use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PersonalMedicoController;
use App\Models\Cita;
use App\Models\Paciente;
use App\Models\PersonalMedico;
use App\Http\Controllers\SesionController;

// Solo para quien NO ha iniciado sesión
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])
        ->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo para quien SÍ inició sesión
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('inicio', [
            'totalPacientes' => Paciente::count(),
            'medicosActivos' => PersonalMedico::activos()->count(),
            'citasHoy'       => Cita::whereDate('fecha_hora', today())->count(),
            'proximasCitas'  => Cita::with(['paciente', 'personalMedico'])
                ->whereDate('fecha_hora', today())
                ->whereIn('estado', ['pendiente', 'confirmada'])
                ->orderBy('fecha_hora')
                ->take(5)
                ->get(),
        ]);
    })->name('inicio');

    Route::post('/logout', [SesionController::class, 'destroy'])
        ->name('logout');

    Route::resource('pacientes', PacienteController::class);

    Route::resource('personal-medico', PersonalMedicoController::class)
        ->parameters(['personal-medico' => 'personalMedico'])
        ->except(['destroy']);
    Route::patch('personal-medico/{personalMedico}/estado',
        [PersonalMedicoController::class, 'cambiarEstado'])
        ->name('personal-medico.estado');
});