<?php
require_once __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;

// Booking #2: ubah tanggal ambil ke hari ini (30 Nov 2026) agar ada notifikasi Pengambilan Hari Ini
$b2 = Booking::where('no_booking', 2)->first();
if ($b2) {
    $b2->tgl_ambil = '2026-11-30';
    $b2->tgl_pakai = '2026-12-01';
    $b2->tgl_kembali_rencana = '2026-12-02';
    $b2->status_sewa = 'booking';
    $b2->save();
    echo "Booking #2 updated: Ambil Hari Ini (30 Nov 2026)\n";
}

// Booking #3: ubah status ke diambil dan tanggal kembali ke hari ini (30 Nov 2026) agar ada notifikasi Pengembalian Hari Ini
$b3 = Booking::where('no_booking', 3)->first();
if ($b3) {
    $b3->tgl_ambil = '2026-11-28';
    $b3->tgl_pakai = '2026-11-29';
    $b3->tgl_kembali_rencana = '2026-11-30';
    $b3->status_sewa = 'diambil';
    $b3->save();
    echo "Booking #3 updated: Kembali Hari Ini (30 Nov 2026)\n";
}
