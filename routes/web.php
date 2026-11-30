<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('hola/{nombre?}', function ($nombre = 'mundo') {
     return '¡Hola, ' . e($nombre) . '!';
});
 
Route::get('perfil/{id?}', PerfilController::class)->whereNumber('id')->name('perfil');

Route::get('centro', function () {
    return ['centro' => config('marcapersonalfp.centro')];
})->name('centro');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/proyectos.php';
require __DIR__ . '/familias-profesionales.php';
require __DIR__ . '/ciclos-formativos.php';
require __DIR__ . '/modulos-formativos.php';

require __DIR__.'/auth.php';
