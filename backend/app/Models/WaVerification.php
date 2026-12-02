<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaVerification extends Model
{
    protected $table = 'wa_verifications';

    protected $fillable = [
        'no_wa',
        'kode_otp_hash',
        'mode',
        'nama_pelanggan',
        'password_hash',
        'nama_kecamatan',
        'kelurahan_desa',
        'alamat_lengkap',
        'attempts',
        'expires_at',
        'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }
}
