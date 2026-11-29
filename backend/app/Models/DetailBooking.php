<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailBooking extends Model
{
    use HasFactory;

    protected $table = 'detail_booking';
    protected $primaryKey = 'id_detail';

    protected $fillable = [
        'id_booking',
        'id_produk',
        'id_unit',
        'nomor_unit',
        'nama_unit',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'kondisi_ambil',
        'kondisi_kembali',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'harga_satuan' => 'float',
            'subtotal' => 'float',
        ];
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id_booking');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk', 'id_produk');
    }

    public function unit()
    {
        return $this->belongsTo(UnitProduk::class, 'id_unit', 'id_unit');
    }
}
