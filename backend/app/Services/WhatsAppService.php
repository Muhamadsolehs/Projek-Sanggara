<?php

namespace App\Services;

use App\Models\Pelanggan;
use App\Models\WaNotificationLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Kirim pesan WhatsApp melalui Meta Cloud API (prioritas utama), Fonnte/Gateway fallback, atau Sandbox.
     */
    public function sendMessage(
        string $rawPhone,
        string $message,
        string $tipe = 'info',
        ?int $idPelanggan = null,
        ?int $idBooking = null,
        ?array $templateConfig = null
    ): array {
        $target = Pelanggan::normalizeWaNumber($rawPhone);
        if ($target === '') {
            return [
                'sent' => false,
                'sandbox' => true,
                'status_kirim' => 'invalid_phone',
                'provider' => 'none',
            ];
        }

        $mockMode = (bool)config('services.whatsapp.mock_mode', false);
        $metaPhoneId = trim((string)config('services.whatsapp.phone_number_id', ''));
        $metaToken = trim((string)config('services.whatsapp.access_token', ''));
        $metaVersion = trim((string)config('services.whatsapp.graph_version', 'v23.0'));
        $businessPhone = Pelanggan::normalizeWaNumber((string)config('services.whatsapp.business_phone', '6287782130481')) ?: '6287782130481';
        $businessLink = 'https://wa.me/' . $businessPhone . '?text=' . rawurlencode('Halo Galeri SBF Sanggara, saya ingin mengaktifkan notifikasi WhatsApp booking online.');

        $fonnteToken = trim((string)(config('services.whatsapp.gateway_token') ?: config('services.whatsapp.fonnte_token')));
        $fonnteUrl = trim((string)config('services.whatsapp.gateway_url', 'https://api.fonnte.com/send'));

        $provider = 'sandbox';
        $statusKirim = 'sandbox_preview';
        $responseRaw = null;
        $sent = false;
        $metaErrorCode = null;
        $metaErrorMessage = null;
        $needsChatFirst = false;
        $usedTemplate = !empty($templateConfig['name']);

        if (!$mockMode && $metaPhoneId !== '' && $metaToken !== '') {
            $provider = 'meta_cloud_api';
            $endpoint = "https://graph.facebook.com/{$metaVersion}/{$metaPhoneId}/messages";

            $buildTextPayload = static fn (): array => [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $target,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => $message,
                ],
            ];

            $payload = [
                'messaging_product' => 'whatsapp',
                'recipient_type' => 'individual',
                'to' => $target,
            ];

            if ($usedTemplate) {
                $payload['type'] = 'template';
                $payload['template'] = [
                    'name' => $templateConfig['name'],
                    'language' => ['code' => $templateConfig['language'] ?? 'id'],
                ];
                if (!empty($templateConfig['components'])) {
                    $payload['template']['components'] = $templateConfig['components'];
                }
            } else {
                $payload = $buildTextPayload();
            }

            try {
                $resp = Http::timeout(12)
                    ->withToken($metaToken)
                    ->acceptJson()
                    ->post($endpoint, $payload);

                $responseRaw = $resp->body();
                $json = $resp->json();

                // Jika template belum berstatus APPROVED (masih PENDING / belum siap), fallback otomatis ke text
                $firstErrCode = (int)($json['error']['code'] ?? 0);
                if ($usedTemplate && (!$resp->successful() || empty($json['messages'][0]['id'])) && in_array($firstErrCode, [132001, 132015, 132016], true)) {
                    Log::info('Meta WA template not ready yet, falling back to text', [
                        'template' => $templateConfig['name'],
                        'code' => $firstErrCode,
                    ]);
                    $usedTemplate = false;
                    $resp = Http::timeout(12)
                        ->withToken($metaToken)
                        ->acceptJson()
                        ->post($endpoint, $buildTextPayload());
                    $responseRaw = $resp->body();
                    $json = $resp->json();
                }

                if ($resp->successful() && !empty($json['messages'][0]['id'])) {
                    $statusKirim = 'sent';
                    $sent = true;
                } else {
                    $statusKirim = 'failed';
                    $metaErrorCode = $json['error']['code'] ?? null;
                    $metaErrorMessage = $json['error']['error_data']['details']
                        ?? ($json['error']['message'] ?? 'Meta Cloud API gagal mengirim pesan.');

                    $msgLower = strtolower((string)$metaErrorMessage);
                    if ((int)$metaErrorCode === 131047 || str_contains($msgLower, '24 hours') || str_contains($msgLower, 're-engagement')) {
                        $needsChatFirst = true;
                    }

                    Log::warning('Meta WhatsApp Cloud API error', [
                        'target' => $target,
                        'code' => $metaErrorCode,
                        'message' => $metaErrorMessage,
                    ]);
                }
            } catch (\Throwable $e) {
                $statusKirim = 'failed';
                $responseRaw = $e->getMessage();
                $metaErrorMessage = $e->getMessage();
                Log::error('Meta WhatsApp Cloud API exception: ' . $e->getMessage());
            }
        } elseif (!$mockMode && $fonnteToken !== '' && $fonnteUrl !== '') {
            $provider = str_contains($fonnteUrl, 'fonnte') ? 'fonnte' : 'gateway';
            try {
                $resp = Http::timeout(10)
                    ->withHeaders([
                        'Authorization' => $fonnteToken,
                    ])
                    ->asForm()
                    ->post($fonnteUrl, [
                        'target' => $target,
                        'message' => $message,
                        'countryCode' => '62',
                    ]);

                $responseRaw = $resp->body();
                $json = $resp->json();
                $gatewayOk = $resp->successful() && (!is_array($json) || ($json['status'] ?? true) !== false);

                if ($gatewayOk) {
                    $statusKirim = 'sent';
                    $sent = true;
                } else {
                    $statusKirim = 'failed';
                    Log::warning('WhatsApp gateway rejected message', [
                        'target' => $target,
                        'status' => $resp->status(),
                        'body' => $responseRaw,
                    ]);
                }
            } catch (\Throwable $e) {
                $statusKirim = 'failed';
                $responseRaw = $e->getMessage();
                Log::error('WhatsApp gateway exception: ' . $e->getMessage());
            }
        }

        $loggedMessage = ($tipe === 'otp_verifikasi')
            ? preg_replace('/\*?\d{6}\*?/', '******', $message)
            : $message;

        if ($provider === 'sandbox') {
            Log::info("[WA Sandbox Preview -> {$target}] ({$tipe}):\n{$loggedMessage}");
        }

        $log = WaNotificationLog::create([
            'id_pelanggan' => $idPelanggan,
            'id_booking' => $idBooking,
            'no_wa' => $target,
            'tipe' => $tipe,
            'pesan' => $loggedMessage,
            'provider' => $provider,
            'status_kirim' => $statusKirim,
            'response_raw' => $responseRaw,
        ]);

        return [
            'sent' => $sent,
            'sandbox' => ($provider === 'sandbox'),
            'provider' => $provider,
            'used_template' => $usedTemplate,
            'status_kirim' => $statusKirim,
            'target' => $target,
            'log_id' => $log->id,
            'meta_error_code' => $metaErrorCode,
            'meta_error_message' => $metaErrorMessage,
            'needs_customer_chat_first' => $needsChatFirst,
            'wa_business_phone' => '+' . $businessPhone,
            'wa_business_link' => $businessLink,
            'wa_link' => 'https://wa.me/' . $target . '?text=' . rawurlencode($message),
        ];
    }

    public function sendOtp(string $rawPhone, string $otp, string $nama = 'Pelanggan'): array
    {
        $pesan = "*KODE VERIFIKASI SANGGARA (GALERI SBF)*\n\n"
            . "Halo *{$nama}*,\n"
            . "Gunakan kode OTP berikut untuk memverifikasi nomor WhatsApp Anda dan mengaktifkan notifikasi jadwal sewa:\n\n"
            . "Kode OTP: *{$otp}*\n\n"
            . "_Berlaku selama 10 menit. Jangan bagikan kode ini kepada siapa pun._";

        $tplName = trim((string)config('services.whatsapp.otp_template', ''));
        $tplConfig = null;
        if ($tplName !== '') {
            $tplConfig = $this->buildBodyTemplate(
                $tplName,
                trim((string)config('services.whatsapp.otp_template_lang', 'id')) ?: 'id',
                [$otp]
            );
            $tplConfig['components'][] = [
                'type' => 'button',
                'sub_type' => 'url',
                'index' => '0',
                'parameters' => [
                    ['type' => 'text', 'text' => $otp],
                ],
            ];
        }

        return $this->sendMessage($rawPhone, $pesan, 'otp_verifikasi', null, null, $tplConfig);
    }

    public function sendBookingConfirmation(
        Pelanggan $pelanggan,
        $booking,
        string $productName,
        string $unitName,
        string $opsiLabel,
        float $estimasiBayar,
        bool $isOnline = true
    ): array {
        $ambil = $booking->tgl_ambil ? $booking->tgl_ambil->format('d M Y') : '-';
        $pakai = $booking->tgl_pakai ? $booking->tgl_pakai->format('d M Y') : '-';
        $kembali = $booking->tgl_kembali_rencana ? $booking->tgl_kembali_rencana->format('d M Y') : '-';
        $estimasiFmt = 'Rp ' . number_format($estimasiBayar, 0, ',', '.');
        $totalFmt = 'Rp ' . number_format((float)$booking->total_tagihan, 0, ',', '.');
        $judul = $isOnline
            ? '*KONFIRMASI BOOKING ONLINE - SANGGARA (GALERI SBF)*'
            : '*KONFIRMASI BOOKING & NOTA - SANGGARA (GALERI SBF)*';
        $busanaLine = $unitName !== '' ? "*{$productName}* ({$unitName})" : "*{$productName}*";
        $busanaPlain = $unitName !== '' ? "{$productName} ({$unitName})" : $productName;
        $nominalLabel = $isOnline ? 'Estimasi Bayar Awal' : 'Pembayaran Dicatat';

        $pesan = "{$judul}\n"
            . "----------------------------------------------\n"
            . "Halo *{$pelanggan->nama_pelanggan}*, reservasi Anda telah tercatat di sistem kami.\n\n"
            . "No. Booking: *#{$booking->no_booking}*\n"
            . "No. Nota: *{$booking->no_nota}*\n"
            . "Busana: {$busanaLine}\n"
            . "Ambil (H-1): *{$ambil}* (mulai 10.00 WIB)\n"
            . "Pemakaian (Hari-H): *{$pakai}*\n"
            . "Kembali (H+1): *{$kembali}* (maks 18.00 WIB)\n"
            . "Opsi Bayar: *{$opsiLabel}*\n"
            . "Total Tagihan: *{$totalFmt}* ({$nominalLabel}: *{$estimasiFmt}*)\n"
            . "----------------------------------------------\n"
            . "Notifikasi pengingat H-1 pengambilan & pengembalian akan dikirim ke nomor WhatsApp ini.\n"
            . "Alamat Galeri SBF: Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta.";

        $bookingTpl = trim((string)config('services.whatsapp.booking_template', ''));
        $tplConfig = null;
        if ($bookingTpl !== '') {
            $tplConfig = $this->buildBodyTemplate(
                $bookingTpl,
                trim((string)config('services.whatsapp.booking_template_lang', 'id')) ?: 'id',
                [
                    $pelanggan->nama_pelanggan,
                    (string)$booking->no_booking,
                    $busanaPlain,
                    $ambil,
                    $pakai,
                    $kembali,
                    "{$opsiLabel} ({$estimasiFmt})",
                ]
            );
        }

        return $this->sendMessage(
            $pelanggan->no_wa_normalized ?: $pelanggan->no_telepon,
            $pesan,
            'konfirmasi_booking',
            $pelanggan->id_pelanggan,
            $booking->id_booking,
            $tplConfig
        );
    }

    public function sendScheduleReminder(
        Pelanggan $pelanggan,
        $booking,
        string $itemsSummary,
        string $customMessage = '',
        string $tipe = 'pengingat_jadwal'
    ): array {
        $tglAmbil = $booking->tgl_ambil?->format('d M Y') ?: '-';
        $tglKembali = $booking->tgl_kembali_rencana?->format('d M Y') ?: '-';
        $pesan = trim($customMessage);
        $isCustom = $pesan !== '';

        if (!$isCustom) {
            $pesan = "*PENGINGAT JADWAL SEWA - SANGGARA (GALERI SBF)*\n\n"
                . "Halo *{$pelanggan->nama_pelanggan}*,\n"
                . "Mengingatkan jadwal booking *#{$booking->no_booking}* ({$itemsSummary}):\n"
                . "- Jadwal Ambil: *{$tglAmbil}*\n"
                . "- Batas Kembali: *{$tglKembali}*\n\n"
                . "Terima kasih telah mempercayakan busana Anda di Galeri SBF!";
        }

        $reminderTpl = trim((string)config('services.whatsapp.reminder_template', ''));
        $tplConfig = null;
        if (!$isCustom && $reminderTpl !== '') {
            $tplConfig = $this->buildBodyTemplate(
                $reminderTpl,
                trim((string)config('services.whatsapp.reminder_template_lang', 'id')) ?: 'id',
                [
                    $pelanggan->nama_pelanggan,
                    (string)$booking->no_booking,
                    $itemsSummary,
                    $tglAmbil,
                    $tglKembali,
                ]
            );
        }

        return $this->sendMessage(
            $pelanggan->no_wa_normalized ?: $pelanggan->no_telepon,
            $pesan,
            $tipe,
            $pelanggan->id_pelanggan,
            $booking->id_booking,
            $tplConfig
        );
    }

    private function buildBodyTemplate(string $name, string $lang, array $values): array
    {
        $params = array_map(static function ($val) {
            $clean = trim((string)preg_replace('/\s{2,}/', ' ', str_replace(["\r", "\n", "\t"], ' ', (string)$val)));
            return [
                'type' => 'text',
                'text' => $clean !== '' ? $clean : '-',
            ];
        }, $values);

        return [
            'name' => $name,
            'language' => $lang,
            'components' => [
                [
                    'type' => 'body',
                    'parameters' => $params,
                ],
            ],
        ];
    }
}
