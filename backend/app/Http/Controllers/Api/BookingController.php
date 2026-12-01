<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\PembayaranTransaksi;
use App\Models\LaporanPemasukan;
use App\Models\User;

class BookingController extends Controller
{
    /**
     * Mengambil daftar data booking untuk tabel di pages/booking-tabel.html
     */
    public function index(Request $request)
    {
        try {
            $query = Booking::with(['pelanggan', 'details.produk', 'details.unit'])
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_booking');

            // Pencarian kata kunci (no_booking, no_nota, nama pelanggan)
            if ($request->has('q') && !empty($request->q)) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('no_booking', 'like', "%{$q}%")
                        ->orWhere('no_nota', 'like', "%{$q}%")
                        ->orWhereHas('pelanggan', function ($p) use ($q) {
                            $p->where('nama_pelanggan', 'like', "%{$q}%");
                        });
                });
            }

            // Filter Bulan & Tahun
            if ($request->has('month') && !empty($request->month)) {
                $query->whereMonth('tgl_ambil', $request->month);
            }
            if ($request->has('year') && !empty($request->year)) {
                $query->whereYear('tgl_ambil', $request->year);
            }

            $bookings = $query->get();

            $today = now()->startOfDay();

            $data = $bookings->map(function ($b, $index) use ($today) {
                $tglKembali = $b->tgl_kembali_rencana ? \Carbon\Carbon::parse($b->tgl_kembali_rencana)->startOfDay() : null;
                $isReturned = in_array(strtolower($b->status_sewa), ['selesai', 'kembali']);

                // Aturan Denda: jika lebih dari tgl kembali rencana dan status belum dikembalikan, denda otomatis 20% dari nominal bayar barang
                $isOverdue = false;
                $daysOverdue = 0;
                if ($tglKembali && !$isReturned && $today->gt($tglKembali)) {
                    $isOverdue = true;
                    $daysOverdue = $today->diffInDays($tglKembali);
                }

                $nominalBarang = (float)($b->subtotal_produk ?: $b->total_tagihan);
                $dendaTelat = (float)$b->denda_keterlambatan;
                if ($isOverdue && $dendaTelat <= 0) {
                    $dendaTelat = round($nominalBarang * 0.20);
                }
                $totalDenda = $dendaTelat + (float)$b->denda_kerusakan + (float)$b->denda_kehilangan;

                $items = $b->details->map(function ($d) {
                    $unitStr = $d->nama_unit ?: ($d->unit ? $d->unit->nama_unit : '');
                    $pName = $d->produk ? $d->produk->nama_produk : '-';
                    return $unitStr ? "{$pName} ({$unitStr})" : $pName;
                })->filter()->implode(', ');

                $units = $b->details->map(function ($d) {
                    return [
                        'id_detail' => $d->id_detail,
                        'id_produk' => $d->id_produk,
                        'nama_produk' => $d->produk ? $d->produk->nama_produk : '-',
                        'id_unit' => $d->id_unit,
                        'nomor_unit' => $d->nomor_unit ?: ($d->unit ? $d->unit->nomor_unit : 1),
                        'nama_unit' => $d->nama_unit ?: ($d->unit ? $d->unit->nama_unit : 'Unit 1'),
                        'kondisi_ambil' => $d->kondisi_ambil,
                        'kondisi_kembali' => $d->kondisi_kembali,
                        'status_unit' => $d->unit ? $d->unit->status : 'disewa',
                        'harga_satuan' => (float)$d->harga_satuan,
                        'subtotal' => (float)$d->subtotal,
                    ];
                });

                return [
                    'no' => $index + 1,
                    'id_booking' => $b->id_booking,
                    'no_booking' => $b->no_booking,
                    'no_nota' => $b->no_nota,
                    'nama_konsumen' => $b->pelanggan ? $b->pelanggan->nama_pelanggan : 'Pelanggan Umum',
                    'telepon' => $b->pelanggan ? $b->pelanggan->no_telepon : '-',
                    'item' => $items ?: 'Busana Sewa',
                    'total_item' => $b->details->sum('jumlah') ?: 1,
                    'units' => $units,
                    'pickup' => $b->tgl_ambil ? $b->tgl_ambil->format('d/m/Y') : '-',
                    'pakai' => $b->tgl_pakai ? $b->tgl_pakai->format('d/m/Y') : '-',
                    'pickin' => $b->tgl_kembali_rencana ? $b->tgl_kembali_rencana->format('d/m/Y') : '-',
                    'is_overdue' => $isOverdue,
                    'days_overdue' => $daysOverdue,
                    'status' => $b->status_sewa,
                    'status_label' => ucfirst($b->status_sewa),
                    'status_pembayaran' => $b->status_pembayaran,
                    'total_tagihan' => (float)$b->total_tagihan,
                    'total_tagihan_formatted' => 'Rp ' . number_format($b->total_tagihan, 0, ',', '.'),
                    'denda' => $totalDenda,
                    'denda_formatted' => 'Rp ' . number_format($totalDenda, 0, ',', '.'),
                    'denda_keterlambatan' => $dendaTelat,
                    'denda_kerusakan' => (float)$b->denda_kerusakan,
                    'denda_kehilangan' => (float)$b->denda_kehilangan,
                    'keterangan_denda' => $b->keterangan_denda,
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memuat data booking: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil daftar data pesanan (detail produk per booking) untuk pages/pesanan-tabel.html
     */
    public function pesanan(Request $request)
    {
        try {
            $query = DetailBooking::with(['booking.pelanggan', 'produk.kategori'])
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_detail');

            if ($request->has('q') && !empty($request->q)) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->whereHas('produk', function ($pr) use ($q) {
                        $pr->where('nama_produk', 'like', "%{$q}%");
                    })
                    ->orWhereHas('booking', function ($b) use ($q) {
                        $b->where('no_booking', 'like', "%{$q}%")
                          ->orWhere('no_nota', 'like', "%{$q}%")
                          ->orWhereHas('pelanggan', function ($p) use ($q) {
                              $p->where('nama_pelanggan', 'like', "%{$q}%");
                          });
                    });
                });
            }

            // Filter Bulan & Tahun dari tanggal sewa booking
            if ($request->has('month') && !empty($request->month)) {
                $query->whereHas('booking', function ($b) use ($request) {
                    $b->whereMonth('tgl_ambil', $request->month);
                });
            }
            if ($request->has('year') && !empty($request->year)) {
                $query->whereHas('booking', function ($b) use ($request) {
                    $b->whereYear('tgl_ambil', $request->year);
                });
            }

            $details = $query->get();

            $data = $details->map(function ($d, $index) {
                $b = $d->booking;
                $pr = $d->produk;

                return [
                    'no' => $index + 1,
                    'id_detail' => $d->id_detail,
                    'id_booking' => $b ? $b->id_booking : null,
                    'no_booking' => $b ? $b->no_booking : '-',
                    'no_nota' => $b ? $b->no_nota : '-',
                    'nama_konsumen' => ($b && $b->pelanggan) ? $b->pelanggan->nama_pelanggan : '-',
                    'item' => $pr ? $pr->nama_produk : 'Produk',
                    'kategori' => ($pr && $pr->kategori) ? $pr->kategori->nama_kategori : '-',
                    'foto_produk' => $pr ? $pr->foto_produk : null,
                    'jumlah' => $d->jumlah . ' Item',
                    'jumlah_raw' => $d->jumlah,
                    'harga_satuan' => (float)$d->harga_satuan,
                    'harga_satuan_formatted' => 'Rp ' . number_format($d->harga_satuan, 0, ',', '.'),
                    'subtotal' => (float)$d->subtotal,
                    'subtotal_formatted' => 'Rp ' . number_format($d->subtotal, 0, ',', '.'),
                    'tgl_ambil' => ($b && $b->tgl_ambil) ? $b->tgl_ambil->format('d/m/Y') : '-',
                    'tgl_kembali' => ($b && $b->tgl_kembali_rencana) ? $b->tgl_kembali_rencana->format('d/m/Y') : '-',
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memuat data pesanan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil detail lengkap 1 booking
     */
    public function show($id)
    {
        try {
            $booking = Booking::with(['pelanggan', 'details.produk.kategori', 'details.unit', 'pembayaran'])->findOrFail($id);

            // Periksa keterlambatan pengembalian (otomatis denda 20% jika telat & belum dikembalikan)
            $today = now()->startOfDay();
            $tglKembali = $booking->tgl_kembali_rencana ? \Carbon\Carbon::parse($booking->tgl_kembali_rencana)->startOfDay() : null;
            $isReturned = in_array(strtolower($booking->status_sewa), ['selesai', 'kembali']);

            $isOverdue = false;
            $daysOverdue = 0;
            if ($tglKembali && !$isReturned && $today->gt($tglKembali)) {
                $isOverdue = true;
                $daysOverdue = $today->diffInDays($tglKembali);
            }

            $nominalBarang = (float)($booking->subtotal_produk ?: $booking->total_tagihan);
            $dendaTelat = (float)$booking->denda_keterlambatan;
            if ($isOverdue && $dendaTelat <= 0) {
                $dendaTelat = round($nominalBarang * 0.20);
            }
            $booking->denda_keterlambatan = $dendaTelat;
            $booking->total_denda = $dendaTelat + (float)$booking->denda_kerusakan + (float)$booking->denda_kehilangan;
            $booking->is_overdue = $isOverdue;
            $booking->days_overdue = $daysOverdue;

            return response()->json([
                'status' => 'success',
                'data' => $booking,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Booking tidak ditemukan',
            ], 404);
        }
    }

    /**
     * Memperbarui data booking
     */
    public function update(Request $request, $id)
    {
        try {
            $booking = Booking::with('details.unit', 'details.produk')->findOrFail($id);

            $validated = $request->validate([
                'tgl_ambil' => 'sometimes|required|date',
                'tgl_pakai' => 'sometimes|required|date',
                'tgl_kembali_rencana' => 'sometimes|required|date',
                'tgl_kembali_aktual' => 'nullable|date',
                'status_sewa' => 'sometimes|required|string|in:booking,diambil,selesai,kembali,batal',
                'status_pembayaran' => 'sometimes|required|string|in:LUNAS,DP,BELUM LUNAS',
                'denda_keterlambatan' => 'nullable|numeric|min:0',
                'denda_kerusakan' => 'nullable|numeric|min:0',
                'denda_kehilangan' => 'nullable|numeric|min:0',
                'keterangan_denda' => 'nullable|string',
                'catatan' => 'nullable|string',
            ]);

            // Aturan Sewa: Baju dipakai maksimal 1 hari.
            // Ambil (Pickup) = H-1, Pakai = Hari-H, Kembali (Pickin) = H+1
            if (isset($validated['tgl_pakai'])) {
                $pakaiDate = \Carbon\Carbon::parse($validated['tgl_pakai']);
                if (empty($validated['tgl_ambil'])) {
                    $validated['tgl_ambil'] = (clone $pakaiDate)->subDay()->toDateString();
                }
                if (empty($validated['tgl_kembali_rencana'])) {
                    $validated['tgl_kembali_rencana'] = (clone $pakaiDate)->addDay()->toDateString();
                }
                $validated['durasi_sewa_hari'] = 1;
            }

            // Jika status berubah menjadi selesai/kembali
            if (isset($validated['status_sewa']) && in_array(strtolower($validated['status_sewa']), ['selesai', 'kembali'])) {
                if (empty($validated['tgl_kembali_aktual']) && empty($booking->tgl_kembali_aktual)) {
                    $validated['tgl_kembali_aktual'] = now()->toDateString();
                }

                // Jika sebelumnya belum selesai, kembalikan unit menjadi tersedia & sinkronkan stok produk
                if (!in_array(strtolower($booking->status_sewa), ['selesai', 'kembali'])) {
                    foreach ($booking->details as $detail) {
                        if ($detail->unit) {
                            $detail->unit->status = 'tersedia';
                            $detail->unit->kondisi = 'Baik';
                            $detail->unit->save();
                        }
                        if ($detail->produk) {
                            $detail->produk->syncStokFromUnits();
                        }
                    }
                }
            } elseif (isset($validated['status_sewa']) && in_array(strtolower($booking->status_sewa), ['selesai', 'kembali']) && !in_array(strtolower($validated['status_sewa']), ['selesai', 'kembali'])) {
                // Jika status dibatalkan dari selesai kembali ke booking/diambil
                $validated['tgl_kembali_aktual'] = null;
                foreach ($booking->details as $detail) {
                    if ($detail->unit) {
                        $detail->unit->status = 'disewa';
                        $detail->unit->save();
                    }
                    if ($detail->produk) {
                        $detail->produk->syncStokFromUnits();
                    }
                }
            }

            // Denda otomatis 20% dari nominal bayar barang jika lewat tanggal kembali & belum selesai
            $statusToCheck = isset($validated['status_sewa']) ? strtolower($validated['status_sewa']) : strtolower($booking->status_sewa);
            $kembaliTarget = isset($validated['tgl_kembali_rencana']) ? \Carbon\Carbon::parse($validated['tgl_kembali_rencana']) : ($booking->tgl_kembali_rencana ? \Carbon\Carbon::parse($booking->tgl_kembali_rencana) : null);

            if (!isset($validated['denda_keterlambatan'])) {
                if ($kembaliTarget && !in_array($statusToCheck, ['selesai', 'kembali']) && now()->startOfDay()->gt($kembaliTarget->startOfDay())) {
                    $nominal = (float)($booking->subtotal_produk ?: $booking->total_tagihan);
                    $validated['denda_keterlambatan'] = round($nominal * 0.20);
                } elseif (in_array($statusToCheck, ['selesai', 'kembali']) && (float)$booking->denda_keterlambatan <= 0) {
                    $validated['denda_keterlambatan'] = 0;
                }
            }

            // total_denda dihitung otomatis oleh MySQL generated column dari denda_keterlambatan + denda_kerusakan + denda_kehilangan
            unset($validated['total_denda']);

            // Hitung durasi sewa hari jika tanggal berubah
            $tglAmbil = $validated['tgl_ambil'] ?? $booking->tgl_ambil;
            $tglKembali = $validated['tgl_kembali_rencana'] ?? $booking->tgl_kembali_rencana;
            if ($tglAmbil && $tglKembali) {
                $start = \Carbon\Carbon::parse($tglAmbil);
                $end = \Carbon\Carbon::parse($tglKembali);
                $validated['durasi_sewa_hari'] = max(1, $start->diffInDays($end));
            }

            $booking->update($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Data booking berhasil diperbarui',
                'data' => $booking->fresh(['pelanggan', 'details.produk', 'details.unit'])
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui booking: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Memproses pengembalian barang dan penetapan denda (20% telat + kerusakan + kehilangan)
     */
    public function kembalikan(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            $booking = Booking::with(['details.unit', 'details.produk', 'pelanggan'])->findOrFail($id);

            $validated = $request->validate([
                'tgl_kembali_aktual' => 'nullable|date',
                'denda_keterlambatan' => 'nullable|numeric|min:0',
                'denda_kerusakan' => 'nullable|numeric|min:0',
                'denda_kehilangan' => 'nullable|numeric|min:0',
                'keterangan_denda' => 'nullable|string',
                'units' => 'nullable|array',
                'units.*.id_detail' => 'nullable|integer',
                'units.*.id_unit' => 'nullable|integer',
                'units.*.kondisi_kembali' => 'nullable|string',
                'bayar_denda' => 'nullable|boolean',
                'metode_bayar_denda' => 'nullable|string|in:TUNAI,BANK,QRIS',
                'uang_diterima_denda' => 'nullable|numeric',
                'catatan' => 'nullable|string',
            ]);

            $today = now()->startOfDay();
            $tglKembaliRencana = $booking->tgl_kembali_rencana ? \Carbon\Carbon::parse($booking->tgl_kembali_rencana)->startOfDay() : null;
            $isOverdue = $tglKembaliRencana && $today->gt($tglKembaliRencana);
            $nominalBarang = (float)($booking->subtotal_produk ?: $booking->total_tagihan);

            // Denda keterlambatan 20% otomatis jika telat dan tidak diinput manual
            $dendaTelat = isset($validated['denda_keterlambatan']) 
                ? (float)$validated['denda_keterlambatan'] 
                : ($isOverdue ? round($nominalBarang * 0.20) : 0);

            $dendaRusak = isset($validated['denda_kerusakan']) ? (float)$validated['denda_kerusakan'] : 0;
            $dendaHilang = isset($validated['denda_kehilangan']) ? (float)$validated['denda_kehilangan'] : 0;
            $keteranganDenda = $validated['keterangan_denda'] ?? null;

            // Update kondisi dan status setiap unit produk
            $submittedUnits = collect($request->input('units', []))->keyBy('id_detail');

            foreach ($booking->details as $detail) {
                $unitUpdate = $submittedUnits->get($detail->id_detail);
                $kondisiKembali = $unitUpdate ? ($unitUpdate['kondisi_kembali'] ?? 'Baik') : 'Baik';

                $detail->kondisi_kembali = $kondisiKembali;
                $detail->save();

                $unit = $detail->unit;
                if (!$unit && $detail->id_unit) {
                    $unit = UnitProduk::find($detail->id_unit);
                }

                if ($unit) {
                    $unit->kondisi = $kondisiKembali;
                    $kLower = strtolower($kondisiKembali);
                    if ($kLower === 'rusak') {
                        $unit->status = 'rusak';
                    } elseif ($kLower === 'hilang') {
                        $unit->status = 'hilang';
                    } else {
                        // Kondisi Baik -> kembali tersedia
                        $unit->status = 'tersedia';
                    }
                    $unit->save();
                }

                // Sinkronkan stok produk dari unit_produk
                if ($detail->produk) {
                    $detail->produk->syncStokFromUnits();
                }
            }

            $totalDenda = $dendaTelat + $dendaRusak + $dendaHilang;

            // Update booking
            $booking->status_sewa = 'selesai';
            $booking->tgl_kembali_aktual = $validated['tgl_kembali_aktual'] ?? now()->toDateString();
            $booking->denda_keterlambatan = $dendaTelat;
            $booking->denda_kerusakan = $dendaRusak;
            $booking->denda_kehilangan = $dendaHilang;
            $booking->keterangan_denda = $keteranganDenda;
            if (!empty($validated['catatan'])) {
                $booking->catatan = ($booking->catatan ? $booking->catatan . "\n" : "") . $validated['catatan'];
            }
            $booking->save();

            // Catat pembayaran denda jika ada denda dan dibayar
            $pembayaranDenda = null;
            if ($totalDenda > 0 && (!empty($validated['bayar_denda']) || !empty($validated['uang_diterima_denda']))) {
                $metode = strtoupper($validated['metode_bayar_denda'] ?? 'TUNAI');
                $uangDiterima = isset($validated['uang_diterima_denda']) ? (float)$validated['uang_diterima_denda'] : $totalDenda;
                $kembalian = max(0, $uangDiterima - $totalDenda);

                $noBukti = 'PAY-DND-' . date('ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
                $activeUserId = User::resolveActiveUserId($request);
                $pembayaranDenda = PembayaranTransaksi::create([
                    'no_bukti_bayar' => $noBukti,
                    'id_booking' => $booking->id_booking,
                    'tgl_bayar' => now(),
                    'jenis_pembayaran' => 'DENDA',
                    'jumlah_bayar' => $totalDenda,
                    'uang_diterima' => $uangDiterima,
                    'kembalian' => $kembalian,
                    'metode_bayar' => $metode,
                    'id_user' => $activeUserId,
                    'keterangan' => 'Pembayaran Denda Pengembalian Barang: ' . ($keteranganDenda ?: 'Denda pengembalian'),
                ]);

                // Catat ke Laporan Pemasukan
                LaporanPemasukan::create([
                    'no_transaksi' => 'DND-' . date('ymd') . '-' . str_pad($booking->no_booking, 4, '0', STR_PAD_LEFT),
                    'id_booking' => $booking->id_booking,
                    'tanggal' => now()->toDateString(),
                    'kategori_pemasukan' => 'Denda',
                    'nominal' => $totalDenda,
                    'metode_pembayaran' => $metode,
                    'id_user' => $activeUserId,
                    'keterangan' => "Denda Sewa #{$booking->no_booking} (" . ($booking->pelanggan ? $booking->pelanggan->nama_pelanggan : 'Umum') . "): Telat Rp" . number_format($dendaTelat, 0, ',', '.') . ", Rusak Rp" . number_format($dendaRusak, 0, ',', '.') . ", Hilang Rp" . number_format($dendaHilang, 0, ',', '.'),
                ]);
            }

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Pengembalian barang berhasil diproses!',
                'data' => [
                    'id_booking' => $booking->id_booking,
                    'status_sewa' => $booking->status_sewa,
                    'tgl_kembali_aktual' => $booking->tgl_kembali_aktual,
                    'denda_keterlambatan' => $dendaTelat,
                    'denda_kerusakan' => $dendaRusak,
                    'denda_kehilangan' => $dendaHilang,
                    'total_denda' => $totalDenda,
                    'pembayaran_denda' => $pembayaranDenda,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses pengembalian: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menghapus 1 booking
     */
    public function destroy($id)
    {
        try {
            $booking = Booking::findOrFail($id);
            $booking->details()->delete();
            $booking->pembayaran()->delete();
            $booking->delete();

            return response()->json([
                'status' => 'success',
                'message' => 'Data booking berhasil dihapus',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus booking: ' . $e->getMessage(),
            ], 500);
        }
    }
}
