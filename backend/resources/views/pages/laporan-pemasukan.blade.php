<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Pemasukan - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/laporan-pemasukan.css') }}">
  <script src="{{ asset('js/global.js') }}"></script>
  <script src="{{ asset('js/api.js') }}"></script>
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

        <!-- Laporan Open -->
        <div class="nav-group open">
          <div class="nav-item active">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span>
            <span class="nav-label">Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist">
            <a href="{{ url('/laporan-pemasukan') }}" class="subnav-item active">Laporan Pemasukan</a>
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

        <a href="{{ url('/kelola-produk') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg></span>
          <span class="nav-label">Kelola Produk</span>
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
          <!-- Page Header -->
          <div class="page-header-container">
            <div class="page-header-info">
              <h2 class="page-title">Data Pemasukan</h2>
              <div class="date-range-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span id="totalNominalSummary">Memuat total pemasukan...</span>
              </div>
            </div>
            <div class="page-header-actions">
              <button class="btn btn-outline-primary" onclick="alert('Laporan pemasukan kas siap diekspor.')">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Ekspor Laporan</span>
              </button>
              <button class="btn btn-primary" onclick="openTambahPemasukanModal()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                <span>Tambah Pemasukan</span>
              </button>
            </div>
          </div>

          <!-- Toolbar -->
          <div class="toolbar-container">
            <div class="search-input-wrapper">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchPemasukanInput" class="search-input" placeholder="Cari nomor transaksi, kasir, keterangan, kategori...">
            </div>

            <div class="date-filter-picker">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span id="pemasukanPeriodeLabel">Semua Periode Pemasukan</span>
            </div>
          </div>

          <!-- Table -->
          <div class="table-responsive">
            <table class="data-table laporan-table">
              <thead>
                <tr>
                  <th>NO.TRANSAKSI</th>
                  <th>TANGGAL</th>
                  <th>NOMINAL</th>
                  <th>KASIR</th>
                  <th>METODE PEMBAYARAN</th>
                  <th>KETERANGAN</th>
                  <th style="text-align: center; width: 140px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="pemasukanTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getLaporanPemasukan() -->
              </tbody>
            </table>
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

  <!-- =========================================================================
       MODALS: LIHAT, EDIT, TAMBAH PEMASUKAN
       ========================================================================= -->

  <!-- Modal 1: Detail Pemasukan (Lihat) -->
  <div class="modal-overlay" id="detailPemasukanModal" onclick="if(event.target===this) closeModal('detailPemasukanModal')">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Pemasukan Kas</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailPemasukanModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start;">
          <div>
            <span class="badge badge-success" id="detailKategoriBadge" style="font-size: 11.5px; margin-bottom: 6px; display: inline-block;">Sewa Busana</span>
            <h4 id="detailNoTransaksi" style="font-size: 18px; font-weight: 800; color: #00b87c; margin: 2px 0;">BKM-00000</h4>
            <span id="detailTanggal" style="font-size: 12.5px; color: #64748b; font-weight: 500;">Tanggal: -</span>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 11.5px; color: #94a3b8; font-weight: 600;">NOMINAL PEMASUKAN</div>
            <div id="detailNominal" style="font-size: 20px; font-weight: 800; color: #00b87c;">Rp 0</div>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-row-label">Metode Pembayaran</span>
          <span class="detail-row-val" id="detailMetodeBayar">TUNAI</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-row-label">Kasir / Penerima</span>
          <span class="detail-row-val" id="detailKasir">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-row-label">No. Booking Terkait</span>
          <span class="detail-row-val" id="detailNoBooking">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-row-label">Nama Pelanggan</span>
          <span class="detail-row-val" id="detailNamaPelanggan">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-row-label">Keterangan / Catatan</span>
          <span class="detail-row-val" id="detailKeterangan" style="max-width: 260px; word-break: break-word;">-</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-outline-primary" onclick="closeModal('detailPemasukanModal')" style="padding: 8px 18px; font-size: 13px;">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetail" style="padding: 8px 20px; font-size: 13px; background-color: #059669; border-color: #059669;">Edit Data</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Edit Data Pemasukan -->
  <div class="modal-overlay" id="editPemasukanModal" onclick="if(event.target===this) closeModal('editPemasukanModal')">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Pemasukan</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editPemasukanModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditPemasukan" onsubmit="submitEditPemasukan(event)">
        <div class="modal-card-body">
          <input type="hidden" id="editPemasukanId">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nomor Transaksi</label>
            <input type="text" id="editNoTransaksi" class="search-input" style="width: 100%; background: #f8fafc; font-weight: 700; color: #00b87c;" readonly>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Transaksi</label>
              <input type="date" id="editTanggal" class="search-input" style="width: 100%;" required>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Metode Pembayaran</label>
              <select id="editMetodeBayar" class="search-input" style="width: 100%; height: 38px;">
                <option value="TUNAI">TUNAI</option>
                <option value="BANK">TRANSFER BANK</option>
                <option value="QRIS">QRIS</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kategori Pemasukan</label>
            <select id="editKategoriPemasukan" class="search-input" style="width: 100%; height: 38px;" required>
              <option value="Sewa Busana">Sewa Busana</option>
              <option value="Pelunasan Sewa">Pelunasan Sewa</option>
              <option value="Denda Keterlambatan">Denda Keterlambatan</option>
              <option value="Jasa Rias & Tata Busana">Jasa Rias & Tata Busana</option>
              <option value="Penjualan Aksesoris">Penjualan Aksesoris</option>
              <option value="Pemasukan Lain-lain">Pemasukan Lain-lain</option>
            </select>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nominal (Rp)</label>
            <input type="number" id="editNominal" min="0" step="500" class="search-input" style="width: 100%; font-weight: 700; color: #00b87c;" required>
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Keterangan / Catatan</label>
            <textarea id="editKeterangan" rows="3" class="search-input" style="width: 100%; height: auto; padding: 10px; resize: vertical;" placeholder="Keterangan transaksi pemasukan..."></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-outline-primary" onclick="closeModal('editPemasukanModal')" style="padding: 8px 18px; font-size: 13px;">Batal</button>
          <button type="submit" id="btnSubmitEditPemasukan" class="btn btn-primary" style="padding: 8px 22px; font-size: 13px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal 3: Tambah Data Pemasukan -->
  <div class="modal-overlay" id="tambahPemasukanModal" onclick="if(event.target===this) closeModal('tambahPemasukanModal')">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Tambah Pemasukan Kas Baru</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('tambahPemasukanModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formTambahPemasukan" onsubmit="submitTambahPemasukan(event)">
        <div class="modal-card-body">
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Transaksi</label>
              <input type="date" id="tambahTanggal" class="search-input" style="width: 100%;" required>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Metode Pembayaran</label>
              <select id="tambahMetodeBayar" class="search-input" style="width: 100%; height: 38px;">
                <option value="TUNAI" selected>TUNAI</option>
                <option value="BANK">TRANSFER BANK</option>
                <option value="QRIS">QRIS</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kategori Pemasukan</label>
            <select id="tambahKategoriPemasukan" class="search-input" style="width: 100%; height: 38px;" required>
              <option value="Sewa Busana" selected>Sewa Busana</option>
              <option value="Pelunasan Sewa">Pelunasan Sewa</option>
              <option value="Denda Keterlambatan">Denda Keterlambatan</option>
              <option value="Jasa Rias & Tata Busana">Jasa Rias & Tata Busana</option>
              <option value="Penjualan Aksesoris">Penjualan Aksesoris</option>
              <option value="Pemasukan Lain-lain">Pemasukan Lain-lain</option>
            </select>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nominal Pemasukan (Rp)</label>
            <input type="number" id="tambahNominal" min="0" step="500" class="search-input" style="width: 100%; font-weight: 700; color: #00b87c;" placeholder="Contoh: 150000" required>
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Keterangan / Catatan</label>
            <textarea id="tambahKeterangan" rows="3" class="search-input" style="width: 100%; height: auto; padding: 10px; resize: vertical;" placeholder="Keterangan transaksi kas masuk..."></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-outline-primary" onclick="closeModal('tambahPemasukanModal')" style="padding: 8px 18px; font-size: 13px;">Batal</button>
          <button type="submit" id="btnSubmitTambahPemasukan" class="btn btn-primary" style="padding: 8px 22px; font-size: 13px;">Simpan Pemasukan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let allPemasukan = [];

    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    async function loadPemasukanData(params = {}) {
      const tbody = document.getElementById('pemasukanTableBody');
      const totalSummary = document.getElementById('totalNominalSummary');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding: 24px; color: #888;">Memuat data mutasi kas masuk dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getLaporanPemasukan(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          allPemasukan = res.data;
          renderPemasukanTable(allPemasukan);
          if (totalSummary) {
            totalSummary.textContent = `Total Pemasukan: ${res.total_nominal_formatted} (${allPemasukan.length} Transaksi)`;
          }
        } else {
          allPemasukan = [];
          tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding: 28px; color: #64748b;">Belum ada catatan mutasi kas pemasukan.</td></tr>`;
          if (totalSummary) totalSummary.textContent = 'Total: Rp 0 (0 Transaksi)';
        }
      } catch (e) {
        console.error('Gagal memuat pemasukan:', e);
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding: 24px; color: #ef4444;">Gagal terhubung ke database. Pastikan server backend Laravel berjalan.</td></tr>`;
      }
    }

    function renderPemasukanTable(list) {
      const tbody = document.getElementById('pemasukanTableBody');
      if (!tbody) return;

      if (!list || list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="7" style="text-align:center; padding: 24px; color: #64748b;">Tidak ada data yang sesuai pencarian.</td></tr>`;
        return;
      }

      tbody.innerHTML = list.map(item => `
        <tr>
          <td style="font-weight: 700; color: #00b87c;">${item.no_transaksi}</td>
          <td style="color: #475569; font-size: 13px;">${item.tanggal}</td>
          <td class="nominal-val" style="font-weight: 700; color: #00b87c;">${item.nominal_formatted || ('Rp ' + Number(item.nominal).toLocaleString('id-ID'))}</td>
          <td style="font-weight: 600; text-transform: uppercase;">${item.kasir || '-'}</td>
          <td>
            <span class="badge badge-info" style="font-size: 11.5px;">${item.metode_pembayaran || 'TUNAI'}</span>
          </td>
          <td style="color: #64748b; font-size: 12.5px;">${item.keterangan || item.kategori_pemasukan || '-'}</td>
          <td style="text-align: center;">
            <div class="table-action-btns">
              <!-- Tombol Lihat -->
              <button type="button" class="btn-action-icon btn-action-view" onclick="viewPemasukan(${item.id_pemasukan})" title="Lihat Detail Pemasukan" aria-label="Lihat">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
              <!-- Tombol Edit -->
              <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditPemasukanModal(${item.id_pemasukan})" title="Edit Pemasukan" aria-label="Edit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              </button>
              <!-- Tombol Hapus -->
              <button type="button" class="btn-action-icon btn-action-delete" onclick="deletePemasukanAction(${item.id_pemasukan}, '${item.no_transaksi}')" title="Hapus Pemasukan" aria-label="Hapus">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
              </button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    // 1. LIHAT DETAIL PEMASUKAN
    async function viewPemasukan(id) {
      try {
        let item = allPemasukan.find(p => p.id_pemasukan === id);
        if (!item) {
          const res = await SanggaraAPI.getPemasukanDetail(id);
          if (res && res.data) item = res.data;
        }
        if (!item) return;

        document.getElementById('detailNoTransaksi').textContent = item.no_transaksi || '-';
        document.getElementById('detailTanggal').textContent = 'Tanggal: ' + (item.tanggal || '-');
        document.getElementById('detailKategoriBadge').textContent = item.kategori_pemasukan || 'Sewa Busana';
        document.getElementById('detailNominal').textContent = item.nominal_formatted || ('Rp ' + Number(item.nominal || 0).toLocaleString('id-ID'));
        document.getElementById('detailMetodeBayar').textContent = item.metode_pembayaran || 'TUNAI';
        document.getElementById('detailKasir').textContent = item.kasir || '-';
        document.getElementById('detailNoBooking').textContent = item.no_booking || (item.id_booking ? ('#' + item.id_booking) : '-');
        document.getElementById('detailNamaPelanggan').textContent = item.nama_pelanggan || 'Pelanggan';
        document.getElementById('detailKeterangan').textContent = item.keterangan || '-';

        const btnEdit = document.getElementById('btnEditFromDetail');
        if (btnEdit) {
          btnEdit.onclick = () => {
            closeModal('detailPemasukanModal');
            openEditPemasukanModal(id);
          };
        }

        // Tampilkan modal seketika
        document.getElementById('detailPemasukanModal').classList.add('active');

        // Ambil info relasi booking & nama pelanggan bila belum terisi
        if (!item.nama_pelanggan) {
          SanggaraAPI.getPemasukanDetail(id).then(res => {
            if (res && res.data) {
              if (res.data.nama_pelanggan) document.getElementById('detailNamaPelanggan').textContent = res.data.nama_pelanggan;
              if (res.data.no_booking) document.getElementById('detailNoBooking').textContent = res.data.no_booking;
            }
          }).catch(() => {});
        }
      } catch (err) {
        console.error('Gagal mengambil detail pemasukan:', err);
        alert('Gagal memuat detail data: ' + err.message);
      }
    }

    // 2. MODAL EDIT DATA PEMASUKAN
    async function openEditPemasukanModal(id) {
      try {
        let item = allPemasukan.find(p => p.id_pemasukan === id);
        if (!item) {
          const res = await SanggaraAPI.getPemasukanDetail(id);
          if (res && res.data) item = res.data;
        }
        if (!item) return;

        document.getElementById('editPemasukanId').value = item.id_pemasukan;
        document.getElementById('editNoTransaksi').value = item.no_transaksi;
        document.getElementById('editTanggal').value = item.tanggal;
        document.getElementById('editMetodeBayar').value = item.metode_pembayaran || 'TUNAI';
        document.getElementById('editKategoriPemasukan').value = item.kategori_pemasukan || 'Sewa Busana';
        document.getElementById('editNominal').value = item.nominal;
        document.getElementById('editKeterangan').value = item.keterangan || '';

        document.getElementById('editPemasukanModal').classList.add('active');
      } catch (err) {
        console.error('Gagal memuat form edit:', err);
        alert('Gagal membuka form edit: ' + err.message);
      }
    }

    async function submitEditPemasukan(e) {
      e.preventDefault();
      const id = document.getElementById('editPemasukanId').value;
      const btn = document.getElementById('btnSubmitEditPemasukan');

      const payload = {
        tanggal: document.getElementById('editTanggal').value,
        metode_pembayaran: document.getElementById('editMetodeBayar').value,
        kategori_pemasukan: document.getElementById('editKategoriPemasukan').value,
        nominal: parseFloat(document.getElementById('editNominal').value) || 0,
        keterangan: document.getElementById('editKeterangan').value,
      };

      try {
        if (btn) btn.disabled = true;
        const res = await SanggaraAPI.updatePemasukan(id, payload);
        alert(res.message || 'Catatan pemasukan berhasil diperbarui');
        closeModal('editPemasukanModal');
        loadPemasukanData();
      } catch (err) {
        console.error('Gagal memperbarui pemasukan:', err);
        alert('Gagal memperbarui catatan pemasukan: ' + err.message);
      } finally {
        if (btn) btn.disabled = false;
      }
    }

    // 3. MODAL TAMBAH DATA PEMASUKAN
    function openTambahPemasukanModal() {
      const today = new Date().toISOString().split('T')[0];
      document.getElementById('tambahTanggal').value = today;
      document.getElementById('tambahMetodeBayar').value = 'TUNAI';
      document.getElementById('tambahKategoriPemasukan').value = 'Sewa Busana';
      document.getElementById('tambahNominal').value = '';
      document.getElementById('tambahKeterangan').value = '';

      document.getElementById('tambahPemasukanModal').classList.add('active');
    }

    async function submitTambahPemasukan(e) {
      e.preventDefault();
      const btn = document.getElementById('btnSubmitTambahPemasukan');

      const payload = {
        tanggal: document.getElementById('tambahTanggal').value,
        metode_pembayaran: document.getElementById('tambahMetodeBayar').value,
        kategori_pemasukan: document.getElementById('tambahKategoriPemasukan').value,
        nominal: parseFloat(document.getElementById('tambahNominal').value) || 0,
        keterangan: document.getElementById('tambahKeterangan').value,
      };

      try {
        if (btn) btn.disabled = true;
        const res = await SanggaraAPI.tambahPemasukan(payload);
        alert(res.message || 'Catatan pemasukan berhasil ditambahkan');
        closeModal('tambahPemasukanModal');
        loadPemasukanData();
      } catch (err) {
        console.error('Gagal menambah pemasukan:', err);
        alert('Gagal menambah catatan pemasukan: ' + err.message);
      } finally {
        if (btn) btn.disabled = false;
      }
    }

    // 4. HAPUS DATA PEMASUKAN
    async function deletePemasukanAction(id, noTransaksi) {
      const confirmDelete = await SanggaraModal.confirm(`Apakah Anda yakin ingin menghapus catatan pemasukan ${noTransaksi}?`, {
        title: 'Hapus Catatan Pemasukan',
        type: 'danger',
        confirmText: 'Ya, Hapus'
      });
      if (!confirmDelete) return;

      try {
        const res = await SanggaraAPI.deletePemasukan(id);
        SanggaraModal.toast(res.message || 'Catatan pemasukan berhasil dihapus', 'success');
        loadPemasukanData();
      } catch (err) {
        console.error('Gagal menghapus pemasukan:', err);
        SanggaraModal.alert('Gagal menghapus catatan pemasukan: ' + err.message, { type: 'danger' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadPemasukanData();

      const searchInput = document.getElementById('searchPemasukanInput');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          const val = e.target.value.toLowerCase().trim();
          if (!val) {
            renderPemasukanTable(allPemasukan);
          } else {
            const filtered = allPemasukan.filter(p => 
              (p.no_transaksi && p.no_transaksi.toLowerCase().includes(val)) ||
              (p.kasir && p.kasir.toLowerCase().includes(val)) ||
              (p.kategori_pemasukan && p.kategori_pemasukan.toLowerCase().includes(val)) ||
              (p.keterangan && p.keterangan.toLowerCase().includes(val)) ||
              (p.metode_pembayaran && p.metode_pembayaran.toLowerCase().includes(val))
            );
            renderPemasukanTable(filtered);
          }
        });
      }
    });
  </script>
</body>
</html>