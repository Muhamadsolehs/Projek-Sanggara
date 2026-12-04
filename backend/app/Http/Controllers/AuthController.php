<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Api\PublicBookingController;
use App\Models\Pelanggan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login terpadu (Admin / Kasir / Pemilik / Pelanggan).
     */
    public function showLoginForm(Request $request)
    {
        if (Auth::check() && !$request->filled('username') && !$request->filled('switch')) {
            $role = Auth::user()?->role;
            if ($role === 'pelanggan') {
                $intendedProduk = $request->query('produk');
                return $intendedProduk
                    ? redirect()->route('portal-pelanggan.booking', ['produk' => $intendedProduk])
                    : redirect()->route('portal-pelanggan');
            }
            if ($role === 'kasir') {
                return redirect()->route('kasir');
            }
            if (in_array($role, ['admin', 'pemilik'], true)) {
                return redirect()->route('dashboard');
            }
        }

        return view('login');
    }

    /**
     * Memproses autentikasi terpadu lalu mengarahkan sesuai role user.
     */
    public function login(Request $request)
    {
        $identifier = trim((string)($request->input('login') ?: $request->input('email')));
        $password = (string)$request->input('password', '');

        if ($identifier === '' || $password === '') {
            return back()->with('error', 'Username / Email dan kata sandi wajib diisi.')->withInput();
        }

        $lower = mb_strtolower($identifier);

        // Prioritaskan kecocokan email (case-insensitive) karena unik, lalu nama lengkap.
        $user = User::whereRaw('LOWER(email) = ?', [$lower])->first();

        if (!$user) {
            $candidates = User::whereRaw('LOWER(nama_lengkap) = ?', [$lower])
                ->orderByRaw("CASE WHEN status = 'aktif' THEN 0 ELSE 1 END")
                ->orderBy('id_user')
                ->get();

            if ($candidates->count() === 1) {
                $user = $candidates->first();
            } elseif ($candidates->count() > 1) {
                $activeMatch = $candidates->first(function (User $candidate) use ($password) {
                    return $candidate->status === 'aktif'
                        && $this->verifyPasswordSafely($candidate->password, $password);
                });
                $user = $activeMatch ?: $candidates->first();
            }
        }

        if (!$user) {
            return back()->with('error', 'Akun tidak ditemukan. Periksa kembali Nama Lengkap / Email Anda.')->withInput();
        }

        if ($user->status !== 'aktif') {
            return back()->with('error', 'Akun Anda sedang dinonaktifkan. Silakan hubungi admin Galeri SBF.')->withInput();
        }

        $isCustomer = $user->role === 'pelanggan';
        $passwordMatches = $this->verifyPasswordSafely($user->password, $password);

        if (!$passwordMatches) {
            return back()->with('error', 'Nama Lengkap / Email atau kata sandi yang Anda masukkan salah.')->withInput();
        }

        if (!$isCustomer && !in_array($user->role, ['admin', 'pemilik', 'kasir'], true)) {
            return back()->with('error', 'Peran akun Anda tidak diizinkan mengakses sistem ini.')->withInput();
        }

        $user->last_login = now();
        $user->save();

        Auth::login($user);
        $request->session()->regenerate();

        if ($isCustomer) {
            $pelanggan = $this->resolveCustomerForUser($user);
            if (!$pelanggan) {
                Auth::logout();
                return back()->with('error', 'Data pelanggan Anda belum terhubung. Silakan daftar & verifikasi WhatsApp terlebih dahulu.')->withInput();
            }

            $token = PublicBookingController::issueTokenForCustomer($pelanggan);
            $request->session()->put('customer_id', $pelanggan->id_pelanggan);
            $request->session()->put('customer_token', $token);

            $intendedProduk = trim((string)$request->input('intended_product', ''));
            if ($intendedProduk !== '' && ctype_digit($intendedProduk)) {
                return redirect()->route('portal-pelanggan.booking', ['produk' => (int)$intendedProduk]);
            }

            return redirect()->route('portal-pelanggan');
        }

        $request->session()->forget(['customer_id', 'customer_token']);
        if ($user->role === 'kasir') {
            return redirect()->route('kasir');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Logout terpadu dari sistem (Admin / Kasir / Pelanggan).
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->forget(['customer_id', 'customer_token']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    private function resolveCustomerForUser(User $user): ?Pelanggan
    {
        $byUser = Pelanggan::where('id_user', $user->id_user)->first();
        if ($byUser) {
            return $byUser;
        }

        $normWa = Pelanggan::normalizeWaNumber($user->no_telepon);
        if ($normWa !== '') {
            $byPhone = Pelanggan::where('no_wa_normalized', $normWa)->first();
            if ($byPhone) {
                $byPhone->id_user = $user->id_user;
                $byPhone->save();
                return $byPhone;
            }
        }

        return null;
    }

    private function verifyPasswordSafely(?string $storedHash, string $plainPassword): bool
    {
        if (empty($storedHash) || $plainPassword === '') {
            return false;
        }

        try {
            return Hash::check($plainPassword, $storedHash);
        } catch (\RuntimeException $e) {
            return false;
        }
    }
}
