<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    protected $fillable = [
        'id_user',
        'kode_pelanggan',
        'nama_pelanggan',
        'no_telepon',
        'no_wa_normalized',
        'wa_verified_at',
        'wa_notif_enabled',
        'id_kecamatan',
        'nama_kecamatan',
        'kelurahan_desa',
        'alamat_lengkap',
        'total_transaksi',
    ];

    protected function casts(): array
    {
        return [
            'wa_verified_at' => 'datetime',
            'wa_notif_enabled' => 'boolean',
        ];
    }

    /**
     * Normalisasi nomor HP/WA Indonesia menjadi format 628xxxxxxxxx.
     */
    public static function normalizeWaNumber(?string $raw): string
    {
        $digits = preg_replace('/\D+/', '', (string)$raw);
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }
        return $digits;
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'id_kecamatan', 'id_kecamatan');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_pelanggan', 'id_pelanggan');
    }

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget('sanggara_kasir_customers_v1');
        static::saved($flush);
        static::deleted($flush);
    }
}
