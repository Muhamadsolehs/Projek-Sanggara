<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\UnitProduk;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FileUploadSecurityTest extends TestCase
{
    private User $admin;
    private Kategori $kategori;
    private Produk $produk;
    private string $tempPublicPath;
    private string $originalPublicPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->originalPublicPath = base_path('public');
        $this->tempPublicPath = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'sanggara_upload_test_' . uniqid();
        @mkdir($this->tempPublicPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'produk', 0755, true);
        app()->usePublicPath($this->tempPublicPath);

        $this->createSchemaAndFixtures();
    }

    protected function tearDown(): void
    {
        app()->usePublicPath($this->originalPublicPath);
        $this->deleteDirectory($this->tempPublicPath);
        parent::tearDown();
    }

    public function test_upload_valid_jpg_and_png_succeed_with_safe_uuid_filenames_and_no_overwrite(): void
    {
        $this->actingAs($this->admin);

        // 1. Upload JPG valid
        $jpg = UploadedFile::fake()->image('busana_adat.jpg', 120, 120);
        $resJpg = $this->post('/api/produk', [
            'nama_produk' => 'Kebaya JPG Valid',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 150000,
            'foto_produk' => $jpg,
        ], ['Accept' => 'application/json']);

        $resJpg->assertStatus(201);
        $jpgPath = $resJpg->json('data.foto_produk');
        $this->assertMatchesRegularExpression('/^uploads\/produk\/prod_\d+_[0-9a-f-]{36}\.jpg$/', $jpgPath);
        $this->assertFileExists($this->tempPublicPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $jpgPath));
        $this->assertSame('/' . $jpgPath, $resJpg->json('data.foto_url'));

        // 2. Upload PNG valid (dan cek anti-overwrite jika 2 upload beruntun pada produk sama)
        $png1 = UploadedFile::fake()->image('gaun.png', 100, 100);
        $resPng1 = $this->post('/api/produk/' . $this->produk->id_produk, [
            'nama_produk' => 'Produk Update PNG 1',
            'foto_produk' => $png1,
        ], ['Accept' => 'application/json']);
        $resPng1->assertStatus(200);
        $pngPath1 = $resPng1->json('data.foto_produk');
        $this->assertMatchesRegularExpression('/^uploads\/produk\/prod_\d+_[0-9a-f-]{36}\.png$/', $pngPath1);

        $png2 = UploadedFile::fake()->image('gaun.png', 100, 100);
        $resPng2 = $this->post('/api/produk/' . $this->produk->id_produk, [
            'nama_produk' => 'Produk Update PNG 2',
            'foto_produk' => $png2,
        ], ['Accept' => 'application/json']);
        $resPng2->assertStatus(200);
        $pngPath2 = $resPng2->json('data.foto_produk');

        $this->assertNotSame($pngPath1, $pngPath2);
        $this->assertFileExists($this->tempPublicPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $pngPath1));
        $this->assertFileExists($this->tempPublicPath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $pngPath2));
    }

    public function test_upload_special_character_filename_is_renamed_safely_while_path_traversal_is_rejected(): void
    {
        $this->actingAs($this->admin);

        // Gambar valid dengan karakter khusus pada nama file asli disimpan dengan nama UUID bersih
        $specialJpg = UploadedFile::fake()->image('kebaya #1 (adat) & spesial!.jpg', 80, 80);
        $res = $this->post('/api/produk', [
            'nama_produk' => 'Kebaya Karakter Khusus',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 120000,
            'foto_produk' => $specialJpg,
        ], ['Accept' => 'application/json']);

        $res->assertStatus(201);
        $storedPath = $res->json('data.foto_produk');
        $this->assertMatchesRegularExpression('/^uploads\/produk\/prod_\d+_[0-9a-f-]{36}\.jpg$/', $storedPath);
        $this->assertStringNotContainsString('#', $storedPath);
        $this->assertStringNotContainsString('&', $storedPath);
        $this->assertStringNotContainsString(' ', $storedPath);

        // Nama file mengandung pola traversal '..' ditolak 422
        $dotDotFile = UploadedFile::fake()->image('..evil..jpg', 60, 60);
        $this->post('/api/produk', [
            'nama_produk' => 'DotDot Blocked',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 120000,
            'foto_produk' => $dotDotFile,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // Jika runtime multipart menormalkan separator direktori, file tetap tidak pernah bisa keluar dari uploads/produk/
        $traversal = UploadedFile::fake()->image('..\\..\\evil.jpg', 60, 60);
        $travRes = $this->post('/api/produk', [
            'nama_produk' => 'Traversal Safe Rename',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 120000,
            'foto_produk' => $traversal,
        ], ['Accept' => 'application/json']);
        $travRes->assertStatus(201);
        $this->assertMatchesRegularExpression('/^uploads\/produk\/prod_\d+_[0-9a-f-]{36}\.jpg$/', $travRes->json('data.foto_produk'));
    }

    public function test_upload_pdf_is_rejected_because_only_product_images_are_allowed(): void
    {
        $this->actingAs($this->admin);

        $pdf = UploadedFile::fake()->createWithContent(
            'dokumen.pdf',
            "%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\n%%EOF"
        );

        $this->post('/api/produk', [
            'nama_produk' => 'Tolak PDF',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $pdf,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->assertEmpty($this->listUploadedFiles());
    }

    public function test_dangerous_and_malformed_uploads_are_all_rejected_without_saving_files(): void
    {
        $this->actingAs($this->admin);

        // Buat payload gambar JPG valid untuk menguji ekstensi ganda & polyglot
        $validJpgTemp = UploadedFile::fake()->image('real.jpg', 50, 50);
        $validJpgBytes = file_get_contents($validJpgTemp->getRealPath());

        // 1. File PHP murni (tanpa mengeksekusi isinya, hanya teks tidak berbahaya)
        $phpFile = UploadedFile::fake()->createWithContent('shell.php', '<?php /* benign upload test marker */');
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak PHP',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $phpFile,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // 2. Ekstensi ganda (.jpg.php dan .php.jpg walaupun membawa byte JPEG valid)
        $doubleExt1 = UploadedFile::fake()->createWithContent('foto.jpg.php', $validJpgBytes);
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Double Ext 1',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $doubleExt1,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $doubleExt2 = UploadedFile::fake()->createWithContent('foto.php.jpg', $validJpgBytes);
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Double Ext 2',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $doubleExt2,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // 3. MIME palsu (berkas berekstensi .jpg namun isinya teks PHP/HTML, serta header JPEG + payload PHP)
        $fakeMime = UploadedFile::fake()->createWithContent('fake.jpg', '<?php /* spoofed mime */');
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak MIME Palsu',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $fakeMime,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $polyglot = UploadedFile::fake()->createWithContent('poly.jpg', $validJpgBytes . '<?php /* embedded */');
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Polyglot',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $polyglot,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // 4. SVG / HTML berbahaya (multipart & base64)
        $svg = UploadedFile::fake()->createWithContent('xss.svg', '<svg xmlns="http://www.w3.org/2000/svg"><script>/* xss */</script></svg>');
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak SVG',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $svg,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $this->postJson('/api/produk', [
            'nama_produk' => 'Tolak Base64 SVG',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => 'data:image/svg+xml;base64,' . base64_encode('<svg><script>1</script></svg>'),
        ])->assertStatus(422);

        // 5. File berukuran melebihi batas (> 2 MB)
        $oversize = UploadedFile::fake()->createWithContent(
            'oversize.jpg',
            substr($validJpgBytes, 0, 100) . str_repeat('A', 2200000)
        );
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Oversize',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $oversize,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // 6. File kosong (0 byte) dan file rusak/korup
        $emptyFile = UploadedFile::fake()->create('kosong.jpg', 0, 'image/jpeg');
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Kosong',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $emptyFile,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        $corruptPng = UploadedFile::fake()->createWithContent('rusak.png', "\x89PNG\r\n\x1a\nCORRUPT_BYTES_ONLY");
        $this->post('/api/produk', [
            'nama_produk' => 'Tolak Rusak',
            'id_kategori' => $this->kategori->id_kategori,
            'harga_sewa' => 100000,
            'foto_produk' => $corruptPng,
        ], ['Accept' => 'application/json'])->assertStatus(422);

        // Pastikan tidak ada satupun file berbahaya yang tersimpan di folder upload
        $this->assertEmpty($this->listUploadedFiles());
    }

    public function test_upload_directories_have_script_execution_protection_htaccess(): void
    {
        $publicHtaccess = base_path('public/uploads/.htaccess');
        $rootHtaccess = base_path('../uploads/.htaccess');

        $this->assertFileExists($publicHtaccess);
        $this->assertFileExists($rootHtaccess);

        $content = file_get_contents($publicHtaccess);
        $this->assertStringContainsString('php_flag engine off', $content);
        $this->assertStringContainsString('Options -Indexes -ExecCGI', $content);
        $this->assertStringContainsString('Require all denied', $content);
    }

    private function listUploadedFiles(): array
    {
        $dir = $this->tempPublicPath . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'produk';
        if (!is_dir($dir)) {
            return [];
        }
        return array_values(array_diff(scandir($dir) ?: [], ['.', '..']));
    }

    private function deleteDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }
        $items = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($items as $item) {
            $item->isDir() ? @rmdir($item->getRealPath()) : @unlink($item->getRealPath());
        }
        @rmdir($dir);
    }

    private function createSchemaAndFixtures(): void
    {
        Schema::dropAllTables();

        Schema::create('users', function (Blueprint $table) {
            $table->increments('id_user');
            $table->string('nama_lengkap');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('kasir');
            $table->string('no_telepon')->nullable();
            $table->string('foto_profil')->nullable();
            $table->string('status')->default('aktif');
            $table->timestamp('last_login')->nullable();
            $table->timestamps();
        });

        Schema::create('kategori', function (Blueprint $table) {
            $table->increments('id_kategori');
            $table->string('nama_kategori');
            $table->string('slug')->nullable();
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });

        Schema::create('produk', function (Blueprint $table) {
            $table->increments('id_produk');
            $table->string('kode_produk')->nullable();
            $table->unsignedInteger('id_kategori')->nullable();
            $table->string('nama_produk');
            $table->string('kualitas')->nullable();
            $table->decimal('harga_sewa', 12, 2)->default(0);
            $table->decimal('denda_per_hari', 12, 2)->default(0);
            $table->integer('stok_total')->default(0);
            $table->integer('stok_siap')->default(0);
            $table->integer('stok_disewa')->default(0);
            $table->integer('stok_cuci')->default(0);
            $table->integer('stok_rusak')->default(0);
            $table->string('foto_produk')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });

        Schema::create('unit_produk', function (Blueprint $table) {
            $table->increments('id_unit');
            $table->unsignedInteger('id_produk');
            $table->integer('nomor_unit')->default(1);
            $table->string('kode_unit')->nullable();
            $table->string('nama_unit');
            $table->string('detail_spesifikasi')->nullable();
            $table->string('kondisi')->default('Baik');
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });

        $this->admin = User::create([
            'nama_lengkap' => 'Admin Upload Test',
            'email' => 'admin@upload.test',
            'password' => Hash::make('UploadAdmin!2026'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        $this->kategori = Kategori::create([
            'nama_kategori' => 'Kebaya',
            'slug' => 'kebaya',
        ]);

        $this->produk = Produk::create([
            'kode_produk' => 'UPL-001',
            'id_kategori' => $this->kategori->id_kategori,
            'nama_produk' => 'Kebaya Uji Upload',
            'harga_sewa' => 150000,
            'stok_total' => 1,
            'stok_siap' => 1,
            'status' => 'tersedia',
        ]);

        UnitProduk::create([
            'id_produk' => $this->produk->id_produk,
            'nomor_unit' => 1,
            'kode_unit' => 'UPL-001-U1',
            'nama_unit' => 'Unit 1',
            'kondisi' => 'Baik',
            'status' => 'tersedia',
        ]);
    }
}
