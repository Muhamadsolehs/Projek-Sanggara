<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Sanggara — Sewa Busana Tari, Kebaya, & Pengantin Purwakarta | Galeri SBF</title>
  <meta name="description" content="Platform reservasi busana tari Jaipong, kebaya wisuda, baju pengantin Sunda, dan aksesoris siger terlengkap di Purwakarta. Kualitas Grade A, steril, wangi, dengan ketersediaan unit real-time.">

  <!-- Plus Jakarta Sans Font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="ac-landing-body">

  <!-- ================= ACETERNITY FLOATING GLASS NAVBAR ================= -->
  <header class="shadcn-header ac-glass-header" id="topNavbar">
    <div class="shadcn-container">
      <div class="shadcn-nav-inner">
        <!-- Brand Logo -->
        <a href="#home" class="shadcn-logo-wrap">
          <img src="{{ asset('image/logo.png') }}" alt="Sanggara Logo" class="shadcn-logo-img">
          <span class="shadcn-logo-text">sanggara<span>.</span></span>
          <span class="shadcn-badge-tag">Galeri SBF</span>
        </a>

        <!-- Segmented Floating Pill Nav Menu -->
        <nav class="shadcn-nav-menu ac-floating-nav" aria-label="Navigasi Utama">
          <a href="#home" class="active">Beranda</a>
          <a href="#bento-keunggulan">Keunggulan</a>
          <a href="#katalog">Katalog Busana</a>
          <a href="#faq">Syarat & FAQ</a>
          <a href="#lokasi">Kontak & Lokasi</a>
        </nav>

        <!-- Action Buttons -->
        <div class="shadcn-header-actions">
          @auth
            @if(auth()->user()->role === 'pelanggan')
              <a href="{{ url('/pelanggan') }}" class="btn-shadcn-outline ac-btn-ghost" title="Buka Dashboard Pelanggan">
                <span>Portal Pelanggan</span>
              </a>
            @else
              <a href="{{ url('/dashboard') }}" class="btn-shadcn-outline ac-btn-ghost" title="Buka Dashboard Sistem">
                <span>Dashboard</span>
              </a>
            @endif
          @else
            <a href="{{ url('/login') }}" class="btn-shadcn-outline ac-btn-ghost" title="Masuk ke Akun Pelanggan atau Admin/Kasir">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
              <span>Masuk</span>
            </a>
          @endauth
          <button type="button" class="btn-ac-moving-border nav-cta-btn" onclick="openBookingDialog()">
            <span class="btn-ac-inner">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span>Booking Online</span>
            </span>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- ================= ACETERNITY HERO WITH BACKGROUND BEAMS, SPOTLIGHT & METEORS ================= -->
  <div class="hero-ambient-wrap ac-hero-stage" id="heroStage">
    <!-- Aceternity Grid Backdrop + Interactive Cursor Spotlight + Sweeping Light Beams -->
    <div class="ac-hero-grid-bg" aria-hidden="true"></div>
    <div class="ac-hero-cursor-spotlight" aria-hidden="true"></div>
    <div class="hero-radial-glow" aria-hidden="true"></div>
    <div class="ac-hero-beams" aria-hidden="true">
      <span class="ac-beam ac-beam-1"></span>
      <span class="ac-beam ac-beam-2"></span>
      <span class="ac-beam ac-beam-3"></span>
    </div>

    <section class="hero-editorial" id="home">
      <div class="shadcn-container">
        <div class="hero-editorial-center">
          <!-- Aceternity Shimmer Pill Badge -->
          <a href="#bento-keunggulan" class="hero-announcement-badge ac-shimmer-pill">
            <span class="pulsating-indicator"></span>
            <span>Galeri Seni Tradisional SBF • Purwakarta, Jawa Barat</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </a>

          <!-- Aceternity Hero Highlight Headline -->
          <h1 class="hero-editorial-h1">
            Sewa Busana Tradisi & Modern, <br>
            <span class="ac-text-highlight">
              <span class="gradient-emerald">Dikelola Secara Presisi.</span>
            </span>
          </h1>

          <!-- High-End Subtitle -->
          <p class="hero-editorial-sub">
            Platform reservasi busana tari Jaipong, kebaya wisuda, dan busana adat pengantin Sunda terlengkap di Purwakarta. Koleksi berstandar Grade A, higienis, steril, dengan transparansi ketersediaan unit berbasis kalender digital.
          </p>

          <!-- Primary Moving-Border CTA & Secondary Glass CTA -->
          <div class="hero-cta-buttons">
            <button type="button" class="btn-ac-moving-border hero-btn-primary" onclick="openBookingDialog()">
              <span class="btn-ac-inner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>Reservasi Busana Sekarang</span>
              </span>
            </button>
            <a href="#katalog" class="btn-shadcn-outline hero-btn-secondary ac-btn-glass">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <span>Jelajahi Koleksi Busana</span>
            </a>
          </div>

          <!-- Hero Metrics Glass Strip (Live from Database) -->
          <div class="hero-metrics-strip ac-spotlight" data-spotlight="true">
            <div class="metric-item">
              <span class="metric-num" id="heroMetricUnitsVal">-</span>
              <span class="metric-lbl">Unit Busana Siap Pakai</span>
            </div>
            <div class="metric-sep"></div>
            <div class="metric-item">
              <span class="metric-num" id="heroMetricProdukVal">-</span>
              <span class="metric-lbl">Koleksi Katalog Galeri</span>
            </div>
            <div class="metric-sep"></div>
            <div class="metric-item">
              <span class="metric-num" id="heroMetricKategoriVal">-</span>
              <span class="metric-lbl">Kategori Busana &amp; Adat</span>
            </div>
            <div class="metric-sep"></div>
            <div class="metric-item">
              <span class="metric-num">100%</span>
              <span class="metric-lbl">Higienis &amp; Steril Uap</span>
            </div>
          </div>
        </div>

        <!-- Aceternity Obsidian 3D Interactive Showcase Console -->
        <div class="hero-3d-perspective">
          <div class="hero-preview-frame ac-obsidian-console ac-spotlight" id="heroShowcaseConsole" data-spotlight="true">
            <!-- Top Beam + Subtle Falling Meteors inside Obsidian Frame -->
            <div class="ac-console-beam-top" aria-hidden="true"></div>
            <div class="ac-meteors-layer" aria-hidden="true">
              <span class="ac-meteor"></span>
              <span class="ac-meteor"></span>
              <span class="ac-meteor"></span>
              <span class="ac-meteor"></span>
            </div>

            <div class="preview-frame-topbar">
              <div class="topbar-traffic-dots">
                <span class="topbar-dot dot-red"></span>
                <span class="topbar-dot dot-amber"></span>
                <span class="topbar-dot dot-emerald"></span>
              </div>

              <!-- Costume Switcher Tabs (Hydrated from Database) -->
              <div class="hero-deck-selector" id="heroDeckSelector">
                <button type="button" class="btn-deck-switch active" data-deck="0">Pilihan 1</button>
                <button type="button" class="btn-deck-switch" data-deck="1">Pilihan 2</button>
                <button type="button" class="btn-deck-switch" data-deck="2">Pilihan 3</button>
              </div>

              <div class="topbar-title-tag">
                <span class="pulsating-indicator" style="width: 6px; height: 6px;"></span>
                <span>Live Engine v2.4</span>
              </div>
            </div>

            <div class="preview-grid-split">
              <!-- Left: Reactive Product Showcase Item -->
              <div class="preview-card-left">
                <div class="preview-thumb-glow-wrap">
                  <img id="heroDeckThumb" src="{{ asset('uploads/produk/prod_1_1795514255.png') }}" alt="Busana Tari Sutra" class="preview-item-thumb" onerror="this.src='{{ asset('image/logo.png') }}'">
                </div>
                <div class="preview-item-info">
                  <span id="heroDeckCat" class="preview-item-cat">Busana Tari Tradisional</span>
                  <h4 id="heroDeckName">Busana Tari Jaipong Sutra</h4>
                  <p id="heroDeckDesc">Bahan sutra halus, bordir prada emas, lengkap selendang &bull; Grade A</p>
                  <span id="heroDeckStatus" class="preview-badge-status">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg>
                    <span>3 Unit Bebas &bull; Siap Disewa</span>
                  </span>
                </div>
              </div>

              <!-- Right: Micro Stepper Timeline & Instant Booking -->
              <div class="preview-card-right">
                <div class="timeline-micro-stepper">
                  <div class="stepper-col">
                    <span class="step-lbl">Ambil (H-1)</span>
                    <strong class="step-val" id="heroStepAmbil">Jumat, 29 Nov</strong>
                  </div>
                  <div class="stepper-col stepper-col-active">
                    <span class="step-lbl">Pakai (Hari H)</span>
                    <strong class="step-val" id="heroStepPakai">Sabtu, 30 Nov</strong>
                  </div>
                  <div class="stepper-col">
                    <span class="step-lbl">Kembali (H+1)</span>
                    <strong class="step-val" id="heroStepKembali">Minggu, 01 Des</strong>
                  </div>
                </div>
                <div class="preview-dp-bar">
                  <span class="preview-dp-text">Kunci Jadwal Cukup: <strong id="heroDeckDpPill">DP 25% (Rp 37.500)</strong></span>
                  <button type="button" id="heroQuickBookBtn" class="btn-card-book btn-console-book">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>Booking Ini</span>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ================= ACETERNITY INFINITE MOVING CARDS STRIP ================= -->
  <section class="ac-marquee-section" aria-label="Sorotan Layanan & Jaminan Kualitas Sanggara">
    <div class="ac-marquee-mask">
      <div class="ac-marquee-track">
        <!-- Group A -->
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Busana Tari Jaipong & Kreasi</strong>
            <span>Bahan sutra halus &amp; bordir prada emas siap pentas</span>
          </div>
        </div>
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Sterilisasi Uap Bersuhu Terkontrol</strong>
            <span>Higienis, bebas noda, &amp; wangi melati segar</span>
          </div>
        </div>
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kalender Sewa Anti-Bentrok</strong>
            <span>Validasi otomatis ketersediaan per nomor unit</span>
          </div>
        </div>
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kebaya Wisuda &amp; Resepsi Modern</strong>
            <span>Koleksi brokat premium berfuring adem &amp; nyaman</span>
          </div>
        </div>
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kunci Jadwal Cukup DP 25%</strong>
            <span>Pelunasan mudah saat pengambilan unit di kasir SBF</span>
          </div>
        </div>
        <div class="ac-marquee-card">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Paket Adat &amp; Siger Sunda Lengkap</strong>
            <span>Kembang goyang, kilat bahu, hingga ronce melati steril</span>
          </div>
        </div>
        <!-- Group B (Duplicate for seamless infinite loop) -->
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Busana Tari Jaipong &amp; Kreasi</strong>
            <span>Bahan sutra halus &amp; bordir prada emas siap pentas</span>
          </div>
        </div>
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Sterilisasi Uap Bersuhu Terkontrol</strong>
            <span>Higienis, bebas noda, &amp; wangi melati segar</span>
          </div>
        </div>
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kalender Sewa Anti-Bentrok</strong>
            <span>Validasi otomatis ketersediaan per nomor unit</span>
          </div>
        </div>
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kebaya Wisuda &amp; Resepsi Modern</strong>
            <span>Koleksi brokat premium berfuring adem &amp; nyaman</span>
          </div>
        </div>
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Kunci Jadwal Cukup DP 25%</strong>
            <span>Pelunasan mudah saat pengambilan unit di kasir SBF</span>
          </div>
        </div>
        <div class="ac-marquee-card" aria-hidden="true">
          <span class="ac-marquee-dot"></span>
          <div>
            <strong>Paket Adat &amp; Siger Sunda Lengkap</strong>
            <span>Kembang goyang, kilat bahu, hingga ronce melati steril</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ACETERNITY BENTO GRID + CARD SPOTLIGHT ================= -->
  <section class="section-wrapper ac-reveal" id="bento-keunggulan">
    <div class="shadcn-container">
      <div class="section-head-shadcn">
        <span class="section-eyebrow">Rekayasa Kualitas Layanan</span>
        <h2 class="section-title-shadcn">Standar Profesional Galeri Sanggar Bunda Febri</h2>
        <p class="section-desc-shadcn">Kami memadukan seni busana Nusantara dengan sistem pengelolaan sewa modern yang transparan, steril, dan tepat waktu.</p>
      </div>

      <div class="bento-grid-shadcn">
        <!-- Bento 1: Sterilisasi & Grade A (Large 2-col) -->
        <div class="bento-card ac-bento-spotlight span-2" data-spotlight="true">
          <div class="bento-card-header-row">
            <div class="bento-icon-sq">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
            </div>
            <div class="bento-visual-tag">
              <span class="pulsating-indicator" style="width: 6px; height: 6px;"></span>
              <span>QC Textile Protocol</span>
            </div>
          </div>
          <h3 class="bento-card-title">Perawatan &amp; Sterilisasi Higienis Grade A</h3>
          <p class="bento-card-desc">
            Setiap busana melewati protokol pencucian tekstil khusus, sterilisasi uap bersuhu terkontrol untuk mematikan kuman tanpa merusak serat kain sutra dan bordir prada emas, serta diberi wewangian khas melati segar yang tahan lama.
          </p>
          <div class="bento-pipeline-visual">
            <div class="pipeline-node"><span>01</span> Cuci Serat Sutra</div>
            <span class="pipeline-arrow">→</span>
            <div class="pipeline-node"><span>02</span> Sterilisasi Uap</div>
            <span class="pipeline-arrow">→</span>
            <div class="pipeline-node active"><span>03</span> Inspeksi Grade A</div>
          </div>
          <div class="bento-interactive-pill-row">
            <span class="bento-micro-badge highlight">✓ Sterilisasi Uap Bersuhu Terkontrol</span>
            <span class="bento-micro-badge">✓ Bebas Bau &amp; Noda</span>
            <span class="bento-micro-badge">✓ Wewangian Melati Segar</span>
            <span class="bento-micro-badge">✓ 100% Siap Panggung</span>
          </div>
        </div>

        <!-- Bento 2: Anti-Bentrok Jadwal (1-col) -->
        <div class="bento-card ac-bento-spotlight" data-spotlight="true">
          <div class="bento-card-header-row">
            <div class="bento-icon-sq">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            </div>
            <span class="bento-visual-tag">Real-Time Lock</span>
          </div>
          <h3 class="bento-card-title">Alokasi Unit Anti-Bentrok</h3>
          <p class="bento-card-desc">
            Algoritma sistem Sanggara secara presisi memverifikasi ketersediaan unit spesifik per tanggal. Jika Unit 1 terpakai, sistem otomatis menawarkan Unit 2 yang bebas.
          </p>
          <div class="bento-unit-demo" id="bentoUnitDemo">
            <div class="unit-demo-row busy">
              <span>Unit #01 • Kebaya Brokat</span>
              <span class="unit-status-pill">Terjadwal</span>
            </div>
            <div class="unit-demo-row free">
              <span>Unit #02 • Kebaya Brokat</span>
              <span class="unit-status-pill">● Siap Disewa</span>
            </div>
          </div>
          <div class="bento-interactive-pill-row">
            <span class="bento-micro-badge highlight" style="width: 100%; justify-content: center;">
              Overlap-Free Engine (Zero Conflict)
            </span>
          </div>
        </div>

        <!-- Bento 3: Fleksibilitas DP 25% with Interactive Micro-Calculator (1-col) -->
        <div class="bento-card ac-bento-spotlight" data-spotlight="true">
          <div class="bento-card-header-row">
            <div class="bento-icon-sq">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <span class="bento-visual-tag">Simulasi Instan</span>
          </div>
          <h3 class="bento-card-title">Fleksibel Booking Cukup DP 25%</h3>
          <p class="bento-card-desc" style="margin-bottom: 12px;">
            Cukup bayar uang muka 25% untuk mengunci jadwal sewa busana. Sisa tagihan dibayarkan dengan tenang saat pengambilan barang di kasir.
          </p>

          <!-- Interactive DP Micro Calculator -->
          <div class="bento-calculator-box">
            <div class="bento-calc-row">
              <label for="bentoCalcSelect" class="bento-calc-lbl">Simulasi Koleksi Busana:</label>
              <select id="bentoCalcSelect" class="bento-calc-select">
                <option value="150000" selected>Busana Tari Jaipong (Rp 150.000)</option>
                <option value="120000">Kebaya Modern Brokat (Rp 120.000)</option>
                <option value="350000">Gaun Pengantin Sunda (Rp 350.000)</option>
                <option value="60000">Atasan Jaipong (Rp 60.000)</option>
              </select>
            </div>
            <div class="bento-calc-results">
              <div class="calc-res-item">
                <span class="calc-res-sub">Kunci Unit (DP 25%):</span>
                <span class="calc-res-val dp" id="bentoDpResult">Rp 37.500</span>
              </div>
              <div class="calc-res-divider"></div>
              <div class="calc-res-item">
                <span class="calc-res-sub">Pelunasan di Kasir:</span>
                <span class="calc-res-val sisa" id="bentoSisaResult">Rp 112.500</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Bento 4: Fasilitas Galeri & Fitting (Large 2-col) -->
        <div class="bento-card ac-bento-spotlight span-2" data-spotlight="true">
          <div class="bento-card-header-row">
            <div class="bento-icon-sq">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polygon points="12 8 8 12 12 16 16 12 12 8"></polygon></svg>
            </div>
            <span class="bento-visual-tag">Galeri Fisik Purwakarta</span>
          </div>
          <h3 class="bento-card-title">Ruang Fitting Privat &amp; Paket Aksesoris Siger Sunda Lengkap</h3>
          <p class="bento-card-desc">
            Galeri SBF menyediakan ruang pengukuran dan fitting privat ber-AC untuk memastikan ukuran pas di tubuh. Dilengkapi paket aksesoris perhiasan tradisional kuningan emas, mahkota siger Sunda, kembang goyang, kilat bahu, hingga ronce melati steril.
          </p>
          <div class="bento-interactive-pill-row">
            <span class="bento-micro-badge highlight">● Galeri Buka Setiap Hari (08.00 - 20.00 WIB)</span>
            <span class="bento-micro-badge">📍 Cihideung Indah Blok A1, Purwakarta</span>
            <span class="bento-micro-badge">✓ Fitting Privat Ber-AC</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KATALOG BUSANA (ACETERNITY SPOTLIGHT GRID & REAL-TIME FEED) ================= -->
  <section class="section-wrapper catalog-bg-section ac-reveal" id="katalog">
    <div class="ac-catalog-dot-bg" aria-hidden="true"></div>
    <div class="shadcn-container">
      <div class="section-head-shadcn">
        <span class="section-eyebrow">Eksplorasi Katalog</span>
        <h2 class="section-title-shadcn">Koleksi Busana Tari, Kebaya, &amp; Pengantin</h2>
        <p class="section-desc-shadcn">Pilih koleksi busana yang siap dipakai, periksa ketersediaan unit, dan lakukan reservasi langsung secara instan.</p>
      </div>

      <!-- Segmented Tabs & Search Bar -->
      <div class="catalog-header-bar">
        <div class="shadcn-tabs-list" id="landingCatalogTabs">
          <button type="button" class="shadcn-tab-trigger active" data-tab="all">Semua Koleksi</button>
        </div>

        <div class="catalog-filter-right">
          <span id="catalogItemCounter" class="catalog-counter-pill">Memuat koleksi...</span>
          <div class="shadcn-search-wrap">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="catalogSearchInput" class="shadcn-search-input" placeholder="Cari busana / kebaya...">
          </div>
        </div>
      </div>

      <!-- Products Grid -->
      <div class="shadcn-products-grid" id="catalogProductsGrid">
        <!-- Rendered reactively by js/landing.js from backend API -->
        <div style="grid-column: 1 / -1; text-align: center; padding: 48px; color: var(--text-muted); font-size: 14px;">
          Memuat katalog busana Galeri SBF...
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ACETERNITY TRACING BEAM FAQ & KETENTUAN ================= -->
  <section class="section-wrapper ac-reveal" id="faq">
    <div class="shadcn-container">
      <div class="section-head-shadcn">
        <span class="section-eyebrow">Tanya Jawab &amp; Syarat Sewa</span>
        <h2 class="section-title-shadcn">Pertanyaan yang Sering Diajukan</h2>
        <p class="section-desc-shadcn">Informasi transparan mengenai ketentuan peminjaman, durasi sewa, uang muka, dan perawatan busana.</p>
      </div>

      <div class="ac-tracing-beam-wrap">
        <div class="ac-tracing-beam-track" aria-hidden="true">
          <div class="ac-tracing-beam-progress" id="faqTracingProgress"></div>
        </div>

        <div class="shadcn-accordion-list">
          <!-- FAQ 1 -->
          <div class="shadcn-accordion-item open">
            <span class="ac-beam-node" aria-hidden="true"></span>
            <button type="button" class="shadcn-accordion-trigger">
              <span>Bagaimana alur perhitungan durasi sewa dan tanggal pengambilan?</span>
              <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="shadcn-accordion-content">
              Sewa busana di Sanggara dihitung per hari pemakaian (1 hari pakai). Pelanggan berhak mengambil barang pada H-1 (sehari sebelum hari pemakaian) mulai pukul 10.00 WIB, dan wajib mengembalikan pada H+1 maksimal pukul 18.00 WIB tanpa dikenakan biaya sewa tambahan hari.
            </div>
          </div>

          <!-- FAQ 2 -->
          <div class="shadcn-accordion-item">
            <span class="ac-beam-node" aria-hidden="true"></span>
            <button type="button" class="shadcn-accordion-trigger">
              <span>Apakah saya bisa membayar uang muka (DP) 25% terlebih dahulu?</span>
              <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="shadcn-accordion-content">
              Ya! Untuk mengunci jadwal agar busana tidak diambil penyewa lain, Anda cukup membayar DP minimal 25%. Pelunasan sisa tagihan 75% dapat diselesaikan saat Anda mengambil unit fisik di kasir Galeri SBF.
            </div>
          </div>

          <!-- FAQ 3 -->
          <div class="shadcn-accordion-item">
            <span class="ac-beam-node" aria-hidden="true"></span>
            <button type="button" class="shadcn-accordion-trigger">
              <span>Apakah busana yang disewa harus dicuci terlebih dahulu sebelum dikembalikan?</span>
              <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="shadcn-accordion-content">
              Tidak perlu dicuci oleh penyewa. Seluruh busana tari Jaipong, kebaya brokat, dan gaun pengantin memiliki bahan sensitif (sutra dan bordir emas prada). Tim laundry profesional Galeri SBF yang akan menangani pembersihan dan sterilisasi uap khusus setelah unit dikembalikan.
            </div>
          </div>

          <!-- FAQ 4 -->
          <div class="shadcn-accordion-item">
            <span class="ac-beam-node" aria-hidden="true"></span>
            <button type="button" class="shadcn-accordion-trigger">
              <span>Bisakah saya mencoba (fitting) ukuran busana terlebih dahulu di galeri?</span>
              <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="shadcn-accordion-content">
              Sangat bisa! Galeri SBF menyediakan kamar ganti fitting yang bersih, ber-AC, dan nyaman. Anda dapat datang langsung ke galeri kami di Perum Cihideung Indah Blok A1 Purwakarta pada jam operasional untuk mencocokkan ukuran tubuh dan aksesoris.
            </div>
          </div>

          <!-- FAQ 5 -->
          <div class="shadcn-accordion-item">
            <span class="ac-beam-node" aria-hidden="true"></span>
            <button type="button" class="shadcn-accordion-trigger">
              <span>Apakah bisa menyewa beberapa busana berbeda pada tanggal acara yang sama?</span>
              <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
            </button>
            <div class="shadcn-accordion-content">
              Tentu saja bisa! Sistem Sanggara mendukung multi-booking pada tanggal yang sama, asalkan unit fisik busana yang dipilih berbeda (unit yang sudah dipesan otomatis terkunci, sedangkan unit lain yang bebas tetap siap disewa).
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ACETERNITY SPOTLIGHT LOKASI & KONTAK GALERI ================= -->
  <section class="section-wrapper ac-reveal" id="lokasi" style="background-color: var(--bg-subtle); border-top: 1px solid var(--border-color);">
    <div class="shadcn-container">
      <div class="location-card-clean ac-spotlight" data-spotlight="true">
        <div class="location-details-col">
          <span class="section-eyebrow">Kunjungan Langsung</span>
          <h3>Galeri Sanggar Bunda Febri (SBF)</h3>
          <p>Kunjungi galeri kami untuk konsultasi koreografi tari, pemilihan bahan kebaya wisuda, dan paket tata rias busana pengantin Sunda.</p>

          <div class="location-meta-row">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <div>
              <strong>Alamat Galeri Fisik:</strong><br>
              Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta, Jawa Barat.
            </div>
          </div>

          <div class="location-meta-row">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            <div>
              <strong>Jam Operasional:</strong><br>
              Setiap Hari: 08.00 – 20.00 WIB (Termasuk Hari Libur / Weekend)
            </div>
          </div>

          <div class="location-cta-row">
            <a href="https://wa.me/6281234567890?text=Halo%20Admin%20Sanggara%20SBF%2C%20saya%20ingin%20konsultasi%20jadwal%20sewa%20busana" target="_blank" class="btn-ac-moving-border" style="height: 42px;">
              <span class="btn-ac-inner">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                <span>Hubungi WhatsApp Admin</span>
              </span>
            </a>
            <a href="https://maps.google.com/?q=Purwakarta" target="_blank" class="btn-shadcn-outline ac-btn-glass" style="height: 42px;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span>Petunjuk Google Maps</span>
            </a>
          </div>
        </div>

        <div class="location-map-frame">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.856999298455!2d107.4414!3d-6.5398!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMzInMjMuMyJTIDEwN8KwMjYnMjkuMCJF!5e0!3m2!1sen!2sid!4v1600000000000" 
            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy">
          </iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= ACETERNITY OBSIDIAN GRID FOOTER ================= -->
  <footer class="shadcn-footer ac-obsidian-footer">
    <div class="ac-footer-glow-line" aria-hidden="true"></div>
    <div class="shadcn-container">
      <div class="footer-inner-flex">
        <div class="footer-brand-row">
          <img src="{{ asset('image/logo.png') }}" alt="Logo Sanggara" class="footer-logo-img">
          <span class="footer-logo-text">sanggara<span>.</span></span>
          <span class="footer-brand-sub">&bull; Sistem Informasi Persewaan Sanggar Bunda Febri (SBF)</span>
        </div>

        <ul class="footer-quick-links">
          <li><a href="#home">Beranda</a></li>
          <li><a href="#bento-keunggulan">Keunggulan</a></li>
          <li><a href="#katalog">Katalog Busana</a></li>
          <li><a href="#faq">FAQ</a></li>
          <li><a href="{{ url('/pelanggan') }}">Portal Pelanggan</a></li>
          <li><a href="{{ url('/login') }}">Masuk Akun</a></li>
        </ul>
      </div>

      <div class="footer-bottom-meta">
        <span>&copy; {{ date('Y') }} Sanggara (Sanggar Bunda Febri). Purwakarta, Jawa Barat.</span>
        <span>Powered by Pratama Solusi Teknologi &bull; Aceternity UI</span>
      </div>
    </div>
  </footer>

  <!-- ================= DIALOG: DAFTAR/VERIFIKASI WA & BOOKING ONLINE ================= -->
  <div class="shadcn-dialog-overlay" id="bookingDialogOverlay" onclick="if(event.target===this) closeBookingDialog()">
    <div class="shadcn-dialog-card">
      <div class="shadcn-dialog-header">
        <div>
          <h3 class="dialog-title-h3" id="dialogMainTitle">Daftar Akun Pelanggan</h3>
          <p class="dialog-desc-p" id="dialogMainDesc">Lengkapi data diri, kata sandi, dan verifikasi nomor WhatsApp untuk melanjutkan booking busana.</p>
        </div>
        <button type="button" class="btn-dialog-close" onclick="closeBookingDialog()" aria-label="Tutup Dialog">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <!-- 2-Step Verification Indicator -->
      <div class="dialog-stepper-bar" id="dialogStepperBar">
        <div class="dialog-step-pill active" id="stepPillWa">
          <span class="step-num-circle">1</span>
          <span>Daftar &amp; Verifikasi WA</span>
        </div>
        <div class="dialog-step-pill" id="stepPillBooking">
          <span class="step-num-circle">2</span>
          <span>Login &amp; Booking Portal</span>
        </div>
      </div>

      <div class="shadcn-dialog-body">
        <div id="waDialogAlert" class="dialog-alert-box" style="display: none;"></div>

        <!-- PANEL 1: DAFTAR AKUN PELANGGAN & VERIFIKASI WA -->
        <div id="waAuthPanel">
          <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; border-radius:10px; background:#f8fafc; border:1px solid #e2e8f0; margin-bottom:14px; font-size:12.5px; color:#475569;">
            <span>Sudah pernah mendaftar sebelumnya?</span>
            <a id="dialogLoginRedirectLink" href="{{ url('/login') }}" style="color:#059669; font-weight:700; text-decoration:none; white-space:nowrap;">Masuk di sini &rarr;</a>
          </div>

          <form id="waRegisterForm" onsubmit="handleRequestWaOtp(event)">
            <div class="shadcn-form-item" id="regNameGroup">
              <label class="shadcn-label" for="regCustName">Nama Lengkap (Username Login) <span style="color: #ef4444;">*</span></label>
              <input type="text" id="regCustName" class="shadcn-input" placeholder="Contoh: Siti Nurhaliza" required>
            </div>

            <div class="shadcn-form-item">
              <label class="shadcn-label" for="regCustPhone">Nomor WhatsApp Aktif <span style="color: #ef4444;">*</span></label>
              <input type="tel" id="regCustPhone" class="shadcn-input" placeholder="08xxxxxxxxxx (untuk OTP &amp; notifikasi sewa)" required>
            </div>

            <div class="shadcn-form-row" id="regPasswordGroup">
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="regCustPassword">Kata Sandi <span style="color: #ef4444;">*</span></label>
                <input type="password" id="regCustPassword" class="shadcn-input" minlength="6" placeholder="Min. 6 karakter" required>
              </div>
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="regCustPasswordConfirm">Ulangi Kata Sandi <span style="color: #ef4444;">*</span></label>
                <input type="password" id="regCustPasswordConfirm" class="shadcn-input" minlength="6" placeholder="Ketik ulang kata sandi" required>
              </div>
            </div>

            <div class="shadcn-form-row" id="regRegionGroup">
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="regCustKec">Kecamatan (Purwakarta) <span style="color: #ef4444;">*</span></label>
                <select id="regCustKec" class="shadcn-select" onchange="onRegDistrictChange()" required>
                  <option value="3214100" data-name="Purwakarta" selected>Kecamatan Purwakarta</option>
                </select>
              </div>
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="regCustKel">Kelurahan / Desa <span style="color: #ef4444;">*</span></label>
                <select id="regCustKel" class="shadcn-select" required>
                  <option value="Nagri Kaler" selected>Nagri Kaler</option>
                </select>
              </div>
            </div>

            <div class="shadcn-form-item" id="regAddressGroup">
              <label class="shadcn-label" for="regCustAddress">Alamat Lengkap <span style="color: #ef4444;">*</span></label>
              <input type="text" id="regCustAddress" class="shadcn-input" placeholder="Nama jalan, blok, RT/RW, atau patokan rumah..." required>
            </div>

            <button type="submit" id="btnSendWaOtp" class="btn-dialog-submit">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
              <span>Kirim Kode Verifikasi OTP ke WhatsApp</span>
            </button>
          </form>
        </div>

        <!-- PANEL 2: INPUT & VERIFIKASI 6-DIGIT OTP WHATSAPP -->
        <div id="waOtpPanel" style="display: none;">
          <div id="waOtpSandboxBanner" class="dialog-alert-box dialog-alert-sandbox" style="display: none;"></div>

          <form onsubmit="handleVerifyWaOtp(event)">
            <div class="shadcn-form-item">
              <label class="shadcn-label" for="waOtpCodeInput">Masukkan 6 Digit Kode OTP WhatsApp <span style="color: #ef4444;">*</span></label>
              <input type="text" id="waOtpCodeInput" class="otp-code-input" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" placeholder="••••••" required>
              <div style="font-size: 12px; color: var(--text-muted); margin-top: 6px; text-align: center;" id="waOtpTargetHint">
                Dikirim ke nomor WhatsApp Anda (berlaku 10 menit).
              </div>
            </div>

            <label class="wa-notif-check-row">
              <input type="checkbox" id="otpWaNotifOptIn" checked>
              <span><strong>Aktifkan Notifikasi WhatsApp</strong> untuk konfirmasi booking, pengingat H-1 pengambilan, dan pengembalian busana.</span>
            </label>

            <button type="submit" id="btnVerifyWaOtp" class="btn-dialog-submit">
              <span>Verifikasi WhatsApp &amp; Lanjut Login</span>
            </button>

            <div style="display: flex; justify-content: space-between; margin-top: 12px; font-size: 12.5px;">
              <button type="button" class="btn-switch-wa" onclick="backToWaAuth()">&larr; Ubah Nomor</button>
              <button type="button" class="btn-switch-wa" onclick="resendWaOtp()">Kirim Ulang OTP</button>
            </div>
          </form>
        </div>

        <!-- PANEL 3: FORM BOOKING ONLINE (UNTUK PELANGGAN TERVERIFIKASI WA) -->
        <div id="bookingFormPanel" style="display: none;">
          <div class="verified-customer-banner">
            <div class="verified-cust-info">
              <strong id="verifiedCustNameLabel">✓ Terverifikasi WA</strong>
              <span id="verifiedCustPhoneLabel">-</span>
            </div>
            <button type="button" class="btn-switch-wa" onclick="logoutVerifiedCustomer()">Ganti Nomor</button>
          </div>

          <form onsubmit="submitBookingDialog(event)">
            <!-- Busana Pilihan -->
            <div class="shadcn-form-item">
              <label class="shadcn-label" for="dialogProductSelect">Koleksi Busana Pilihan <span style="color: #ef4444;">*</span></label>
              <select id="dialogProductSelect" class="shadcn-select" onchange="calculateDialogPrice()" required>
                <option value="" disabled selected>-- Pilih Busana Koleksi --</option>
              </select>
            </div>

            <!-- Tanggal Pemakaian & Pengambilan Otomatis H-1 -->
            <div class="shadcn-form-row">
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="dialogTglPakai">Tanggal Pemakaian (Hari-H) <span style="color: #ef4444;">*</span></label>
                <input type="date" id="dialogTglPakai" class="shadcn-input" onchange="syncDialogPickupDate()" required>
              </div>
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="dialogTglAmbil">Pengambilan (H-1 Otomatis)</label>
                <input type="date" id="dialogTglAmbil" class="shadcn-input" readonly style="background: var(--bg-subtle); color: var(--text-muted);">
              </div>
            </div>

            <!-- Opsi Pembayaran (Radio Cards) -->
            <div class="shadcn-form-item">
              <label class="shadcn-label">Opsi Pembayaran Uang Muka</label>
              <div class="payment-radio-group">
                <div class="radio-card-item selected" onclick="this.querySelector('input').click()">
                  <input type="radio" name="dialogOpsiBayar" value="dp" checked style="accent-color: #059669;">
                  <div>
                    <strong style="display: block; font-size: 13px;">Uang Muka (DP 25%)</strong>
                    <span style="font-size: 11px; color: var(--text-muted);">Kunci jadwal sewa</span>
                  </div>
                </div>
                <div class="radio-card-item" onclick="this.querySelector('input').click()">
                  <input type="radio" name="dialogOpsiBayar" value="lunas" style="accent-color: #059669;">
                  <div>
                    <strong style="display: block; font-size: 13px;">Bayar Lunas (100%)</strong>
                    <span style="font-size: 11px; color: var(--text-muted);">Selesai di awal</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Catatan Tambahan -->
            <div class="shadcn-form-item">
              <label class="shadcn-label" for="dialogCustNotes">Catatan Khusus (Ukuran / Aksesoris)</label>
              <input type="text" id="dialogCustNotes" class="shadcn-input" placeholder="Contoh: Butuh ukuran M, lengkap dengan siger sunda...">
            </div>

            <label class="wa-notif-check-row">
              <input type="checkbox" id="dialogWaNotifCheck" checked>
              <span>Kirim notifikasi status booking &amp; pengingat jadwal sewa ke WhatsApp saya.</span>
            </label>

            <!-- Pricing Card Breakdown -->
            <div class="dialog-pricing-summary">
              <div class="dialog-summary-line">
                <span>Tarif Sewa Satuan:</span>
                <span id="dialogPriceSubtotal">Rp 0</span>
              </div>
              <div class="dialog-summary-line">
                <span id="dialogPaymentLabel">Uang Muka (DP 25%):</span>
                <span style="font-weight: 600; color: #059669;">Dihitung Otomatis</span>
              </div>
              <div class="dialog-summary-line total">
                <span>Estimasi Bayar Awal:</span>
                <span id="dialogPriceTotal">Rp 0</span>
              </div>
            </div>

            <button type="submit" id="btnConfirmOnlineBooking" class="btn-dialog-submit">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"></polyline></svg>
              <span>Konfirmasi Booking &amp; Aktifkan Notifikasi WA</span>
            </button>
          </form>
        </div>

        <!-- PANEL 4: BOOKING BERHASIL -->
        <div id="bookingSuccessPanel" class="booking-success-card" style="display: none;">
          <div class="booking-success-hero">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            <h4>Booking Online Berhasil Terdaftar!</h4>
            <p id="bookingSuccessWaStatus">Jadwal &amp; unit busana Anda telah dikunci di sistem Galeri SBF.</p>
          </div>

          <div class="booking-success-meta" id="bookingSuccessMeta"></div>

          <div style="display: flex; flex-direction: column; gap: 8px;">
            <a id="bookingSuccessWaAdminLink" href="#" target="_blank" class="btn-dialog-submit" style="text-decoration: none;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
              <span>Kirim Konfirmasi ke WhatsApp Admin SBF</span>
            </a>
            <a href="{{ url('/pelanggan') }}" class="btn-shadcn-outline" style="width: 100%; height: 40px; text-decoration: none;">Lihat History &amp; Tracking Pesanan</a>
            <button type="button" class="btn-shadcn-outline" style="width: 100%; height: 40px;" onclick="resetDialogForAnotherBooking()">Booking Busana Lainnya</button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.SANGGARA_LOGGED_IN_CUSTOMER = @json(auth()->check() && auth()->user()?->role === 'pelanggan');
    window.SANGGARA_LOGIN_URL = @json(url('/login'));
    window.SANGGARA_PORTAL_BOOKING_URL = @json(url('/pelanggan/booking'));
  </script>
  <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
