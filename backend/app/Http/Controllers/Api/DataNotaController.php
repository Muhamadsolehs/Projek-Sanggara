<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\PembayaranTransaksi;
use App\Models\User;

class DataNotaController extends Controller
{
    /**
     * Mengevaluasi alur pembayaran DP & Pelunasan pada 1 transaksi booking.
     */
    private function resolvePaymentInfo(Booking $b): array
    {
        $pembayaranDp = $b->pembayaran->firstWhere('jenis_pembayaran', 'DP');
        $pembayaranPelunasan = $b->pembayaran->firstWhere('jenis_pembayaran', 'PELUNASAN');
        $pembayaranLunasLangsung = $b->pembayaran->firstWhere('jenis_pembayaran', 'LUNAS_LANGSUNG');
        $otherPrior = $b->pembayaran->whereNotIn('jenis_pembayaran', ['PELUNASAN'])->sortBy('id_pembayaran')->first();

        $hasDpFlow = (strtolower($b->opsi_pembayaran ?? '') === 'dp')
            || (bool)$pembayaranDp
            || ((bool)$pembayaranPelunasan && !$pembayaranLunasLangsung);

        $metodeDp = null;
        $metodePelunasan = null;

        if ($hasDpFlow) {
            $metodeDp = $pembayaranDp
                ? strtoupper($pembayaranDp->metode_bayar)
                : ($b->metode_bayar_dp
                    ? strtoupper($b->metode_bayar_dp)
                    : ($otherPrior
                        ? strtoupper($otherPrior->metode_bayar)
                        : ($b->metode_bayar_terakhir
                            ? strtoupper(trim(preg_replace('/\s*\(DP\).*/i', '', $b->metode_bayar_terakhir)))
                            : 'TUNAI')));

            if ($pembayaranPelunasan) {
                $metodePelunasan = strtoupper($pembayaranPelunasan->metode_bayar);
            } elseif (strtoupper($b->status_pembayaran ?? '') === 'LUNAS' && !empty($b->metode_bayar_pelunasan)) {
                $metodePelunasan = strtoupper($b->metode_bayar_pelunasan);
            }
        }

        if ($hasDpFlow && $metodeDp && $metodePelunasan) {
            $metodeBayarDisplay = "{$metodeDp} (DP) • {$metodePelunasan} (Pelunasan)";
        } elseif ($hasDpFlow && $metodeDp) {
            $metodeBayarDisplay = "{$metodeDp} (DP)";
        } else {
            $metodeBayarDisplay = strtoupper($b->metode_bayar_terakhir ?: ($b->pembayaran->first()?->metode_bayar ?? 'TUNAI'));
        }

        $dpNominal = (float)$b->total_dp;
        if ($hasDpFlow && $dpNominal <= 0) {
            if ($pembayaranDp) {
                $dpNominal = (float)$pembayaranDp->jumlah_bayar;
            } elseif ($pembayaranPelunasan) {
                $dpNominal = max(0, (float)$b->total_tagihan - (float)$pembayaranPelunasan->jumlah_bayar);
            }
        }

        $pelunasanNominal = $pembayaranPelunasan
            ? (float)$pembayaranPelunasan->jumlah_bayar
            : max(0, (float)$b->total_tagihan - $dpNominal);

        return [
            'has_dp_flow' => $hasDpFlow,
            'has_pelunasan' => (bool)$pembayaranPelunasan || ($hasDpFlow && strtoupper($b->status_pembayaran ?? '') === 'LUNAS'),
            'metode_dp' => $metodeDp,
            'metode_pelunasan' => $metodePelunasan,
            'metode_display' => $metodeBayarDisplay,
            'pembayaran_dp' => $pembayaranDp,
            'pembayaran_pelunasan' => $pembayaranPelunasan,
            'other_prior' => $otherPrior,
            'dp_nominal' => $dpNominal,
            'pelunasan_nominal' => $pelunasanNominal,
        ];
    }

