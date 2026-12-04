<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use App\Services\TransaksiBookingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class ConcurrencyAndDoubleBookingTest extends TestCase
{
    private User $kasir;
    private Pelanggan $pelanggan1;
    private Pelanggan $pelanggan2;
    private Pelanggan $pelanggan3;
    private string $token1 = 'conc-cust-token-1';
    private string $token2 = 'conc-cust-token-2';
    private string $token3 = 'conc-cust-token-3';
    private Produk $produk;
    private UnitProduk $unit1;
    private UnitProduk $unit2;

    protected function setUp(): void
    {
        parent::setUp();

        config(['services.whatsapp.mock_mode' => true]);
        Http::fake(['*' => Http::response(['ok' => true], 200)]);
        $this->createSchemaAndFixtures();
    }

    public function test_same_costume_model_allocates_different_physical_units_and_rejects_third_overlap(): void
    {
        $tglPakai = now()->toDateString();

        // Pelanggan 1 booking online -> dapat unit 1
        $res1 = $this->withHeader('X-Customer-Token', $this->token1)
            ->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'tgl_pakai' => $tglPakai,
                'opsi_pembayaran' => 'dp',
            ]);
        $res1->assertStatus(201)->assertJsonPath('data.unit', 'Unit 1');

        // Pelanggan 2 booking online untuk model kostum sama -> otomatis dialokasikan unit 2
        $res2 = $this->withHeader('X-Customer-Token', $this->token2)
            ->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'tgl_pakai' => $tglPakai,
                'opsi_pembayaran' => 'lunas',
            ]);
        $res2->assertStatus(201)->assertJsonPath('data.unit', 'Unit 2');

        // Pelanggan 3 mencoba booking periode yang bertabrakan -> ditolak 409 Conflict
        $res3 = $this->withHeader('X-Customer-Token', $this->token3)
            ->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'tgl_pakai' => now()->addDay()->toDateString(),
                'opsi_pembayaran' => 'dp',
            ]);
        $res3->assertStatus(409);

        // Cek sinkronisasi status unit dan agregat stok produk (booking mencakup hari ini)
        $this->unit1->refresh();
        $this->unit2->refresh();
        $this->produk->refresh();
        $this->assertSame('disewa', $this->unit1->status);
        $this->assertSame('disewa', $this->unit2->status);
        $this->assertSame(2, (int)$this->produk->stok_total);
        $this->assertSame(0, (int)$this->produk->stok_siap);
        $this->assertSame(2, (int)$this->produk->stok_disewa);
        $this->assertSame('habis', $this->produk->status);
    }

    public function test_non_overlapping_periods_can_reuse_same_unit_and_overlapping_specific_unit_fails(): void
    {
        $this->actingAs($this->kasir);

        $periodA = now()->addDays(4)->toDateString(); // rentang: +3 .. +5
        $periodOverlap = now()->addDays(5)->toDateString(); // rentang: +4 .. +6 (bentrok!)
        $periodNonOverlap = now()->addDays(8)->toDateString(); // rentang: +7 .. +9 (aman!)

        // Booking 1: Unit 1 pada periodA
        $resA = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'tgl_ambil' => now()->addDays(3)->toDateString(),
            'tgl_pakai' => $periodA,
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ]);
        $resA->assertStatus(200);

        // Booking bentrok pada Unit 1 -> 409 Conflict
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => $periodOverlap,
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 50000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(409);

        // Booking tidak bertabrakan pada Unit 1 -> berhasil (200)
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'tgl_ambil' => now()->addDays(7)->toDateString(),
            'tgl_pakai' => $periodNonOverlap,
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 50000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);

        // Untuk booking masa depan, unit hari ini harus tetap 'tersedia' & stok_siap = 2
        $this->unit1->refresh();
        $this->produk->refresh();
        $this->assertSame('tersedia', $this->unit1->status);
        $this->assertSame(2, (int)$this->produk->stok_siap);
    }

    public function test_single_cart_auto_picks_distinct_units_without_duplicating(): void
    {
        $this->actingAs($this->kasir);

        $res = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'tgl_ambil' => now()->addDays(5)->toDateString(),
            'tgl_pakai' => now()->addDays(6)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 400000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'jumlah' => 1],
                ['id_produk' => $this->produk->id_produk, 'jumlah' => 1],
            ],
        ]);
        $res->assertStatus(200);

        $idBooking = $res->json('data.id_booking');
        $unitIds = DetailBooking::where('id_booking', $idBooking)->pluck('id_unit')->all();
        $this->assertCount(2, array_unique($unitIds));
    }

    public function test_cancellation_releases_unit_unless_another_active_booking_covers_today(): void
    {
        $this->actingAs($this->kasir);

        // Buat 2 booking pada Unit 1 di masa depan lalu uji pembatalan normal
        $resFuture = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'tgl_ambil' => now()->subDay()->toDateString(),
            'tgl_pakai' => now()->toDateString(),
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 50000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);

        $bookingTodayId = $resFuture->json('data.id_booking');
        $this->unit1->refresh();
        $this->assertSame('disewa', $this->unit1->status);

        // Simulasikan ada booking aktif lain untuk unit1 yang juga aktif hari ini (misal edge overlap sebelum perbaikan/manual):
        $bOther = Booking::create([
            'no_nota' => 'MANUAL-OVERLAP-1',
            'no_booking' => 9001,
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now(),
            'tgl_ambil' => now()->subDay()->toDateString(),
            'tgl_pakai' => now()->toDateString(),
            'tgl_kembali_rencana' => now()->addDay()->toDateString(),
            'durasi_sewa_hari' => 1,
            'total_tagihan' => 200000,
            'total_bayar' => 200000,
            'sisa_tagihan' => 0,
            'status_pembayaran' => 'LUNAS',
            'status_sewa' => 'diambil',
        ]);
        DetailBooking::create([
            'id_booking' => $bOther->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit1->id_unit,
            'nomor_unit' => $this->unit1->nomor_unit,
            'nama_unit' => $this->unit1->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);

        // Batalkan booking pertama -> unit1 TIDAK boleh menjadi 'tersedia' karena bOther masih aktif hari ini!
        $this->postJson("/api/booking/{$bookingTodayId}/batal", ['alasan' => 'Batal sewa 1'])
            ->assertStatus(200);
        $this->unit1->refresh();
        $this->assertSame('disewa', $this->unit1->status);

        // Sekarang batalkan bOther -> tidak ada lagi booking aktif hari ini -> unit1 dilepaskan ke 'tersedia' & stok produk pulih!
        $this->postJson("/api/booking/{$bOther->id_booking}/batal", ['alasan' => 'Batal sewa 2'])
            ->assertStatus(200);
        $this->unit1->refresh();
        $this->produk->refresh();
        $this->assertSame('tersedia', $this->unit1->status);
        $this->assertSame(2, (int)$this->produk->stok_siap);
    }

    public function test_expired_unpaid_booking_releases_unit_while_paid_booking_stays_active(): void
    {
        $yesterday = now()->subDay()->toDateString();

        // 1. Booking online belum bayar yang tanggal pakainya sudah lewat (kemarin) -> kedaluwarsa
        $expiredBooking = Booking::create([
            'no_nota' => 'OL/EXP/0001',
            'no_booking' => 9101,
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now()->subDays(3),
            'tgl_ambil' => now()->subDays(2)->toDateString(),
            'tgl_pakai' => $yesterday,
            'tgl_kembali_rencana' => now()->toDateString(),
            'durasi_sewa_hari' => 1,
            'total_tagihan' => 200000,
            'total_dp' => 50000,
            'total_bayar' => 0,
            'sisa_tagihan' => 200000,
            'status_pembayaran' => 'DP',
            'status_sewa' => 'booking',
        ]);
        DetailBooking::create([
            'id_booking' => $expiredBooking->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit1->id_unit,
            'nomor_unit' => $this->unit1->nomor_unit,
            'nama_unit' => $this->unit1->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);
        $this->unit1->update(['status' => 'disewa']);

        // 2. Booking DP yang SUDAH dibayar (walaupun tgl_pakai kemarin, menunggu konfirmasi/denda) -> TIDAK boleh otomatis dibatalkan
        $paidBooking = Booking::create([
            'no_nota' => 'CS/PAID/0002',
            'no_booking' => 9102,
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now()->subDays(3),
            'tgl_ambil' => now()->subDays(2)->toDateString(),
            'tgl_pakai' => $yesterday,
            'tgl_kembali_rencana' => now()->toDateString(),
            'durasi_sewa_hari' => 1,
            'total_tagihan' => 200000,
            'total_dp' => 50000,
            'total_bayar' => 50000,
            'sisa_tagihan' => 150000,
            'status_pembayaran' => 'DP',
            'status_sewa' => 'booking',
        ]);
        DetailBooking::create([
            'id_booking' => $paidBooking->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit2->id_unit,
            'nomor_unit' => $this->unit2->nomor_unit,
            'nama_unit' => $this->unit2->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);
        $this->unit2->update(['status' => 'disewa']);
        $this->produk->syncStokFromUnits();

        // Jalankan releaseExpiredBookings() via Artisan command
        Artisan::call('booking:release-expired');

        $expiredBooking->refresh();
        $paidBooking->refresh();
        $this->unit1->refresh();
        $this->unit2->refresh();
        $this->produk->refresh();

        $this->assertSame('batal', $expiredBooking->status_sewa);
        $this->assertSame('BATAL', $expiredBooking->status_pembayaran);
        $this->assertSame('tersedia', $this->unit1->status);

        $this->assertSame('booking', $paidBooking->status_sewa);
        $this->assertSame('disewa', $this->unit2->status);
        $this->assertSame(1, (int)$this->produk->stok_siap);

        // Pelanggan baru kini dapat memesan unit1 untuk hari ini
        $this->withHeader('X-Customer-Token', $this->token3)
            ->postJson('/api/public/booking', [
                'id_produk' => $this->produk->id_produk,
                'id_unit' => $this->unit1->id_unit,
                'tgl_pakai' => now()->toDateString(),
                'opsi_pembayaran' => 'dp',
            ])->assertStatus(201);
    }

    public function test_rental_date_modification_prevents_overlap_and_syncs_unit_status(): void
    {
        $this->actingAs($this->kasir);

        // Booking 1: Unit 1 pada +10 hari
        $res1 = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'tgl_ambil' => now()->addDays(9)->toDateString(),
            'tgl_pakai' => now()->addDays(10)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);
        $idBooking1 = $res1->json('data.id_booking');

        // Booking 2: Unit 1 pada +20 hari
        $res2 = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'tgl_ambil' => now()->addDays(19)->toDateString(),
            'tgl_pakai' => now()->addDays(20)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);
        $idBooking2 = $res2->json('data.id_booking');

        // Ubah tanggal Booking 2 agar menabrak Booking 1 (+11 hari) -> ditolak 409 Conflict!
        $this->putJson("/api/booking/{$idBooking2}", [
            'tgl_pakai' => now()->addDays(11)->toDateString(),
        ])->assertStatus(409);

        // Pastikan tanggal Booking 2 tidak berubah
        $b2 = Booking::findOrFail($idBooking2);
        $this->assertSame(now()->addDays(20)->toDateString(), $b2->tgl_pakai->toDateString());

        // Ubah tanggal Booking 2 ke hari ini (tidak bentrok dengan +10) -> berhasil & unit1 jadi 'disewa' hari ini!
        $this->putJson("/api/booking/{$idBooking2}", [
            'tgl_pakai' => now()->toDateString(),
        ])->assertStatus(200);

        $this->unit1->refresh();
        $this->produk->refresh();
        $this->assertSame('disewa', $this->unit1->status);
        $this->assertSame(1, (int)$this->produk->stok_siap);

        // Pindahkan kembali ke +15 hari -> unit1 tidak lagi aktif hari ini -> kembali 'tersedia'!
        $this->putJson("/api/booking/{$idBooking2}", [
            'tgl_pakai' => now()->addDays(15)->toDateString(),
        ])->assertStatus(200);

        $this->unit1->refresh();
        $this->produk->refresh();
        $this->assertSame('tersedia', $this->unit1->status);
        $this->assertSame(2, (int)$this->produk->stok_siap);
    }

    public function test_kembalikan_keeps_unit_disewa_when_another_active_booking_overlaps_today(): void
    {
        $this->actingAs($this->kasir);

        $b1 = Booking::create([
            'no_nota' => 'RET-1',
            'no_booking' => 9201,
            'id_pelanggan' => $this->pelanggan1->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now()->subDays(2),
            'tgl_ambil' => now()->subDays(2)->toDateString(),
            'tgl_pakai' => now()->subDay()->toDateString(),
            'tgl_kembali_rencana' => now()->toDateString(),
            'durasi_sewa_hari' => 1,
            'total_tagihan' => 200000,
            'total_bayar' => 200000,
            'sisa_tagihan' => 0,
            'status_pembayaran' => 'LUNAS',
            'status_sewa' => 'diambil',
        ]);
        DetailBooking::create([
            'id_booking' => $b1->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit1->id_unit,
            'nomor_unit' => $this->unit1->nomor_unit,
            'nama_unit' => $this->unit1->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);

        // Booking 2 aktif hari ini (ambil hari ini) untuk unit1
        $b2 = Booking::create([
            'no_nota' => 'RET-2',
            'no_booking' => 9202,
            'id_pelanggan' => $this->pelanggan2->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now(),
            'tgl_ambil' => now()->toDateString(),
            'tgl_pakai' => now()->addDay()->toDateString(),
            'tgl_kembali_rencana' => now()->addDays(2)->toDateString(),
            'durasi_sewa_hari' => 1,
            'total_tagihan' => 200000,
            'total_bayar' => 200000,
            'sisa_tagihan' => 0,
            'status_pembayaran' => 'LUNAS',
            'status_sewa' => 'booking',
        ]);
        DetailBooking::create([
            'id_booking' => $b2->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit1->id_unit,
            'nomor_unit' => $this->unit1->nomor_unit,
            'nama_unit' => $this->unit1->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);

        $this->unit1->update(['status' => 'disewa']);
        $this->produk->syncStokFromUnits();

        // Kembalikan b1 kondisi Baik -> unit1 HARUS tetap 'disewa' karena b2 aktif hari ini
        $this->postJson("/api/booking/{$b1->id_booking}/kembali", [
            'denda_keterlambatan' => 0,
        ])->assertStatus(200);

        $this->unit1->refresh();
        $this->assertSame('disewa', $this->unit1->status);
    }

    private function createSchemaAndFixtures(): void
    {
        foreach ([
            'wa_notification_logs',
            'wa_verifications',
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
            $table->string('alamat')->nullable();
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

        $this->kasir = User::create([
            'nama_lengkap' => 'Kasir Concurrency',
            'email' => 'kasir.conc@test.local',
            'password' => Hash::make('KasirConc!2026'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->pelanggan1 = $this->makeCustomer(1, '628111000001');
        $this->pelanggan2 = $this->makeCustomer(2, '628111000002');
        $this->pelanggan3 = $this->makeCustomer(3, '628111000003');
        $this->token1 = $this->signCustomerToken($this->pelanggan1);
        $this->token2 = $this->signCustomerToken($this->pelanggan2);
        $this->token3 = $this->signCustomerToken($this->pelanggan3);

        $kategori = Kategori::create(['nama_kategori' => 'Kebaya', 'slug' => 'kebaya']);
        $this->produk = Produk::create([
            'kode_produk' => 'CONC-01',
            'id_kategori' => $kategori->id_kategori,
            'nama_produk' => 'Kebaya Uji Concurrency',
            'harga_sewa' => 200000,
            'denda_per_hari' => 25000,
            'stok_total' => 2,
            'stok_siap' => 2,
            'status' => 'tersedia',
        ]);

        $this->unit1 = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'CONC-01-U1',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);

        $this->unit2 = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 2,
            'kode_unit' => 'CONC-01-U2',
            'nama_unit' => 'Unit 2',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);
    }

    private function makeCustomer(int $idx, string $wa): Pelanggan
    {
        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'CUST-CONC-' . $idx,
            'nama_pelanggan' => 'Customer ' . $idx,
            'no_telepon' => $wa,
            'no_wa_normalized' => $wa,
            'nama_kecamatan' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);
        $pelanggan->wa_verified = true;
        $pelanggan->wa_verified_at = now();
        $pelanggan->wa_notif_enabled = false;
        $pelanggan->portal_token = hash('sha256', 'conc-cust-token-' . $idx);
        $pelanggan->save();

        return $pelanggan;
    }

    private function signCustomerToken(Pelanggan $pelanggan): string
    {
        $payload = base64_encode(json_encode([
            'id' => $pelanggan->id_pelanggan,
            'exp' => time() + 3600,
        ]));
        $sig = hash_hmac('sha256', $payload, (string)config('app.key'));
        return $payload . '.' . $sig;
    }
}
