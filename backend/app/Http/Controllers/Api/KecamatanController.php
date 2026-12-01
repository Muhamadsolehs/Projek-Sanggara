<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Kecamatan;
use App\Models\Booking;

class KecamatanController extends Controller
{
    /**
     * Daftar master 17 Kecamatan Kabupaten Purwakarta beserta klaster zona wilayah
     */
    private function getMaster17Kecamatan(): array
    {
        return [
            ['id_kecamatan' => 1,  'nama_kecamatan' => 'Kec. Purwakarta',    'zona_wilayah' => 'Pusat Kota',         'target_pasar' => 200],
            ['id_kecamatan' => 2,  'nama_kecamatan' => 'Kec. Babakancikao',  'zona_wilayah' => 'Industri & Utara',   'target_pasar' => 120],
            ['id_kecamatan' => 3,  'nama_kecamatan' => 'Kec. Jatiluhur',     'zona_wilayah' => 'Danau & Wisata',     'target_pasar' => 90],
            ['id_kecamatan' => 4,  'nama_kecamatan' => 'Kec. Campaka',       'zona_wilayah' => 'Industri & Utara',   'target_pasar' => 80],
            ['id_kecamatan' => 5,  'nama_kecamatan' => 'Kec. Bungursari',    'zona_wilayah' => 'Industri & Utara',   'target_pasar' => 75],
            ['id_kecamatan' => 6,  'nama_kecamatan' => 'Kec. Pasawahan',     'zona_wilayah' => 'Pusat Kota',         'target_pasar' => 60],
            ['id_kecamatan' => 7,  'nama_kecamatan' => 'Kec. Sukatani',      'zona_wilayah' => 'Industri & Utara',   'target_pasar' => 55],
            ['id_kecamatan' => 8,  'nama_kecamatan' => 'Kec. Plered',        'zona_wilayah' => 'Pusat Kota',         'target_pasar' => 50],
            ['id_kecamatan' => 9,  'nama_kecamatan' => 'Kec. Darangdan',     'zona_wilayah' => 'Selatan Pegunungan', 'target_pasar' => 45],
            ['id_kecamatan' => 10, 'nama_kecamatan' => 'Kec. Bojong',        'zona_wilayah' => 'Selatan Pegunungan', 'target_pasar' => 40],
            ['id_kecamatan' => 11, 'nama_kecamatan' => 'Kec. Wanayasa',      'zona_wilayah' => 'Selatan Pegunungan', 'target_pasar' => 40],
            ['id_kecamatan' => 12, 'nama_kecamatan' => 'Kec. Kiarapedes',    'zona_wilayah' => 'Selatan Pegunungan', 'target_pasar' => 35],
            ['id_kecamatan' => 13, 'nama_kecamatan' => 'Kec. Cibatu',        'zona_wilayah' => 'Industri & Utara',   'target_pasar' => 35],
            ['id_kecamatan' => 14, 'nama_kecamatan' => 'Kec. Pondoksalam',   'zona_wilayah' => 'Pusat Kota',         'target_pasar' => 30],
            ['id_kecamatan' => 15, 'nama_kecamatan' => 'Kec. Tegalwaru',     'zona_wilayah' => 'Danau & Wisata',     'target_pasar' => 25],
            ['id_kecamatan' => 16, 'nama_kecamatan' => 'Kec. Maniis',        'zona_wilayah' => 'Danau & Wisata',     'target_pasar' => 20],
            ['id_kecamatan' => 17, 'nama_kecamatan' => 'Kec. Sukasari',      'zona_wilayah' => 'Danau & Wisata',     'target_pasar' => 20],
        ];
    }

    /**
     * Normalisasi nama kecamatan agar variasi seperti "Sukatani", "Kec. Sukatani",
     * "Kecamatan Sukatani", atau "Pondok Salam" cocok secara konsisten.
     */
    private function normalizeKecamatanKey(?string $raw): string
    {
        if (!$raw) {
            return '';
        }
        $clean = strtolower(trim($raw));
        $clean = preg_replace('/^(kecamatan|kec\.?)\s*/i', '', $clean);
        $clean = preg_replace('/\s+/', '', $clean);
        return $clean ?? '';
    }

