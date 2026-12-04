<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Portal Pelanggan - Sanggara Galeri SBF</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/portal-pelanggan.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
</head>
<body class="portal-body">
  <div class="portal-sidebar-backdrop" id="portalSidebarBackdrop" onclick="closeMobilePortalSidebar()"></div>
  <div class="app-container">
    <!-- Left Emerald Sidebar (Menu Pelanggan) -->
    <aside class="app-sidebar">
      <div class="sidebar-header">
        <a href="{{ url('/pelanggan') }}" class="brand-logo">sanggara<span>.</span></a>
        <button type="button" class="btn-sidebar-toggle" onclick="togglePortalSidebar()" aria-label="Tutup / Buka Menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav" aria-label="Menu Pelanggan">
        <a href="{{ url('/pelanggan') }}" class="nav-item" data-menu="overview" onclick="return navigatePortalMenu(event, 'overview', '{{ url('/pelanggan') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg></span>
          <span class="nav-label">Dashboard Saya</span>
        </a>

        <a href="{{ url('/pelanggan/tracking') }}" class="nav-item" data-menu="tracking" onclick="return navigatePortalMenu(event, 'tracking', '{{ url('/pelanggan/tracking') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></span>
          <span class="nav-label">Tracking Pesanan</span>
          <span class="portal-nav-badge" id="navBadgeTracking">0</span>
        </a>

        <a href="{{ url('/pelanggan/history') }}" class="nav-item" data-menu="history" onclick="return navigatePortalMenu(event, 'history', '{{ url('/pelanggan/history') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg></span>
          <span class="nav-label">History Pesanan</span>
          <span class="portal-nav-badge" id="navBadgeHistory">0</span>
        </a>

        <a href="{{ url('/pelanggan/pembayaran') }}" class="nav-item" data-menu="payments" onclick="return navigatePortalMenu(event, 'payments', '{{ url('/pelanggan/pembayaran') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg></span>
          <span class="nav-label">Riwayat Pembayaran</span>
          <span class="portal-nav-badge" id="navBadgePayments">0</span>
        </a>

        <a href="{{ url('/pelanggan/profil') }}" class="nav-item" data-menu="profile" onclick="return navigatePortalMenu(event, 'profile', '{{ url('/pelanggan/profil') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg></span>
          <span class="nav-label">Profil &amp; Notif WA</span>
        </a>

        <div style="margin: 10px 14px; border-top: 1px solid rgba(255,255,255,0.16);"></div>

        <a href="{{ url('/pelanggan/katalog') }}" class="nav-item" data-menu="katalog" onclick="return navigatePortalMenu(event, 'katalog', '{{ url('/pelanggan/katalog') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M3 9h18"></path><path d="M9 21V9"></path></svg></span>
          <span class="nav-label">Katalog Busana</span>
        </a>

        <a href="{{ url('/pelanggan/booking') }}" class="nav-item" data-menu="booking" onclick="return navigatePortalMenu(event, 'booking', '{{ url('/pelanggan/booking') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path><line x1="3" y1="6" x2="21" y2="6"></line></svg></span>
          <span class="nav-label">Booking Sewa</span>
        </a>

        <a href="{{ url('/pelanggan/logout') }}" class="nav-item" onclick="return handleCustomerLogout(event, '{{ url('/pelanggan/logout') }}')">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg></span>
          <span class="nav-label">Keluar</span>
        </a>
      </nav>
    </aside>

    <!-- Main Workspace -->
    <div class="app-main">
      <!-- Top Header -->
      <header class="app-header">
        <div class="header-left">
          <button type="button" class="btn-header-sidebar-toggle" id="portalHeaderMenuBtn" onclick="togglePortalSidebar()" aria-label="Buka Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
          <a href="{{ url('/pelanggan') }}" class="header-brand-logo">sanggara<span>.</span></a>
          <span id="portalHeaderTitle" class="portal-header-title">Dashboard Saya</span>
        </div>

        <div class="header-actions portal-header-actions">
          <a href="{{ url('/pelanggan/booking') }}" onclick="return navigatePortalMenu(event, 'booking', '{{ url('/pelanggan/booking') }}')" class="btn btn-primary portal-header-btn-booking">+ Booking <span class="portal-hide-xs">Busana</span></a>
          <div class="user-profile portal-user-profile" onclick="return navigatePortalMenu(event, 'profile', '{{ url('/pelanggan/profil') }}')" title="Lihat Profil &amp; Notif WA">
            <div class="user-avatar portal-user-avatar" id="portalHeaderAvatar">
              {{ strtoupper(substr(trim((string)($customer->nama_pelanggan ?? 'P')), 0, 1) ?: 'P') }}
            </div>
            <div class="user-info portal-user-info">
              <div class="user-name" id="portalHeaderName">{{ $customer->nama_pelanggan ?? 'Pelanggan' }}</div>
              <div class="user-role" id="portalHeaderRole">Pelanggan &bull; {{ $customer->kode_pelanggan ?? '-' }}</div>
            </div>
          </div>
          <a href="{{ url('/pelanggan/logout') }}" onclick="return handleCustomerLogout(event, '{{ url('/pelanggan/logout') }}')" title="Keluar" class="btn-logout-icon" aria-label="Keluar">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg>
          </a>
        </div>
      </header>

      <main class="content-body portal-content-body">
        <div class="portal-page-shell">
          <!-- Page Title Bar -->
          <div class="portal-page-header">
            <div class="portal-page-header-text">
              <h1 class="page-title portal-page-title" id="portalSectionTitle">Ringkasan Akun Pelanggan</h1>
              <p class="portal-page-subtitle" id="portalSectionSubtitle">
                Selamat datang kembali, <strong>{{ $customer->nama_pelanggan ?? 'Pelanggan' }}</strong> ({{ $customer->no_telepon ?? '-' }})
              </p>
            </div>
            <button type="button" class="portal-btn-detail portal-refresh-btn" onclick="refreshPortalData()">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="23 4 23 10 17 10"></polyline><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path></svg>
              <span>Muat Ulang Data</span>
            </button>
          </div>

          <!-- MENU VIEW 1: OVERVIEW / DASHBOARD -->
          <div id="portalMenuOverview" class="portal-menu-view">
            <div class="portal-stats-grid">
              <div class="portal-stat-card">
                <div class="portal-stat-label">Total Pesanan</div>
                <div class="portal-stat-val" id="statTotalPesanan">0</div>
                <div class="portal-stat-sub">Booking Online &amp; Kasir</div>
              </div>
              <div class="portal-stat-card">
                <div class="portal-stat-label">Sedang Berjalan</div>
                <div class="portal-stat-val" id="statPesananAktif" style="color: #059669;">0</div>
                <div class="portal-stat-sub">Booking / Sedang Disewa</div>
              </div>
              <div class="portal-stat-card">
                <div class="portal-stat-label">Total Sudah Dibayar</div>
                <div class="portal-stat-val" id="statTotalTerbayar">Rp 0</div>
                <div class="portal-stat-sub">Akumulasi DP &amp; Pelunasan</div>
              </div>
              <div class="portal-stat-card">
                <div class="portal-stat-label">Sisa Tagihan &amp; Denda</div>
                <div class="portal-stat-val" id="statSisaTagihan" style="color: #b45309;">Rp 0</div>
                <div class="portal-stat-sub" id="statDendaSub">Denda tercatat: Rp 0</div>
              </div>
            </div>

            <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; margin: 6px 0 12px;">
              <h2 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #09090b;">Tracking Pesanan Aktif Terbaru</h2>
              <a href="{{ url('/pelanggan/tracking') }}" onclick="return navigatePortalMenu(event, 'tracking', '{{ url('/pelanggan/tracking') }}')" style="font-size: 12.5px; font-weight: 600; color: #059669; text-decoration: none; white-space: nowrap;">Lihat Semua Tracking &rarr;</a>
            </div>
            <div id="portalOverviewActiveContainer" class="portal-cards-stack"></div>
          </div>

          <!-- MENU VIEW 2: TRACKING PESANAN -->
          <div id="portalMenuTracking" class="portal-menu-view" style="display: none;">
            <div id="portalTrackingContainer" class="portal-cards-stack"></div>
          </div>

          <!-- MENU VIEW 3: HISTORY PESANAN -->
          <div id="portalMenuHistory" class="portal-menu-view" style="display: none;">
            <div class="portal-toolbar">
              <input type="text" id="portalHistorySearch" class="portal-search-box" placeholder="Cari No. Booking, No. Nota, atau nama busana..." oninput="renderHistoryList()">
              <select id="portalHistoryFilter" class="portal-filter-select" onchange="renderHistoryList()">
                <option value="">Semua Status</option>
                <option value="booking">Booking (Menunggu Diambil)</option>
                <option value="diambil">Diambil (Sedang Disewa)</option>
                <option value="selesai">Selesai / Dikembalikan</option>
                <option value="dibatalkan">Dibatalkan</option>
              </select>
            </div>
            <div id="portalHistoryContainer" class="portal-cards-stack"></div>
          </div>

          <!-- MENU VIEW 4: RIWAYAT PEMBAYARAN -->
          <div id="portalMenuPayments" class="portal-menu-view" style="display: none;">
            <div id="portalPaymentsSummaryBox" style="margin-bottom: 14px;"></div>
            <div class="portal-table-wrap">
              <table class="portal-table">
                <thead>
                  <tr>
                    <th>No. Bukti</th>
                    <th>No. Nota / Booking</th>
                    <th>Waktu Bayar</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th style="text-align: right;">Nominal</th>
                  </tr>
                </thead>
                <tbody id="portalPaymentsBody"></tbody>
              </table>
            </div>
          </div>

          <!-- MENU VIEW 5: PROFIL & NOTIFIKASI WA -->
          <div id="portalMenuProfile" class="portal-menu-view" style="display: none;">
            <div class="portal-profile-bar">
              <div class="portal-profile-left">
                <div class="portal-avatar" id="portalCustAvatar">S</div>
                <div class="portal-profile-meta">
                  <h2>
                    <span id="portalCustName">-</span>
                    <span class="portal-pill pill-emerald" id="portalCustVerifBadge">✓ WA Terverifikasi</span>
                    <span class="portal-pill pill-zinc" id="portalCustCode">CUST-000</span>
                  </h2>
                  <p id="portalCustAddressMeta">-</p>
                </div>
              </div>

              <div class="portal-profile-controls">
                <label class="portal-notif-pill" title="Aktifkan/nonaktifkan notifikasi WA otomatis">
                  <input type="checkbox" id="portalWaNotifToggle" onchange="togglePortalWaNotif(this)" style="accent-color:#059669;">
                  <span>Notifikasi WhatsApp Otomatis</span>
                </label>
              </div>
            </div>

            <div style="margin-top: 16px;">
              <h3 style="margin: 0 0 10px; font-size: 14.5px; font-weight: 700; color: #09090b;">Riwayat Notifikasi WhatsApp Anda</h3>
              <div class="portal-table-wrap">
                <table class="portal-table">
                  <thead>
                    <tr>
                      <th>Waktu</th>
                      <th>Tipe Notifikasi</th>
                      <th>Gateway</th>
                      <th>Status</th>
                    </tr>
                  </thead>
                  <tbody id="portalWaLogsBody"></tbody>
                </table>
              </div>
            </div>
          </div>

          <!-- MENU VIEW 6: KATALOG BUSANA -->
          <div id="portalMenuKatalog" class="portal-menu-view" style="display: none;">
            <div class="portal-toolbar">
              <input type="text" id="portalCatalogSearch" class="portal-search-box" placeholder="Cari busana tari, kebaya, pengantin, atau siger..." oninput="renderPortalCatalog()">
              <select id="portalCatalogCategory" class="portal-filter-select" onchange="renderPortalCatalog()">
                <option value="all">Semua Kategori</option>
              </select>
            </div>
            <div id="portalCatalogGrid" class="portal-catalog-grid"></div>
          </div>

          <!-- MENU VIEW 7: BOOKING SEWA -->
          <div id="portalMenuBooking" class="portal-menu-view" style="display: none;">
            <div id="portalBookingAlert" class="portal-booking-alert" style="display: none;"></div>

            <div class="portal-booking-layout" id="portalBookingFormWrap">
              <form id="portalBookingForm" class="portal-booking-card" onsubmit="submitPortalBooking(event)">
                <div class="portal-booking-cust-strip" id="portalBookingCustomerStrip">
                  <div>
                    <strong id="portalBookingCustName">{{ $customer->nama_pelanggan ?? 'Pelanggan' }}</strong>
                    <div id="portalBookingCustMeta" style="font-size:12px; color:#64748b;">{{ $customer->no_telepon ?? '-' }} &bull; {{ $customer->nama_kecamatan ?? 'Purwakarta' }}</div>
                  </div>
                  <span class="portal-pill pill-emerald">Akun Terverifikasi</span>
                </div>

                <div class="portal-form-grid">
                  <div class="portal-form-field">
                    <label for="portalBookingTglPakai">Tanggal Pemakaian (Hari-H) <span style="color:#ef4444;">*</span></label>
                    <input type="date" id="portalBookingTglPakai" class="portal-input" onchange="onPortalBookingDateChange()" required>
                    <small id="portalBookingScheduleHint" style="color:#64748b; font-size:11.5px;">Jadwal Ambil (H-1) &amp; Kembali (H+1) dihitung otomatis.</small>
                  </div>

                  <div class="portal-form-field">
                    <label for="portalBookingPayMethod">Opsi Pembayaran Awal <span style="color:#ef4444;">*</span></label>
                    <select id="portalBookingPayMethod" class="portal-input" onchange="calculatePortalBookingPrice()">
                      <option value="dp" selected>Uang Muka (DP 25%) — Pelunasan saat Ambil</option>
                      <option value="lunas">Pembayaran Penuh (Lunas 100%)</option>
                    </select>
                  </div>
                </div>

                <div class="portal-form-field">
                  <label for="portalBookingProductSelect">Pilih Koleksi Busana <span style="color:#ef4444;">*</span></label>
                  <select id="portalBookingProductSelect" class="portal-input" onchange="onPortalBookingProductChange()" required>
                    <option value="">Memuat daftar koleksi...</option>
                  </select>
                </div>

                <div class="portal-form-field">
                  <label for="portalBookingUnitSelect">Pilih Unit Tersedia</label>
                  <select id="portalBookingUnitSelect" class="portal-input">
                    <option value="">Otomatis pilihkan unit tersedia terbaik</option>
                  </select>
                  <small id="portalBookingStockHint" style="color:#059669; font-size:11.5px;">Ketersediaan unit dicek real-time untuk tanggal pemakaian Anda.</small>
                </div>

                <div class="portal-form-field">
                  <label for="portalBookingNotes">Catatan Tambahan (Opsional)</label>
                  <textarea id="portalBookingNotes" class="portal-input" rows="2" placeholder="Ukuran busana, jam pengambilan, atau kebutuhan aksesoris tambahan..."></textarea>
                </div>

                <label class="portal-notif-check">
                  <input type="checkbox" id="portalBookingWaNotif" checked style="accent-color:#059669;">
                  <span>Kirim konfirmasi &amp; pengingat jadwal sewa otomatis ke WhatsApp saya.</span>
                </label>

                <div class="portal-booking-summary">
                  <div class="portal-summary-row">
                    <span>Tarif Sewa Satuan</span>
                    <strong id="portalBookingRateVal">Rp 0</strong>
                  </div>
                  <div class="portal-summary-row">
                    <span id="portalBookingPayLabel">Estimasi DP (25%)</span>
                    <strong id="portalBookingTotalVal" style="color:#059669; font-size:16px;">Rp 0</strong>
                  </div>
                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:16px;">
                  <button type="submit" id="btnSubmitPortalBooking" class="btn btn-primary" style="padding:10px 20px;">Konfirmasi Booking Sekarang</button>
                  <a href="{{ url('/pelanggan/katalog') }}" onclick="return navigatePortalMenu(event, 'katalog', '{{ url('/pelanggan/katalog') }}')" class="portal-btn-detail" style="display:inline-flex; align-items:center; text-decoration:none;">Pilih dari Katalog</a>
                </div>
              </form>
            </div>

            <div id="portalBookingSuccessBox" class="portal-booking-card" style="display:none; text-align:center;">
              <div style="width:52px; height:52px; border-radius:999px; background:#ecfdf5; color:#059669; display:inline-flex; align-items:center; justify-content:center; margin-bottom:10px;">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
              </div>
              <h3 style="margin:0 0 4px; font-size:17px; color:#09090b;">Booking Berhasil Dibuat!</h3>
              <p id="portalBookingSuccessWa" style="margin:0 0 14px; font-size:13px; color:#64748b;">Jadwal &amp; unit busana telah dikunci di sistem.</p>
              <div id="portalBookingSuccessMeta" class="portal-booking-summary" style="text-align:left; margin-bottom:16px;"></div>
              <div style="display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
                <a href="{{ url('/pelanggan/tracking') }}" onclick="return navigatePortalMenu(event, 'tracking', '{{ url('/pelanggan/tracking') }}')" class="btn btn-primary" style="text-decoration:none; padding:9px 18px;">Lihat di Tracking Pesanan</a>
                <a id="portalBookingWaAdminLink" href="#" target="_blank" rel="noopener" class="portal-btn-detail" style="text-decoration:none; display:inline-flex; align-items:center;">Konfirmasi ke WA Admin</a>
                <button type="button" class="portal-btn-detail" onclick="resetPortalBookingForm()">Booking Busana Lainnya</button>
              </div>
            </div>
          </div>
        </div>
      </main>

      <footer class="app-footer">
        <div class="footer-left">&copy; {{ date('Y') }} <strong>Sanggara</strong> &bull; Portal Pelanggan Galeri SBF</div>
        <div class="footer-right">Purwakarta, Jawa Barat</div>
      </footer>
    </div>
  </div>

  <!-- MODAL: RINCIAN PESANAN & MINI NOTA -->
  <div class="portal-modal-overlay" id="portalDetailOverlay" onclick="if(event.target===this) closePortalDetailModal()">
    <div class="portal-modal-card">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding-bottom:12px; border-bottom:1px solid #f4f4f5; margin-bottom:14px;">
        <div>
          <h3 style="margin:0; font-size:16px; font-weight:800; color:#09090b;" id="detailModalTitle">Rincian Pesanan</h3>
          <p style="margin:3px 0 0; font-size:12.5px; color:#71717a;" id="detailModalSubtitle">-</p>
        </div>
        <button type="button" class="portal-no-print" onclick="closePortalDetailModal()" aria-label="Tutup" style="background:none;border:none;font-size:22px;line-height:1;color:#71717a;cursor:pointer;">&times;</button>
      </div>
      <div id="portalDetailBody" style="max-height: 62vh; overflow-y: auto; padding-right: 4px;"></div>
      <div class="portal-no-print" style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; padding-top: 12px; border-top: 1px solid #f4f4f5;">
        <button type="button" class="portal-btn-detail" onclick="window.print()">Cetak Rincian</button>
        <a id="detailModalWaAdmin" href="#" target="_blank" rel="noopener" class="btn btn-primary" style="text-decoration: none; padding: 8px 14px; font-size: 12.5px;">Tanya Admin WA</a>
      </div>
    </div>
  </div>

  <script>
    window.PORTAL_PAGE_MODE = 'dashboard';
    window.PORTAL_INITIAL_MENU = @json($activeMenu ?? 'overview');
    window.PORTAL_SELECTED_PRODUCT = @json($selectedProductId ?? null);
    window.PORTAL_LOGIN_URL = @json(url('/login'));
    window.PORTAL_INITIAL_PRODUCTS = @json($initialProducts ?? null);
    window.PORTAL_INITIAL_CATEGORIES = @json($initialCategories ?? null);
  </script>
  <script src="{{ asset('js/portal-pelanggan.js') }}" defer></script>
</body>
</html>
