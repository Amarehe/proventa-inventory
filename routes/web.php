<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SatuanController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\LaporanStokController;
use App\Http\Controllers\BarangkeluarController;

Route::get('/', function () {
    return view('Auth.login', [
        'title' => 'Sistem Inventory Proventa Persada Proteksi',
    ]);
})->name('login');

// Autentifikasi
Route::resource('/login', LoginController::class);
Route::post('/login', [LoginController::class, 'authenticate']);
Route::post('/logout', [LoginController::class, 'logout']);

Route::middleware(['auth'])->group(function () {
    // Dashboard - Accessible by all roles
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Routes for Administrator only
    Route::middleware(['checkRole:Administrator'])->group(function () {
        // User Management
        Route::resource('/dashboard/user', UserController::class)->except('show');
        Route::delete('/dashboard/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

        // Role Management
        Route::resource('/dashboard/role', RoleController::class)->except('show');
        Route::delete('/dashboard/role/{id}', [RoleController::class, 'destroy'])->name('role.destroy');

        // Supplier Management
        Route::resource('/dashboard/supplier', SupplierController::class)->except('show');
        Route::delete('/dashboard/supplier/{id}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        // Customer Management
        Route::resource('/dashboard/customer', CustomerController::class)->except('show');
        Route::delete('/dashboard/customer/{id}', [CustomerController::class, 'destroy'])->name('customer.destroy');

        // Satuan Management
        Route::resource('/dashboard/satuan', SatuanController::class)->except('show');
        Route::delete('/dashboard/satuan/{id}', [SatuanController::class, 'destroy'])->name('satuan.destroy');

        // Kategori Management
        Route::resource('/dashboard/kategori', KategoriController::class)->except('show');
        Route::delete('/dashboard/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
    });

    // Routes for Administrator and Admin Support
    Route::middleware(['checkRole:Administrator,Admin Support'])->group(function () {
        // Barang Masuk
        Route::resource('/dashboard/barangMasuk', BarangMasukController::class);
        Route::delete('/dashboard/barangMasuk/{id}', [BarangMasukController::class, 'destroy'])->name('barangMasuk.destroy');
        Route::get('/dashboard/barangMasuk/filter', [BarangMasukController::class, 'filterByDate'])->name('barangMasuk.filter');
        Route::get('/dashboard/barangMasuk/editJson/{id}', [BarangMasukController::class, 'editJson'])->name('barangMasuk.editJson');
        Route::get('/dashboard/barangMasuk/{id}/pdf', [BarangMasukController::class, 'generatePdf'])->name('barangMasuk.pdf');


        // Barang Keluar
        Route::resource('/dashboard/barangkeluar', BarangkeluarController::class);
        // API route untuk mendapatkan informasi barang (stok dan harga rata-rata)
        Route::get('/dashboard/barangkeluar/get-barang/{id}', [BarangkeluarController::class, 'getBarang'])->name('get-barang');
        Route::get('/dashboard/barangkeluar/{id}/edit-json', [BarangkeluarController::class, 'editJson']);
        Route::get('/dashboard/barangkeluar/{id}/pdf', [BarangkeluarController::class, 'generatePdf'])->name('barangkeluar.pdf');
        // Delivery Order routes
        Route::get('/dashboard/barangkeluar/{id}/delivery-order', [BarangkeluarController::class, 'generateDeliveryOrder'])->name('barangkeluar.delivery-order');
        Route::get('/dashboard/barangkeluar/{id}/delivery-order/pdf', [BarangkeluarController::class, 'downloadDeliveryOrderPDF'])->name('barangkeluar.delivery-order.pdf');
        // Route untuk riwayat harga
        Route::get('/dashboard/barangkeluar/get-barang/{id}/riwayat-harga', [BarangkeluarController::class, 'getRiwayatHarga'])->name('barangkeluar.riwayat-harga');
        // Route untuk generate nomor DO - PINDAHKAN KE ATAS SEBELUM ROUTE DENGAN PARAMETER {id}
        Route::post('/dashboard/barangkeluar/generate-do-number', [BarangkeluarController::class, 'generateDoNumber'])->name('generate-do-number');
    });

    // Routes for all authenticated users (Administrator, Admin Support, Kepala Gudang)
    // Laporan Routes - Accessible by all roles

    // Barang Management
    Route::resource('/dashboard/barang', BarangController::class)->except('show');
    Route::delete('/dashboard/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
    Route::get('/dashboard/barang/{id}/stock-history', [BarangController::class, 'getStockHistory'])
        ->name('barang.stock-history');


    // Routes untuk laporan barang masuk
    Route::get('/dashboard/laporanbarangmasuk', [BarangMasukController::class, 'laporanForm'])
        ->name('barangMasuk.laporanForm');
    Route::get('/dashboard/laporanbarangmasuk/generate', [BarangMasukController::class, 'generateLaporan'])
        ->name('barangMasuk.generateLaporan');
    Route::get('/dashboard/laporanbarangmasuk/print', [BarangMasukController::class, 'printLaporan'])
        ->name('barangMasuk.printLaporan');
    Route::get('/dashboard/laporanbarangmasuk/download-pdf', [BarangMasukController::class, 'downloadPDF'])
        ->name('barangMasuk.downloadPDF');

    // Routes untuk laporan barang keluar
    Route::get('/dashboard/laporanbarangkeluar', [BarangkeluarController::class, 'laporanForm'])
        ->name('barangkeluar.laporanForm');
    Route::get('/dashboard/laporanbarangkeluar/generate', [BarangkeluarController::class, 'generateLaporan'])
        ->name('barangkeluar.generateLaporan');
    Route::get('/dashboard/laporanbarangkeluar/download-pdf', [BarangkeluarController::class, 'downloadPDF'])
        ->name('barangkeluar.downloadPDF');

    // Route untuk laporan stok barang
    Route::get('/dashboard/laporanstokbarang', [LaporanStokController::class, 'laporanForm'])
        ->name('laporan-stok.form');
    Route::post('/dashboard/laporanstokbarang/generate', [LaporanStokController::class, 'generateLaporan'])
        ->name('laporan-stok.generate');
    Route::post('/dashboard/laporanstokbarang/download-pdf', [LaporanStokController::class, 'downloadPDF'])
        ->name('laporan-stok.download-pdf');
});
