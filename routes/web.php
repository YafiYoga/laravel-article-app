<?php

use App\Http\Controllers\ArticleController;
use Illuminate\Support\Facades\Route;

// Home atau redirect ke list artikel setelah login
Route::get('/', function () {
    return redirect()->route('articles.index');
});

// Routes otentikasi (jika menggunakan Breeze atau UI)
require __DIR__.'/auth.php'; 

// Group route CRUD artikel dengan middleware auth
Route::middleware('auth')->group(function () {
    Route::resource('articles', ArticleController::class);
});
