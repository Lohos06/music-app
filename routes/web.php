<?php

use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
});

Route::get('/tracks', [\App\Http\Controllers\TrackController::class, 'index'])->name('tracks.index');

Route::get('/tracks/create', [\App\Http\Controllers\TrackController::class, 'create'])->name('tracks.create');
Route::post('/tracks', [\App\Http\Controllers\TrackController::class, 'store'])->name('tracks.store');
