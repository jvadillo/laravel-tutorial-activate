<?php

use App\Http\Controllers\Api\V1;
use Illuminate\Support\Facades\Route;

/*
 * Rutas de la API (sesión 12). Empiezan por /api y no usan sesión ni CSRF:
 * un programa no tiene cookies ni formularios. Si una ruta devuelve un array,
 * un modelo o un Resource, Laravel responde con JSON.
 */

Route::get('/ping', function () {
    return ['pong' => true, 'time' => now()];
});

// /v1: si algún día hay que cambiar el JSON, se publica /v2 y /v1 sigue funcionando
Route::prefix('v1')->name('api.v1.')->group(function () {
    // apiResource: como Route::resource, pero sin create ni edit (en una API no hay formularios)
    Route::apiResource('activities', V1\ActivityController::class)
        ->only(['index', 'show']);

    Route::get('categories', [V1\CategoryController::class, 'index'])
        ->name('categories.index');

    // Reto: las actividades de una categoría (404 en JSON si el slug no existe)
    Route::get('categories/{category:slug}/activities', [V1\CategoryController::class, 'activities'])
        ->name('categories.activities');
});
