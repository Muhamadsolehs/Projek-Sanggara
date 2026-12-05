<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kategori;
use App\Models\LaporanPemasukan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthAndRbacSecurityTest extends TestCase
{
    private User $admin;
    private User $pemilik;
    private User $kasir;
    private User $pelangganUser;
    private User $nonaktifStaff;
    private Pelanggan $pelanggan;
    private Produk $produk;
    private UnitProduk $unit;
    private Kategori $kategori;
    private Booking $booking;

    protected function setUp(): void
    {
        parent::setUp();

        $this->createSchemaAndFixtures();
        RateLimiter::clear('login');
    }

    public function test_unauthenticated_guest_is_blocked_from_staff_pages_and_internal_apis(): void
    {
        // Admin & Kasir Web pages must redirect guest to /login
        foreach ([
            '/dashboard',
            '/kasir',
            '/booking-kalender',
            '/booking-tabel',
            '/pesanan-tabel',
            '/data-nota',
            '/nota',
            '/kelola-produk',
            '/tambah-produk',
            '/kelola-unit',
            '/kelola-kategori',
            '/tambah-kategori',
            '/kelola-pelanggan',
            '/tambah-pelanggan',
            '/laporan-pemasukan',
            '/laporan-pengeluaran',
            '/analisa-keuangan',
            '/analisa-pelanggan',
        ] as $webRoute) {
            $this->get($webRoute)->assertRedirect('/login');
        }

        // Protected APIs must return 401
        $this->getJson('/api/dashboard')->assertStatus(401);
        $this->getJson('/api/analisa/pelanggan')->assertStatus(401);
        $this->getJson('/api/nota')->assertStatus(401);
        $this->getJson('/api/nota/' . $this->booking->id_booking)->assertStatus(401);
        $this->postJson('/api/nota/bayar', [])->assertStatus(401);
        $this->getJson('/api/booking')->assertStatus(401);
        $this->postJson('/api/kasir/checkout', [])->assertStatus(401);
        $this->getJson('/api/produk')->assertStatus(401);
        $this->postJson('/api/produk', [])->assertStatus(401);
        $this->getJson('/api/pelanggan')->assertStatus(401);
        $this->postJson('/api/kategori', ['nama_kategori' => 'Bypass'])->assertStatus(401);
        $this->getJson('/api/laporan/pemasukan')->assertStatus(401);
        $this->getJson('/api/notifikasi/jadwal')->assertStatus(401);
        $this->postJson('/api/notifikasi/kirim', [])->assertStatus(401);

        // Public landing & catalog APIs remain accessible
        $this->get('/')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->getJson('/api/ping')->assertStatus(200);
        $this->getJson('/api/kasir/produk')->assertStatus(200);
        $this->getJson('/api/kategori')->assertStatus(200);
        $this->getJson('/api/kecamatan')->assertStatus(200);
    }

    public function test_staff_password_backdoor_and_inactive_accounts_are_rejected(): void
    {
        // Backdoor 'Sandi123!' must be rejected on all staff roles
        foreach ([$this->admin, $this->pemilik, $this->kasir] as $staff) {
            $this->post('/login', [
                'login' => $staff->email,
                'password' => 'Sandi123!',
            ])->assertRedirect();

            $this->assertGuest();
        }

        // Inactive user cannot login even with valid password
        $this->post('/login', [
            'login' => $this->nonaktifStaff->email,
            'password' => 'Nonaktif!2026',
        ])->assertRedirect();
        $this->assertGuest();

        // Active existing session whose user becomes inactive is blocked by middleware
        $this->actingAs($this->nonaktifStaff)
            ->getJson('/api/nota')
            ->assertStatus(403);
    }

    public function test_pelanggan_role_cannot_access_staff_pages_or_internal_apis(): void
    {
        $this->actingAs($this->pelangganUser);

        $this->get('/dashboard')->assertRedirect('/pelanggan');
        $this->get('/kasir')->assertRedirect('/pelanggan');
        $this->get('/laporan-pemasukan')->assertRedirect('/pelanggan');

        $this->getJson('/api/dashboard')->assertStatus(403);
        $this->getJson('/api/pelanggan')->assertStatus(403);
        $this->getJson('/api/nota')->assertStatus(403);
        $this->getJson('/api/laporan/pemasukan')->assertStatus(403);
        $this->postJson('/api/kategori', ['nama_kategori' => 'Escalate'])->assertStatus(403);
        $this->postJson('/api/kasir/checkout', [])->assertStatus(403);
        $this->deleteJson('/api/booking/' . $this->booking->id_booking)->assertStatus(403);
    }

    public function test_kasir_can_access_operational_routes_but_is_forbidden_from_admin_routes(): void
    {
        // Login redirect for kasir lands on /kasir
        $this->post('/login', [
            'login' => $this->kasir->email,
            'password' => 'KasirPass!2026',
        ])->assertRedirect('/kasir');
        $this->assertAuthenticatedAs($this->kasir);

        // Operational web pages allowed (200 OK)
        foreach ([
            '/kasir',
            '/booking-kalender',
            '/booking-tabel',
            '/pesanan-tabel',
            '/data-nota',
            '/nota',
            '/kelola-unit',
            '/kelola-pelanggan',
            '/tambah-pelanggan',
        ] as $okPage) {
            $this->get($okPage)->assertStatus(200);
        }

        // Admin/Owner-only web pages denied (403 Forbidden)
        foreach ([
            '/dashboard',
            '/laporan-pemasukan',
            '/laporan-pengeluaran',
            '/analisa-keuangan',
            '/analisa-pelanggan',
            '/kelola-produk',
            '/tambah-produk',
            '/kelola-kategori',
            '/tambah-kategori',
        ] as $forbiddenPage) {
            $this->get($forbiddenPage)->assertStatus(403);
        }

        // Operational APIs allowed
        $this->getJson('/api/nota')->assertStatus(200);
        $this->getJson('/api/booking')->assertStatus(200);
        $this->getJson('/api/pesanan')->assertStatus(200);
        $this->getJson('/api/pelanggan')->assertStatus(200);
        $this->getJson('/api/produk')->assertStatus(200);
        $this->getJson('/api/units')->assertStatus(200);
        $this->getJson('/api/produk/' . $this->produk->id_produk . '/units')->assertStatus(200);
        $this->getJson('/api/notifikasi/jadwal')->assertStatus(200);

        // Admin/Owner-only APIs strictly denied (403 Forbidden)
        $this->getJson('/api/dashboard')->assertStatus(403);
        $this->getJson('/api/analisa/pelanggan')->assertStatus(403);
        $this->getJson('/api/laporan/pemasukan')->assertStatus(403);
        $this->postJson('/api/laporan/pemasukan', [])->assertStatus(403);
        $this->getJson('/api/laporan/pengeluaran')->assertStatus(403);
        $this->postJson('/api/laporan/pengeluaran', [])->assertStatus(403);
        $this->postJson('/api/produk', ['nama_produk' => 'Blocked'])->assertStatus(403);
        $this->putJson('/api/produk/' . $this->produk->id_produk, [])->assertStatus(403);
        $this->deleteJson('/api/produk/' . $this->produk->id_produk)->assertStatus(403);
        $this->postJson('/api/produk/' . $this->produk->id_produk . '/units', [])->assertStatus(403);
        $this->putJson('/api/units/' . $this->unit->id_unit, [])->assertStatus(403);
        $this->deleteJson('/api/units/' . $this->unit->id_unit)->assertStatus(403);
        $this->postJson('/api/kategori', ['nama_kategori' => 'Blocked'])->assertStatus(403);
        $this->deleteJson('/api/kategori/' . $this->kategori->id_kategori)->assertStatus(403);
        $this->deleteJson('/api/booking/' . $this->booking->id_booking)->assertStatus(403);
        $this->deleteJson('/api/pelanggan/' . $this->pelanggan->id_pelanggan)->assertStatus(403);
        $this->postJson('/api/notifikasi/kirim', ['judul' => 'Test', 'pesan' => 'Test'])->assertStatus(403);
        $this->postJson('/api/notifikasi/broadcast-hari-ini')->assertStatus(403);
    }

    public function test_admin_and_pemilik_redirect_to_dashboard_and_can_access_admin_resources(): void
    {
        foreach ([
            [$this->admin, 'AdminPass!2026'],
            [$this->pemilik, 'PemilikPass!2026'],
        ] as [$staff, $pwd]) {
            $this->post('/login', [
                'login' => $staff->email,
                'password' => $pwd,
            ])->assertRedirect('/dashboard');

            $this->assertAuthenticatedAs($staff);
            $this->get('/laporan-pemasukan')->assertStatus(200);
            $this->get('/kelola-produk')->assertStatus(200);
            $this->get('/analisa-pelanggan')->assertStatus(200);
            $this->getJson('/api/analisa/pelanggan')->assertStatus(200);
            $this->getJson('/api/laporan/pemasukan')->assertStatus(200);
            $this->getJson('/api/laporan/pengeluaran')->assertStatus(200);

            $this->get('/logout')->assertRedirect('/');
        }
    }

    public function test_login_and_otp_endpoints_enforce_rate_limiting(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => $this->admin->email,
                'password' => 'WrongPass' . $i,
            ])->assertStatus(302);
        }

        // 6th attempt within 1 minute triggers HTTP 429 Too Many Requests
        $this->post('/login', [
            'login' => $this->admin->email,
            'password' => 'WrongPassFinal',
        ])->assertStatus(429);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.10'])
            ->post('/login', [
                'login' => $this->admin->email,
                'password' => 'AdminPass!2026',
            ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
        $this->get('/logout')->assertRedirect('/');

        // OTP request rate limiter also triggers 429 after 5 attempts
        config(['services.whatsapp.mock_mode' => true]);
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/public/customer/request-otp', [
                'mode' => 'login',
                'no_wa' => '081299990001',
            ]);
        }

        $this->postJson('/api/public/customer/request-otp', [
            'mode' => 'login',
            'no_wa' => '081299990001',
        ])->assertStatus(429);

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.11'])
            ->postJson('/api/public/customer/request-otp', [
                'mode' => 'register',
                'no_wa' => '081299990002',
                'nama_pelanggan' => 'OTP Different IP',
            ])->assertOk()
            ->assertJsonPath('status', 'success');
    }

    public function test_tahap2_authentication_hardening_covers_all_mandatory_login_cases(): void
    {
        // 1. Login dengan password benar (email case-insensitive & nama lengkap)
        $this->post('/login', [
            'login' => 'ADMIN@RBAC.TEST',
            'password' => 'AdminPass!2026',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($this->admin);
        $this->get('/logout')->assertRedirect('/');

        $this->post('/login', [
            'login' => 'Pelanggan SBF',
            'password' => 'CustPass!2026',
        ])->assertRedirect('/pelanggan');
        $this->assertAuthenticatedAs($this->pelangganUser);
        $this->get('/logout')->assertRedirect('/');

        // 2. Login dengan password salah
        $this->post('/login', [
            'login' => $this->kasir->email,
            'password' => 'SalahTotal999!',
        ])->assertRedirect();
        $this->assertGuest();

        // 3. Login menggunakan password bawaan 'Sandi123!' bahkan jika hash DB kosong/invalid/non-standard
        $legacyWeakUser = User::create([
            'nama_lengkap' => 'Staf Hash Lama',
            'email' => 'legacy.staff@rbac.test',
            'password' => '$2y$10$invalidOrLegacyHashStringWithoutMatchingSandi123!',
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $this->post('/login', [
            'login' => $legacyWeakUser->email,
            'password' => 'Sandi123!',
        ])->assertRedirect();
        $this->assertGuest();

        // 4. Login dengan akun tidak aktif (status = 'nonaktif') walaupun password benar
        $this->post('/login', [
            'login' => $this->nonaktifStaff->email,
            'password' => 'Nonaktif!2026',
        ])->assertRedirect();
        $this->assertGuest();

        // 5. Login dengan username / email yang tidak terdaftar
        $this->post('/login', [
            'login' => 'tidak.terdaftar@rbac.test',
            'password' => 'AdminPass!2026',
        ])->assertRedirect();
        $this->assertGuest();

        // 6. Login setelah beberapa kali percobaan gagal -> HTTP 429
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => $this->pemilik->email,
                'password' => 'PercobaanSalah' . $i,
            ])->assertStatus(302);
        }
        $this->post('/login', [
            'login' => $this->pemilik->email,
            'password' => 'PemilikPass!2026',
        ])->assertStatus(429);
        $this->assertGuest();
    }

    public function test_tahap2_otp_flow_cannot_reset_staff_account_and_masks_otp_in_logs(): void
    {
        // Hubungkan sementara data pelanggan ke user staf untuk menguji pertahanan terhadap account takeover
        $staffCust = Pelanggan::create([
            'id_user' => $this->admin->id_user,
            'kode_pelanggan' => 'CUST-STAFF-1',
            'nama_pelanggan' => 'Admin SBF',
            'no_telepon' => '081200009999',
            'no_wa_normalized' => '6281200009999',
            'nama_kecamatan' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);

        config(['services.whatsapp.mock_mode' => true]);

        // Upaya request OTP berpassword pada nomor yang tertaut ke admin harus ditolak 403
        $this->postJson('/api/public/customer/request-otp', [
            'mode' => 'register',
            'no_wa' => '081200009999',
            'nama_pelanggan' => 'Hijacker',
            'password' => 'AmbilAlih123!',
            'require_password' => true,
        ])->assertStatus(403);

        // Bahkan bila record WaVerification memiliki password_hash di DB, verify-otp menolak mengubah akun staf
        \App\Models\WaVerification::create([
            'no_wa' => '6281200009999',
            'kode_otp_hash' => Hash::make('445566'),
            'mode' => 'register',
            'nama_pelanggan' => 'Hijacker',
            'password_hash' => Hash::make('AmbilAlih123!'),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081200009999',
            'otp' => '445566',
        ])->assertStatus(403);

        // Password admin tetap utuh dan masih memakai AdminPass!2026
        $this->assertTrue(Hash::check('AdminPass!2026', $this->admin->fresh()->password));

        // Pastikan pengiriman OTP sandbox tidak menyimpan kode OTP 6 digit mentah ke WaNotificationLog
        $wa = app(\App\Services\WhatsAppService::class);
        $wa->sendOtp('081277778888', '987654', 'Tester');
        $latestLog = \App\Models\WaNotificationLog::latest('id')->firstOrFail();
        $this->assertStringNotContainsString('987654', $latestLog->pesan);
        $this->assertStringContainsString('******', $latestLog->pesan);
    }

    private function createSchemaAndFixtures(): void
    {
        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('kasir');
            $table->string('no_telepon')->nullable();
            $table->string('foto_profil')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori');
            $table->string('slug')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('kecamatan', function (Blueprint $table) {
            $table->increments('id_kecamatan');
            $table->string('nama_kecamatan');
            $table->string('zona_wilayah')->nullable();
            $table->integer('target_pasar')->default(0);
        });

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->unsignedInteger('id_user')->nullable()->unique();
            $table->string('kode_pelanggan')->nullable();
            $table->string('nama_pelanggan');
            $table->string('no_telepon');
            $table->string('no_wa_normalized', 25)->nullable()->index();
            $table->timestamp('wa_verified_at')->nullable();
            $table->boolean('wa_notif_enabled')->default(true);
            $table->unsignedInteger('id_kecamatan')->nullable();
            $table->string('nama_kecamatan')->nullable();
            $table->string('kelurahan_desa')->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->integer('total_transaksi')->default(0);
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->string('kode_produk')->nullable();
            $table->unsignedInteger('id_kategori')->nullable();
            $table->string('nama_produk');
            $table->string('kualitas')->nullable();
            $table->decimal('harga_sewa', 12, 2)->default(0);
            $table->decimal('denda_per_hari', 12, 2)->default(0);
            $table->integer('stok_total')->default(0);
            $table->integer('stok_siap')->default(0);
            $table->integer('stok_disewa')->default(0);
            $table->integer('stok_cuci')->default(0);
            $table->integer('stok_rusak')->default(0);
            $table->string('foto_produk')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });

        Schema::create('unit_produk', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->unsignedInteger('id_produk');
            $table->integer('nomor_unit')->default(1);
            $table->string('kode_unit')->nullable();
            $table->string('nama_unit');
            $table->string('detail_spesifikasi')->nullable();
            $table->string('kondisi')->default('Baik');
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });

        Schema::create('booking', function (Blueprint $table) {
            $table->increments('id_booking');
            $table->string('no_nota');
            $table->integer('no_booking');
            $table->unsignedInteger('id_pelanggan');
            $table->unsignedInteger('id_user')->nullable();
            $table->timestamp('tgl_transaksi')->nullable();
            $table->date('tgl_ambil')->nullable();
            $table->date('tgl_pakai')->nullable();
            $table->date('tgl_kembali_rencana')->nullable();
            $table->date('tgl_kembali_aktual')->nullable();
            $table->integer('durasi_sewa_hari')->default(1);
            $table->decimal('subtotal_produk', 12, 2)->default(0);
            $table->decimal('total_tagihan', 12, 2)->default(0);
            $table->string('opsi_pembayaran')->default('dp');
            $table->decimal('persentase_dp', 5, 2)->default(25);
            $table->decimal('total_dp', 12, 2)->default(0);
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->decimal('sisa_tagihan', 12, 2)->default(0);
            $table->string('metode_bayar_dp')->nullable();
            $table->string('metode_bayar_pelunasan')->nullable();
            $table->string('metode_bayar_terakhir')->nullable();
            $table->string('status_pembayaran')->default('DP');
            $table->string('status_sewa')->default('booking');
            $table->decimal('denda_keterlambatan', 12, 2)->default(0);
            $table->decimal('denda_kerusakan', 12, 2)->default(0);
            $table->decimal('denda_kehilangan', 12, 2)->default(0);
            $table->text('keterangan_denda')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('detail_booking', function (Blueprint $table) {
            $table->increments('id_detail');
            $table->unsignedInteger('id_booking');
            $table->unsignedInteger('id_produk');
            $table->unsignedInteger('id_unit')->nullable();
            $table->integer('nomor_unit')->default(1);
            $table->string('nama_unit')->nullable();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga_satuan', 12, 2)->default(0);
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->string('kondisi_ambil')->nullable();
            $table->string('kondisi_kembali')->nullable();
            $table->timestamps();
        });

        Schema::create('pembayaran_transaksi', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->string('no_bukti_bayar');
            $table->unsignedInteger('id_booking');
            $table->timestamp('tgl_bayar')->nullable();
            $table->string('jenis_pembayaran');
            $table->decimal('jumlah_bayar', 12, 2)->default(0);
            $table->decimal('uang_diterima', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('metode_bayar');
            $table->unsignedInteger('id_user')->nullable();
            $table->string('keterangan')->nullable();
        });

        Schema::create('laporan_pemasukan', function (Blueprint $table) {
            $table->increments('id_pemasukan');
            $table->string('no_transaksi');
            $table->unsignedInteger('id_booking')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('kategori_pemasukan')->nullable();
            $table->decimal('nominal', 12, 2)->default(0);
            $table->string('metode_pembayaran')->nullable();
            $table->unsignedInteger('id_user')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('laporan_pengeluaran', function (Blueprint $table) {
            $table->increments('id_pengeluaran');
            $table->string('no_transaksi');
            $table->date('tanggal')->nullable();
            $table->string('kategori_beban')->nullable();
            $table->decimal('nominal', 12, 2)->default(0);
            $table->string('metode_pembayaran')->nullable();
            $table->string('pic_staf')->nullable();
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        Schema::create('wa_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('no_wa', 25)->index();
            $table->string('kode_otp_hash');
            $table->string('mode', 20)->default('register');
            $table->string('nama_pelanggan', 100)->nullable();
            $table->string('password_hash')->nullable();
            $table->string('nama_kecamatan', 60)->nullable();
            $table->string('kelurahan_desa', 60)->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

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

        $this->admin = User::create([
            'nama_lengkap' => 'Admin SBF',
            'email' => 'admin@rbac.test',
            'password' => Hash::make('AdminPass!2026'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->pemilik = User::create([
            'nama_lengkap' => 'Pemilik SBF',
            'email' => 'pemilik@rbac.test',
            'password' => Hash::make('PemilikPass!2026'),
            'role' => 'pemilik',
            'status' => 'aktif',
        ]);

        $this->kasir = User::create([
            'nama_lengkap' => 'Kasir SBF',
            'email' => 'kasir@rbac.test',
            'password' => Hash::make('KasirPass!2026'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->nonaktifStaff = User::create([
            'nama_lengkap' => 'Staf Nonaktif',
            'email' => 'nonaktif@rbac.test',
            'password' => Hash::make('Nonaktif!2026'),
            'role' => 'kasir',
            'status' => 'nonaktif',
        ]);

        $this->pelangganUser = User::create([
            'nama_lengkap' => 'Pelanggan SBF',
            'email' => 'pelanggan@rbac.test',
            'password' => Hash::make('CustPass!2026'),
            'role' => 'pelanggan',
            'status' => 'aktif',
        ]);

        $this->pelanggan = Pelanggan::create([
            'id_user' => $this->pelangganUser->id_user,
            'kode_pelanggan' => 'CUST-RBAC-1',
            'nama_pelanggan' => 'Pelanggan SBF',
            'no_telepon' => '081200001111',
            'no_wa_normalized' => '6281200001111',
            'nama_kecamatan' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);

        $this->kategori = Kategori::create(['nama_kategori' => 'Kebaya', 'slug' => 'kebaya']);
        $this->produk = Produk::create([
            'kode_produk' => 'RBAC-01',
            'id_kategori' => $this->kategori->id_kategori,
            'nama_produk' => 'Kebaya RBAC Test',
            'harga_sewa' => 150000,
            'stok_total' => 1,
            'stok_siap' => 1,
            'status' => 'tersedia',
        ]);
        $this->unit = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'RBAC-01-U1',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);
        $this->booking = Booking::create([
            'no_nota' => 'CS/RBAC/0001',
            'no_booking' => 1,
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now(),
            'tgl_ambil' => now()->addDays(2)->toDateString(),
            'tgl_pakai' => now()->addDays(3)->toDateString(),
            'tgl_kembali_rencana' => now()->addDays(4)->toDateString(),
            'total_tagihan' => 150000,
            'total_dp' => 37500,
            'total_bayar' => 37500,
            'sisa_tagihan' => 112500,
            'status_pembayaran' => 'DP',
            'status_sewa' => 'booking',
        ]);

        LaporanPemasukan::create([
            'no_transaksi' => 'BKK-RBAC-1',
            'id_booking' => $this->booking->id_booking,
            'tanggal' => now()->toDateString(),
            'kategori_pemasukan' => 'Sewa Busana',
            'nominal' => 37500,
            'metode_pembayaran' => 'TUNAI',
            'id_user' => $this->kasir->id_user,
        ]);
    }
}
