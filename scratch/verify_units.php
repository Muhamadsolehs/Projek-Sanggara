<?php
require __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$units = DB::table('unit_produk')
    ->join('produk', 'unit_produk.id_produk', '=', 'produk.id_produk')
    ->select('unit_produk.*', 'produk.nama_produk')
    ->take(10)
    ->get();

echo "Contoh Unit Produk:\n";
foreach ($units as $u) {
    echo "[{$u->id_unit}] {$u->nama_produk} -> {$u->nama_unit} ({$u->kode_unit}) | Status: {$u->status} | Spec: {$u->detail_spesifikasi}\n";
}

echo "\nContoh Stok Produk:\n";
$prods = DB::table('produk')->take(5)->get();
foreach ($prods as $p) {
    echo "{$p->nama_produk} => Total: {$p->stok_total}, Siap: {$p->stok_siap}, Disewa: {$p->stok_disewa}, Status: {$p->status}\n";
}
