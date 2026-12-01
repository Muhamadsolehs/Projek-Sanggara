<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WaNotificationLog extends Model
{
    protected $table = 'wa_notification_logs';

    protected $fillable = [
        'id_pelanggan',
        'id_booking',
        'no_wa',
        'tipe',
        'pesan',
        'provider',
        'status_kirim',
        'response_raw',
    ];
}
