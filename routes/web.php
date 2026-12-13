<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OwnerController;
use App\Http\Controllers\ProfileController;
use App\Models\Produk;
use App\Models\TokoMitra;
use Illuminate\Support\Facades\Route;

// Halaman Utama / Landing Page (resources/views/home.blade.php)
Route::get('/', function () {
    return view('home');
})->name('home');

// Halaman Katalog Produk (resources/views/katalog.blade.php)
Route::get('/katalog', function () {
    $produk = Produk::all();
    $tokoMitra = TokoMitra::all();

    return view('katalog', compact('produk', 'tokoMitra'));
})->name('katalog');

// Halaman Master Produk & Stok (resources/views/owner/master-produk.blade.php)
Route::get('/owner/master-produk', function () {
    return view('owner.master-produk');
})->name('owner.master-produk');

// Halaman Kelola Pesanan Retail B2C (resources/views/owner/retail-b2c.blade.php)
Route::get('/owner/retail-b2c', function () {
    return view('owner.retail-b2c');
})->name('owner.retail-b2c');

// Halaman Kelola Konsinyasi Titip Jual Mitra B2B (resources/views/owner/titip-jual-b2b.blade.php)
Route::get('/owner/titip-jual-b2b', function () {
    return view('owner.titip-jual-b2b');
})->name('owner.titip-jual-b2b');

// Halaman Kelola Mitra & Peta Sebaran (resources/views/kelola-mitra.blade.php)
Route::get('/owner/kelola-mitra', function () {
    return view('owner.kelola-mitra');
})->name('owner.kelola-mitra');

// Halaman Laporan Keuangan (resources/views/owner/laporan-keuangan.blade.php)
Route::get('/owner/laporan-keuangan', function () {
    return view('owner.laporan-keuangan');
})->name('owner.laporan-keuangan');

// Halaman Dashboard Konsinyasi Mitra (resources/views/mitra/dashboard-mitra.blade.php)
Route::get('/mitra/dashboard-mitra', function () {
    return view('mitra.dashboard-mitra');
})->name('mitra.dashboard-mitra');

Route::middleware(['auth', 'verified'])->group(function () {
    // Owner Dashboard & Operational Management
    Route::get('/owner/dashboard', [OwnerController::class, 'index'])->name('dashboard');

    // Product CRUD Management by Owner
    Route::post('/owner/produk', [OwnerController::class, 'storeProduk'])->name('owner.produk.store');
    Route::put('/owner/produk/{produk}', [OwnerController::class, 'updateProduk'])->name('owner.produk.update');
    Route::delete('/owner/produk/{produk}', [OwnerController::class, 'destroyProduk'])->name('owner.produk.destroy');

    // Order Status Update & Cancellation with Auto-Rollback Stock
    Route::patch('/owner/pesanan/{pesanan}/status', [OwnerController::class, 'updateStatusPesanan'])->name('owner.pesanan.status');
    Route::post('/owner/pesanan/{pesanan}/batal', [OwnerController::class, 'batalkanPesanan'])->name('owner.pesanan.batal');
});

Route::middleware('auth')->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
