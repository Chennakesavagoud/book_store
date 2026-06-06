<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicHomeController;
use App\Http\Controllers\PublicBookController;

// PUBLIC WEBSITE ROUTES
Route::name('public.')->group(function () {
    Route::get('/', [PublicHomeController::class, 'index'])->name('home');
});

// ADMIN PANEL ROUTES
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Category Management
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{id}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Book Management
    Route::get('/books/admin-list', [BookController::class, 'index'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books/store', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/show/{id}', [BookController::class, 'show'])->name('books.show');
    Route::get('/books/edit/{id}', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/update/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/delete/{id}', [BookController::class, 'destroy'])->name('books.delete');
});

// PUBLIC BOOK ROUTES
Route::name('public.')->group(function () {
    Route::get('/books', [PublicBookController::class, 'index'])->name('books.index');
    Route::get('/books/{id}', [PublicBookController::class, 'show'])->name('books.show');
});

// AUTHENTICATION ROUTES
require __DIR__.'/auth.php';