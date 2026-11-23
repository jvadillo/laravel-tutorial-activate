<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::view('/about', 'about')->name('about');

Route::permanentRedirect('/actividades', '/activities');

Route::get('/activities', [ActivityController::class, 'index'])
    ->name('activities.index');

Route::get('/actividades', fn () => redirect()->route('activities.index', status: 301));

Route::get('/activities/{activity}', [ActivityController::class, 'show'])
    ->name('activities.show');

Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])
    ->name('categories.show');

/*
Route::controller(ActivityController::class)
->prefix('activities')
->name('activities.')
->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/{id}', 'show')->whereNumber('id')->name('show');
});*/
