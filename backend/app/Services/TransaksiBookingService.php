<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\LaporanPemasukan;
use App\Models\PembayaranTransaksi;
use App\Models\Produk;
use App\Models\UnitProduk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransaksiBookingService
{
    public const ALLOWED_METHODS = ['TUNAI', 'BANK', 'QRIS'];
    public const ACTIVE_RENTAL_STATUSES = ['booking', 'diambil', 'dipakai'];
    public const UNAVAILABLE_UNIT_STATUSES = ['rusak', 'hilang', 'perawatan'];

    /**
     * Memvalidasi metode bayar (TUNAI, BANK, QRIS statis) serta nominal uang diterima.
     *
     * @throws \DomainException dengan HTTP status 422 pada $e->getCode()
     */
    public function validateAndCalculatePayment(
        string $metode,
        float $jumlahTagihan,
        mixed $uangDiterimaInput = null,
        ?bool $verifikasiManual = null,
        bool $isStaffAuthenticated = true
    ): array {
        $metodeNorm = strtoupper(trim($metode));
        if (!in_array($metodeNorm, self::ALLOWED_METHODS, true)) {
            throw new \DomainException('Metode pembayaran tidak valid. Gunakan TUNAI, BANK, atau QRIS.', 422);
        }

        $tagihan = round($jumlahTagihan, 2);
        if ($tagihan <= 0) {
            throw new \DomainException('Nominal tagihan pembayaran harus lebih besar dari Rp 0.', 422);
        }

        $hasExplicitAmount = $uangDiterimaInput !== null && $uangDiterimaInput !== '';
        $uangDiterima = $hasExplicitAmount ? round((float)$uangDiterimaInput, 2) : $tagihan;

        if ($uangDiterima < 0) {
            throw new \DomainException('Nominal uang diterima tidak boleh bernilai negatif.', 422);
        }

        if ($metodeNorm === 'TUNAI') {
            if ($uangDiterima < $tagihan) {
                throw new \DomainException(
                    'Uang tunai yang diterima kurang dari tagihan (Rp ' . number_format($tagihan, 0, ',', '.') . ').',
                    422
                );
            }

            return [
                'metode' => 'TUNAI',
                'jumlah_bayar' => $tagihan,
                'uang_diterima' => $uangDiterima,
                'kembalian' => round(max(0, $uangDiterima - $tagihan), 2),
                'verified_manual_note' => '',
            ];
        }

        // BANK & QRIS statis wajib diproses/diverifikasi secara manual oleh Kasir/Admin
        if (!$isStaffAuthenticated || $verifikasiManual === false) {
            throw new \DomainException(
                "Bukti pembayaran {$metodeNorm} wajib diverifikasi secara manual oleh Kasir sebelum transaksi diselesaikan.",
                422
            );
        }

        if ($uangDiterima < $tagihan) {
            throw new \DomainException(
                "Nominal pembayaran {$metodeNorm} kurang dari total tagihan (Rp " . number_format($tagihan, 0, ',', '.') . ').',
                422
            );
        }

        if ($uangDiterima > $tagihan) {
            throw new \DomainException(
                "Nominal pembayaran {$metodeNorm} harus sama persis dengan total tagihan (Rp " . number_format($tagihan, 0, ',', '.') . ').',
                422
            );
        }

        return [
            'metode' => $metodeNorm,
            'jumlah_bayar' => $tagihan,
            'uang_diterima' => $tagihan,
            'kembalian' => 0.0,
            'verified_manual_note' => ' [Verifikasi Manual Kasir]',
        ];
    }

    /**
     * Sumber utama pencatatan PembayaranTransaksi, LaporanPemasukan, dan pembaruan status finansial Booking.
     * Menjamin setiap pembayaran hanya dicatat satu kali (tanpa bergantung pada DB trigger).
     *
     * @throws \DomainException dengan kode 409/422 jika pembayaran duplikat atau tidak sah
     */
    public function recordPaymentAndIncome(
        Booking $booking,
        string $jenisPembayaran,
        float $jumlahBayar,
        float $uangDiterima,
        float $kembalian,
        string $metodeBayar,
        int $idUser,
        string $keteranganPembayaran,
        string $keteranganPemasukan,
        ?string $dpMethodOverride = null
    ): PembayaranTransaksi {
        $jenis = strtoupper(trim($jenisPembayaran));
        $metode = strtoupper(trim($metodeBayar));
        $nominal = round($jumlahBayar, 2);

        if (in_array($jenis, ['DP', 'LUNAS_LANGSUNG', 'PELUNASAN', 'DENDA'], true)) {
            $alreadyExists = PembayaranTransaksi::where('id_booking', $booking->id_booking)
                ->where('jenis_pembayaran', $jenis)
                ->exists();
            if ($alreadyExists) {
                throw new \DomainException("Pembayaran {$jenis} untuk booking #{$booking->no_booking} sudah tercatat sebelumnya.", 409);
            }
        }

        if ($jenis === 'PELUNASAN') {
            $hasLunasLangsung = PembayaranTransaksi::where('id_booking', $booking->id_booking)
                ->where('jenis_pembayaran', 'LUNAS_LANGSUNG')
                ->exists();
            if ($hasLunasLangsung) {
                throw new \DomainException('Transaksi ini sudah dibayar lunas secara langsung.', 409);
            }
        }

        $now = now();
        $prefixBukti = $jenis === 'DENDA' ? 'PAY-DND-' : 'PAY-';
        $noBukti = $prefixBukti . $now->format('ymd') . '-' . Str::upper(Str::random(6));

        $pembayaran = PembayaranTransaksi::create([
            'no_bukti_bayar' => $noBukti,
            'id_booking' => $booking->id_booking,
            'tgl_bayar' => $now,
            'jenis_pembayaran' => $jenis,
            'jumlah_bayar' => $nominal,
            'uang_diterima' => round($uangDiterima, 2),
            'kembalian' => round($kembalian, 2),
            'metode_bayar' => $metode,
            'id_user' => $idUser,
            'keterangan' => $keteranganPembayaran,
        ]);

        // Perbarui kolom finansial booking untuk pembayaran sewa (bukan DENDA)
        if ($jenis !== 'DENDA') {
            $currentPaid = round((float)$booking->total_bayar, 2);
            $newTotalBayar = round(min((float)$booking->total_tagihan, $currentPaid + $nominal), 2);
            $newSisa = round(max(0, (float)$booking->total_tagihan - $newTotalBayar), 2);

            $booking->total_bayar = $newTotalBayar;
            $booking->sisa_tagihan = $newSisa;
            $booking->status_pembayaran = $newSisa <= 0 ? 'LUNAS' : 'DP';

            if ($jenis === 'DP') {
                $booking->opsi_pembayaran = 'dp';
                $booking->metode_bayar_dp = $metode;
                $booking->metode_bayar_terakhir = "{$metode} (DP)";
            } elseif ($jenis === 'LUNAS_LANGSUNG') {
                $booking->opsi_pembayaran = 'lunas';
                $booking->metode_bayar_pelunasan = $metode;
                $booking->metode_bayar_terakhir = $metode;
            } elseif ($jenis === 'PELUNASAN') {
                $dpMethod = $dpMethodOverride ? strtoupper($dpMethodOverride) : ($booking->metode_bayar_dp ? strtoupper($booking->metode_bayar_dp) : null);
                if ($dpMethod) {
                    $booking->metode_bayar_dp = $dpMethod;
                    $booking->metode_bayar_pelunasan = $metode;
                    $booking->metode_bayar_terakhir = "{$dpMethod} (DP) • {$metode} (Pelunasan)";
                } else {
                    $booking->metode_bayar_pelunasan = $metode;
                    $booking->metode_bayar_terakhir = $metode;
                }
            }

            $booking->save();
        }

        // Catat tepat satu entri buku kas pada laporan_pemasukan
        $prefixKas = $jenis === 'DENDA' ? 'DND-' : 'BKK-';
        $kategoriKas = match ($jenis) {
            'DP' => 'Sewa Busana (DP 25%)',
            'LUNAS_LANGSUNG' => 'Sewa Busana (Lunas)',
            'DENDA' => 'Denda',
            default => 'Sewa Busana (Pelunasan)',
        };

        LaporanPemasukan::create([
            'no_transaksi' => $prefixKas . $now->format('ymd') . '-' . Str::upper(Str::random(5)),
            'id_booking' => $booking->id_booking,
            'tanggal' => $now->toDateString(),
            'kategori_pemasukan' => $kategoriKas,
            'nominal' => $nominal,
            'metode_pembayaran' => $metode,
            'id_user' => $idUser,
            'keterangan' => $keteranganPemasukan,
        ]);

        return $pembayaran;
    }

    /**
     * Membatalkan booking tanpa menghapus histori pembayaran maupun laporan pemasukan,
     * serta melepaskan unit fisik jika tidak dipakai oleh booking aktif lain hari ini.
     *
     * @throws \DomainException
     */
    public function cancelBooking(Booking $booking, ?string $alasan = null): Booking
    {
        $booking->loadMissing('details.unit', 'details.produk');
        $currentStatus = strtolower((string)$booking->status_sewa);

        if (in_array($currentStatus, ['selesai', 'kembali'], true)) {
            throw new \DomainException('Booking yang sudah selesai/dikembalikan tidak dapat dibatalkan.', 422);
        }

        if (in_array($currentStatus, ['batal', 'dibatalkan'], true)) {
            throw new \DomainException('Booking ini sudah berstatus batal.', 409);
        }

        $booking->status_sewa = 'batal';
        $booking->status_pembayaran = 'BATAL';
        $booking->sisa_tagihan = 0;

        $note = '[Dibatalkan ' . now()->format('d/m/Y H:i') . ']';
        if ($alasan && trim($alasan) !== '') {
            $note .= ' ' . trim($alasan);
        }
        $booking->catatan = trim(($booking->catatan ? $booking->catatan . "\n" : '') . $note);
        $booking->save();

        $this->releaseUnitsForBooking($booking);

        return $booking->fresh(['pelanggan', 'details.produk', 'details.unit', 'pembayaran']);
    }

    /**
     * Melepaskan unit fisik dari suatu booking jika unit tidak sedang rusak/hilang/perawatan
     * dan tidak memiliki jadwal aktif lain pada hari ini.
     */
    public function releaseUnitsForBooking(Booking $booking): void
    {
        $this->syncUnitsForBooking($booking, true);
    }

    /**
     * Memeriksa konflik dan mengalokasikan unit fisik dengan pessimistic lock (FOR UPDATE)
     * di dalam DB::transaction(). Mengunci baris Produk & seluruh UnitProduk produk tersebut
     * secara deterministik SEBELUM memeriksa detail_booking untuk mencegah phantom read & double booking.
     *
     * @param int[] $excludeUnitIds Unit yang sudah terpilih pada item sebelumnya dalam keranjang yang sama
     * @return array{produk: Produk, unit: UnitProduk}
     * @throws \DomainException
     */
    public function allocateAndLockUnit(
        int $idProduk,
        ?int $idUnit,
        string $tglAmbil,
        string $tglKembali,
        array $excludeUnitIds = []
    ): array {
        $produk = Produk::where('id_produk', $idProduk)
            ->lockForUpdate()
            ->firstOrFail();

        // Kunci seluruh unit produk milik produk ini secara terurut agar tidak terjadi deadlock/phantom read
        $lockedUnits = UnitProduk::where('id_produk', $produk->id_produk)
            ->orderBy('id_unit')
            ->lockForUpdate()
            ->get();

        $unit = null;
        if ($idUnit !== null) {
            $unit = $lockedUnits->firstWhere('id_unit', $idUnit);
            if (!$unit) {
                throw new \DomainException("Unit yang dipilih untuk item '{$produk->nama_produk}' tidak ditemukan.", 422);
            }

            if (in_array(strtolower((string)$unit->status), self::UNAVAILABLE_UNIT_STATUSES, true)) {
                throw new \DomainException("Unit '{$unit->nama_unit}' ({$produk->nama_produk}) sedang dalam kondisi '{$unit->status}' dan tidak dapat disewa.", 422);
            }

            if (in_array((int)$unit->id_unit, $excludeUnitIds, true)) {
                throw new \DomainException("Unit '{$unit->nama_unit}' pada '{$produk->nama_produk}' sudah dipilih pada item keranjang sebelumnya.", 409);
            }

            $bentrokBooking = DB::table('detail_booking')
                ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
                ->where('detail_booking.id_unit', $unit->id_unit)
                ->whereIn('booking.status_sewa', self::ACTIVE_RENTAL_STATUSES)
                ->whereDate('booking.tgl_ambil', '<=', $tglKembali)
                ->whereDate('booking.tgl_kembali_rencana', '>=', $tglAmbil)
                ->select('booking.no_booking', 'booking.tgl_ambil', 'booking.tgl_kembali_rencana')
                ->first();

            if ($bentrokBooking) {
                $tAmbilFmt = date('d/m/Y', strtotime($bentrokBooking->tgl_ambil));
                $tKembaliFmt = date('d/m/Y', strtotime($bentrokBooking->tgl_kembali_rencana));
                throw new \DomainException("Unit '{$unit->nama_unit}' pada '{$produk->nama_produk}' sudah dibooking pada jadwal #{$bentrokBooking->no_booking} ({$tAmbilFmt} s/d {$tKembaliFmt}). Anda tetap bisa memilih unit lain dari produk ini atau busana berbeda.", 409);
            }
        } else {
            $bookedUnits = DB::table('detail_booking')
                ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
                ->whereIn('booking.status_sewa', self::ACTIVE_RENTAL_STATUSES)
                ->whereDate('booking.tgl_ambil', '<=', $tglKembali)
                ->whereDate('booking.tgl_kembali_rencana', '>=', $tglAmbil)
                ->where('detail_booking.id_produk', $produk->id_produk)
                ->whereNotNull('detail_booking.id_unit')
                ->pluck('detail_booking.id_unit')
                ->map(fn ($id) => (int)$id)
                ->all();

            $unavailableIds = array_unique(array_merge($bookedUnits, array_map('intval', $excludeUnitIds)));

            $unit = $lockedUnits
                ->sortBy('nomor_unit')
                ->first(function (UnitProduk $candidate) use ($unavailableIds) {
                    return !in_array(strtolower((string)$candidate->status), self::UNAVAILABLE_UNIT_STATUSES, true)
                        && !in_array((int)$candidate->id_unit, $unavailableIds, true);
                });

            if (!$unit) {
                throw new \DomainException("Semua unit untuk '{$produk->nama_produk}' sudah dibooking pada rentang tanggal tersebut. Anda dapat memilih tanggal pemakaian atau busana lain.", 409);
            }
        }

        $today = now()->toDateString();
        if ($today >= $tglAmbil && $today <= $tglKembali) {
            $unit->status = 'disewa';
            $unit->save();
        }

        return [
            'produk' => $produk,
            'unit' => $unit,
        ];
    }

    /**
     * Menghasilkan no_nota unik dan no_booking berurutan secara aman di dalam transaksi.
     *
     * @return array{no_nota: string, no_booking: int}
     */
    public function generateNotaAndBookingNumbers(string $prefix = 'CS/01'): array
    {
        $maxNoBooking = (int)(DB::table('booking')->lockForUpdate()->max('no_booking') ?? 0);
        $noBooking = $maxNoBooking + 1;

        $countToday = Booking::whereDate('tgl_transaksi', now()->toDateString())->count() + 1;
        $datePart = date('dmy');
        $seqPart = str_pad((string)$countToday, 4, '0', STR_PAD_LEFT);

        $noNota = '';
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $candidate = "{$prefix}/{$datePart}/{$seqPart}-" . Str::upper(Str::random(4));
            if (!Booking::where('no_nota', $candidate)->exists()) {
                $noNota = $candidate;
                break;
            }
        }

        if ($noNota === '') {
            $noNota = "{$prefix}/{$datePart}/{$seqPart}-" . Str::upper(Str::random(8));
        }

        return [
            'no_nota' => $noNota,
            'no_booking' => $noBooking,
        ];
    }

    /**
     * Memeriksa ketersediaan seluruh unit milik booking ketika tanggal atau status aktif berubah,
     * menggunakan pessimistic lock pada produk & unit terkait sebelum cek bentrok.
     *
     * @throws \DomainException
     */
    public function verifyUnitsAvailableForBookingDates(Booking $booking, string $tglAmbil, string $tglKembali): void
    {
        $booking->loadMissing('details');
        $unitIds = $booking->details->pluck('id_unit')->filter()->unique()->sort()->values()->all();
        $produkIds = $booking->details->pluck('id_produk')->filter()->unique()->sort()->values()->all();

        if (!empty($produkIds)) {
            Produk::whereIn('id_produk', $produkIds)->orderBy('id_produk')->lockForUpdate()->get();
        }

        if (empty($unitIds)) {
            return;
        }

        $lockedUnits = UnitProduk::whereIn('id_unit', $unitIds)
            ->orderBy('id_unit')
            ->lockForUpdate()
            ->get()
            ->keyBy('id_unit');

        foreach ($lockedUnits as $unit) {
            if (in_array(strtolower((string)$unit->status), self::UNAVAILABLE_UNIT_STATUSES, true)) {
                throw new \DomainException("Unit '{$unit->nama_unit}' sedang dalam kondisi '{$unit->status}' dan tidak dapat dijadwalkan.", 422);
            }
        }

        $bentrok = DB::table('detail_booking')
            ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
            ->join('unit_produk', 'detail_booking.id_unit', '=', 'unit_produk.id_unit')
            ->whereIn('detail_booking.id_unit', $unitIds)
            ->where('booking.id_booking', '!=', $booking->id_booking)
            ->whereIn('booking.status_sewa', self::ACTIVE_RENTAL_STATUSES)
            ->whereDate('booking.tgl_ambil', '<=', $tglKembali)
            ->whereDate('booking.tgl_kembali_rencana', '>=', $tglAmbil)
            ->select('booking.no_booking', 'booking.tgl_ambil', 'booking.tgl_kembali_rencana', 'unit_produk.nama_unit')
            ->first();

        if ($bentrok) {
            $tAmbilFmt = date('d/m/Y', strtotime($bentrok->tgl_ambil));
            $tKembaliFmt = date('d/m/Y', strtotime($bentrok->tgl_kembali_rencana));
            throw new \DomainException("Perubahan jadwal unit '{$bentrok->nama_unit}' bentrok dengan jadwal #{$bentrok->no_booking} ({$tAmbilFmt} s/d {$tKembaliFmt}).", 409);
        }
    }

    /**
     * Menyinkronkan status operasional setiap unit fisik ('tersedia' vs 'disewa') berdasarkan
     * booking aktif yang mencakup tanggal hari ini, lalu menyinkronkan agregat stok produk.
     */
    public function syncUnitsForBooking(Booking $booking, bool $excludeCurrentBooking = false): void
    {
        $booking->loadMissing('details.unit', 'details.produk');
        $today = now()->toDateString();
        $syncedProductIds = [];

        foreach ($booking->details as $detail) {
            $unit = $detail->unit;
            if ($unit && !in_array(strtolower((string)$unit->status), self::UNAVAILABLE_UNIT_STATUSES, true)) {
                $overlapQuery = DB::table('detail_booking')
                    ->join('booking', 'detail_booking.id_booking', '=', 'booking.id_booking')
                    ->where('detail_booking.id_unit', $unit->id_unit)
                    ->whereIn('booking.status_sewa', self::ACTIVE_RENTAL_STATUSES)
                    ->whereDate('booking.tgl_ambil', '<=', $today)
                    ->whereDate('booking.tgl_kembali_rencana', '>=', $today);

                if ($excludeCurrentBooking) {
                    $overlapQuery->where('booking.id_booking', '!=', $booking->id_booking);
                }

                $unit->status = $overlapQuery->exists() ? 'disewa' : 'tersedia';
                $unit->save();
            }

            if ($detail->produk && !in_array($detail->produk->id_produk, $syncedProductIds, true)) {
                $detail->produk->syncStokFromUnits();
                $syncedProductIds[] = $detail->produk->id_produk;
            }
        }
    }

    /**
     * Melepaskan booking online/kasir yang belum dibayar (total_bayar <= 0) dan sudah
     * melewati tanggal pakai tanpa pembayaran atau pengambilan agar unit fisik kembali bebas.
     *
     * @return array{released_count: int, released_booking_ids: int[]}
     */
    public function releaseExpiredBookings(?Carbon $referenceTime = null): array
    {
        $now = $referenceTime ? (clone $referenceTime) : now();
        $todayStr = $now->toDateString();

        return DB::transaction(function () use ($now, $todayStr) {
            $candidateIds = Booking::where('status_sewa', 'booking')
                ->where('total_bayar', '<=', 0)
                ->where('status_pembayaran', '!=', 'LUNAS')
                ->whereDate('tgl_pakai', '<', $todayStr)
                ->orderBy('id_booking')
                ->pluck('id_booking')
                ->all();

            $releasedIds = [];

            foreach ($candidateIds as $idBooking) {
                $booking = Booking::with('details.unit', 'details.produk')
                    ->where('id_booking', $idBooking)
                    ->lockForUpdate()
                    ->first();

                if (!$booking) {
                    continue;
                }

                $tglPakaiStr = $booking->tgl_pakai instanceof Carbon
                    ? $booking->tgl_pakai->toDateString()
                    : substr((string)$booking->tgl_pakai, 0, 10);

                if (
                    strtolower((string)$booking->status_sewa) !== 'booking'
                    || (float)$booking->total_bayar > 0
                    || strtoupper((string)$booking->status_pembayaran) === 'LUNAS'
                    || $tglPakaiStr >= $todayStr
                ) {
                    continue;
                }

                $unitIds = $booking->details->pluck('id_unit')->filter()->unique()->sort()->values()->all();
                if (!empty($unitIds)) {
                    UnitProduk::whereIn('id_unit', $unitIds)->orderBy('id_unit')->lockForUpdate()->get();
                }

                $booking->status_sewa = 'batal';
                $booking->status_pembayaran = 'BATAL';
                $booking->sisa_tagihan = 0;
                $note = '[Kedaluwarsa ' . $now->format('d/m/Y H:i') . '] Booking otomatis dibatalkan karena melewati tanggal pakai tanpa pembayaran.';
                $booking->catatan = trim(($booking->catatan ? $booking->catatan . "\n" : '') . $note);
                $booking->save();

                $this->releaseUnitsForBooking($booking);
                $releasedIds[] = (int)$booking->id_booking;
            }

            return [
                'released_count' => count($releasedIds),
                'released_booking_ids' => $releasedIds,
            ];
        });
    }
}
