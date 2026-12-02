<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| Web Routes (Sanggara Management System - Laravel Blade Engine)
|--------------------------------------------------------------------------
*/

// Halaman Utama: Landing Page & Portal Pelanggan SANGGARA (Login Terpadu + Menu Pelanggan)
Route::get('/', function () { return view('landing'); })->name('home');
Route::get('/landing', function () { return view('landing'); });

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
    return view('portal-pelanggan', [
        'customer' => $customer,
        'activeMenu' => $activeMenu,
        'selectedProductId' => $request->query('produk'),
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
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

$guardAdminPage = function (callable $viewCallback) {
    if (auth()->check() && auth()->user()?->role === 'pelanggan') {
        return redirect()->route('portal-pelanggan');
    }
    return $viewCallback();
};

// Rute Halaman Aplikasi Admin / Kasir SANGGARA (Blade Template Views)
Route::get('/dashboard', fn () => $guardAdminPage(function () {
    $dashboard = null;
    try {
        $dashboard = \App\Http\Controllers\Api\DashboardController::buildDashboardData();
    } catch (\Throwable $e) {
        $dashboard = null;
    }
    return view('pages.dashboard', compact('dashboard'));
}))->name('dashboard');
Route::get('/kasir', fn () => $guardAdminPage(fn () => view('pages.kasir')))->name('kasir');
Route::get('/booking-kalender', fn () => $guardAdminPage(fn () => view('pages.booking-kalender')))->name('booking-kalender');
Route::get('/booking-tabel', fn () => $guardAdminPage(fn () => view('pages.booking-tabel')))->name('booking-tabel');
Route::get('/pesanan-tabel', fn () => $guardAdminPage(fn () => view('pages.pesanan-tabel')))->name('pesanan-tabel');
Route::get('/data-nota', fn () => $guardAdminPage(fn () => view('pages.data-nota')))->name('data-nota');
Route::get('/nota', fn () => $guardAdminPage(fn () => view('pages.nota')))->name('nota');
Route::get('/kelola-produk', fn () => $guardAdminPage(fn () => view('pages.kelola-produk')))->name('kelola-produk');
Route::get('/tambah-produk', fn () => $guardAdminPage(fn () => view('pages.tambah-produk')))->name('tambah-produk');
Route::get('/kelola-unit', fn () => $guardAdminPage(fn () => view('pages.kelola-unit')))->name('kelola-unit');
Route::get('/kelola-kategori', fn () => $guardAdminPage(fn () => view('pages.kelola-kategori')))->name('kelola-kategori');
Route::get('/tambah-kategori', fn () => $guardAdminPage(fn () => view('pages.tambah-kategori')))->name('tambah-kategori');
Route::get('/kelola-pelanggan', fn () => $guardAdminPage(fn () => view('pages.kelola-pelanggan')))->name('kelola-pelanggan');
Route::get('/tambah-pelanggan', fn () => $guardAdminPage(fn () => view('pages.tambah-pelanggan')))->name('tambah-pelanggan');
Route::get('/laporan-pemasukan', fn () => $guardAdminPage(fn () => view('pages.laporan-pemasukan')))->name('laporan-pemasukan');
Route::get('/laporan-pengeluaran', fn () => $guardAdminPage(fn () => view('pages.laporan-pengeluaran')))->name('laporan-pengeluaran');
Route::get('/analisa-keuangan', fn () => $guardAdminPage(fn () => view('pages.analisa-keuangan')))->name('analisa-keuangan');
Route::get('/analisa-pelanggan', fn () => $guardAdminPage(fn () => view('pages.analisa-pelanggan')))->name('analisa-pelanggan');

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
