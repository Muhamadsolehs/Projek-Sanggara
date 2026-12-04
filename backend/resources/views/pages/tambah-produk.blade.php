<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Tambah Barang - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/tambah-produk.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
</head>
<body>
  <div class="modal-page-layout">
    <!-- Top Bar -->
    <header class="modal-header-bar">
      <div class="modal-header-left">
        <a href="{{ url('/kelola-produk') }}" class="btn-close-modal" aria-label="Tutup">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </a>
        <h1 class="modal-header-title">Tambah Barang</h1>
      </div>

      <div class="modal-header-logo">sanggara.</div>
    </header>

    <!-- Modal Form Body -->
    <main class="modal-body-container">
      <div class="form-modal-card">
        <form class="form-stack" id="formTambahProduk" onsubmit="submitTambahProduk(event)">
          <!-- Foto Produk Upload -->
          <div class="form-group">
            <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px; display: block;">Foto Produk</label>
            <div style="display: flex; gap: 14px; align-items: center; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px; padding: 12px 14px;">
              <div style="width: 58px; height: 58px; border-radius: 8px; background: #ffffff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <img id="tambahFotoPreview" src="{{ asset('image/logo.png') }}" alt="Preview Foto" style="width: 100%; height: 100%; object-fit: contain;">
              </div>
              <div style="flex: 1; min-width: 0;">
                <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 4px;">
                  <label for="tambahFotoInput" class="btn" style="background: #e6faf2; color: #00b87c; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    <span>Pilih Foto Produk</span>
                  </label>
                  <button type="button" id="btnHapusFotoTambah" onclick="resetFotoTambahAction()" style="display: none; background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; font-size: 12px; font-weight: 600; padding: 6px 10px; border-radius: 6px; cursor: pointer;">
                    Hapus
                  </button>
                </div>
                <input type="file" id="tambahFotoInput" accept="image/png, image/jpeg, image/jpg, image/webp" style="display: none;" onchange="handleFotoTambahChange(event)">
                <div id="tambahFotoInfo" style="font-size: 11.5px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Format: PNG, JPG, JPEG, atau WebP (Maks. 2MB)</div>
              </div>
            </div>
          </div>

          <!-- Nama Barang -->
          <div class="form-group">
            <div class="form-field-header">
              <label class="form-field-label" for="inputNamaBarang">Nama Barang<span class="required-asterisk">*</span></label>
              <span class="field-counter" id="namaCounter">0/150</span>
            </div>
            <input type="text" id="inputNamaBarang" class="form-control-input" placeholder="Masukkan nama busana / kostum / aksesoris" required oninput="updateCounter(this, 'namaCounter', 150)">
          </div>

          <!-- Kategori -->
          <div class="form-group">
            <div class="form-field-header">
              <label class="form-field-label" for="inputKategoriBarang">Kategori<span class="required-asterisk">*</span></label>
            </div>
            <select class="form-control-select" id="inputKategoriBarang" required>
              <option value="">Pilih Kategori</option>
              <option value="1">Kostum Tari</option>
              <option value="2">Baju Pengantin Adat</option>
              <option value="3">Kebaya & Wisuda</option>
              <option value="4">Aksesoris & Perhiasan</option>
            </select>
          </div>

          <!-- Kualitas -->
          <div class="form-group">
            <div class="form-field-header">
              <label class="form-field-label" for="inputKualitasBarang">Kualitas / Grade</label>
            </div>
            <select class="form-control-select" id="inputKualitasBarang">
              <option value="Grade A (Sutra)">Grade A (Sutra)</option>
              <option value="Grade A (Lengkap)">Grade A (Lengkap)</option>
              <option value="Grade B (Standar)">Grade B (Standar)</option>
              <option value="Premium Eksklusif">Premium Eksklusif</option>
              <option value="Kuningan Tebal">Kuningan Tebal</option>
            </select>
          </div>

          <!-- Harga Sewa & Status Awal -->
          <div class="form-grid-2cols">
            <div class="form-group">
              <label class="form-field-label" for="inputHargaSewaBarang">Harga Sewa / Hari (Rp)<span class="required-asterisk">*</span></label>
              <input type="number" id="inputHargaSewaBarang" class="form-control-input" placeholder="Contoh: 150000" min="0" step="5000" required>
            </div>
            <div class="form-group">
              <label class="form-field-label" for="inputStatusBarang">Status Awal</label>
              <select class="form-control-select" id="inputStatusBarang">
                <option value="tersedia" selected>Tersedia (Siap Sewa)</option>
                <option value="maintenance">Maintenance / Perbaikan</option>
              </select>
            </div>
          </div>

          <!-- Deskripsi Produk -->
          <div class="form-group">
            <label class="form-field-label" for="inputDeskripsiBarang">Deskripsi / Catatan Barang</label>
            <textarea id="inputDeskripsiBarang" class="form-control-input" style="height: auto; min-height: 72px; padding: 10px; resize: vertical;" placeholder="Deskripsi kelengkapan busana, warna, ukuran..."></textarea>
          </div>

          <!-- Actions -->
          <div class="form-footer-actions">
            <a href="{{ url('/kelola-produk') }}" class="btn btn-text">Batal</a>
            <button type="submit" id="btnSubmitProduk" class="btn btn-primary" style="padding: 9px 26px;">Simpan ke Database</button>
          </div>
        </form>
      </div>
    </main>
  </div>

  <script>
    let selectedFotoTambahFile = null;

    function handleFotoTambahChange(e) {
      const file = e.target.files && e.target.files[0];
      if (!file) return;

      if (!file.type.startsWith('image/')) {
        SanggaraModal.alert('File yang dipilih harus berupa gambar (PNG, JPG, JPEG, WebP)', { type: 'warning', title: 'Format Tidak Sesuai' });
        return;
      }
      if (file.size > 2 * 1024 * 1024) {
        SanggaraModal.alert('Ukuran gambar terlalu besar (Maksimal 2MB)', { type: 'warning', title: 'Ukuran Terlalu Besar' });
        return;
      }

      selectedFotoTambahFile = file;
      const preview = document.getElementById('tambahFotoPreview');
      preview.src = URL.createObjectURL(file);
      preview.style.objectFit = 'cover';

      document.getElementById('tambahFotoInfo').textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
      document.getElementById('btnHapusFotoTambah').style.display = 'inline-block';
    }

    function resetFotoTambahAction() {
      selectedFotoTambahFile = null;
      document.getElementById('tambahFotoInput').value = '';
      const preview = document.getElementById('tambahFotoPreview');
      preview.src = '../image/logo.png';
      preview.style.objectFit = 'contain';
      document.getElementById('tambahFotoInfo').textContent = 'Format: PNG, JPG, JPEG, atau WebP (Maks. 2MB)';
      document.getElementById('btnHapusFotoTambah').style.display = 'none';
    }

    function updateCounter(input, counterId, max) {
      const counter = document.getElementById(counterId);
      if (counter) counter.textContent = `${input.value.length}/${max}`;
    }

    // Muat kategori aktual dari database
    async function loadKategoriOptions() {
      try {
        const select = document.getElementById('inputKategoriBarang');
        if (!select) return;
        const res = await SanggaraAPI.getKategori();
        if (res.status === 'success' && res.data && res.data.length > 0) {
          select.innerHTML = '<option value="">Pilih Kategori</option>' + res.data.map(k => `
            <option value="${Number(k.id_kategori)}">${escapeHtml(k.nama_kategori)}</option>
          `).join('');
        }
      } catch (e) {
        console.warn('Gagal memuat kategori dari API, menggunakan opsi default');
      }
    }

    async function submitTambahProduk(e) {
      e.preventDefault();
      const btn = document.getElementById('btnSubmitProduk');

      const nama = document.getElementById('inputNamaBarang').value.trim();
      const idKat = parseInt(document.getElementById('inputKategoriBarang').value) || null;
      const kualitas = document.getElementById('inputKualitasBarang').value;
      const harga = parseFloat(document.getElementById('inputHargaSewaBarang').value) || 0;
      let status = document.getElementById('inputStatusBarang').value || 'tersedia';
      const deskripsi = document.getElementById('inputDeskripsiBarang').value.trim();

      if (!nama) {
        SanggaraModal.alert('Silakan masukkan nama barang terlebih dahulu', { type: 'warning', title: 'Data Belum Lengkap' });
        return;
      }
      if (!idKat) {
        SanggaraModal.alert('Silakan pilih kategori barang', { type: 'warning', title: 'Pilih Kategori' });
        return;
      }

      const formData = new FormData();
      formData.append('nama_produk', nama);
      formData.append('id_kategori', idKat);
      formData.append('kualitas', kualitas);
      formData.append('stok_total', 1);
      formData.append('stok_siap', status === 'tersedia' ? 1 : 0);
      formData.append('stok_disewa', 0);
      formData.append('harga_sewa', harga);
      formData.append('status', status);
      if (deskripsi) formData.append('deskripsi', deskripsi);

      if (selectedFotoTambahFile) {
        formData.append('foto_produk', selectedFotoTambahFile);
      }

      try {
        if (btn) {
          btn.disabled = true;
          btn.textContent = 'Menyimpan...';
        }

        const res = await SanggaraAPI.tambahProduk(formData);
        await SanggaraModal.alert(res.message || 'Produk baru berhasil disimpan ke database!', {
          type: 'success',
          title: 'Berhasil Ditambahkan',
          buttonText: 'Lihat Daftar Produk'
        });
        window.location.href = 'kelola-produk.html';
      } catch (err) {
        console.error('Gagal menyimpan produk:', err);
        SanggaraModal.alert('Gagal menambahkan produk ke database: ' + err.message, {
          type: 'danger',
          title: 'Gagal Menyimpan'
        });
      } finally {
        if (btn) {
          btn.disabled = false;
          btn.textContent = 'Simpan ke Database';
        }
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadKategoriOptions();
    });
  </script>
</body>
</html>