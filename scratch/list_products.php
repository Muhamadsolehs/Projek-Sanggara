<?php
require __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;

$prods = Produk::all();
foreach ($prods as $p) {
    echo "ID: {$p->id_produk} | KODE: {$p->kode_produk} | NAMA: {$p->nama_produk} | STOK: {$p->stok_total} / SIAP: {$p->stok_siap} | STATUS: {$p->status}\n";
}
