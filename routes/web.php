<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;

// Ruta de login
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');

// Ruta de logout
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

// Ruta del dashboard (requiere autenticación)
// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware('auth')->name('dashboard');

// RUTAS DEL SISTEMA

Route::middleware(['auth:sanctum', 'verified'])->get('/dashboard', function () {
    return view('backend.dashboard.index');
})->name('dashboard');

Route::get('/prueba', function () {
    return view('backend.layouts.master');
});

Route::get('/dashboard', function () {
    return view('backend.dashboard.index');
});
// RUTAS DE PAGINA WEB

// Ruta de inicio
Route::get('/', function () {
    return view('pagina-web.inicio.index');
})->name('home');  // Nombre para la ruta de inicio

// Rutas Institucionales
Route::get('/mision-vision', function () {
    return view('pagina-web.institucional.mision-vision');
})->name('mision-vision');

Route::get('/resena-historica', function () {
    return view('pagina-web.institucional.resena-historica');
})->name('resena-historica');

Route::get('/consejo-directivo', function () {
    return view('pagina-web.institucional.consejo-directivo');
})->name('consejo-directivo');

Route::get('/mensaje-decano', function () {
    return view('pagina-web.institucional.mensaje-decano');
})->name('mensaje-decano');

Route::get('/ley-economista', function () {
    return view('pagina-web.institucional.ley-economista');
})->name('ley-economista');

// Rutas Colegiado
Route::get('/colegiado/consulta-habilitacion', function () {
    return view('pagina-web.colegiado.consulta-habilitacion');
})->name('colegiado/consulta-habilitacion');

Route::get('/colegiado/actividad-deportiva', function () {
    return view('pagina-web.colegiado.actividad-deportiva');
})->name('colegiado/actividad-deportiva');

// Rutas Nuevo Colegiado
Route::get('/requisitos', function () {
    return view('pagina-web.nuevo-colegiado.requisitos');
})->name('requisitos');

Route::get('/colegiaturas-presenciales', function () {
    return view('pagina-web.nuevo-colegiado.colegiaturas-presenciales');
})->name('colegiaturas-presenciales');

Route::get('/cronogramas-colegiaturas', function () {
    return view('pagina-web.nuevo-colegiado.cronogramas-colegiaturas');
})->name('cronogramas-colegiaturas');

// Rutas Servicio
Route::get('/evento-institucional', function () {
    return view('pagina-web.servicio.evento-institucional');
})->name('evento-institucional');

Route::get('/bolsa-trabajo', function () {
    return view('pagina-web.servicio.bolsa-trabajo');
})->name('bolsa-trabajo');

Route::get('/revista-economica', function () {
    return view('pagina-web.servicio.revista-economica');
})->name('revista-economica');

// Rutas Cursos
Route::get('/cursos-eventos', function () {
    return view('pagina-web.cursos.cursos-eventos');
})->name('cursos-eventos');

Route::get('/diplomados', function () {
    return view('pagina-web.cursos.diplomados');
})->name('diplomados');

// Ruta de Contacto
Route::get('/contacto', function () {
    return view('pagina-web.contacto.contacto');
})->name('contacto');

// Ruta para Solicitar Colegiatura (Botón destacado)
Route::get('/solicitar-colegiatura', function () {
    return view('pagina-web.solicitar.solicitar-colegiatura');
})->name('solicitar-colegiatura');
