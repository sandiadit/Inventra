<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\IncomingController;
use App\Http\Controllers\PengeluaranController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\BarangSupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'approved'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Semua role bisa akses
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store']);
    Route::patch('peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::patch('peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::patch('peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');

    // Khusus admin
    Route::middleware('admin')->group(function () {
        Route::resource('kategori', KategoriController::class);
        Route::resource('satuan', SatuanController::class);
        Route::resource('barang', BarangController::class);
        Route::resource('pengeluaran', PengeluaranController::class)->only(['index', 'create', 'store', 'destroy']);
        Route::resource('supplier', SupplierController::class);
        Route::resource('purchase-order', PurchaseOrderController::class)->except(['edit', 'update']);
        Route::patch('purchase-order/{purchaseOrder}/approve', [PurchaseOrderController::class, 'approve'])->name('purchase-order.approve');
        Route::patch('purchase-order/{purchaseOrder}/cancel', [PurchaseOrderController::class, 'cancel'])->name('purchase-order.cancel');
        Route::patch('purchase-order/{purchaseOrder}/receive', [PurchaseOrderController::class, 'receive'])->name('purchase-order.receive');

        // Barang-Supplier (nested)
        Route::post('barang/{barang}/suppliers', [BarangSupplierController::class, 'store'])->name('barang-supplier.store');
        Route::delete('barang/{barang}/suppliers/{barangSupplier}', [BarangSupplierController::class, 'destroy'])->name('barang-supplier.destroy');
        Route::patch('barang/{barang}/suppliers/{barangSupplier}/preferred', [BarangSupplierController::class, 'setPreferred'])->name('barang-supplier.preferred');

        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [UserController::class, 'index'])->name('index');
            Route::patch('{user}/approve', [UserController::class, 'approve'])->name('approve');
            Route::patch('{user}/reject', [UserController::class, 'reject'])->name('reject');
            Route::patch('{user}/update-role', [UserController::class, 'updateRole'])->name('updateRole');
            Route::delete('{user}', [UserController::class, 'destroy'])->name('destroy');
        });

        // Laporan
        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/', [LaporanController::class, 'index'])->name('index');
            Route::get('/cetak', [LaporanController::class, 'cetak'])->name('cetak');
        });
    });

    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__ . '/auth.php';