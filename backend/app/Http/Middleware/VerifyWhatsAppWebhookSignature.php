<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VerifyWhatsAppWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $appSecret = trim((string) config('services.whatsapp.app_secret', ''));
        if ($appSecret === '') {
            Log::error('WhatsApp webhook rejected because WA_APP_SECRET is not configured.');

            return response()->json(['status' => 'webhook_not_configured'], 503);
        }

        $signature = (string) $request->header('X-Hub-Signature-256', '');
        if (! preg_match('/\Asha256=[a-f0-9]{64}\z/', $signature)) {
            Log::warning('WhatsApp webhook signature verification failed.', [
                'reason' => 'missing_or_malformed_signature',
            ]);

            return response()->json(['status' => 'invalid_signature'], 403);
        }

        $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $appSecret);
        if (! hash_equals($expected, $signature)) {
            Log::warning('WhatsApp webhook signature verification failed.', [
                'reason' => 'signature_mismatch',
            ]);

            return response()->json(['status' => 'invalid_signature'], 403);
        }

        return $next($request);
    }
}
