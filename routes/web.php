<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MedicineController as AdminMedicineController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
| Area publik: dapat dibuka tanpa login.
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');
Route::get('/produk', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/produk/{medicine}', [CatalogController::class, 'show'])
    ->whereNumber('medicine')
    ->name('catalog.show');

/*
| URL lama dipertahankan agar tautan/bookmark yang sudah ada tidak rusak.
*/
Route::redirect('/about', '/tentang', 301);
Route::get('/obat', function () {
    return redirect()->route(
        auth()->user()?->isAdmin() ? 'admin.medicines.index' : 'catalog.index'
    );
});
Route::get('/obat/{id}', fn (int $id) => redirect()->route('catalog.show', $id, 301))
    ->whereNumber('id');

/*
| Autentikasi.
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerAction'])
        ->middleware('throttle:10,1')
        ->name('register.store');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginAction'])
        ->middleware('throttle:10,1')
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
| Area admin: wajib login DAN berperan admin.
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('obat', AdminMedicineController::class)
            ->parameters(['obat' => 'medicine'])
            ->except('show')
            ->names('medicines');

        Route::resource('kategori', CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except(['show', 'create'])
            ->names('categories');
    });
