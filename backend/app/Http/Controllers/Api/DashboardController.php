<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Booking;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\LaporanPemasukan;
use App\Models\LaporanPengeluaran;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // 1. Surplus Keuangan Bersih
            $totalPemasukan = (float) LaporanPemasukan::sum('nominal');
            $totalPengeluaran = (float) LaporanPengeluaran::sum('nominal');
            $totalOmsetBooking = (float) Booking::sum('total_tagihan');
            $surplusBersih = $totalPemasukan - $totalPengeluaran;
            $margin = $totalPemasukan > 0 ? round(($surplusBersih / $totalPemasukan) * 100, 1) : 0;

            // 2. Total Transaksi Booking
            $totalBooking = Booking::count();
            $lunasCount = Booking::where('status_pembayaran', 'LUNAS')->count();
            $dpCount = Booking::where('status_pembayaran', 'DP')->count();
            $persenLunas = $totalBooking > 0 ? round(($lunasCount / $totalBooking) * 100, 1) : 0;
            $persenDp = $totalBooking > 0 ? round(($dpCount / $totalBooking) * 100, 1) : 0;

            // 3. Pasar Terbesar & Ranking Kecamatan (Langsung dari tabel booking & pelanggan)
            $kecStats = DB::table('booking as b')
                ->join('pelanggan as p', 'b.id_pelanggan', '=', 'p.id_pelanggan')
                ->select(
                    DB::raw("COALESCE(NULLIF(p.nama_kecamatan, ''), 'Lainnya') as nama_kecamatan"),
                    DB::raw('COUNT(b.id_booking) as total_booking'),
                    DB::raw('COALESCE(SUM(b.total_tagihan), 0) as total_omset')
                )
                ->groupBy('p.nama_kecamatan')
                ->orderByDesc('total_booking')
                ->get();

            // Jika belum ada booking berelasi ke pelanggan, ambil dari data sebaran pelanggan
            if ($kecStats->isEmpty()) {
                $kecStats = DB::table('pelanggan')
                    ->select(
                        DB::raw("COALESCE(NULLIF(nama_kecamatan, ''), 'Lainnya') as nama_kecamatan"),
                        DB::raw('COUNT(id_pelanggan) as total_booking'),
                        DB::raw('0 as total_omset')
                    )
                    ->groupBy('nama_kecamatan')
                    ->orderByDesc('total_booking')
                    ->get();
            }

            $totalBookingCount = max($totalBooking, $kecStats->sum('total_booking'), 1);

            $top5Kecamatan = $kecStats->take(5)->map(function ($item) use ($totalBookingCount) {
                $item->persentase_pasar = round(($item->total_booking / $totalBookingCount) * 100, 1);
                $item->total_omset_formatted = 'Rp ' . number_format($item->total_omset, 0, ',', '.');
                return $item;
            });

            $topKecamatan = $top5Kecamatan->first();
            $totalKecamatan = $kecStats->count();

            // 4. Kesiapan Stok & Status Fisik Unit
            $totalProduk = Produk::count();
            $totalUnit = UnitProduk::count();
            $siapUnit = UnitProduk::where('status', 'tersedia')->count();
            $sewaUnit = UnitProduk::where('status', 'disewa')->count();
            $cuciUnit = UnitProduk::whereIn('status', ['cuci', 'perawatan'])->count();
            $rusakUnit = UnitProduk::where('status', 'rusak')->count();

            $persenSiap = $totalUnit > 0 ? round(($siapUnit / $totalUnit) * 100, 1) : 0;
            $persenSewa = $totalUnit > 0 ? round(($sewaUnit / $totalUnit) * 100, 1) : 0;
            $persenCuci = $totalUnit > 0 ? round(($cuciUnit / $totalUnit) * 100, 1) : 0;
            $persenRusak = $totalUnit > 0 ? round(($rusakUnit / $totalUnit) * 100, 1) : 0;

            // 5. Arus Kas 12 Bulan (Januari - Desember) untuk Bar Chart
            $currentYear = date('Y');
            $monthlyPemasukan = DB::table('laporan_pemasukan')
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(nominal) as total'))
                ->whereYear('tanggal', $currentYear)
                ->groupBy(DB::raw('MONTH(tanggal)'))
                ->pluck('total', 'bulan')
                ->all();

            $monthlyPengeluaran = DB::table('laporan_pengeluaran')
                ->select(DB::raw('MONTH(tanggal) as bulan'), DB::raw('SUM(nominal) as total'))
                ->whereYear('tanggal', $currentYear)
                ->groupBy(DB::raw('MONTH(tanggal)'))
                ->pluck('total', 'bulan')
                ->all();

            $bulanNames = [
                1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
                7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
            ];

            $arusKas12Bulan = [];
            $maxCashflowVal = 100000;

            foreach ($bulanNames as $mNum => $mLabel) {
                $in = isset($monthlyPemasukan[$mNum]) ? (float)$monthlyPemasukan[$mNum] : 0;
                $out = isset($monthlyPengeluaran[$mNum]) ? (float)$monthlyPengeluaran[$mNum] : 0;
                if ($in > $maxCashflowVal) $maxCashflowVal = $in;
                if ($out > $maxCashflowVal) $maxCashflowVal = $out;

                $arusKas12Bulan[] = [
                    'bulan_angka' => $mNum,
                    'nama_bulan' => $mLabel,
                    'pemasukan' => $in,
                    'pengeluaran' => $out,
                    'surplus' => $in - $out,
                    'pemasukan_formatted' => 'Rp ' . number_format($in, 0, ',', '.'),
                    'pengeluaran_formatted' => 'Rp ' . number_format($out, 0, ',', '.')
                ];
            }

            foreach ($arusKas12Bulan as &$m) {
                $m['bar_in_height'] = $maxCashflowVal > 0 ? max(round(($m['pemasukan'] / $maxCashflowVal) * 120), ($m['pemasukan'] > 0 ? 12 : 4)) : 4;
                $m['bar_out_height'] = $maxCashflowVal > 0 ? max(round(($m['pengeluaran'] / $maxCashflowVal) * 120), ($m['pengeluaran'] > 0 ? 12 : 4)) : 4;
            }

            // 6. Kategori Terlaris (Dari detail_booking)
            $kategoriStats = DB::table('detail_booking as db')
                ->join('produk as p', 'db.id_produk', '=', 'p.id_produk')
                ->join('kategori as k', 'p.id_kategori', '=', 'k.id_kategori')
                ->select('k.nama_kategori', DB::raw('SUM(db.jumlah) as total_sewa'))
                ->groupBy('k.id_kategori', 'k.nama_kategori')
                ->orderByDesc('total_sewa')
                ->get();

            $topKategori = $kategoriStats->first();
            $totalSewaSemuaKat = max($kategoriStats->sum('total_sewa'), 1);
            $kategoriTitle = $topKategori ? $topKategori->nama_kategori . ' (' . round(($topKategori->total_sewa / $totalSewaSemuaKat) * 100, 1) . '%)' : 'Belum Ada Transaksi';
            $kategoriDesc = $kategoriStats->count() > 1 ? 'Diikuti ' . $kategoriStats[1]->nama_kategori : 'Koleksi siap disewa';

            // 7. Pos Biaya Terbesar (Dari laporan_pengeluaran)
            $bebanStats = DB::table('laporan_pengeluaran')
                ->select('kategori_beban', DB::raw('SUM(nominal) as total'))
                ->groupBy('kategori_beban')
                ->orderByDesc('total')
                ->get();

            $topBeban = $bebanStats->first();
            $totalSemuaBeban = max($totalPengeluaran, 1);
            $bebanTitle = $topBeban ? $topBeban->kategori_beban . ' (' . round(($topBeban->total / $totalSemuaBeban) * 100, 1) . '%)' : 'Belum Ada Beban';
            $bebanDesc = $bebanStats->count() > 1 ? 'Diikuti ' . $bebanStats[1]->kategori_beban : 'Total Rp ' . number_format($totalPengeluaran, 0, ',', '.');

            // 8. Puncak Musim Sewa
            $peakMonth = collect($arusKas12Bulan)->sortByDesc('pemasukan')->first();
            $puncakTitle = ($peakMonth && $peakMonth['pemasukan'] > 0) ? $peakMonth['nama_bulan'] . ' (' . $peakMonth['pemasukan_formatted'] . ')' : 'Belum Ada Transaksi';
            $puncakDesc = ($peakMonth && $peakMonth['pemasukan'] > 0) ? 'Surplus ' . ($peakMonth['surplus'] >= 0 ? 'bersih ' : 'defisit ') . 'Rp ' . number_format(abs($peakMonth['surplus']), 0, ',', '.') : 'Data transaksi berjalan';

            return response()->json([
                'status' => 'success',
                'data' => [
                    'cards' => [
                        'surplus_keuangan' => [
                            'nominal' => $surplusBersih,
                            'formatted' => ($surplusBersih < 0 ? '-Rp ' : 'Rp ') . number_format(abs($surplusBersih), 0, ',', '.'),
                            'margin' => $margin . '%',
                            'total_pemasukan' => $totalPemasukan,
                            'total_pemasukan_formatted' => 'Rp ' . number_format($totalPemasukan, 0, ',', '.'),
                            'total_pengeluaran' => $totalPengeluaran,
                            'total_pengeluaran_formatted' => 'Rp ' . number_format($totalPengeluaran, 0, ',', '.'),
                            'total_omset' => $totalOmsetBooking,
                            'total_omset_formatted' => 'Rp ' . number_format($totalOmsetBooking, 0, ',', '.'),
                            'is_positive' => $surplusBersih >= 0
                        ],
                        'transaksi_booking' => [
                            'total' => $totalBooking,
                            'lunas_count' => $lunasCount,
                            'dp_count' => $dpCount,
                            'persen_lunas' => $persenLunas . '%',
                            'persen_dp' => $persenDp . '%',
                        ],
                        'pasar_terbesar' => [
                            'nama_kecamatan' => $topKecamatan ? $topKecamatan->nama_kecamatan : 'Purwakarta',
                            'total_kecamatan' => $totalKecamatan,
                            'total_booking' => $topKecamatan ? $topKecamatan->total_booking : 0,
                            'persentase_pasar' => $topKecamatan ? $topKecamatan->persentase_pasar . '%' : '0%',
                        ],
                        'kesiapan_stok' => [
                            'total_produk' => $totalProduk,
                            'total_unit' => $totalUnit,
                            'siap_sewa' => $siapUnit,
                            'disewa' => $sewaUnit,
                            'cuci' => $cuciUnit,
                            'rusak' => $rusakUnit,
                            'persen_siap' => $persenSiap . '%',
                            'persen_sewa' => $persenSewa . '%',
                            'persen_cuci' => $persenCuci . '%',
                            'persen_rusak' => $persenRusak . '%',
                        ],
                    ],
                    'arus_kas_12_bulan' => $arusKas12Bulan,
                    'top_kecamatan' => $top5Kecamatan,
                    'highlights' => [
                        'kategori_terlaris' => [
                            'title' => $kategoriTitle,
                            'desc' => $kategoriDesc
                        ],
                        'pos_biaya_terbesar' => [
                            'title' => $bebanTitle,
                            'desc' => $bebanDesc
                        ],
                        'puncak_musim' => [
                            'title' => $puncakTitle,
                            'desc' => $puncakDesc
                        ]
                    ]
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
