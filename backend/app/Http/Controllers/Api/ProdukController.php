<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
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
                    'deskripsi' => $p->deskripsi,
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
            $rules = [
                'kode_produk' => 'nullable|string|max:40',
                'nama_produk' => 'required|string|max:150',
                'id_kategori' => 'nullable|integer',
                'kategori' => 'nullable|string|max:100',
                'kualitas' => 'nullable|string|max:60',
                'harga_sewa' => 'required|numeric|min:0',
                'denda_per_hari' => 'nullable|numeric|min:0',
                'stok_total' => 'nullable|integer|min:0',
                'stok_siap' => 'nullable|integer|min:0',
                'status' => 'nullable|string|in:tersedia,habis,disewa,maintenance',
                'deskripsi' => 'nullable|string|max:2000',
            ];
            if ($request->hasFile('foto_produk')) {
                $rules['foto_produk'] = 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:2048';
            }
            $validated = $request->validate($rules);

            // Auto-resolve id_kategori jika dikirim nama atau slug
            if (empty($validated['id_kategori']) && !empty($validated['kategori'])) {
                $kat = \App\Models\Kategori::where('nama_kategori', 'like', "%{$validated['kategori']}%")
                    ->orWhere('slug', 'like', "%{$validated['kategori']}%")
                    ->first();
                if ($kat) {
                    $validated['id_kategori'] = $kat->id_kategori;
                }
            }
            unset($validated['kategori']);
            if (empty($validated['id_kategori'])) {
                $firstKat = \App\Models\Kategori::first();
                $validated['id_kategori'] = $firstKat ? $firstKat->id_kategori : 1;
            }

            // Auto-generate kode_produk jika kosong
            if (empty($validated['kode_produk'])) {
                $nextId = (Produk::max('id_produk') ?? 0) + 1;
                $validated['kode_produk'] = 'PRD-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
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
        } catch (ValidationException $ve) {
            throw $ve;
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
                    'deskripsi' => $p->deskripsi,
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

            $rules = [
                'nama_produk' => 'sometimes|required|string|max:150',
                'id_kategori' => 'sometimes|nullable|integer',
                'kualitas' => 'sometimes|nullable|string|max:60',
                'harga_sewa' => 'sometimes|required|numeric|min:0',
                'denda_per_hari' => 'sometimes|nullable|numeric|min:0',
                'deskripsi' => 'sometimes|nullable|string|max:2000',
                'status' => 'sometimes|required|string|in:tersedia,habis,disewa,maintenance',
                'foto_produk' => $request->hasFile('foto_produk')
                    ? 'required|file|image|mimes:jpg,jpeg,png,webp|mimetypes:image/jpeg,image/png,image/webp|max:2048'
                    : 'nullable',
                'hapus_foto' => 'nullable',
            ];
            $validated = $request->validate($rules);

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
                    'deskripsi' => $p->deskripsi,
                    'harga_sewa' => (float)$p->harga_sewa,
                    'harga_formatted' => 'Rp ' . number_format($p->harga_sewa, 0, ',', '.'),
                    'stok_total' => $p->stok_total,
                    'stok_siap' => $p->stok_siap,
                    'status' => $p->status,
                    'foto_url' => $p->foto_url,
                    'foto_produk' => $p->foto_produk,
                ]
            ]);
        } catch (ValidationException $ve) {
            throw $ve;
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
                'nomor_unit' => 'nullable|integer|min:1|max:9999',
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
        } catch (ValidationException $ve) {
            throw $ve;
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
        } catch (ValidationException $ve) {
            throw $ve;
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

    private const ALLOWED_IMAGE_MIME_TO_EXT = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    private const MAX_IMAGE_BYTES = 2097152; // 2 MB

    /**
     * Helper untuk upload dan penyimpanan foto produk secara aman (file multipart atau base64).
     */
    private function handleFotoUpload(Request $request, ?Produk $produk = null): ?string
    {
        // 1. File Upload (multipart/form-data)
        if ($request->hasFile('foto_produk')) {
            $file = $request->file('foto_produk');
            if (!$file || !$file->isValid()) {
                throw ValidationException::withMessages([
                    'foto_produk' => ['Berkas foto produk tidak valid atau gagal diunggah.'],
                ]);
            }

            $originalName = (string)$file->getClientOriginalName();
            if ($originalName === '' || str_contains($originalName, "\0") || str_contains($originalName, '..') || str_contains($originalName, '/') || str_contains($originalName, '\\')) {
                throw ValidationException::withMessages([
                    'foto_produk' => ['Nama berkas foto mengandung karakter jalur yang tidak diizinkan.'],
                ]);
            }

            // Tolak nama berkas dengan ekstensi skrip/eksekutabel ganda (mis. shell.php.jpg, evil.jpg.php, file.svg.png)
            if (preg_match('/\.(php\d*|phtml|phar|cgi|pl|py|rb|sh|bat|cmd|exe|dll|js|mjs|html?|xhtml|svg|svgz|asp|aspx|jsp)\b/i', $originalName)) {
                throw ValidationException::withMessages([
                    'foto_produk' => ['Nama atau ekstensi berkas tidak diizinkan demi keamanan.'],
                ]);
            }

            $clientExt = strtolower((string)$file->getClientOriginalExtension());
            if (!in_array($clientExt, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                throw ValidationException::withMessages([
                    'foto_produk' => ['Format foto harus JPG, JPEG, PNG, atau WebP.'],
                ]);
            }

            $realPath = $file->getRealPath();
            $rawBytes = ($realPath && is_readable($realPath)) ? @file_get_contents($realPath) : false;
            if (!is_string($rawBytes)) {
                throw ValidationException::withMessages([
                    'foto_produk' => ['Berkas foto tidak dapat dibaca.'],
                ]);
            }

            return $this->validateAndStoreImageBytes($rawBytes, $produk);
        }

        // 2. Base64 String Upload atau path/perintah hapus eksisting
        if ($request->has('foto_produk') && is_string($request->foto_produk)) {
            $str = trim($request->foto_produk);
            if ($str === '' || $str === 'null' || $str === 'delete' || $str === 'hapus') {
                return null;
            }

            if (preg_match('/^data:image\/(jpeg|jpg|png|webp);base64,/i', $str)) {
                $base64Data = substr($str, strpos($str, ',') + 1);
                $decoded = base64_decode($base64Data, true);
                if (!is_string($decoded)) {
                    throw ValidationException::withMessages([
                        'foto_produk' => ['Data gambar base64 rusak atau tidak valid.'],
                    ]);
                }

                return $this->validateAndStoreImageBytes($decoded, $produk);
            }

            // Hanya izinkan path relatif produk yang sudah valid di folder uploads/produk/
            if (preg_match('/^uploads\/produk\/[A-Za-z0-9_-]+\.(jpg|jpeg|png|webp)$/i', $str) && !str_contains($str, '..')) {
                return $str;
            }

            throw ValidationException::withMessages([
                'foto_produk' => ['Format foto produk tidak diizinkan. Gunakan JPG, PNG, atau WebP.'],
            ]);
        }

        // 3. Permintaan eksplisit hapus foto
        if ($request->boolean('hapus_foto')) {
            return null;
        }

        return $produk ? $produk->foto_produk : null;
    }

    /**
     * Memeriksa isi biner asli gambar (ukuran, magic bytes/finfo, dimensi gambar, anti-polyglot) lalu menyimpannya dengan nama UUID.
     */
    private function validateAndStoreImageBytes(string $rawBytes, ?Produk $produk = null): string
    {
        $byteLength = strlen($rawBytes);
        if ($byteLength === 0) {
            throw ValidationException::withMessages([
                'foto_produk' => ['Berkas foto kosong (0 byte).'],
            ]);
        }
        if ($byteLength > self::MAX_IMAGE_BYTES) {
            throw ValidationException::withMessages([
                'foto_produk' => ['Ukuran foto maksimal 2 MB.'],
            ]);
        }

        if (stripos($rawBytes, '<?php') !== false || stripos($rawBytes, '<?=') !== false || stripos($rawBytes, '<script') !== false || stripos($rawBytes, '<svg') !== false) {
            throw ValidationException::withMessages([
                'foto_produk' => ['Isi berkas mengandung kode skrip yang dilarang.'],
            ]);
        }

        $detectedMime = null;
        if (class_exists(\finfo::class)) {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detectedMime = strtolower((string)$finfo->buffer($rawBytes));
        }

        $imageInfo = @getimagesizefromstring($rawBytes);
        if (!is_array($imageInfo) || empty($imageInfo[0]) || empty($imageInfo[1]) || empty($imageInfo[2])) {
            throw ValidationException::withMessages([
                'foto_produk' => ['Berkas bukan gambar yang valid atau gambar dalam kondisi rusak.'],
            ]);
        }

        $infoMime = strtolower((string)image_type_to_mime_type($imageInfo[2]));
        if (!isset(self::ALLOWED_IMAGE_MIME_TO_EXT[$infoMime])) {
            throw ValidationException::withMessages([
                'foto_produk' => ['Hanya format gambar raster JPG, PNG, dan WebP yang diizinkan.'],
            ]);
        }

        if ($detectedMime !== null && $detectedMime !== $infoMime) {
            throw ValidationException::withMessages([
                'foto_produk' => ['MIME type isi berkas tidak cocok dengan struktur gambar yang valid.'],
            ]);
        }

        $safeExt = self::ALLOWED_IMAGE_MIME_TO_EXT[$infoMime];
        $id = $produk ? $produk->id_produk : ((Produk::max('id_produk') ?? 0) + 1);
        $filename = 'prod_' . $id . '_' . Str::uuid()->toString() . '.' . $safeExt;

        $publicUploadDir = public_path('uploads/produk');
        if (!is_dir($publicUploadDir)) {
            @mkdir($publicUploadDir, 0755, true);
        }

        $targetPath = $publicUploadDir . DIRECTORY_SEPARATOR . $filename;
        while (file_exists($targetPath)) {
            $filename = 'prod_' . $id . '_' . Str::uuid()->toString() . '.' . $safeExt;
            $targetPath = $publicUploadDir . DIRECTORY_SEPARATOR . $filename;
        }

        file_put_contents($targetPath, $rawBytes, LOCK_EX);

        // Mirror ke ../uploads/produk hanya saat public_path menunjuk direktori produksi normal
        if (realpath($publicUploadDir) === realpath(base_path('public/uploads/produk'))) {
            $rootUploadDir = base_path('../uploads/produk');
            if (!is_dir($rootUploadDir)) {
                @mkdir($rootUploadDir, 0755, true);
            }
            @copy($targetPath, $rootUploadDir . DIRECTORY_SEPARATOR . $filename);
        }

        return 'uploads/produk/' . $filename;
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
