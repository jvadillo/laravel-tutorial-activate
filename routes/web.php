<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Laravel sabe que debe ejecutar automáticamente __invoke().
Route::get('/', HomeController::class)->name('home');

// Route::view() se utiliza para páginas estáticas que no necesitan ejecutar lógica
Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/actividades', '/activities');

Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

Route::get('/actividades', fn () => redirect()->route('activities.index', status: 301));

Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

/*
Route::controller(ActivityController::class)
->prefix('activities')
->name('activities.')
->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});*/
