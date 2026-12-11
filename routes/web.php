<?php

use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\PlaylistController;
use \App\Http\Controllers\TrackController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return Inertia::render('Dashboard');
    })->name('dashboard');
    Route::resource('playlists', PlaylistController::class);
    Route::resource('apikeys', ApiKeyController::class);
});

Route::get('/', [TrackController::class, 'index'])->name('tracks.index');
Route::get('/tracks', [TrackController::class, 'index'])->name('tracks.index');

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/tracks/create', [TrackController::class, 'create'])->name('tracks.create');
    Route::post('/tracks', [TrackController::class, 'store'])->name('tracks.store');
    Route::get('/tracks/{track}/edit', [TrackController::class, 'edit'])->name('tracks.edit');
    Route::put('/tracks/{track}', [TrackController::class, 'update'])->name('tracks.update');
    Route::delete('/tracks/{track}', [TrackController::class, 'destroy'])->name('tracks.destroy');
});