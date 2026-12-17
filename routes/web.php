<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {

    // ==================== SEMUA ROLE (Admin + User) ====================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Lihat Daftar Barang & Kategori (Read Only untuk User)
    Route::get('items', [ItemController::class, 'index'])->name('items.index');
    Route::get('categories', [CategoryController::class, 'index'])->name('categories.index');

    // Transaksi Peminjaman & Pengembalian (Admin + User)
    Route::get('borrowings', [BorrowingController::class, 'index'])->name('borrowings.index');
    Route::get('borrowings/create', [BorrowingController::class, 'create'])->name('borrowings.create');
    Route::post('borrowings', [BorrowingController::class, 'store'])->name('borrowings.store');
    Route::get('borrowings/return', [BorrowingController::class, 'returnIndex'])->name('borrowings.return.index');
    Route::post('borrowings/{borrowing}/process-return', [BorrowingController::class, 'processReturn'])->name('borrowings.process-return');

    // ==================== ADMIN ONLY ====================
    Route::middleware(['role:admin'])->group(function () {

        // CRUD Barang
        Route::get('items/create', [ItemController::class, 'create'])->name('items.create');
        Route::post('items', [ItemController::class, 'store'])->name('items.store');
        Route::get('items/{item}/edit', [ItemController::class, 'edit'])->name('items.edit');
        Route::put('items/{item}', [ItemController::class, 'update'])->name('items.update');
        Route::delete('items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');

        // CRUD Kategori
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);

        // Rute Peminjaman
Route::get('/peminjaman', [App\Http\Controllers\BorrowingController::class, 'index'])->name('borrowings.index');
Route::get('/peminjaman/create', [App\Http\Controllers\BorrowingController::class, 'create'])->name('borrowings.create');
Route::post('/peminjaman', [App\Http\Controllers\BorrowingController::class, 'store'])->name('borrowings.store');
// Route untuk form simpel
Route::get('/peminjaman/create-simple', [App\Http\Controllers\BorrowingController::class, 'create'])->name('borrowings.create.simple');

        // Hapus Data Peminjaman
        Route::delete('borrowings/{borrowing}', [BorrowingController::class, 'destroy'])->name('borrowings.destroy');

        // Laporan
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/items', [ReportController::class, 'items'])->name('items');
            Route::get('/items/pdf', [ReportController::class, 'itemsPdf'])->name('items.pdf');
            Route::get('/stock', [ReportController::class, 'stock'])->name('stock');
            Route::get('/stock/pdf', [ReportController::class, 'stockPdf'])->name('stock.pdf');
            Route::get('/borrowings', [ReportController::class, 'borrowings'])->name('borrowings');
            Route::get('/borrowings/pdf', [ReportController::class, 'borrowingsPdf'])->name('borrowings.pdf');
        });

        // Kelola User
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__ . '/auth.php';