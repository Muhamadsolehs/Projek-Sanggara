<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menghentikan trigger database lawas yang digantikan penuh oleh TransaksiBookingService
     * serta menyesuaikan kolom status/metode pembayaran agar sinkron di MySQL.
     */
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::unprepared('DROP TRIGGER IF EXISTS `trg_after_insert_detail_booking`');
            DB::unprepared('DROP TRIGGER IF EXISTS `trg_after_insert_pembayaran_transaksi`');

            if (Schema::hasTable('booking')) {
                DB::statement("ALTER TABLE `booking` MODIFY COLUMN `metode_bayar_terakhir` VARCHAR(100) NOT NULL DEFAULT 'TUNAI'");
            }
        }
    }

    public function down(): void
    {
        // Trigger lawas sengaja tidak dikembalikan agar tidak menimbulkan pencatatan ganda
    }
};
