<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::get('/ventes', fn () => view('ventes.index'))->name('ventes.index');
    Route::get('/produits', fn () => view('produits.index'))->name('produits.index');
    Route::get('/categories', fn () => view('categories.index'))->name('categories.index');
    Route::get('/clients', fn () => view('clients.index'))->name('clients.index');
    Route::get('/fournisseurs', fn () => view('fournisseurs.index'))->name('fournisseurs.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
