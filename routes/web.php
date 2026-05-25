<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\UserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// =====================
// ROUTE PUBLIK / FRONTEND
// =====================

Route::get('/', function () {
    return view('welcome');
});

Route::get('/beranda', function () {
    return view('user.beranda');
});

Route::get('/tentang', function () {
    return view('user.tentang');
});

// DETAIL BERITA BERDASARKAN SLUG
Route::get('/berita/{slug}', [FrontendController::class, 'show'])
    ->name('berita.show');

// =====================
// AUTENTIKASI
// =====================

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])
    ->name('home');


// =====================
// ROUTE ADMIN
// =====================

Route::middleware(['auth'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // CRUD
    Route::resource('/admin/users', UserController::class);
    Route::resource('/admin/categories', CategoryController::class);
    Route::resource('/admin/articles', ArticleController::class);
    Route::resource('/admin/tags', TagController::class);

    // Profile
    Route::get('/admin/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::post('/admin/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
});
