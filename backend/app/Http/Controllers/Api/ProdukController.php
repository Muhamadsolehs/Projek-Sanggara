<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\UnitProduk;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        try {
            $query = Produk::with(['kategori', 'units'])
                ->orderByRaw('COALESCE(updated_at, created_at) DESC')
                ->orderByDesc('id_produk');

            if ($request->has('kategori') && !empty($request->kategori)) {
                $query->where('id_kategori', $request->kategori);
            }

            if ($request->has('status') && !empty($request->status)) {
                $query->where('status', $request->status);
            }

            if ($request->has('q') && !empty($request->q)) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_produk', 'like', "%{$q}%")
                        ->orWhere('kode_produk', 'like', "%{$q}%");
                });
            }

            $produk = $query->get()->map(function ($p) {
                $units = $p->units;
                $stokTotal = $units->where('status', '!=', 'hilang')->count();
                $stokSiap = $units->where('status', 'tersedia')->count();
                $stokDisewa = $units->whereIn('status', ['disewa', 'dibooking'])->count();
                $stokRusak = $units->where('status', 'rusak')->count();

                $status = $p->status;
                if ($status !== 'maintenance') {
                    $status = $stokSiap > 0 ? 'tersedia' : 'habis';
                }

                return [
                    'id_produk' => $p->id_produk,
                    'kode_produk' => $p->kode_produk,
                    'nama_produk' => $p->nama_produk,
                    'kategori' => $p->kategori ? $p->kategori->nama_kategori : '-',
                    'kualitas' => $p->kualitas,
                    'harga_sewa' => (float)$p->harga_sewa,
                    'harga_formatted' => 'Rp ' . number_format($p->harga_sewa, 0, ',', '.'),
                    'denda_per_hari' => (float)$p->denda_per_hari,
                    'stok_total' => $stokTotal ?: $p->stok_total,
                    'stok_siap' => $stokSiap,
                    'stok_disewa' => $stokDisewa,
                    'stok_cuci' => $p->stok_cuci,
                    'stok_rusak' => $stokRusak,
                    'foto_url' => $p->foto_url,
                    'foto_produk' => $p->foto_produk,
                    'status' => $status,
                    'units' => $units->map(function ($u) {
                        return [
                            'id_unit' => $u->id_unit,
                            'nomor_unit' => $u->nomor_unit,
                            'kode_unit' => $u->kode_unit,
                            'nama_unit' => $u->nama_unit,
                            'detail_spesifikasi' => $u->detail_spesifikasi,
                            'kondisi' => $u->kondisi,
                            'status' => $u->status,
                        ];
                    }),
                ];
            });

            return response()->json([
                'status' => 'success',
                'data' => $produk,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'nama_produk' => 'required|string|max:150',
                'id_kategori' => 'nullable|integer',
                'kategori' => 'nullable|string',
                'kualitas' => 'nullable|string|max:60',
                'harga_sewa' => 'required|numeric|min:0',
                'denda_per_hari' => 'nullable|numeric|min:0',
                'stok_total' => 'nullable|integer|min:0',
                'stok_siap' => 'nullable|integer|min:0',
                'status' => 'nullable|string',
                'deskripsi' => 'nullable|string',
            ]);

            // Auto-resolve id_kategori jika dikirim nama atau slug
            if (empty($validated['id_kategori']) && !empty($request->kategori)) {
                $kat = \App\Models\Kategori::where('nama_kategori', 'like', "%{$request->kategori}%")
                    ->orWhere('slug', 'like', "%{$request->kategori}%")
                    ->first();
                if ($kat) {
                    $validated['id_kategori'] = $kat->id_kategori;
                }
            }
            if (empty($validated['id_kategori'])) {
                $firstKat = \App\Models\Kategori::first();
                $validated['id_kategori'] = $firstKat ? $firstKat->id_kategori : 1;
            }

            // Auto-generate kode_produk jika kosong
            if (empty($request->kode_produk)) {
                $nextId = (Produk::max('id_produk') ?? 0) + 1;
                $validated['kode_produk'] = 'PRD-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            } else {
                $validated['kode_produk'] = $request->kode_produk;
            }

            $validated['status'] = !empty($validated['status']) ? strtolower($validated['status']) : 'tersedia';
            $validated['denda_per_hari'] = isset($validated['denda_per_hari']) ? (float)$validated['denda_per_hari'] : round($validated['harga_sewa'] * 0.15);

            if ($request->hasFile('foto_produk') || $request->filled('foto_produk')) {
                $validated['foto_produk'] = $this->handleFotoUpload($request);
            }

            $produk = Produk::create($validated);

            // Buat 3 unit awal untuk produk baru ini
            $defaultUnits = [
                ['nomor' => 1, 'nama' => 'Unit 1', 'spesifikasi' => 'Ukuran M'],
                ['nomor' => 2, 'nama' => 'Unit 2', 'spesifikasi' => 'Ukuran L'],
                ['nomor' => 3, 'nama' => 'Unit 3', 'spesifikasi' => 'Ukuran XL'],
            ];

            foreach ($defaultUnits as $u) {
                UnitProduk::create([
                    'id_produk' => $produk->id_produk,
                    'nomor_unit' => $u['nomor'],
                    'kode_unit' => $produk->kode_produk . '-U' . str_pad($u['nomor'], 2, '0', STR_PAD_LEFT),
                    'nama_unit' => $u['nama'],
                    'detail_spesifikasi' => $u['spesifikasi'],
                    'kondisi' => 'Baik',
                    'status' => 'tersedia',
                ]);
            }
            $produk->syncStokFromUnits();

            return response()->json([
                'status' => 'success',
                'message' => 'Produk baru berhasil ditambahkan',
                'data' => $produk
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menambahkan produk: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $p = Produk::with(['kategori', 'units'])->findOrFail($id);
            $units = $p->units;
            $stokTotal = $units->where('status', '!=', 'hilang')->count();
            $stokSiap = $units->where('status', 'tersedia')->count();
            $stokDisewa = $units->whereIn('status', ['disewa', 'dibooking'])->count();
            $stokRusak = $units->where('status', 'rusak')->count();

            $status = $p->status;
            if ($status !== 'maintenance') {
                $status = $stokSiap > 0 ? 'tersedia' : 'habis';
            }
            return response()->json([
                'status' => 'success',
                'data' => [
                    'id_produk' => $p->id_produk,
                    'kode_produk' => $p->kode_produk,
                    'id_kategori' => $p->id_kategori,
                    'kategori' => $p->kategori ? $p->kategori->nama_kategori : '-',
                    'nama_produk' => $p->nama_produk,
                    'kualitas' => $p->kualitas,
                    'harga_sewa' => (float)$p->harga_sewa,
                    'harga_formatted' => 'Rp ' . number_format($p->harga_sewa, 0, ',', '.'),
                    'denda_per_hari' => (float)$p->denda_per_hari,
                    'denda_formatted' => 'Rp ' . number_format($p->denda_per_hari, 0, ',', '.'),
                    'stok_total' => $stokTotal ?: $p->stok_total,
                    'stok_siap' => $stokSiap,
                    'stok_disewa' => $stokDisewa,
                    'stok_cuci' => $p->stok_cuci,
                    'stok_rusak' => $stokRusak,
                    'foto_url' => $p->foto_url,
                    'status' => $status,
                    'units' => $units->map(function ($u) {
                        return [
                            'id_unit' => $u->id_unit,
                            'nomor_unit' => $u->nomor_unit,
                            'kode_unit' => $u->kode_unit,
                            'nama_unit' => $u->nama_unit,
                            'detail_spesifikasi' => $u->detail_spesifikasi,
                            'kondisi' => $u->kondisi,
                            'status' => $u->status,
                        ];
                    }),
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Produk tidak ditemukan'
            ], 404);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $p = Produk::findOrFail($id);

            $validated = $request->validate([
                'nama_produk' => 'sometimes|required|string|max:150',
                'id_kategori' => 'sometimes|nullable|integer',
                'kualitas' => 'sometimes|nullable|string|max:60',
                'harga_sewa' => 'sometimes|required|numeric|min:0',
                'status' => 'sometimes|required|string|in:tersedia,habis,disewa,maintenance',
                'foto_produk' => 'nullable',
                'hapus_foto' => 'nullable',
            ]);

            if ($request->hasFile('foto_produk') || $request->has('foto_produk') || $request->has('hapus_foto')) {
                $validated['foto_produk'] = $this->handleFotoUpload($request, $p);
            }

            $p->update($validated);
            $p->syncStokFromUnits();

            return response()->json([
                'status' => 'success',
                'message' => 'Data produk berhasil diperbarui',
                'data' => [
                    'id_produk' => $p->id_produk,
                    'kode_produk' => $p->kode_produk,
                    'nama_produk' => $p->nama_produk,
                    'kategori' => $p->kategori ? $p->kategori->nama_kategori : '-',
                    'kualitas' => $p->kualitas,
                    'harga_sewa' => (float)$p->harga_sewa,
                    'harga_formatted' => 'Rp ' . number_format($p->harga_sewa, 0, ',', '.'),
                    'stok_total' => $p->stok_total,
                    'stok_siap' => $p->stok_siap,
                    'status' => $p->status,
                    'foto_url' => $p->foto_url,
                    'foto_produk' => $p->foto_produk,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function getAllUnits(Request $request)
    {
        try {
            $query = UnitProduk::with(['produk.kategori']);

            if ($request->filled('id_produk')) {
                $query->where('id_produk', $request->id_produk);
            }

            if ($request->filled('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->filled('kondisi') && $request->kondisi !== 'all') {
                $query->where('kondisi', $request->kondisi);
            }

            if ($request->filled('search')) {
                $s = trim($request->search);
                $query->where(function ($q) use ($s) {
                    $q->where('kode_unit', 'like', "%{$s}%")
                      ->orWhere('nama_unit', 'like', "%{$s}%")
                      ->orWhere('detail_spesifikasi', 'like', "%{$s}%")
                      ->orWhereHas('produk', function ($qp) use ($s) {
                          $qp->where('nama_produk', 'like', "%{$s}%")
                             ->orWhere('kode_produk', 'like', "%{$s}%");
                      });
                });
            }

            $units = $query->orderBy('id_produk')->orderBy('nomor_unit')->get();

            return response()->json([
                'status' => 'success',
                'data' => $units,
                'total' => $units->count(),
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getUnits($id)
    {
        try {
            $p = Produk::with('units')->findOrFail($id);
            return response()->json([
                'status' => 'success',
                'data' => $p->units,
            ]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 404);
        }
    }

    public function storeUnit(Request $request, $id)
    {
        try {
            $p = Produk::findOrFail($id);
            $validated = $request->validate([
                'nomor_unit' => 'nullable|integer',
                'nama_unit' => 'nullable|string|max:60',
                'detail_spesifikasi' => 'nullable|string|max:150',
                'kondisi' => 'nullable|string|max:60',
                'status' => 'nullable|string|in:tersedia,dibooking,disewa,perawatan,rusak,hilang',
            ]);

            $nextNomor = $validated['nomor_unit'] ?? (($p->units()->max('nomor_unit') ?? 0) + 1);
            $unit = UnitProduk::create([
                'id_produk' => $p->id_produk,
                'nomor_unit' => $nextNomor,
                'kode_unit' => $p->kode_produk . '-U' . str_pad($nextNomor, 2, '0', STR_PAD_LEFT),
                'nama_unit' => $validated['nama_unit'] ?? "Unit {$nextNomor}",
                'detail_spesifikasi' => $validated['detail_spesifikasi'] ?? null,
                'kondisi' => $validated['kondisi'] ?? 'Baik',
                'status' => $validated['status'] ?? 'tersedia',
            ]);

            $p->syncStokFromUnits();

            return response()->json(['status' => 'success', 'data' => $unit], 201);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function updateUnit(Request $request, $unitId)
    {
        try {
            $unit = UnitProduk::with('produk')->findOrFail($unitId);
            $validated = $request->validate([
                'nama_unit' => 'nullable|string|max:60',
                'detail_spesifikasi' => 'nullable|string|max:150',
                'kondisi' => 'nullable|string|max:60',
                'status' => 'nullable|string|in:tersedia,dibooking,disewa,perawatan,rusak,hilang',
            ]);

            $unit->update($validated);
            if ($unit->produk) {
                $unit->produk->syncStokFromUnits();
            }

            return response()->json(['status' => 'success', 'data' => $unit]);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function destroyUnit($unitId)
    {
        try {
            $unit = UnitProduk::with('produk')->findOrFail($unitId);
            $produk = $unit->produk;
            $unit->delete();
            if ($produk) {
                $produk->syncStokFromUnits();
            }

            return response()->json(['status' => 'success', 'message' => 'Unit berhasil dihapus']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Helper untuk upload dan penyimpanan foto produk (file multipart atau base64)
     */
    private function handleFotoUpload(Request $request, ?Produk $produk = null)
    {
        // 1. File Upload (multipart/form-data)
        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $id = $produk ? $produk->id_produk : ((Produk::max('id_produk') ?? 0) + 1);
            $filename = 'prod_' . $id . '_' . time() . '.' . $ext;
            
            $publicUploadDir = public_path('uploads/produk');
            if (!file_exists($publicUploadDir)) {
                @mkdir($publicUploadDir, 0777, true);
            }
            $file->move($publicUploadDir, $filename);
            
            $rootUploadDir = base_path('../uploads/produk');
            if (!file_exists($rootUploadDir)) {
                @mkdir($rootUploadDir, 0777, true);
            }
            @copy($publicUploadDir . DIRECTORY_SEPARATOR . $filename, $rootUploadDir . DIRECTORY_SEPARATOR . $filename);
            
            return 'uploads/produk/' . $filename;
        }

        // 2. Base64 String Upload (JSON or Form field)
        if ($request->has('foto_produk') && is_string($request->foto_produk)) {
            $str = $request->foto_produk;
            if (preg_match('/^data:image\/(\w+);base64,/', $str, $matches)) {
                $ext = strtolower($matches[1]);
                if ($ext === 'jpeg') $ext = 'jpg';
                $base64Data = substr($str, strpos($str, ',') + 1);
                $decoded = base64_decode($base64Data);
                if ($decoded !== false) {
                    $id = $produk ? $produk->id_produk : ((Produk::max('id_produk') ?? 0) + 1);
                    $filename = 'prod_' . $id . '_' . time() . '.' . $ext;
                    $publicUploadDir = public_path('uploads/produk');
                    if (!file_exists($publicUploadDir)) {
                        @mkdir($publicUploadDir, 0777, true);
                    }
                    file_put_contents($publicUploadDir . DIRECTORY_SEPARATOR . $filename, $decoded);
                    
                    $rootUploadDir = base_path('../uploads/produk');
                    if (!file_exists($rootUploadDir)) {
                        @mkdir($rootUploadDir, 0777, true);
                    }
                    @copy($publicUploadDir . DIRECTORY_SEPARATOR . $filename, $rootUploadDir . DIRECTORY_SEPARATOR . $filename);
                    
                    return 'uploads/produk/' . $filename;
                }
            } elseif ($str === 'null' || $str === 'delete' || $str === 'hapus' || $str === '') {
                return null;
            } else {
                return $str;
            }
        }

        // 3. Permintaan eksplisit hapus foto
        if ($request->has('hapus_foto') && $request->hapus_foto) {
            return null;
        }

        return $produk ? $produk->foto_produk : null;
    }

    public function destroy($id)
    {
        try {
            $p = Produk::findOrFail($id);
            $nama = $p->nama_produk;
            $p->delete();

            return response()->json([
                'status' => 'success',
                'message' => "Produk {$nama} berhasil dihapus"
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gagal menghapus produk: ' . $e->getMessage()
            ], 500);
        }
    }
}
