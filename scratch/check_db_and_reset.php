<?php
require_once __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Produk;
use App\Models\UnitProduk;

echo "DB Connected: " . Illuminate\Support\Facades\DB::connection()->getDatabaseName() . "\n";

// Reset unit test states
UnitProduk::where('status', 'disewa')->update(['status' => 'tersedia']);
foreach (Produk::all() as $p) {
    $p->syncStokFromUnits();
}
echo "All units reset & synced. Total produk: " . Produk::count() . "\n";
