<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Analisa Pelanggan - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/analisa-pelanggan.css') }}">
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

        <div class="nav-group open">
          <div class="nav-item active">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg></span>
            <span class="nav-label">Analisa Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist" style="display: flex;">
            <a href="{{ url('/analisa-pelanggan') }}" class="subnav-item active">Analisa Pelanggan</a>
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
        <!-- Filter Header Bar -->
        <div class="filter-header-bar">
          <div class="filter-title-group">
            <h2 style="font-size: 22px; font-weight: 700; color: #1e293b; margin: 0 0 4px 0;">Analisa Pelanggan</h2>
            <p style="font-size: 13px; color: #64748b; margin: 0;">Pemetaan sebaran pasar dan volume pemesanan di 17 Kecamatan Kabupaten Purwakarta.</p>
          </div>

          <div class="filter-controls-group">
            <div class="date-filter-picker">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span>Tahun 2026</span>
            </div>

            <select class="select-dropdown-custom" id="filterKecamatanSelect" onchange="handleKecamatanFilter(this.value)">
              <option value="">Semua Kecamatan (17 Kec)</option>
              <option value="Babakancikao">Kec. Babakancikao</option>
              <option value="Bojong">Kec. Bojong</option>
              <option value="Bungursari">Kec. Bungursari</option>
              <option value="Campaka">Kec. Campaka</option>
              <option value="Cibatu">Kec. Cibatu</option>
              <option value="Darangdan">Kec. Darangdan</option>
              <option value="Jatiluhur">Kec. Jatiluhur</option>
              <option value="Kiarapedes">Kec. Kiarapedes</option>
              <option value="Maniis">Kec. Maniis</option>
              <option value="Pasawahan">Kec. Pasawahan</option>
              <option value="Plered">Kec. Plered</option>
              <option value="Pondoksalam">Kec. Pondoksalam</option>
              <option value="Purwakarta">Kec. Purwakarta</option>
              <option value="Sukasari">Kec. Sukasari</option>
              <option value="Sukatani">Kec. Sukatani</option>
              <option value="Tegalwaru">Kec. Tegalwaru</option>
              <option value="Wanayasa">Kec. Wanayasa</option>
            </select>

            <button type="button" class="btn btn-primary" onclick="window.print()">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
              <span>Ekspor Laporan</span>
            </button>
          </div>
        </div>

        <div class="analisa-layout-grid">
          <!-- Left Column: Peringkat Volume Booking 17 Kecamatan -->
          <div class="card">
            <div class="card-header-flex">
              <div>
                <h3 class="card-title">Peringkat Volume Booking 17 Kecamatan Purwakarta</h3>
                <p class="card-subtitle">Sorot batang grafik untuk melihat jumlah transaksi, nilai omset, dan busana terlaris per kecamatan.</p>
              </div>
              <div class="rank-toggle-group">
                <button type="button" class="rank-toggle-btn active" id="btnToggleAll" onclick="setKecamatanView('all')">Semua 17 Kec.</button>
                <button type="button" class="rank-toggle-btn" id="btnToggleTop5" onclick="setKecamatanView('top5')">Top 5</button>
              </div>
            </div>

            <!-- Legend Pills -->
            <div class="legend-row">
              <div class="legend-badge-item">
                <span class="legend-dot dot-top"></span>
                <span>Peringkat 1 - 3 (Tertinggi)</span>
              </div>
              <div class="legend-badge-item">
                <span class="legend-dot dot-mid-high"></span>
                <span>Peringkat 4 - 8 (Menengah Atas)</span>
              </div>
              <div class="legend-badge-item">
                <span class="legend-dot dot-mid"></span>
                <span>Peringkat 9 - 13 (Sedang)</span>
              </div>
              <div class="legend-badge-item">
                <span class="legend-dot dot-low"></span>
                <span>Peringkat 14 - 17 (Potensial)</span>
              </div>
            </div>

            <!-- List 17 Kecamatan -->
            <div class="kecamatan-bars-list" id="kecamatanBarsContainer">
              <div style="text-align: center; padding: 30px; color: #888;">Memuat data analisa 17 kecamatan...</div>
            </div>
          </div>

          <!-- Right Column -->
          <div style="display: flex; flex-direction: column; gap: 24px;">
            <!-- Sebaran Zona Wilayah (Donut Chart) -->
            <div class="card">
              <h3 class="card-title">Sebaran Zona Wilayah</h3>
              <p class="card-subtitle">Pengelompokan 17 kecamatan berdasarkan klaster geografis Purwakarta.</p>

              <div class="donut-chart-container" id="donutChartContainer">
                <div class="donut-svg-wrapper">
                  <svg class="donut-svg" width="150" height="150" viewBox="0 0 42 42" id="donutSvgElement">
                    <circle class="donut-hole" cx="21" cy="21" r="15.91549430918954" fill="#fff"></circle>
                    <circle class="donut-ring" cx="21" cy="21" r="15.91549430918954" fill="transparent" stroke="#f1f5f9" stroke-width="6"></circle>
                  </svg>
                  <div class="donut-center-text">
                    <div class="donut-center-label">Total</div>
                    <div class="donut-center-val" id="donutTotalVal">0</div>
                    <div class="donut-center-label" style="font-size: 10px;">Booking</div>
                  </div>
                </div>

                <div class="donut-legend-list" id="donutLegendList" style="margin-top: 16px;">
                  <!-- Dinamis dari database -->
                </div>
              </div>
            </div>

            <!-- 3 Wilayah Teratas -->
            <div class="card">
              <div class="card-header-flex">
                <h3 class="card-title">3 Wilayah Teratas</h3>
                <span class="badge badge-success">Top 3</span>
              </div>

              <div class="top3-cards-list" id="top3CardsList">
                <!-- Dinamis dari database -->
              </div>
            </div>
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
    let allRankingData = [];
    let currentViewMode = 'all'; // 'all' atau 'top5'
    let currentFilterKec = '';
    let isLoadingAnalisa = false;

    // Ambil Data Analisa Pelanggan dari API Laravel
    async function loadAnalisaPelanggan() {
      if (isLoadingAnalisa) return;
      isLoadingAnalisa = true;

      const container = document.getElementById('kecamatanBarsContainer');
      try {
        const res = await SanggaraAPI.getAnalisaPelanggan();
        if (res.status === 'success' && res.data) {
          allRankingData = res.data.ranking_17_kecamatan || [];

          // Render Bars 17 Kecamatan
          renderKecamatanBars();

          // Render Sebaran Zona Donut Chart
          renderSebaranZona(res.data.sebaran_zona, res.data.total_booking_keseluruhan);

          // Render Top 3 Cards
          renderTop3(res.data.top_3);
        }
      } catch (err) {
        console.error('Gagal memuat analisa pelanggan:', err);
        if (container) {
          container.innerHTML = `<div style="text-align: center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend aktif.</div>`;
        }
      } finally {
        isLoadingAnalisa = false;
      }
    }

    // Render Batang Peringkat 17 Kecamatan
    function renderKecamatanBars() {
      const container = document.getElementById('kecamatanBarsContainer');
      if (!container) return;

      let list = allRankingData;

      // Filter jika ada kecamatan spesifik yang dipilih
      if (currentFilterKec) {
        list = list.filter(k => k.nama_singkat.toLowerCase() === currentFilterKec.toLowerCase() || k.nama_kecamatan.toLowerCase().includes(currentFilterKec.toLowerCase()));
      } else if (currentViewMode === 'top5') {
        list = list.slice(0, 5);
      }

      if (list.length === 0) {
        container.innerHTML = `<div style="text-align: center; padding: 24px; color: #64748b;">Tidak ada data kecamatan yang sesuai dengan filter.</div>`;
        return;
      }

      container.innerHTML = list.map(item => {
        const isHighlight = currentFilterKec && (item.nama_singkat.toLowerCase() === currentFilterKec.toLowerCase());
        const displayWidth = item.total_booking > 0 ? `${item.bar_width_pct}%` : '4%';
        const barLabel = item.total_booking > 0 ? `${item.persentase_pasar}%` : '';

        return `
          <div class="kec-bar-item" style="${isHighlight ? 'background-color: #ecfdf5; padding: 6px 10px; border-radius: 8px; border: 1px solid #a7f3d0;' : ''}" title="${item.nama_kecamatan}: ${item.total_booking} booking (${item.total_omset_formatted})">
            <span class="kec-rank-num">#${item.rank}</span>
            <span class="kec-name" style="${isHighlight ? 'color: #00b87c; font-weight: 700;' : ''}">${item.nama_singkat}</span>
            <div class="kec-track">
              <div class="kec-fill" style="width: ${displayWidth}; background-color: ${item.bar_color};">
                ${barLabel}
              </div>
            </div>
            <span class="kec-count">${item.total_booking} sewa</span>
          </div>
        `;
      }).join('');
    }

    // Switch Mode Tampilan (Semua 17 Kec vs Top 5)
    function setKecamatanView(mode) {
      currentViewMode = mode;
      document.getElementById('btnToggleAll').classList.toggle('active', mode === 'all');
      document.getElementById('btnToggleTop5').classList.toggle('active', mode === 'top5');
      renderKecamatanBars();
    }

    // Filter Dropdown Kecamatan
    function handleKecamatanFilter(val) {
      currentFilterKec = val.trim();
      renderKecamatanBars();
    }

    // Render Donut Chart Sebaran Zona Wilayah
    function renderSebaranZona(sebaran, totalBooking) {
      document.getElementById('donutTotalVal').textContent = totalBooking || 0;
      const legendContainer = document.getElementById('donutLegendList');
      const svg = document.getElementById('donutSvgElement');
      if (!legendContainer || !sebaran) return;

      // Render Legend
      legendContainer.innerHTML = sebaran.map(z => `
        <div class="donut-legend-item">
          <div class="donut-legend-label">
            <span class="legend-dot" style="background: ${z.color};"></span>
            <span>${z.zona} (${z.kecamatan_count} Kec)</span>
          </div>
          <span class="donut-legend-val">${z.booking_count} (${z.persentase}%)</span>
        </div>
      `).join('');

      // Build Donut Segments
      let offset = 0;
      let circlesHtml = `
        <circle class="donut-hole" cx="21" cy="21" r="15.91549430918954" fill="#fff"></circle>
        <circle class="donut-ring" cx="21" cy="21" r="15.91549430918954" fill="transparent" stroke="#f1f5f9" stroke-width="6"></circle>
      `;

      sebaran.forEach(z => {
        if (z.persentase > 0) {
          const dashArray = `${z.persentase} ${100 - z.persentase}`;
          circlesHtml += `
            <circle cx="21" cy="21" r="15.91549430918954" fill="transparent" stroke="${z.color}" stroke-width="6" stroke-dasharray="${dashArray}" stroke-dashoffset="${-offset}"></circle>
          `;
          offset += z.persentase;
        }
      });

      svg.innerHTML = circlesHtml;
    }

    // Render Top 3 Wilayah
    function renderTop3(top3) {
      const container = document.getElementById('top3CardsList');
      if (!container || !top3) return;

      container.innerHTML = top3.map((t, idx) => `
        <div class="top3-item-card">
          <div class="top3-left">
            <div class="top3-badge-circle badge-rank-${t.rank}">${t.rank}</div>
            <div>
              <div class="top3-info-title">${t.nama_kecamatan}</div>
              <div class="top3-info-sub">${t.busana_favorit}</div>
            </div>
          </div>
          <div class="top3-right">
            <div class="top3-booking-num">${t.total_booking} Booking</div>
            <div class="top3-revenue">${t.total_omset_formatted}</div>
          </div>
        </div>
      `).join('');
    }

    // Inisialisasi saat halaman dimuat
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', loadAnalisaPelanggan);
    } else {
      loadAnalisaPelanggan();
    }
  </script>
</body>
</html>
