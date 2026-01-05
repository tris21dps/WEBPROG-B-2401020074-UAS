<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\temansController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (TANPA LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/', [NewsController::class, 'index'])->name('home');
Route::get('/kategori/{slug}', [NewsController::class, 'category'])->name('category');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('detail');

/*
|--------------------------------------------------------------------------
| ADMIN LOGIN (BREEZE)
|--------------------------------------------------------------------------
*/
// route auth bawaan breeze
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('admin')->group(function () {
/*
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/article-news', function () {
        return view('admin.article.index');
    })->name('admin.article.index');

    Route::get('/article-news/create', function () {
        return view('admin.article.create');
    })->name('admin.article.create');

    Route::get('/category', function () {
        return view('admin.category.index');
    })->name('admin.category.index');
*/
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/article-news', [ArticleController::class, 'index'])->name('admin.article.index');
    Route::get('/article-news/create', [ArticleController::class, 'create'])->name('admin.article.create');
    Route::post('/article-news', [ArticleController::class, 'store'])->name('admin.article.store');
    Route::get('/article-news/{id}/edit', [ArticleController::class, 'edit'])->name('admin.article.edit');
    Route::put('/article-news/{id}', [ArticleController::class, 'update'])->name('admin.article.update');
    Route::delete('/article-news/{id}', [ArticleController::class, 'destroy'])->name('admin.article.delete');

    Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.index');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('admin.category.create');
    Route::post('/category', [CategoryController::class, 'store'])->name('admin.category.store');
    Route::get('/category/{id}/edit', [CategoryController::class, 'edit'])->name('admin.category.edit');
    Route::put('/category/{id}', [CategoryController::class, 'update'])->name('admin.category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('admin.category.delete');
});

Route::middleware('auth')->get('/dashboard', function () {
    return redirect('/admin');
})->name('dashboard');