    /**
     * Mengambil daftar data nota transaksi untuk tabel di data-nota
     */
    public function index(Request $request)
    {
        try {
            $query = Booking::with(['pelanggan', 'user', 'pembayaran'])
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_booking');

            if ($request->has('q') && !empty($request->q)) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('no_nota', 'like', "%{$q}%")
                        ->orWhereHas('pelanggan', function ($p) use ($q) {
                            $p->where('nama_pelanggan', 'like', "%{$q}%");
                        })
                        ->orWhereHas('user', function ($u) use ($q) {
                            $u->where('nama_lengkap', 'like', "%{$q}%");
                        });
                });
            }

            if ($request->has('status') && !empty($request->status) && $request->status !== 'SEMUA') {
                $query->where('status_pembayaran', strtoupper($request->status));
            }

            if ($request->has('month') && !empty($request->month)) {
                $query->whereMonth('tgl_transaksi', $request->month);
            }
            if ($request->has('year') && !empty($request->year)) {
                $query->whereYear('tgl_transaksi', $request->year);
            }

            $bookings = $query->get();

            $formatted = $bookings->map(function ($b) {
                $payInfo = $this->resolvePaymentInfo($b);

                return [
                    'id_booking' => $b->id_booking,
                    'no_nota' => $b->no_nota,
                    'no_booking' => $b->no_booking,
                    'waktu' => $b->tgl_transaksi ? strtoupper($b->tgl_transaksi->format('d M y H:i')) : '-',
                    'kasir' => $b->user ? strtoupper($b->user->nama_lengkap) : 'KASIR',
                    'customer' => $b->pelanggan ? strtoupper($b->pelanggan->nama_pelanggan) : 'PELANGGAN',
                    'total_dp' => $payInfo['dp_nominal'],
                    'total_dp_formatted' => 'RP ' . number_format($payInfo['dp_nominal'], 0, ',', '.'),
                    'pelunasan_nominal' => $payInfo['pelunasan_nominal'],
                    'pelunasan_nominal_formatted' => 'RP ' . number_format($payInfo['pelunasan_nominal'], 0, ',', '.'),
                    'total_tagihan' => (float)$b->total_tagihan,
                    'total_tagihan_formatted' => 'RP ' . number_format($b->total_tagihan, 0, ',', '.'),
                    'bayar' => (float)$b->total_bayar,
                    'bayar_formatted' => 'RP ' . number_format($b->total_bayar, 0, ',', '.'),
                    'sisa_tagihan' => (float)$b->sisa_tagihan,
                    'sisa_tagihan_formatted' => $b->sisa_tagihan > 0 ? number_format($b->sisa_tagihan, 0, ',', '.') : '0',
                    'metode_bayar' => $payInfo['metode_display'],
                    'metode_bayar_dp' => $payInfo['metode_dp'],
                    'metode_bayar_pelunasan' => $payInfo['metode_pelunasan'],
                    'has_dp_flow' => $payInfo['has_dp_flow'],
                    'has_pelunasan' => $payInfo['has_pelunasan'],
                    'status' => strtoupper($b->status_pembayaran),
                    'status_sewa' => $b->status_sewa,
                ];
            });

            return response()->json([
                'status' => 'success',
                'total' => $formatted->count(),
                'data' => $formatted,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil detail lengkap nota transaksi untuk halaman struk nota
     */
    public function show($id)
    {
        try {
            $query = Booking::with([
                'pelanggan',
                'user',
                'details.produk',
                'details.unit',
                'pembayaran.user',
            ]);

            if ($id === 'latest') {
                $booking = $query->orderByDesc('id_booking')->firstOrFail();
            } else {
                $booking = $query->where('id_booking', $id)
                    ->orWhere('no_nota', $id)
                    ->firstOrFail();
            }

            $payInfo = $this->resolvePaymentInfo($booking);
            $pembayaranTerakhir = $booking->pembayaran->sortByDesc('id_pembayaran')->first();
            $pembayaranDp = $payInfo['pembayaran_dp'];
            $pembayaranPelunasan = $payInfo['pembayaran_pelunasan'];
            $otherPrior = $payInfo['other_prior'];

            $items = $booking->details->map(function ($d) {
                $unitStr = $d->nama_unit ?: ($d->unit ? $d->unit->nama_unit : '');
                $pName = $d->produk ? $d->produk->nama_produk : 'Item Busana';
                return [
                    'id_produk' => $d->id_produk,
                    'id_unit' => $d->id_unit,
                    'nama_unit' => $unitStr,
                    'nama_produk' => $unitStr ? "{$pName} ({$unitStr})" : $pName,
                    'jumlah' => $d->jumlah,
                    'harga_satuan' => (float)$d->harga_satuan,
                    'harga_formatted' => number_format($d->harga_satuan, 0, ',', '.'),
                    'subtotal' => (float)$d->subtotal,
                    'subtotal_formatted' => number_format($d->subtotal, 0, ',', '.'),
                ];
            });

            $dpRecord = $pembayaranDp ?: ($payInfo['has_dp_flow'] ? $otherPrior : null);
            $dpDetail = null;
            if ($payInfo['has_dp_flow']) {
                $dpNom = $payInfo['dp_nominal'];
                $dpUang = $dpRecord ? (float)$dpRecord->uang_diterima : $dpNom;
                $dpKembali = $dpRecord ? (float)$dpRecord->kembalian : 0;
                $dpWaktu = ($dpRecord && $dpRecord->tgl_bayar)
                    ? $dpRecord->tgl_bayar->format('d M y H:i')
                    : ($booking->tgl_transaksi ? $booking->tgl_transaksi->format('d M y H:i') : '-');

                $dpDetail = [
                    'metode' => $payInfo['metode_dp'] ?: 'TUNAI',
                    'nominal' => $dpNom,
                    'nominal_formatted' => number_format($dpNom, 0, ',', '.'),
                    'uang_diterima' => $dpUang,
                    'uang_diterima_formatted' => number_format($dpUang, 0, ',', '.'),
                    'kembalian' => $dpKembali,
                    'kembalian_formatted' => number_format($dpKembali, 0, ',', '.'),
                    'waktu' => $dpWaktu,
                ];
            }

            $pelunasanDetail = null;
            if ($pembayaranPelunasan) {
                $pelunasanDetail = [
                    'metode' => strtoupper($pembayaranPelunasan->metode_bayar),
                    'nominal' => (float)$pembayaranPelunasan->jumlah_bayar,
                    'nominal_formatted' => number_format($pembayaranPelunasan->jumlah_bayar, 0, ',', '.'),
                    'uang_diterima' => (float)$pembayaranPelunasan->uang_diterima,
                    'uang_diterima_formatted' => number_format($pembayaranPelunasan->uang_diterima, 0, ',', '.'),
                    'kembalian' => (float)$pembayaranPelunasan->kembalian,
                    'kembalian_formatted' => number_format($pembayaranPelunasan->kembalian, 0, ',', '.'),
                    'waktu' => $pembayaranPelunasan->tgl_bayar ? $pembayaranPelunasan->tgl_bayar->format('d M y H:i') : '-',
                ];
            }

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id_booking' => $booking->id_booking,
                    'no_nota' => $booking->no_nota,
                    'no_booking' => $booking->no_booking,
                    'waktu' => $booking->tgl_transaksi ? $booking->tgl_transaksi->format('d M y H:i') : '-',
                    'kasir' => $booking->user ? $booking->user->nama_lengkap : (auth()->user()?->nama_lengkap ?? 'Kasir SBF'),
                    'customer' => $booking->pelanggan ? $booking->pelanggan->nama_pelanggan : 'Pelanggan',
                    'customer_telepon' => $booking->pelanggan ? $booking->pelanggan->no_telepon : '-',
                    'customer_alamat' => $booking->pelanggan ? $booking->pelanggan->alamat_lengkap : '-',
                    'items' => $items,
                    'total_items_count' => $items->sum('jumlah'),
                    'subtotal' => (float)$booking->subtotal_produk,
                    'subtotal_formatted' => number_format($booking->subtotal_produk, 0, ',', '.'),
                    'total_harga_sewa' => (float)$booking->total_tagihan,
                    'total_harga_sewa_formatted' => number_format($booking->total_tagihan, 0, ',', '.'),
                    'opsi_pembayaran' => $payInfo['has_dp_flow'] ? 'dp' : 'lunas',
                    'has_dp_flow' => $payInfo['has_dp_flow'],
                    'has_pelunasan' => $payInfo['has_pelunasan'],
                    'status_pembayaran' => strtoupper($booking->status_pembayaran),
                    'total_dp' => $payInfo['dp_nominal'],
                    'total_dp_formatted' => 'Rp ' . number_format($payInfo['dp_nominal'], 0, ',', '.'),
                    'pelunasan_nominal' => $payInfo['pelunasan_nominal'],
                    'sisa_bayar' => (float)$booking->sisa_tagihan,
                    'sisa_bayar_formatted' => $booking->sisa_tagihan <= 0 ? 'Rp 0 (LUNAS)' : 'Rp ' . number_format($booking->sisa_tagihan, 0, ',', '.'),
                    'total_bersih_terbayar' => (float)$booking->total_bayar,
                    'total_bersih_terbayar_formatted' => number_format($booking->total_bayar, 0, ',', '.'),
                    'metode_bayar' => $payInfo['metode_display'],
                    'metode_bayar_dp' => $payInfo['metode_dp'],
                    'metode_bayar_pelunasan' => $payInfo['metode_pelunasan'],
                    'is_dua_metode' => (bool)($payInfo['metode_dp'] && $payInfo['metode_pelunasan']),
                    'pembayaran_dp_detail' => $dpDetail,
                    'pembayaran_pelunasan_detail' => $pelunasanDetail,
                    'uang_diterima' => $pembayaranTerakhir ? (float)$pembayaranTerakhir->uang_diterima : (float)$booking->total_bayar,
                    'uang_diterima_formatted' => number_format($pembayaranTerakhir ? $pembayaranTerakhir->uang_diterima : (float)$booking->total_bayar, 0, ',', '.'),
                    'kembalian' => $pembayaranTerakhir ? (float)$pembayaranTerakhir->kembalian : 0,
                    'kembalian_formatted' => number_format($pembayaranTerakhir ? $pembayaranTerakhir->kembalian : 0, 0, ',', '.'),
                    'riwayat_pembayaran' => $booking->pembayaran->map(function ($p) {
                        return [
                            'no_bukti' => $p->no_bukti_bayar,
                            'tgl' => $p->tgl_bayar ? $p->tgl_bayar->format('d M y H:i') : '-',
                            'jenis' => $p->jenis_pembayaran,
                            'jumlah' => (float)$p->jumlah_bayar,
                            'metode' => $p->metode_bayar,
                        ];
                    }),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nota transaksi tidak ditemukan: ' . $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Memproses pelunasan transaksi pembayaran di modal data-nota
     */
    public function bayar(Request $request)
    {
        $request->validate([
            'id_booking' => 'required|integer',
            'metode_bayar' => 'required|string|in:TUNAI,BANK,QRIS',
            'uang_diterima' => 'nullable|numeric',
        ]);

        try {
            DB::beginTransaction();

            $booking = Booking::with('pembayaran')->findOrFail($request->id_booking);

            if ($booking->status_pembayaran === 'LUNAS' || $booking->sisa_tagihan <= 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Transaksi ini sudah lunas!',
                ], 400);
            }

            $sisaBayar = (float)$booking->sisa_tagihan;
            $metode = strtoupper($request->metode_bayar);
            $uangDiterima = $request->filled('uang_diterima') ? (float)$request->uang_diterima : $sisaBayar;

            if ($uangDiterima < $sisaBayar && $metode === 'TUNAI') {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Uang yang dibayarkan kurang dari total sisa tagihan (Rp ' . number_format($sisaBayar, 0, ',', '.') . ')',
                ], 422);
            }

            // Catat metode bayar DP sebelum trigger menimpa metode_bayar_terakhir
            $existingDp = $booking->pembayaran->firstWhere('jenis_pembayaran', 'DP');
            $otherPrior = $booking->pembayaran->whereNotIn('jenis_pembayaran', ['PELUNASAN'])->sortBy('id_pembayaran')->first();
            $dpMethod = $existingDp
                ? strtoupper($existingDp->metode_bayar)
                : ($booking->metode_bayar_dp
                    ? strtoupper($booking->metode_bayar_dp)
                    : ($otherPrior
                        ? strtoupper($otherPrior->metode_bayar)
                        : ($booking->metode_bayar_terakhir
                            ? strtoupper(trim(preg_replace('/\s*\(DP\).*/i', '', $booking->metode_bayar_terakhir)))
                            : 'TUNAI')));

            $dpNominalExisting = (float)$booking->total_dp > 0
                ? (float)$booking->total_dp
                : ($existingDp ? (float)$existingDp->jumlah_bayar : max(0, (float)$booking->total_tagihan - $sisaBayar));

            $kembalian = max(0, $uangDiterima - $sisaBayar);
            $idUser = User::resolveActiveUserId($request);

            $noBukti = 'PAY-' . date('ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

            PembayaranTransaksi::create([
                'no_bukti_bayar' => $noBukti,
                'id_booking' => $booking->id_booking,
                'tgl_bayar' => now(),
                'jenis_pembayaran' => 'PELUNASAN',
                'jumlah_bayar' => $sisaBayar,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'metode_bayar' => $metode,
                'id_user' => $idUser,
                'keterangan' => 'Pelunasan sewa via ' . $metode,
            ]);

            // Refresh setelah trigger MySQL selesai, lalu simpan kedua metode pembayaran DP & Pelunasan
            $booking->refresh();
            $booking->opsi_pembayaran = 'dp';
            $booking->total_dp = $dpNominalExisting;
            $booking->metode_bayar_dp = $dpMethod;
            $booking->metode_bayar_pelunasan = $metode;
            $booking->metode_bayar_terakhir = "{$dpMethod} (DP) • {$metode} (Pelunasan)";
            $booking->save();

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Pelunasan transaksi booking #{$booking->id_booking} senilai Rp " . number_format($sisaBayar, 0, ',', '.') . " via {$metode} berhasil diproses.",
                'data' => [
                    'id_booking' => $booking->id_booking,
                    'no_nota' => $booking->no_nota,
                    'status_pembayaran' => $booking->status_pembayaran,
                    'total_bayar' => (float)$booking->total_bayar,
                    'sisa_tagihan' => (float)$booking->sisa_tagihan,
                    'metode_bayar_dp' => $dpMethod,
                    'metode_bayar_pelunasan' => $metode,
                    'kembalian' => $kembalian,
                    'no_bukti_bayar' => $noBukti,
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses pembayaran: ' . $e->getMessage(),
            ], 500);
        }
    }
}
