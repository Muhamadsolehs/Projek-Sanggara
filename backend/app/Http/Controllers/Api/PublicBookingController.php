<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use App\Models\WaNotificationLog;
use App\Models\WaVerification;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PublicBookingController extends Controller
{
    public function __construct(private readonly WhatsAppService $waService)
    {
    }

    /**
     * Langkah 1: Pelanggan daftar / masuk dengan nomor WA dan meminta kode OTP 6 digit.
     */
    public function requestOtp(Request $request)
    {
        $validated = $request->validate([
            'mode' => 'nullable|string|in:register,login',
            'no_wa' => 'required|string|min:9|max:25',
            'nama_pelanggan' => 'nullable|string|max:100',
            'nama_kecamatan' => 'nullable|string|max:60',
            'kelurahan_desa' => 'nullable|string|max:60',
            'alamat_lengkap' => 'nullable|string|max:500',
        ]);

        $mode = $validated['mode'] ?? 'register';
        $noWa = Pelanggan::normalizeWaNumber($validated['no_wa']);

        if (strlen($noWa) < 10 || strlen($noWa) > 15 || !str_starts_with($noWa, '62')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Format nomor WhatsApp tidak valid. Gunakan nomor aktif Indonesia (contoh: 0812xxxxxxxx).',
            ], 422);
        }

        $existingCustomer = $this->findCustomerByWa($noWa);

        if ($mode === 'login' && !$existingCustomer) {
            return response()->json([
                'status' => 'not_registered',
                'message' => 'Nomor WhatsApp ini belum terdaftar. Silakan isi form pendaftaran terlebih dahulu.',
            ], 404);
        }

        if ($mode === 'register' && empty(trim((string)($validated['nama_pelanggan'] ?? ''))) && !$existingCustomer) {
            return response()->json([
                'status' => 'error',
                'message' => 'Nama lengkap wajib diisi untuk pendaftaran pelanggan baru.',
            ], 422);
        }

        // Batasi pengiriman ulang OTP terlalu cepat (cooldown 20 detik)
        $recent = WaVerification::where('no_wa', $noWa)
            ->whereNull('verified_at')
            ->where('created_at', '>=', now()->subSeconds(20))
            ->latest('id')
            ->first();

        if ($recent) {
            return response()->json([
                'status' => 'cooldown',
                'message' => 'Kode OTP baru saja dibuat. Mohon tunggu 20 detik sebelum meminta ulang.',
            ], 429);
        }

        $otp = str_pad((string)random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $nama = trim((string)($validated['nama_pelanggan'] ?? ''))
            ?: ($existingCustomer ? $existingCustomer->nama_pelanggan : 'Pelanggan SBF');

        WaVerification::create([
            'no_wa' => $noWa,
            'kode_otp_hash' => Hash::make($otp),
            'mode' => $mode,
            'nama_pelanggan' => $nama,
            'nama_kecamatan' => trim((string)($validated['nama_kecamatan'] ?? '')) ?: ($existingCustomer->nama_kecamatan ?? null),
            'kelurahan_desa' => trim((string)($validated['kelurahan_desa'] ?? '')) ?: ($existingCustomer->kelurahan_desa ?? null),
            'alamat_lengkap' => trim((string)($validated['alamat_lengkap'] ?? '')) ?: ($existingCustomer->alamat_lengkap ?? null),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $waResult = $this->waService->sendOtp($noWa, $otp, $nama);

        $isDevPreview = !$waResult['sent'] && (app()->environment('local') || config('app.debug'));

        $msg = 'Kode OTP 6 digit telah dikirim ke WhatsApp Anda.';
        if (!$waResult['sent']) {
            if (!empty($waResult['needs_customer_chat_first'])) {
                $msg = 'Silakan kirim pesan ke WhatsApp bisnis ' . ($waResult['wa_business_phone'] ?? '+62 877-8213-0481') . ' terlebih dahulu agar pesan OTP masuk, lalu klik Kirim Ulang OTP.';
            } elseif (!empty($waResult['sandbox'])) {
                $msg = 'Kode OTP berhasil dibuat (mode sandbox lokal).';
            } else {
                $msg = 'Kode OTP dibuat, namun pengiriman via WA Gateway terkendala (' . ($waResult['meta_error_message'] ?? 'periksa log') . ').';
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'data' => [
                'no_wa' => $noWa,
                'masked_wa' => $this->maskWa($noWa),
                'nama_pelanggan' => $nama,
                'expires_in_seconds' => 600,
                'gateway_sent' => $waResult['sent'],
                'provider' => $waResult['provider'] ?? 'sandbox',
                'used_template' => (bool)($waResult['used_template'] ?? false),
                'sandbox_mode' => $waResult['sandbox'],
                'needs_customer_chat_first' => (bool)($waResult['needs_customer_chat_first'] ?? false),
                'wa_business_phone' => $waResult['wa_business_phone'] ?? '+6287782130481',
                'wa_business_link' => $waResult['wa_business_link'] ?? null,
                'meta_error_code' => $waResult['meta_error_code'] ?? null,
                'meta_error_message' => $waResult['meta_error_message'] ?? null,
                'dev_otp' => $isDevPreview ? $otp : null,
            ],
        ]);
    }

    /**
     * Langkah 2: Verifikasi kode OTP WhatsApp & daftarkan/aktifkan akun pelanggan.
     */
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'no_wa' => 'required|string|min:9|max:25',
            'otp' => 'required|string|digits:6',
            'wa_notif_enabled' => 'nullable|boolean',
            'verify_only' => 'nullable|boolean',
        ]);

        $noWa = Pelanggan::normalizeWaNumber($validated['no_wa']);

        $verif = WaVerification::where('no_wa', $noWa)
            ->whereNull('verified_at')
            ->latest('id')
            ->first();

        if (!$verif) {
            return response()->json([
                'status' => 'error',
                'message' => 'Permintaan OTP tidak ditemukan atau sudah dipakai. Silakan minta kode OTP baru.',
            ], 404);
        }

        if ($verif->expires_at->isPast()) {
            return response()->json([
                'status' => 'expired',
                'message' => 'Kode OTP sudah kedaluwarsa (lebih dari 10 menit). Silakan kirim ulang kode OTP.',
            ], 422);
        }

        if ($verif->attempts >= 5) {
            return response()->json([
                'status' => 'locked',
                'message' => 'Terlalu banyak percobaan OTP salah. Silakan minta kode OTP baru.',
            ], 429);
        }

        if (!Hash::check($validated['otp'], $verif->kode_otp_hash)) {
            $verif->increment('attempts');
            return response()->json([
                'status' => 'invalid_otp',
                'message' => 'Kode OTP tidak sesuai. Sisa percobaan: ' . max(0, 5 - $verif->attempts) . '.',
            ], 422);
        }

        $verif->verified_at = now();
        $verif->save();

        $notifEnabled = $request->has('wa_notif_enabled') ? $request->boolean('wa_notif_enabled') : true;

        if ($request->boolean('verify_only')) {
            return response()->json([
                'status' => 'success',
                'message' => 'Nomor WhatsApp terverifikasi! Notifikasi WhatsApp siap diaktifkan.',
                'data' => [
                    'no_wa' => $noWa,
                    'masked_wa' => $this->maskWa($noWa),
                    'wa_verified' => true,
                    'wa_notif_enabled' => $notifEnabled,
                ],
            ]);
        }

        $pelanggan = $this->findCustomerByWa($noWa);

        if ($pelanggan) {
            $pelanggan->no_wa_normalized = $noWa;
            $pelanggan->wa_verified_at = now();
            $pelanggan->wa_notif_enabled = $notifEnabled;
            if (!empty($verif->nama_pelanggan) && $verif->mode === 'register') {
                $pelanggan->nama_pelanggan = $verif->nama_pelanggan;
            }
            if (!empty($verif->nama_kecamatan)) {
                $pelanggan->nama_kecamatan = $verif->nama_kecamatan;
            }
            if (!empty($verif->kelurahan_desa)) {
                $pelanggan->kelurahan_desa = $verif->kelurahan_desa;
            }
            if (!empty($verif->alamat_lengkap)) {
                $pelanggan->alamat_lengkap = $verif->alamat_lengkap;
            }
            $pelanggan->save();
        } else {
            $nextId = (Pelanggan::max('id_pelanggan') ?? 0) + 1;
            $kec = $verif->nama_kecamatan ?: 'Purwakarta';
            $kel = $verif->kelurahan_desa ?: '';
            $alamat = $verif->alamat_lengkap ?: trim("{$kel}, Kec. {$kec}", ', ');
            if ($alamat === '') {
                $alamat = 'Kabupaten Purwakarta';
            }

            $pelanggan = Pelanggan::create([
                'kode_pelanggan' => 'CUST-' . str_pad((string)$nextId, 3, '0', STR_PAD_LEFT),
                'nama_pelanggan' => $verif->nama_pelanggan ?: 'Pelanggan SBF',
                'no_telepon' => $this->toLocalPhone($noWa),
                'no_wa_normalized' => $noWa,
                'wa_verified_at' => now(),
                'wa_notif_enabled' => $notifEnabled,
                'nama_kecamatan' => $kec,
                'kelurahan_desa' => $kel ?: null,
                'alamat_lengkap' => $alamat,
                'total_transaksi' => 0,
            ]);
        }

        $token = $this->issueCustomerToken($pelanggan);

        return response()->json([
            'status' => 'success',
            'message' => 'Nomor WhatsApp berhasil diverifikasi! Sekarang Anda dapat melakukan booking online.',
            'data' => [
                'customer_token' => $token,
                'customer' => $this->formatCustomerPayload($pelanggan),
            ],
        ]);
    }

    /**
     * Cek sesi customer terverifikasi beserta riwayat booking online & log notifikasi WA.
     */
    public function customerStatus(Request $request)
    {
        $pelanggan = $this->resolveVerifiedCustomer($request);
        if (!$pelanggan) {
            return response()->json([
                'status' => 'unverified',
                'message' => 'Sesi verifikasi WhatsApp belum aktif atau kedaluwarsa.',
            ], 401);
        }

        $recentBookings = Booking::with('details.produk')
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_booking')
            ->limit(5)
            ->get()
            ->map(function ($b) {
                $items = $b->details->map(fn ($d) => $d->produk?->nama_produk ?: 'Busana')->implode(', ');
                return [
                    'id_booking' => $b->id_booking,
                    'no_booking' => $b->no_booking,
                    'no_nota' => $b->no_nota,
                    'produk' => $items,
                    'tgl_ambil' => $b->tgl_ambil?->format('Y-m-d'),
                    'tgl_pakai' => $b->tgl_pakai?->format('Y-m-d'),
                    'tgl_kembali_rencana' => $b->tgl_kembali_rencana?->format('Y-m-d'),
                    'total_tagihan' => (float)$b->total_tagihan,
                    'status_pembayaran' => $b->status_pembayaran,
                    'status_sewa' => $b->status_sewa,
                ];
            });

        $recentLogs = WaNotificationLog::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id')
            ->limit(5)
            ->get(['id', 'tipe', 'status_kirim', 'provider', 'created_at']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'customer' => $this->formatCustomerPayload($pelanggan),
                'bookings' => $recentBookings,
                'wa_logs' => $recentLogs,
            ],
        ]);
    }

    /**
     * Langkah 3: Simpan Booking Online ke database (HANYA untuk pelanggan yang WA-nya sudah terverifikasi).
     */
    public function storeOnlineBooking(Request $request)
    {
        $pelanggan = $this->resolveVerifiedCustomer($request);
        if (!$pelanggan) {
            return response()->json([
                'status' => 'unverified',
                'message' => 'Anda harus mendaftar dan memverifikasi nomor WhatsApp terlebih dahulu sebelum booking online.',
            ], 401);
        }

        $validated = $request->validate([
            'id_produk' => 'required|integer|exists:produk,id_produk',
            'tgl_pakai' => 'required|date|after_or_equal:today',
            'opsi_pembayaran' => 'required|string|in:dp,lunas',
            'wa_notif_enabled' => 'nullable|boolean',
            'catatan' => 'nullable|string|max:300',
        ]);

        if ($request->has('wa_notif_enabled')) {
            $pelanggan->wa_notif_enabled = $request->boolean('wa_notif_enabled');
            $pelanggan->save();
        }

        try {
            DB::beginTransaction();

            $cPakai = Carbon::parse($validated['tgl_pakai']);
            $tglPakai = $cPakai->toDateString();
            $tglAmbil = (clone $cPakai)->subDay()->toDateString();
            $tglKembali = (clone $cPakai)->addDay()->toDateString();

            $produk = Produk::findOrFail($validated['id_produk']);

            // Cari unit yang tidak bentrok pada rentang tanggal [tgl_ambil .. tgl_kembali]
            $bookedUnitIds = DB::table('detail_booking')
                ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
                ->whereIn('booking.status_sewa', ['booking', 'diambil'])
                ->where('booking.tgl_ambil', '<=', $tglKembali)
                ->where('booking.tgl_kembali_rencana', '>=', $tglAmbil)
                ->where('detail_booking.id_produk', $produk->id_produk)
                ->whereNotNull('detail_booking.id_unit')
                ->pluck('detail_booking.id_unit')
                ->toArray();

            $unit = UnitProduk::where('id_produk', $produk->id_produk)
                ->whereNotIn('status', ['rusak', 'hilang', 'perawatan'])
                ->whereNotIn('id_unit', $bookedUnitIds)
                ->orderBy('nomor_unit')
                ->first();

            if (!$unit) {
                DB::rollBack();
                return response()->json([
                    'status' => 'unavailable',
                    'message' => "Semua unit untuk '{$produk->nama_produk}' sudah dibooking pada tanggal tersebut. Silakan pilih tanggal pemakaian atau busana lain.",
                ], 409);
            }

            $totalTagihan = (float)$produk->harga_sewa;
            $opsi = strtolower($validated['opsi_pembayaran']);
            $totalDp = round($totalTagihan * 0.25, 2);
            $estimasiBayar = $opsi === 'lunas' ? $totalTagihan : $totalDp;

            $countToday = Booking::whereDate('tgl_transaksi', now()->toDateString())->count() + 1;
            $noNota = 'OL/01/' . date('dmy') . '/' . str_pad((string)$countToday, 4, '0', STR_PAD_LEFT);
            $noBooking = (Booking::max('no_booking') ?? 0) + 1;
            $systemUserId = User::orderBy('id_user')->value('id_user') ?? 1;

            $catatanText = trim((string)($validated['catatan'] ?? ''));
            $catatanFinal = '[Booking Online WA Terverifikasi]' . ($catatanText !== '' ? ' ' . $catatanText : '');

            $booking = Booking::create([
                'no_nota' => $noNota,
                'no_booking' => $noBooking,
                'id_pelanggan' => $pelanggan->id_pelanggan,
                'id_user' => $systemUserId,
                'tgl_transaksi' => now(),
                'tgl_ambil' => $tglAmbil,
                'tgl_pakai' => $tglPakai,
                'tgl_kembali_rencana' => $tglKembali,
                'durasi_sewa_hari' => 1,
                'subtotal_produk' => $totalTagihan,
                'total_tagihan' => $totalTagihan,
                'opsi_pembayaran' => $opsi,
                'persentase_dp' => 25.00,
                'total_dp' => $totalDp,
                'total_bayar' => 0,
                'sisa_tagihan' => $totalTagihan,
                'metode_bayar_dp' => null,
                'metode_bayar_pelunasan' => null,
                'metode_bayar_terakhir' => 'MENUNGGU BAYAR (ONLINE)',
                'status_pembayaran' => 'DP',
                'status_sewa' => 'booking',
                'catatan' => $catatanFinal,
            ]);

            DetailBooking::create([
                'id_booking' => $booking->id_booking,
                'id_produk' => $produk->id_produk,
                'id_unit' => $unit->id_unit,
                'nomor_unit' => $unit->nomor_unit,
                'nama_unit' => $unit->nama_unit,
                'jumlah' => 1,
                'harga_satuan' => $produk->harga_sewa,
                'subtotal' => $totalTagihan,
                'kondisi_ambil' => $unit->kondisi ?: 'Baik',
            ]);

            // Trigger trg_after_insert_detail_booking menandai unit disewa;
            // jika tanggal ambil di masa depan, kembalikan status fisik hari ini menjadi 'tersedia'
            // sementara bentrok tanggal tetap terkunci oleh detail_booking.
            $today = now()->toDateString();
            if ($today < $tglAmbil) {
                $unit->status = 'tersedia';
                $unit->save();
            }
            $produk->syncStokFromUnits();

            $pelanggan->increment('total_transaksi');

            DB::commit();

            $opsiLabel = $opsi === 'lunas' ? 'Bayar Lunas (100%)' : 'Uang Muka (DP 25%)';
            $waCustomerResult = [
                'sent' => false,
                'sandbox' => true,
                'status_kirim' => 'disabled',
            ];

            if ($pelanggan->wa_notif_enabled) {
                $waCustomerResult = $this->waService->sendBookingConfirmation(
                    $pelanggan,
                    $booking,
                    $produk->nama_produk,
                    $unit->nama_unit,
                    $opsiLabel,
                    $estimasiBayar
                );
            }

            $adminWaPhone = trim((string)config('services.whatsapp.admin_phone', '6281234567890'));
            $adminWaMsg = "*BOOKING ONLINE BARU (WA TERVERIFIKASI) - SANGGARA*\n"
                . "No. Booking: *#{$booking->no_booking}* ({$booking->no_nota})\n"
                . "Pelanggan: *{$pelanggan->nama_pelanggan}* ({$pelanggan->no_telepon})\n"
                . "Busana: *{$produk->nama_produk}* ({$unit->nama_unit})\n"
                . "Ambil: {$tglAmbil} | Pakai: {$tglPakai} | Kembali: {$tglKembali}\n"
                . "Opsi Bayar: {$opsiLabel} (Estimasi Awal: Rp " . number_format($estimasiBayar, 0, ',', '.') . ")\n"
                . ($catatanText !== '' ? "Catatan: {$catatanText}" : '');

            $adminWaLink = 'https://wa.me/' . Pelanggan::normalizeWaNumber($adminWaPhone) . '?text=' . rawurlencode($adminWaMsg);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking online berhasil dicatat! Unit telah dikunci untuk jadwal Anda.',
                'data' => [
                    'id_booking' => $booking->id_booking,
                    'no_booking' => $booking->no_booking,
                    'no_nota' => $booking->no_nota,
                    'produk' => $produk->nama_produk,
                    'unit' => $unit->nama_unit,
                    'tgl_ambil' => $tglAmbil,
                    'tgl_pakai' => $tglPakai,
                    'tgl_kembali_rencana' => $tglKembali,
                    'opsi_pembayaran' => $opsi,
                    'total_tagihan' => $totalTagihan,
                    'estimasi_bayar_awal' => $estimasiBayar,
                    'wa_notification' => $waCustomerResult,
                    'admin_wa_link' => $adminWaLink,
                ],
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memproses booking online: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Admin/Kasir mengirim notifikasi pengingat WhatsApp langsung ke customer booking terverifikasi.
     */
    public function sendWaReminder(Request $request)
    {
        $validated = $request->validate([
            'id_booking' => 'required|integer|exists:booking,id_booking',
            'pesan' => 'nullable|string|max:1000',
            'tipe' => 'nullable|string|max:40',
        ]);

        $booking = Booking::with(['pelanggan', 'details.produk', 'details.unit'])->findOrFail($validated['id_booking']);
        $pelanggan = $booking->pelanggan;

        if (!$pelanggan) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pelanggan pada booking ini tidak ditemukan.',
            ], 404);
        }

        $items = $booking->details->map(function ($d) {
            $p = $d->produk?->nama_produk ?: 'Busana';
            $u = $d->nama_unit ?: ($d->unit?->nama_unit ?: 'Unit');
            return "{$p} ({$u})";
        })->implode(', ');

        $pesan = trim((string)($validated['pesan'] ?? ''));
        if ($pesan === '') {
            $tglAmbil = $booking->tgl_ambil?->format('d M Y') ?: '-';
            $tglKembali = $booking->tgl_kembali_rencana?->format('d M Y') ?: '-';
            $pesan = "*PENGINGAT JADWAL SEWA - SANGGARA (GALERI SBF)*\n\n"
                . "Halo *{$pelanggan->nama_pelanggan}*,\n"
                . "Mengingatkan jadwal booking *#{$booking->no_booking}* ({$items}):\n"
                . "- Jadwal Ambil: *{$tglAmbil}*\n"
                . "- Batas Kembali: *{$tglKembali}*\n\n"
                . "Terima kasih telah mempercayakan busana Anda di Galeri SBF!";
        }

        $res = $this->waService->sendMessage(
            $pelanggan->no_wa_normalized ?: $pelanggan->no_telepon,
            $pesan,
            $validated['tipe'] ?? 'pengingat_jadwal',
            $pelanggan->id_pelanggan,
            $booking->id_booking
        );

        $msg = $res['sent']
            ? 'Notifikasi WhatsApp berhasil dikirim ke ' . $pelanggan->nama_pelanggan
            : (!empty($res['needs_customer_chat_first'])
                ? 'Customer belum mengirim chat ke WhatsApp bisnis ' . ($res['wa_business_phone'] ?? '+62 877-8213-0481') . ' dalam 24 jam terakhir. Gunakan tombol WA manual atau minta customer chat pembuka lebih dulu.'
                : (!empty($res['sandbox'])
                    ? 'Notifikasi WhatsApp dicatat di log (mode sandbox lokal).'
                    : 'Notifikasi WA dicatat di log, namun gagal terkirim via gateway (' . ($res['meta_error_message'] ?? 'periksa log') . ').'));

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'data' => $res,
        ]);
    }

    private function findCustomerByWa(string $normalizedWa): ?Pelanggan
    {
        $byNorm = Pelanggan::where('no_wa_normalized', $normalizedWa)->first();
        if ($byNorm) {
            return $byNorm;
        }

        $localZero = $this->toLocalPhone($normalizedWa);
        $candidates = Pelanggan::where('no_telepon', 'like', '%' . substr($normalizedWa, -8))->get();
        foreach ($candidates as $c) {
            if (Pelanggan::normalizeWaNumber($c->no_telepon) === $normalizedWa || $c->no_telepon === $localZero) {
                return $c;
            }
        }
        return null;
    }

    private function toLocalPhone(string $normalizedWa): string
    {
        if (str_starts_with($normalizedWa, '62')) {
            return '0' . substr($normalizedWa, 2);
        }
        return $normalizedWa;
    }

    private function maskWa(string $wa): string
    {
        $len = strlen($wa);
        if ($len <= 6) return $wa;
        return substr($wa, 0, 4) . str_repeat('*', $len - 7) . substr($wa, -3);
    }

    private function issueCustomerToken(Pelanggan $pelanggan): string
    {
        $payload = base64_encode(json_encode([
            'id' => $pelanggan->id_pelanggan,
            'wa' => $pelanggan->no_wa_normalized ?: Pelanggan::normalizeWaNumber($pelanggan->no_telepon),
            'exp' => now()->addDays(7)->timestamp,
        ]));
        $sig = hash_hmac('sha256', $payload, (string)config('app.key'));
        return $payload . '.' . $sig;
    }

    private function resolveVerifiedCustomer(Request $request): ?Pelanggan
    {
        $token = $request->bearerToken()
            ?: $request->header('X-Customer-Token')
            ?: $request->input('customer_token');

        if (!$token || !str_contains($token, '.')) {
            return null;
        }

        [$payload, $sig] = explode('.', $token, 2);
        $expected = hash_hmac('sha256', $payload, (string)config('app.key'));
        if (!hash_equals($expected, $sig)) {
            return null;
        }

        $decoded = json_decode(base64_decode($payload), true);
        if (!is_array($decoded) || empty($decoded['id']) || empty($decoded['exp'])) {
            return null;
        }

        if (time() > (int)$decoded['exp']) {
            return null;
        }

        $pelanggan = Pelanggan::find($decoded['id']);
        if (!$pelanggan || !$pelanggan->wa_verified_at) {
            return null;
        }

        return $pelanggan;
    }

    private function formatCustomerPayload(Pelanggan $p): array
    {
        return [
            'id_pelanggan' => $p->id_pelanggan,
            'kode_pelanggan' => $p->kode_pelanggan,
            'nama_pelanggan' => $p->nama_pelanggan,
            'no_telepon' => $p->no_telepon,
            'no_wa_normalized' => $p->no_wa_normalized,
            'nama_kecamatan' => $p->nama_kecamatan,
            'kelurahan_desa' => $p->kelurahan_desa,
            'alamat_lengkap' => $p->alamat_lengkap,
            'wa_verified_at' => $p->wa_verified_at?->toIso8601String(),
            'wa_notif_enabled' => (bool)$p->wa_notif_enabled,
        ];
    }

    /**
     * Verifikasi Webhook GET dari Meta WhatsApp Cloud API (hub.verify_token).
     */
    public function verifyWebhook(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode === 'subscribe' && $token && $token === config('services.whatsapp.verify_token')) {
            return response((string)$challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    /**
     * Menerima Webhook POST dari Meta WhatsApp Cloud API (pesan masuk membuka jendela 24 jam customer).
     */
    public function receiveWebhook(Request $request)
    {
        $appSecret = trim((string)config('services.whatsapp.app_secret', ''));
        $signature = $request->header('X-Hub-Signature-256');
        if ($appSecret !== '' && $signature) {
            $expected = 'sha256=' . hash_hmac('sha256', $request->getContent(), $appSecret);
            if (!hash_equals($expected, $signature)) {
                return response()->json(['status' => 'invalid_signature'], 403);
            }
        }

        $body = $request->all();
        foreach (($body['entry'] ?? []) as $entry) {
            foreach (($entry['changes'] ?? []) as $change) {
                $val = $change['value'] ?? [];
                foreach (($val['statuses'] ?? []) as $st) {
                    $wamid = $st['id'] ?? null;
                    $statusVal = $st['status'] ?? null;
                    $err = $st['errors'][0] ?? null;
                    if ($wamid && $statusVal) {
                        $log = WaNotificationLog::where('response_raw', 'like', "%{$wamid}%")->latest('id')->first();
                        if ($log) {
                            $log->status_kirim = $statusVal === 'failed' ? 'failed' : ($statusVal === 'delivered' || $statusVal === 'read' ? 'sent' : $log->status_kirim);
                            if ($err) {
                                $log->response_raw = json_encode([
                                    'wamid' => $wamid,
                                    'webhook_status' => $statusVal,
                                    'error' => $err,
                                ]);
                            }
                            $log->save();
                        }
                    }
                    \Illuminate\Support\Facades\Log::info('Meta WA Webhook Status', [
                        'wamid' => $wamid,
                        'status' => $statusVal,
                        'error' => $err,
                    ]);
                }
            }
        }
        return response()->json(['status' => 'received'], 200);
    }
}
