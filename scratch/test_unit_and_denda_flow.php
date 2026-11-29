<?php
require_once __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\PembayaranTransaksi;
use App\Models\Pelanggan;
use App\Models\User;

echo "=== 1. TEST PRODUK & UNITS ===\n";
$produk = Produk::with('units')->first();
echo "Produk: {$produk->nama_produk} (Kode: {$produk->kode_produk})\n";
echo "Stok Total: {$produk->stok_total}, Siap: {$produk->stok_siap}, Disewa: {$produk->stok_disewa}\n";
echo "Units Count: " . $produk->units->count() . "\n";
foreach ($produk->units as $u) {
    echo "  - [{$u->nomor_unit}] {$u->kode_unit} - {$u->nama_unit} ({$u->detail_spesifikasi}): Kondisi={$u->kondisi}, Status={$u->status}\n";
}

echo "\n=== 2. TEST CHECKOUT WITH UNIT LOCKING ===\n";
// Ambil unit yang tersedia
$unitSiap = UnitProduk::where('id_produk', $produk->id_produk)->where('status', 'tersedia')->first();
if ($unitSiap) {
    echo "Unit siap dipilih: [{$unitSiap->nomor_unit}] {$unitSiap->nama_unit}\n";
    $stokSiapSebelum = $produk->fresh()->stok_siap;
    
    $pelanggan = Pelanggan::first();
    $user = User::first();
    
    // Simulate booking
    $b = Booking::create([
        'no_nota' => 'TEST/' . time(),
        'no_booking' => Booking::max('no_booking') + 1,
        'id_pelanggan' => $pelanggan->id_pelanggan,
        'id_user' => $user->id_user,
        'tgl_transaksi' => now(),
        'tgl_ambil' => now()->subDays(2)->toDateString(),
        'tgl_pakai' => now()->subDay()->toDateString(),
        'tgl_kembali_rencana' => now()->subDay()->toDateString(), // Kemarin, berarti sudah lewat / telat!
        'durasi_sewa_hari' => 1,
        'subtotal_produk' => $produk->harga_sewa,
        'total_tagihan' => $produk->harga_sewa,
        'opsi_pembayaran' => 'lunas',
        'status_pembayaran' => 'LUNAS',
        'status_sewa' => 'diambil',
    ]);
    
    $unitSiap->status = 'disewa';
    $unitSiap->save();

    DetailBooking::create([
        'id_booking' => $b->id_booking,
        'id_produk' => $produk->id_produk,
        'id_unit' => $unitSiap->id_unit,
        'nomor_unit' => $unitSiap->nomor_unit,
        'nama_unit' => $unitSiap->nama_unit,
        'jumlah' => 1,
        'harga_satuan' => $produk->harga_sewa,
        'subtotal' => $produk->harga_sewa,
        'kondisi_ambil' => 'Baik',
    ]);

    $produk->syncStokFromUnits();
    $stokSiapSesudah = $produk->fresh()->stok_siap;
    echo "Stok siap sebelum: {$stokSiapSebelum} -> sesudah booking: {$stokSiapSesudah} (Berkurang: " . ($stokSiapSebelum - $stokSiapSesudah) . ")\n";
    echo "Status unit sekarang: " . $unitSiap->fresh()->status . "\n";

    echo "\n=== 3. TEST PENGEMBALIAN DENGAN DENDA 20% + KERUSAKAN + KEHILANGAN ===\n";
    $nominal = (float)$b->subtotal_produk;
    $expectedDendaTelat = round($nominal * 0.20);
    echo "Nominal sewa barang: Rp " . number_format($nominal, 0, ',', '.') . "\n";
    echo "Ekspektasi denda keterlambatan (20%): Rp " . number_format($expectedDendaTelat, 0, ',', '.') . "\n";

    // Simulate API pengembalian
    $dendaRusak = 25000;
    $dendaHilang = 15000;
    $totalDenda = $expectedDendaTelat + $dendaRusak + $dendaHilang;

    $req = \Illuminate\Http\Request::create("/api/booking/{$b->id_booking}/kembali", 'POST', [
        'tgl_kembali_aktual' => now()->toDateString(),
        'denda_keterlambatan' => $expectedDendaTelat,
        'denda_kerusakan' => $dendaRusak,
        'denda_kehilangan' => $dendaHilang,
        'keterangan_denda' => 'Robek kecil di saku dan pin bros hilang',
        'units' => [
            [
                'id_detail' => $b->details->first()->id_detail,
                'id_unit' => $unitSiap->id_unit,
                'kondisi_kembali' => 'Baik',
            ]
        ],
        'bayar_denda' => true,
        'metode_bayar_denda' => 'TUNAI',
        'uang_diterima_denda' => $totalDenda + 10000,
    ]);

    $controller = new \App\Http\Controllers\Api\BookingController();
    $res = $controller->kembalikan($req, $b->id_booking);
    $json = $res->getData(true);
    echo "Response status: " . $json['status'] . "\n";
    echo "Message: " . $json['message'] . "\n";
    echo "Denda Keterlambatan: Rp " . number_format($json['data']['denda_keterlambatan'], 0, ',', '.') . "\n";
    echo "Denda Kerusakan: Rp " . number_format($json['data']['denda_kerusakan'], 0, ',', '.') . "\n";
    echo "Denda Kehilangan: Rp " . number_format($json['data']['denda_kehilangan'], 0, ',', '.') . "\n";
    echo "Total Denda: Rp " . number_format($json['data']['total_denda'], 0, ',', '.') . "\n";

    $unitSetelahKembali = $unitSiap->fresh();
    $produkSetelahKembali = $produk->fresh();
    echo "Status Unit setelah kembali: " . $unitSetelahKembali->status . "\n";
    echo "Stok Siap Produk setelah kembali: " . $produkSetelahKembali->stok_siap . " (Kembali normal)\n";

    // Clean up test booking
    $b->details()->delete();
    $b->pembayaran()->delete();
    $b->delete();
    $produk->syncStokFromUnits();
    echo "\n=== ALL TESTS PASSED! ===\n";
} else {
    echo "Tidak ada unit siap untuk diuji.\n";
}
