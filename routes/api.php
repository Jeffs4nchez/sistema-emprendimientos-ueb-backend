<?php

use App\Http\Controllers\ActividadEconomicaController;
use App\Http\Controllers\AnuncioController;
use App\Http\Controllers\AnuncioImagenController;
use App\Http\Controllers\AnuncioLikeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CantonController;
use App\Http\Controllers\CategoriaProductoController;
use App\Http\Controllers\ComentarioController;
use App\Http\Controllers\EmprendimientoController;
use App\Http\Controllers\EmprendimientoImagenController;
use App\Http\Controllers\ParroquiaController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\PropietarioController;
use App\Http\Controllers\TipoNegocioController;
use App\Http\Controllers\UbicacionController;
use Illuminate\Support\Facades\Route;

// ── Rutas públicas ──────────────────────────────────────────────────────────

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::get('/cantones',              [CantonController::class, 'index']);
Route::get('/parroquias',            [ParroquiaController::class, 'index']);
Route::get('/actividades',           [ActividadEconomicaController::class, 'index']);
Route::get('/tipos-negocio',         [TipoNegocioController::class, 'index']);
Route::get('/categorias-producto',   [CategoriaProductoController::class, 'index']);
Route::get('/productos',             [ProductoController::class, 'index']);

Route::get('/emprendimientos',                  [EmprendimientoController::class, 'index']);
Route::get('/emprendimientos/{emprendimiento}', [EmprendimientoController::class, 'show']);

Route::get('/emprendimientos/{emprendimiento}/anuncios', [AnuncioController::class, 'index']);
Route::get('/anuncios/{anuncio}/comentarios',            [ComentarioController::class, 'index']);

Route::middleware('throttle:20,1')->group(function () {
    Route::post('/anuncios/{anuncio}/comentarios', [ComentarioController::class, 'store']);
    Route::post('/anuncios/{anuncio}/likes',       [AnuncioLikeController::class, 'toggle']);
});

// ── Rutas protegidas (solo admin) ───────────────────────────────────────────

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    Route::prefix('admin')->group(function () {

        // Catálogos
        Route::apiResource('cantones', CantonController::class)
            ->parameters(['cantones' => 'canton']);
        Route::apiResource('parroquias', ParroquiaController::class);
        Route::apiResource('actividades', ActividadEconomicaController::class)
            ->parameters(['actividades' => 'actividad']);
        Route::apiResource('tipos-negocio', TipoNegocioController::class)
            ->parameters(['tipos-negocio' => 'tipoNegocio']);
        Route::apiResource('categorias-producto', CategoriaProductoController::class)
            ->parameters(['categorias-producto' => 'categoria']);
        Route::apiResource('productos', ProductoController::class);

        // Propietarios (datos personales: solo admin)
        Route::apiResource('propietarios', PropietarioController::class);

        // Emprendimientos (incluye inactivos y propietario)
        Route::get('emprendimientos',                  [EmprendimientoController::class, 'adminIndex']);
        Route::get('emprendimientos/{emprendimiento}', [EmprendimientoController::class, 'adminShow']);
        Route::apiResource('emprendimientos', EmprendimientoController::class)
            ->only(['store', 'update', 'destroy']);

        Route::scopeBindings()->group(function () {

            // Imágenes del emprendimiento
            Route::post('emprendimientos/{emprendimiento}/imagenes',
                [EmprendimientoImagenController::class, 'store']);
            Route::delete('emprendimientos/{emprendimiento}/imagenes/{imagen}',
                [EmprendimientoImagenController::class, 'destroy']);

            // Ubicaciones
            Route::post('emprendimientos/{emprendimiento}/ubicaciones',
                [UbicacionController::class, 'store']);
            Route::put('emprendimientos/{emprendimiento}/ubicaciones/{ubicacion}',
                [UbicacionController::class, 'update']);
            Route::delete('emprendimientos/{emprendimiento}/ubicaciones/{ubicacion}',
                [UbicacionController::class, 'destroy']);

            // Anuncios
            Route::post('emprendimientos/{emprendimiento}/anuncios',
                [AnuncioController::class, 'store']);
            Route::put('emprendimientos/{emprendimiento}/anuncios/{anuncio}',
                [AnuncioController::class, 'update']);
            Route::delete('emprendimientos/{emprendimiento}/anuncios/{anuncio}',
                [AnuncioController::class, 'destroy']);

            // Imágenes de anuncios
            Route::post('anuncios/{anuncio}/imagenes',
                [AnuncioImagenController::class, 'store']);
            Route::delete('anuncios/{anuncio}/imagenes/{imagen}',
                [AnuncioImagenController::class, 'destroy']);

            // Comentarios (admin puede eliminar)
            Route::delete('anuncios/{anuncio}/comentarios/{comentario}',
                [ComentarioController::class, 'destroy']);
        });
    });
});
