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
use App\Services\TransaksiBookingService;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PublicBookingController extends Controller
{
    public function __construct(
        private readonly WhatsAppService $waService,
        private readonly TransaksiBookingService $transaksiService
    ) {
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
            'password' => 'nullable|string|min:6|max:100',
            'require_password' => 'nullable|boolean',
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

        $rawPassword = (string)($validated['password'] ?? '');
        if ($mode === 'register' && $request->boolean('require_password') && strlen($rawPassword) < 6) {
            return response()->json([
                'status' => 'error',
                'message' => 'Kata sandi akun wajib diisi minimal 6 karakter.',
            ], 422);
        }

        if ($rawPassword !== '' && $existingCustomer && $existingCustomer->id_user) {
            $linkedUser = User::find($existingCustomer->id_user);
            if ($linkedUser && in_array($linkedUser->role, ['admin', 'kasir', 'pemilik'], true)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun staf tidak dapat didaftarkan atau direset kata sandinya melalui OTP pelanggan.',
                ], 403);
            }
        }

        $namaInput = trim((string)($validated['nama_pelanggan'] ?? ''));
        if ($mode === 'register' && $namaInput !== '') {
            $conflictUser = User::whereRaw('LOWER(nama_lengkap) = ?', [mb_strtolower($namaInput)])->first();
            if ($conflictUser && in_array($conflictUser->role, ['admin', 'kasir', 'pemilik'], true)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Nama lengkap ini tidak tersedia. Gunakan nama lengkap yang berbeda.',
                ], 422);
            }
            if ($conflictUser && (!$existingCustomer || (int)$existingCustomer->id_user !== (int)$conflictUser->id_user)) {
                $conflictWa = Pelanggan::normalizeWaNumber($conflictUser->no_telepon);
                if ($conflictWa !== $noWa) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Nama lengkap ini sudah dipakai oleh akun lain. Tambahkan nama belakang agar unik saat login.',
                    ], 422);
                }
            }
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
            'password_hash' => $rawPassword !== '' ? Hash::make($rawPassword) : null,
            'nama_kecamatan' => trim((string)($validated['nama_kecamatan'] ?? '')) ?: ($existingCustomer->nama_kecamatan ?? null),
            'kelurahan_desa' => trim((string)($validated['kelurahan_desa'] ?? '')) ?: ($existingCustomer->kelurahan_desa ?? null),
            'alamat_lengkap' => trim((string)($validated['alamat_lengkap'] ?? '')) ?: ($existingCustomer->alamat_lengkap ?? null),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $waResult = $this->waService->sendOtp($noWa, $otp, $nama);

        $isDevPreview = !$waResult['sent'] && app()->environment(['local', 'testing']) && (bool)config('app.debug');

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

        // Hubungkan atau buat akun login pada tabel users dengan role 'pelanggan'
        $accountUser = null;
        if (!empty($verif->password_hash) || !empty($pelanggan->id_user)) {
            $accountUser = $pelanggan->id_user ? User::find($pelanggan->id_user) : null;
            $syntheticEmail = "pelanggan.{$noWa}@sanggara.local";

            if (!$accountUser) {
                $accountUser = User::where('email', $syntheticEmail)->first();
            }

            if ($accountUser && in_array($accountUser->role, ['admin', 'kasir', 'pemilik'], true)) {
                if (!empty($verif->password_hash)) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Akun staf tidak dapat diubah kata sandi atau statusnya melalui OTP pelanggan.',
                    ], 403);
                }
            } elseif ($accountUser) {
                $accountUser->nama_lengkap = $pelanggan->nama_pelanggan;
                $accountUser->no_telepon = $pelanggan->no_telepon;
                if (!empty($verif->password_hash)) {
                    $accountUser->password = $verif->password_hash;
                }
                $accountUser->role = 'pelanggan';
                $accountUser->status = 'aktif';
                $accountUser->save();
            } elseif (!empty($verif->password_hash)) {
                $accountUser = User::create([
                    'nama_lengkap' => $pelanggan->nama_pelanggan,
                    'email' => $syntheticEmail,
                    'password' => $verif->password_hash,
                    'role' => 'pelanggan',
                    'no_telepon' => $pelanggan->no_telepon,
                    'status' => 'aktif',
                ]);
            }

            if ($accountUser && $accountUser->role === 'pelanggan' && (int)$pelanggan->id_user !== (int)$accountUser->id_user) {
                $pelanggan->id_user = $accountUser->id_user;
                $pelanggan->save();
            }
        }

        $requiresLogin = !empty($verif->password_hash) && !$request->boolean('auto_login');
        $token = $requiresLogin ? null : $this->issueCustomerToken($pelanggan);

        if (!$requiresLogin && $request->hasSession()) {
            $request->session()->put('customer_id', $pelanggan->id_pelanggan);
            $request->session()->put('customer_token', $token);
        }

        return response()->json([
            'status' => 'success',
            'message' => $requiresLogin
                ? 'Akun pelanggan & nomor WhatsApp berhasil diverifikasi! Silakan login menggunakan Nama Lengkap dan kata sandi Anda.'
                : 'Nomor WhatsApp berhasil diverifikasi! Sekarang Anda dapat melakukan booking online.',
            'data' => [
                'requires_login' => $requiresLogin,
                'login_username' => $accountUser ? $accountUser->nama_lengkap : $pelanggan->nama_pelanggan,
                'customer_token' => $token,
                'customer' => $this->formatCustomerPayload($pelanggan),
            ],
        ]);
    }

    /**
     * Cek sesi customer terverifikasi beserta riwayat booking, pembayaran, tracking & log notifikasi WA.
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

        $today = now()->startOfDay();
        $tomorrow = (clone $today)->addDay();

        $allBookings = Booking::with(['details.produk', 'details.unit', 'pembayaran'])
            ->where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id_booking')
            ->get();

        $paymentRows = [];
        $totalTagihanSemua = 0.0;
        $totalTerbayarSemua = 0.0;
        $totalSisaSemua = 0.0;
        $totalDendaSemua = 0.0;
        $activeCount = 0;

        $bookingsPayload = $allBookings->map(function ($b) use (
            $today,
            $tomorrow,
            &$paymentRows,
            &$totalTagihanSemua,
            &$totalTerbayarSemua,
            &$totalSisaSemua,
            &$totalDendaSemua,
            &$activeCount
        ) {
            $statusSewa = strtolower((string)$b->status_sewa);
            $statusBayar = strtoupper((string)($b->status_pembayaran ?: 'DP'));
            $isCancelled = $statusSewa === 'dibatalkan';
            $isReturned = in_array($statusSewa, ['selesai', 'kembali'], true);

            if (in_array($statusSewa, ['booking', 'diambil'], true)) {
                $activeCount++;
            }

            $tglAmbil = $b->tgl_ambil ? Carbon::parse($b->tgl_ambil)->startOfDay() : null;
            $tglPakai = $b->tgl_pakai ? Carbon::parse($b->tgl_pakai)->startOfDay() : null;
            $tglKembali = $b->tgl_kembali_rencana ? Carbon::parse($b->tgl_kembali_rencana)->startOfDay() : null;

            $isOverdue = false;
            $daysOverdue = 0;
            if ($statusSewa === 'diambil' && $tglKembali && $today->gt($tglKembali)) {
                $isOverdue = true;
                $daysOverdue = (int)$today->diffInDays($tglKembali);
            }

            $nominalBarang = (float)($b->subtotal_produk ?: $b->total_tagihan);
            $dendaTelat = (float)$b->denda_keterlambatan;
            if ($isOverdue && $dendaTelat <= 0) {
                $dendaTelat = round($nominalBarang * 0.20);
            }
            $dendaKerusakan = (float)$b->denda_kerusakan;
            $dendaKehilangan = (float)$b->denda_kehilangan;
            $totalDenda = $dendaTelat + $dendaKerusakan + $dendaKehilangan;

            $paidRental = (float)$b->pembayaran
                ->filter(fn ($p) => strtoupper((string)$p->jenis_pembayaran) !== 'DENDA')
                ->sum('jumlah_bayar');

            if ($paidRental <= 0 && $statusBayar === 'LUNAS' && !$isCancelled) {
                $paidRental = (float)$b->total_tagihan;
            }

            $paidDenda = (float)$b->pembayaran
                ->filter(fn ($p) => strtoupper((string)$p->jenis_pembayaran) === 'DENDA')
                ->sum('jumlah_bayar');

            $sisaTagihan = ($isCancelled || $statusBayar === 'LUNAS')
                ? 0.0
                : max(0.0, (float)$b->total_tagihan - $paidRental);
            $sisaDenda = $isCancelled ? 0.0 : max(0.0, $totalDenda - $paidDenda);

            if (!$isCancelled) {
                $totalTagihanSemua += (float)$b->total_tagihan + $totalDenda;
                $totalTerbayarSemua += $paidRental + $paidDenda;
                $totalSisaSemua += $sisaTagihan + $sisaDenda;
                $totalDendaSemua += $totalDenda;
            }

            $itemsDetail = $b->details->map(function ($d) {
                return [
                    'nama_produk' => $d->produk?->nama_produk ?: 'Busana',
                    'nama_unit' => $d->nama_unit ?: ($d->unit?->nama_unit ?: 'Unit 1'),
                    'jumlah' => (int)($d->jumlah ?: 1),
                    'harga_satuan' => (float)$d->harga_satuan,
                    'subtotal' => (float)$d->subtotal,
                    'kondisi_ambil' => $d->kondisi_ambil ?: 'Baik',
                    'kondisi_kembali' => $d->kondisi_kembali,
                ];
            })->values();

            $bookingPayments = $b->pembayaran->sortByDesc('id_pembayaran')->map(function ($p) use ($b, &$paymentRows) {
                $row = [
                    'id_pembayaran' => $p->id_pembayaran,
                    'id_booking' => $b->id_booking,
                    'no_booking' => $b->no_booking,
                    'no_nota' => $b->no_nota,
                    'no_bukti_bayar' => $p->no_bukti_bayar,
                    'tgl_bayar' => $p->tgl_bayar ? Carbon::parse($p->tgl_bayar)->format('Y-m-d H:i') : null,
                    'jenis_pembayaran' => strtoupper((string)$p->jenis_pembayaran),
                    'metode_bayar' => strtoupper((string)$p->metode_bayar),
                    'jumlah_bayar' => (float)$p->jumlah_bayar,
                    'keterangan' => $p->keterangan,
                ];
                $paymentRows[] = $row;
                return $row;
            })->values();

            // Tentukan tahap tracking pesanan (1..4, atau 0 jika dibatalkan)
            $trackingStage = 1;
            $trackingLabel = 'Booking Tercatat';
            $trackingDesc = 'Unit busana sudah dikunci untuk jadwal Anda.';
            $scheduleBadge = 'Terjadwal';

            if ($isCancelled) {
                $trackingStage = 0;
                $trackingLabel = 'Dibatalkan';
                $trackingDesc = 'Pesanan sewa ini telah dibatalkan.';
                $scheduleBadge = 'Dibatalkan';
            } elseif ($isReturned) {
                $trackingStage = 4;
                $trackingLabel = 'Selesai & Dikembalikan';
                $trackingDesc = $totalDenda > 0
                    ? 'Busana sudah dikembalikan dengan catatan denda.'
                    : 'Busana telah dikembalikan dengan kondisi baik.';
                $scheduleBadge = 'Selesai';
            } elseif ($statusSewa === 'diambil') {
                $trackingStage = 3;
                if ($isOverdue) {
                    $trackingLabel = "Terlambat Kembali ({$daysOverdue} Hari)";
                    $trackingDesc = 'Melewati batas pengembalian. Harap segera mengembalikan busana ke Galeri SBF.';
                    $scheduleBadge = 'Overdue';
                } elseif ($tglKembali && $today->equalTo($tglKembali)) {
                    $trackingLabel = 'Jadwal Pengembalian Hari Ini';
                    $trackingDesc = 'Mohon kembalikan busana hari ini maksimal pukul 18.00 WIB.';
                    $scheduleBadge = 'Kembali Hari Ini';
                } else {
                    $trackingLabel = 'Sedang Disewa / Digunakan';
                    $trackingDesc = 'Busana sudah diambil dan sedang dalam masa sewa.';
                    $scheduleBadge = 'Sedang Disewa';
                }
            } else {
                // Status 'booking'
                if ($tglAmbil && $today->equalTo($tglAmbil)) {
                    $trackingStage = 2;
                    $trackingLabel = 'Siap Diambil Hari Ini';
                    $trackingDesc = 'Silakan ambil busana Anda di Galeri SBF mulai pukul 10.00 WIB.';
                    $scheduleBadge = 'Ambil Hari Ini';
                } elseif ($tglAmbil && $tomorrow->equalTo($tglAmbil)) {
                    $trackingStage = 2;
                    $trackingLabel = 'Pengambilan Besok (H-1)';
                    $trackingDesc = 'Persiapan pengambilan busana dijadwalkan besok.';
                    $scheduleBadge = 'Ambil Besok';
                } elseif ($tglAmbil && $today->gt($tglAmbil)) {
                    $trackingStage = 2;
                    $trackingLabel = 'Siap Diambil di Galeri';
                    $trackingDesc = 'Tanggal pengambilan telah tiba. Silakan ambil busana di Galeri SBF.';
                    $scheduleBadge = 'Menunggu Diambil';
                } else {
                    $trackingStage = 1;
                    $trackingLabel = 'Booking Terkonfirmasi';
                    $trackingDesc = 'Menunggu jadwal pengambilan pada ' . ($tglAmbil ? $tglAmbil->format('d M Y') : '-') . '.';
                    $scheduleBadge = 'Menunggu Jadwal';
                }
            }

            return [
                'id_booking' => $b->id_booking,
                'no_booking' => $b->no_booking,
                'no_nota' => $b->no_nota,
                'sumber' => str_starts_with((string)$b->no_nota, 'OL/') ? 'Online' : 'Kasir',
                'produk' => $itemsDetail->pluck('nama_produk')->implode(', ') ?: 'Busana Sewa',
                'items' => $itemsDetail,
                'tgl_transaksi' => $b->tgl_transaksi ? Carbon::parse($b->tgl_transaksi)->format('Y-m-d H:i') : null,
                'tgl_ambil' => $b->tgl_ambil?->format('Y-m-d'),
                'tgl_pakai' => $b->tgl_pakai?->format('Y-m-d'),
                'tgl_kembali_rencana' => $b->tgl_kembali_rencana?->format('Y-m-d'),
                'tgl_kembali_aktual' => $b->tgl_kembali_aktual?->format('Y-m-d'),
                'opsi_pembayaran' => strtolower((string)($b->opsi_pembayaran ?: 'dp')),
                'subtotal_produk' => (float)$b->subtotal_produk,
                'total_tagihan' => (float)$b->total_tagihan,
                'total_dp' => (float)$b->total_dp,
                'total_terbayar' => $paidRental,
                'sisa_tagihan' => $sisaTagihan,
                'denda_keterlambatan' => $dendaTelat,
                'denda_kerusakan' => $dendaKerusakan,
                'denda_kehilangan' => $dendaKehilangan,
                'total_denda' => $totalDenda,
                'sisa_denda' => $sisaDenda,
                'keterangan_denda' => $b->keterangan_denda,
                'metode_bayar_terakhir' => $b->metode_bayar_terakhir,
                'status_pembayaran' => $statusBayar,
                'status_sewa' => $statusSewa,
                'catatan' => $b->catatan,
                'payments' => $bookingPayments,
                'tracking' => [
                    'stage' => $trackingStage,
                    'label' => $trackingLabel,
                    'description' => $trackingDesc,
                    'schedule_badge' => $scheduleBadge,
                    'is_overdue' => $isOverdue,
                    'days_overdue' => $daysOverdue,
                    'is_cancelled' => $isCancelled,
                ],
            ];
        })->values();

        usort($paymentRows, fn ($a, $b) => ($b['id_pembayaran'] ?? 0) <=> ($a['id_pembayaran'] ?? 0));

        $recentLogs = WaNotificationLog::where('id_pelanggan', $pelanggan->id_pelanggan)
            ->orderByDesc('id')
            ->limit(15)
            ->get(['id', 'id_booking', 'tipe', 'status_kirim', 'provider', 'created_at']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'customer' => $this->formatCustomerPayload($pelanggan),
                'summary' => [
                    'total_pesanan' => $bookingsPayload->count(),
                    'pesanan_aktif' => $activeCount,
                    'total_tagihan' => $totalTagihanSemua,
                    'total_terbayar' => $totalTerbayarSemua,
                    'sisa_tagihan' => $totalSisaSemua,
                    'total_denda' => $totalDendaSemua,
                ],
                'bookings' => $bookingsPayload,
                'payments' => $paymentRows,
                'wa_logs' => $recentLogs,
            ],
        ]);
    }

    /**
     * Memperbarui preferensi notifikasi WhatsApp customer terverifikasi dari Portal Pelanggan.
     */
    public function updateCustomerNotifPreference(Request $request)
    {
        $pelanggan = $this->resolveVerifiedCustomer($request);
        if (!$pelanggan) {
            return response()->json([
                'status' => 'unverified',
                'message' => 'Sesi verifikasi WhatsApp belum aktif atau kedaluwarsa.',
            ], 401);
        }

        $validated = $request->validate([
            'wa_notif_enabled' => 'required|boolean',
        ]);

        $pelanggan->wa_notif_enabled = (bool)$validated['wa_notif_enabled'];
        $pelanggan->save();

        return response()->json([
            'status' => 'success',
            'message' => $pelanggan->wa_notif_enabled
                ? 'Notifikasi WhatsApp diaktifkan.'
                : 'Notifikasi WhatsApp dinonaktifkan.',
            'data' => [
                'customer' => $this->formatCustomerPayload($pelanggan),
            ],
        ]);
    }

    /**
     * Sinkronisasi token customer ke session Laravel (setelah verifikasi di landing page).
     */
    public function syncCustomerSession(Request $request)
    {
        $pelanggan = $this->resolveVerifiedCustomer($request);
        if (!$pelanggan) {
            return response()->json([
                'status' => 'unverified',
                'message' => 'Token pelanggan tidak valid atau sudah kedaluwarsa.',
            ], 401);
        }

        $token = $request->bearerToken()
            ?: $request->header('X-Customer-Token')
            ?: $request->input('customer_token');

        if ($request->hasSession()) {
            $request->session()->put('customer_id', $pelanggan->id_pelanggan);
            if ($token) {
                $request->session()->put('customer_token', $token);
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'customer' => $this->formatCustomerPayload($pelanggan),
            ],
        ]);
    }

    /**
     * Logout sesi login customer.
     */
    public function logoutCustomer(Request $request)
    {
        if ($request->hasSession()) {
            $request->session()->forget(['customer_id', 'customer_token']);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Anda telah keluar dari Portal Pelanggan.',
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
            'id_unit' => 'nullable|integer|exists:unit_produk,id_unit',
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

            $requestedUnitId = !empty($validated['id_unit']) ? (int)$validated['id_unit'] : null;
            $allocation = $this->transaksiService->allocateAndLockUnit(
                (int)$validated['id_produk'],
                $requestedUnitId,
                $tglAmbil,
                $tglKembali
            );
            $produk = $allocation['produk'];
            $unit = $allocation['unit'];

            $totalTagihan = (float)$produk->harga_sewa;
            $opsi = strtolower($validated['opsi_pembayaran']);
            $totalDp = round($totalTagihan * 0.25, 2);
            $estimasiBayar = $opsi === 'lunas' ? $totalTagihan : $totalDp;

            $numbers = $this->transaksiService->generateNotaAndBookingNumbers('OL/01');
            $noNota = $numbers['no_nota'];
            $noBooking = $numbers['no_booking'];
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

            // Sinkronkan status operasional unit hari ini & stok produk dari unit_produk
            $this->transaksiService->syncUnitsForBooking($booking, false);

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
        } catch (\DomainException $de) {
            DB::rollBack();
            $code = ($de->getCode() >= 400 && $de->getCode() < 500) ? $de->getCode() : 422;
            return response()->json([
                'status' => $code === 409 ? 'unavailable' : 'error',
                'message' => $de->getMessage(),
            ], $code);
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

        $res = $this->waService->sendScheduleReminder(
            $pelanggan,
            $booking,
            $items ?: 'Busana Sewa',
            (string)($validated['pesan'] ?? ''),
            $validated['tipe'] ?? 'pengingat_jadwal'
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

    public static function issueTokenForCustomer(Pelanggan $pelanggan): string
    {
        return app(self::class)->issueCustomerToken($pelanggan);
    }

    public static function resolveSessionCustomer(Request $request): ?Pelanggan
    {
        if (auth()->check() && auth()->user()?->role === 'pelanggan') {
            $byUser = Pelanggan::where('id_user', auth()->id())->first();
            if ($byUser) {
                return $byUser;
            }
        }
        if (!$request->hasSession()) {
            return null;
        }
        $self = app(self::class);
        return $self->validateCustomerToken($request->session()->get('customer_token'));
    }

    private function resolveVerifiedCustomer(Request $request): ?Pelanggan
    {
        $token = $request->bearerToken()
            ?: $request->header('X-Customer-Token')
            ?: $request->input('customer_token')
            ?: ($request->hasSession() ? $request->session()->get('customer_token') : null);

        if ($token) {
            return $this->validateCustomerToken($token);
        }

        if (auth()->check() && auth()->user()?->role === 'pelanggan') {
            return Pelanggan::where('id_user', auth()->id())->first();
        }

        return null;
    }

    private function validateCustomerToken(?string $token): ?Pelanggan
    {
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
        $token = (string)$request->query('hub_verify_token', '');
        $challenge = $request->query('hub_challenge');
        $verifyToken = (string)config('services.whatsapp.verify_token', '');

        if ($mode === 'subscribe' && $token !== '' && $verifyToken !== '' && hash_equals($verifyToken, $token)) {
            return response((string)$challenge, 200)->header('Content-Type', 'text/plain');
        }

        return response('Forbidden', 403);
    }

    /**
     * Menerima Webhook POST dari Meta WhatsApp Cloud API (pesan masuk membuka jendela 24 jam customer).
     */
    public function receiveWebhook(Request $request)
    {
        $body = $request->json()->all();
        if (!$this->isValidWebhookPayload($body)) {
            Log::warning('WhatsApp webhook payload rejected.', [
                'reason' => 'invalid_payload_structure',
            ]);

            return response()->json(['status' => 'invalid_payload'], 400);
        }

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
                    Log::info('Meta WA Webhook Status', [
                        'wamid' => $wamid,
                        'status' => $statusVal,
                        'error' => $err,
                    ]);
                }
            }
        }
        return response()->json(['status' => 'received'], 200);
    }

    private function isValidWebhookPayload(array $body): bool
    {
        if (($body['object'] ?? null) !== 'whatsapp_business_account' || !isset($body['entry']) || !is_array($body['entry'])) {
            return false;
        }

        foreach ($body['entry'] as $entry) {
            if (!is_array($entry) || !isset($entry['changes']) || !is_array($entry['changes'])) {
                return false;
            }

            foreach ($entry['changes'] as $change) {
                if (!is_array($change) || !isset($change['value']) || !is_array($change['value'])) {
                    return false;
                }

                $statuses = $change['value']['statuses'] ?? [];
                if (!is_array($statuses)) {
                    return false;
                }

                foreach ($statuses as $status) {
                    if (
                        !is_array($status)
                        || !is_string($status['id'] ?? null)
                        || !is_string($status['status'] ?? null)
                    ) {
                        return false;
                    }
                }
            }
        }

        return true;
    }
}
