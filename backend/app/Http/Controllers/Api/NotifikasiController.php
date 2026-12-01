<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\FcmToken;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NotifikasiController extends Controller
{
    /**
     * Mengambil daftar notifikasi jadwal pengambilan & penyerahan/pengembalian barang sesuai tanggal
     */
    public function getJadwalNotifikasi(Request $request)
    {
        try {
            $today = Carbon::today();
            $tomorrow = (clone $today)->addDay();

            $bookings = Booking::with(['pelanggan', 'details.produk', 'details.unit'])
                ->where('status_sewa', '!=', 'dibatalkan')
                ->where('status_sewa', '!=', 'selesai')
                ->get();

            $notifications = [];
            $countPengambilanHariIni = 0;
            $countPengembalianHariIni = 0;
            $countOverdue = 0;

            foreach ($bookings as $b) {
                $custName = $b->pelanggan ? $b->pelanggan->nama_pelanggan : 'Pelanggan Umum';
                $custPhone = $b->pelanggan ? $b->pelanggan->no_telepon : '-';
                
                $itemNames = $b->details->map(function ($d) {
                    $prodName = $d->produk ? $d->produk->nama_produk : 'Busana';
                    $unitName = $d->nama_unit ?: ($d->unit ? $d->unit->nama_unit : 'Unit 1');
                    return "{$prodName} ({$unitName})";
                })->join(', ');

                $tglAmbil = $b->tgl_ambil ? Carbon::parse($b->tgl_ambil)->startOfDay() : null;
                $tglKembali = $b->tgl_kembali_rencana ? Carbon::parse($b->tgl_kembali_rencana)->startOfDay() : null;
                $statusSewa = strtolower($b->status_sewa);

                // 1. Notifikasi Keterlambatan Pengembalian (Overdue)
                if ($statusSewa === 'diambil' && $tglKembali && $today->gt($tglKembali)) {
                    $daysLate = abs((int)$today->diffInDays($tglKembali));
                    $countOverdue++;
                    $notifications[] = [
                        'id' => "notif-overdue-{$b->id_booking}",
                        'id_booking' => $b->id_booking,
                        'no_nota' => $b->no_nota,
                        'no_booking' => $b->no_booking,
                        'kategori' => 'overdue',
                        'kategori_label' => 'Terlambat Pengembalian',
                        'level' => 'danger',
                        'judul' => "Peringatan: Pengembalian Terlambat {$daysLate} Hari!",
                        'pesan' => "Booking #{$b->no_booking} oleh {$custName} ({$itemNames}) melewati batas waktu kembali ({$tglKembali->format('d M Y')}). Denda keterlambatan 20% berlaku otomatis.",
                        'pelanggan' => $custName,
                        'no_telepon' => $custPhone,
                        'produk' => $itemNames,
                        'tanggal_target' => $tglKembali->toDateString(),
                        'tanggal_target_formatted' => $tglKembali->format('d M Y'),
                        'status_sewa' => $b->status_sewa,
                        'is_today' => false,
                        'is_overdue' => true,
                        'created_at' => now()->toIso8601String(),
                    ];
                }

                // 2. Notifikasi Pengembalian Hari Ini
                elseif ($statusSewa === 'diambil' && $tglKembali && $today->equalTo($tglKembali)) {
                    $countPengembalianHariIni++;
                    $notifications[] = [
                        'id' => "notif-kembali-today-{$b->id_booking}",
                        'id_booking' => $b->id_booking,
                        'no_nota' => $b->no_nota,
                        'no_booking' => $b->no_booking,
                        'kategori' => 'pengembalian',
                        'kategori_label' => 'Jadwal Pengembalian Hari Ini',
                        'level' => 'warning',
                        'judul' => "Jadwal Pengembalian Hari Ini: {$custName}",
                        'pesan' => "Barang sewa {$itemNames} dijadwalkan dikembalikan hari ini. Mohon periksa kondisi fisik unit saat serah terima barang.",
                        'pelanggan' => $custName,
                        'no_telepon' => $custPhone,
                        'produk' => $itemNames,
                        'tanggal_target' => $tglKembali->toDateString(),
                        'tanggal_target_formatted' => $tglKembali->format('d M Y'),
                        'status_sewa' => $b->status_sewa,
                        'is_today' => true,
                        'is_overdue' => false,
                        'created_at' => now()->toIso8601String(),
                    ];
                }

                // 3. Notifikasi Pengambilan Hari Ini
                if ($statusSewa === 'booking' && $tglAmbil && $today->equalTo($tglAmbil)) {
                    $countPengambilanHariIni++;
                    $notifications[] = [
                        'id' => "notif-ambil-today-{$b->id_booking}",
                        'id_booking' => $b->id_booking,
                        'no_nota' => $b->no_nota,
                        'no_booking' => $b->no_booking,
                        'kategori' => 'pengambilan',
                        'kategori_label' => 'Jadwal Pengambilan Hari Ini',
                        'level' => 'success',
                        'judul' => "Pengambilan Barang Hari Ini: {$custName}",
                        'pesan' => "Pelanggan {$custName} akan mengambil busana: {$itemNames}. Harap siapkan unit fisik di kasir.",
                        'pelanggan' => $custName,
                        'no_telepon' => $custPhone,
                        'produk' => $itemNames,
                        'tanggal_target' => $tglAmbil->toDateString(),
                        'tanggal_target_formatted' => $tglAmbil->format('d M Y'),
                        'status_sewa' => $b->status_sewa,
                        'is_today' => true,
                        'is_overdue' => false,
                        'created_at' => now()->toIso8601String(),
                    ];
                }

                // 4. Notifikasi Pengambilan Besok (H-1)
                elseif ($statusSewa === 'booking' && $tglAmbil && $tomorrow->equalTo($tglAmbil)) {
                    $notifications[] = [
                        'id' => "notif-ambil-tomorrow-{$b->id_booking}",
                        'id_booking' => $b->id_booking,
                        'no_nota' => $b->no_nota,
                        'no_booking' => $b->no_booking,
                        'kategori' => 'pengambilan_besok',
                        'kategori_label' => 'Pengambilan Besok (H-1)',
                        'level' => 'info',
                        'judul' => "Pengambilan Besok: {$custName}",
                        'pesan' => "Persiapan: Besok ada jadwal pengambilan {$itemNames} oleh {$custName}.",
                        'pelanggan' => $custName,
                        'no_telepon' => $custPhone,
                        'produk' => $itemNames,
                        'tanggal_target' => $tglAmbil->toDateString(),
                        'tanggal_target_formatted' => $tglAmbil->format('d M Y'),
                        'status_sewa' => $b->status_sewa,
                        'is_today' => false,
                        'is_overdue' => false,
                        'created_at' => now()->toIso8601String(),
                    ];
                }
            }

            // Urutkan: level danger (overdue) pertama, lalu warning (kembali hari ini), lalu success (ambil hari ini), lalu info
            usort($notifications, function ($a, $b) {
                $priority = ['danger' => 1, 'warning' => 2, 'success' => 3, 'info' => 4];
                return ($priority[$a['level']] ?? 5) <=> ($priority[$b['level']] ?? 5);
            });

            return response()->json([
                'status' => 'success',
                'summary' => [
                    'total_notifikasi' => count($notifications),
                    'pengambilan_hari_ini' => $countPengambilanHariIni,
                    'pengembalian_hari_ini' => $countPengembalianHariIni,
                    'terlambat_overdue' => $countOverdue,
                    'tanggal_sekarang' => $today->format('d F Y'),
                ],
                'data' => $notifications,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memuat notifikasi jadwal: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Menyimpan Device Token FCM dari browser admin/kasir
     */
    public function saveToken(Request $request)
    {
        $validated = $request->validate([
            'token' => 'required|string',
            'id_user' => 'nullable|integer',
            'device_type' => 'nullable|string',
        ]);

        try {
            $token = FcmToken::updateOrCreate(
                ['token' => $validated['token']],
                [
                    'id_user' => \App\Models\User::resolveActiveUserId($request),
                    'device_type' => $validated['device_type'] ?? 'web',
                    'user_agent' => $request->userAgent(),
                ]
            );

            return response()->json([
                'status' => 'success',
                'message' => 'Token FCM berhasil disimpan untuk notifikasi push admin',
                'data' => $token,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menyimpan token: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Mengirim Push Notification menggunakan Firebase Cloud Messaging (Mendukung HTTP v1 & Legacy)
     */
    public function kirimPushNotifikasi(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:100',
            'pesan' => 'required|string|max:255',
            'tipe' => 'nullable|string',
            'url' => 'nullable|string',
        ]);

        $tokens = FcmToken::pluck('token')->unique()->toArray();

        if (empty($tokens)) {
            return response()->json([
                'status' => 'info',
                'message' => 'Belum ada perangkat admin yang mendaftarkan token notifikasi FCM.',
            ]);
        }

        // 1. Cek Service Account JSON untuk HTTP v1 (Metode Resmi & Modern)
        $serviceAccountPath = base_path('firebase-service-account.json');
        if (!file_exists($serviceAccountPath)) {
            $serviceAccountPath = base_path('firebase-service-account.json.json');
        }
        if (!file_exists($serviceAccountPath)) {
            $serviceAccountPath = storage_path('app/firebase-service-account.json');
        }

        if (file_exists($serviceAccountPath)) {
            return $this->kirimViaFcmHttpV1($serviceAccountPath, $tokens, $validated);
        }

        // 2. Fallback: Cek FIREBASE_SERVER_KEY (Legacy)
        $serverKey = env('FIREBASE_SERVER_KEY');
        if (!empty($serverKey)) {
            return $this->kirimViaFcmLegacy($serverKey, $tokens, $validated);
        }

        return response()->json([
            'status' => 'simulated',
            'message' => 'Token terdaftar di database (' . count($tokens) . ' perangkat), tetapi file firebase-service-account.json belum dimasukkan ke folder backend. Notifikasi in-app tetap aktif.',
            'registered_tokens_count' => count($tokens),
        ]);
    }

    /**
     * Kirim FCM via HTTP v1 API (Metode Modern Google)
     */
    private function kirimViaFcmHttpV1(string $serviceAccountPath, array $tokens, array $validated)
    {
        try {
            $json = json_decode(file_get_contents($serviceAccountPath), true);
            $projectId = $json['project_id'] ?? env('FIREBASE_PROJECT_ID', 'sanggara-app');
            $accessToken = $this->getGoogleAccessToken($json);

            if (!$accessToken) {
                throw new \Exception('Gagal membuat Access Token dari file Service Account.');
            }

            $successCount = 0;
            $failCount = 0;

            foreach ($tokens as $t) {
                $payload = [
                    'message' => [
                        'token' => $t,
                        'notification' => [
                            'title' => $validated['judul'],
                            'body' => $validated['pesan'],
                        ],
                        'webpush' => [
                            'headers' => [
                                'Urgency' => 'high',
                            ],
                            'notification' => [
                                'title' => $validated['judul'],
                                'body' => $validated['pesan'],
                                'icon' => '/image/logo.png',
                                'badge' => '/image/logo.png',
                                'requireInteraction' => true,
                            ],
                            'fcm_options' => [
                                'link' => $validated['url'] ?? '/pages/booking-tabel.html',
                            ],
                        ],
                        'data' => [
                            'title' => $validated['judul'],
                            'body' => $validated['pesan'],
                            'url' => $validated['url'] ?? '/pages/booking-tabel.html',
                        ],
                    ],
                ];

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post("https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send", $payload);

                if ($response->successful()) {
                    $successCount++;
                } else {
                    $failCount++;
                    Log::warning('FCM HTTP v1 single send error:', ['token' => $t, 'resp' => $response->json()]);
                }
            }

            return response()->json([
                'status' => 'success',
                'message' => "Push notifikasi Firebase HTTP v1 berhasil dikirim ke {$successCount} perangkat!",
                'success_count' => $successCount,
                'fail_count' => $failCount,
            ]);
        } catch (\Exception $e) {
            Log::error('FCM HTTP v1 error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengirim via FCM HTTP v1: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Kirim FCM via Legacy HTTP API
     */
    private function kirimViaFcmLegacy(string $serverKey, array $tokens, array $validated)
    {
        try {
            $response = Http::withHeaders([
                'Authorization' => 'key=' . $serverKey,
                'Content-Type' => 'application/json',
            ])->post('https://fcm.googleapis.com/fcm/send', [
                'registration_ids' => $tokens,
                'notification' => [
                    'title' => $validated['judul'],
                    'body' => $validated['pesan'],
                    'icon' => '/image/logo.png',
                    'click_action' => $validated['url'] ?? '/pages/booking-tabel.html',
                ],
                'data' => [
                    'tipe' => $validated['tipe'] ?? 'jadwal',
                    'url' => $validated['url'] ?? '/pages/booking-tabel.html',
                ],
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Push notifikasi Firebase berhasil dikirim!',
                'fcm_response' => $response->json(),
            ]);
        } catch (\Exception $e) {
            Log::error('FCM Send Error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal mengirim push notifikasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Membuat Google OAuth2 Access Token dari Service Account JSON menggunakan JWT RSA-SHA256
     */
    private function getGoogleAccessToken(array $sa)
    {
        $clientEmail = $sa['client_email'] ?? null;
        $privateKey = $sa['private_key'] ?? null;

        if (!$clientEmail || !$privateKey) return null;

        $header = rtrim(strtr(base64_encode(json_encode(['alg' => 'RS256', 'typ' => 'JWT'])), '+/', '-_'), '=');
        $now = time();
        $claim = [
            'iss' => $clientEmail,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud' => 'https://oauth2.googleapis.com/token',
            'exp' => $now + 3600,
            'iat' => $now,
        ];
        $payload = rtrim(strtr(base64_encode(json_encode($claim)), '+/', '-_'), '=');

        $sig = '';
        if (!openssl_sign("{$header}.{$payload}", $sig, $privateKey, OPENSSL_ALGO_SHA256)) {
            return null;
        }
        $signedJwt = "{$header}.{$payload}." . rtrim(strtr(base64_encode($sig), '+/', '-_'), '=');

        $resp = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $signedJwt,
        ]);

        return $resp->json('access_token');
    }

    /**
     * Broadcast otomatis jadwal hari ini ke semua admin
     */
    public function broadcastJadwalHariIni()
    {
        $req = new Request();
        $res = $this->getJadwalNotifikasi($req);
        $data = $res->getData(true);

        if (empty($data['data'])) {
            return response()->json([
                'status' => 'info',
                'message' => 'Tidak ada jadwal sewa hari ini untuk diberitahukan.',
            ]);
        }

        $summary = $data['summary'];
        $title = "Sanggara: Jadwal Sewa Hari Ini (" . count($data['data']) . " Tugas)";
        $body = "Pengambilan: {$summary['pengambilan_hari_ini']} item | Pengembalian: {$summary['pengembalian_hari_ini']} item | Terlambat: {$summary['terlambat_overdue']} item.";

        $pushReq = new Request([
            'judul' => $title,
            'pesan' => $body,
            'tipe' => 'jadwal_harian',
            'url' => '/pages/booking-kalender.html',
        ]);

        return $this->kirimPushNotifikasi($pushReq);
    }
}
