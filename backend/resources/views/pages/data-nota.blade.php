<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Nota - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/data-nota.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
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
            <div class="title-with-breadcrumb">
              <div class="title-header-group">
                <h2 class="card-title" style="font-size: 22px;">Data nota</h2>
                <span class="icon-hint" title="Bantuan">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                </span>
                <span class="icon-fav" title="Favorit">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
                </span>
              </div>
              <span class="breadcrumb-path">Booking/Nota/</span>
            </div>

            <div class="data-nota-actions">
              <a href="{{ url('/pesanan-tabel') }}" class="btn-pesanan-link">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line><path d="M16 10a4 4 0 0 1-8 0"></path></svg>
                <span>Pesanan</span>
              </a>

              <div class="select-filter-wrapper">
                <div class="filter-badge-btn">Filter</div>
                <select class="filter-select" id="filterSelect" onchange="handleFilterNota(this.value)">
                  <option value="SEMUA">Bulan & Tahun (Semua)</option>
                  <option value="11">November 2026</option>
                  <option value="12">Desember 2026</option>
                  <option value="LUNAS">Status: LUNAS</option>
                  <option value="DP">Status: DP</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Toolbar Search -->
          <div class="page-toolbar">
            <div class="search-input-wrapper" style="width: 320px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" class="search-input" id="searchNotaInput" placeholder="Cari no nota, customer, kasir ..." oninput="handleSearchNota(this.value)">
            </div>
          </div>

          <!-- Data Table -->
          <div class="table-responsive">
            <table class="data-table data-nota-table">
              <thead>
                <tr>
                  <th>NO.NOTA</th>
                  <th>NO.BOOKING</th>
                  <th>WAKTU</th>
                  <th>KASIR</th>
                  <th>CUSTOMER</th>
                  <th>TOTAL DP</th>
                  <th>TOTAL TAGIHAN</th>
                  <th>BAYAR</th>
                  <th>SISA TAGIHAN</th>
                  <th>METODE BAYAR</th>
                  <th>STATUS</th>
                  <th>AKSI</th>
                </tr>
              </thead>
              <tbody id="dataNotaTbody">
                <tr><td colspan="12" style="text-align: center; padding: 28px; color: #94a3b8; font-weight: 500;">Memuat data nota transaksi...</td></tr>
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

  <!-- Custom Pelunasan Modal (Identik Sesuai Desain Sanggara) -->
  <div class="modal-backdrop" id="bayarModalBackdrop" style="display: none;">
    <div class="bayar-modal-card" role="dialog" aria-modal="true">
      <!-- Header Row -->
      <div class="bayar-modal-header">
        <span class="bayar-modal-title">Total Pembayaran:</span>
        <div style="display: flex; align-items: center; gap: 8px;">
          <span class="bayar-modal-amount" id="modalTagihanVal">Rp 281.250</span>
          <button type="button" class="btn-modal-close" onclick="closeBayarModal()" aria-label="Tutup Modal">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
          </button>
        </div>
      </div>

      <!-- Input Card Box -->
      <div class="bayar-input-card">
        <div class="bayar-input-label">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
          <span>UANG YANG DIBAYARKAN:</span>
        </div>

        <input type="text" class="bayar-text-input" id="modalUangInput" value="Rp 281.250" oninput="handleModalMoneyInput(this)">

        <div class="bayar-change-row">
          <span class="change-label">Kembalian Customer:</span>
          <span class="change-amount" id="modalKembalianVal">Rp 0</span>
        </div>
      </div>

      <!-- Payment Method Selection -->
      <div class="bayar-methods-row">
        <button type="button" class="method-option-pill active" onclick="selectModalMethod(this, 'Tunai')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
          <span>Tunai</span>
        </button>

        <button type="button" class="method-option-pill" onclick="selectModalMethod(this, 'BANK')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="21" x2="21" y2="21"></line><line x1="3" y1="10" x2="21" y2="10"></line><polyline points="5 6 12 3 19 6"></polyline><line x1="4" y1="10" x2="4" y2="21"></line><line x1="20" y1="10" x2="20" y2="21"></line><line x1="8" y1="14" x2="8" y2="17"></line><line x1="12" y1="14" x2="12" y2="17"></line><line x1="16" y1="14" x2="16" y2="17"></line></svg>
          <span>BANK</span>
        </button>

        <button type="button" class="method-option-pill" onclick="selectModalMethod(this, 'QRIS')">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          <span>QRIS</span>
        </button>
      </div>

      <!-- Tombol Bayar -->
      <button type="button" class="btn-modal-pay-submit" onclick="submitModalPelunasan()">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
        <span>Bayar</span>
      </button>
    </div>
  </div>

  <!-- Popup Pilihan Nota (Nota DP vs Nota Pelunasan) -->
  <div class="modal-backdrop" id="detailChoiceModalBackdrop" style="display: none;">
    <div class="bayar-modal-card" role="dialog" aria-modal="true" style="max-width: 460px;">
      <div class="bayar-modal-header" style="align-items: flex-start;">
        <div>
          <span class="bayar-modal-title" style="display: block; font-size: 16px;">Pilih Nota Transaksi</span>
          <span id="detailChoiceSubtitle" style="font-size: 12px; color: #64748b; font-weight: 500;">Transaksi menggunakan DP & Pelunasan</span>
        </div>
        <button type="button" class="btn-modal-close" onclick="closeDetailChoiceModal()" aria-label="Tutup Modal">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <div id="detailChoiceCardsContainer" style="display: flex; flex-direction: column; gap: 10px;">
        <!-- Diisi dinamis oleh openDetailChoiceModal() -->
      </div>
    </div>
  </div>

  <script>
    let currentBookingId = 2;
    let currentTagihan = 281250;
    let selectedMethod = 'Tunai';
    let searchDebounceTimer = null;
    let allNotaRows = [];

    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    // Memuat data real dari Backend Laravel API
    async function loadDataNota(filters = {}) {
      const tbody = document.querySelector('.data-nota-table tbody');
      if (!tbody) return;

      try {
        const res = await SanggaraAPI.getNotaList(filters);
        if (res.status === 'success' && Array.isArray(res.data)) {
          allNotaRows = res.data;
          renderTableRows(res.data);
        }
      } catch (err) {
        console.error('Gagal mengambil data nota dari API:', err);
        tbody.innerHTML = `<tr><td colspan="12" style="text-align: center; padding: 28px; color: #ef4444; font-weight: 500;">Gagal memuat data nota dari server. Pastikan server backend aktif.</td></tr>`;
      }
    }

    function renderTableRows(data) {
      const tbody = document.querySelector('.data-nota-table tbody');
      if (!tbody) return;
      tbody.innerHTML = '';

      if (data.length === 0) {
        tbody.innerHTML = `<tr><td colspan="12" style="text-align: center; padding: 28px; color: #94a3b8; font-weight: 500;">Tidak ada data nota transaksi yang sesuai filter.</td></tr>`;
        return;
      }

      data.forEach(row => {
        const tr = document.createElement('tr');
        tr.id = `rowBooking${row.id_booking}`;
        const isLunas = row.status === 'LUNAS';

        let metodeCellHtml = `<span class="badge-metode-pill pill-single">${row.metode_bayar || 'TUNAI'}</span>`;
        if (row.metode_bayar_dp && row.metode_bayar_pelunasan) {
          metodeCellHtml = `
            <div class="metode-cell-wrapper">
              <span class="badge-metode-pill pill-dp" title="Metode Pembayaran DP">${row.metode_bayar_dp} <small>(DP)</small></span>
              <span class="badge-metode-separator">+</span>
              <span class="badge-metode-pill pill-pelunasan" title="Metode Pembayaran Pelunasan">${row.metode_bayar_pelunasan} <small>(LUNAS)</small></span>
            </div>
          `;
        } else if (row.metode_bayar_dp) {
          metodeCellHtml = `
            <div class="metode-cell-wrapper">
              <span class="badge-metode-pill pill-dp" title="Metode Pembayaran DP">${row.metode_bayar_dp} <small>(DP)</small></span>
            </div>
          `;
        }

        const detailBtnHtml = row.has_dp_flow
          ? `<button type="button" id="linkDetailRow${Number(row.id_booking)}" class="pill-action pill-detail" onclick="openDetailChoiceModal(${Number(row.id_booking)})">DETAIL</button>`
          : `<a href="{{ url('/nota') }}?id=${Number(row.id_booking)}" id="linkDetailRow${Number(row.id_booking)}" class="pill-action pill-detail">DETAIL</a>`;

        tr.innerHTML = `
          <td class="cell-bold">${escapeHtml(row.no_nota)}</td>
          <td>${escapeHtml(row.no_booking)}</td>
          <td>${escapeHtml(row.waktu)}</td>
          <td class="cell-bold">${escapeHtml(row.kasir)}</td>
          <td class="cell-bold">${escapeHtml(row.customer)}</td>
          <td>${escapeHtml(row.total_dp_formatted)}</td>
          <td>${escapeHtml(row.total_tagihan_formatted)}</td>
          <td id="row${Number(row.id_booking)}BayarVal">${escapeHtml(row.bayar_formatted)}</td>
          <td id="row${Number(row.id_booking)}SisaVal">${escapeHtml(row.sisa_tagihan_formatted)}</td>
          <td id="row${Number(row.id_booking)}MetodeVal">${metodeCellHtml}</td>
          <td class="cell-bold" id="row${Number(row.id_booking)}StatusVal">${escapeHtml(row.status)}</td>
          <td>
            <div class="actions-cell-pills" id="row${Number(row.id_booking)}ActionContainer">
              ${isLunas 
                ? `<span class="pill-action pill-lunas">LUNAS</span>`
                : `<button type="button" class="pill-action pill-bayar" id="btnBayarRow${Number(row.id_booking)}" onclick="openBayarModalById(${Number(row.id_booking)})">BAYAR</button>`
              }
              ${detailBtnHtml}
            </div>
          </td>
        `;
        tbody.appendChild(tr);
      });
    }

    function openBayarModalById(idBooking) {
      const row = allNotaRows.find(r => Number(r.id_booking) === Number(idBooking));
      if (!row) return;
      openBayarModal(row.no_nota, row.id_booking, row.sisa_tagihan, row.customer);
    }

    function openDetailChoiceModal(idBooking) {
      const row = allNotaRows.find(r => Number(r.id_booking) === Number(idBooking));
      if (!row) {
        window.location.href = `{{ url('/nota') }}?id=${idBooking}`;
        return;
      }

      const subtitle = document.getElementById('detailChoiceSubtitle');
      if (subtitle) {
        subtitle.textContent = `${row.no_nota} • ${row.customer} (Total ${row.total_tagihan_formatted})`;
      }

      const container = document.getElementById('detailChoiceCardsContainer');
      const metodeDp = row.metode_bayar_dp || 'TUNAI';
      const dpCardHtml = `
        <a href="{{ url('/nota') }}?id=${Number(row.id_booking)}&type=dp" class="nota-choice-card">
          <div class="nota-choice-info">
            <span class="nota-choice-title">1. Nota Pembayaran DP (Uang Muka)</span>
            <span class="nota-choice-sub">Dibayar: ${escapeHtml(row.total_dp_formatted)} &bull; Metode: ${escapeHtml(metodeDp)}</span>
          </div>
          <span class="nota-choice-badge dp">NOTA DP</span>
        </a>
      `;

      let pelunasanCardHtml = '';
      if (row.has_pelunasan || row.status === 'LUNAS') {
        const metodeLunas = row.metode_bayar_pelunasan || 'TUNAI';
        const pelunasanAmt = row.pelunasan_nominal_formatted || formatRupiah(Math.max(0, row.total_tagihan - row.total_dp));
        pelunasanCardHtml = `
          <a href="{{ url('/nota') }}?id=${Number(row.id_booking)}&type=pelunasan" class="nota-choice-card">
            <div class="nota-choice-info">
              <span class="nota-choice-title">2. Nota Pelunasan (Lunas 100%)</span>
              <span class="nota-choice-sub">Pelunasan: ${escapeHtml(pelunasanAmt)} &bull; Metode: ${escapeHtml(metodeLunas)}</span>
            </div>
            <span class="nota-choice-badge lunas">NOTA LUNAS</span>
          </a>
        `;
      } else {
        pelunasanCardHtml = `
          <button type="button" class="nota-choice-card pending-lunas" onclick="closeDetailChoiceModal(); openBayarModalById(${Number(row.id_booking)})">
            <div class="nota-choice-info">
              <span class="nota-choice-title">2. Nota Pelunasan (Belum Dilunasi)</span>
              <span class="nota-choice-sub">Sisa tagihan: RP ${escapeHtml(row.sisa_tagihan_formatted)} &bull; Klik untuk bayar pelunasan</span>
            </div>
            <span class="nota-choice-badge pending">BAYAR</span>
          </button>
        `;
      }

      container.innerHTML = dpCardHtml + pelunasanCardHtml;
      document.getElementById('detailChoiceModalBackdrop').style.display = 'flex';
    }

    function closeDetailChoiceModal() {
      const backdrop = document.getElementById('detailChoiceModalBackdrop');
      if (backdrop) backdrop.style.display = 'none';
    }

    function handleSearchNota(keyword) {
      clearTimeout(searchDebounceTimer);
      searchDebounceTimer = setTimeout(() => {
        loadDataNota({ q: keyword });
      }, 300);
    }

    function handleFilterNota(val) {
      if (val === 'SEMUA') {
        loadDataNota();
      } else if (val === 'LUNAS' || val === 'DP') {
        loadDataNota({ status: val });
      } else {
        loadDataNota({ month: val, year: 2026 });
      }
    }

    function openBayarModal(noNota, idBooking, amount, customer) {
      currentBookingId = idBooking;
      currentTagihan = amount;
      document.getElementById('modalTagihanVal').textContent = formatRupiah(amount);
      document.getElementById('modalUangInput').value = formatRupiah(amount);
      document.getElementById('modalKembalianVal').textContent = 'Rp 0';

      const backdrop = document.getElementById('bayarModalBackdrop');
      backdrop.style.display = 'flex';
      
      const input = document.getElementById('modalUangInput');
      setTimeout(() => {
        input.focus();
        input.select();
      }, 50);
    }

    function closeBayarModal() {
      document.getElementById('bayarModalBackdrop').style.display = 'none';
    }

    function selectModalMethod(buttonEl, method) {
      document.querySelectorAll('.method-option-pill').forEach(btn => btn.classList.remove('active'));
      buttonEl.classList.add('active');
      selectedMethod = method;
    }

    function handleModalMoneyInput(inputEl) {
      let rawVal = inputEl.value.replace(/[^0-9]/g, '');
      let numVal = rawVal ? parseInt(rawVal, 10) : 0;
      
      const diff = numVal - currentTagihan;
      const kembalianEl = document.getElementById('modalKembalianVal');
      if (diff >= 0) {
        kembalianEl.textContent = formatRupiah(diff);
        kembalianEl.style.color = 'var(--color-primary)';
      } else {
        kembalianEl.textContent = 'Kurang ' + formatRupiah(Math.abs(diff));
        kembalianEl.style.color = '#dc2626';
      }

      inputEl.value = numVal > 0 ? formatRupiah(numVal) : '';
    }

    async function submitModalPelunasan() {
      const metodeUpper = selectedMethod.toUpperCase();
      const uangRaw = document.getElementById('modalUangInput').value.replace(/[^0-9]/g, '');
      const uangVal = (metodeUpper === 'TUNAI')
        ? (uangRaw ? parseInt(uangRaw, 10) : currentTagihan)
        : currentTagihan;

      if (metodeUpper === 'TUNAI' && uangVal < currentTagihan) {
        alert(`Uang tunai yang diterima kurang dari sisa tagihan (${formatRupiah(currentTagihan)}).`);
        return;
      }

      if ((metodeUpper === 'BANK' || metodeUpper === 'QRIS') && window.SanggaraModal && SanggaraModal.confirm) {
        const okManual = await SanggaraModal.confirm(
          `Pastikan bukti ${metodeUpper === 'QRIS' ? 'QRIS statis' : 'Transfer Bank'} senilai ${formatRupiah(currentTagihan)} telah diverifikasi manual oleh Kasir.`,
          { title: `Verifikasi Manual ${metodeUpper}`, confirmText: 'Ya, Sudah Diverifikasi', cancelText: 'Batal' }
        );
        if (!okManual) return;
      }

      try {
        const res = await SanggaraAPI.bayarPelunasan({
          id_booking: currentBookingId,
          metode_bayar: metodeUpper,
          uang_diterima: uangVal,
          verifikasi_manual: true,
        });

        closeBayarModal();
        showSanggaraToast(res.message, currentBookingId);
        // Muat ulang data terbaru langsung dari database
        await loadDataNota();
      } catch (err) {
        alert(err.message || 'Gagal memproses pembayaran pelunasan.');
      }
    }

    function showSanggaraToast(message, idBooking = 2) {
      const existing = document.querySelector('.toast-notification');
      if (existing) existing.remove();

      const toast = document.createElement('div');
      toast.className = 'toast-notification';
      toast.innerHTML = `
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#34d399" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
        <span>${message}</span>
        <a href="{{ url('/nota') }}?id=${idBooking}&type=pelunasan" class="toast-link">Lihat Struk &rarr;</a>
      `;

      document.body.appendChild(toast);
      setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        toast.style.transition = 'all 0.3s ease';
        setTimeout(() => toast.remove(), 300);
      }, 5000);
    }

    // Close on click outside modal
    window.addEventListener('click', (e) => {
      const backdrop = document.getElementById('bayarModalBackdrop');
      if (e.target === backdrop) {
        closeBayarModal();
      }
      const choiceBackdrop = document.getElementById('detailChoiceModalBackdrop');
      if (e.target === choiceBackdrop) {
        closeDetailChoiceModal();
      }
    });

    // Close on Escape key
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        closeBayarModal();
        closeDetailChoiceModal();
      }
    });

    // Load data from Laravel backend on DOM ready
    document.addEventListener('DOMContentLoaded', () => {
      loadDataNota();
    });
  </script>
  <!-- Firebase Notification System -->
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
</body>
</html>
