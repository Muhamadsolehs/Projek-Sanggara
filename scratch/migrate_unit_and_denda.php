<?php
require __DIR__ . '/../backend/vendor/autoload.php';
$app = require_once __DIR__ . '/../backend/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "--- 1. Memeriksa & Membuat Tabel unit_produk ---\n";
DB::statement("
CREATE TABLE IF NOT EXISTS `unit_produk` (
  `id_unit` int unsigned NOT NULL AUTO_INCREMENT,
  `id_produk` int unsigned NOT NULL,
  `nomor_unit` int unsigned NOT NULL COMMENT '1, 2, 3...',
  `kode_unit` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: KT-JAI-01-U1, BN-01-U2',
  `nama_unit` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Contoh: Unit 1, Unit 2, Unit 3',
  `detail_spesifikasi` text COLLATE utf8mb4_unicode_ci COMMENT 'Detail spesifikasi unit: Ukuran, warna, aksesoris, catatan fisik',
  `kondisi` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baik',
  `status` enum('tersedia','dibooking','disewa','perawatan','rusak','hilang') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tersedia',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_unit`),
  UNIQUE KEY `uk_produk_nomor` (`id_produk`, `nomor_unit`),
  UNIQUE KEY `uk_kode_unit` (`kode_unit`),
  KEY `idx_unit_produk` (`id_produk`),
  KEY `idx_unit_status` (`status`),
  CONSTRAINT `fk_unit_produk` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
");
echo "Tabel unit_produk siap.\n";

echo "--- 2. Membuat Views barang & unit_barang ---\n";
DB::statement("CREATE OR REPLACE VIEW `barang` AS SELECT * FROM `produk`;");
DB::statement("CREATE OR REPLACE VIEW `unit_barang` AS SELECT * FROM `unit_produk`;");
echo "Views barang & unit_barang siap.\n";

echo "--- 3. Memeriksa Kolom detail_booking ---\n";
$colsDetail = collect(DB::select("DESCRIBE detail_booking"))->pluck('Field')->toArray();
if (!in_array('id_unit', $colsDetail)) {
    DB::statement("ALTER TABLE `detail_booking` ADD COLUMN `id_unit` int unsigned NULL AFTER `id_produk`;");
}
if (!in_array('nomor_unit', $colsDetail)) {
    DB::statement("ALTER TABLE `detail_booking` ADD COLUMN `nomor_unit` int unsigned NULL AFTER `id_unit`;");
}
if (!in_array('nama_unit', $colsDetail)) {
    DB::statement("ALTER TABLE `detail_booking` ADD COLUMN `nama_unit` varchar(60) NULL AFTER `nomor_unit`;");
}

// Cek foreign key fk_detail_unit
$fks = collect(DB::select("
    SELECT CONSTRAINT_NAME 
    FROM information_schema.TABLE_CONSTRAINTS 
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'detail_booking' AND CONSTRAINT_TYPE = 'FOREIGN KEY'
"))->pluck('CONSTRAINT_NAME')->toArray();

if (!in_array('fk_detail_unit', $fks)) {
    DB::statement("ALTER TABLE `detail_booking` ADD CONSTRAINT `fk_detail_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit_produk` (`id_unit`) ON DELETE SET NULL ON UPDATE CASCADE;");
}
echo "Kolom detail_booking siap.\n";

echo "--- 4. Memeriksa Kolom denda_kehilangan di booking ---\n";
$colsBooking = collect(DB::select("DESCRIBE booking"))->pluck('Field')->toArray();
if (!in_array('denda_kehilangan', $colsBooking)) {
    // Drop total_denda first since it references other columns
    DB::statement("ALTER TABLE `booking` DROP COLUMN `total_denda`;");
    DB::statement("ALTER TABLE `booking` ADD COLUMN `denda_kehilangan` decimal(12,2) NOT NULL DEFAULT '0.00' AFTER `denda_kerusakan`;");
    DB::statement("ALTER TABLE `booking` ADD COLUMN `total_denda` decimal(12,2) GENERATED ALWAYS AS ((`denda_keterlambatan` + `denda_kerusakan` + `denda_kehilangan`)) STORED AFTER `denda_kehilangan`;");
}
if (!in_array('keterangan_denda', $colsBooking)) {
    DB::statement("ALTER TABLE `booking` ADD COLUMN `keterangan_denda` text NULL AFTER `total_denda`;");
}
echo "Kolom denda di booking siap.\n";

echo "--- 5. Seeding Unit untuk Seluruh Produk ---\n";
$produks = DB::table('produk')->get();
$unitSpecs = [
    1 => ['Ukuran M (Standar) - Bahan Sutra Halus, Bordir Lengkap', 'Baik'],
    2 => ['Ukuran L - Payet Rapi, Warna Cerah & Bersih', 'Baik'],
    3 => ['Ukuran XL (Ekstra) - Hiasan Emas, Lengkap Aksesoris', 'Baik'],
];

foreach ($produks as $p) {
    // Buat 3 unit untuk tiap produk: Unit 1, Unit 2, Unit 3
    for ($i = 1; $i <= 3; $i++) {
        $kodeUnit = $p->kode_produk . '-U' . $i;
        $namaUnit = 'Unit ' . $i;
        $spec = $unitSpecs[$i][0];
        $kondisi = $unitSpecs[$i][1];

        // Cek apakah sudah ada unit
        $existing = DB::table('unit_produk')
            ->where('id_produk', $p->id_produk)
            ->where('nomor_unit', $i)
            ->first();

        if (!$existing) {
            DB::table('unit_produk')->insert([
                'id_produk' => $p->id_produk,
                'nomor_unit' => $i,
                'kode_unit' => $kodeUnit,
                'nama_unit' => $namaUnit,
                'detail_spesifikasi' => $spec,
                'kondisi' => $kondisi,
                'status' => 'tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

// Sinkronkan unit dengan booking yang sedang aktif (status_sewa != 'selesai')
$activeBookings = DB::table('booking')
    ->whereNotIn('status_sewa', ['selesai', 'batal'])
    ->pluck('id_booking');

if ($activeBookings->isNotEmpty()) {
    $details = DB::table('detail_booking')
        ->whereIn('id_booking', $activeBookings)
        ->get();

    foreach ($details as $d) {
        // Ambil unit 1 dari produk tersebut untuk dipasangkan ke booking aktif jika belum terisi
        $unit = DB::table('unit_produk')
            ->where('id_produk', $d->id_produk)
            ->where('nomor_unit', 1)
            ->first();

        if ($unit) {
            DB::table('detail_booking')
                ->where('id_detail', $d->id_detail)
                ->update([
                    'id_unit' => $unit->id_unit,
                    'nomor_unit' => $unit->nomor_unit,
                    'nama_unit' => $unit->nama_unit,
                ]);

            DB::table('unit_produk')
                ->where('id_unit', $unit->id_unit)
                ->update(['status' => 'disewa']);
        }
    }
}

echo "--- 6. Sinkronisasi Stok Produk Berdasarkan Unit ---\n";
foreach ($produks as $p) {
    $totalUnit = DB::table('unit_produk')->where('id_produk', $p->id_produk)->where('status', '!=', 'hilang')->count();
    $siapUnit = DB::table('unit_produk')->where('id_produk', $p->id_produk)->where('status', 'tersedia')->count();
    $disewaUnit = DB::table('unit_produk')->where('id_produk', $p->id_produk)->whereIn('status', ['disewa', 'dibooking'])->count();
    $rusakUnit = DB::table('unit_produk')->where('id_produk', $p->id_produk)->where('status', 'rusak')->count();
    $statusBarang = $siapUnit > 0 ? 'tersedia' : 'habis';

    DB::table('produk')->where('id_produk', $p->id_produk)->update([
        'stok_total' => $totalUnit,
        'stok_siap' => $siapUnit,
        'stok_disewa' => $disewaUnit,
        'stok_rusak' => $rusakUnit,
        'status' => $statusBarang,
    ]);
}

echo "--- 7. Memperbarui Trigger trg_after_insert_detail_booking ---\n";
DB::unprepared("
DROP TRIGGER IF EXISTS `trg_after_insert_detail_booking`;
CREATE TRIGGER `trg_after_insert_detail_booking` AFTER INSERT ON `detail_booking` FOR EACH ROW BEGIN
  -- Jika id_unit terisi, ubah status unit menjadi disewa
  IF NEW.id_unit IS NOT NULL THEN
    UPDATE `unit_produk` SET `status` = 'disewa' WHERE `id_unit` = NEW.id_unit;
  ELSE
    -- Jika tidak spesifik unit, tandai unit tersedia pertama dari produk ini menjadi disewa
    UPDATE `unit_produk` 
    SET `status` = 'disewa' 
    WHERE `id_produk` = NEW.id_produk AND `status` = 'tersedia' 
    ORDER BY `nomor_unit` ASC 
    LIMIT 1;
  END IF;

  -- Update stok produk secara akurat dari rekap unit
  UPDATE `produk`
  SET 
    `stok_total` = (SELECT COUNT(*) FROM `unit_produk` WHERE `id_produk` = NEW.id_produk AND `status` != 'hilang'),
    `stok_siap` = (SELECT COUNT(*) FROM `unit_produk` WHERE `id_produk` = NEW.id_produk AND `status` = 'tersedia'),
    `stok_disewa` = (SELECT COUNT(*) FROM `unit_produk` WHERE `id_produk` = NEW.id_produk AND `status` IN ('disewa', 'dibooking')),
    `stok_rusak` = (SELECT COUNT(*) FROM `unit_produk` WHERE `id_produk` = NEW.id_produk AND `status` = 'rusak'),
    `status` = IF((SELECT COUNT(*) FROM `unit_produk` WHERE `id_produk` = NEW.id_produk AND `status` = 'tersedia') > 0, 'tersedia', 'habis')
  WHERE `id_produk` = NEW.id_produk;
END;
");

echo "MIGRASI DATABASE BERHASIL SEMPURNA!\n";
