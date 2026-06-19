<?php

use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\CompanyProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrontController;
use Illuminate\Support\Facades\Route;


Route::get('/', [FrontController::class, 'home'])->name('home');
Route::get('/tentang-kami', [FrontController::class, 'about'])->name('about');
Route::get('/produk-layanan', [FrontController::class, 'products'])->name('products');
Route::get('/berita', [FrontController::class, 'news'])->name('news');
Route::get('/berita/{slug}', [FrontController::class, 'newsDetail'])->name('news.detail');
Route::get('/galeri', [FrontController::class, 'gallery'])->name('gallery');


Route::get('/admin/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/artikel/pdf', [AdminArticleController::class, 'exportPdf'])->name('articles.pdf');
    Route::resource('/artikel', AdminArticleController::class)
        ->parameters(['artikel' => 'article'])
        ->names('articles');

    Route::resource('/profil', CompanyProfileController::class)
        ->parameters(['profil' => 'profile'])
        ->names('profiles');

    Route::resource('/produk', AdminProductController::class)
        ->parameters(['produk' => 'product'])
        ->names('products');

   
    Route::resource('/galeri', AdminGalleryController::class)
        ->parameters(['galeri' => 'gallery'])
        ->except(['show'])
        ->names('gallery');
});