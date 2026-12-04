<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\Pelanggan;
use App\Models\WaVerification;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        try {
            $hasKecTable = \Illuminate\Support\Facades\Schema::hasTable('kecamatan');
            $query = Pelanggan::query();
            if ($hasKecTable) {
                $query->with('kecamatan');
            }
            $query->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_pelanggan');

            if ($request->has('q') && !empty($request->q)) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_pelanggan', 'like', "%{$q}%")
                        ->orWhere('kode_pelanggan', 'like', "%{$q}%")
                        ->orWhere('no_telepon', 'like', "%{$q}%")
                        ->orWhere('nama_kecamatan', 'like', "%{$q}%")
                        ->orWhere('alamat_lengkap', 'like', "%{$q}%");
                });
            }

            $pelanggan = $query->get()->map(function ($p) use ($hasKecTable) {
                return [
                    'id_pelanggan' => $p->id_pelanggan,
                    'kode_pelanggan' => $p->kode_pelanggan,
                    'nama_pelanggan' => $p->nama_pelanggan,
                    'no_telepon' => $p->no_telepon,
                    'no_wa_normalized' => $p->no_wa_normalized,
                    'wa_verified_at' => $p->wa_verified_at ? $p->wa_verified_at->toIso8601String() : null,
                    'wa_verified' => (bool)$p->wa_verified_at,
                    'wa_notif_enabled' => $p->wa_notif_enabled !== null ? (bool)$p->wa_notif_enabled : true,
                    'id_kecamatan' => $p->id_kecamatan ?? null,
                    'kecamatan' => $p->nama_kecamatan ?? (($hasKecTable && $p->kecamatan) ? $p->kecamatan->nama_kecamatan : '-'),
                    'kelurahan' => $p->kelurahan_desa,
                    'alamat_lengkap' => $p->alamat_lengkap,
                    'total_transaksi' => $p->total_transaksi,
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $pelanggan,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $hasKecTable = \Illuminate\Support\Facades\Schema::hasTable('kecamatan');
            $query = Pelanggan::query();
            if ($hasKecTable) {
                $query->with(['kecamatan', 'bookings']);
            } else {
                $query->with('bookings');
            }
            $p = $query->findOrFail($id);

            return response()->json([
                'status' => 'success',
                'data' => [
                    'id_pelanggan' => $p->id_pelanggan,
                    'kode_pelanggan' => $p->kode_pelanggan,
                    'nama_pelanggan' => $p->nama_pelanggan,
                    'no_telepon' => $p->no_telepon,
                    'no_wa_normalized' => $p->no_wa_normalized,
                    'wa_verified_at' => $p->wa_verified_at ? $p->wa_verified_at->toIso8601String() : null,
                    'wa_verified' => (bool)$p->wa_verified_at,
                    'wa_notif_enabled' => $p->wa_notif_enabled !== null ? (bool)$p->wa_notif_enabled : true,
                    'id_kecamatan' => $p->id_kecamatan ?? null,
                    'kecamatan' => $p->nama_kecamatan ?? (($hasKecTable && $p->kecamatan) ? $p->kecamatan->nama_kecamatan : '-'),
                    'kelurahan' => $p->kelurahan_desa,
                    'alamat_lengkap' => $p->alamat_lengkap,
                    'total_transaksi' => $p->total_transaksi,
                    'created_at' => $p->created_at ? $p->created_at->format('Y-m-d H:i') : null,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Pelanggan tidak ditemukan: ' . $e->getMessage()
            ], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'kode_pelanggan' => 'nullable|string|max:30',
                'nama_pelanggan' => 'required|string|max:100',
                'no_telepon' => ['required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
                'alamat_lengkap' => 'nullable|string|max:500',
                'nama_kecamatan' => 'nullable|string|max:100',
                'id_kecamatan' => 'nullable|integer',
                'kelurahan_desa' => 'nullable|string|max:100',
                'wa_notif_enabled' => 'nullable|boolean',
            ]);

            $normalizedWa = Pelanggan::normalizeWaNumber($validated['no_telepon']);
            $isRecentlyVerified = $normalizedWa !== '' && $this->hasRecentVerifiedWa($normalizedWa);
            if ($normalizedWa !== '' && \Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'no_wa_normalized')) {
                $validated['no_wa_normalized'] = $normalizedWa;
            }
            if ($isRecentlyVerified && \Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'wa_verified_at')) {
                $validated['wa_verified_at'] = now();
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'wa_notif_enabled')) {
                $validated['wa_notif_enabled'] = $request->has('wa_notif_enabled')
                    ? $request->boolean('wa_notif_enabled')
                    : $isRecentlyVerified;
            }

            // Jika alamat_lengkap kosong, buatkan dari kelurahan & kecamatan
            if (empty($validated['alamat_lengkap'])) {
                $kec = $request->nama_kecamatan ?? 'Purwakarta';
                $kel = $request->kelurahan_desa ?? '';
                $validated['alamat_lengkap'] = trim("{$kel}, Kec. {$kec}", ', ');
                if (empty($validated['alamat_lengkap'])) {
                    $validated['alamat_lengkap'] = 'Kabupaten Purwakarta';
                }
            }

            $hasIdKec = \Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'id_kecamatan');
            $hasKecTable = \Illuminate\Support\Facades\Schema::hasTable('kecamatan');

            // Cari id_kecamatan jika hanya nama kecamatan yang dikirim dan tabel kecamatan ada
            if ($hasKecTable && $hasIdKec && empty($validated['id_kecamatan']) && !empty($request->nama_kecamatan)) {
                $kecObj = \App\Models\Kecamatan::where('nama_kecamatan', 'like', "%{$request->nama_kecamatan}%")->first();
                if ($kecObj) {
                    $validated['id_kecamatan'] = $kecObj->id_kecamatan;
                    $validated['nama_kecamatan'] = $kecObj->nama_kecamatan;
                }
            }

            if (!$hasIdKec) {
                unset($validated['id_kecamatan']);
            }

            if (empty($validated['kode_pelanggan'])) {
                $nextId = (Pelanggan::max('id_pelanggan') ?? 0) + 1;
                $validated['kode_pelanggan'] = 'CUST-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            }

            $validated['total_transaksi'] = 0;

            $p = Pelanggan::create($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Pelanggan berhasil ditambahkan',
                'data' => $p
            ], 201);
        } catch (ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menambahkan pelanggan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $p = Pelanggan::findOrFail($id);

            $validated = $request->validate([
                'nama_pelanggan' => 'sometimes|required|string|max:100',
                'no_telepon' => ['sometimes', 'required', 'string', 'min:8', 'max:25', 'regex:/^[0-9+\-\s()]+$/'],
                'alamat_lengkap' => 'sometimes|required|string|max:500',
                'nama_kecamatan' => 'nullable|string|max:100',
                'id_kecamatan' => 'nullable|integer',
                'kelurahan_desa' => 'nullable|string|max:100',
                'wa_notif_enabled' => 'nullable|boolean',
            ]);

            if (isset($validated['no_telepon'])) {
                $normalizedWa = Pelanggan::normalizeWaNumber($validated['no_telepon']) ?: null;
                $oldNorm = $p->no_wa_normalized ?: Pelanggan::normalizeWaNumber($p->no_telepon);
                if (\Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'no_wa_normalized')) {
                    $validated['no_wa_normalized'] = $normalizedWa;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'wa_verified_at')) {
                    if ($normalizedWa && $this->hasRecentVerifiedWa($normalizedWa)) {
                        $validated['wa_verified_at'] = now();
                    } elseif ($normalizedWa !== $oldNorm) {
                        $validated['wa_verified_at'] = null;
                    }
                }
            } elseif ($p->no_wa_normalized && \Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'wa_verified_at') && !$p->wa_verified_at && $this->hasRecentVerifiedWa($p->no_wa_normalized)) {
                $validated['wa_verified_at'] = now();
            }

            $hasIdKec = \Illuminate\Support\Facades\Schema::hasColumn('pelanggan', 'id_kecamatan');
            if (!$hasIdKec) {
                unset($validated['id_kecamatan']);
            }

            $p->update($validated);

            return response()->json([
                'status' => 'success',
                'message' => 'Data pelanggan berhasil diperbarui',
                'data' => $p
            ]);
        } catch (ValidationException $ve) {
            throw $ve;
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal memperbarui pelanggan: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $p = Pelanggan::withCount('bookings')->findOrFail($id);

            if ($p->bookings_count > 0) {
                return response()->json([
                    'status' => 'error',
                    'message' => "Pelanggan '{$p->nama_pelanggan}' tidak dapat dihapus karena masih memiliki {$p->bookings_count} riwayat booking/transaksi."
                ], 422);
            }

            $nama = $p->nama_pelanggan;
            $p->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Pelanggan '{$nama}' berhasil dihapus"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus pelanggan: ' . $e->getMessage()
            ], 500);
        }
    }

    private function hasRecentVerifiedWa(string $normalizedWa): bool
    {
        if ($normalizedWa === '' || !\Illuminate\Support\Facades\Schema::hasTable('wa_verifications')) {
            return false;
        }

        return WaVerification::where('no_wa', $normalizedWa)
            ->whereNotNull('verified_at')
            ->where('verified_at', '>=', now()->subMinutes(30))
            ->exists();
    }
}
