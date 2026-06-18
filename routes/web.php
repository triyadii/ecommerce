<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JenisController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\PelangganController;
use App\Http\Controllers\Admin\PenjualanController;
use App\Http\Controllers\Admin\PesananController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VarianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// Toko (publik)
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/katalog', [ShopController::class, 'catalog'])->name('catalog');
Route::get('/produk/{produk?}', [ShopController::class, 'product'])->name('product');

// Keranjang (session)
Route::post('/keranjang/{produk}', [CartController::class, 'add'])->name('keranjang.add');
Route::patch('/keranjang/{produk}', [CartController::class, 'update'])->name('keranjang.update');
Route::delete('/keranjang/{produk}', [CartController::class, 'remove'])->name('keranjang.remove');

// Checkout
Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::get('/checkout/sukses/{pesanan}', [CheckoutController::class, 'success'])->name('checkout.success');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Manajemen User
    Route::get('/user', [UserController::class, 'index'])->name('user');
    Route::post('/user', [UserController::class, 'store'])->name('user.store');
    Route::put('/user/{user}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{user}', [UserController::class, 'destroy'])->name('user.destroy');
    Route::patch('/user/{user}/activate', [UserController::class, 'activate'])->name('user.activate');

    // Konten toko (single row)
    Route::get('/konten', [KontenController::class, 'index'])->name('konten');
    Route::put('/konten', [KontenController::class, 'update'])->name('konten.update');

    // Varian
    Route::get('/varian', [VarianController::class, 'index'])->name('varian');
    Route::post('/varian', [VarianController::class, 'store'])->name('varian.store');
    Route::put('/varian/{varian}', [VarianController::class, 'update'])->name('varian.update');
    Route::delete('/varian/{varian}', [VarianController::class, 'destroy'])->name('varian.destroy');

    // Jenis
    Route::get('/jenis', [JenisController::class, 'index'])->name('jenis');
    Route::post('/jenis', [JenisController::class, 'store'])->name('jenis.store');
    Route::put('/jenis/{jenis}', [JenisController::class, 'update'])->name('jenis.update');
    Route::delete('/jenis/{jenis}', [JenisController::class, 'destroy'])->name('jenis.destroy');

    // Produk
    Route::get('/produk', [ProdukController::class, 'index'])->name('produk');
    Route::post('/produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::put('/produk/{produk}', [ProdukController::class, 'update'])->name('produk.update');
    Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])->name('produk.destroy');

    // Penjualan
    Route::get('/penjualan', [PenjualanController::class, 'index'])->name('penjualan');
    Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::put('/penjualan/{penjualan}', [PenjualanController::class, 'update'])->name('penjualan.update');
    Route::delete('/penjualan/{penjualan}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');

    // Pelanggan
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan');
    Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
    Route::put('/pelanggan/{pelanggan}', [PelangganController::class, 'update'])->name('pelanggan.update');
    Route::delete('/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');
    Route::patch('/pelanggan/{pelanggan}/activate', [PelangganController::class, 'activate'])->name('pelanggan.activate');

    // Pesanan
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'updateStatus'])->name('pesanan.status');
    Route::delete('/pesanan/{pesanan}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
});
