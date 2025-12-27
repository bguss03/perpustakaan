<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Middleware\AdminMiddleware;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/buku', [BookController::class, 'index'])->name('buku.index'); // Index sebaiknya ditaruh di atas wildcard {id}
    Route::get('/buku/create', [BookController::class, 'create'])->name('buku.create');
    Route::post('/buku/store', [BookController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BookController::class, 'edit'])->name('buku.edit'); // Edit butuh {id}
    Route::put('/buku/{id}/update', [BookController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}/destroy', [BookController::class, 'destroy'])->name('buku.destroy');
    Route::get('/buku/{id}', [BookController::class, 'show'])->name('buku.show');
});

require __DIR__ . '/auth.php';