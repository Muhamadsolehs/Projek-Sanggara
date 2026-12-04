<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Login - Sanggara Management System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
</head>
<body>
  <div class="login-page">
    <!-- Left Hero Banner (Aceternity Spotlight + Meteors + Grid) -->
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
          <span>SANGGARA SYSTEM &bull; GALERI SBF</span>
        </div>
        <h1 class="brand-hero-title">Sanggar Bunda Febri <span>Management System</span></h1>
        <p class="brand-hero-subtitle">Galeri SBF | Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta</p>
      </div>
    </div>

    <!-- Right Login Form (CardSpotlight) -->
    <div class="login-form-panel">
      <div class="login-card" data-spotlight="true">
        <div class="login-header">
          <div class="login-logo">sanggara<span>.</span></div>
          <div class="login-subtitle">Masuk Akun Pelanggan, Kasir &amp; Admin</div>
        </div>

        @if(session('success') || request('registered'))
          <div style="background: #ecfdf5; border: 1px solid #34d399; color: #065f46; padding: 12px 14px; border-radius: 8px; font-size: 13px; margin-bottom: 18px; display: flex; align-items: flex-start; gap: 8px; line-height: 1.45;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink:0;margin-top:1px;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <span>{{ session('success') ?? 'Pendaftaran & verifikasi WhatsApp berhasil! Silakan login dengan Nama Lengkap (Username) dan kata sandi Anda.' }}</span>
          </div>
        @endif

        @if(session('error'))
          <div style="background: #fef2f2; border: 1px solid #f87171; color: #b91c1c; padding: 12px 14px; border-radius: 8px; font-size: 13.5px; margin-bottom: 20px; display: flex; align-items: center; gap: 8px;">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        <form class="login-form" action="{{ url('/login') }}" method="POST">
          @csrf
          <input type="hidden" name="intended_product" value="{{ old('intended_product', request('produk', '')) }}">

          <div class="form-group">
            <label class="form-label" for="loginInput">Username (Nama Lengkap) / Email</label>
            <input type="text" id="loginInput" name="login" class="form-input" value="{{ old('login', request('username', '')) }}" placeholder="Nama lengkap pelanggan atau email admin/kasir" required autofocus>
          </div>

          <div class="form-group">
            <label class="form-label" for="password">Kata Sandi</label>
            <div class="input-with-icon">
              <input type="password" id="password" name="password" class="form-input" placeholder="Masukkan kata sandi" required>
              <button type="button" class="toggle-password-btn" id="togglePasswordBtn" aria-label="Toggle password visibility">
                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                </svg>
              </button>
            </div>
          </div>

          <div style="display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap;">
            <a href="{{ url('/?daftar=1') }}" style="font-size: 12.5px; font-weight: 600; color: #059669; text-decoration: none;">Daftar Akun Pelanggan Baru</a>
            <a href="{{ url('/') }}" class="forgot-password-link" style="margin: 0;">Kembali ke Home</a>
          </div>

          <button type="submit" class="btn btn-login">Masuk ke Sistem</button>
        </form>

        <div class="login-footer">
          <div class="footer-links">
            <a href="#">Privacy Policy</a> • <a href="#">Terms and Condition</a>
          </div>
          <div class="footer-copy">2026. Pratama Solusi Teknologi</div>
        </div>
      </div>
    </div>
  </div>

  <script>
    const toggleBtn = document.getElementById('togglePasswordBtn');
    const pwdInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    if (toggleBtn && pwdInput) {
      toggleBtn.addEventListener('click', () => {
        const isPassword = pwdInput.type === 'password';
        pwdInput.type = isPassword ? 'text' : 'password';
        
        if (isPassword) {
          eyeIcon.innerHTML = `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>`;
        } else {
          eyeIcon.innerHTML = `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>`;
        }
      });
    }
  </script>
</body>
</html>
