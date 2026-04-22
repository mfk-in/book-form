<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Redirect homepage to the form
Route::get('/', function () {
    return redirect()->route('books.create');
});

Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
Route::post('/books', [BookController::class, 'store'])->name('books.store');





