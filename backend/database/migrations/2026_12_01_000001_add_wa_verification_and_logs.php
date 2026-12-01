<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pelanggan')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                if (!Schema::hasColumn('pelanggan', 'no_wa_normalized')) {
                    $table->string('no_wa_normalized', 25)->nullable()->after('no_telepon')->index();
                }
                if (!Schema::hasColumn('pelanggan', 'wa_verified_at')) {
                    $table->timestamp('wa_verified_at')->nullable()->after('no_wa_normalized');
                }
                if (!Schema::hasColumn('pelanggan', 'wa_notif_enabled')) {
                    $table->boolean('wa_notif_enabled')->default(true)->after('wa_verified_at');
                }
            });
        }

        if (!Schema::hasTable('wa_verifications')) {
            Schema::create('wa_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('no_wa', 25)->index();
                $table->string('kode_otp_hash');
                $table->string('mode', 20)->default('register');
                $table->string('nama_pelanggan', 100)->nullable();
                $table->string('nama_kecamatan', 60)->nullable();
                $table->string('kelurahan_desa', 60)->nullable();
                $table->text('alamat_lengkap')->nullable();
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at');
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('wa_notification_logs')) {
            Schema::create('wa_notification_logs', function (Blueprint $table) {
                $table->id();
                $table->unsignedInteger('id_pelanggan')->nullable()->index();
                $table->unsignedInteger('id_booking')->nullable()->index();
                $table->string('no_wa', 25)->index();
                $table->string('tipe', 40)->default('info');
                $table->text('pesan');
                $table->string('provider', 30)->default('sandbox');
                $table->string('status_kirim', 30)->default('sandbox_preview');
                $table->text('response_raw')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_notification_logs');
        Schema::dropIfExists('wa_verifications');

        if (Schema::hasTable('pelanggan')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $cols = [];
                foreach (['no_wa_normalized', 'wa_verified_at', 'wa_notif_enabled'] as $c) {
                    if (Schema::hasColumn('pelanggan', $c)) {
                        $cols[] = $c;
                    }
                }
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
