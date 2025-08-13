<?php

// use App\Http\Controllers\APIController;
// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\Admin\AdminAuthController;
// use App\Http\Controllers\Admin\BookController as AdminBookController;
// use App\Http\Controllers\Admin\DashboardController;
// use App\Http\Controllers\BookController;



// // -----------------
// // Public Routes
// // -----------------
// Route::get('/', [BookController::class, 'index'])->name('books.index');
// Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
// Route::get('/category/{id}', [BookController::class, 'filterByCategory'])->name('books.category');
// Route::get('/search', [APIController::class, 'search'])->name('books.search');

// // -----------------
// // Auth Routes
// // -----------------
// require __DIR__ . '/auth.php';

// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth'])->name('dashboard');


// // Admin Login routes - accessible only for guests (not logged in admins)
// Route::prefix('admin')->name('admin.')->group(function () {
//     Route::middleware('guest')->group(function () {
//         Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
//         Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
//     });

//     // Logout route - only authenticated admins can access
//     Route::post('/logout', [AdminAuthController::class, 'logout'])->middleware('auth')->name('logout');
// });

// Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

//     // Dashboard
//     Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

//     // Books CRUD for Admin
//     Route::resource('books', AdminBookController::class);

//     // Category Store
//     Route::post('/category/store', [DashboardController::class, 'storeCategory'])->name('category.store');
// });



// Route::get('admin/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
// Route::post('admin/login', [AdminAuthController::class, 'login']);
// Route::post('admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


use App\Http\Controllers\APIController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\BookController;

// -----------------
// Public Routes
// -----------------
Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
Route::get('/category/{id}', [BookController::class, 'filterByCategory'])->name('books.category');
Route::get('/search', [APIController::class, 'search'])->name('books.search');

// -----------------
// Auth Routes
// -----------------
require __DIR__ . '/auth.php';

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// -----------------
// Admin Authentication Routes (guest only)
// -----------------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('books', AdminBookController::class);
        Route::post('/category/store', [DashboardController::class, 'storeCategory'])->name('category.store');
        Route::delete('/category/{id}', [DashboardController::class, 'destroyCategory'])->name('category.destroy');
    });
});
