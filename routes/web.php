<?php

use App\Http\Controllers\Admin\EncuestaController as AdminEncuestaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\EncuestaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [EncuestaController::class, 'index'])->name('index');
Route::post('/encuesta', [EncuestaController::class, 'store'])->name('encuesta.store');
Route::view('/gracias', 'gracias')->name('gracias');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware('verified')->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('encuestas', AdminEncuestaController::class);
    });
});

require __DIR__.'/auth.php';
