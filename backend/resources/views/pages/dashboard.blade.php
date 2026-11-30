<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Dashboard - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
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
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        <a href="{{ url('/dashboard') }}" class="nav-item active">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg></span>
          <span class="nav-label">Dashboard</span>
        </a>

        <!-- Laporan Dropdown -->
        <div class="nav-group">
          <div class="nav-item">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span>
            <span class="nav-label">Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist">
            <a href="{{ url('/laporan-pemasukan') }}" class="subnav-item">Laporan Pemasukan</a>
            <a href="{{ url('/laporan-pengeluaran') }}" class="subnav-item">Laporan Pengeluaran</a>
          </div>
        </div>

        <!-- Analisa Laporan Dropdown -->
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
      <!-- Top Header -->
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

      <!-- Content Workspace -->
      <main class="content-body">
        <!-- Welcome Banner -->
        <div class="welcome-banner">
          <div class="banner-left">
            <div class="banner-icon-box">
              <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 10h18M5 10v11M19 10v11M9 10v11M15 10v11M12 2l10 8H2l10-8z"></path></svg>
            </div>
            <div class="banner-title-area">
              <div class="banner-tagline">Sanggara <span style="font-weight: 400; opacity: 0.8; text-transform: none;">Powered by Pratama Solusi Teknologi</span></div>
              <h2 class="banner-heading">SAATNYA SIAPKAN KEBUTUHAN BISNISMU</h2>
              <p class="banner-desc">Sanggara powered by PST siap dukung kebutuhan bisnismu.</p>
            </div>
          </div>
          <button class="banner-collapse-btn" aria-label="Collapse banner">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="18 15 12 9 6 15"></polyline></svg>
          </button>
        </div>

        <!-- 4 KPI Metrics -->
        <div class="stat-cards-grid">
          <div class="stat-card">
            <div class="stat-card-header">
              <span class="stat-card-title">Surplus Keuangan Bersih</span>
              <div class="stat-icon-wrapper icon-blue">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="6" y1="8" x2="6" y2="8"></line><line x1="10" y1="8" x2="18" y2="8"></line><line x1="6" y1="12" x2="6" y2="12"></line><line x1="10" y1="12" x2="18" y2="12"></line><line x1="6" y1="16" x2="6" y2="16"></line><line x1="10" y1="16" x2="18" y2="16"></line></svg>
              </div>
            </div>
            <div class="stat-value" id="dashSurplusVal">Rp 164.300.000</div>
            <div class="stat-footer success" id="dashSurplusFooter">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"></polyline><polyline points="17 6 23 6 23 12"></polyline></svg>
              <span>Margin 66,1% • Rp 248,5 jt</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-header">
              <span class="stat-card-title">Total Transaksi Booking</span>
              <div class="stat-icon-wrapper icon-cyan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
              </div>
            </div>
            <div class="stat-value" id="dashBookingVal">602 Transaksi</div>
            <div class="stat-footer success" id="dashBookingFooter">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
              <span>94,2% Lunas • 5,8% DP (25%)</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-header">
              <span class="stat-card-title">Pasar Terbesar (17 Kec.)</span>
              <div class="stat-icon-wrapper icon-yellow">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              </div>
            </div>
            <div class="stat-value" id="dashPasarVal">Kec. Purwakarta</div>
            <div class="stat-footer" id="dashPasarFooter">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span>148 Booking (24,6% total)</span>
            </div>
          </div>

          <div class="stat-card">
            <div class="stat-card-header">
              <span class="stat-card-title">Kesiapan Busana & Aksesoris</span>
              <div class="stat-icon-wrapper icon-green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3c0 .77.29 1.48.77 2L2 14l3 3 7-5 7 5 3-3-7.77-7A3 3 0 0 0 15 5a3 3 0 0 0-3-3z"></path></svg>
              </div>
            </div>
            <div class="stat-value" id="dashStokVal">11 / 11 Item</div>
            <div class="stat-footer success" id="dashStokFooter">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
              <span>100% Siap Sewa • 0 Disewa</span>
            </div>
          </div>
        </div>

        <!-- Middle Analytics Row -->
        <div class="analytics-row">
          <!-- Arus Kas & Performa Kategori -->
          <div class="card">
            <div class="card-header-flex">
              <div>
                <h3 class="card-title">Kesimpulan Arus Kas & Performa Kategori</h3>
                <p class="card-subtitle">Perbandingan pemasukan sewa terhadap beban operasional dan kontribusi produk terlaris.</p>
              </div>
              <a href="{{ url('/analisa-keuangan') }}" class="card-link">Lihat Detail &rarr;</a>
            </div>

            <!-- Visual Bar Chart -->
            <div class="cashflow-chart-container" id="cashflowChartContainer">
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Jan</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Feb</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Mar</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Apr</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Mei</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Jun</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Jul</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Agu</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Sep</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Okt</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 60px;"></div>
                  <div class="bar bar-red" style="height: 120px;"></div>
                </div>
                <span class="month-label">Nov</span>
              </div>
              <div class="chart-month-col">
                <div class="bars-pair">
                  <div class="bar bar-green" style="height: 20px;"></div>
                  <div class="bar bar-red" style="height: 20px;"></div>
                </div>
                <span class="month-label">Des</span>
              </div>
            </div>

            <!-- 3 Highlights -->
            <div class="cashflow-metrics-row">
              <div class="metric-box">
                <div class="metric-box-label">Kategori Terlaris</div>
                <div class="metric-box-title" id="highlightKatTitle">Kostum Tari</div>
                <div class="metric-box-desc" id="highlightKatDesc">Memuat data...</div>
              </div>
              <div class="metric-box">
                <div class="metric-box-label">Pos Biaya Terbesar</div>
                <div class="metric-box-title" id="highlightBebanTitle">Operasional</div>
                <div class="metric-box-desc" id="highlightBebanDesc">Memuat data...</div>
              </div>
              <div class="metric-box">
                <div class="metric-box-label">Puncak Musim Sewa</div>
                <div class="metric-box-title" id="highlightPuncakTitle">Bulan Berjalan</div>
                <div class="metric-box-desc" id="highlightPuncakDesc">Memuat data...</div>
              </div>
            </div>
          </div>

          <!-- Top 5 Kecamatan -->
          <div class="card">
            <div class="card-header-flex">
              <div>
                <h3 class="card-title">Top 5 Kecamatan</h3>
                <p class="card-subtitle">Dari 17 kecamatan Purwakarta</p>
              </div>
              <a href="{{ url('/analisa-pelanggan') }}" class="card-link">Semua 17 &rarr;</a>
            </div>

            <div class="rank-list" id="topKecamatanList">
              <div class="rank-item">
                <div class="rank-item-header">
                  <span class="rank-name">#1 Kec. Purwakarta</span>
                  <span class="rank-stat">148 booking (24,6%)</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill fill-teal" style="width: 100%;"></div>
                </div>
              </div>

              <div class="rank-item">
                <div class="rank-item-header">
                  <span class="rank-name">#2 Kec. Babakancikao</span>
                  <span class="rank-stat">86 booking (14,3%)</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill fill-teal" style="width: 58%;"></div>
                </div>
              </div>

              <div class="rank-item">
                <div class="rank-item-header">
                  <span class="rank-name">#3 Kec. Jatiluhur</span>
                  <span class="rank-stat">64 booking (10,6%)</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill fill-teal" style="width: 43%;"></div>
                </div>
              </div>

              <div class="rank-item">
                <div class="rank-item-header">
                  <span class="rank-name">#4 Kec. Campaka</span>
                  <span class="rank-stat">56 booking (9,3%)</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill fill-blue" style="width: 38%;"></div>
                </div>
              </div>

              <div class="rank-item">
                <div class="rank-item-header">
                  <span class="rank-name">#5 Kec. Bungursari</span>
                  <span class="rank-stat">49 booking (8,1%)</span>
                </div>
                <div class="progress-track">
                  <div class="progress-fill fill-blue" style="width: 33%;"></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bottom Inventory Status -->
        <div class="card">
          <div class="card-header-flex" style="margin-bottom: 0;">
            <h3 class="card-title">Status Kondisi Inventaris</h3>
            <span class="badge badge-info" id="inventoryTotalBadge" style="font-size: 13px; font-weight: 700;">245 Unit</span>
          </div>
          <div class="inventory-status-bar">
            <div class="segment-siap" id="segmentSiap" title="Siap Sewa: 79.2%"></div>
            <div class="segment-sewa" id="segmentSewa" title="Sedang Disewa: 15.5%"></div>
            <div class="segment-cuci" id="segmentCuci" title="Sedang Dicuci: 4.1%"></div>
            <div class="segment-rusak" id="segmentRusak" title="Perbaikan: 1.2%"></div>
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

  <script>
    async function loadDashboardRealData() {
      try {
        const isOnline = await SanggaraAPI.isOnline();
        if (!isOnline) {
          console.info('Backend Laravel belum aktif di http://127.0.0.1:8000. Menampilkan data fallback.');
          return;
        }

        const res = await SanggaraAPI.getDashboard();
        if (res.status === 'success' && res.data && res.data.cards) {
          const cards = res.data.cards;

          // 1. Surplus Keuangan Bersih
          if (cards.surplus_keuangan) {
            const sk = cards.surplus_keuangan;
            document.getElementById('dashSurplusVal').textContent = sk.formatted;
            const footerEl = document.getElementById('dashSurplusFooter');
            if (footerEl) {
              footerEl.className = 'stat-footer ' + (sk.is_positive ? 'success' : 'danger');
              const span = footerEl.querySelector('span');
              if (span) {
                span.textContent = `Masuk: ${sk.total_pemasukan_formatted} • Keluar: ${sk.total_pengeluaran_formatted}`;
              }
            }
          }

          // 2. Transaksi Booking
          if (cards.transaksi_booking) {
            const tb = cards.transaksi_booking;
            document.getElementById('dashBookingVal').textContent = `${tb.total} Transaksi`;
            const footerEl = document.getElementById('dashBookingFooter');
            if (footerEl) {
              const span = footerEl.querySelector('span');
              if (span) span.textContent = `${tb.persen_lunas} Lunas • ${tb.persen_dp} DP (25%)`;
            }
          }

          // 3. Pasar Terbesar
          if (cards.pasar_terbesar) {
            const pt = cards.pasar_terbesar;
            document.getElementById('dashPasarVal').textContent = pt.nama_kecamatan;
            const footerEl = document.getElementById('dashPasarFooter');
            if (footerEl) {
              const span = footerEl.querySelector('span');
              if (span) span.textContent = `${pt.total_booking} Booking (${pt.persentase_pasar} total)`;
            }
          }

          // 4. Kesiapan Busana & Status Fisik Unit
          if (cards.kesiapan_stok) {
            const ks = cards.kesiapan_stok;
            document.getElementById('dashStokVal').textContent = `${ks.siap_sewa} / ${ks.total_unit} Unit`;
            const footerEl = document.getElementById('dashStokFooter');
            if (footerEl) {
              const span = footerEl.querySelector('span');
              if (span) {
                span.textContent = `${ks.persen_siap} Siap • ${ks.disewa} Disewa • ${ks.cuci} Cuci`;
              }
            }

            const badge = document.getElementById('inventoryTotalBadge');
            if (badge) badge.textContent = `${ks.total_unit} Unit (${ks.total_produk} Produk)`;

            const segSiap = document.getElementById('segmentSiap');
            const segSewa = document.getElementById('segmentSewa');
            const segCuci = document.getElementById('segmentCuci');
            const segRusak = document.getElementById('segmentRusak');

            if (segSiap) {
              segSiap.style.width = ks.persen_siap;
              segSiap.title = `Siap Sewa: ${ks.siap_sewa} Unit (${ks.persen_siap})`;
            }
            if (segSewa) {
              segSewa.style.width = ks.persen_sewa;
              segSewa.title = `Sedang Disewa: ${ks.disewa} Unit (${ks.persen_sewa})`;
            }
            if (segCuci) {
              segCuci.style.width = ks.persen_cuci;
              segCuci.title = `Sedang Dicuci: ${ks.cuci} Unit (${ks.persen_cuci})`;
            }
            if (segRusak) {
              segRusak.style.width = ks.persen_rusak;
              segRusak.title = `Perbaikan: ${ks.rusak} Unit (${ks.persen_rusak})`;
            }
          }

          // 5. Arus Kas 12 Bulan (Bar Chart Dinamis)
          if (Array.isArray(res.data.arus_kas_12_bulan) && res.data.arus_kas_12_bulan.length > 0) {
            const chartContainer = document.getElementById('cashflowChartContainer');
            if (chartContainer) {
              chartContainer.innerHTML = res.data.arus_kas_12_bulan.map(m => `
                <div class="chart-month-col">
                  <div class="bars-pair">
                    <div class="bar bar-green" style="height: ${m.bar_in_height}px;" title="Pemasukan ${m.nama_bulan}: ${m.pemasukan_formatted}"></div>
                    <div class="bar bar-red" style="height: ${m.bar_out_height}px;" title="Pengeluaran ${m.nama_bulan}: ${m.pengeluaran_formatted}"></div>
                  </div>
                  <span class="month-label">${m.nama_bulan}</span>
                </div>
              `).join('');
            }
          }

          // 6. Top 5 Kecamatan Dinamis
          if (Array.isArray(res.data.top_kecamatan) && res.data.top_kecamatan.length > 0) {
            const rankList = document.getElementById('topKecamatanList');
            if (rankList) {
              const maxVal = Math.max(...res.data.top_kecamatan.map(k => parseInt(k.total_booking) || 0), 1);
              rankList.innerHTML = res.data.top_kecamatan.map((k, idx) => {
                const count = parseInt(k.total_booking) || 0;
                const percent = Math.max(Math.round((count / maxVal) * 100), 12);
                const colorClass = idx < 3 ? 'fill-teal' : 'fill-blue';
                return `
                  <div class="rank-item">
                    <div class="rank-item-header">
                      <span class="rank-name">#${idx + 1} ${k.nama_kecamatan}</span>
                      <span class="rank-stat">${count} booking (${k.persentase_pasar || 0}%)</span>
                    </div>
                    <div class="progress-track">
                      <div class="progress-fill ${colorClass}" style="width: ${percent}%;"></div>
                    </div>
                  </div>
                `;
              }).join('');
            }
          }

          // 7. Highlights Dinamis
          if (res.data.highlights) {
            const h = res.data.highlights;
            if (h.kategori_terlaris) {
              const elT = document.getElementById('highlightKatTitle');
              const elD = document.getElementById('highlightKatDesc');
              if (elT) elT.textContent = h.kategori_terlaris.title;
              if (elD) elD.textContent = h.kategori_terlaris.desc;
            }
            if (h.pos_biaya_terbesar) {
              const elT = document.getElementById('highlightBebanTitle');
              const elD = document.getElementById('highlightBebanDesc');
              if (elT) elT.textContent = h.pos_biaya_terbesar.title;
              if (elD) elD.textContent = h.pos_biaya_terbesar.desc;
            }
            if (h.puncak_musim) {
              const elT = document.getElementById('highlightPuncakTitle');
              const elD = document.getElementById('highlightPuncakDesc');
              if (elT) elT.textContent = h.puncak_musim.title;
              if (elD) elD.textContent = h.puncak_musim.desc;
            }
          }
        }
      } catch (err) {
        console.warn('Dashboard API real-data info:', err);
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadDashboardRealData();
    });
  </script>
</body>
</html>
