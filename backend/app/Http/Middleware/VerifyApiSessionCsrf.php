<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

/**
 * Menegakkan proteksi CSRF untuk seluruh endpoint API berbasis session/cookie Laravel,
 * sambil mengecualikan webhook eksternal (Meta WhatsApp) dan endpoint API publik yang
 * diautentikasi secara stateless menggunakan Bearer / X-Customer-Token header.
 */
class VerifyApiSessionCsrf extends PreventRequestForgery
{
    /**
     * Endpoint API yang tidak menggunakan cookie session (publik/eksternal).
     *
     * @var array<int, string>
     */
    protected $except = [
        'api/webhook/whatsapp',
        'api/public/customer/request-otp',
        'api/public/customer/verify-otp',
    ];

    protected function inExceptArray($request): bool
    {
        if (parent::inExceptArray($request)) {
            return true;
        }

        // Request portal pelanggan dengan token HMAC eksplisit di header bersifat stateless (bukan session cookie)
        if ($request->is('api/public/*') && ($request->bearerToken() || $request->header('X-Customer-Token'))) {
            return true;
        }

        return false;
    }
}
