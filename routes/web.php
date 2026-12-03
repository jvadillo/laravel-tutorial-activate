<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Laravel sabe que debe ejecutar automáticamente __invoke().
Route::get('/', HomeController::class)->name('home');

// Route::view() se utiliza para páginas estáticas que no necesitan ejecutar lógica
Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/actividades', '/activities');

// Las 7 rutas del recurso (index, create, store, show, edit, update, destroy) en una línea.
// Laravel pone /activities/create antes que /activities/{activity}.
Route::resource('activities', ActivityController::class);

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Reto de la sesión 7: gestión de los mensajes de contacto (4 acciones, 5 rutas: PUT y PATCH van a update)
Route::resource('contact-messages', ContactMessageController::class)
    ->only(['index', 'show', 'update', 'destroy']);
