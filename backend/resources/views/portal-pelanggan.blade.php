<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Portal Pelanggan — Riwayat & Tracking Pesanan | Sanggara Galeri SBF</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <link rel="stylesheet" href="{{ asset('css/portal-pelanggan.css') }}">
</head>
<body class="ac-landing-body">

  <!-- Navbar -->
  <header class="shadcn-header ac-glass-header">
    <div class="shadcn-container">
      <div class="shadcn-nav-inner">
        <a href="{{ url('/') }}" class="shadcn-logo-wrap">
          <img src="{{ asset('image/logo.png') }}" alt="Sanggara Logo" class="shadcn-logo-img">
          <span class="shadcn-logo-text">sanggara<span>.</span></span>
          <span class="shadcn-badge-tag">Galeri SBF</span>
        </a>

        <nav class="shadcn-nav-menu ac-floating-nav" aria-label="Navigasi Pelanggan">
          <a href="{{ url('/') }}">Beranda</a>
          <a href="{{ url('/#katalog') }}">Katalog Busana</a>
          <a href="{{ url('/pelanggan') }}" class="active">Cek Pesanan</a>
        </nav>

        <div class="shadcn-header-actions">
          <a href="{{ url('/login') }}" class="btn-shadcn-outline ac-btn-ghost">
            <span>Masuk Admin</span>
          </a>
          <a href="{{ url('/#katalog') }}" class="btn-ac-moving-border nav-cta-btn" style="text-decoration: none;">
            <span class="btn-ac-inner">
              <span>Booking Online</span>
            </span>
          </a>
        </div>
      </div>
    </div>
  </header>

  <main class="portal-main">
    <!-- Hero Banner -->
    <section class="portal-hero-banner">
      <div>
        <h1 class="portal-hero-title">Portal Pelanggan Sanggara</h1>
        <p class="portal-hero-sub">
          Pantau tracking status penyewaan busana, riwayat pesanan (booking online &amp; transaksi kasir), serta rincian pembayaran DP/pelunasan Anda dalam satu halaman.
        </p>
      </div>
      <div class="portal-hero-actions">
        <a href="{{ url('/#katalog') }}" class="portal-btn-glass">Lihat Katalog &amp; Booking</a>
      </div>
    </section>

    <!-- LOGIN GATE (OTP WhatsApp) -->
    <section id="portalAuthSection" class="portal-auth-card" style="display: none;">
      <h2 class="portal-auth-title">Masuk dengan Nomor WhatsApp</h2>
      <p class="portal-auth-desc">
        Gunakan nomor WhatsApp yang pernah didaftarkan di Galeri SBF (baik pendaftaran online maupun oleh kasir).
      </p>

      <div id="portalAuthAlert" class="dialog-alert-box" style="display: none;"></div>

      <div class="wa-auth-mode-tabs" style="margin-bottom: 14px;">
        <button type="button" class="wa-mode-tab active" data-portal-mode="login" onclick="switchPortalAuthMode('login')">Sudah Terdaftar</button>
        <button type="button" class="wa-mode-tab" data-portal-mode="register" onclick="switchPortalAuthMode('register')">Daftar Baru</button>
      </div>

      <!-- Form Request OTP -->
      <form id="portalRequestOtpForm" onsubmit="submitPortalRequestOtp(event)">
        <div class="shadcn-form-group" id="portalRegNameWrap" style="display: none;">
          <label class="shadcn-label" for="portalAuthName">Nama Lengkap <span style="color:#ef4444;">*</span></label>
          <input type="text" id="portalAuthName" class="shadcn-input" placeholder="Contoh: Siti Nurhaliza">
        </div>
        <div class="shadcn-form-group">
          <label class="shadcn-label" for="portalAuthPhone">Nomor WhatsApp Aktif <span style="color:#ef4444;">*</span></label>
          <input type="tel" id="portalAuthPhone" class="shadcn-input" placeholder="08xxxxxxxxxx" required>
        </div>
        <div class="shadcn-form-group" id="portalRegAddressWrap" style="display: none;">
          <label class="shadcn-label" for="portalAuthAddress">Alamat / Kecamatan</label>
          <input type="text" id="portalAuthAddress" class="shadcn-input" placeholder="Contoh: Kec. Purwakarta">
        </div>

        <button type="submit" id="btnPortalSendOtp" class="btn-dialog-submit" style="width: 100%; margin-top: 4px;">
          <span>Kirim Kode OTP WhatsApp</span>
        </button>
      </form>

      <!-- Form Verify OTP -->
      <form id="portalVerifyOtpForm" onsubmit="submitPortalVerifyOtp(event)" style="display: none;">
        <p id="portalOtpHint" style="font-size: 12.5px; color: #52525b; margin: 0 0 10px;"></p>
        <div id="portalOtpFallbackBanner" style="display: none; margin-bottom: 12px; padding: 10px 12px; border-radius: 10px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 12px; line-height: 1.45;"></div>

        <div class="shadcn-form-group">
          <label class="shadcn-label" for="portalOtpInput">Kode OTP 6 Digit <span style="color:#ef4444;">*</span></label>
          <input type="text" id="portalOtpInput" class="shadcn-input" maxlength="6" inputmode="numeric" placeholder="••••••" style="letter-spacing: 6px; font-weight: 800; text-align: center; font-size: 18px;" required>
        </div>

        <button type="submit" id="btnPortalVerifyOtp" class="btn-dialog-submit" style="width: 100%;">
          <span>Verifikasi &amp; Buka Pesanan Saya</span>
        </button>

        <div style="display: flex; justify-content: space-between; margin-top: 10px;">
          <button type="button" class="portal-btn-detail" onclick="backPortalAuthForm()">Ubah Nomor</button>
          <button type="button" class="portal-btn-detail" onclick="resendPortalOtp()">Kirim Ulang OTP</button>
        </div>
      </form>
    </section>

    <!-- VERIFIED CUSTOMER DASHBOARD -->
    <section id="portalDashboardSection" style="display: none;">
      <!-- Profile Bar -->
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
            <span>Notif WhatsApp</span>
          </label>
          <button type="button" class="portal-btn-detail" onclick="refreshPortalData()">Muat Ulang</button>
          <button type="button" class="portal-btn-detail" onclick="logoutPortalCustomer()" style="color:#dc2626; border-color:#fecaca;">Ganti Nomor</button>
        </div>
      </div>

      <!-- 4 Metric Summary Cards -->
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

      <!-- Tabs Navigation -->
      <div class="portal-tabs-bar" role="tablist">
        <button type="button" class="portal-tab-btn active" data-portal-tab="tracking" onclick="switchPortalTab('tracking', this)">
          <span>Tracking Pesanan</span>
          <span class="portal-tab-count" id="tabBadgeTracking">0</span>
        </button>
        <button type="button" class="portal-tab-btn" data-portal-tab="history" onclick="switchPortalTab('history', this)">
          <span>History Pesanan</span>
          <span class="portal-tab-count" id="tabBadgeHistory">0</span>
        </button>
        <button type="button" class="portal-tab-btn" data-portal-tab="payments" onclick="switchPortalTab('payments', this)">
          <span>Riwayat Pembayaran</span>
          <span class="portal-tab-count" id="tabBadgePayments">0</span>
        </button>
      </div>

      <!-- TAB 1: TRACKING PESANAN -->
      <div id="portalTabTracking">
        <div id="portalTrackingContainer" class="portal-cards-stack"></div>
      </div>

      <!-- TAB 2: HISTORY PESANAN -->
      <div id="portalTabHistory" style="display: none;">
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

      <!-- TAB 3: RIWAYAT PEMBAYARAN -->
      <div id="portalTabPayments" style="display: none;">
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
    </section>
  </main>

  <!-- MODAL: RINCIAN PESANAN & MINI NOTA CUSTOMER -->
  <div class="shadcn-dialog-overlay" id="portalDetailOverlay" onclick="if(event.target===this) closePortalDetailModal()">
    <div class="shadcn-dialog-content" style="max-width: 580px;">
      <div class="shadcn-dialog-header">
        <div>
          <h3 class="shadcn-dialog-title" id="detailModalTitle">Rincian Pesanan</h3>
          <p class="shadcn-dialog-desc" id="detailModalSubtitle">-</p>
        </div>
        <button type="button" class="btn-dialog-close portal-no-print" onclick="closePortalDetailModal()" aria-label="Tutup">&times;</button>
      </div>
      <div id="portalDetailBody" style="max-height: 68vh; overflow-y: auto; padding-right: 4px;"></div>
      <div class="portal-no-print" style="display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px; padding-top: 12px; border-top: 1px solid #f4f4f5;">
        <button type="button" class="portal-btn-detail" onclick="window.print()">Cetak Rincian</button>
        <a id="detailModalWaAdmin" href="#" target="_blank" rel="noopener" class="btn-dialog-submit" style="text-decoration: none; padding: 8px 14px; font-size: 12.5px;">Tanya Admin WA</a>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/portal-pelanggan.js') }}"></script>
</body>
</html>
