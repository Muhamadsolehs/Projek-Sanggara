<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Booking - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/booking-tabel.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
</head>
<body>
  <div class="app-container">
    <!-- Sidebar -->
    <aside class="app-sidebar">
      <div class="sidebar-header">
        <a href="{{ url(auth()->user()?->role === 'kasir' ? '/kasir' : '/dashboard') }}" class="brand-logo">sanggara<span>.</span></a>
        <button class="btn-sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        @if(in_array(auth()->user()?->role, ['admin', 'pemilik'], true))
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
        @endif

        <a href="{{ url('/kelola-unit') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg></span>
          <span class="nav-label">Kelola Unit</span>
        </a>

        <a href="{{ url('/kelola-pelanggan') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
          <span class="nav-label">Kelola Pelanggan</span>
        </a>

        @if(in_array(auth()->user()?->role, ['admin', 'pemilik'], true))
        <a href="{{ url('/kelola-kategori') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg></span>
          <span class="nav-label">Kelola Kategori</span>
        </a>
        @endif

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
          
          @include('partials.user-profile')
        </div>
      </header>

      <main class="content-body">
        <div class="card" style="min-height: calc(100vh - 240px); margin-bottom: 24px;">
          <!-- Top Row -->
          <div class="page-title-row">
            <div class="title-with-icons">
              <h2 class="card-title" style="font-size: 22px;">Data Booking</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <div class="booking-actions-right">
              <a href="{{ url('/booking-kalender') }}" class="btn btn-secondary" style="font-size: 13.5px; padding: 8px 14px; gap: 6px;" title="Lihat Kalender Booking">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>Kalender</span>
              </a>

              <a href="{{ url('/pesanan-tabel') }}" class="btn-pesanan" title="Lihat Data Pesanan">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <span>Pesanan</span>
              </a>

              <div class="select-filter-wrapper">
                <div class="filter-badge-btn">Filter</div>
                <select id="filterMonthYear" class="filter-select">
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
              <input type="text" id="searchBookingInput" class="search-input" placeholder="Cari No. Booking, Nota, atau Nama Konsumen...">
            </div>
            <div style="font-size: 13px; color: #64748b;" id="bookingCountInfo">
              Total Booking: <strong>0</strong>
            </div>
          </div>

          <!-- Table Header -->
          <div class="table-responsive">
            <table class="data-table booking-table">
              <thead>
                <tr>
                  <th style="width: 50px; text-align: center;">NO</th>
                  <th style="width: 130px;">NO.BOOKING</th>
                  <th>NAMA KONSUMEN</th>
                  <th>PICKUP</th>
                  <th>PAKAI</th>
                  <th>PICKIN</th>
                  <th>STATUS</th>
                  <th>DENDA</th>
                  <th style="text-align: center; width: 210px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="bookingTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getBooking() -->
              </tbody>
            </table>
          </div>

          <!-- Empty State (Image 14) -->
          <div class="empty-state" id="bookingEmptyState" style="display: none;">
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

  <!-- Modal 1: Lihat Detail Booking -->
  <div class="modal-overlay" id="detailBookingModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Booking</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailBookingModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="display: flex; gap: 14px; align-items: center; margin-bottom: 16px; padding-bottom: 14px; border-bottom: 1px solid #e2e8f0;">
          <div style="width: 48px; height: 48px; border-radius: 10px; background: #e6faf2; display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: #00b87c;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          </div>
          <div>
            <h4 id="modalBookingNo" style="font-size: 16px; font-weight: 700; color: #1e293b; margin: 0;">#0000</h4>
            <span id="modalBookingNota" style="font-size: 12.5px; color: #64748b; font-weight: 500;">No. Nota: -</span>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">Nama Konsumen</span>
          <span class="detail-value" id="modalKonsumenNama">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">No. Telepon</span>
          <span class="detail-value" id="modalKonsumenTelepon">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Item / Busana</span>
          <div style="display: flex; align-items: center; justify-content: flex-end; flex-wrap: wrap;">
            <span class="detail-value" id="modalBookingItem" style="max-width: 240px; line-height: 1.4;">-</span>
            <button type="button" class="btn-item-link" id="btnLihatProdukInline" title="Lihat Rincian Semua Produk Sewa">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
              Rincian Produk
            </button>
          </div>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Tanggal Ambil (Pickup)</span>
          <span class="detail-value" id="modalBookingPickup">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Tanggal Pakai</span>
          <span class="detail-value" id="modalBookingPakai">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Tanggal Kembali (Pickin)</span>
          <span class="detail-value" id="modalBookingPickin">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Status Sewa</span>
          <span class="detail-value" id="modalBookingStatus">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Status Pembayaran</span>
          <span class="detail-value" id="modalBookingPembayaran">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Total Tagihan</span>
          <span class="detail-value" id="modalBookingTotal" style="color: #00b87c; font-size: 14px;">Rp 0</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Denda</span>
          <span class="detail-value" id="modalBookingDenda">Rp 0</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('detailBookingModal')">Tutup</button>
        <button type="button" class="btn" id="btnPengembalianFromDetailBooking" style="padding: 8px 18px; background: #0d9488; color: #fff; font-weight: 600; border-radius: 8px; border: none;">Pengembalian Barang</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetailBooking" style="padding: 8px 20px;">Edit Booking</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Konfirmasi Hapus Booking -->
  <div class="modal-overlay" id="deleteBookingModal">
    <div class="modal-card-box" style="max-width: 440px;">
      <div class="modal-card-header">
        <h3 class="modal-card-title" style="color: #e11d48;">Hapus Data Booking</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('deleteBookingModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <p style="font-size: 14px; color: #475569; margin: 0 0 12px 0;">
          Apakah Anda yakin ingin menghapus data booking <strong id="deleteBookingLabel" style="color: #0f172a;"></strong>?
        </p>
        <p style="font-size: 12.5px; color: #94a3b8; margin: 0;">
          Tindakan ini akan menghapus data booking dan relasi pesanan terkait dari database.
        </p>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('deleteBookingModal')">Batal</button>
        <button type="button" class="btn btn-danger" id="btnConfirmDeleteBooking" style="background-color: #e11d48; color: #fff; padding: 8px 18px;">
          Ya, Hapus
        </button>
      </div>
    </div>
  </div>

  <!-- Modal 3: Edit Data Booking -->
  <div class="modal-overlay" id="editBookingModal">
    <div class="modal-card-box" style="max-width: 540px;">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Booking</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editBookingModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditBooking" onsubmit="submitEditBooking(event)">
        <input type="hidden" id="editBookingId">
        <div class="modal-card-body" style="display: flex; flex-direction: column; gap: 14px;">
          <!-- Info Ringkas Booking -->
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; display: flex; justify-content: space-between; align-items: center;">
            <div>
              <div style="font-weight: 700; color: #00b87c; font-size: 15px;" id="editBookingNoTitle">#0000</div>
              <div style="font-size: 12px; color: #64748b;" id="editBookingNotaTitle">No. Nota: -</div>
            </div>
            <div style="text-align: right;">
              <div style="font-weight: 600; color: #1e293b; font-size: 13.5px;" id="editBookingKonsumenTitle">-</div>
              <div style="font-size: 12px; color: #64748b;" id="editBookingTeleponTitle">-</div>
            </div>
          </div>

          <!-- Item Sewa -->
          <div class="detail-row-item" style="padding: 4px 0 8px 0; border-bottom: 1px dashed #e2e8f0;">
            <span class="detail-label">Item / Busana:</span>
            <span class="detail-value" id="editBookingItemTitle" style="font-size: 12.5px; max-width: 280px; text-align: right;">-</span>
          </div>

          <!-- Tanggal Pickup & Pakai -->
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Tanggal Ambil (Pickup) <span style="color:#ef4444;">*</span></label>
              <input type="date" id="editBookingPickup" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" required>
            </div>
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Tanggal Pakai <span style="color:#ef4444;">*</span></label>
              <input type="date" id="editBookingPakai" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" required>
            </div>
          </div>

          <!-- Tanggal Pickin & Status Sewa -->
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Tanggal Kembali (Pickin) <span style="color:#ef4444;">*</span></label>
              <input type="date" id="editBookingPickin" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" required>
            </div>
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Status Sewa <span style="color:#ef4444;">*</span></label>
              <select id="editBookingStatusSewa" class="form-control-select" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                <option value="booking">Booking</option>
                <option value="diambil">Diambil</option>
                <option value="selesai">Selesai (Kembali)</option>
              </select>
            </div>
          </div>

          <!-- Info Aturan Sewa 1 Hari & Denda 20% -->
          <div style="font-size: 11.5px; color: #0369a1; background: #f0f9ff; border: 1px solid #bae6fd; padding: 7px 10px; border-radius: 6px; line-height: 1.4;">
            💡 <strong>Aturan Sewa:</strong> Baju dipakai 1 hari (Hari-H). Diambil H-1 & dikembalikan H+1. Denda 20% otomatis jika lewat tanggal kembali & belum selesai.
          </div>

          <!-- Status Pembayaran & Denda -->
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Status Pembayaran <span style="color:#ef4444;">*</span></label>
              <select id="editBookingStatusPembayaran" class="form-control-select" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;">
                <option value="DP">DP (Uang Muka)</option>
                <option value="LUNAS">LUNAS</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Denda (Rp)</label>
              <input type="number" id="editBookingDenda" min="0" step="5000" class="form-control-input" style="width: 100%; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px;" placeholder="0">
            </div>
          </div>

          <!-- Catatan -->
          <div class="form-group">
            <label class="form-field-label" style="font-weight: 600; font-size: 13px; color: #334155; margin-bottom: 4px; display: block;">Catatan Booking</label>
            <textarea id="editBookingCatatan" class="form-control-input" style="width: 100%; min-height: 60px; padding: 8px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 13px; resize: vertical;" placeholder="Catatan tambahan untuk pesanan/booking ini..."></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-secondary" onclick="closeModal('editBookingModal')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitEditBooking" style="padding: 8px 22px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal 4: Rincian Produk Sewa (Card Popup) -->
  <div class="modal-overlay" id="produkSewaBookingModal">
    <div class="modal-card-box" style="max-width: 580px;">
      <div class="modal-card-header">
        <div style="display: flex; align-items: center; gap: 10px;">
          <div style="width: 36px; height: 36px; border-radius: 8px; background: #f5f3ff; color: #7c3aed; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
          </div>
          <div>
            <h3 class="modal-card-title" style="margin: 0; font-size: 16px;">Rincian Produk Disewa</h3>
            <span id="modalProdukSewaSubtitle" style="font-size: 12px; color: #64748b; font-weight: 500;">Booking #0000 &bull; Konsumen</span>
          </div>
        </div>
        <button type="button" class="btn-close-x" onclick="closeModal('produkSewaBookingModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body" style="padding: 18px 20px;">
        <!-- Booking Summary Box -->
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
          <div>
            <div style="font-size: 11.5px; color: #64748b; font-weight: 500;">Periode Sewa (Ambil ➔ Kembali)</div>
            <div style="font-size: 13px; font-weight: 700; color: #1e293b;" id="modalProdukSewaPeriode">-</div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 11.5px; color: #64748b; font-weight: 500;">Status Booking</div>
            <div id="modalProdukSewaStatus">-</div>
          </div>
        </div>

        <!-- List Container for Product Cards -->
        <div class="produk-sewa-list" id="produkSewaListContainer">
          <!-- Rendered dynamically -->
        </div>

        <!-- Total Summary -->
        <div style="margin-top: 16px; padding: 12px 16px; background: #e6faf2; border: 1px solid #a7f3d0; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
          <div>
            <div style="font-size: 12px; color: #065f46; font-weight: 600;">Total Produk Disewa</div>
            <div style="font-size: 13.5px; color: #047857; font-weight: 700;" id="modalProdukSewaTotalItem">0 Item</div>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 12px; color: #065f46; font-weight: 600;">Total Biaya Sewa</div>
            <div style="font-size: 16px; color: #00b87c; font-weight: 800;" id="modalProdukSewaTotalBiaya">Rp 0</div>
          </div>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-secondary" onclick="closeModal('produkSewaBookingModal')">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditBookingFromProdukModal" style="padding: 8px 20px;">Edit Booking</button>
      </div>
    </div>
  </div>

  <!-- Modal 5: Pengembalian Barang & Input Denda -->
  <div class="modal-overlay" id="pengembalianBookingModal">
    <div class="modal-card-box kembali-modal-box">
      <div class="modal-card-header kembali-modal-header">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div class="kembali-header-icon">
            <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="9 14 4 9 9 4"></polyline><path d="M20 20v-7a4 4 0 0 0-4-4H4"></path></svg>
          </div>
          <div>
            <h3 class="modal-card-title" style="margin: 0; font-size: 16px; color: #09090b;">Pengembalian Barang &amp; Denda</h3>
            <span id="pengembalianSubtitle" style="font-size: 12px; color: #71717a; font-weight: 500;">Booking #0000 &bull; Konsumen</span>
          </div>
        </div>
        <button type="button" class="btn-close-x" onclick="closeModal('pengembalianBookingModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form id="formPengembalianBooking" onsubmit="submitPengembalianBooking(event)" class="kembali-form-layout">
        <input type="hidden" id="kembaliBookingId">

        <div class="kembali-scroll-body">
          <!-- Summary Box -->
          <div class="kembali-summary-card">
            <div>
              <div style="font-size: 11.5px; color: #71717a;">Penyewa / Konsumen</div>
              <div style="font-weight: 700; color: #09090b; font-size: 14px; margin-top: 2px;" id="kembaliKonsumenNama">-</div>
              <div style="font-size: 12px; color: #71717a; margin-top: 1px;" id="kembaliKonsumenPhone">-</div>
            </div>
            <div style="text-align: right;">
              <div style="font-size: 11.5px; color: #71717a;">Rencana Kembali</div>
              <div style="font-weight: 700; color: #09090b; font-size: 13.5px; margin-top: 2px;" id="kembaliTglRencana">-</div>
              <div id="kembaliOverdueBadge" style="margin-top: 4px;">-</div>
            </div>
          </div>

          <!-- 1. Kondisi Unit Saat Dikembalikan -->
          <div>
            <label class="kembali-section-label">
              1. Kondisi Unit Barang yang Dikembalikan
            </label>
            <div id="kembaliUnitsList" style="display: flex; flex-direction: column; gap: 10px;">
              <!-- Dynamic unit rows -->
            </div>
          </div>

          <!-- 2. Rincian & Input Denda -->
          <div class="shadcn-denda-card">
            <label class="kembali-section-label" style="margin-bottom: 4px;">
              2. Rincian Denda Pengembalian
            </label>

            <!-- Denda Keterlambatan (Otomatis 20%) -->
            <div class="denda-item-row">
              <div>
                <span class="denda-item-title">Denda Keterlambatan (20% Otomatis)</span>
                <div class="denda-item-hint" id="kembaliTelatHint">20% dari total sewa jika lewat tanggal kembali</div>
              </div>
              <div>
                <input type="number" id="inputDendaKeterlambatan" min="0" step="1000" class="denda-input" oninput="recalcTotalDenda()">
              </div>
            </div>

            <!-- Denda Kerusakan (Manual Input Kasir) -->
            <div class="denda-item-row">
              <div>
                <span class="denda-item-title">Denda Kerusakan (Input Kasir)</span>
                <div class="denda-item-hint">Nominal disesuaikan kondisi kerusakan barang</div>
              </div>
              <div>
                <input type="number" id="inputDendaKerusakan" min="0" step="5000" class="denda-input" placeholder="0" oninput="recalcTotalDenda()">
              </div>
            </div>

            <!-- Denda Kehilangan (Manual Input Kasir) -->
            <div class="denda-item-row" style="border-bottom: none; padding-bottom: 2px;">
              <div>
                <span class="denda-item-title">Denda Kehilangan (Input Kasir)</span>
                <div class="denda-item-hint">Nominal penggantian item/aksesoris yang hilang</div>
              </div>
              <div>
                <input type="number" id="inputDendaKehilangan" min="0" step="5000" class="denda-input" placeholder="0" oninput="recalcTotalDenda()">
              </div>
            </div>

            <!-- Catatan / Keterangan Denda -->
            <div class="denda-note-wrap">
              <label class="denda-note-label" for="inputKeteranganDenda">Keterangan / Rincian Kerusakan &amp; Kehilangan</label>
              <input type="text" id="inputKeteranganDenda" class="denda-note-input" placeholder="Contoh: Jahitan renda terlepas, aksesoris bross hilang 1 pcs">
            </div>

            <!-- Total Akumulasi Denda -->
            <div class="denda-total-bar">
              <span class="denda-total-label">Total Denda Pengembalian</span>
              <span id="displayTotalDenda" class="denda-total-val">Rp 0</span>
            </div>
          </div>

          <!-- 3. Pembayaran Denda di Kasir -->
          <div id="sectionPembayaranDenda" class="shadcn-denda-pay-card" style="display: none;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
              <label style="font-size: 13px; font-weight: 700; color: #09090b; cursor: pointer; display: flex; align-items: center; gap: 7px;">
                <input type="checkbox" id="checkBayarDenda" checked onchange="toggleBayarDendaSection()" style="width: 16px; height: 16px; accent-color: #059669;">
                <span>Bayar Denda Sekarang di Kasir</span>
              </label>
              <span id="kembaliDendaStatusBadge" class="badge badge-success" style="font-size: 11px;">DENDA LUNAS</span>
            </div>

            <div id="boxBayarDendaDetail" style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
              <div>
                <label style="font-size: 11.5px; font-weight: 600; color: #52525b; display: block; margin-bottom: 4px;">Metode Pembayaran</label>
                <select id="selectMetodeBayarDenda" class="form-control-select" style="width: 100%; height: 36px; padding: 0 10px; border: 1px solid #e4e4e7; border-radius: 8px; font-size: 12.5px; background: #fff;">
                  <option value="TUNAI">TUNAI</option>
                  <option value="BANK">TRANSFER BANK</option>
                  <option value="QRIS">QRIS</option>
                </select>
              </div>
              <div>
                <label style="font-size: 11.5px; font-weight: 600; color: #52525b; display: block; margin-bottom: 4px;">Uang Diterima (Rp)</label>
                <input type="number" id="inputUangDiterimaDenda" min="0" step="1000" class="denda-input" style="text-align: left;" oninput="recalcKembalianDenda()">
              </div>
            </div>
            <div id="rowKembalianDenda" style="margin-top: 10px; padding-top: 8px; border-top: 1px dashed #e4e4e7; font-size: 12.5px; color: #52525b; display: flex; justify-content: space-between;">
              <span>Kembalian:</span>
              <span id="valKembalianDenda" style="font-weight: 700; color: #09090b; font-variant-numeric: tabular-nums;">Rp 0</span>
            </div>
          </div>
        </div>

        <div class="modal-card-footer kembali-modal-footer">
          <button type="button" class="btn btn-outline-muted" onclick="closeModal('pengembalianBookingModal')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitPengembalian">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            <span>Selesai &amp; Simpan Pengembalian</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script>
    let rawBookingList = [];
    let deleteTargetId = null;

    // Helper Modal Close
    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    // Helper Siklus Status Berikutnya: Booking -> Diambil -> Selesai -> Booking
    function getNextStatus(curr) {
      const s = (curr || '').toLowerCase();
      if (s === 'booking') return 'diambil';
      if (s === 'diambil') return 'selesai';
      return 'booking'; // 'selesai' atau 'kembali' berputar kembali ke 'booking'
    }

    // Status Badge Formatter (Clickable)
    function renderStatusBadge(status, idBooking = null, isClickable = true) {
      const s = (status || '').toLowerCase();
      const next = getNextStatus(s);
      let badgeClass = 'badge-info';
      let label = 'BOOKING';

      if (s === 'diambil') {
        badgeClass = 'badge-warning';
        label = 'DIAMBIL';
      } else if (s === 'selesai' || s === 'kembali') {
        badgeClass = 'badge-success';
        label = 'SELESAI';
      }

      if (!isClickable || !idBooking) {
        return `<span class="badge ${badgeClass}" style="font-size: 11.5px;">${label}</span>`;
      }

      const nextLabel = next.toUpperCase();
      return `
        <span class="badge ${badgeClass} badge-status-clickable" 
              id="statusBadge-${idBooking}"
              onclick="cycleBookingStatus(event, ${idBooking})"
              title="Klik untuk ubah status: ${label} ➔ ${nextLabel}"
              role="button"
              tabindex="0">
          <span class="badge-text">${label}</span>
          <svg class="badge-cycle-icon" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
            <polyline points="23 4 23 10 17 10"></polyline>
            <polyline points="1 20 1 14 7 14"></polyline>
            <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
          </svg>
        </span>
      `;
    }

    function getStatusBadge(status, idBooking = null) {
      return renderStatusBadge(status, idBooking, !!idBooking);
    }

    // Fungsi Klik Mengubah Status Berputar (Booking -> Diambil -> Selesai -> Booking)
    async function cycleBookingStatus(event, idBooking) {
      if (event) {
        event.stopPropagation();
        event.preventDefault();
      }

      const b = rawBookingList.find(item => item.id_booking === idBooking);
      if (!b) return;

      const currentStatus = (b.status || '').toLowerCase();
      const nextStatus = getNextStatus(currentStatus);

      // Jika status beralih ke 'selesai', arahkan langsung ke modal Pengembalian Barang & Denda
      if (nextStatus === 'selesai') {
        openPengembalianModal(idBooking);
        return;
      }

      const badgeEl = document.getElementById(`statusBadge-${idBooking}`);
      if (badgeEl) {
        badgeEl.style.pointerEvents = 'none';
        badgeEl.style.opacity = '0.6';
      }

      try {
        const res = await SanggaraAPI.updateBooking(idBooking, { status_sewa: nextStatus });
        if (res.status === 'success') {
          b.status = nextStatus;

          // Re-render badge di tabel
          if (badgeEl && badgeEl.parentElement) {
            badgeEl.parentElement.innerHTML = renderStatusBadge(nextStatus, idBooking, true);
          }

          // Sinkronkan juga pada modal detail jika sedang dibuka
          const modalStatusEl = document.getElementById('modalBookingStatus');
          if (modalStatusEl && document.getElementById('modalBookingNo')?.textContent === `#${String(b.no_booking).padStart(4, '0')}`) {
            modalStatusEl.innerHTML = renderStatusBadge(nextStatus, idBooking, true);
          }

          // Perbarui juga nominal denda pada baris tabel (otomatis denda 10% jika telat & belum dikembalikan)
          const tr = badgeEl ? badgeEl.closest('tr') : null;
          if (tr) {
            const dendaCell = tr.children[7]; // Index 7: kolom DENDA
            if (dendaCell && res.data) {
              const updatedDenda = (res.data.total_denda !== undefined) 
                ? Number(res.data.total_denda) 
                : (Number(res.data.denda_keterlambatan || 0) + Number(res.data.denda_kerusakan || 0));
              b.denda = updatedDenda;
              b.denda_formatted = 'Rp ' + updatedDenda.toLocaleString('id-ID');
              dendaCell.style.color = updatedDenda > 0 ? '#e11d48' : '#64748b';
              dendaCell.style.fontWeight = updatedDenda > 0 ? '700' : '500';
              dendaCell.textContent = b.denda_formatted;
            }
          }

          // Perbarui denda pada modal detail jika terbuka
          const modalDendaEl = document.getElementById('modalBookingDenda');
          if (modalDendaEl && document.getElementById('modalBookingNo')?.textContent === `#${String(b.no_booking).padStart(4, '0')}`) {
            modalDendaEl.textContent = b.denda_formatted || 'Rp 0';
            modalDendaEl.style.color = (b.denda > 0) ? '#e11d48' : '#64748b';
            modalDendaEl.style.fontWeight = (b.denda > 0) ? '700' : '500';
          }

          const labelMap = {
            'booking': 'BOOKING',
            'diambil': 'DIAMBIL',
            'selesai': 'SELESAI'
          };
          if (window.SanggaraModal && SanggaraModal.toast) {
            SanggaraModal.toast(`Status #${String(b.no_booking).padStart(4, '0')} diubah ke ${labelMap[nextStatus] || nextStatus.toUpperCase()}`, 'success');
          }
        } else {
          alert('Gagal mengubah status: ' + (res.message || 'Terjadi kesalahan'));
          if (badgeEl) {
            badgeEl.style.pointerEvents = 'auto';
            badgeEl.style.opacity = '1';
          }
        }
      } catch (err) {
        console.error('Gagal cycle status:', err);
        alert('Gagal mengubah status booking: ' + err.message);
        if (badgeEl) {
          badgeEl.style.pointerEvents = 'auto';
          badgeEl.style.opacity = '1';
        }
      }
    }

    // Load Data Booking dari Backend API
    async function loadBookingData(params = {}) {
      const tbody = document.getElementById('bookingTableBody');
      const emptyState = document.getElementById('bookingEmptyState');
      const countInfo = document.getElementById('bookingCountInfo');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="9" style="text-align:center; padding: 24px; color: #888;">Memuat data booking dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getBooking(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          rawBookingList = res.data;
          if (emptyState) emptyState.style.display = 'none';
          if (countInfo) countInfo.innerHTML = `Total Booking: <strong>${res.data.length}</strong>`;

    function openDeleteBookingById(idBooking) {
      const b = rawBookingList.find(item => Number(item.id_booking) === Number(idBooking));
      const label = b ? `#${String(b.no_booking).padStart(4, '0')} - ${b.nama_konsumen || ''}` : `#${idBooking}`;
      openDeleteBookingModal(idBooking, label);
    }

          tbody.innerHTML = res.data.map((b, idx) => `
            <tr>
              <td style="font-weight: 600; color: #666; text-align: center;">${idx + 1}</td>
              <td>
                <div style="font-weight: 700; color: #00b87c;">#${String(Number(b.no_booking || 0)).padStart(4, '0')}</div>
                <div style="font-size: 11.5px; color: #94a3b8;">${escapeHtml(b.no_nota || '-')}</div>
              </td>
              <td>
                <div style="font-weight: 600; color: #1e293b;">${escapeHtml(b.nama_konsumen)}</div>
                <div style="font-size: 11.5px; color: #64748b;">${escapeHtml(b.telepon || '-')}</div>
              </td>
              <td style="font-size: 12.5px; color: #334155;">${escapeHtml(b.pickup)}</td>
              <td style="font-size: 12.5px; color: #334155; font-weight: 600;">${escapeHtml(b.pakai)}</td>
              <td style="font-size: 12.5px; color: #334155;">${escapeHtml(b.pickin)}</td>
              <td>${renderStatusBadge(b.status, b.id_booking, true)}</td>
              <td style="font-size: 12.5px; font-weight: ${b.denda > 0 ? '700' : '500'}; color: ${b.denda > 0 ? '#e11d48' : '#64748b'};">
                ${escapeHtml(b.denda_formatted || 'Rp 0')}
              </td>
              <td style="text-align: center;">
                <div class="table-action-btns">
                  <!-- Tombol Kirim Notifikasi WA Customer -->
                  <button type="button" class="btn-action-icon btn-action-wa" onclick="kirimWaBookingRow(${Number(b.id_booking)}, this)" title="Kirim Notif &amp; Pengingat WhatsApp ke ${escapeHtml(b.telepon || 'Customer')}" aria-label="Kirim WhatsApp" style="color: #15803d; background: #f0fdf4;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                  </button>
                  <!-- Tombol Pengembalian Barang & Denda -->
                  <button type="button" class="btn-action-icon btn-action-return" onclick="openPengembalianModal(${Number(b.id_booking)})" title="Pengembalian Barang & Input Denda" aria-label="Kembalikan" style="color: #0d9488; background: #f0fdfa;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="9 14 4 9 9 4"></polyline><path d="M20 20v-7a4 4 0 0 0-4-4H4"></path></svg>
                  </button>
                  <!-- Tombol Lihat Detail -->
                  <button type="button" class="btn-action-icon btn-action-view" onclick="viewBooking(${Number(b.id_booking)})" title="Lihat Detail Booking" aria-label="Lihat">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                  </button>
                  <!-- Tombol Lihat Rincian Produk Sewa -->
                  <button type="button" class="btn-action-icon btn-action-products" onclick="openProdukSewaBookingModal(${Number(b.id_booking)})" title="Lihat Semua Produk Sewa (${Number(b.total_item || 1)} Item)" aria-label="Produk Sewa">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                  </button>
                  <!-- Tombol Edit Booking -->
                  <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditBookingModal(${Number(b.id_booking)})" title="Edit Data Booking" aria-label="Edit">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                  </button>
                  <!-- Tombol Hapus -->
                  <button type="button" class="btn-action-icon btn-action-delete" onclick="openDeleteBookingById(${Number(b.id_booking)})" title="Hapus Booking" aria-label="Hapus">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
                  </button>
                </div>
              </td>
            </tr>
          `).join('');
        } else {
          rawBookingList = [];
          tbody.innerHTML = '';
          if (emptyState) emptyState.style.display = 'flex';
          if (countInfo) countInfo.innerHTML = `Total Booking: <strong>0</strong>`;
        }
      } catch (err) {
        console.error('Gagal memuat booking:', err);
        tbody.innerHTML = `<tr><td colspan="9" style="text-align:center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend berjalan.</td></tr>`;
      }
    }

    function kirimWaBookingRow(idBooking, btnEl) {
      if (!idBooking) return;
      const b = rawBookingList.find(item => item.id_booking === idBooking);
      if (window.SanggaraNotifikasi && typeof SanggaraNotifikasi.openWaModal === 'function') {
        const kategori = b && String(b.status).toLowerCase() === 'diambil'
          ? (b.is_overdue ? 'overdue' : 'pengembalian')
          : 'pengambilan';
        const defaultMsg = SanggaraNotifikasi.buildDefaultReminderText({
          customerName: b ? b.nama_konsumen : 'Pelanggan',
          noBooking: b ? b.no_booking : idBooking,
          items: b ? b.item : 'Busana Sewa',
          kategori,
          pickup: b ? b.pickup : '-',
          pickin: b ? b.pickin : '-'
        });
        SanggaraNotifikasi.openWaModal({
          idBooking,
          customerName: b ? b.nama_konsumen : 'Pelanggan',
          customerPhone: b ? (b.telepon || '-') : '-',
          defaultMsg,
          tipe: kategori,
          triggerBtn: btnEl
        });
      }
    }

    // Modal: Lihat Detail Booking
    function viewBooking(id) {
      const b = rawBookingList.find(item => item.id_booking === id);
      if (!b) return;

      document.getElementById('modalBookingNo').textContent = `#${String(b.no_booking).padStart(4, '0')}`;
      document.getElementById('modalBookingNota').textContent = `No. Nota: ${b.no_nota || '-'}`;
      document.getElementById('modalKonsumenNama').textContent = b.nama_konsumen;
      document.getElementById('modalKonsumenTelepon').textContent = b.telepon || '-';
      document.getElementById('modalBookingItem').textContent = b.item || 'Busana Sewa';
      document.getElementById('modalBookingPickup').textContent = b.pickup;
      document.getElementById('modalBookingPakai').textContent = b.pakai;
      document.getElementById('modalBookingPickin').textContent = b.pickin;
      document.getElementById('modalBookingStatus').innerHTML = renderStatusBadge(b.status, b.id_booking, true);
      document.getElementById('modalBookingPembayaran').innerHTML = `<span class="badge ${b.status_pembayaran === 'LUNAS' ? 'badge-success' : 'badge-warning'}">${b.status_pembayaran || 'DP'}</span>`;
      document.getElementById('modalBookingTotal').textContent = b.total_tagihan_formatted || 'Rp 0';
      document.getElementById('modalBookingDenda').textContent = b.denda_formatted || 'Rp 0';

      const btnEdit = document.getElementById('btnEditFromDetailBooking');
      if (btnEdit) {
        btnEdit.onclick = () => {
          closeModal('detailBookingModal');
          openEditBookingModal(id);
        };
      }

      // Tombol Buka Rincian Produk Sewa dari Baris Item Busana
      const btnProdukInline = document.getElementById('btnLihatProdukInline');
      if (btnProdukInline) {
        btnProdukInline.onclick = () => {
          closeModal('detailBookingModal');
          openProdukSewaBookingModal(id);
        };
      }

      // Tombol Pengembalian Barang dari Modal Detail
      const btnKembali = document.getElementById('btnPengembalianFromDetailBooking');
      if (btnKembali) {
        btnKembali.onclick = () => {
          closeModal('detailBookingModal');
          openPengembalianModal(id);
        };
      }

      document.getElementById('detailBookingModal').classList.add('active');
    }

    // Modal 4: Buka Popup Card Rincian Semua Produk Disewa
    async function openProdukSewaBookingModal(id) {
      const b = rawBookingList.find(item => item.id_booking === id);
      const container = document.getElementById('produkSewaListContainer');
      if (!container) return;

      const noBookingStr = b ? `#${String(b.no_booking).padStart(4, '0')}` : `#${id}`;
      const namaKonsumen = b ? b.nama_konsumen : 'Konsumen';

      document.getElementById('modalProdukSewaSubtitle').textContent = `${noBookingStr} • ${namaKonsumen}`;
      document.getElementById('modalProdukSewaPeriode').textContent = b ? `${b.pickup} s/d ${b.pickin}` : '-';
      document.getElementById('modalProdukSewaStatus').innerHTML = b ? renderStatusBadge(b.status, b.id_booking, false) : '-';
      document.getElementById('modalProdukSewaTotalBiaya').textContent = b ? (b.total_tagihan_formatted || 'Rp 0') : 'Rp 0';
      document.getElementById('modalProdukSewaTotalItem').textContent = 'Memuat...';

      const btnEdit = document.getElementById('btnEditBookingFromProdukModal');
      if (btnEdit) {
        btnEdit.onclick = () => {
          closeModal('produkSewaBookingModal');
          openEditBookingModal(id);
        };
      }

      container.innerHTML = `
        <div style="text-align: center; padding: 24px; color: #64748b; font-size: 13px;">
          <svg style="animation: spin 1s linear infinite; display: inline-block; margin-bottom: 8px;" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#00b87c" stroke-width="2.5"><circle cx="12" cy="12" r="10" stroke-opacity="0.25"></circle><path d="M12 2a10 10 0 0 1 10 10"></path></svg>
          <div>Memuat rincian produk pesanan sewa...</div>
        </div>
      `;
      document.getElementById('produkSewaBookingModal').classList.add('active');

      try {
        const res = await SanggaraAPI.getBookingDetail(id);
        if (res.status === 'success' && res.data) {
          const booking = res.data;
          const details = booking.details || [];

          let totalQty = 0;
          details.forEach(d => { totalQty += (parseInt(d.jumlah) || 1); });
          document.getElementById('modalProdukSewaTotalItem').textContent = `${totalQty} Unit (${details.length} Jenis Produk)`;
          if (booking.total_biaya_sewa) {
            document.getElementById('modalProdukSewaTotalBiaya').textContent = 'Rp ' + Number(booking.total_biaya_sewa).toLocaleString('id-ID');
          }

          if (details.length === 0) {
            container.innerHTML = `
              <div style="text-align: center; padding: 24px 16px; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b;">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8" style="margin-bottom: 8px;"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg>
                <div style="font-weight: 600; color: #475569;">Belum ada rincian produk sewa</div>
                <div style="font-size: 12px; margin-top: 4px;">Produk sewa pada booking ini belum dicatat dalam rincian pesanan.</div>
              </div>
            `;
            return;
          }

          container.innerHTML = details.map((d, index) => {
            const prod = d.produk || {};
            const kat = prod.kategori ? prod.kategori.nama_kategori : (prod.nama_kategori || 'Busana');
            let foto = prod.foto;
            if (foto && !foto.startsWith('http') && !foto.startsWith('/')) {
              foto = '/' + foto;
            }
            const thumbHtml = foto 
              ? `<img src="${escapeHtml(foto)}" alt="${escapeHtml(prod.nama_produk || 'Produk')}" onerror="this.onerror=null; this.parentElement.innerHTML='<span style=\\'font-weight:800; color:#00b87c; font-size:16px;\\'>S</span>';">`
              : `<span style="font-weight: 800; color: #00b87c; font-size: 16px;">S</span>`;
            const subtotal = d.subtotal ? ('Rp ' + Number(d.subtotal).toLocaleString('id-ID')) : (d.harga_satuan ? 'Rp ' + Number(d.harga_satuan * (d.jumlah || 1)).toLocaleString('id-ID') : '-');
            const rate = d.harga_satuan ? ('@ Rp ' + Number(d.harga_satuan).toLocaleString('id-ID') + '/hari') : '';
            const kondisiAmbil = d.kondisi_ambil ? `Ambil: <strong>${escapeHtml(d.kondisi_ambil)}</strong>` : '';
            const kondisiKembali = d.kondisi_kembali ? `Kembali: <strong>${escapeHtml(d.kondisi_kembali)}</strong>` : '';
            const kondisiText = [kondisiAmbil, kondisiKembali].filter(Boolean).join(' &bull; ');

            return `
              <div class="produk-sewa-item-card">
                <div class="produk-sewa-thumb">
                  ${thumbHtml}
                </div>
                <div class="produk-sewa-info">
                  <h5 class="produk-sewa-name" title="${escapeHtml(prod.nama_produk || d.catatan || 'Produk Sewa')}">
                    ${escapeHtml(prod.nama_produk || d.catatan || 'Busana / Produk Sewa')}
                  </h5>
                  <div class="produk-sewa-meta">
                    <span class="badge badge-info" style="font-size: 10.5px; padding: 2px 7px;">${escapeHtml(kat)}</span>
                    ${prod.kode_produk ? `<span style="color: #94a3b8; font-weight: 500;">#${escapeHtml(prod.kode_produk)}</span>` : ''}
                    ${prod.kualitas ? `<span style="color: #64748b;">&bull; ${escapeHtml(prod.kualitas)}</span>` : ''}
                  </div>
                  ${kondisiText ? `<div class="produk-sewa-kondisi">${kondisiText}</div>` : ''}
                </div>
                <div class="produk-sewa-pricing">
                  <div class="produk-sewa-qty">${Number(d.jumlah || 1)} Unit</div>
                  <div class="produk-sewa-subtotal">${escapeHtml(subtotal)}</div>
                  ${rate ? `<div class="produk-sewa-rate">${escapeHtml(rate)}</div>` : ''}
                </div>
              </div>
            `;
          }).join('');
        } else {
          container.innerHTML = `
            <div style="text-align: center; padding: 18px; color: #e11d48; font-size: 13px;">
              Gagal memuat rincian produk: ${escapeHtml(res.message || 'Data tidak ditemukan')}
            </div>
          `;
        }
      } catch (err) {
        console.error('Gagal mengambil detail produk booking:', err);
        container.innerHTML = `
          <div style="text-align: center; padding: 18px; color: #e11d48; font-size: 13px;">
            Terjadi kesalahan saat memuat data: ${escapeHtml(err.message)}
          </div>
        `;
      }
    }

    // Helper Konversi Tanggal ke Format YYYY-MM-DD untuk Input Date
    function formatToInputDate(val) {
      if (!val || val === '-') return '';
      if (val.includes('T')) return val.split('T')[0];
      if (val.includes('/')) {
        const parts = val.split('/');
        if (parts.length === 3) {
          return `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
        }
      }
      return val;
    }

    // Modal: Buka Form Edit Data Booking
    async function openEditBookingModal(id) {
      try {
        let b = rawBookingList.find(item => item.id_booking === id);
        let fullDetail = null;
        try {
          const res = await SanggaraAPI.getBookingDetail(id);
          if (res.status === 'success' && res.data) {
            fullDetail = res.data;
          }
        } catch (_) {}

        if (!b && !fullDetail) return;

        document.getElementById('editBookingId').value = id;
        document.getElementById('editBookingNoTitle').textContent = `#${String(b ? b.no_booking : fullDetail.no_booking).padStart(4, '0')}`;
        document.getElementById('editBookingNotaTitle').textContent = `No. Nota: ${(b ? b.no_nota : fullDetail.no_nota) || '-'}`;
        document.getElementById('editBookingKonsumenTitle').textContent = (b ? b.nama_konsumen : (fullDetail.pelanggan ? fullDetail.pelanggan.nama_pelanggan : 'Pelanggan'));
        document.getElementById('editBookingTeleponTitle').textContent = (b ? b.telepon : (fullDetail.pelanggan ? fullDetail.pelanggan.no_telepon : '-')) || '-';
        document.getElementById('editBookingItemTitle').textContent = (b ? b.item : 'Busana Sewa') || '-';

        // Tanggal
        const rawPickup = fullDetail ? fullDetail.tgl_ambil : b.pickup;
        const rawPakai = fullDetail ? fullDetail.tgl_pakai : b.pakai;
        const rawPickin = fullDetail ? fullDetail.tgl_kembali_rencana : b.pickin;

        document.getElementById('editBookingPickup').value = formatToInputDate(rawPickup);
        document.getElementById('editBookingPakai').value = formatToInputDate(rawPakai);
        document.getElementById('editBookingPickin').value = formatToInputDate(rawPickin);

        // Status Sewa
        const currentStatus = (b ? b.status : fullDetail.status_sewa || '').toLowerCase();
        document.getElementById('editBookingStatusSewa').value = (currentStatus === 'kembali' ? 'selesai' : currentStatus) || 'booking';

        // Status Pembayaran
        const currentBayar = (b ? b.status_pembayaran : fullDetail.status_pembayaran || 'DP').toUpperCase();
        document.getElementById('editBookingStatusPembayaran').value = currentBayar === 'LUNAS' ? 'LUNAS' : 'DP';

        // Denda & Catatan
        let currentDenda = fullDetail ? (fullDetail.total_denda !== undefined ? fullDetail.total_denda : (fullDetail.denda_keterlambatan || 0)) : (b ? (b.denda || 0) : 0);
        
        // Denda otomatis 10% jika telat dan status belum selesai
        if (currentDenda === 0 && currentStatus !== 'selesai' && rawPickin) {
          const pickinDate = new Date(formatToInputDate(rawPickin) + 'T00:00:00');
          const today = new Date();
          today.setHours(0, 0, 0, 0);
          if (today > pickinDate) {
            const nominal = (fullDetail ? fullDetail.total_tagihan : (b ? b.total_tagihan : 0)) || 0;
            currentDenda = Math.round(nominal * 0.10);
          }
        }
        document.getElementById('editBookingDenda').value = currentDenda;
        document.getElementById('editBookingCatatan').value = fullDetail ? (fullDetail.catatan || '') : '';

        // Setup listener perubahan tanggal pakai -> otomatis pickup = H-1, pickin = H+1
        setupEditDateAutoCalc();

        document.getElementById('editBookingModal').classList.add('active');
      } catch (err) {
        console.error('Gagal membuka form edit booking:', err);
        alert('Gagal memuat formulir edit: ' + err.message);
      }
    }

    // Listener Auto-Calculation Tanggal Sewa 1 Hari & Denda 10%
    function setupEditDateAutoCalc() {
      const pakaiInput = document.getElementById('editBookingPakai');
      const pickupInput = document.getElementById('editBookingPickup');
      const pickinInput = document.getElementById('editBookingPickin');

      const onPakaiChanged = () => {
        if (!pakaiInput) return;
        const val = pakaiInput.value;
        if (!val) return;
        const d = new Date(val + 'T00:00:00');
        if (isNaN(d.getTime())) return;

        const dPickup = new Date(d);
        dPickup.setDate(dPickup.getDate() - 1);
        const dPickin = new Date(d);
        dPickin.setDate(dPickin.getDate() + 1);

        const toYmd = dt => {
          const y = dt.getFullYear();
          const m = String(dt.getMonth() + 1).padStart(2, '0');
          const day = String(dt.getDate()).padStart(2, '0');
          return `${y}-${m}-${day}`;
        };

        if (pickupInput) pickupInput.value = toYmd(dPickup);
        if (pickinInput) pickinInput.value = toYmd(dPickin);

        checkAutoDendaInModal();
      };

      if (pakaiInput && !pakaiInput.dataset.listenerBound) {
        pakaiInput.dataset.listenerBound = 'true';
        pakaiInput.addEventListener('change', onPakaiChanged);
        pakaiInput.addEventListener('input', onPakaiChanged);
      }

      const statusSelect = document.getElementById('editBookingStatusSewa');
      if (statusSelect && !statusSelect.dataset.listenerBound) {
        statusSelect.dataset.listenerBound = 'true';
        statusSelect.addEventListener('change', function() {
          checkAutoDendaInModal();
        });
      }
    }

    function checkAutoDendaInModal() {
      const status = (document.getElementById('editBookingStatusSewa')?.value || '').toLowerCase();
      const pickinVal = document.getElementById('editBookingPickin')?.value;
      const dendaInput = document.getElementById('editBookingDenda');
      if (!dendaInput) return;

      if (status === 'selesai') {
        // Jika sudah dikembalikan tepat waktu
        dendaInput.value = 0;
        return;
      }

      if (pickinVal) {
        const pickinDate = new Date(pickinVal + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (today > pickinDate) {
          const bookingId = document.getElementById('editBookingId')?.value;
          const b = rawBookingList.find(x => String(x.id_booking) === String(bookingId));
          const nominal = b ? (b.total_tagihan || 0) : 0;
          if (nominal > 0) {
            dendaInput.value = Math.round(nominal * 0.10);
          }
        } else {
          dendaInput.value = 0;
        }
      }
    }

    // Submit Perubahan Data Booking
    async function submitEditBooking(e) {
      e.preventDefault();
      const id = document.getElementById('editBookingId').value;
      const btn = document.getElementById('btnSubmitEditBooking');
      const originalText = btn.textContent;
      btn.textContent = 'Menyimpan...';
      btn.disabled = true;

      const payload = {
        tgl_ambil: document.getElementById('editBookingPickup').value,
        tgl_pakai: document.getElementById('editBookingPakai').value,
        tgl_kembali_rencana: document.getElementById('editBookingPickin').value,
        status_sewa: document.getElementById('editBookingStatusSewa').value,
        status_pembayaran: document.getElementById('editBookingStatusPembayaran').value,
        denda_keterlambatan: parseFloat(document.getElementById('editBookingDenda').value) || 0,
        catatan: document.getElementById('editBookingCatatan').value.trim()
      };

      try {
        const res = await SanggaraAPI.updateBooking(id, payload);
        if (res.status === 'success') {
          if (window.SanggaraModal && SanggaraModal.toast) {
            SanggaraModal.toast('Data booking berhasil diperbarui', 'success');
          } else {
            alert('Data booking berhasil diperbarui');
          }
          closeModal('editBookingModal');
          loadBookingData(getCurrentParams());
        } else {
          alert('Gagal memperbarui: ' + (res.message || 'Terjadi kesalahan'));
        }
      } catch (err) {
        alert('Error: ' + err.message);
      } finally {
        btn.textContent = originalText;
        btn.disabled = false;
      }
    }

    // Modal: Buka Konfirmasi Hapus
    function openDeleteBookingModal(id, label) {
      deleteTargetId = id;
      document.getElementById('deleteBookingLabel').textContent = label;
      document.getElementById('deleteBookingModal').classList.add('active');
    }

    // Konfirmasi Eksekusi Hapus
    document.getElementById('btnConfirmDeleteBooking').addEventListener('click', async () => {
      if (!deleteTargetId) return;
      try {
        const res = await SanggaraAPI.deleteBooking(deleteTargetId);
        if (res.status === 'success') {
          closeModal('deleteBookingModal');
          // Reload data
          loadBookingData(getCurrentParams());
        } else {
          alert('Gagal menghapus booking: ' + (res.message || 'Terjadi kesalahan'));
        }
      } catch (e) {
        alert('Gagal menghapus booking: ' + e.message);
      }
    });

    // Helper Params Filter
    function getCurrentParams() {
      const params = {};
      const searchVal = document.getElementById('searchBookingInput').value.trim();
      const filterVal = document.getElementById('filterMonthYear').value;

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
    document.getElementById('searchBookingInput').addEventListener('input', () => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => {
        loadBookingData(getCurrentParams());
      }, 350);
    });

    document.getElementById('filterMonthYear').addEventListener('change', () => {
      loadBookingData(getCurrentParams());
    });

    // =========================================================================
    // MODAL PENGEMBALIAN BARANG & INPUT DENDA (20% Keterlambatan, Kerusakan, Kehilangan)
    // =========================================================================
    let currentPengembalianBooking = null;

    async function openPengembalianModal(idBooking) {
      try {
        const res = await SanggaraAPI.getBookingDetail(idBooking);
        if (res.status !== 'success' || !res.data) {
          alert('Gagal memuat detail booking');
          return;
        }

        const b = res.data;
        currentPengembalianBooking = b;

        document.getElementById('kembaliBookingId').value = b.id_booking;
        document.getElementById('pengembalianSubtitle').textContent = `#${String(b.no_booking).padStart(4, '0')} • ${b.no_nota || '-'}`;
        document.getElementById('kembaliKonsumenNama').textContent = b.pelanggan ? b.pelanggan.nama_pelanggan : 'Umum';
        document.getElementById('kembaliKonsumenPhone').textContent = b.pelanggan ? (b.pelanggan.no_telepon || '-') : '-';
        
        const tglRencana = b.tgl_kembali_rencana ? new Date(b.tgl_kembali_rencana).toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) : '-';
        document.getElementById('kembaliTglRencana').textContent = tglRencana;

        const isOverdue = b.is_overdue || false;
        const daysOverdue = b.days_overdue || 0;
        const overdueBadge = document.getElementById('kembaliOverdueBadge');
        if (isOverdue) {
          overdueBadge.innerHTML = `<span class="badge badge-danger" style="font-size: 11px;">⚠️ Lewat ${daysOverdue} Hari (Denda 20%)</span>`;
        } else {
          overdueBadge.innerHTML = `<span class="badge badge-success" style="font-size: 11px;">✓ Tepat Waktu</span>`;
        }

        // Render Units List (Shadcn segmented condition selector, zero native dropdown overlap)
        const unitContainer = document.getElementById('kembaliUnitsList');
        const details = b.details || [];
        if (details.length > 0) {
          unitContainer.innerHTML = details.map((d, idx) => {
            const uName = d.nama_unit || (d.unit ? d.unit.nama_unit : `Unit ${idx + 1}`);
            const pName = d.produk ? d.produk.nama_produk : 'Item Busana';
            const spec = d.unit ? (d.unit.detail_spesifikasi || '') : '';
            const currKondisi = d.kondisi_kembali || (d.unit ? d.unit.kondisi : 'Baik') || 'Baik';

            return `
              <div class="kembali-unit-row" data-detail-id="${Number(d.id_detail)}" data-unit-id="${Number(d.id_unit || 0) || ''}">
                <div class="kembali-unit-meta">
                  <div class="kembali-unit-title">${escapeHtml(pName)}</div>
                  <div class="kembali-unit-spec">${escapeHtml(uName)}${spec ? ' &bull; ' + escapeHtml(spec) : ''}</div>
                </div>
                <input type="hidden" class="unit-kondisi-select" value="${escapeHtml(currKondisi)}">
                <div class="kondisi-segmented-grid" role="group" aria-label="Kondisi pengembalian unit">
                  <button type="button" class="kondisi-pill-btn ${currKondisi === 'Baik' ? 'active-Baik' : ''}" onclick="selectUnitKondisi(this, 'Baik')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>Baik (Siap Sewa)</span>
                  </button>
                  <button type="button" class="kondisi-pill-btn ${currKondisi === 'Rusak' ? 'active-Rusak' : ''}" onclick="selectUnitKondisi(this, 'Rusak')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                    <span>Rusak</span>
                  </button>
                  <button type="button" class="kondisi-pill-btn ${currKondisi === 'Hilang' ? 'active-Hilang' : ''}" onclick="selectUnitKondisi(this, 'Hilang')">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    <span>Hilang</span>
                  </button>
                </div>
              </div>
            `;
          }).join('');
        } else {
          unitContainer.innerHTML = `<div style="font-size: 12px; color: #71717a; text-align: center; padding: 12px; border: 1px dashed #e4e4e7; border-radius: 8px;">Tidak ada detail barang</div>`;
        }

        // Set Denda Keterlambatan Otomatis 20%
        const nominalBarang = Number(b.subtotal_produk || b.total_tagihan || 0);
        let dendaTelatOtomatis = 0;
        if (isOverdue) {
          dendaTelatOtomatis = Math.round(nominalBarang * 0.20);
        }
        const inputTelat = document.getElementById('inputDendaKeterlambatan');
        inputTelat.value = dendaTelatOtomatis;
        document.getElementById('kembaliTelatHint').textContent = isOverdue 
          ? `Terlambat ${daysOverdue} hari: Denda 20% x Rp ${nominalBarang.toLocaleString('id-ID')} = Rp ${dendaTelatOtomatis.toLocaleString('id-ID')}`
          : 'Baju dikembalikan tepat waktu (Rp 0)';

        // Set Kerusakan & Kehilangan
        document.getElementById('inputDendaKerusakan').value = b.denda_kerusakan || '';
        document.getElementById('inputDendaKehilangan').value = b.denda_kehilangan || '';
        document.getElementById('inputKeteranganDenda').value = b.keterangan_denda || '';

        recalcTotalDenda();

        document.getElementById('pengembalianBookingModal').classList.add('active');
      } catch (err) {
        console.error('Gagal membuka modal pengembalian:', err);
        alert('Gagal memuat data pengembalian: ' + err.message);
      }
    }

    function selectUnitKondisi(btnEl, val) {
      const row = btnEl.closest('.kembali-unit-row');
      if (!row) return;

      row.querySelectorAll('.kondisi-pill-btn').forEach(b => {
        b.classList.remove('active-Baik', 'active-Rusak', 'active-Hilang');
      });
      btnEl.classList.add('active-' + val);

      const hiddenInput = row.querySelector('.unit-kondisi-select');
      if (hiddenInput) {
        hiddenInput.value = val;
        onUnitKondisiChange(hiddenInput);
      }
    }

    function onUnitKondisiChange(selectEl) {
      const val = selectEl.value;
      if (val === 'Rusak') {
        const inputRusak = document.getElementById('inputDendaKerusakan');
        if (!inputRusak.value || Number(inputRusak.value) === 0) {
          inputRusak.value = 50000;
          inputRusak.focus();
        }
      } else if (val === 'Hilang') {
        const inputHilang = document.getElementById('inputDendaKehilangan');
        if (!inputHilang.value || Number(inputHilang.value) === 0) {
          inputHilang.value = 100000;
          inputHilang.focus();
        }
      }
      recalcTotalDenda();
    }

    function recalcTotalDenda() {
      const telat = Number(document.getElementById('inputDendaKeterlambatan').value) || 0;
      const rusak = Number(document.getElementById('inputDendaKerusakan').value) || 0;
      const hilang = Number(document.getElementById('inputDendaKehilangan').value) || 0;
      const total = telat + rusak + hilang;

      document.getElementById('displayTotalDenda').textContent = 'Rp ' + total.toLocaleString('id-ID');

      const secBayar = document.getElementById('sectionPembayaranDenda');
      const inputUang = document.getElementById('inputUangDiterimaDenda');
      if (total > 0) {
        secBayar.style.display = 'block';
        if (!inputUang.value || Number(inputUang.value) < total) {
          inputUang.value = total;
        }
      } else {
        secBayar.style.display = 'none';
        inputUang.value = 0;
      }
      recalcKembalianDenda();
    }

    function toggleBayarDendaSection() {
      const isChecked = document.getElementById('checkBayarDenda').checked;
      const box = document.getElementById('boxBayarDendaDetail');
      const rowK = document.getElementById('rowKembalianDenda');
      if (box) box.style.display = isChecked ? 'grid' : 'none';
      if (rowK) rowK.style.display = isChecked ? 'flex' : 'none';
    }

    function recalcKembalianDenda() {
      const telat = Number(document.getElementById('inputDendaKeterlambatan').value) || 0;
      const rusak = Number(document.getElementById('inputDendaKerusakan').value) || 0;
      const hilang = Number(document.getElementById('inputDendaKehilangan').value) || 0;
      const totalDenda = telat + rusak + hilang;

      const uangDiterima = Number(document.getElementById('inputUangDiterimaDenda').value) || 0;
      const kembalian = Math.max(0, uangDiterima - totalDenda);
      document.getElementById('valKembalianDenda').textContent = 'Rp ' + kembalian.toLocaleString('id-ID');
    }

    async function submitPengembalianBooking(event) {
      event.preventDefault();
      const idBooking = document.getElementById('kembaliBookingId').value;
      if (!idBooking) return;

      const btnSubmit = document.getElementById('btnSubmitPengembalian');
      const originalText = btnSubmit ? btnSubmit.textContent : 'Selesai';
      if (btnSubmit) {
        btnSubmit.disabled = true;
        btnSubmit.textContent = 'Memproses Pengembalian...';
      }

      // Kumpulkan data kondisi unit
      const unitRows = document.querySelectorAll('.kembali-unit-row');
      const unitsPayload = Array.from(unitRows).map(row => ({
        id_detail: parseInt(row.getAttribute('data-detail-id')),
        id_unit: parseInt(row.getAttribute('data-unit-id')) || null,
        kondisi_kembali: row.querySelector('.unit-kondisi-select')?.value || 'Baik'
      }));

      const dendaTelat = Number(document.getElementById('inputDendaKeterlambatan').value) || 0;
      const dendaRusak = Number(document.getElementById('inputDendaKerusakan').value) || 0;
      const dendaHilang = Number(document.getElementById('inputDendaKehilangan').value) || 0;
      const keteranganDenda = document.getElementById('inputKeteranganDenda').value.trim();

      const bayarDenda = document.getElementById('checkBayarDenda')?.checked || false;
      const metodeBayar = document.getElementById('selectMetodeBayarDenda')?.value || 'TUNAI';
      const uangDiterima = Number(document.getElementById('inputUangDiterimaDenda')?.value) || (dendaTelat + dendaRusak + dendaHilang);

      const payload = {
        denda_keterlambatan: dendaTelat,
        denda_kerusakan: dendaRusak,
        denda_kehilangan: dendaHilang,
        keterangan_denda: keteranganDenda,
        units: unitsPayload,
        bayar_denda: bayarDenda,
        metode_bayar_denda: metodeBayar,
        uang_diterima_denda: uangDiterima,
      };

      try {
        const res = await SanggaraAPI.kembalikanBooking(idBooking, payload);
        if (res.status === 'success') {
          closeModal('pengembalianBookingModal');
          if (window.SanggaraModal && SanggaraModal.toast) {
            SanggaraModal.toast('Pengembalian barang berhasil dicatat! Status selesai & unit siap disewa kembali.', 'success');
          } else {
            alert('Pengembalian barang berhasil dicatat!');
          }
          await loadBookingData();
        } else {
          alert('Gagal memproses pengembalian: ' + (res.message || 'Terjadi kesalahan'));
        }
      } catch (err) {
        console.error('Error pengembalian:', err);
        alert('Gagal memproses pengembalian: ' + err.message);
      } finally {
        if (btnSubmit) {
          btnSubmit.disabled = false;
          btnSubmit.textContent = originalText;
        }
      }
    }

    // Inisialisasi saat halaman selesai dimuat
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', () => {
        setupEditDateAutoCalc();
        loadBookingData();
      });
    } else {
      setupEditDateAutoCalc();
      loadBookingData();
    }
  </script>
</body>
</html>
