<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStaffRole
{
    /**
     * Memastikan pengguna sudah login, berstatus aktif, bukan pelanggan/guest,
     * dan memiliki salah satu role staf yang diizinkan pada route terkait.
     *
     * @param  string  ...$roles  Daftar role yang diizinkan (default: admin, pemilik, kasir)
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $expectsJson = $request->expectsJson() || $request->is('api/*');

        if (!Auth::check()) {
            if ($expectsJson) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Autentikasi diperlukan. Silakan login terlebih dahulu.',
                ], 401);
            }

            return redirect()->guest(route('login'));
        }

        $user = Auth::user();

        if (!$user || $user->status !== 'aktif') {
            Auth::logout();
            if ($request->hasSession()) {
                $request->session()->forget(['customer_id', 'customer_token']);
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            if ($expectsJson) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akun Anda tidak aktif atau sesi tidak valid.',
                ], 403);
            }

            return redirect()->route('login')->with('error', 'Akun Anda tidak aktif. Silakan hubungi Admin Galeri SBF.');
        }

        if ($user->role === 'pelanggan') {
            if ($expectsJson) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak untuk akun pelanggan.',
                ], 403);
            }

            return redirect()->route('portal-pelanggan');
        }

        $allowedRoles = empty($roles) ? ['admin', 'pemilik', 'kasir'] : $roles;
        if (!in_array($user->role, $allowedRoles, true)) {
            if ($expectsJson) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Akses ditolak. Fitur ini khusus untuk Admin / Pemilik.',
                ], 403);
            }

            abort(403, 'Akses ditolak. Halaman ini khusus untuk Admin / Pemilik.');
        }

        return $next($request);
    }
}
