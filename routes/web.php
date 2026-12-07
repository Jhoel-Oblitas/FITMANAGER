<?php

use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\Auth\AccesoQRController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CasilleroController;
use App\Http\Controllers\ClienteMembresiaController;
use App\Http\Controllers\ClienteRutinaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EvaluacionFisicaController;
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\MembresiaController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\QRRegistroController;
use App\Http\Controllers\RutinaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Autenticación
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Registro de Socios y Pasarela de Pagos (Web Normal y Escaneo QR)
Route::get('/registro', [QRRegistroController::class, 'showRegistroForm'])->name('registro');
Route::post('/registro', [QRRegistroController::class, 'processRegistro'])->name('registro.post');
Route::get('/registro-qr', [QRRegistroController::class, 'showRegistroForm'])->name('qr.registro');
Route::post('/registro-qr', [QRRegistroController::class, 'processRegistro'])->name('qr.registro.post');
Route::get('/pago-qr', [QRRegistroController::class, 'showPagoQR'])->name('qr.pago');
Route::post('/pago-qr', [QRRegistroController::class, 'processPagoQR'])->name('qr.pago.post');

// Acceso por Escaneo de QR de Puerta desde Cámara Nativa del Teléfono
Route::get('/acceso-qr/puerta', [AccesoQRController::class, 'accesoPuerta'])->name('qr.puerta');

// Redirección inteligente de inicio
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    $rol = strtoupper(auth()->user()->rol->nombre_rol ?? '');

    if ($rol === 'CLIENTE') {
        return redirect()->route('cliente.dashboard');
    }

    if (in_array($rol, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR'], true)) {
        return redirect()->route('recepcion.dashboard');
    }

    return redirect()->route('rutinas.index');
})->name('home');

// Rutas protegidas por autenticación
Route::middleware(['auth'])->group(function (): void {
    // Dashboards
    Route::get('/cliente/dashboard', [DashboardController::class, 'cliente'])->name('cliente.dashboard');
    Route::get('/recepcion/dashboard', [DashboardController::class, 'recepcion'])->name('recepcion.dashboard');
    Route::get('/recepcion/estado-vivo', [DashboardController::class, 'estadoRecepcionVivo'])->name('recepcion.estado-vivo');

    // Auto Check-in / Check-out Móvil y Gestión de Membresía del Cliente
    Route::post('/cliente/asistencia/marcar', [AccesoQRController::class, 'marcarDesdeMovil'])->name('cliente.asistencia.marcar');
    Route::post('/cliente/membresia/contratar', [ClienteMembresiaController::class, 'contratar'])->name('cliente.membresia.contratar');

    // Rutinas y Seguimiento en Tiempo Real (Cliente)
    Route::post('/cliente/ejercicios/completar', [ClienteRutinaController::class, 'completarEjercicio'])->name('cliente.ejercicio.completar');
    Route::post('/cliente/ejercicios/desmarcar', [ClienteRutinaController::class, 'desmarcarEjercicio'])->name('cliente.ejercicio.desmarcar');
    Route::get('/cliente/ejercicios/progreso-hoy', [ClienteRutinaController::class, 'progresoHoy'])->name('cliente.ejercicio.progreso-hoy');
    Route::get('/recepcion/entrenamientos-en-vivo', [ClienteRutinaController::class, 'entrenamientosEnVivo'])->name('recepcion.entrenamientos-en-vivo');

    // Generación y Validación de QR
    Route::get('/generar-qr', [AccesoQRController::class, 'generar'])->name('qr.generar');
    Route::post('/validar-qr', [AccesoQRController::class, 'validar'])->name('qr.validar');

    // Casilleros
    Route::resource('casilleros', CasilleroController::class);
    Route::post('/casilleros/{id}/asignar', [CasilleroController::class, 'asignar'])->name('casilleros.asignar');
    Route::post('/casilleros/{id}/liberar', [CasilleroController::class, 'liberar'])->name('casilleros.liberar');

    // Rutinas
    Route::resource('rutinas', RutinaController::class);
});

// Rutas Recepcionista y Administrador
Route::middleware(['auth', 'role:RECEPCION,RECEPCIONISTA,ADMIN,ADMINISTRADOR'])->group(function (): void {
    Route::resource('membresias', MembresiaController::class);
    Route::post('/membresias/{id}/renovar', [MembresiaController::class, 'renovar'])->name('membresias.renovar');
    Route::resource('pagos', PagoController::class);
    Route::resource('asistencias', AsistenciaController::class);
    Route::post('/asistencias/{id}/salida', [AsistenciaController::class, 'registrarSalida'])->name('asistencias.salida');
    Route::resource('evaluaciones', EvaluacionFisicaController::class);
    Route::resource('maquinas', MaquinaController::class);
    Route::post('/maquinas/{id}/cambiar-estado', [MaquinaController::class, 'cambiarEstado'])->name('maquinas.cambiar-estado');
    Route::resource('planes', PlanController::class);
    Route::resource('usuarios', UsuarioController::class);
});
