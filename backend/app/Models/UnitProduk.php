<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }

    public function detailBooking()
    {
        return $this->hasMany(DetailBooking::class, 'id_unit');
    }
}
