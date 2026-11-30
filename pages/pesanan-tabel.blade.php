<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Pesanan - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pesanan-tabel.css') }}">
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

        <a href="{{ url('/kelola-produk') }}" class="nav-item">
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

        <a href="{{ url('/booking-kalender') }}" class="nav-item active">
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
              <h2 class="card-title" style="font-size: 22px;">Data Pesanan</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <div class="pesanan-actions-right">
              <a href="{{ url('/booking-tabel') }}" class="btn-booking-back" title="Kembali ke Data Booking">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                <span>Data Booking</span>
              </a>

              <div class="select-filter-wrapper">
                <div class="filter-badge-btn">Filter</div>
                <select id="filterMonthYearPesanan" class="filter-select">
                  <option value="">Bulan & Tahun</option>
                  <option value="12-2026">Desember 2026</option>
                  <option value="11-2026">November 2026</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Toolbar Search -->
          <div class="page-toolbar">
            <div class="search-input-wrapper" style="width: 340px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchPesananInput" class="search-input" placeholder="Cari Item, No. Booking, atau Konsumen...">
            </div>
            <div style="font-size: 13px; color: #64748b;" id="pesananCountInfo">
              Total Pesanan: <strong>0</strong>
            </div>
          </div>

          <!-- Table Header -->
          <div class="table-responsive">
            <table class="data-table pesanan-table">
              <thead>
                <tr>
                  <th style="width: 50px; text-align: center;">NO</th>
                  <th style="width: 140px;">NO.BOOKING</th>
                  <th>ITEM</th>
                  <th style="width: 160px;">JUMLAH</th>
                  <th style="text-align: center; width: 100px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="pesananTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getPesanan() -->
              </tbody>
            </table>
          </div>

          <!-- Empty State (Image 15) -->
          <div class="empty-state" id="pesananEmptyState" style="display: none;">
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

  <!-- Modal: Lihat Detail Pesanan Item -->
  <div class="modal-overlay" id="detailPesananModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Item Pesanan</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailPesananModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
          <div style="width: 52px; height: 52px; border-radius: 10px; background: #f0fdf4; border: 1px solid #bbf7d0; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0; color: #16a34a;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
          </div>
          <div>
            <span class="badge badge-info" id="detailPesananKategori" style="font-size: 11px; margin-bottom: 4px;">Kategori</span>
            <h4 id="detailPesananItem" style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 2px 0;">Nama Produk</h4>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">No. Booking</span>
          <span class="detail-value" id="detailPesananNoBooking" style="color: #00b87c; font-weight: 700;">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">No. Nota</span>
          <span class="detail-value" id="detailPesananNoNota">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Nama Konsumen</span>
          <span class="detail-value" id="detailPesananKonsumen">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Jumlah Sewa</span>
          <span class="detail-value" id="detailPesananJumlah">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Tarif Satuan</span>
          <span class="detail-value" id="detailPesananHarga">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Subtotal</span>
          <span class="detail-value" id="detailPesananSubtotal" style="color: #00b87c; font-size: 14px;">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Periode Sewa</span>
          <span class="detail-value" id="detailPesananPeriode">-</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('detailPesananModal')">Tutup</button>
      </div>
    </div>
  </div>

  <script>
    let rawPesananList = [];

    // Helper Modal Close
    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    // Load Data Pesanan dari Backend API
    async function loadPesananData(params = {}) {
      const tbody = document.getElementById('pesananTableBody');
      const emptyState = document.getElementById('pesananEmptyState');
      const countInfo = document.getElementById('pesananCountInfo');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding: 24px; color: #888;">Memuat data pesanan dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getPesanan(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          rawPesananList = res.data;
          if (emptyState) emptyState.style.display = 'none';
          if (countInfo) countInfo.innerHTML = `Total Pesanan: <strong>${res.data.length}</strong>`;

          tbody.innerHTML = res.data.map((p, idx) => `
            <tr>
              <td style="font-weight: 600; color: #666; text-align: center;">${idx + 1}</td>
              <td>
                <div style="font-weight: 700; color: #00b87c;">#${String(p.no_booking).padStart(4, '0')}</div>
                <div style="font-size: 11.5px; color: #94a3b8;">${p.no_nota || '-'}</div>
              </td>
              <td>
                <div style="font-weight: 600; color: #1e293b;">${p.item}</div>
                <div style="font-size: 11.5px; color: #64748b; display: flex; align-items: center; gap: 6px; margin-top: 2px;">
                  <span class="badge badge-info" style="font-size: 10.5px; padding: 2px 6px;">${p.kategori}</span>
                  <span>Konsumen: ${p.nama_konsumen}</span>
                </div>
              </td>
              <td>
                <div style="font-weight: 700; color: #1e293b;">${p.jumlah}</div>
                <div style="font-size: 11.5px; color: #00b87c; font-weight: 600;">${p.subtotal_formatted}</div>
              </td>
              <td style="text-align: center;">
                <div class="table-action-btns">
                  <!-- Tombol Lihat Detail Pesanan -->
                  <button type="button" class="btn-action-icon btn-action-view" onclick="viewPesanan(${p.id_detail})" title="Lihat Rincian Item" aria-label="Lihat">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </button>
                </div>
              </td>
            </tr>
          `).join('');
        } else {
          rawPesananList = [];
          tbody.innerHTML = '';
          if (emptyState) emptyState.style.display = 'block';
          if (countInfo) countInfo.innerHTML = `Total Pesanan: <strong>0</strong>`;
        }
      } catch (err) {
        console.error('Gagal memuat pesanan:', err);
        tbody.innerHTML = `<tr><td colspan="5" style="text-align:center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend berjalan.</td></tr>`;
      }
    }

    // Modal: Lihat Detail Pesanan
    function viewPesanan(idDetail) {
      const p = rawPesananList.find(item => item.id_detail === idDetail);
      if (!p) return;

      document.getElementById('detailPesananItem').textContent = p.item;
      document.getElementById('detailPesananKategori').textContent = p.kategori;
      document.getElementById('detailPesananNoBooking').textContent = `#${String(p.no_booking).padStart(4, '0')}`;
      document.getElementById('detailPesananNoNota').textContent = p.no_nota || '-';
      document.getElementById('detailPesananKonsumen').textContent = p.nama_konsumen;
      document.getElementById('detailPesananJumlah').textContent = p.jumlah;
      document.getElementById('detailPesananHarga').textContent = p.harga_satuan_formatted;
      document.getElementById('detailPesananSubtotal').textContent = p.subtotal_formatted;
      document.getElementById('detailPesananPeriode').textContent = `${p.tgl_ambil} s/d ${p.tgl_kembali}`;

      document.getElementById('detailPesananModal').classList.add('active');
    }

    // Helper Params Filter
    function getCurrentPesananParams() {
      const params = {};
      const searchVal = document.getElementById('searchPesananInput').value.trim();
      const filterVal = document.getElementById('filterMonthYearPesanan').value;

      if (searchVal) params.q = searchVal;
      if (filterVal) {
        const parts = filterVal.split('-');
        if (parts.length === 2) {
          params.month = parts[0];
          params.year = parts[1];
        }
      }
      return params;
    }

    // Event Listeners
    let searchTimer = null;
    document.getElementById('searchPesananInput').addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        loadPesananData(getCurrentPesananParams());
      }, 350);
    });

    document.getElementById('filterMonthYearPesanan').addEventListener('change', () => {
      loadPesananData(getCurrentPesananParams());
    });

    // Inisialisasi saat halaman selesai dimuat
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', () => loadPesananData());
    } else {
      loadPesananData();
    }
  </script>
  <!-- Firebase Notification System -->
  <script src="{{ asset('js/firebase-config.js') }}"></script>
  <script src="{{ asset('js/notifikasi.js') }}"></script>
</body>
</html>
