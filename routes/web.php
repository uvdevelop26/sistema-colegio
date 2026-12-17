<?php

use App\Http\Controllers\ActividadeController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CajaController;
use App\Http\Controllers\CobroController;
use App\Http\Controllers\CursoGradoController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\InstitucioneController;
use App\Http\Controllers\MatriculacioneController;
use App\Http\Controllers\NiveleController;
use App\Http\Controllers\PadreController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

//dashboard
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

//roles
Route::controller(RoleController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('roles', 'index')->name('roles.index');
    Route::get('roles/create', 'create')->name('roles.create');
    Route::post('roles', 'store')->name('roles.store');
    Route::get('roles/{role:slug}', 'show')->name('roles.show');
    Route::put('roles/{role}', 'update')->name('roles.update');
    Route::delete('roles/{role}', 'destroy')->name('roles.destroy');
});

//instituciones
Route::controller(InstitucioneController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('instituciones', 'index')->name('instituciones.index');
    Route::get('instituciones/create', 'create')->name('instituciones.create');
    Route::post('instituciones', 'store')->name('instituciones.store');
    Route::get('instituciones/{institucione:slug}', 'show')->name('instituciones.show');
    Route::put('instituciones/{institucione}', 'update')->name('instituciones.update');
    Route::delete('instituciones/{institucione}', 'destroy')->name('instituciones.destroy');
});

//users
Route::controller(UserController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('users', 'index')->name('users.index');
    Route::get('users/create', 'create')->name('users.create');
    Route::post('users', 'store')->name('users.store');
    Route::get('users/{user:slug}', 'show')->name('users.show');
    Route::put('users/{user}', 'update')->name('users.update');
    Route::delete('users/{user}', 'destroy')->name('users.destroy');
});

//niveles
Route::controller(NiveleController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('niveles', 'index')->name('niveles.index');
    Route::get('niveles/create', 'create')->name('niveles.create');
    Route::post('niveles', 'store')->name('niveles.store');
    Route::get('niveles/{nivele:slug}', 'show')->name('niveles.show');
    Route::put('niveles/{nivele}', 'update')->name('niveles.update');
    Route::delete('niveles/{nivele}', 'destroy')->name('niveles.destroy');
});

//cursos - grados
Route::controller(CursoGradoController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('curso_grados', 'index')->name('curso_grados.index');
    Route::get('curso_grados/create', 'create')->name('curso_grados.create');
    Route::post('curso_grados', 'store')->name('curso_grados.store');
    Route::get('curso_grados/{curso_grado:slug}', 'show')->name('curso_grados.show');
    Route::put('curso_grados/{curso_grado}', 'update')->name('curso_grados.update');
    Route::delete('curso_grados/{curso_grado}', 'destroy')->name('curso_grados.destroy');
});

//Actividades
Route::controller(ActividadeController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('actividades', 'index')->name('actividades.index');
    Route::post('actividades', 'store')->name('actividades.store');
    Route::put('actividades/{actividade}', 'update')->name('actividades.update');
    Route::delete('actividades/{actividade}', 'destroy')->name('actividades.destroy');
});

//matriculaciones
Route::controller(MatriculacioneController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('matriculaciones', 'index')->name('matriculaciones.index');
    Route::get('matriculaciones/create', 'create')->name('matriculaciones.create');
    Route::post('matriculaciones', 'store')->name('matriculaciones.store');
    Route::get('matriculaciones/{matriculacione:id}', 'show')->name('matriculaciones.show');
    Route::put('matriculaciones/{matriculacione}', 'update')->name('matriculaciones.update');
});

//alumnos
Route::controller(AlumnoController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::post('alumnos', 'store')->name('alumnos.store');
});

//padres
Route::controller(PadreController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::post('padres', 'store')->name('padres.store');
});

//Cajas
Route::controller(CajaController::class)
    ->middleware(['auth:sanctum', 'verified'])
    ->prefix('cajas')
    ->name('cajas.')
    ->group(function () {
        Route::get('/abrir', 'abrir')->name('abrir');
        Route::get('/abrir/create', 'create')->name('create');
        Route::post('/abrir', 'store')->name('store');

        Route::get('/cerrar', 'cerrar')->name('cerrar');
        Route::get('/cerrar/{caja}', 'show')->name('show');
        Route::put('/cerrar/{caja}', 'update')->name('update'); 
    });

//cobros
Route::controller(CobroController::class)
    ->middleware(['auth:sanctum', 'verified'])
    ->prefix('cobros')
    ->name('cobros.')
    ->group(function () {
        Route::get('/matriculas/{caja}', 'createMatricula')->name('matriculas.create');
        Route::post('/matriculas/{caja}', 'storeMatricula')->name('matriculas.store');

        // Más adelante puedes seguir el mismo patrón para cuotas:
        Route::get('/cuotas/{caja}', 'createCuota')->name('cuotas.create');
        Route::post('/cuotas/{caja}', 'storeCuota')->name('cuotas.store');
    });

//asistencias
Route::controller(AsistenciaController::class)->middleware(['auth:sanctum', 'verified'])->group(function () {
    Route::get('asistencias', 'index')->name('asistencias.index');
    Route::post('asistencias', 'store')->name('asistencias.store');
});


