<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'kode_produk',
        'id_kategori',
        'nama_produk',
        'kualitas',
        'harga_sewa',
        'denda_per_hari',
        'stok_total',
        'stok_siap',
        'stok_disewa',
        'stok_cuci',
        'stok_rusak',
        'foto_produk',
        'deskripsi',
        'status',
    ];

    protected $appends = ['foto_url'];

    public function getFotoUrlAttribute()
    {
        if (empty($this->foto_produk)) {
            return null;
        }
        $foto = trim((string)$this->foto_produk);
        if (str_starts_with($foto, 'http://') || str_starts_with($foto, 'https://')) {
            return $foto;
        }
        if (preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $foto)) {
            return $foto;
        }
        if (preg_match('/^[A-Za-z0-9_\/.-]+\.(jpg|jpeg|png|webp)$/i', $foto) && !str_contains($foto, '..')) {
            return '/' . ltrim($foto, '/');
        }
        return null;
    }

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'float',
            'denda_per_hari' => 'float',
            'stok_total' => 'integer',
            'stok_siap' => 'integer',
            'stok_disewa' => 'integer',
            'stok_cuci' => 'integer',
            'stok_rusak' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function ($produk) {
            // Otomatis sinkronisasi status ketika stok habis atau kembali tersedia
            if ($produk->status !== 'maintenance') {
                if ((int)$produk->stok_siap <= 0) {
                    $produk->status = 'habis';
                } elseif ($produk->status === 'habis' && (int)$produk->stok_siap > 0) {
                    $produk->status = 'tersedia';
                }
            }
        });

        $flush = fn () => Cache::forget('sanggara_catalog_default_v1');
        static::saved($flush);
        static::deleted($flush);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function detailBooking()
    {
        return $this->hasMany(DetailBooking::class, 'id_produk', 'id_produk');
    }

    public function units()
    {
        return $this->hasMany(UnitProduk::class, 'id_produk', 'id_produk')->orderBy('nomor_unit');
    }

    /**
     * Hitung dan sinkronkan total stok dan stok siap dari unit yang ada
     */
    public function syncStokFromUnits(): void
    {
        $units = $this->units()->get();
        $total = $units->where('status', '!=', 'hilang')->count();
        $siap = $units->where('status', 'tersedia')->count();
        $disewa = $units->whereIn('status', ['disewa', 'dibooking'])->count();
        $rusak = $units->where('status', 'rusak')->count();

        $this->update([
            'stok_total' => $total,
            'stok_siap' => $siap,
            'stok_disewa' => $disewa,
            'stok_rusak' => $rusak,
            'status' => $siap > 0 ? 'tersedia' : 'habis',
        ]);
    }
}
