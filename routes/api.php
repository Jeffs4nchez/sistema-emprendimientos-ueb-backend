<?php

use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\AnuncioImagenController;
use App\Http\Controllers\AnuncioLikeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CantonController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\EmprendimientoController;
use App\Http\Controllers\EmprendimientoImagenController;
use App\Http\Controllers\ParroquiaController;
use App\Http\Controllers\SeccionController;
use App\Http\Controllers\SubseccionController;
use App\Http\Controllers\SucursalController;
use Illuminate\Support\Facades\Route;

// ── Rutas públicas ──────────────────────────────────────────────────────────

Route::post('/login', [AuthController::class, 'login']);

Route::get('/cantones',    [CantonController::class, 'index']);
Route::get('/parroquias',  [ParroquiaController::class, 'index']);
Route::get('/secciones',   [SeccionController::class, 'index']);
Route::get('/subsecciones',[SubseccionController::class, 'index']);

Route::get('/emprendimientos',       [EmprendimientoController::class, 'index']);
Route::get('/emprendimientos/{emprendimiento}', [EmprendimientoController::class, 'show']);

Route::get('/emprendimientos/{emprendimiento}/anuncios',           [AnuncioController::class, 'index']);
Route::get('/anuncios/{anuncio}/comentarios',                      [ComentarioController::class, 'index']);
Route::post('/anuncios/{anuncio}/comentarios',                     [ComentarioController::class, 'store']);
Route::post('/anuncios/{anuncio}/likes',                           [AnuncioLikeController::class, 'toggle']);

// ── Rutas protegidas (solo admin) ───────────────────────────────────────────

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Catálogos
    Route::apiResource('/admin/cantones',    CantonController::class);
    Route::apiResource('/admin/parroquias',  ParroquiaController::class);
    Route::apiResource('/admin/secciones',   SeccionController::class);
    Route::apiResource('/admin/subsecciones',SubseccionController::class);

    // Emprendimientos
    Route::apiResource('/admin/emprendimientos', EmprendimientoController::class)
        ->except(['index', 'show']);

    // Imágenes del emprendimiento
    Route::post('/admin/emprendimientos/{emprendimiento}/imagenes',
        [EmprendimientoImagenController::class, 'store']);
    Route::delete('/admin/emprendimientos/{emprendimiento}/imagenes/{imagen}',
        [EmprendimientoImagenController::class, 'destroy']);

    // Sucursales
    Route::post('/admin/emprendimientos/{emprendimiento}/sucursales',
        [SucursalController::class, 'store']);
    Route::put('/admin/emprendimientos/{emprendimiento}/sucursales/{sucursal}',
        [SucursalController::class, 'update']);
    Route::delete('/admin/emprendimientos/{emprendimiento}/sucursales/{sucursal}',
        [SucursalController::class, 'destroy']);

    // Anuncios
    Route::post('/admin/emprendimientos/{emprendimiento}/anuncios',
        [AnuncioController::class, 'store']);
    Route::put('/admin/emprendimientos/{emprendimiento}/anuncios/{anuncio}',
        [AnuncioController::class, 'update']);
    Route::delete('/admin/emprendimientos/{emprendimiento}/anuncios/{anuncio}',
        [AnuncioController::class, 'destroy']);

    // Imágenes de anuncios
    Route::post('/admin/anuncios/{anuncio}/imagenes',
        [AnuncioImagenController::class, 'store']);
    Route::delete('/admin/anuncios/{anuncio}/imagenes/{imagen}',
        [AnuncioImagenController::class, 'destroy']);

    // Comentarios (admin puede eliminar)
    Route::delete('/admin/anuncios/{anuncio}/comentarios/{comentario}',
        [ComentarioController::class, 'destroy']);
});
