<?php
require __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$trg1 = DB::select('SHOW CREATE TRIGGER trg_after_insert_detail_booking');
echo "=== trg_after_insert_detail_booking ===\n";
echo $trg1[0]->{'SQL Original Statement'} ?? json_encode($trg1);
echo "\n\n";

$trg2 = DB::select('SHOW CREATE TRIGGER trg_after_insert_pembayaran_transaksi');
echo "=== trg_after_insert_pembayaran_transaksi ===\n";
echo $trg2[0]->{'SQL Original Statement'} ?? json_encode($trg2);
echo "\n";
