<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DataNotaController;
use App\Http\Controllers\Api\KasirController;
use App\Http\Controllers\Api\ProdukController;
use App\Http\Controllers\Api\PelangganController;
use App\Http\Controllers\Api\KategoriController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\KecamatanController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\NotifikasiController;
use App\Http\Controllers\Api\PublicBookingController;
use App\Http\Middleware\VerifyWhatsAppWebhookSignature;

/*
|--------------------------------------------------------------------------
| SANGGARA REST API Routes (Laravel 13)
|--------------------------------------------------------------------------
*/

// Health check endpoint
Route::get('/ping', function () {
    return response()->json([
        'status' => 'online',
        'system' => 'Sanggara Management System API (Laravel 13)',
        'timestamp' => now()->toIso8601String(),
    ]);
});

// Endpoint Publik (Katalog Landing/Portal Pelanggan, Referensi Wilayah, Portal Pelanggan, & Webhook)
Route::get('/kasir/produk', [KasirController::class, 'getProduk']);
Route::get('/kategori', [KategoriController::class, 'index']);
Route::get('/kecamatan', [KecamatanController::class, 'index']);
Route::get('/regions/districts', [RegionController::class, 'getDistricts']);
Route::get('/regions/villages/{districtId}', [RegionController::class, 'getVillages']);

Route::post('/public/customer/request-otp', [PublicBookingController::class, 'requestOtp'])->middleware('throttle:otp-request');
Route::post('/public/customer/verify-otp', [PublicBookingController::class, 'verifyOtp'])->middleware('throttle:otp-verify');
Route::get('/public/customer/status', [PublicBookingController::class, 'customerStatus']);
Route::post('/public/customer/notif-preference', [PublicBookingController::class, 'updateCustomerNotifPreference']);
Route::post('/public/customer/session-sync', [PublicBookingController::class, 'syncCustomerSession']);
Route::post('/public/customer/logout', [PublicBookingController::class, 'logoutCustomer']);
Route::post('/public/booking', [PublicBookingController::class, 'storeOnlineBooking']);

Route::get('/webhook/whatsapp', [PublicBookingController::class, 'verifyWebhook']);
Route::post('/webhook/whatsapp', [PublicBookingController::class, 'receiveWebhook'])
    ->middleware(VerifyWhatsAppWebhookSignature::class);

// Endpoint Operasional (Kasir, Admin, & Pemilik)
Route::middleware(['staff.role:admin,pemilik,kasir'])->group(function () {
    // Data Nota Transaksi Kasir
    Route::get('/nota', [DataNotaController::class, 'index']);
    Route::get('/nota/{id}', [DataNotaController::class, 'show']);
    Route::post('/nota/bayar', [DataNotaController::class, 'bayar']);

    // Kasir (POS) & Booking Kalender
    Route::get('/kasir/booked-dates', [KasirController::class, 'getBookedDates']);
    Route::get('/booking/kalender', [KasirController::class, 'getBookedDates']);
    Route::post('/kasir/checkout', [KasirController::class, 'checkout']);

    // Booking & Pesanan Operasional
    Route::get('/booking', [BookingController::class, 'index']);
    Route::get('/booking/{id}', [BookingController::class, 'show']);
    Route::put('/booking/{id}', [BookingController::class, 'update']);
    Route::post('/booking/{id}', [BookingController::class, 'update']);
    Route::post('/booking/{id}/kembali', [BookingController::class, 'kembalikan']);
    Route::post('/booking/{id}/batal', [BookingController::class, 'batal']);
    Route::get('/pesanan', [BookingController::class, 'pesanan']);

    // Cek Produk, Unit & Kategori (Read-only untuk Kasir)
    Route::get('/units', [ProdukController::class, 'getAllUnits']);
    Route::get('/produk/{id}/units', [ProdukController::class, 'getUnits']);
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/{id}', [ProdukController::class, 'show']);
    Route::get('/kategori/{id}', [KategoriController::class, 'show']);

    // Pengelolaan Pelanggan (Kasir dapat lihat, tambah, & edit)
    Route::get('/pelanggan', [PelangganController::class, 'index']);
    Route::get('/pelanggan/{id}', [PelangganController::class, 'show']);
    Route::post('/pelanggan', [PelangganController::class, 'store']);
    Route::put('/pelanggan/{id}', [PelangganController::class, 'update']);
    Route::post('/pelanggan/{id}', [PelangganController::class, 'update']); // fallback

    // Notifikasi Jadwal & Kirim WA Operasional
    Route::get('/notifikasi/jadwal', [NotifikasiController::class, 'getJadwalNotifikasi']);
    Route::post('/notifikasi/save-token', [NotifikasiController::class, 'saveToken']);
    Route::post('/notifikasi/kirim-wa', [PublicBookingController::class, 'sendWaReminder']);
});