    /**
     * Mengambil daftar master 17 Kecamatan di Purwakarta
     */
    public function index(Request $request)
    {
        try {
            $masterList = collect($this->getMaster17Kecamatan());

            if (Schema::hasTable('kecamatan')) {
                $dbRows = Kecamatan::all();
                if ($dbRows->isNotEmpty()) {
                    $masterList = $dbRows->map(function ($k) {
                        return [
                            'id_kecamatan' => $k->id_kecamatan,
                            'nama_kecamatan' => $k->nama_kecamatan,
                            'zona_wilayah' => $k->zona_wilayah,
                            'target_pasar' => $k->target_pasar,
                        ];
                    });
                }
            }

            if ($request->has('zona') && !empty($request->zona)) {
                $masterList = $masterList->where('zona_wilayah', $request->zona)->values();
            }

            $sortBy = $request->get('sort', 'nama_kecamatan');
            if ($sortBy === 'id') {
                $masterList = $masterList->sortBy('id_kecamatan')->values();
            } else {
                $masterList = $masterList->sortBy('nama_kecamatan')->values();
            }

            $kecamatan = $masterList->map(function ($k) {
                $cleanName = preg_replace('/^Kec\.\s*/i', '', $k['nama_kecamatan']);
                return [
                    'id_kecamatan' => $k['id_kecamatan'],
                    'nama_kecamatan' => $k['nama_kecamatan'],
                    'nama_bersih' => $cleanName,
                    'zona_wilayah' => $k['zona_wilayah'],
                    'target_pasar' => $k['target_pasar'],
                ];
            });

            return response()->json([
                'status' => 'success',
                'total' => $kecamatan->count(),
                'data' => $kecamatan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memuat data kecamatan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengambil data analisa pelanggan & pasar berdasarkan 17 Kecamatan Purwakarta
     * Menggunakan agregasi riil dari tabel booking, pelanggan, detail_booking, dan produk.
     */
    public function analisa(Request $request)
    {
        try {
            $totalSemuaBooking = Booking::count();
            $pembagiPersen = $totalSemuaBooking > 0 ? $totalSemuaBooking : 1;

            // 1. Siapkan peta master 17 Kecamatan Purwakarta
            $master = collect($this->getMaster17Kecamatan());
            $statsByKey = [];
            foreach ($master as $m) {
                $key = $this->normalizeKecamatanKey($m['nama_kecamatan']);
                $statsByKey[$key] = [
                    'id_kecamatan' => $m['id_kecamatan'],
                    'nama_kecamatan' => $m['nama_kecamatan'],
                    'zona_wilayah' => $m['zona_wilayah'],
                    'target_pasar' => $m['target_pasar'],
                    'total_booking' => 0,
                    'total_omset' => 0.0,
                ];
            }

            // 2. Agregasi transaksi booking riil berdasarkan pelanggan.nama_kecamatan
            $bookingRows = DB::table('booking as b')
                ->leftJoin('pelanggan as p', 'b.id_pelanggan', '=', 'p.id_pelanggan')
                ->select('p.nama_kecamatan', 'b.id_booking', 'b.total_tagihan')
                ->get();

            foreach ($bookingRows as $row) {
                $key = $this->normalizeKecamatanKey($row->nama_kecamatan);
                if ($key === '') {
                    continue;
                }

                if (!isset($statsByKey[$key])) {
                    $displayName = trim((string)$row->nama_kecamatan);
                    if (!preg_match('/^kec\.?\s/i', $displayName)) {
                        $displayName = 'Kec. ' . $displayName;
                    }
                    $statsByKey[$key] = [
                        'id_kecamatan' => count($statsByKey) + 1,
                        'nama_kecamatan' => $displayName,
                        'zona_wilayah' => 'Lainnya',
                        'target_pasar' => 50,
                        'total_booking' => 0,
                        'total_omset' => 0.0,
                    ];
                }

                $statsByKey[$key]['total_booking'] += 1;
                $statsByKey[$key]['total_omset'] += (float)$row->total_tagihan;
            }

            // Urutkan peringkat kecamatan dari booking terbanyak, omset tertinggi, lalu id
            $ranking = collect(array_values($statsByKey))
                ->sort(function ($a, $b) {
                    if ($a['total_booking'] !== $b['total_booking']) {
                        return $b['total_booking'] <=> $a['total_booking'];
                    }
                    if ($a['total_omset'] !== $b['total_omset']) {
                        return $b['total_omset'] <=> $a['total_omset'];
                    }
                    return $a['id_kecamatan'] <=> $b['id_kecamatan'];
                })
                ->values();

            $maxBooking = $ranking->max('total_booking');
            if ($maxBooking <= 0) {
                $maxBooking = 1;
            }

            $rankingData = $ranking->map(function ($r, $index) use ($pembagiPersen, $maxBooking) {
                $cleanName = preg_replace('/^Kec\.\s*/i', '', $r['nama_kecamatan']);
                $pct = round(($r['total_booking'] / $pembagiPersen) * 100, 1);
                $barWidth = round(($r['total_booking'] / $maxBooking) * 85, 1);
                if ($r['total_booking'] > 0 && $barWidth < 12) {
                    $barWidth = 12;
                }

                $rank = $index + 1;
                $color = '#64748b';
                if ($rank <= 3) {
                    $color = '#00b87c';
                } elseif ($rank <= 8) {
                    $color = '#0d9488';
                } elseif ($rank <= 13) {
                    $color = '#0284c7';
                }

                return [
                    'rank' => $rank,
                    'id_kecamatan' => $r['id_kecamatan'],
                    'nama_kecamatan' => $r['nama_kecamatan'],
                    'nama_singkat' => $cleanName,
                    'zona_wilayah' => $r['zona_wilayah'],
                    'total_booking' => (int)$r['total_booking'],
                    'total_omset' => (float)$r['total_omset'],
                    'total_omset_formatted' => 'Rp ' . number_format($r['total_omset'], 0, ',', '.'),
                    'persentase_pasar' => $pct,
                    'bar_width_pct' => $barWidth,
                    'bar_color' => $color,
                ];
            });

            // 3. Sebaran Zona Wilayah (Klaster 17 Kecamatan)
            $zonaColors = [
                'Pusat Kota' => '#00b87c',
                'Industri & Utara' => '#0284c7',
                'Danau & Wisata' => '#38bdf8',
                'Selatan Pegunungan' => '#f59e0b',
                'Lainnya' => '#64748b',
            ];

            $zonaOrder = ['Pusat Kota', 'Industri & Utara', 'Danau & Wisata', 'Selatan Pegunungan'];
            $zonaGrouped = $rankingData->groupBy('zona_wilayah');
            $totalZonaBooking = $rankingData->sum('total_booking');
            $pembagiZona = $totalZonaBooking > 0 ? $totalZonaBooking : 1;

            // Pastikan 4 zona utama selalu tampil, ditambah zona lain bila ada data
            $allZonaKeys = collect($zonaOrder)
                ->merge($zonaGrouped->keys())
                ->unique()
                ->values();

            $sebaranZona = $allZonaKeys->map(function ($zonaName) use ($zonaGrouped, $pembagiZona, $zonaColors) {
                $items = $zonaGrouped->get($zonaName, collect());
                $bookingCount = $items->sum('total_booking');
                $kecCount = $items->count();
                $pct = round(($bookingCount / $pembagiZona) * 100, 1);

                return [
                    'zona' => $zonaName,
                    'booking_count' => (int)$bookingCount,
                    'kecamatan_count' => (int)$kecCount,
                    'persentase' => $pct,
                    'color' => $zonaColors[$zonaName] ?? '#64748b',
                ];
            })->values();

            // 4. Busana favorit per kecamatan (dari detail_booking & produk)
            $favRows = DB::table('booking as b')
                ->join('pelanggan as p', 'b.id_pelanggan', '=', 'p.id_pelanggan')
                ->join('detail_booking as db', 'b.id_booking', '=', 'db.id_booking')
                ->join('produk as pr', 'db.id_produk', '=', 'pr.id_produk')
                ->select('p.nama_kecamatan', 'pr.nama_produk', DB::raw('SUM(db.jumlah) as total_qty'))
                ->groupBy('p.nama_kecamatan', 'pr.id_produk', 'pr.nama_produk')
                ->orderByDesc('total_qty')
                ->get();

            $favByKey = [];
            foreach ($favRows as $fr) {
                $k = $this->normalizeKecamatanKey($fr->nama_kecamatan);
                if ($k !== '' && !isset($favByKey[$k])) {
                    $favByKey[$k] = $fr->nama_produk;
                }
            }

            // 5. Top 3 Wilayah Teratas
            $top3 = $rankingData->take(3)->map(function ($r) use ($favByKey) {
                $key = $this->normalizeKecamatanKey($r['nama_kecamatan']);
                $favorit = $favByKey[$key] ?? ($r['total_booking'] > 0 ? 'Busana & Aksesoris' : 'Belum ada transaksi');

                return [
                    'rank' => $r['rank'],
                    'id_kecamatan' => $r['id_kecamatan'],
                    'nama_kecamatan' => $r['nama_kecamatan'],
                    'nama_singkat' => $r['nama_singkat'],
                    'total_booking' => $r['total_booking'],
                    'total_omset_formatted' => $r['total_omset_formatted'],
                    'busana_favorit' => $favorit,
                ];
            })->values();

            return response()->json([
                'status' => 'success',
                'data' => [
                    'total_booking_keseluruhan' => $totalSemuaBooking,
                    'total_kecamatan' => $rankingData->count(),
                    'ranking_17_kecamatan' => $rankingData,
                    'sebaran_zona' => $sebaranZona,
                    'top_3' => $top3,
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memuat analisa kecamatan: ' . $e->getMessage(),
            ], 500);
        }
    }
}
