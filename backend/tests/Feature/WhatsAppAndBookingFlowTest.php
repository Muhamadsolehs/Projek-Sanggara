<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DetailBooking;
use App\Models\Kategori;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use App\Models\WaNotificationLog;
use App\Models\WaVerification;
use App\Services\WhatsAppService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class WhatsAppAndBookingFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createInMemorySchema();

        config([
            'services.whatsapp.graph_version' => 'v23.0',
            'services.whatsapp.phone_number_id' => '1299682126572677',
            'services.whatsapp.business_account_id' => '1110899838584440',
            'services.whatsapp.access_token' => 'test-meta-token',
            'services.whatsapp.app_secret' => 'test-app-secret',
            'services.whatsapp.verify_token' => 'test-verify-token',
            'services.whatsapp.mock_mode' => false,
            'services.whatsapp.business_phone' => '6287782130481',
            'services.whatsapp.admin_phone' => '6287782130481',
            'services.whatsapp.otp_template' => 'sanggara_otp_verif',
            'services.whatsapp.otp_template_lang' => 'id',
            'services.whatsapp.booking_template' => 'sanggara_booking_notif',
            'services.whatsapp.booking_template_lang' => 'id',
            'services.whatsapp.reminder_template' => 'sanggara_pengingat_jadwal',
            'services.whatsapp.reminder_template_lang' => 'id',
        ]);
    }

    public function test_request_and_verify_otp_online_uses_otp_template_and_verifies_customer(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560001', 'wa_id' => '6281234560001']],
                'messages' => [['id' => 'wamid.TEST_OTP_1', 'message_status' => 'accepted']],
            ], 200),
        ]);

        $reqRes = $this->postJson('/api/public/customer/request-otp', [
            'mode' => 'register',
            'no_wa' => '0812-3456-0001',
            'nama_pelanggan' => 'Siti Test',
            'nama_kecamatan' => 'Purwakarta',
            'kelurahan_desa' => 'Nagri Kaler',
        ]);

        $reqRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.no_wa', '6281234560001')
            ->assertJsonPath('data.provider', 'meta_cloud_api')
            ->assertJsonPath('data.gateway_sent', true)
            ->assertJsonPath('data.used_template', true);

        Http::assertSent(function ($request) {
            $data = $request->data();
            return ($data['type'] ?? null) === 'template'
                && ($data['template']['name'] ?? null) === 'sanggara_otp_verif'
                && count($data['template']['components'] ?? []) === 2;
        });

        $verif = WaVerification::where('no_wa', '6281234560001')->latest('id')->firstOrFail();
        $verif->kode_otp_hash = Hash::make('123456');
        $verif->save();

        $verRes = $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081234560001',
            'otp' => '123456',
            'wa_notif_enabled' => true,
        ]);

        $verRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.customer.no_wa_normalized', '6281234560001')
            ->assertJsonPath('data.customer.wa_notif_enabled', true);

        $this->assertNotNull(Pelanggan::where('no_wa_normalized', '6281234560001')->firstOrFail()->wa_verified_at);
    }

    public function test_kasir_customer_verify_only_prevents_duplicate_and_tracks_phone_changes(): void
    {
        WaVerification::create([
            'no_wa' => '6281234560002',
            'kode_otp_hash' => Hash::make('654321'),
            'mode' => 'register',
            'nama_pelanggan' => 'Pelanggan Kasir',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $verifyOnlyRes = $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081234560002',
            'otp' => '654321',
            'verify_only' => true,
        ]);

        $verifyOnlyRes->assertStatus(200)->assertJsonPath('data.wa_verified', true);
        $this->assertSame(0, Pelanggan::where('no_wa_normalized', '6281234560002')->count());

        $kasir = User::where('email', 'kasir@test.local')->firstOrFail();

        $storeRes = $this->actingAs($kasir)->postJson('/api/pelanggan', [
            'nama_pelanggan' => 'Pelanggan Kasir',
            'no_telepon' => '0812-3456-0002',
            'nama_kecamatan' => 'Kec. Purwakarta',
            'wa_notif_enabled' => true,
        ]);

        $storeRes->assertStatus(201)
            ->assertJsonPath('data.no_wa_normalized', '6281234560002')
            ->assertJsonPath('data.wa_notif_enabled', true);

        $custId = $storeRes->json('data.id_pelanggan');
        $this->assertNotNull($storeRes->json('data.wa_verified_at'));

        $updRes = $this->putJson("/api/pelanggan/{$custId}", [
            'no_telepon' => '0812-3456-0099',
            'wa_notif_enabled' => false,
        ]);

        $updRes->assertStatus(200)
            ->assertJsonPath('data.no_wa_normalized', '6281234560099')
            ->assertJsonPath('data.wa_verified_at', null)
            ->assertJsonPath('data.wa_notif_enabled', false);
    }

    public function test_kasir_checkout_sends_booking_template_when_notif_enabled(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560003', 'wa_id' => '6281234560003']],
                'messages' => [['id' => 'wamid.TEST_BOOKING_1', 'message_status' => 'accepted']],
            ], 200),
        ]);

        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'CUST-101',
            'nama_pelanggan' => 'Andi Kasir',
            'no_telepon' => '081234560003',
            'no_wa_normalized' => '6281234560003',
            'wa_notif_enabled' => true,
            'nama_kecamatan' => 'Purwakarta',
            'alamat_lengkap' => 'Purwakarta',
            'total_transaksi' => 0,
        ]);
        [$produk, $unit] = $this->seedProductAndUnit();

        $kasir = User::where('email', 'kasir@test.local')->firstOrFail();

        $checkoutRes = $this->actingAs($kasir)->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'tgl_ambil' => '2026-12-19',
            'tgl_pakai' => '2026-12-20',
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'TUNAI',
            'items' => [
                ['id_produk' => $produk->id_produk, 'id_unit' => $unit->id_unit, 'jumlah' => 1],
            ],
        ]);

        $checkoutRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.wa_notification.provider', 'meta_cloud_api')
            ->assertJsonPath('data.wa_notification.used_template', true)
            ->assertJsonPath('data.wa_notification.status_kirim', 'sent');

        Http::assertSent(function ($request) {
            $data = $request->data();
            return ($data['template']['name'] ?? null) === 'sanggara_booking_notif'
                && count($data['template']['components'][0]['parameters'] ?? []) === 7;
        });
    }

    public function test_send_wa_reminder_supports_template_and_custom_text(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560004', 'wa_id' => '6281234560004']],
                'messages' => [['id' => 'wamid.TEST_REMINDER_1', 'message_status' => 'accepted']],
            ], 200),
        ]);

        $pelanggan = Pelanggan::create([
            'kode_pelanggan' => 'CUST-102',
            'nama_pelanggan' => 'Saluyu Test',
            'no_telepon' => '081234560004',
            'no_wa_normalized' => '6281234560004',
            'wa_notif_enabled' => true,
            'nama_kecamatan' => 'Purwakarta',
            'alamat_lengkap' => 'Purwakarta',
            'total_transaksi' => 1,
        ]);
        [$produk, $unit] = $this->seedProductAndUnit();
        $booking = Booking::create([
            'no_nota' => 'CS/01/021226/0099',
            'no_booking' => 99,
            'id_pelanggan' => $pelanggan->id_pelanggan,
            'id_user' => 1,
            'tgl_transaksi' => now(),
            'tgl_ambil' => '2026-12-19',
            'tgl_pakai' => '2026-12-20',
            'tgl_kembali_rencana' => '2026-12-21',
            'durasi_sewa_hari' => 1,
            'subtotal_produk' => 150000,
            'total_tagihan' => 150000,
            'opsi_pembayaran' => 'dp',
            'persentase_dp' => 25,
            'total_dp' => 37500,
            'total_bayar' => 37500,
            'sisa_tagihan' => 112500,
            'status_pembayaran' => 'DP',
            'status_sewa' => 'booking',
        ]);
        DetailBooking::create([
            'id_booking' => $booking->id_booking,
            'id_produk' => $produk->id_produk,
            'id_unit' => $unit->id_unit,
            'nomor_unit' => $unit->nomor_unit,
            'nama_unit' => $unit->nama_unit,
            'jumlah' => 1,
            'harga_satuan' => 150000,
            'subtotal' => 150000,
        ]);

        $kasir = User::where('email', 'kasir@test.local')->firstOrFail();

        $tplRes = $this->actingAs($kasir)->postJson('/api/notifikasi/kirim-wa', [
            'id_booking' => $booking->id_booking,
            'tipe' => 'pengingat_jadwal',
        ]);
        $tplRes->assertStatus(200)
            ->assertJsonPath('data.used_template', true)
            ->assertJsonPath('data.status_kirim', 'sent');

        $customRes = $this->postJson('/api/notifikasi/kirim-wa', [
            'id_booking' => $booking->id_booking,
            'pesan' => 'Halo Saluyu Test, busana sudah siap diambil besok jam 10.00 WIB.',
            'tipe' => 'pengambilan',
        ]);
        $customRes->assertStatus(200)
            ->assertJsonPath('data.used_template', false)
            ->assertJsonPath('data.status_kirim', 'sent');
    }

    public function test_whatsapp_service_falls_back_to_text_and_detects_24h_window_error(): void
    {
        Http::fakeSequence('https://graph.facebook.com/*')
            ->push(['error' => ['code' => 132001, 'message' => 'Template name does not exist']], 404)
            ->push(['error' => ['code' => 131047, 'message' => 'Re-engagement message outside 24 hours']], 400);

        $waService = app(WhatsAppService::class);
        $res = $waService->sendOtp('081234560005', '112233', 'Budi');

        $this->assertFalse($res['sent']);
        $this->assertFalse($res['used_template']);
        $this->assertTrue($res['needs_customer_chat_first']);
        $this->assertSame(131047, $res['meta_error_code']);
        $this->assertStringContainsString('6287782130481', $res['wa_business_link']);
    }

    public function test_whatsapp_notifications_use_simulation_mode_without_external_requests(): void
    {
        config(['services.whatsapp.mock_mode' => true]);
        Http::fake();

        $result = app(WhatsAppService::class)->sendMessage(
            '081234560099',
            'Simulated notification',
            'info'
        );

        $this->assertFalse($result['sent']);
        $this->assertTrue($result['sandbox']);
        $this->assertSame('sandbox_preview', $result['status_kirim']);
        $this->assertSame('sandbox', $result['provider']);
        Http::assertNothingSent();
    }

    public function test_webhook_verification_and_status_failure_updates_log(): void
    {
        $this->get('/api/webhook/whatsapp?hub.mode=subscribe&hub.verify_token=test-verify-token&hub.challenge=CHALLENGE_OK')
            ->assertStatus(200)
            ->assertSee('CHALLENGE_OK');

        $this->get('/api/webhook/whatsapp?hub.mode=subscribe&hub.verify_token=wrong-token&hub.challenge=NO')
            ->assertStatus(403);

        $log = WaNotificationLog::create([
            'no_wa' => '6281234560006',
            'tipe' => 'otp_verifikasi',
            'pesan' => 'Test',
            'provider' => 'meta_cloud_api',
            'status_kirim' => 'sent',
            'response_raw' => '{"messages":[{"id":"wamid.FAIL_TEST_1"}]}',
        ]);

        $payload = [
            'object' => 'whatsapp_business_account',
            'entry' => [[
                'changes' => [[
                    'value' => [
                        'statuses' => [[
                            'id' => 'wamid.FAIL_TEST_1',
                            'status' => 'failed',
                            'errors' => [['code' => 131047, 'title' => 'Re-engagement message']],
                        ]],
                    ],
                ]],
            ]],
        ];
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $validSignature = 'sha256=' . hash_hmac('sha256', $json, 'test-app-secret');

        config(['services.whatsapp.app_secret' => '']);
        $this->postWebhookPayload($payload)->assertStatus(503)->assertJsonPath('status', 'webhook_not_configured');
        config(['services.whatsapp.app_secret' => 'test-app-secret']);

        $this->postWebhookPayload($payload)->assertStatus(403)->assertJsonPath('status', 'invalid_signature');
        $this->postWebhookPayload($payload, 'sha256=' . str_repeat('0', 64))
            ->assertStatus(403)
            ->assertJsonPath('status', 'invalid_signature');

        $this->postWebhookPayload([
            'object' => 'not_whatsapp',
            'entry' => [],
        ], 'sha256=' . hash_hmac(
            'sha256',
            json_encode(['object' => 'not_whatsapp', 'entry' => []], JSON_THROW_ON_ERROR),
            'test-app-secret'
        ))->assertStatus(400)->assertJsonPath('status', 'invalid_payload');
        $this->assertSame('sent', $log->fresh()->status_kirim);

        $this->postWebhookPayload($payload, $validSignature)
            ->assertStatus(200)
            ->assertJsonPath('status', 'received');

        $this->assertSame('failed', $log->fresh()->status_kirim);
    }

    private function postWebhookPayload(array $payload, ?string $signature = null)
    {
        $json = json_encode($payload, JSON_THROW_ON_ERROR);
        $server = ['CONTENT_TYPE' => 'application/json'];
        if ($signature !== null) {
            $server['HTTP_X_HUB_SIGNATURE_256'] = $signature;
        }

        return $this->call('POST', '/api/webhook/whatsapp', [], [], [], $server, $json);
    }

    public function test_online_booking_requires_token_and_prevents_date_overlap(): void
    {
        [$produk, $unit] = $this->seedProductAndUnit();

        $this->postJson('/api/public/booking', [
            'id_produk' => $produk->id_produk,
            'tgl_pakai' => '2026-12-25',
            'opsi_pembayaran' => 'dp',
        ])->assertStatus(401);

        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560007', 'wa_id' => '6281234560007']],
                'messages' => [['id' => 'wamid.TEST_ONLINE_1', 'message_status' => 'accepted']],
            ], 200),
        ]);

        WaVerification::create([
            'no_wa' => '6281234560007',
            'kode_otp_hash' => Hash::make('777888'),
            'mode' => 'register',
            'nama_pelanggan' => 'Online Cust',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $token = $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081234560007',
            'otp' => '777888',
            'wa_notif_enabled' => true,
        ])->json('data.customer_token');

        $okRes = $this->withHeader('X-Customer-Token', $token)->postJson('/api/public/booking', [
            'id_produk' => $produk->id_produk,
            'id_unit' => $unit->id_unit,
            'tgl_pakai' => '2026-12-25',
            'opsi_pembayaran' => 'dp',
        ]);
        $okRes->assertStatus(201)->assertJsonPath('data.wa_notification.used_template', true);

        $overlapRes = $this->withHeader('X-Customer-Token', $token)->postJson('/api/public/booking', [
            'id_produk' => $produk->id_produk,
            'id_unit' => $unit->id_unit,
            'tgl_pakai' => '2026-12-26',
            'opsi_pembayaran' => 'lunas',
        ]);
        $overlapRes->assertStatus(409);
    }

    public function test_customer_portal_page_and_status_return_tracking_history_and_payments(): void
    {
        // Belum login: rute menu pelanggan harus diarahkan ke halaman login terpadu (/login)
        $this->get('/pelanggan')->assertRedirect('/login');
        $this->get('/pelanggan/katalog')->assertRedirect('/login');
        $this->get('/pelanggan/booking')->assertRedirect('/login');
        $this->get('/pelanggan/tracking')->assertRedirect('/login');
        $this->get('/pelanggan/history')->assertRedirect('/login');
        $this->get('/pelanggan/pembayaran')->assertRedirect('/login');
        $this->get('/pelanggan/profil')->assertRedirect('/login');
        $this->get('/pelanggan/login')->assertRedirect('/login');
        $this->get('/login')->assertStatus(200)->assertSee('Masuk Akun Pelanggan, Kasir &amp; Admin', false);

        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560008', 'wa_id' => '6281234560008']],
                'messages' => [['id' => 'wamid.TEST_PORTAL_1', 'message_status' => 'accepted']],
            ], 200),
        ]);

        WaVerification::create([
            'no_wa' => '6281234560008',
            'kode_otp_hash' => Hash::make('998877'),
            'mode' => 'register',
            'nama_pelanggan' => 'Customer Portal',
            'attempts' => 0,
            'expires_at' => now()->addMinutes(10),
        ]);

        $verifyRes = $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081234560008',
            'otp' => '998877',
            'wa_notif_enabled' => true,
        ])->assertStatus(200);

        $token = $verifyRes->json('data.customer_token');
        $custId = $verifyRes->json('data.customer.id_pelanggan');
        [$produk, $unit] = $this->seedProductAndUnit();

        // Setelah verifikasi OTP (mode tanpa password): seluruh menu halaman pelanggan dapat diakses
        $this->get('/pelanggan')->assertStatus(200)->assertSee('Dashboard Saya');
        $this->get('/pelanggan/katalog')->assertStatus(200)->assertSee('Katalog Busana');
        $this->get('/pelanggan/booking')->assertStatus(200)->assertSee('Booking Sewa');
        $this->get('/pelanggan/tracking')->assertStatus(200)->assertSee('Tracking Pesanan');
        $this->get('/pelanggan/history')->assertStatus(200)->assertSee('History Pesanan');
        $this->get('/pelanggan/pembayaran')->assertStatus(200)->assertSee('Riwayat Pembayaran');
        $this->get('/pelanggan/profil')->assertStatus(200)->assertSee('Profil &amp; Notif WA', false);

        // Kasir checkout -> records booking + PembayaranTransaksi (DP 25%)
        $kasir = User::where('email', 'kasir@test.local')->firstOrFail();
        $this->actingAs($kasir)->postJson('/api/kasir/checkout', [
            'id_pelanggan' => $custId,
            'tgl_ambil' => '2026-12-28',
            'tgl_pakai' => '2026-12-29',
            'opsi_pembayaran' => 'dp',
            'metode_bayar' => 'QRIS',
            'items' => [
                ['id_produk' => $produk->id_produk, 'id_unit' => $unit->id_unit, 'jumlah' => 1],
            ],
        ])->assertStatus(200);
        auth()->logout();

        $statusRes = $this->withHeader('X-Customer-Token', $token)->getJson('/api/public/customer/status');
        $statusRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.summary.total_pesanan', 1)
            ->assertJsonPath('data.summary.pesanan_aktif', 1)
            ->assertJsonPath('data.summary.total_terbayar', 37500)
            ->assertJsonPath('data.summary.sisa_tagihan', 112500)
            ->assertJsonPath('data.bookings.0.sumber', 'Kasir')
            ->assertJsonPath('data.bookings.0.tracking.stage', 1)
            ->assertJsonPath('data.payments.0.metode_bayar', 'QRIS');

        $prefRes = $this->withHeader('X-Customer-Token', $token)->postJson('/api/public/customer/notif-preference', [
            'wa_notif_enabled' => false,
        ]);
        $prefRes->assertStatus(200)->assertJsonPath('data.customer.wa_notif_enabled', false);

        // Logout -> membersihkan session sehingga /pelanggan kembali mengarah ke /login
        $this->flushHeaders();
        $this->get('/pelanggan/logout')->assertRedirect('/');
        $this->get('/pelanggan')->assertRedirect('/login');
    }

    public function test_customer_registration_with_password_unified_login_and_portal_booking(): void
    {
        Http::fake([
            'https://graph.facebook.com/*' => Http::response([
                'messaging_product' => 'whatsapp',
                'contacts' => [['input' => '6281234560099', 'wa_id' => '6281234560099']],
                'messages' => [['id' => 'wamid.TEST_REG_PWD', 'message_status' => 'accepted']],
            ], 200),
        ]);

        [$produk, $unit] = $this->seedProductAndUnit();

        // 1. Pendaftaran pelanggan baru dari menu Home + password + alamat lengkap
        $this->postJson('/api/public/customer/request-otp', [
            'mode' => 'register',
            'no_wa' => '081234560099',
            'nama_pelanggan' => 'Sari Melati',
            'password' => 'rahasia123',
            'require_password' => true,
            'nama_kecamatan' => 'Purwakarta',
            'kelurahan_desa' => 'Nagri Kaler',
            'alamat_lengkap' => 'Jl. Veteran No. 12 Purwakarta',
        ])->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.no_wa', '6281234560099');

        $verif = WaVerification::where('no_wa', '6281234560099')->latest('id')->firstOrFail();
        $this->assertNotEmpty($verif->password_hash);
        $verif->kode_otp_hash = Hash::make('654321');
        $verif->save();

        // 2. Verifikasi OTP -> akun User role 'pelanggan' terbuat & diarahkan login terlebih dahulu
        $verRes = $this->postJson('/api/public/customer/verify-otp', [
            'no_wa' => '081234560099',
            'otp' => '654321',
            'wa_notif_enabled' => true,
        ]);
        $verRes->assertStatus(200)
            ->assertJsonPath('data.requires_login', true)
            ->assertJsonPath('data.login_username', 'Sari Melati');

        $pelanggan = Pelanggan::where('no_wa_normalized', '6281234560099')->firstOrFail();
        $user = User::where('id_user', $pelanggan->id_user)->firstOrFail();
        $this->assertSame('pelanggan', $user->role);
        $this->assertSame('Sari Melati', $user->nama_lengkap);
        $this->get('/pelanggan')->assertRedirect('/login');

        // 3. Login terpadu dengan Username (Nama Lengkap) + Password + intended product
        $loginRes = $this->post('/login', [
            'login' => 'sari melati',
            'password' => 'rahasia123',
            'intended_product' => $produk->id_produk,
        ]);
        $loginRes->assertRedirect('/pelanggan/booking?produk=' . $produk->id_produk);
        $this->assertAuthenticatedAs($user);

        // Pelanggan tidak bisa mengakses dashboard admin/kasir, dan langsung diarahkan ke portal pelanggan
        $this->get('/dashboard')->assertRedirect('/pelanggan');

        // Pelanggan dapat membuka katalog & halaman booking langsung di dalam dashboard
        $this->get('/pelanggan/katalog')->assertStatus(200)->assertSee('Katalog Busana');
        $this->get('/pelanggan/booking?produk=' . $produk->id_produk)->assertStatus(200)->assertSee('Booking Sewa');

        // Pelanggan langsung melakukan booking di dalam portal menggunakan session login Laravel
        $bookRes = $this->postJson('/api/public/booking', [
            'id_produk' => $produk->id_produk,
            'id_unit' => $unit->id_unit,
            'tgl_pakai' => '2026-12-30',
            'opsi_pembayaran' => 'dp',
            'wa_notif_enabled' => true,
        ]);
        $bookRes->assertStatus(201)->assertJsonPath('status', 'success');

        // Logout pelanggan, lalu verifikasi login staff kasir di menu /login yang sama
        $this->get('/pelanggan/logout')->assertRedirect('/');
        $this->post('/login', [
            'login' => 'kasir@test.local',
            'password' => 'password',
        ])->assertRedirect('/kasir');
    }

    private function seedProductAndUnit(): array
    {
        $kat = Kategori::create(['nama_kategori' => 'Kebaya', 'slug' => 'kebaya']);
        $produk = Produk::create([
            'kode_produk' => 'PRD-' . random_int(100, 999),
            'id_kategori' => $kat->id_kategori,
            'nama_produk' => 'Kebaya Brokat Tes',
            'kualitas' => 'Grade A',
            'harga_sewa' => 150000,
            'stok_total' => 1,
            'stok_siap' => 1,
            'status' => 'tersedia',
        ]);
        $unit = UnitProduk::create([
            'id_produk' => $produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'UNIT-01',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);

        return [$produk, $unit];
    }

    private function createInMemorySchema(): void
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
        User::create([
            'nama_lengkap' => 'Kasir Test',
            'email' => 'kasir@test.local',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'status' => 'aktif',
        ]);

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

        Schema::create('wa_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('no_wa', 25)->index();
            $table->string('kode_otp_hash');
            $table->string('mode', 20)->default('register');
            $table->string('nama_pelanggan', 100)->nullable();
            $table->string('password_hash')->nullable();
            $table->string('nama_kecamatan', 60)->nullable();
            $table->string('kelurahan_desa', 60)->nullable();
            $table->text('alamat_lengkap')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('verified_at')->nullable();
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
    }
}
