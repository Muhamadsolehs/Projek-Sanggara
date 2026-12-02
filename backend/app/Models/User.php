<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'role',
        'no_telepon',
        'foto_profil',
        'status',
        'last_login',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'last_login' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id_user', 'id_user');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranTransaksi::class, 'id_user', 'id_user');
    }

    public function pelanggan()
    {
        return $this->hasOne(Pelanggan::class, 'id_user', 'id_user');
    }

    /**
     * Mengambil ID user kasir/admin yang sedang login (atau staf terakhir yang login).
     */
    public static function resolveActiveUserId(?\Illuminate\Http\Request $request = null): int
    {
        if (auth()->check() && auth()->user()?->role !== 'pelanggan') {
            return (int) auth()->id();
        }

        if ($request && $request->filled('id_user')) {
            $reqId = (int) $request->input('id_user');
            if ($reqId > 0 && self::where('id_user', $reqId)->where('role', '!=', 'pelanggan')->exists()) {
                return $reqId;
            }
        }

        $lastLoggedIn = self::where('role', '!=', 'pelanggan')
            ->whereNotNull('last_login')
            ->orderByDesc('last_login')
            ->value('id_user');

        if ($lastLoggedIn) {
            return (int) $lastLoggedIn;
        }

        return (int) (self::where('role', '!=', 'pelanggan')->orderBy('id_user')->value('id_user') ?? 1);
    }
}
