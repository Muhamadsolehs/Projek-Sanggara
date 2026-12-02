<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class UnitProduk extends Model
{
    use HasFactory;

    protected $table = 'unit_produk';
    protected $primaryKey = 'id_unit';

    protected $fillable = [
        'id_produk',
        'nomor_unit',
        'kode_unit',
        'nama_unit',
        'detail_spesifikasi',
        'kondisi',
        'status',
    ];

    protected static function booted(): void
    {
        $flush = fn () => Cache::forget('sanggara_catalog_default_v1');
        static::saved($flush);
        static::deleted($flush);
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    public function detailBooking()
    {
        return $this->hasMany(DetailBooking::class, 'id_unit');
    }
}