// Endpoint Khusus Admin & Pemilik (Dashboard, Analisa, Kelola Produk/Unit/Kategori, Hapus Data, Laporan Keuangan, Broadcast FCM)
Route::middleware(['staff.role:admin,pemilik'])->group(function () {
    // Dashboard & Analytics
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/analisa/pelanggan', [KecamatanController::class, 'analisa']);

    // Penghapusan Booking & Pelanggan
    Route::delete('/booking/{id}', [BookingController::class, 'destroy']);
    Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy']);

    // Mutasi Unit, Produk, & Kategori
    Route::post('/produk/{id}/units', [ProdukController::class, 'storeUnit']);
    Route::put('/units/{id}', [ProdukController::class, 'updateUnit']);
    Route::post('/units/{id}', [ProdukController::class, 'updateUnit']);
    Route::delete('/units/{id}', [ProdukController::class, 'destroyUnit']);

    Route::post('/produk', [ProdukController::class, 'store']);
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::post('/produk/{id}', [ProdukController::class, 'update']); // fallback for multipart/form
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);

    Route::post('/kategori', [KategoriController::class, 'store']);
    Route::put('/kategori/{id}', [KategoriController::class, 'update']);
    Route::post('/kategori/{id}', [KategoriController::class, 'update']); // fallback
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy']);

    // Laporan Keuangan (Pemasukan & Pengeluaran)
    Route::get('/laporan/pemasukan', [LaporanController::class, 'pemasukan']);
    Route::get('/laporan/pemasukan/{id}', [LaporanController::class, 'showPemasukan']);
    Route::post('/laporan/pemasukan', [LaporanController::class, 'storePemasukan']);
    Route::put('/laporan/pemasukan/{id}', [LaporanController::class, 'updatePemasukan']);
    Route::post('/laporan/pemasukan/{id}', [LaporanController::class, 'updatePemasukan']); // fallback
    Route::delete('/laporan/pemasukan/{id}', [LaporanController::class, 'destroyPemasukan']);
    Route::get('/laporan/pengeluaran', [LaporanController::class, 'pengeluaran']);
    Route::get('/laporan/pengeluaran/{id}', [LaporanController::class, 'showPengeluaran']);
    Route::post('/laporan/pengeluaran', [LaporanController::class, 'storePengeluaran']);
    Route::put('/laporan/pengeluaran/{id}', [LaporanController::class, 'updatePengeluaran']);
    Route::post('/laporan/pengeluaran/{id}', [LaporanController::class, 'updatePengeluaran']); // fallback
    Route::delete('/laporan/pengeluaran/{id}', [LaporanController::class, 'destroyPengeluaran']);

    // Broadcast Push Notification Firebase Admin
    Route::post('/notifikasi/kirim', [NotifikasiController::class, 'kirimPushNotifikasi']);
    Route::post('/notifikasi/broadcast-hari-ini', [NotifikasiController::class, 'broadcastJadwalHariIni']);
});
