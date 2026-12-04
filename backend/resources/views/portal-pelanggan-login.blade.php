<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Login Pelanggan - Sanggara Galeri SBF</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/portal-pelanggan.css') }}">
  <script src="{{ asset('js/global.js') }}"></script>
</head>
<body>
  <div class="login-page">
    <!-- Left Hero Banner -->
    <div class="login-brand-panel" data-spotlight="true">
      <div class="login-meteors" aria-hidden="true">
        <span class="login-meteor"></span>
        <span class="login-meteor"></span>
        <span class="login-meteor"></span>
        <span class="login-meteor"></span>
      </div>
      <div class="brand-content">
        <div class="login-shimmer-badge">
          <span style="width:7px;height:7px;border-radius:50%;background:#34d399;box-shadow:0 0 8px #34d399;"></span>
          <span>PORTAL PELANGGAN &bull; GALERI SBF</span>
        </div>
        <h1 class="brand-hero-title">Pantau Pesanan &amp; <span>Riwayat Sewa Busana</span></h1>
        <p class="brand-hero-subtitle">Masuk memakai nomor WhatsApp Anda untuk melihat tracking jadwal ambil/kembali, history pesanan, dan riwayat pembayaran.</p>
      </div>
    </div>

    <!-- Right Customer OTP Login Card -->
    <div class="login-form-panel">
      <div class="login-card" data-spotlight="true">
        <div class="login-header">
          <div class="login-logo">sanggara<span>.</span></div>
          <div class="login-subtitle">Masuk ke Portal Pelanggan</div>
        </div>

        <div id="portalAuthAlert" class="portal-alert-box" style="display: none;"></div>

        <div class="portal-mode-tabs">
          <button type="button" class="portal-mode-tab active" data-portal-mode="login" onclick="switchPortalAuthMode('login')">Sudah Terdaftar</button>
          <button type="button" class="portal-mode-tab" data-portal-mode="register" onclick="switchPortalAuthMode('register')">Daftar Baru</button>
        </div>

        <!-- Step 1: Input No WA -->
        <form id="portalRequestOtpForm" class="login-form" onsubmit="submitPortalRequestOtp(event)">
          <div class="form-group" id="portalRegNameWrap" style="display: none;">
            <label class="form-label" for="portalAuthName">Nama Lengkap</label>
            <input type="text" id="portalAuthName" class="form-input" placeholder="Contoh: Siti Nurhaliza">
          </div>

          <div class="form-group">
            <label class="form-label" for="portalAuthPhone">Nomor WhatsApp Terdaftar</label>
            <input type="tel" id="portalAuthPhone" class="form-input" placeholder="08xxxxxxxxxx" required autofocus>
            <span style="font-size: 11.5px; color: #71717a;">Bisa nomor dari pendaftaran online maupun yang didaftarkan oleh kasir.</span>
          </div>

          <div class="form-group" id="portalRegAddressWrap" style="display: none;">
            <label class="form-label" for="portalAuthAddress">Alamat / Kecamatan</label>
            <input type="text" id="portalAuthAddress" class="form-input" placeholder="Contoh: Kec. Purwakarta">
          </div>

          <button type="submit" id="btnPortalSendOtp" class="btn btn-login">Kirim Kode OTP WhatsApp</button>
        </form>

        <!-- Step 2: Verifikasi OTP -->
        <form id="portalVerifyOtpForm" class="login-form" onsubmit="submitPortalVerifyOtp(event)" style="display: none;">
          <p id="portalOtpHint" style="font-size: 12.5px; color: #52525b; margin: 0 0 10px;"></p>
          <div id="portalOtpFallbackBanner" style="display: none; margin-bottom: 12px; padding: 10px 12px; border-radius: 8px; background: #fffbeb; border: 1px solid #fde68a; color: #92400e; font-size: 12px; line-height: 1.45;"></div>

          <div class="form-group">
            <label class="form-label" for="portalOtpInput">Kode OTP 6 Digit</label>
            <input type="text" id="portalOtpInput" class="form-input" maxlength="6" inputmode="numeric" placeholder="••••••" style="letter-spacing: 6px; font-weight: 800; text-align: center; font-size: 18px;" required>
          </div>

          <button type="submit" id="btnPortalVerifyOtp" class="btn btn-login">Verifikasi &amp; Masuk Dashboard</button>

          <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 8px;">
            <button type="button" class="portal-btn-detail" style="flex: 1;" onclick="backPortalAuthForm()">Ubah Nomor</button>
            <button type="button" class="portal-btn-detail" style="flex: 1;" onclick="resendPortalOtp()">Kirim Ulang OTP</button>
          </div>
        </form>

        <div class="login-footer">
          <div class="footer-links">
            <a href="{{ url('/') }}">&larr; Beranda Sanggara</a> &bull; <a href="{{ url('/login') }}">Login Admin / Kasir</a>
          </div>
          <div class="footer-copy">2026. Sanggar Bunda Febri (Galeri SBF)</div>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.PORTAL_PAGE_MODE = 'login';
    window.PORTAL_REDIRECT_URL = @json(url('/pelanggan'));
  </script>
  <script src="{{ asset('js/portal-pelanggan.js') }}"></script>
</body>
</html>
