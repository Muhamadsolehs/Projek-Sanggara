<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class XssCsrfAndInputValidationTest extends TestCase
{
    private User $admin;
    private User $kasir;
    private Pelanggan $pelanggan;
    private Kategori $kategori;
    private Produk $produk;
    private UnitProduk $unit;
    private string $customerToken;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.whatsapp.mock_mode' => true]);
        Http::fake(['*' => Http::response(['ok' => true], 200)]);
        $this->createSchemaAndFixtures();
    }

    public function test_xss_payloads_and_special_characters_are_stored_safely_and_escaped_in_views(): void
    {
        $this->actingAs($this->admin);

        // 1. Input script pada nama pelanggan
        $xssCustomerName = '<script>alert("xss-cust")</script> Budi & "Ani" \'Sunda\'';
        $resCust = $this->postJson('/api/pelanggan', [
            'nama_pelanggan' => $xssCustomerName,
            'no_telepon' => '081299990001',
            'nama_kecamatan' => 'Purwakarta',
            'kelurahan_desa' => 'Nagri Kaler',
            'alamat_lengkap' => 'Jl. Veteran No. 10 <Blok A>',
        ]);
        $resCust->assertStatus(201)->assertJsonPath('data.nama_pelanggan', $xssCustomerName);

        // 2 & 3. Input HTML berbahaya pada nama barang & script pada deskripsi produk
        $xssProductName = '<img src=x onerror=alert(1)> Kebaya "Brokat" & \'Siger\'';
        $xssProductDesc = '<svg onload=alert(1)> Deskripsi & <tag> "khusus" \'produk\'';
        $resProd = $this->postJson('/api/produk', [
            'nama_produk' => $xssProductName,
            'id_kategori' => $this->kategori->id_kategori,
            'kualitas' => 'Premium <A>',
            'harga_sewa' => 275000,
            'deskripsi' => $xssProductDesc,
        ]);
        $resProd->assertStatus(201);
        $createdProdId = $resProd->json('data.id_produk');

        // 4. Input payload XSS pada kolom catatan (booking online & update booking)
        $xssCatatan = '<script>window.__xss=1</script> Catatan & "Pengambilan" \'Pagi\'';
        $resOnline = $this->withHeader('X-Customer-Token', $this->customerToken)
            ->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'tgl_pakai' => now()->addDays(4)->toDateString(),
                'opsi_pembayaran' => 'dp',
                'catatan' => $xssCatatan,
            ]);
        $resOnline->assertStatus(201);
        $bookingId = $resOnline->json('data.id_booking');

        $this->putJson("/api/booking/{$bookingId}", [
            'catatan' => $xssCatatan . ' [Updated]',
        ])->assertStatus(200);

        // 5. Memuat kembali data yang mengandung karakter khusus & memastikan tidak ada eksekusi HTML mentah di Blade/SSR
        $this->getJson('/api/pelanggan')
            ->assertStatus(200)
            ->assertJsonFragment(['nama_pelanggan' => $xssCustomerName]);

        $this->getJson("/api/produk/{$createdProdId}")
            ->assertStatus(200)
            ->assertJsonPath('data.nama_produk', $xssProductName)
            ->assertJsonPath('data.deskripsi', $xssProductDesc);

        $this->getJson("/api/booking/{$bookingId}")
            ->assertStatus(200)
            ->assertJsonPath('data.catatan', "{$xssCatatan} [Updated]");

        // Cek halaman Landing (SSR @json aman mem-escape '<' / '>' menjadi \u003C / \u003E atau entitas aman)
        $landingHtml = $this->get('/')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('<img src=x onerror=alert(1)>', $landingHtml);
        $this->assertStringContainsString('name="csrf-token"', $landingHtml);

        // Cek halaman Kasir (SSR @json aman dan tidak menyisipkan HTML mentah)
        $kasirHtml = $this->get('/kasir')->assertStatus(200)->getContent();
        $this->assertStringNotContainsString('<script>alert("xss-cust")</script>', $kasirHtml);
        $this->assertStringNotContainsString('<img src=x onerror=alert(1)>', $kasirHtml);
        $this->assertStringContainsString('name="csrf-token"', $kasirHtml);
    }

    public function test_frontend_xss_sinks_and_csrf_headers_are_hardened(): void
    {
        $globalJs = file_get_contents(public_path('js/global.js'));
        $apiJs = file_get_contents(public_path('js/api.js'));
        $notifikasiJs = file_get_contents(public_path('js/notifikasi.js'));

        $this->assertStringContainsString('window.escapeHtml = escapeHtml;', $globalJs);
        $this->assertStringContainsString('textWrap.textContent = String(message', $globalJs);
        $this->assertStringContainsString('X-CSRF-TOKEN', $globalJs);
        $this->assertStringContainsString('X-CSRF-TOKEN', $apiJs);
        $this->assertStringNotContainsString('onclick="SanggaraNotifikasi.kirimWa(${notif.id_booking}', $notifikasiJs);

        // Pastikan seluruh halaman tabel utama menggunakan escapeHtml dan bukan interpolasi mentah
        foreach ([
            'pages/booking-tabel.blade.php',
            'pages/booking-kalender.blade.php',
            'pages/data-nota.blade.php',
            'pages/kelola-pelanggan.blade.php',
            'pages/kelola-produk.blade.php',
            'pages/kelola-unit.blade.php',
            'pages/kelola-kategori.blade.php',
            'pages/laporan-pemasukan.blade.php',
            'pages/laporan-pengeluaran.blade.php',
            'pages/pesanan-tabel.blade.php',
            'pages/nota.blade.php',
        ] as $viewRelPath) {
            $content = file_get_contents(resource_path('views/' . $viewRelPath));
            $this->assertStringContainsString('name="csrf-token"', $content, "Missing csrf-token meta in {$viewRelPath}");
            $this->assertStringContainsString('escapeHtml', $content, "Missing escapeHtml usage in {$viewRelPath}");
        }
    }

    public function test_csrf_protection_blocks_missing_token_and_allows_valid_token_and_exempt_routes(): void
    {
        // Aktifkan simulasi non-unit-test environment agar PreventRequestForgery / VerifyApiSessionCsrf benar-benar menegakkan token CSRF
        $originalEnv = $this->app['env'];
        $this->app['env'] = 'production';

        try {
            // 1. Web POST /login tanpa token CSRF -> 419
            $this->post('/login', [
                'login' => $this->admin->email,
                'password' => 'AdminXss!2026',
            ])->assertStatus(419);

            // 2. Web POST /login dengan token CSRF valid -> berhasil login (302 ke /dashboard)
            $this->startSession();
            $csrfToken = csrf_token();
            $loginRes = $this->post('/login', [
                '_token' => $csrfToken,
                'login' => $this->admin->email,
                'password' => 'AdminXss!2026',
            ]);
            $loginRes->assertRedirect('/dashboard');

            // Refresh token setelah session()->regenerate()
            $sessionCsrfToken = csrf_token();

            // 3. API staf berbasis session/cookie TANPA X-CSRF-TOKEN -> 419
            $this->postJson('/api/pelanggan', [
                'nama_pelanggan' => 'Tanpa CSRF',
                'no_telepon' => '081234567890',
            ])->assertStatus(419);

            // 4. API staf berbasis session/cookie DENGAN X-CSRF-TOKEN valid -> 201 Created
            $this->withHeader('X-CSRF-TOKEN', $sessionCsrfToken)
                ->postJson('/api/pelanggan', [
                    'nama_pelanggan' => 'Dengan CSRF Valid',
                    'no_telepon' => '081234567891',
                ])->assertStatus(201);

            // 5. Public booking via session cookie (tanpa X-Customer-Token header) TANPA CSRF -> 419
            $this->flushHeaders();
            session([
                'customer_id' => $this->pelanggan->id_pelanggan,
                'customer_token' => $this->customerToken,
            ]);
            $this->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'tgl_pakai' => now()->addDays(7)->toDateString(),
                'opsi_pembayaran' => 'dp',
            ])->assertStatus(419);

            // 6. Public booking dengan token stateless header (X-Customer-Token) tidak mewajibkan CSRF -> 201
            $this->withHeader('X-Customer-Token', $this->customerToken)
                ->postJson('/api/public/booking', [
                    'id_produk' => $this->produk->id_produk,
                    'tgl_pakai' => now()->addDays(7)->toDateString(),
                    'opsi_pembayaran' => 'dp',
                ])->assertStatus(201);

            // 7. Webhook eksternal Meta WhatsApp dikecualikan dari CSRF saat signature valid
            config(['services.whatsapp.app_secret' => 'test-app-secret']);
            $payload = ['object' => 'whatsapp_business_account', 'entry' => []];
            $json = json_encode($payload, JSON_THROW_ON_ERROR);
            $signature = 'sha256=' . hash_hmac('sha256', $json, 'test-app-secret');
            $this->call('POST', '/api/webhook/whatsapp', [], [], [], [
                'CONTENT_TYPE' => 'application/json',
                'HTTP_X_HUB_SIGNATURE_256' => $signature,
            ], $json)->assertStatus(200);
        } finally {
            $this->app['env'] = $originalEnv;
        }
    }

    public function test_server_side_input_validation_on_all_main_forms_returns_422_and_accepts_valid_data(): void
    {
        $this->actingAs($this->admin);

        // 1. Form Pelanggan: invalid phone / empty name -> 422 (bukan 500)
        $this->postJson('/api/pelanggan', [
            'nama_pelanggan' => '',
            'no_telepon' => 'abc<script>',
        ])->assertStatus(422)->assertJsonValidationErrors(['nama_pelanggan', 'no_telepon']);

        // 2. Form Produk: harga negatif & deskripsi terlalu panjang -> 422
        $this->postJson('/api/produk', [
            'nama_produk' => 'Produk Invalid',
            'harga_sewa' => -5000,
            'deskripsi' => str_repeat('A', 2005),
        ])->assertStatus(422)->assertJsonValidationErrors(['harga_sewa', 'deskripsi']);

        $validProd = $this->postJson('/api/produk', [
            'nama_produk' => 'Kebaya Valid & Rapi',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 150000,
            'deskripsi' => 'Deskripsi valid',
        ])->assertStatus(201);
        $validProdId = $validProd->json('data.id_produk');

        // Form Edit Produk juga mendukung validasi deskripsi
        $this->putJson("/api/produk/{$validProdId}", [
            'deskripsi' => 'Deskripsi terupdate',
        ])->assertStatus(200);

        // 3. Form Unit Produk: status tidak sah -> 422
        $this->postJson("/api/produk/{$validProdId}/units", [
            'status' => 'hancur_total',
        ])->assertStatus(422)->assertJsonValidationErrors(['status']);

        $this->postJson("/api/produk/{$validProdId}/units", [
            'nama_unit' => 'Unit Tambahan 4',
            'detail_spesifikasi' => 'Ukuran XXL',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ])->assertStatus(201);

        // 4. Form Kategori: nama kosong -> 422, valid -> 201
        $this->postJson('/api/kategori', [
            'nama_kategori' => '',
        ])->assertStatus(422)->assertJsonValidationErrors(['nama_kategori']);

        $this->postJson('/api/kategori', [
            'nama_kategori' => 'Aksesoris Pengantin',
            'deskripsi' => 'Siger & mahkota',
        ])->assertStatus(201);

        // 5. Form Laporan Pemasukan & Pengeluaran: metode invalid & nominal negatif -> 422
        $this->postJson('/api/laporan/pemasukan', [
            'tanggal' => '2026-12-04',
            'kategori_pemasukan' => 'Lainnya',
            'nominal' => -100,
            'metode_pembayaran' => 'CRYPTO',
        ])->assertStatus(422)->assertJsonValidationErrors(['nominal', 'metode_pembayaran']);

        $this->postJson('/api/laporan/pemasukan', [
            'tanggal' => '2026-12-04',
            'kategori_pemasukan' => 'Lainnya',
            'nominal' => 50000,
            'metode_pembayaran' => 'TUNAI',
            'keterangan' => 'Pemasukan tambahan valid',
        ])->assertStatus(201);

        $this->postJson('/api/laporan/pengeluaran', [
            'tanggal' => '2026-12-04',
            'kategori_beban' => 'Laundry',
            'nominal' => -10,
            'metode_pembayaran' => 'TUNAI',
            'pic_staf' => 'Kasir',
        ])->assertStatus(422)->assertJsonValidationErrors(['nominal']);

        $this->postJson('/api/laporan/pengeluaran', [
            'tanggal' => '2026-12-04',
            'kategori_beban' => 'Laundry',
            'nominal' => 35000,
            'metode_pembayaran' => 'TUNAI',
            'pic_staf' => 'Admin',
            'keterangan' => 'Cuci kebaya mingguan',
        ])->assertStatus(201);

        // 6. Form Kasir Checkout & Edit Booking: validasi server-side bekerja penuh
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(10)->toDateString(),
            'tgl_pakai' => now()->addDays(11)->toDateString(),
            'opsi_pembayaran' => 'invalid',
            'metode_bayar' => 'TUNAI',
            'items' => [],
        ])->assertStatus(422)->assertJsonValidationErrors(['opsi_pembayaran', 'items']);

        $checkoutRes = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(10)->toDateString(),
            'tgl_pakai' => now()->addDays(11)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);

        $idBooking = $checkoutRes->json('data.id_booking');
        $this->putJson("/api/booking/{$idBooking}", [
            'status_sewa' => 'status_ngawur',
        ])->assertStatus(422)->assertJsonValidationErrors(['status_sewa']);
    }

    private function createSchemaAndFixtures(): void
    {
        foreach ([
            'wa_notification_logs',
            'wa_verifications',
            'laporan_pengeluaran',
            'laporan_pemasukan',
            'pembayaran_transaksi',
            'detail_booking',
            'booking',
            'unit_produk',
            'produk',
            'kategori',
            'pelanggan',
            'users',
        ] as $table) {
            Schema::dropIfExists($table);
        }

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('kasir');
            $table->string('status')->default('aktif');
            $table->string('no_telepon')->nullable();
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

        Schema::create('pelanggan', function (Blueprint $table) {
            $table->increments('id_pelanggan');
            $table->string('kode_pelanggan')->nullable();
            $table->string('nama_pelanggan');
            $table->string('no_telepon');
            $table->string('no_wa_normalized')->nullable();
            $table->string('password')->nullable();
            $table->boolean('wa_verified')->default(true);
            $table->timestamp('wa_verified_at')->nullable();
            $table->boolean('wa_notif_enabled')->default(true);
            $table->string('portal_token', 80)->nullable();
            $table->string('nama_kecamatan')->nullable();
            $table->string('kelurahan_desa')->nullable();
            $table->string('alamat_lengkap')->nullable();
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
            $table->string('no_nota')->unique();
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
            'nama_lengkap' => 'Admin XSS',
            'email' => 'admin.xss@test.local',
            'password' => Hash::make('AdminXss!2026'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->kasir = User::create([
            'nama_lengkap' => 'Kasir XSS',
            'email' => 'kasir.xss@test.local',
            'password' => Hash::make('KasirXss!2026'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'CUST-XSS-1',
            'nama_pelanggan' => 'Pelanggan Uji XSS',
            'no_telepon' => '628123000111',
            'no_wa_normalized' => '628123000111',
            'nama_kecamatan' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);
        $this->pelanggan->wa_verified = true;
        $this->pelanggan->wa_verified_at = now();
        $this->pelanggan->wa_notif_enabled = false;
        $this->pelanggan->save();

        $payload = base64_encode(json_encode(['id' => $this->pelanggan->id_pelanggan, 'exp' => time() + 3600]));
        $this->customerToken = $payload . '.' . hash_hmac('sha256', $payload, (string)config('app.key'));

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Kebaya',
            'slug' => 'kebaya',
        ]);

        $this->produk = Produk::create([
            'kode_produk' => 'XSS-01',
            'id_kategori' => $this->kategori->id_kategori,
            'nama_produk' => 'Kebaya Uji XSS',
            'harga_sewa' => 200000,
            'denda_per_hari' => 25000,
            'stok_total' => 1,
            'stok_siap' => 1,
            'status' => 'tersedia',
        ]);

        $this->unit = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'XSS-01-U1',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);
    }
}
