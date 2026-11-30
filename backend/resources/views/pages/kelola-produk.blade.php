<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Produk - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/kelola-produk.css') }}">
  <script src="{{ asset('js/global.js') }}"></script>
  <script src="{{ asset('js/api.js') }}"></script>
  <script src="{{ asset('js/firebase-config.js') }}"></script>
  <script src="{{ asset('js/notifikasi.js') }}"></script>
</head>
<body>
  <div class="app-container">
    <!-- Sidebar -->
    <aside class="app-sidebar">
      <div class="sidebar-header">
        <a href="{{ url('/dashboard') }}" class="brand-logo">sanggara<span>.</span></a>
        <button class="btn-sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        <a href="{{ url('/dashboard') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg></span>
          <span class="nav-label">Dashboard</span>
        </a>

        <div class="nav-group">
          <div class="nav-item">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg></span>
            <span class="nav-label">Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist">
            <a href="{{ url('/laporan-pemasukan') }}" class="subnav-item">Laporan Pemasukan</a>
            <a href="{{ url('/laporan-pengeluaran') }}" class="subnav-item">Laporan Pengeluaran</a>
          </div>
        </div>

        <div class="nav-group">
          <div class="nav-item">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg></span>
            <span class="nav-label">Analisa Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist">
            <a href="{{ url('/analisa-pelanggan') }}" class="subnav-item">Analisa Pelanggan</a>
            <a href="{{ url('/analisa-keuangan') }}" class="subnav-item">Analisa Keuangan</a>
          </div>
        </div>

        <a href="{{ url('/kelola-produk') }}" class="nav-item active">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></span>
          <span class="nav-label">Kelola Produk</span>
        </a>

        <a href="{{ url('/kelola-unit') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg></span>
          <span class="nav-label">Kelola Unit</span>
        </a>

        <a href="{{ url('/kelola-pelanggan') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
          <span class="nav-label">Kelola Pelanggan</span>
        </a>

        <a href="{{ url('/kelola-kategori') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg></span>
          <span class="nav-label">Kelola Kategori</span>
        </a>

        <a href="{{ url('/booking-kalender') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg></span>
          <span class="nav-label">Booking</span>
        </a>

        <a href="{{ url('/kasir') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg></span>
          <span class="nav-label">Kasir</span>
        </a>
      </nav>
    </aside>

    <!-- Main Content -->
    <div class="app-main">
      <header class="app-header">
        <div class="header-left">
          <button class="btn-header-sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle Sidebar" title="Buka/Tutup Sidebar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
          <a href="{{ url('/dashboard') }}" class="header-brand-logo">sanggara<span>.</span></a>
        </div>

        <div class="header-actions">
          <button class="btn-icon-badge" aria-label="Notifications">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
            <span class="badge-dot"></span>
          </button>
          
          <div class="user-profile">
            <div class="user-avatar">AS</div>
            <div class="user-info">
              <span class="user-name">Amanah</span>
              <span class="user-role">Solusi</span>
            </div>
            <button class="btn-user-more" aria-label="User Options">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
            </button>
          </div>
        </div>
      </header>

      <main class="content-body">
        <div class="card" style="min-height: calc(100vh - 240px); margin-bottom: 24px;">
          <!-- Top Row -->
          <div class="page-title-row">
            <div class="title-with-icons">
              <h2 class="card-title" style="font-size: 22px;">Data Produk</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <div class="produk-actions">
              <button class="btn btn-blue">Template</button>
              <button class="btn btn-cyan">Import</button>
              <a href="{{ url('/tambah-produk') }}" class="btn btn-primary">Tambah</a>
            </div>
          </div>

          <!-- Toolbar Search & Filter -->
          <div class="page-toolbar">
            <div class="search-input-wrapper" style="width: 320px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchProdukInput" class="search-input" placeholder="Cari nama / kode produk...">
            </div>

            <div class="select-filter-wrapper">
              <div class="filter-badge-btn">Filter</div>
              <select id="filterKategoriSelect" class="filter-select">
                <option value="">Semua Kategori</option>
                <option value="1">Kostum Tari</option>
                <option value="2">Baju Pengantin Adat</option>
                <option value="3">Kebaya & Wisuda</option>
                <option value="4">Aksesoris</option>
              </select>
            </div>
          </div>

          <!-- Table Header -->
          <div class="table-responsive">
            <table class="data-table produk-table">
              <thead>
                <tr>
                  <th style="width: 50px;">NO</th>
                  <th>NAMA BARANG</th>
                  <th>KATEGORI</th>
                  <th>KUALITAS</th>
                  <th>FOTO</th>
                  <th>HARGA SEWA</th>
                  <th>UNIT & STOK</th>
                  <th>STATUS</th>
                  <th style="text-align: center; width: 140px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="produkTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getProduk() -->
              </tbody>
            </table>
          </div>

          <!-- Empty State (Image 7) -->
          <div class="empty-state" id="produkEmptyState" style="display: none;">
            <div class="empty-state-icon">
              <svg class="empty-state-svg" viewBox="0 0 80 80" fill="none">
                <rect x="15" y="10" width="50" height="60" rx="12" fill="#E6FAF2" stroke="#80DCBA" stroke-width="2.5"/>
                <line x1="26" y1="26" x2="54" y2="26" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <line x1="26" y1="36" x2="54" y2="36" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <line x1="26" y1="46" x2="44" y2="46" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <circle cx="56" cy="56" r="14" fill="#00B87C" stroke="#fff" stroke-width="2.5"/>
                <path d="M52 52L60 60M60 52A4 4 0 1 1 52 60" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <h4 class="empty-state-title">Data tidak tersedia</h4>
            <p class="empty-state-desc">Belum ada data yang dapat ditampilkan di halaman ini</p>
          </div>
        </div>
      </main>

      <!-- App Footer -->
      <footer class="app-footer">
        <div class="footer-left">
          <span>&copy; 2026 <strong>Sanggar Bunda Febri (SBF)</strong> &bull; Sanggara Management System</span>
        </div>
        <div class="footer-right">
          <span>Powered by <strong>Pratama Solusi Teknologi</strong></span>
        </div>
      </footer>
    </div>
  </div>

  <!-- Modal 1: Lihat Detail Produk -->
  <div class="modal-overlay" id="detailProdukModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Produk</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailProdukModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="display: flex; gap: 18px; align-items: center; margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
          <div style="width: 72px; height: 72px; border-radius: 10px; background: #f8fafc; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
            <img id="detailFoto" src="{{ asset('image/logo.png') }}" alt="Produk" style="width: 48px; height: 48px; object-fit: contain;">
          </div>
          <div>
            <span class="badge badge-info" id="detailKategoriBadge" style="font-size: 11px; margin-bottom: 4px;">Kategori</span>
            <h4 id="detailNamaProduk" style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 2px 0;">Nama Barang</h4>
            <span id="detailKodeProduk" style="font-size: 12px; color: #64748b; font-weight: 500;">Kode: -</span>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">Kualitas Busana</span>
          <span class="detail-value" id="detailKualitas">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Tarif Sewa / Hari</span>
          <span class="detail-value" id="detailHargaSewa" style="color: #00b87c; font-size: 14px;">Rp 0</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Denda Keterlambatan</span>
          <span class="detail-value" id="detailDenda">Rp 0 / hari</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Status Produk</span>
          <span class="detail-value" id="detailStatusBadge">TERSEDIA</span>
        </div>

        <!-- Daftar Unit Barang -->
        <div style="margin-top: 14px; padding-top: 14px; border-top: 1px solid #e2e8f0;">
          <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
            <span style="font-size: 13px; font-weight: 700; color: #1e293b;">Daftar Unit Barang</span>
            <span id="detailUnitSummary" style="font-size: 11.5px; color: #059669; font-weight: 600;">-</span>
          </div>
          <div id="detailUnitsList" style="display: flex; flex-direction: column; gap: 6px; max-height: 180px; overflow-y: auto;">
            <!-- Rendered dynamically -->
          </div>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('detailProdukModal')">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetail" style="padding: 8px 20px;">Edit Produk</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Edit Produk -->
  <div class="modal-overlay" id="editProdukModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Produk</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editProdukModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditProduk" onsubmit="submitEditProduk(event)">
        <input type="hidden" id="editProdukId">
        <div class="modal-card-body" style="display: flex; flex-direction: column; gap: 14px;">
          <!-- Foto Produk Upload & Preview Section -->
          <div class="form-group">
            <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 8px; display: block;">Foto Produk</label>
            <div style="display: flex; gap: 14px; align-items: center; background: #f8fafc; border: 1.5px dashed #cbd5e1; border-radius: 10px; padding: 12px 14px;">
              <div style="width: 58px; height: 58px; border-radius: 8px; background: #ffffff; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                <img id="editFotoPreview" src="{{ asset('image/logo.png') }}" alt="Preview Foto" style="width: 100%; height: 100%; object-fit: contain;">
              </div>
              <div style="flex: 1; min-width: 0;">
                <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 4px;">
                  <label for="editFotoInput" class="btn" style="background: #e6faf2; color: #00b87c; border: 1px solid #a7f3d0; font-size: 12px; font-weight: 600; padding: 6px 12px; border-radius: 6px; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; margin: 0;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="17 8 12 3 7 8"></polyline><line x1="12" y1="3" x2="12" y2="15"></line></svg>
                    <span>Pilih / Ganti Foto</span>
                  </label>
                  <button type="button" id="btnHapusFoto" onclick="hapusFotoEditAction()" style="display: none; background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; font-size: 12px; font-weight: 600; padding: 6px 10px; border-radius: 6px; cursor: pointer;">
                    Hapus Foto
                  </button>
                </div>
                <input type="file" id="editFotoInput" accept="image/png, image/jpeg, image/jpg, image/webp" style="display: none;" onchange="handleFotoProdukChange(event)">
                <div id="editFotoInfo" style="font-size: 11.5px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">Format: PNG, JPG, JPEG, atau WebP (Maks. 2MB)</div>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155;">Nama Barang <span style="color:#ef4444;">*</span></label>
            <input type="text" id="editNamaBarang" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;" required>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155;">Kategori</label>
              <select id="editKategoriSelect" class="form-control-select" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                <option value="1">Kostum Tari</option>
                <option value="2">Baju Pengantin Adat</option>
                <option value="3">Kebaya & Wisuda</option>
                <option value="4">Aksesoris</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155;">Kualitas</label>
              <input type="text" id="editKualitasInput" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;" placeholder="Grade A">
            </div>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155;">Harga Sewa (Rp) <span style="color:#ef4444;">*</span></label>
              <input type="number" id="editHargaSewaInput" min="0" step="1000" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;" required>
            </div>
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155;">Status Produk</label>
              <select id="editStatusSelect" class="form-control-select" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13.5px;">
                <option value="tersedia">Tersedia</option>
                <option value="habis">Sedang Disewa</option>
                <option value="maintenance">Maintenance</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('editProdukModal')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitEditProduk" style="padding: 8px 22px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let rawProdukList = [];

    async function loadProdukData(params = {}) {
      const tbody = document.getElementById('produkTableBody');
      const emptyState = document.getElementById('produkEmptyState');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="9" style="text-align:center; padding: 24px; color: #888;">Memuat data produk dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getProduk(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          rawProdukList = res.data;
          if (emptyState) emptyState.style.display = 'none';
          tbody.innerHTML = res.data.map((p, idx) => {
            const statusLabel = p.status === 'tersedia' ? 'TERSEDIA' : (p.status === 'maintenance' ? 'MAINTENANCE' : 'SEDANG DISEWA');
            const statusBadgeClass = p.status === 'tersedia' ? 'badge-success' : (p.status === 'maintenance' ? 'badge-warning' : 'badge-danger');

            return `
            <tr>
              <td style="font-weight: 600; color: #666; text-align: center;">${idx + 1}</td>
              <td>
                <div style="font-weight: 600; color: #1e293b;">${p.nama_produk}</div>
                <div style="font-size: 11.5px; color: #94a3b8;">${p.kode_produk}</div>
              </td>
              <td><span class="badge badge-info" style="font-size: 11.5px;">${p.kategori}</span></td>
              <td style="font-size: 12.5px; color: #475569;">${p.kualitas}</td>
              <td>
                <div style="width: 36px; height: 36px; border-radius: 6px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; border: 1px solid #e2e8f0; cursor: pointer;" onclick="viewProduk(${p.id_produk})">
                  <img src="${p.foto_url || '../image/logo.png'}" alt="Foto" style="width: 100%; height: 100%; object-fit: ${p.foto_url ? 'cover' : 'contain'};">
                </div>
              </td>
              <td style="font-weight: 700; color: #00b87c; font-size: 13.5px;">${p.harga_formatted}</td>
              <td>
                <div style="font-weight: 700; color: #1e293b; font-size: 13px;">${p.stok_siap} / ${p.stok_total || (p.units ? p.units.length : 3)} Unit</div>
                <div style="font-size: 11px; color: ${p.stok_siap > 0 ? '#059669' : '#dc2626'}; font-weight: 600;">
                  ${p.stok_siap > 0 ? `${p.stok_siap} Tersedia` : 'Semua Disewa'}
                </div>
              </td>
              <td>
                <span class="badge ${statusBadgeClass}">
                  ${statusLabel}
                </span>
              </td>
              <td style="text-align: center;">
                <div class="table-action-btns">
                  <!-- Tombol Lihat -->
                  <button type="button" class="btn-action-icon btn-action-view" onclick="viewProduk(${p.id_produk})" title="Lihat Detail Produk" aria-label="Lihat">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </button>
                  <!-- Tombol Edit -->
                  <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditProdukModal(${p.id_produk})" title="Edit Produk" aria-label="Edit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </button>
                  <!-- Tombol Hapus -->
                  <button type="button" class="btn-action-icon btn-action-delete" onclick="deleteProdukAction(${p.id_produk}, '${p.nama_produk.replace(/'/g, "\\'")}')" title="Hapus Produk" aria-label="Hapus">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                  </button>
                </div>
              </td>
            </tr>
          `;
          }).join('');
        } else {
          tbody.innerHTML = '';
          if (emptyState) emptyState.style.display = 'block';
        }
      } catch (e) {
        console.error('Gagal memuat produk:', e);
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend berjalan.</td></tr>`;
      }
    }

    // Modal Control Functions
    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    // Variable State Foto Produk
    let selectedFotoFile = null;
    let fotoStatus = 'keep'; // 'keep', 'change', 'remove'

    function handleFotoProdukChange(e) {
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

      selectedFotoFile = file;
      fotoStatus = 'change';

      const preview = document.getElementById('editFotoPreview');
      preview.src = URL.createObjectURL(file);
      preview.style.objectFit = 'cover';

      document.getElementById('editFotoInfo').textContent = `${file.name} (${(file.size / 1024).toFixed(1)} KB)`;
      document.getElementById('btnHapusFoto').style.display = 'inline-block';
    }

    function hapusFotoEditAction() {
      selectedFotoFile = null;
      fotoStatus = 'remove';
      document.getElementById('editFotoInput').value = '';
      const preview = document.getElementById('editFotoPreview');
      preview.src = '../image/logo.png';
      preview.style.objectFit = 'contain';
      document.getElementById('editFotoInfo').textContent = 'Foto akan dihapus setelah perubahan disimpan';
      document.getElementById('btnHapusFoto').style.display = 'none';
    }

    // 1. LIHAT DETAIL PRODUK
    async function viewProduk(id) {
      try {
        const p = rawProdukList.find(item => item.id_produk === id) || (await SanggaraAPI.getProdukDetail(id)).data;
        if (!p) return;

        const imgDetail = document.getElementById('detailFoto');
        if (imgDetail) {
          imgDetail.src = p.foto_url || '../image/logo.png';
          imgDetail.style.objectFit = p.foto_url ? 'cover' : 'contain';
          imgDetail.style.width = '100%';
          imgDetail.style.height = '100%';
        }

        document.getElementById('detailNamaProduk').textContent = p.nama_produk;
        document.getElementById('detailKodeProduk').textContent = `Kode: ${p.kode_produk}`;
        document.getElementById('detailKategoriBadge').textContent = p.kategori;
        document.getElementById('detailKualitas').textContent = p.kualitas || '-';
        document.getElementById('detailHargaSewa').textContent = p.harga_formatted || ('Rp ' + Number(p.harga_sewa).toLocaleString('id-ID'));
        document.getElementById('detailDenda').textContent = (p.denda_formatted || 'Rp 15.000') + ' / hari';
        
        let effStatus = p.status || 'tersedia';
        const badge = document.getElementById('detailStatusBadge');
        badge.textContent = effStatus === 'tersedia' ? 'TERSEDIA' : (effStatus === 'maintenance' ? 'MAINTENANCE' : 'SEDANG DISEWA');
        badge.className = effStatus === 'tersedia' ? 'badge badge-success' : (effStatus === 'maintenance' ? 'badge badge-warning' : 'badge badge-danger');

        // Render Units List
        const unitContainer = document.getElementById('detailUnitsList');
        const unitSummary = document.getElementById('detailUnitSummary');
        const units = p.units || [];
        if (unitSummary) {
          unitSummary.textContent = `${p.stok_siap || 0} Siap / ${units.length || (p.stok_total || 3)} Total Unit`;
        }
        if (unitContainer) {
          if (units.length > 0) {
            unitContainer.innerHTML = units.map(u => {
              const uStatus = (u.status || 'tersedia').toLowerCase();
              let uBadgeClass = 'badge-success';
              let uBadgeLabel = 'TERSEDIA';
              if (uStatus === 'disewa' || uStatus === 'dibooking') {
                uBadgeClass = 'badge-info';
                uBadgeLabel = 'DISEWA';
              } else if (uStatus === 'rusak') {
                uBadgeClass = 'badge-danger';
                uBadgeLabel = 'RUSAK';
              } else if (uStatus === 'hilang') {
                uBadgeClass = 'badge-secondary';
                uBadgeLabel = 'HILANG';
              } else if (uStatus === 'perawatan') {
                uBadgeClass = 'badge-warning';
                uBadgeLabel = 'PERAWATAN';
              }

              return `
                <div style="display: flex; justify-content: space-between; align-items: center; padding: 7px 10px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px;">
                  <div>
                    <span style="font-weight: 700; font-size: 12.5px; color: #1e293b;">${u.nama_unit || 'Unit ' + u.nomor_unit}</span>
                    <span style="font-size: 11px; color: #64748b; margin-left: 4px;">(${u.kode_unit || '-'})</span>
                    <div style="font-size: 11.5px; color: #475569;">${u.detail_spesifikasi || '-'} &bull; Kondisi: <strong>${u.kondisi || 'Baik'}</strong></div>
                  </div>
                  <span class="badge ${uBadgeClass}" style="font-size: 10.5px;">${uBadgeLabel}</span>
                </div>
              `;
            }).join('');
          } else {
            unitContainer.innerHTML = `<div style="font-size: 12px; color: #94a3b8; text-align: center; padding: 10px;">Belum ada data unit</div>`;
          }
        }

        const btnEdit = document.getElementById('btnEditFromDetail');
        btnEdit.onclick = () => {
          closeModal('detailProdukModal');
          openEditProdukModal(id);
        };

        document.getElementById('detailProdukModal').classList.add('active');
      } catch (e) {
        alert('Gagal mengambil rincian produk: ' + e.message);
      }
    }

    // 2. BUKA MODAL EDIT PRODUK
    async function openEditProdukModal(id) {
      try {
        const p = rawProdukList.find(item => item.id_produk === id) || (await SanggaraAPI.getProdukDetail(id)).data;
        if (!p) return;

        document.getElementById('editProdukId').value = p.id_produk;
        document.getElementById('editNamaBarang').value = p.nama_produk;
        document.getElementById('editKualitasInput').value = p.kualitas || '';
        document.getElementById('editHargaSewaInput').value = p.harga_sewa;
        
        const statusSelect = document.getElementById('editStatusSelect');
        if (statusSelect) {
          statusSelect.value = p.status || 'tersedia';
        }

        const katSelect = document.getElementById('editKategoriSelect');
        if (katSelect && p.id_kategori) katSelect.value = p.id_kategori;

        // Reset Foto Input & Preview
        selectedFotoFile = null;
        fotoStatus = 'keep';
        document.getElementById('editFotoInput').value = '';
        const preview = document.getElementById('editFotoPreview');
        const btnHapus = document.getElementById('btnHapusFoto');
        const fotoInfo = document.getElementById('editFotoInfo');

        if (p.foto_url) {
          preview.src = p.foto_url;
          preview.style.objectFit = 'cover';
          btnHapus.style.display = 'inline-block';
          fotoInfo.textContent = 'Foto produk saat ini (klik tombol untuk mengganti)';
        } else {
          preview.src = '../image/logo.png';
          preview.style.objectFit = 'contain';
          btnHapus.style.display = 'none';
          fotoInfo.textContent = 'Format: PNG, JPG, JPEG, atau WebP (Maks. 2MB)';
        }

        document.getElementById('editProdukModal').classList.add('active');
      } catch (e) {
        alert('Gagal memuat formulir edit: ' + e.message);
      }
    }

    // 3. SUBMIT EDIT PRODUK
    async function submitEditProduk(e) {
      e.preventDefault();
      const id = document.getElementById('editProdukId').value;
      const btn = document.getElementById('btnSubmitEditProduk');
      const originalText = btn.textContent;
      btn.textContent = 'Menyimpan...';
      btn.disabled = true;

      let selectedStatus = document.getElementById('editStatusSelect').value;

      const formData = new FormData();
      formData.append('nama_produk', document.getElementById('editNamaBarang').value.trim());
      formData.append('id_kategori', parseInt(document.getElementById('editKategoriSelect').value));
      formData.append('kualitas', document.getElementById('editKualitasInput').value.trim());
      formData.append('harga_sewa', parseFloat(document.getElementById('editHargaSewaInput').value));
      formData.append('status', selectedStatus);

      if (fotoStatus === 'change' && selectedFotoFile) {
        formData.append('foto_produk', selectedFotoFile);
      } else if (fotoStatus === 'remove') {
        formData.append('hapus_foto', '1');
        formData.append('foto_produk', 'delete');
      }

      try {
        const res = await SanggaraAPI.updateProduk(id, formData);
        if (res.status === 'success') {
          SanggaraModal.toast('Data produk & foto berhasil diperbarui', 'success');
          closeModal('editProdukModal');
          loadProdukData();
        } else {
          SanggaraModal.alert('Gagal memperbarui: ' + (res.message || 'Terjadi kesalahan'), { type: 'danger' });
        }
      } catch (err) {
        SanggaraModal.alert('Error: ' + err.message, { type: 'danger' });
      } finally {
        btn.textContent = originalText;
        btn.disabled = false;
      }
    }

    // 4. HAPUS PRODUK
    async function deleteProdukAction(id, namaProduk) {
      const confirmDelete = await SanggaraModal.confirm(`Apakah Anda yakin ingin menghapus produk "${namaProduk}" dari database?`, {
        title: 'Hapus Produk',
        type: 'danger',
        confirmText: 'Ya, Hapus'
      });
      if (!confirmDelete) return;

      try {
        const res = await SanggaraAPI.deleteProduk(id);
        if (res.status === 'success') {
          SanggaraModal.toast('Produk berhasil dihapus dari database', 'success');
          loadProdukData();
        } else {
          SanggaraModal.alert('Gagal menghapus: ' + (res.message || 'Terjadi kesalahan'), { type: 'danger' });
        }
      } catch (err) {
        SanggaraModal.alert('Error: ' + err.message, { type: 'danger' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadProdukData();

      const searchInput = document.getElementById('searchProdukInput');
      if (searchInput) {
        let timeout = null;
        searchInput.addEventListener('input', (e) => {
          clearTimeout(timeout);
          timeout = setTimeout(() => {
            const kat = document.getElementById('filterKategoriSelect')?.value || '';
            loadProdukData({ q: e.target.value, kategori: kat });
          }, 300);
        });
      }

      const filterKategori = document.getElementById('filterKategoriSelect');
      if (filterKategori) {
        filterKategori.addEventListener('change', (e) => {
          const q = document.getElementById('searchProdukInput')?.value || '';
          loadProdukData({ q, kategori: e.target.value });
        });
      }
    });
  </script>
</body>
</html>
