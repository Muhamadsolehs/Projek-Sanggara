<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users') && DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','pemilik','pelanggan') NOT NULL DEFAULT 'kasir'");
        }

        if (Schema::hasTable('pelanggan')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                if (!Schema::hasColumn('pelanggan', 'id_user')) {
                    $table->unsignedInteger('id_user')->nullable()->after('id_pelanggan')->index();
                }
            });
        }

        if (Schema::hasTable('wa_verifications')) {
            Schema::table('wa_verifications', function (Blueprint $table) {
                if (!Schema::hasColumn('wa_verifications', 'password_hash')) {
                    $table->string('password_hash')->nullable()->after('nama_pelanggan');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('wa_verifications') && Schema::hasColumn('wa_verifications', 'password_hash')) {
            Schema::table('wa_verifications', function (Blueprint $table) {
                $table->dropColumn('password_hash');
            });
        }

        if (Schema::hasTable('pelanggan') && Schema::hasColumn('pelanggan', 'id_user')) {
            Schema::table('pelanggan', function (Blueprint $table) {
                $table->dropColumn('id_user');
            });
        }

        if (Schema::hasTable('users') && DB::getDriverName() === 'mysql') {
            DB::statement("UPDATE users SET role = 'kasir' WHERE role = 'pelanggan'");
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('admin','kasir','pemilik') NOT NULL DEFAULT 'kasir'");
        }
    }
};
