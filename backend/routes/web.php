<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes (Sanggara Management System - Laravel Blade Engine)
|--------------------------------------------------------------------------
*/

// Halaman Utama: Landing Page SANGGARA
Route::get('/', function () { return view('landing'); })->name('home');
Route::get('/landing', function () { return view('landing'); });

// Halaman Katalog Interaktif & TV Display (Digital Signage / Kiosk)
Route::get('/katalog', function () { return view('katalog'); })->name('katalog');
Route::get('/tv', function () { return view('katalog'); })->name('tv');
Route::get('/display', function () { return view('katalog'); })->name('display');

// Halaman Login & Otentikasi Admin/Kasir
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Halaman Aplikasi SANGGARA (Blade Template Views)
Route::get('/dashboard', function () { return view('pages.dashboard'); })->name('dashboard');
Route::get('/kasir', function () { return view('pages.kasir'); })->name('kasir');
Route::get('/booking-kalender', function () { return view('pages.booking-kalender'); })->name('booking-kalender');
Route::get('/booking-tabel', function () { return view('pages.booking-tabel'); })->name('booking-tabel');
Route::get('/pesanan-tabel', function () { return view('pages.pesanan-tabel'); })->name('pesanan-tabel');
Route::get('/data-nota', function () { return view('pages.data-nota'); })->name('data-nota');
Route::get('/nota', function () { return view('pages.nota'); })->name('nota');
Route::get('/kelola-produk', function () { return view('pages.kelola-produk'); })->name('kelola-produk');
Route::get('/tambah-produk', function () { return view('pages.tambah-produk'); })->name('tambah-produk');
Route::get('/kelola-unit', function () { return view('pages.kelola-unit'); })->name('kelola-unit');
Route::get('/kelola-kategori', function () { return view('pages.kelola-kategori'); })->name('kelola-kategori');
Route::get('/tambah-kategori', function () { return view('pages.tambah-kategori'); })->name('tambah-kategori');
Route::get('/kelola-pelanggan', function () { return view('pages.kelola-pelanggan'); })->name('kelola-pelanggan');
Route::get('/tambah-pelanggan', function () { return view('pages.tambah-pelanggan'); })->name('tambah-pelanggan');
Route::get('/laporan-pemasukan', function () { return view('pages.laporan-pemasukan'); })->name('laporan-pemasukan');
Route::get('/laporan-pengeluaran', function () { return view('pages.laporan-pengeluaran'); })->name('laporan-pengeluaran');
Route::get('/analisa-keuangan', function () { return view('pages.analisa-keuangan'); })->name('analisa-keuangan');
Route::get('/analisa-pelanggan', function () { return view('pages.analisa-pelanggan'); })->name('analisa-pelanggan');

// Kompatibilitas Tautan Lama (/pages/{page}.html, /pages/{page}, /{page}.html)
Route::get('/pages/{page}.html', function ($page) {
    if (view()->exists("pages.{$page}")) {
        return view("pages.{$page}");
    }
    return redirect("/{$page}");
});

Route::get('/pages/{page}', function ($page) {
    if (view()->exists("pages.{$page}")) {
        return view("pages.{$page}");
    }
    return redirect("/{$page}");
});

Route::get('/{page}.html', function ($page) {
    if (view()->exists("pages.{$page}")) {
        return view("pages.{$page}");
    }
    return redirect("/{$page}");
});
