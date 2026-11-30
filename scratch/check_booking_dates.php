<?php
require_once __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Booking;

$bookings = Booking::with(['pelanggan', 'details.produk'])->get();
foreach ($bookings as $b) {
    $cust = $b->pelanggan ? $b->pelanggan->nama_pelanggan : 'Umum';
    $prods = $b->details->map(fn($d) => ($d->produk ? $d->produk->nama_produk : '') . ' (' . ($d->nama_unit ?: 'Unit 1') . ')')->join(', ');
    echo "ID: {$b->id_booking} (#{$b->no_booking}) | Cust: {$cust} | Ambil: {$b->tgl_ambil} | Pakai: {$b->tgl_pakai} | Kembali: {$b->tgl_kembali_rencana} | Status: {$b->status_sewa} | Items: {$prods}\n";
}
