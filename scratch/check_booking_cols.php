<?php
require __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

$cols = DB::select('DESCRIBE booking');
foreach ($cols as $c) {
    if (str_contains($c->Field, 'denda')) {
        echo "{$c->Field} | {$c->Type} | Extra: {$c->Extra}\n";
    }
}
