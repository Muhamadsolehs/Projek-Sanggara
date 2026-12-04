<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('notifikasi:cek-jadwal', function () {
    $controller = new \App\Http\Controllers\Api\NotifikasiController();
    $res = $controller->getJadwalNotifikasi(request());
    $json = $res->getData(true);

    if (($json['status'] ?? '') !== 'success') {
        $this->error("Gagal memeriksa jadwal: " . ($json['message'] ?? 'Unknown error'));
        return;
    }

    $summary = $json['summary'] ?? [];
    $tgl = $summary['tanggal_sekarang'] ?? date('d F Y');
    $this->info("=== PENGECEKAN NOTIFIKASI JADWAL SEWA ({$tgl}) ===");
    $this->line("Total Notifikasi: " . ($summary['total_notifikasi'] ?? 0));
    $this->line("Pengambilan Hari Ini: " . ($summary['pengambilan_hari_ini'] ?? 0));
    $this->line("Pengembalian Hari Ini: " . ($summary['pengembalian_hari_ini'] ?? 0));
    $this->line("Terlambat (Overdue): " . ($summary['terlambat_overdue'] ?? 0));

    if (!empty($json['data'])) {
        foreach ($json['data'] as $notif) {
            $this->warn("[{$notif['kategori_label']}] {$notif['judul']}");
            $this->line("  -> {$notif['pesan']}");
        }
    }

    $broadcastRes = $controller->broadcastJadwalHariIni();
    $bData = $broadcastRes->getData(true);
    $this->comment("Status Firebase FCM: " . ($bData['message'] ?? 'OK'));
})->purpose('Cek jadwal pengambilan dan pengembalian barang hari ini dan kirim notifikasi Firebase');

Artisan::command('notifikasi:test {judul=Tes Notifikasi Sanggara} {pesan=Ini adalah pesan pengujian pop-up Windows saat peramban diminimalkan.}', function ($judul, $pesan) {
    $this->info("Mengirim push notifikasi uji coba ke seluruh perangkat terdaftar...");
    $controller = new \App\Http\Controllers\Api\NotifikasiController();
    $pushReq = new \Illuminate\Http\Request([
        'judul' => $judul,
        'pesan' => $pesan,
        'tipe' => 'uji_coba',
        'url' => '/dashboard',
    ]);
    $res = $controller->kirimPushNotifikasi($pushReq);
    $data = $res->getData(true);
    if (($data['status'] ?? '') === 'success') {
        $this->info("✅ " . ($data['message'] ?? 'Berhasil dikirim!'));
    } else {
        $this->warn("⚠️ Status: " . ($data['message'] ?? 'Periksa konfigurasi.'));
    }
})->purpose('Kirim pesan push notifikasi kustom untuk menguji pop-up desktop saat peramban diminimalkan');

Artisan::command('booking:release-expired', function () {
    $service = app(\App\Services\TransaksiBookingService::class);
    $res = $service->releaseExpiredBookings();
    $this->info("Booking kedaluwarsa dilepaskan: {$res['released_count']}");
})->purpose('Batalkan otomatis booking belum dibayar yang melewati tanggal pakai dan lepaskan unit fisik terkait');

