<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\PembayaranTransaksi;
use App\Models\User;
use App\Services\TransaksiBookingService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class KasirController extends Controller
{
    public function __construct(
        private readonly WhatsAppService $waService,
        private readonly TransaksiBookingService $transaksiService
    ) {
    }
    public static function getCachedCatalogData(?string $kategori = null, ?string $keyword = null, ?string $tglPakai = null, ?string $tglAmbil = null, ?string $tglKembali = null): array
    {
        $isDefaultCatalog = empty($kategori) && empty($keyword) && empty($tglPakai) && empty($tglAmbil) && empty($tglKembali);

        $buildProduk = function () use ($kategori, $keyword, $tglPakai, $tglAmbil, $tglKembali) {
            $query = Produk::with(['kategori', 'units'])
                ->where('status', '!=', 'maintenance')
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_produk');

            if (!empty($kategori)) {
                $query->where('id_kategori', $kategori);
            }

            if (!empty($keyword)) {
                $query->where(function ($sub) use ($keyword) {
                    $sub->where('nama_produk', 'like', "%{$keyword}%")
                        ->orWhere('kode_produk', 'like', "%{$keyword}%");
                });
            }

            if ($tglPakai && !$tglAmbil) {
                $c = \Carbon\Carbon::parse($tglPakai);
                $tglAmbil = (clone $c)->subDay()->toDateString();
                $tglKembali = (clone $c)->addDay()->toDateString();
            }

            $bookedUnitIds = [];
            if ($tglAmbil && $tglKembali) {
                $bookedUnitIds = DB::table('detail_booking')
                    ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
                    ->whereIn('booking.status_sewa', ['booking', 'diambil', 'dipakai'])
                    ->where('booking.tgl_ambil', '<=', $tglKembali)
                    ->where('booking.tgl_kembali_rencana', '>=', $tglAmbil)
                    ->whereNotNull('detail_booking.id_unit')
                    ->pluck('detail_booking.id_unit')
                    ->toArray();
            }

            return $query->get()->map(function ($p) use ($bookedUnitIds, $tglAmbil) {
                $allUnits = $p->units->values();
                $availableUnits = $allUnits->filter(function ($u) use ($bookedUnitIds, $tglAmbil) {
                    if (in_array(strtolower($u->status), ['rusak', 'hilang', 'perawatan'])) {
                        return false;
                    }
                    if ($tglAmbil) {
                        return !in_array($u->id_unit, $bookedUnitIds);
                    }
                    return $u->status === 'tersedia';
                })->values();

                $stokSiap = $availableUnits->count();
                $stokTotal = $allUnits->where('status', '!=', 'hilang')->count();

                return [
                    'id_produk' => $p->id_produk,
                    'kode_produk' => $p->kode_produk,
                    'nama_produk' => $p->nama_produk,
                    'kategori' => $p->kategori ? $p->kategori->nama_kategori : '-',
                    'kualitas' => $p->kualitas,
                    'harga_sewa' => (float)$p->harga_sewa,
                    'harga_formatted' => 'Rp ' . number_format($p->harga_sewa, 0, ',', '.'),
                    'stok_total' => $stokTotal,
                    'stok_siap' => $stokSiap,
                    'foto_url' => $p->foto_url,
                    'foto_produk' => $p->foto_produk,
                    'status' => $stokSiap > 0 ? 'tersedia' : 'habis',
                    'units' => $allUnits->map(function ($u) use ($bookedUnitIds, $tglAmbil) {
                        $isDamaged = in_array(strtolower($u->status), ['rusak', 'hilang', 'perawatan']);
                        $isBooked = $tglAmbil ? in_array($u->id_unit, $bookedUnitIds) : ($u->status === 'disewa');
                        return [
                            'id_unit' => $u->id_unit,
                            'nomor_unit' => $u->nomor_unit,
                            'kode_unit' => $u->kode_unit,
                            'nama_unit' => $u->nama_unit,
                            'detail_spesifikasi' => $u->detail_spesifikasi,
                            'kondisi' => $u->kondisi,
                            'status' => $isDamaged ? $u->status : ($isBooked ? 'dibooking' : 'tersedia'),
                            'is_available' => !$isDamaged && !$isBooked,
                        ];
                    })->all(),
                    'available_units' => $availableUnits->map(function ($u) {
                        return [
                            'id_unit' => $u->id_unit,
                            'nomor_unit' => $u->nomor_unit,
                            'kode_unit' => $u->kode_unit,
                            'nama_unit' => $u->nama_unit,
                            'detail_spesifikasi' => $u->detail_spesifikasi,
                            'kondisi' => $u->kondisi,
                            'status' => 'tersedia',
                        ];
                    })->all(),
                ];
            })->values()->all();
        };

        return $isDefaultCatalog
            ? Cache::remember('sanggara_catalog_default_v1', 60, $buildProduk)
            : $buildProduk();
    }

    public static function getCachedCustomersData(): array
    {
        return Cache::remember('sanggara_kasir_customers_v1', 60, function () {
            return Pelanggan::select('id_pelanggan', 'nama_pelanggan', 'no_telepon', 'nama_kecamatan')
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_pelanggan')
                ->get()
                ->map(fn ($p) => [
                    'id_pelanggan' => $p->id_pelanggan,
                    'nama_pelanggan' => $p->nama_pelanggan,
                    'no_telepon' => $p->no_telepon,
                    'kecamatan' => $p->nama_kecamatan ?: 'Purwakarta',
                ])->values()->all();
        });
    }

    /**
     * Mengambil daftar produk katalog untuk menu kasir
     */
    public function getProduk(Request $request)
    {
        try {
            $produk = self::getCachedCatalogData(
                $request->query('kategori'),
                $request->query('q'),
                $request->query('tgl_pakai'),
                $request->query('tgl_ambil'),
                $request->query('tgl_kembali')
            );

            return response()->json([
                'status' => 'success',
                'data' => $produk,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Memproses pesanan baru dari menu kasir
     */
    public function checkout(Request $request)
    {
        $request->validate([
            'id_pelanggan' => 'required|integer',
            'id_user' => 'nullable|integer|exists:users,id_user',
            'tgl_ambil' => 'required|date',
            'tgl_pakai' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.id_produk' => 'required|integer',
            'items.*.jumlah' => 'required|integer|min:1',
            'opsi_pembayaran' => 'required|string|in:lunas,dp',
            'metode_bayar' => 'required|string|in:TUNAI,BANK,QRIS',
            'uang_diterima' => 'nullable|numeric|min:0',
            'verifikasi_manual' => 'nullable|boolean',
        ]);

        try {
            DB::beginTransaction();

            $idPelanggan = $request->id_pelanggan;
            // Aturan Sewa: Baju dipakai maksimal 1 hari (Hari-H).
            // Ambil (Pickup) = H-1 (misal tgl 2)
            // Pakai = Hari-H (misal tgl 3)
            // Kembali (Pickin) = H+1 (misal tgl 4)
            $cPakai = \Carbon\Carbon::parse($request->tgl_pakai ?: $request->tgl_ambil);
            $tglPakai = $cPakai->toDateString();
            $tglAmbil = (clone $cPakai)->subDay()->toDateString();
            $tglKembali = (clone $cPakai)->addDay()->toDateString();

            // Hitung subtotal produk & validasi ketersediaan unit dengan pessimistic lock (diurutkan deterministik untuk cegah deadlock)
            $subtotal = 0;
            $itemsData = [];
            $allocatedUnitIds = [];

            $sortedItems = collect($request->items)
                ->sortBy(fn ($item) => sprintf('%010d-%010d', (int)$item['id_produk'], (int)($item['id_unit'] ?? 0)))
                ->values();

            foreach ($sortedItems as $item) {
                $requestedUnitId = !empty($item['id_unit']) ? (int)$item['id_unit'] : null;
                $allocation = $this->transaksiService->allocateAndLockUnit(
                    (int)$item['id_produk'],
                    $requestedUnitId,
                    $tglAmbil,
                    $tglKembali,
                    $allocatedUnitIds
                );

                $produk = $allocation['produk'];
                $unit = $allocation['unit'];
                $allocatedUnitIds[] = (int)$unit->id_unit;

                $itemSubtotal = $produk->harga_sewa;
                $subtotal += $itemSubtotal;
                $itemsData[] = [
                    'produk' => $produk,
                    'unit' => $unit,
                    'jumlah' => 1,
                    'harga_satuan' => $produk->harga_sewa,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $totalTagihan = round((float)$subtotal, 2);
            $opsi = strtolower($request->opsi_pembayaran);
            $totalDp = round($totalTagihan * 0.25, 2);

            if ($opsi === 'lunas') {
                $jumlahBayarSekarang = $totalTagihan;
                $statusPembayaran = 'LUNAS';
                $jenisPembayaran = 'LUNAS_LANGSUNG';
            } else {
                $jumlahBayarSekarang = $totalDp;
                $statusPembayaran = 'DP';
                $jenisPembayaran = 'DP';
            }

            // Validasi metode bayar & nominal (TUNAI, BANK, QRIS statis) sebelum mencatat booking
            $verifikasiManual = $request->has('verifikasi_manual') ? $request->boolean('verifikasi_manual') : null;
            $paymentCalc = $this->transaksiService->validateAndCalculatePayment(
                (string)$request->metode_bayar,
                $jumlahBayarSekarang,
                $request->input('uang_diterima'),
                $verifikasiManual,
                true
            );
            $metode = $paymentCalc['metode'];
            $uangDiterima = $paymentCalc['uang_diterima'];
            $kembalian = $paymentCalc['kembalian'];

            // Generate No Nota unik & No Booking berurutan secara aman di dalam transaksi
            $numbers = $this->transaksiService->generateNotaAndBookingNumbers('CS/01');
            $noNota = $numbers['no_nota'];
            $noBooking = $numbers['no_booking'];
            $activeUserId = User::resolveActiveUserId($request);
            $activeUser = User::find($activeUserId);

            $booking = Booking::create([
                'no_nota' => $noNota,
                'no_booking' => $noBooking,
                'id_pelanggan' => $idPelanggan,
                'id_user' => $activeUserId,
                'tgl_transaksi' => now(),
                'tgl_ambil' => $tglAmbil,
                'tgl_pakai' => $tglPakai,
                'tgl_kembali_rencana' => $tglKembali,
                'durasi_sewa_hari' => 1,
                'subtotal_produk' => $subtotal,
                'total_tagihan' => $totalTagihan,
                'opsi_pembayaran' => $opsi,
                'persentase_dp' => 25.00,
                'total_dp' => $totalDp,
                'total_bayar' => 0,
                'sisa_tagihan' => $totalTagihan,
                'metode_bayar_dp' => ($opsi === 'dp' ? $metode : null),
                'metode_bayar_pelunasan' => ($opsi === 'lunas' ? $metode : null),
                'metode_bayar_terakhir' => ($opsi === 'dp' ? $metode . ' (DP)' : $metode),
                'status_pembayaran' => $statusPembayaran,
                'status_sewa' => 'booking',
            ]);

            // Insert detail booking dan sinkronkan stok produk dari unit
            foreach ($itemsData as $it) {
                DetailBooking::create([
                    'id_booking' => $booking->id_booking,
                    'id_produk' => $it['produk']->id_produk,
                    'id_unit' => $it['unit']->id_unit,
                    'nomor_unit' => $it['unit']->nomor_unit,
                    'nama_unit' => $it['unit']->nama_unit,
                    'jumlah' => $it['jumlah'],
                    'harga_satuan' => $it['harga_satuan'],
                    'subtotal' => $it['subtotal'],
                    'kondisi_ambil' => $it['unit']->kondisi ?: 'Baik',
                ]);

                // Sinkronkan stok total & stok siap produk
                $it['produk']->syncStokFromUnits();
            }

            // Satu sumber pencatatan: PembayaranTransaksi + LaporanPemasukan + pembaruan booking
            $pelanggan = Pelanggan::find($idPelanggan);
            $custLabel = $pelanggan ? $pelanggan->nama_pelanggan : 'Pelanggan Umum';
            $this->transaksiService->recordPaymentAndIncome(
                $booking,
                $jenisPembayaran,
                $jumlahBayarSekarang,
                $uangDiterima,
                $kembalian,
                $metode,
                $activeUserId,
                'Pembayaran ' . ($opsi === 'lunas' ? 'Lunas' : 'DP 25%') . ' kasir' . $paymentCalc['verified_manual_note'],
                "Penerimaan kas Sewa #{$booking->no_booking} ({$custLabel}) via {$metode}"
            );

            // Update total transaksi di pelanggan
            Pelanggan::where('id_pelanggan', $idPelanggan)->increment('total_transaksi');

            DB::commit();

            $waNotification = [
                'sent' => false,
                'sandbox' => true,
                'status_kirim' => 'skipped',
            ];

            $pelanggan = Pelanggan::find($idPelanggan);
            if ($pelanggan && ($pelanggan->wa_notif_enabled ?? true)) {
                $itemSummary = collect($itemsData)->map(function ($it) {
                    return $it['produk']->nama_produk . ' (' . $it['unit']->nama_unit . ')';
                })->implode(', ');
                $opsiLabel = $opsi === 'lunas' ? 'Bayar Lunas (100%)' : 'Uang Muka (DP 25%)';
                try {
                    $waNotification = $this->waService->sendBookingConfirmation(
                        $pelanggan,
                        $booking,
                        $itemSummary,
                        '',
                        $opsiLabel,
                        (float)$jumlahBayarSekarang,
                        false
                    );
                } catch (\Throwable $waErr) {
                    Log::warning('Gagal mengirim notif WA checkout kasir: ' . $waErr->getMessage(), [
                        'id_booking' => $booking->id_booking,
                        'id_pelanggan' => $idPelanggan,
                    ]);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Transaksi kasir berhasil dicatat!',
                'data' => [
                    'id_booking' => $booking->id_booking,
                    'no_nota' => $booking->no_nota,
                    'no_booking' => $booking->no_booking,
                    'id_user' => $activeUserId,
                    'kasir' => $activeUser ? $activeUser->nama_lengkap : 'Kasir SBF',
                    'total_tagihan' => $totalTagihan,
                    'total_bayar' => (float)$booking->total_bayar,
                    'sisa_tagihan' => (float)$booking->sisa_tagihan,
                    'status_pembayaran' => $booking->status_pembayaran,
                    'kembalian' => $kembalian,
                    'wa_notification' => $waNotification,
                ],
            ]);
        } catch (\DomainException $de) {
            DB::rollBack();
            $code = ($de->getCode() >= 400 && $de->getCode() < 500) ? $de->getCode() : 422;
            return response()->json([
                'status' => 'error',
                'message' => $de->getMessage(),
            ], $code);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses transaksi kasir: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil daftar tanggal yang memiliki jadwal booking aktif (untuk kalender kasir)
     */
    public function getBookedDates(Request $request)
    {
        try {
            $month = $request->query('month');
            $year = $request->query('year');

            $query = Booking::with(['pelanggan', 'details.produk'])
                ->whereNotIn('status_sewa', ['batal', 'dibatalkan']);

            if ($year) {
                $query->where(function ($q) use ($year) {
                    $q->whereYear('tgl_ambil', $year)
                      ->orWhereYear('tgl_kembali_rencana', $year);
                });
            }

            if ($month) {
                $query->where(function ($q) use ($month) {
                    $q->whereMonth('tgl_ambil', $month)
                      ->orWhereMonth('tgl_kembali_rencana', $month);
                });
            }

            $bookings = $query->get();
            $bookedDates = [];

            $monthsId = [
                'Jan' => 'Jan', 'Feb' => 'Feb', 'Mar' => 'Mar', 'Apr' => 'Apr',
                'May' => 'Mei', 'Jun' => 'Jun', 'Jul' => 'Jul', 'Aug' => 'Ags',
                'Sep' => 'Sep', 'Oct' => 'Okt', 'Nov' => 'Nov', 'Dec' => 'Des'
            ];

            foreach ($bookings as $b) {
                $custName = $b->pelanggan ? $b->pelanggan->nama_pelanggan : 'Pelanggan';
                $productNames = $b->details->map(function ($d) {
                    return $d->produk ? $d->produk->nama_produk : '';
                })->filter()->implode(', ');

                if (empty($productNames)) {
                    $productNames = 'Busana';
                }

                $dpBadge = ($b->status_pembayaran === 'LUNAS')
                    ? 'Lunas'
                    : ('DP ' . round($b->persentase_dp) . '%');

                $tglAmbil = $b->tgl_ambil ? $b->tgl_ambil->format('Y-m-d') : null;
                $tglPakai = $b->tgl_pakai ? $b->tgl_pakai->format('Y-m-d') : null;
                $tglKembali = $b->tgl_kembali_rencana ? $b->tgl_kembali_rencana->format('Y-m-d') : null;

                if (!$tglAmbil) continue;

                $endStr = $tglKembali ?: ($tglPakai ?: $tglAmbil);
                $curr = new \DateTime($tglAmbil);
                $end = new \DateTime($endStr);
                $end->modify('+1 day');

                $period = new \DatePeriod($curr, new \DateInterval('P1D'), $end);

                foreach ($period as $dt) {
                    $dateStr = $dt->format('Y-m-d');
                    $mEng = $dt->format('M');
                    $mId = $monthsId[$mEng] ?? $mEng;
                    $dayNum = $dt->format('j');

                    $type = 'pakai';
                    $typeLabel = 'Pakai';
                    $infoTitle = "{$dayNum} {$mId} • Pemakaian Busana";

                    if ($dateStr === $tglAmbil) {
                        $type = 'ambil';
                        $typeLabel = 'Ambil';
                        $infoTitle = "{$dayNum} {$mId} • Pengambilan Barang";
                    } elseif ($dateStr === $tglKembali) {
                        $type = 'kembali';
                        $typeLabel = 'Kembali';
                        $infoTitle = "{$dayNum} {$mId} • Pengembalian Barang";
                    }

                    $eventData = [
                        'id_booking' => $b->id_booking,
                        'no_nota' => $b->no_nota,
                        'no_booking' => $b->no_booking,
                        'type' => $type,
                        'type_label' => $typeLabel,
                        'customer' => $custName,
                        'produk' => $productNames,
                        'status_sewa' => $b->status_sewa,
                        'status_pembayaran' => $b->status_pembayaran,
                        'badge' => $dpBadge,
                    ];

                    if (!isset($bookedDates[$dateStr])) {
                        $bookedDates[$dateStr] = [
                            'date' => $dateStr,
                            'day' => (int)$dayNum,
                            'type' => $type,
                            'type_label' => $typeLabel,
                            'customer' => $custName,
                            'produk' => $productNames,
                            'no_nota' => $b->no_nota,
                            'status_sewa' => $b->status_sewa,
                            'status_pembayaran' => $b->status_pembayaran,
                            'info_title' => $infoTitle,
                            'info_sub' => "Peminjam: {$custName} ({$productNames})",
                            'badge' => $dpBadge,
                            'events' => [],
                        ];
                    }

                    $bookedDates[$dateStr]['events'][] = $eventData;
                }
            }

            return response()->json([
                'status' => 'success',
                'data' => $bookedDates,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengambil jadwal booking: ' . $e->getMessage(),
            ], 500);
        }
    }
}
