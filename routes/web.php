<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\SessionController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Laravel sabe que debe ejecutar automáticamente __invoke().
Route::get('/', HomeController::class)->name('home');

// Route::view() se utiliza para páginas estáticas que no necesitan ejecutar lógica
Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/actividades', '/activities');

// Las 7 rutas del recurso (index, create, store, show, edit, update, destroy) en una línea.
// Laravel pone /activities/create antes que /activities/{activity}.
// Ver es público; crear, editar y borrar exige sesión (middleware auth).
Route::resource('activities', ActivityController::class)
    ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'auth');

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

Route::get('/users/{user}', [UserController::class, 'show'])
    ->name('users.show');

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact.create');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');

// Autenticación (sesión 8). Solo para invitados: con sesión, guest redirige al inicio
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);

    // El middleware auth redirige a la ruta llamada exactamente "login"
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store']);
});

// Solo con sesión
Route::middleware('auth')->group(function () {
    // Logout por POST + @csrf: un GET nunca debe cambiar nada
    Route::post('/logout', [SessionController::class, 'destroy'])->name('logout');

    // Reto de la sesión 8: mi perfil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');
});

// Zona de administración (sesión 9). Primero auth (¿hay sesión? si no → login), después admin (si no → 403)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')       // las URL empiezan por /admin
    ->name('admin.')        // los nombres empiezan por admin.
    ->group(function () {
        Route::view('/', 'admin.dashboard')->name('dashboard');

        // Reto de la sesión 7, ahora solo para la administración: admin.contact-messages.*
        Route::resource('contact-messages', ContactMessageController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        // Reto de la sesión 9: CRUD de categorías (el detalle público sigue en /categories/{slug})
        Route::resource('categories', AdminCategoryController::class)
            ->except(['show']);
    });
