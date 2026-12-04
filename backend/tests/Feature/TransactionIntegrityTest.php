<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Kategori;
use App\Models\LaporanPemasukan;
use App\Models\Pelanggan;
use App\Models\PembayaranTransaksi;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TransactionIntegrityTest extends TestCase
{
    private User $admin;
    private User $kasir;
    private Pelanggan $pelanggan;
    private Kategori $kategori;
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

    public function test_booking_dp_dan_pelunasan_tunai_serta_kembalian_konsisten_dengan_laporan(): void
    {
        $this->actingAs($this->kasir);

        // 1. Booking dengan DP 25% + Tunai melebihi tagihan DP (DP = 50.000, uang diterima = 100.000 -> kembalian 50.000)
        $resDp = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 100000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ]);

        $resDp->assertStatus(200)
            ->assertJsonPath('data.total_tagihan', 200000)
            ->assertJsonPath('data.total_bayar', 50000)
            ->assertJsonPath('data.sisa_tagihan', 150000)
            ->assertJsonPath('data.status_pembayaran', 'DP')
            ->assertJsonPath('data.kembalian', 50000);

        $idBooking = $resDp->json('data.id_booking');
        $booking = Booking::findOrFail($idBooking);

        $this->assertSame(50000.0, (float)$booking->total_dp);
        $this->assertSame(50000.0, (float)$booking->total_bayar);
        $this->assertSame(150000.0, (float)$booking->sisa_tagihan);
        $this->assertSame('DP', $booking->status_pembayaran);

        // Cek laporan pemasukan setelah DP (tepat 1 baris senilai 50.000, bukan 100.000)
        $this->assertSame(1, LaporanPemasukan::where('id_booking', $idBooking)->count());
        $this->assertSame(50000.0, (float)LaporanPemasukan::where('id_booking', $idBooking)->sum('nominal'));

        // 2. Pelunasan sisa tagihan 150.000 via TUNAI bayar 200.000 -> kembalian 50.000
        $resPay = $this->postJson('/api/nota/bayar', [
            'id_booking' => $idBooking,
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
        ]);

        $resPay->assertStatus(200)
            ->assertJsonPath('data.status_pembayaran', 'LUNAS')
            ->assertJsonPath('data.total_bayar', 200000)
            ->assertJsonPath('data.sisa_tagihan', 0)
            ->assertJsonPath('data.kembalian', 50000);

        $booking->refresh();
        $this->assertSame(200000.0, (float)$booking->total_bayar);
        $this->assertSame(0.0, (float)$booking->sisa_tagihan);
        $this->assertSame('LUNAS', $booking->status_pembayaran);

        // Pembayaran yang sama dikirim dua kali -> ditolak 409 Conflict
        $this->postJson('/api/nota/bayar', [
            'id_booking' => $idBooking,
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 150000,
        ])->assertStatus(409);

        // Verifikasi laporan pemasukan & pembayaran tetap konsisten tanpa duplikasi
        $this->assertSame(2, PembayaranTransaksi::where('id_booking', $idBooking)->count());
        $this->assertSame(2, LaporanPemasukan::where('id_booking', $idBooking)->count());
        $this->assertSame(200000.0, (float)LaporanPemasukan::where('id_booking', $idBooking)->sum('nominal'));

        // Cek via endpoint Laporan Pemasukan sebagai admin
        $this->actingAs($this->admin)
            ->getJson('/api/laporan/pemasukan')
            ->assertStatus(200)
            ->assertJsonPath('total_nominal', 200000);
    }

    public function test_booking_lunas_penuh_transfer_bank_dan_qris_statis_serta_validasi_nominal(): void
    {
        $this->actingAs($this->kasir);

        // Pembayaran BANK tanpa verifikasi manual kasir (verifikasi_manual=false) ditolak 422
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'BANK',
            'uang_diterima' => 200000,
            'verifikasi_manual' => false,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(422);

        // Pembayaran QRIS kurang dari tagihan ditolak 422
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'QRIS',
            'uang_diterima' => 100000,
            'verifikasi_manual' => true,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(422);

        // Pembayaran BANK melebihi tagihan ditolak 422 (harus pas)
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'BANK',
            'uang_diterima' => 250000,
            'verifikasi_manual' => true,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(422);

        // Pembayaran TUNAI kurang dari tagihan ditolak 422
        $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 10000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(422);

        // Pembayaran penuh 100% via BANK (terverifikasi manual kasir) -> LUNAS langsung
        $resBank = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(4)->toDateString(),
            'tgl_pakai' => now()->addDays(5)->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'BANK',
            'uang_diterima' => 200000,
            'verifikasi_manual' => true,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ]);
        $resBank->assertStatus(200)
            ->assertJsonPath('data.status_pembayaran', 'LUNAS')
            ->assertJsonPath('data.total_bayar', 200000)
            ->assertJsonPath('data.sisa_tagihan', 0)
            ->assertJsonPath('data.kembalian', 0);

        $payBank = PembayaranTransaksi::where('id_booking', $resBank->json('data.id_booking'))->firstOrFail();
        $this->assertStringContainsString('Verifikasi Manual Kasir', (string)$payBank->keterangan);

        // Booking DP 50.000 via QRIS statis (unit 2) + Pelunasan via QRIS statis terverifikasi manual
        $resQris = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->addDays(10)->toDateString(),
            'tgl_pakai' => now()->addDays(11)->toDateString(),
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'QRIS',
            'uang_diterima' => 50000,
            'verifikasi_manual' => true,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit2->id_unit, 'jumlah' => 1],
            ],
        ]);
        $resQris->assertStatus(200)->assertJsonPath('data.status_pembayaran', 'DP');
        $idQrisBooking = $resQris->json('data.id_booking');

        // Pelunasan QRIS kurang atau lebih harus ditolak 422
        $this->postJson('/api/nota/bayar', [
            'id_booking' => $idQrisBooking,
            'metode_bayar' => 'QRIS',
            'uang_diterima' => 100000,
            'verifikasi_manual' => true,
        ])->assertStatus(422);

        $this->postJson('/api/nota/bayar', [
            'id_booking' => $idQrisBooking,
            'metode_bayar' => 'QRIS',
            'uang_diterima' => 160000,
            'verifikasi_manual' => true,
        ])->assertStatus(422);

        // Pelunasan QRIS pas 150.000
        $this->postJson('/api/nota/bayar', [
            'id_booking' => $idQrisBooking,
            'metode_bayar' => 'QRIS',
            'uang_diterima' => 150000,
            'verifikasi_manual' => true,
        ])->assertStatus(200)->assertJsonPath('data.status_pembayaran', 'LUNAS');

        // Total pemasukan: 200.000 (BANK lunas) + 50.000 (QRIS DP) + 150.000 (QRIS pelunasan) = 400.000
        $this->assertSame(400000.0, (float)LaporanPemasukan::sum('nominal'));
        $this->assertSame(400000.0, (float)PembayaranTransaksi::sum('jumlah_bayar'));
    }

    public function test_pengembalian_tepat_waktu_terlambat_kerusakan_kehilangan_dan_anti_pemasukan_ganda(): void
    {
        $this->actingAs($this->kasir);

        // Case A: Pengembalian tepat waktu (hari kembali >= hari ini)
        $resOnTime = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => now()->toDateString(),
            'tgl_pakai' => now()->addDay()->toDateString(),
            'opsi_pembayaran' => 'lunas',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 200000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);
        $onTimeBooking = Booking::with('details')->findOrFail($resOnTime->json('data.id_booking'));
        $this->assertSame('disewa', $this->unit1->fresh()->status);

        $retOnTime = $this->postJson('/api/booking/' . $onTimeBooking->id_booking . '/kembali', [
            'units' => [
                ['id_detail' => $onTimeBooking->details->first()->id_detail, 'kondisi_kembali' => 'Baik'],
            ],
        ])->assertStatus(200);
        $retOnTime->assertJsonPath('data.total_denda', 0);
        $this->assertSame('tersedia', $this->unit1->fresh()->status);

        // Kirim ulang pengembalian yang sama -> ditolak 409 Conflict
        $this->postJson('/api/booking/' . $onTimeBooking->id_booking . '/kembali', [])->assertStatus(409);

        // Case B: Pengembalian terlambat otomatis (20% = 40.000) + Kerusakan (75.000) + Kehilangan (100.000)
        $overdueBooking = Booking::create([
            'no_nota' => 'CS/01/OVERDUE/TEST1',
            'no_booking' => 501,
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'id_user' => $this->kasir->id_user,
            'tgl_transaksi' => now()->subDays(5),
            'tgl_ambil' => now()->subDays(3)->toDateString(),
            'tgl_pakai' => now()->subDays(2)->toDateString(),
            'tgl_kembali_rencana' => now()->subDays(1)->toDateString(),
            'durasi_sewa_hari' => 1,
            'subtotal_produk' => 200000,
            'total_tagihan' => 200000,
            'opsi_pembayaran' => 'lunas',
            'total_dp' => 50000,
            'total_bayar' => 200000,
            'sisa_tagihan' => 0,
            'status_pembayaran' => 'LUNAS',
            'status_sewa' => 'diambil',
        ]);
        $d1 = \App\Models\DetailBooking::create([
            'id_booking' => $overdueBooking->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit1->id_unit,
            'nomor_unit' => 1,
            'nama_unit' => 'Unit 1',
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);
        $d2 = \App\Models\DetailBooking::create([
            'id_booking' => $overdueBooking->id_booking,
            'id_produk' => $this->produk->id_produk,
            'id_unit' => $this->unit2->id_unit,
            'nomor_unit' => 2,
            'nama_unit' => 'Unit 2',
            'jumlah' => 1,
            'harga_satuan' => 200000,
            'subtotal' => 200000,
        ]);

        // Bayar denda kurang dari total (215.000) -> harus ditolak 422 tanpa merusak unit/status booking
        $this->postJson('/api/booking/' . $overdueBooking->id_booking . '/kembali', [
            'denda_kerusakan' => 75000,
            'denda_kehilangan' => 100000,
            'bayar_denda' => true,
            'metode_bayar_denda' => 'TUNAI',
            'uang_diterima_denda' => 50000,
            'units' => [
                ['id_detail' => $d1->id_detail, 'kondisi_kembali' => 'Rusak'],
                ['id_detail' => $d2->id_detail, 'kondisi_kembali' => 'Hilang'],
            ],
        ])->assertStatus(422);

        // Pastikan masih 'diambil' karena rollback bersih
        $this->assertSame('diambil', $overdueBooking->fresh()->status_sewa);

        // Proses kembali dengan pembayaran penuh 215.000 (40k telat + 75k rusak + 100k hilang)
        $retOverdue = $this->postJson('/api/booking/' . $overdueBooking->id_booking . '/kembali', [
            'denda_kerusakan' => 75000,
            'denda_kehilangan' => 100000,
            'bayar_denda' => true,
            'metode_bayar_denda' => 'BANK',
            'uang_diterima_denda' => 215000,
            'verifikasi_manual' => true,
            'units' => [
                ['id_detail' => $d1->id_detail, 'kondisi_kembali' => 'Rusak'],
                ['id_detail' => $d2->id_detail, 'kondisi_kembali' => 'Hilang'],
            ],
        ]);

        $retOverdue->assertStatus(200)
            ->assertJsonPath('data.denda_keterlambatan', 40000)
            ->assertJsonPath('data.denda_kerusakan', 75000)
            ->assertJsonPath('data.denda_kehilangan', 100000)
            ->assertJsonPath('data.total_denda', 215000);

        // Verifikasi status unit rusak & hilang serta stok produk sinkron (unit2 hilang -> stok_total = 1, stok_siap = 0, stok_rusak = 1)
        $this->assertSame('rusak', $this->unit1->fresh()->status);
        $this->assertSame('hilang', $this->unit2->fresh()->status);
        $this->assertSame(1, $this->produk->fresh()->stok_total);
        $this->assertSame(0, $this->produk->fresh()->stok_siap);
        $this->assertSame(1, $this->produk->fresh()->stok_rusak);

        // Pastikan pemasukan denda tercatat TEPAT SATU KALI (bukan ganda!) & total_bayar booking tidak rancu
        $this->assertSame(1, PembayaranTransaksi::where('id_booking', $overdueBooking->id_booking)->where('jenis_pembayaran', 'DENDA')->count());
        $this->assertSame(1, LaporanPemasukan::where('id_booking', $overdueBooking->id_booking)->where('kategori_pemasukan', 'Denda')->count());
        $this->assertSame(215000.0, (float)LaporanPemasukan::where('id_booking', $overdueBooking->id_booking)->sum('nominal'));
        $this->assertSame(200000.0, (float)$overdueBooking->fresh()->total_bayar);
    }

    public function test_pembatalan_booking_melepas_unit_dan_melindungi_histori_keuangan(): void
    {
        $this->actingAs($this->kasir);

        $tglAmbil = now()->toDateString();
        $tglPakai = now()->addDay()->toDateString();

        // Buat booking DP hari ini (unit1 jadi 'disewa')
        $resDp = $this->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $this->pelanggan->id_pelanggan,
            'tgl_ambil' => $tglAmbil,
            'tgl_pakai' => $tglPakai,
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 50000,
            'items' => [
                ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);

        $idBooking = $resDp->json('data.id_booking');
        $this->assertSame('disewa', $this->unit1->fresh()->status);

        // Batalkan booking
        $cancelRes = $this->postJson("/api/booking/{$idBooking}/batal", [
            'alasan' => 'Pelanggan mengubah jadwal acara',
        ]);
        $cancelRes->assertStatus(200)
            ->assertJsonPath('data.status_sewa', 'batal')
            ->assertJsonPath('data.status_pembayaran', 'BATAL');

        $cancelled = Booking::findOrFail($idBooking);
        $this->assertSame(0.0, (float)$cancelled->sisa_tagihan);

        // Unit fisik dilepas kembali menjadi 'tersedia' & dapat dibooking ulang di tanggal yang sama
        $this->assertSame('tersedia', $this->unit1->fresh()->status);
        $this->assertSame(2, $this->produk->fresh()->stok_siap);

        // Histori pembayaran DP & laporan pemasukan TIDAK dihapus (tetap utuh untuk audit kas)
        $this->assertSame(1, PembayaranTransaksi::where('id_booking', $idBooking)->count());
        $this->assertSame(1, LaporanPemasukan::where('id_booking', $idBooking)->count());
        $this->assertSame(50000.0, (float)LaporanPemasukan::where('id_booking', $idBooking)->sum('nominal'));

        // Booking yang sudah dibatalkan tidak bisa dilunasi lagi
        $this->postJson('/api/nota/bayar', [
            'id_booking' => $idBooking,
            'metode_bayar' => 'TUNAI',
            'uang_diterima' => 150000,
        ])->assertStatus(422);

        // Admin tidak bisa hard-delete booking yang sudah memiliki histori pembayaran/kas (tolak 422)
        $this->actingAs($this->admin)
            ->deleteJson("/api/booking/{$idBooking}")
            ->assertStatus(422);

        // Unit 1 kembali tersedia di jadwal sebelumnya untuk booking baru
        $this->actingAs($this->kasir)
            ->postJson('/api/kasir/checkout', [
                'id_pelanggan' => $this->pelanggan->id_pelanggan,
                'tgl_ambil' => $tglAmbil,
                'tgl_pakai' => $tglPakai,
                'opsi_pembayaran' => 'lunas',
                'metode_bayar' => 'TUNAI',
                'uang_diterima' => 200000,
                'items' => [
                    ['id_produk' => $this->produk->id_produk, 'id_unit' => $this->unit1->id_unit, 'jumlah' => 1],
                ],
            ])->assertStatus(200);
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
            'nama_lengkap' => 'Admin Transaksi',
            'email' => 'admin@trx.test',
            'password' => Hash::make('AdminTrx!2026'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->kasir = User::create([
            'nama_lengkap' => 'Kasir Transaksi',
            'email' => 'kasir@trx.test',
            'password' => Hash::make('KasirTrx!2026'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

        $this->pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'CUST-TRX-1',
            'nama_pelanggan' => 'Pelanggan Uji Transaksi',
            'no_telepon' => '081211112222',
            'no_wa_normalized' => '6281211112222',
            'wa_notif_enabled' => true,
            'nama_kecamatan' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Kebaya',
            'slug' => 'kebaya',
        ]);

        $this->produk = Produk::create([
            'kode_produk' => 'TRX-01',
            'id_kategori' => $this->kategori->id_kategori,
            'nama_produk' => 'Kebaya Modern Uji',
            'harga_sewa' => 200000,
            'denda_per_hari' => 25000,
            'stok_total' => 2,
            'stok_siap' => 2,
            'status' => 'tersedia',
        ]);

        $this->unit1 = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'TRX-01-U1',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);

        $this->unit2 = UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 2,
            'kode_unit' => 'TRX-01-U2',
            'nama_unit' => 'Unit 2',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);
    }
}
