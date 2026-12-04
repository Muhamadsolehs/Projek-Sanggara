<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes (Sanggara Management System - Laravel Blade Engine)
|--------------------------------------------------------------------------
*/

$renderLanding = function () {
    $initialProducts = null;
    $initialCategories = null;
    try {
        $initialProducts = \App\Http\Controllers\Api\KasirController::getCachedCatalogData();
        $initialCategories = \App\Http\Controllers\Api\KategoriController::getCachedCategoriesData();
    } catch (\Throwable $e) {}
    return view('landing', compact('initialProducts', 'initialCategories'));
};

// Halaman Utama: Landing Page & Portal Pelanggan SANGGARA (Login Terpadu + Menu Pelanggan)
Route::get('/', $renderLanding)->name('home');
Route::get('/landing', $renderLanding);

// Halaman login pelanggan disatukan ke /login (seleksi berdasarkan role user)
Route::get('/pelanggan/login', function (\Illuminate\Http\Request $request) {
    if (\App\Http\Controllers\Api\PublicBookingController::resolveSessionCustomer($request)) {
        return redirect()->route('portal-pelanggan');
    }
    return redirect()->route('login', $request->only(['username', 'registered', 'produk']));
})->name('portal-pelanggan.login');

Route::get('/pelanggan/logout', [AuthController::class, 'logout'])->name('portal-pelanggan.logout');

$renderCustomerPortal = function (\Illuminate\Http\Request $request, string $activeMenu = 'overview') {
    $customer = \App\Http\Controllers\Api\PublicBookingController::resolveSessionCustomer($request);
    if (!$customer) {
        return redirect()->route('login', array_filter(['produk' => $request->query('produk')]));
    }
    $initialProducts = null;
    $initialCategories = null;
    try {
        $initialProducts = \App\Http\Controllers\Api\KasirController::getCachedCatalogData();
        $initialCategories = \App\Http\Controllers\Api\KategoriController::getCachedCategoriesData();
    } catch (\Throwable $e) {}
    return view('portal-pelanggan', [
        'customer' => $customer,
        'activeMenu' => $activeMenu,
        'selectedProductId' => $request->query('produk'),
        'initialProducts' => $initialProducts,
        'initialCategories' => $initialCategories,
    ]);
};

Route::get('/pelanggan', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, (string)$r->query('menu', 'overview')))->name('portal-pelanggan');
Route::get('/pelanggan/katalog', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'katalog'))->name('portal-pelanggan.katalog');
Route::get('/pelanggan/booking', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'booking'))->name('portal-pelanggan.booking');
Route::get('/pelanggan/tracking', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'tracking'))->name('portal-pelanggan.tracking');
Route::get('/pelanggan/history', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'history'))->name('portal-pelanggan.history');
Route::get('/pelanggan/pembayaran', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'payments'))->name('portal-pelanggan.payments');
Route::get('/pelanggan/profil', fn (\Illuminate\Http\Request $r) => $renderCustomerPortal($r, 'profile'))->name('portal-pelanggan.profile');
Route::get('/portal-pelanggan', function () { return redirect()->route('portal-pelanggan'); });
Route::get('/customer', function () { return redirect()->route('portal-pelanggan'); });

// Halaman Login & Otentikasi Terpadu (Admin / Kasir / Pemilik / Pelanggan)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute Halaman Khusus Admin & Pemilik (Keuangan, Analisa, Dashboard Eksekutif, & Kelola Master Produk/Kategori)
Route::middleware(['staff.role:admin,pemilik'])->group(function () {
    Route::get('/dashboard', function () {
        $dashboard = null;
        try {
            $dashboard = \App\Http\Controllers\Api\DashboardController::buildDashboardData();
        } catch (\Throwable $e) {
            $dashboard = null;
        }
        return view('pages.dashboard', compact('dashboard'));
    })->name('dashboard');

    Route::get('/laporan-pemasukan', fn () => view('pages.laporan-pemasukan'))->name('laporan-pemasukan');
    Route::get('/laporan-pengeluaran', fn () => view('pages.laporan-pengeluaran'))->name('laporan-pengeluaran');
    Route::get('/analisa-keuangan', fn () => view('pages.analisa-keuangan'))->name('analisa-keuangan');
    Route::get('/analisa-pelanggan', fn () => view('pages.analisa-pelanggan'))->name('analisa-pelanggan');
    Route::get('/kelola-produk', fn () => view('pages.kelola-produk'))->name('kelola-produk');
    Route::get('/tambah-produk', fn () => view('pages.tambah-produk'))->name('tambah-produk');
    Route::get('/kelola-kategori', fn () => view('pages.kelola-kategori'))->name('kelola-kategori');
    Route::get('/tambah-kategori', fn () => view('pages.tambah-kategori'))->name('tambah-kategori');
});

// Rute Halaman Operasional (Kasir, Admin, & Pemilik)
Route::middleware(['staff.role:admin,pemilik,kasir'])->group(function () {
    Route::get('/kasir', function () {
        $initialProducts = null;
        $initialCategories = null;
        $initialCustomers = null;
        try {
            $initialProducts = \App\Http\Controllers\Api\KasirController::getCachedCatalogData();
            $initialCategories = \App\Http\Controllers\Api\KategoriController::getCachedCategoriesData();
            $initialCustomers = \App\Http\Controllers\Api\KasirController::getCachedCustomersData();
        } catch (\Throwable $e) {}
        return view('pages.kasir', compact('initialProducts', 'initialCategories', 'initialCustomers'));
    })->name('kasir');

    Route::get('/booking-kalender', fn () => view('pages.booking-kalender'))->name('booking-kalender');
    Route::get('/booking-tabel', fn () => view('pages.booking-tabel'))->name('booking-tabel');
    Route::get('/pesanan-tabel', fn () => view('pages.pesanan-tabel'))->name('pesanan-tabel');
    Route::get('/data-nota', fn () => view('pages.data-nota'))->name('data-nota');
    Route::get('/nota', fn () => view('pages.nota'))->name('nota');
    Route::get('/kelola-unit', fn () => view('pages.kelola-unit'))->name('kelola-unit');
    Route::get('/kelola-pelanggan', fn () => view('pages.kelola-pelanggan'))->name('kelola-pelanggan');
    Route::get('/tambah-pelanggan', fn () => view('pages.tambah-pelanggan'))->name('tambah-pelanggan');
});

// Kompatibilitas Tautan Lama (/pages/{page}.html, /pages/{page}, /{page}.html)
Route::get('/pages/{page}.html', function ($page) {
    return redirect("/{$page}");
});

Route::get('/pages/{page}', function ($page) {
    return redirect("/{$page}");
});

Route::get('/{page}.html', function ($page) {
    return redirect("/{$page}");
});
