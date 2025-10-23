<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\AdminMovieController;
use App\Http\Controllers\AdminArticleController;

Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');

Route::get('/articles', [HomeController::class, 'articles'])->name('articles.index');


Route::middleware('auth')->group(function () {


    Route::get('/', [HomeController::class, 'index'])->name('home');


    Route::get('/dashboard', [FavoriteController::class, 'index'])->name('dashboard');
    Route::post('/movies/{movie}/favorite', [FavoriteController::class, 'toggle'])->name('movies.favorite');
    Route::post('/movies/{movie}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/my-favorites', [FavoriteController::class, 'showFavorites'])->name('favorites.show');


    Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

        Route::get('/movies', [AdminMovieController::class, 'index'])->name('movies.index');
        Route::get('/movies/create', [AdminMovieController::class, 'create'])->name('movies.create');
        Route::post('/movies', [AdminMovieController::class, 'store'])->name('movies.store');
        Route::get('/movies/{movie}/edit', [AdminMovieController::class, 'edit'])->name('movies.edit');
        Route::put('/movies/{movie}', [AdminMovieController::class, 'update'])->name('movies.update');
        Route::delete('/movies/{movie}', [AdminMovieController::class, 'destroy'])->name('movies.destroy');


        Route::get('/articles', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::get('/articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
        Route::post('/articles', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::get('/articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
        Route::put('/articles/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::delete('/articles/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');
    });
});


require __DIR__ . '/auth.php';
