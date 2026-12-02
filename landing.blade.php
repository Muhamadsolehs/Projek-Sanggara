<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Sanggara — Sewa Busana Tari, Kebaya, &amp; Pengantin Purwakarta | Galeri SBF</title>
  <meta name="description" content="Platform reservasi busana tari Jaipong, kebaya wisuda, baju pengantin Sunda, dan aksesoris siger terlengkap di Purwakarta. Kualitas Grade A, steril, wangi, dengan ketersediaan unit real-time.">

  <!-- Plus Jakarta Sans Font (Non-blocking preconnect) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="sbf-landing-body">

  <!-- ================= 1. TOP CLEAN NAVBAR (ACETERNITY FLOATING GLASS) ================= -->
  <header class="sbf-navbar ac-glass-header" id="topNavbar">
    <div class="shadcn-container">
      <div class="sbf-nav-inner">
        <a href="#home" class="sbf-brand">
          <img src="{{ asset('image/logo.png') }}" alt="Sanggara Logo" class="sbf-brand-logo-img" decoding="async">
          <span class="sbf-brand-text">sanggara<span>.</span></span>
          <span class="sbf-brand-tag">Galeri SBF</span>
        </a>

        <nav class="sbf-nav-links" id="sbfNavLinks" aria-label="Navigasi Utama">
          <a href="#home" class="active">Beranda</a>
          <a href="#populer">Populer</a>
          <a href="#keunggulan">Keunggulan</a>
          <a href="#katalog">Katalog</a>
          <a href="#lokasi">FAQ &amp; Lokasi</a>
        </nav>

        <div class="sbf-nav-actions">
          @auth
            @if(auth()->user()->role === 'pelanggan')
              <a href="{{ url('/pelanggan') }}" class="sbf-btn-ghost">Portal Pelanggan</a>
            @else
              <a href="{{ url('/dashboard') }}" class="sbf-btn-ghost">Dashboard</a>
            @endif
          @else
            <a href="{{ url('/login') }}" class="sbf-btn-ghost" title="Masuk Akun Pelanggan atau Admin/Kasir">Masuk</a>
          @endauth

          <button type="button" class="ac-moving-border" onclick="openBookingDialog()">
            <span class="ac-moving-inner">Booking</span>
          </button>

          <button type="button" class="sbf-mobile-toggle" id="sbfMobileToggle" onclick="toggleLandingMobileMenu()" aria-label="Buka Menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- ================= 2. HERO BANNER (ACETERNITY BEAMS + HIGHLIGHT) + FLOATING SEARCH DOCK ================= -->
  <section class="sbf-hero-section" id="home">
    <div class="shadcn-container">
      <div class="sbf-hero-banner ac-anim-surface in-viewport">
        <img src="{{ asset('image/landing/hero-attire.jpg') }}" alt="Koleksi Busana Adat & Kebaya Galeri SBF Purwakarta" class="sbf-hero-bg-img" decoding="async" fetchpriority="high">
        <div class="sbf-hero-scrim" aria-hidden="true"></div>
        <div class="ac-hero-grid" aria-hidden="true"></div>
        <div class="ac-hero-beams" aria-hidden="true">
          <span class="ac-beam ac-beam-1"></span>
          <span class="ac-beam ac-beam-2"></span>
        </div>

        <div class="sbf-hero-content">
          <a href="#keunggulan" class="sbf-hero-pill ac-shimmer-pill">
            <span class="sbf-live-dot" aria-hidden="true"></span>
            <span>Galeri Sanggar Bunda Febri (SBF) &bull; Purwakarta</span>
          </a>
          <h1 class="sbf-hero-title">
            Sewa Busana Adat &amp; Kebaya<br>
            <span class="ac-text-highlight">Anggun di Setiap Momen</span>
          </h1>
          <p class="sbf-hero-subtitle">
            Reservasi busana tari Jaipong, kebaya wisuda, pengantin Sunda Siger, hingga beskap dengan stok unit real-time, steril uap, dan notifikasi WhatsApp otomatis.
          </p>
        </div>
      </div>

      <!-- Floating Search & Real-Time Availability Bar (CardSpotlight) -->
      <div class="sbf-search-dock ac-spotlight" data-spotlight="true">
        <div class="sbf-search-dock-top">
          <div class="sbf-dock-tabs" id="heroQuickTabs">
            <button type="button" class="sbf-dock-tab active" data-tab="all" onclick="selectCatalogCategory('all', false)">Semua Koleksi</button>
            <button type="button" class="sbf-dock-tab" data-tab="tari" onclick="selectCatalogCategory('tari', false)">Busana Tari</button>
            <button type="button" class="sbf-dock-tab" data-tab="kebaya" onclick="selectCatalogCategory('kebaya', false)">Kebaya Wisuda</button>
            <button type="button" class="sbf-dock-tab" data-tab="pengantin" onclick="selectCatalogCategory('pengantin', false)">Pengantin Adat</button>
          </div>
          <div class="sbf-dock-live-stat" id="heroLiveMetricText">
            <span id="heroMetricUnitsVal">-</span> Unit Siap &bull; <span id="heroMetricProdukVal">-</span> Koleksi &bull; <span id="heroMetricKategoriVal">-</span> Kategori
          </div>
        </div>

        <div class="sbf-search-dock-fields">
          <div class="sbf-dock-field">
            <label for="heroSearchInput">Cari Busana / Kategori</label>
            <div class="sbf-field-input-row">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="heroSearchInput" placeholder="Jaipong, Kebaya, Siger...">
            </div>
          </div>

          <div class="sbf-dock-field">
            <label for="heroDatePakai">Tanggal Pemakaian (Hari-H)</label>
            <div class="sbf-field-input-row">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <input type="date" id="heroDatePakai">
            </div>
          </div>

          <div class="sbf-dock-field">
            <label>Jadwal Ambil &amp; Kembali</label>
            <div class="sbf-field-static" id="heroScheduleRange">
              Ambil H-1 &bull; Kembali H+1
            </div>
          </div>

          <div class="sbf-dock-field">
            <label for="heroPaymentPreview">Opsi Pembayaran</label>
            <div class="sbf-field-input-row">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
              <select id="heroPaymentPreview">
                <option value="dp">DP 25% (Kunci Unit)</option>
                <option value="lunas">Bayar Lunas 100%</option>
              </select>
            </div>
          </div>

          <button type="button" class="sbf-dock-submit" onclick="applyHeroSearchToCatalog()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <span>Cek Katalog</span>
          </button>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 3. KOLEKSI POPULER (4 CARDS ROW - MIRIP "POPULAR PLACE") ================= -->
  <section class="sbf-section" id="populer">
    <div class="shadcn-container">
      <div class="sbf-sec-split-head">
        <div>
          <h2 class="sbf-sec-title">Koleksi Busana Populer</h2>
          <p class="sbf-sec-sub">Pilihan paling diminati di Galeri SBF Purwakarta</p>
        </div>
        <p class="sbf-sec-note">
          Seluruh busana melewati pemeriksaan kelengkapan aksesoris, pembersihan uap higienis, dan penguncian jadwal unit secara digital.
        </p>
      </div>

      <div class="sbf-popular-grid" id="popularProductsGrid">
        <!-- Hydrated dynamically from /api/kasir/produk -->
        <div class="sbf-popular-skeleton">Memuat koleksi populer...</div>
      </div>
    </div>
  </section>

  <!-- ================= 4. KEUNGGULAN & ALUR SEWA (ACETERNITY SPOTLIGHT + 3D CARD) ================= -->
  <section class="sbf-section sbf-section-tinted ac-dot-section ac-reveal" id="keunggulan">
    <div class="shadcn-container">
      <div class="sbf-sec-center-head">
        <h2 class="sbf-sec-title">Sewa Busana Praktis &amp; Terjadwal Rapi</h2>
        <p class="sbf-sec-sub">Proses reservasi dari rumah hingga pengambilan di galeri dibuat transparan agar acara Anda berjalan tenang</p>
      </div>

      <div class="sbf-memories-grid">
        <!-- Left: 3 Steps (Spotlight) -->
        <div class="sbf-steps-col">
          <div class="sbf-step-item ac-spotlight" data-spotlight="true">
            <span class="sbf-step-num">01</span>
            <div>
              <h3>Alokasi Unit Spesifik Anti-Bentrok</h3>
              <p>Pilih tanggal pemakaian Hari-H; sistem otomatis menghitung waktu ambil <strong>H-1</strong> dan batas kembali <strong>H+1</strong> tanpa biaya ekstra, serta mengunci unit fisik agar tidak bentrok dengan penyewa lain.</p>
            </div>
          </div>

          <div class="sbf-step-item ac-spotlight" data-spotlight="true">
            <span class="sbf-step-num">02</span>
            <div>
              <h3>Akun Terverifikasi &amp; Notifikasi WhatsApp</h3>
              <p>Registrasi pelanggan dilengkapi verifikasi OTP WhatsApp serta pengingat otomatis saat jadwal pengambilan maupun batas pengembalian tiba.</p>
            </div>
          </div>

          <div class="sbf-step-item ac-spotlight" data-spotlight="true">
            <span class="sbf-step-num">03</span>
            <div>
              <h3>Portal Pelanggan &amp; Fleksibel DP 25%</h3>
              <p>Kunci busana cukup dengan DP 25% (pelunasan saat pengambilan di kasir). Pantau tracking sewa 4 tahap, history pesanan, bukti bayar, dan pesan ulang langsung di dashboard pelanggan.</p>
            </div>
          </div>

          <div class="sbf-steps-cta">
            <button type="button" class="ac-moving-border ac-moving-lg" onclick="openBookingDialog()">
              <span class="ac-moving-inner">Mulai Daftar &amp; Booking</span>
            </button>
            <a href="{{ url('/login') }}" class="sbf-btn-outline sbf-btn-lg">Masuk Portal Pelanggan</a>
          </div>
        </div>

        <!-- Right: 3D Tilt Portrait Card + 3 Floating Highlight Badges -->
        <div class="sbf-portrait-col">
          <div class="sbf-portrait-frame ac-3d-card" id="portraitTiltCard">
            <img src="{{ asset('image/landing/showcase-vertical.jpg') }}" alt="Kebaya Brokat Emerald & Batik Galeri SBF" loading="lazy" decoding="async">

            <div class="sbf-float-pill sbf-float-1">
              <span class="sbf-float-icon">✓</span>
              <div>
                <strong>100% Steril Uap</strong>
                <span>Bebas repot cuci sendiri</span>
              </div>
            </div>

            <div class="sbf-float-pill sbf-float-2">
              <span class="sbf-float-icon">★</span>
              <div>
                <strong>Koleksi Grade A</strong>
                <span>Fitting privat ber-AC</span>
              </div>
            </div>

            <div class="sbf-float-pill sbf-float-3">
              <span class="sbf-float-icon">WA</span>
              <div>
                <strong>Pengingat Otomatis</strong>
                <span>Jadwal H-1 &amp; H+1</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 5. JELAJAHI KATALOG LENGKAP (TABS + FILTER + 6 CARDS + LIHAT SEMUA) ================= -->
  <section class="sbf-section" id="katalog">
    <div class="shadcn-container">
      <div class="sbf-sec-split-head">
        <div>
          <h2 class="sbf-sec-title">Jelajahi Katalog Busana</h2>
          <p class="sbf-sec-sub" id="catalogDateStatus">Menampilkan ketersediaan unit terbaru dari Galeri SBF</p>
        </div>
        <div class="sbf-catalog-meta-right">
          <span id="catalogItemCounter" class="sbf-counter-badge">Memuat koleksi...</span>
        </div>
      </div>

      <div class="sbf-catalog-toolbar">
        <div class="sbf-tabs-row" id="landingCatalogTabs">
          <button type="button" class="sbf-tab-pill active" data-tab="all">Semua Koleksi</button>
        </div>

        <div class="sbf-search-box">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#71717a" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input type="text" id="catalogSearchInput" placeholder="Cari kebaya, tari, beskap...">
        </div>
      </div>

      <div class="sbf-catalog-grid" id="catalogProductsGrid">
        <div style="grid-column: 1 / -1; text-align: center; padding: 48px; color: var(--text-muted); font-size: 14px;">
          Memuat katalog busana Galeri SBF...
        </div>
      </div>

      <div class="sbf-catalog-more-wrap" id="catalogShowMoreWrap" style="display: none;">
        <button type="button" id="btnToggleShowAllCatalog" class="sbf-btn-outline" onclick="toggleShowAllCatalog()">
          Lihat Semua Koleksi
        </button>
      </div>
    </div>
  </section>

  <!-- ================= 6. KATEGORI LAYANAN (4 FRAMED CARDS + SPOTLIGHT) ================= -->
  <section class="sbf-section sbf-section-tinted ac-dot-section ac-reveal" id="kategori-layanan">
    <div class="shadcn-container">
      <div class="sbf-sec-center-head">
        <h2 class="sbf-sec-title">Pilihan Kategori Busana Galeri SBF</h2>
        <p class="sbf-sec-sub">Klik salah satu kategori di bawah untuk langsung menyaring busana siap sewa</p>
      </div>

      <div class="sbf-category-showcase-grid">
        <button type="button" class="sbf-cat-stamp-card ac-spotlight" data-spotlight="true" onclick="selectCatalogCategory('kebaya', true)">
          <span class="sbf-stamp-badge" aria-hidden="true">✓</span>
          <div class="sbf-stamp-img-wrap">
            <img src="{{ asset('image/landing/cat-kebaya.jpg') }}" alt="Kebaya Modern & Wisuda" loading="lazy" decoding="async">
          </div>
          <h4>Kebaya &amp; Wisuda</h4>
          <span>Brokat Emerald &bull; Modern</span>
        </button>

        <button type="button" class="sbf-cat-stamp-card ac-spotlight" data-spotlight="true" onclick="selectCatalogCategory('tari', true)">
          <span class="sbf-stamp-badge" aria-hidden="true">✓</span>
          <div class="sbf-stamp-img-wrap">
            <img src="{{ asset('image/landing/cat-tari.jpg') }}" alt="Busana Tari Tradisional" loading="lazy" decoding="async">
          </div>
          <h4>Busana Tari</h4>
          <span>Jaipong &bull; Merak &bull; Pentas</span>
        </button>

        <button type="button" class="sbf-cat-stamp-card ac-spotlight" data-spotlight="true" onclick="selectCatalogCategory('pengantin', true)">
          <span class="sbf-stamp-badge" aria-hidden="true">✓</span>
          <div class="sbf-stamp-img-wrap">
            <img src="{{ asset('image/landing/cat-pengantin.jpg') }}" alt="Pengantin Adat Sunda" loading="lazy" decoding="async">
          </div>
          <h4>Pengantin Sunda</h4>
          <span>Siger &bull; Beskap &bull; Gaun</span>
        </button>

        <button type="button" class="sbf-cat-stamp-card ac-spotlight" data-spotlight="true" onclick="selectCatalogCategory('aksesoris', true)">
          <span class="sbf-stamp-badge" aria-hidden="true">✓</span>
          <div class="sbf-stamp-img-wrap">
            <img src="{{ asset('image/landing/cat-aksesoris.jpg') }}" alt="Aksesoris Siger & Pelengkap" loading="lazy" decoding="async">
          </div>
          <h4>Aksesoris &amp; Siger</h4>
          <span>Kembang Goyang &bull; Kain</span>
        </button>
      </div>
    </div>
  </section>

  <!-- ================= 7. WIDE BOOKING CTA BANNER (METEORS + SPOTLIGHT SIMULATOR) ================= -->
  <section class="sbf-section ac-reveal" id="simulasi-dp">
    <div class="shadcn-container">
      <div class="sbf-wide-cta-head">
        <div>
          <h2 class="sbf-sec-title">Booking Sekarang &amp; Atur Jadwal Anda!</h2>
          <p class="sbf-sec-sub">Simulasikan estimasi uang muka (DP 25%) sebelum membuat pesanan</p>
        </div>
        <button type="button" class="ac-moving-border ac-moving-lg" onclick="openBookingDialog()">
          <span class="ac-moving-inner">Booking Sekarang</span>
        </button>
      </div>

      <div class="sbf-wide-banner-card ac-anim-surface">
        <img src="{{ asset('image/landing/banner-galeri.jpg') }}" alt="Galeri Fitting & Koleksi Kain Batik Sanggara" class="sbf-wide-banner-img" loading="lazy" decoding="async">
        <div class="sbf-wide-banner-overlay" aria-hidden="true"></div>
        <div class="ac-meteors-layer" aria-hidden="true">
          <span class="ac-meteor"></span>
          <span class="ac-meteor"></span>
          <span class="ac-meteor"></span>
        </div>

        <div class="sbf-wide-banner-inner">
          <div class="sbf-wide-banner-copy">
            <span class="sbf-hero-pill ac-shimmer-pill">Simulasi Biaya &amp; Jadwal Galeri</span>
            <h3>Kunci Unit Favorit Cukup DP 25%</h3>
            <p>Pelunasan sisa 75% dilakukan saat pengambilan barang di Galeri SBF Purwakarta (buka setiap hari 08.00 – 20.00 WIB).</p>
          </div>

          <div class="sbf-calc-glass-box ac-spotlight" data-spotlight="true">
            <label for="bentoCalcSelect" class="sbf-calc-label">Pilih Koleksi untuk Simulasi:</label>
            <select id="bentoCalcSelect" class="sbf-calc-select">
              <option value="150000" selected>Busana Tari Jaipong (Rp 150.000)</option>
              <option value="120000">Kebaya Modern Brokat (Rp 120.000)</option>
              <option value="350000">Gaun Pengantin Sunda (Rp 350.000)</option>
            </select>

            <div class="sbf-calc-grid">
              <div>
                <span>DP 25% (Kunci Jadwal)</span>
                <strong id="bentoDpResult">Rp 37.500</strong>
              </div>
              <div>
                <span>Sisa saat Ambil</span>
                <strong id="bentoSisaResult">Rp 112.500</strong>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 8. TRACING BEAM FAQ & SPOTLIGHT LOKASI GALERI PURWAKARTA ================= -->
  <section class="sbf-section sbf-section-tinted ac-dot-section ac-reveal" id="lokasi">
    <div class="shadcn-container">
      <div class="sbf-faq-location-grid" id="faq">
        <!-- Left: Tracing Beam FAQ -->
        <div>
          <span class="sbf-eyebrow">Syarat &amp; Tanya Jawab</span>
          <h2 class="sbf-sec-title" style="margin-bottom: 16px;">Pertanyaan yang Sering Diajukan</h2>

          <div class="ac-tracing-beam-wrap">
            <div class="ac-tracing-beam-track" aria-hidden="true">
              <div class="ac-tracing-beam-progress" id="faqTracingProgress"></div>
            </div>

            <div class="shadcn-accordion-list">
              <div class="shadcn-accordion-item open">
                <span class="ac-beam-node" aria-hidden="true"></span>
                <button type="button" class="shadcn-accordion-trigger">
                  <span>Bagaimana aturan jadwal Ambil (H-1) &amp; Kembali (H+1)?</span>
                  <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="shadcn-accordion-content">
                  Sewa dihitung per 1 hari pemakaian. Pengambilan dimulai H-1 pukul 10.00 WIB dan pengembalian maksimal H+1 pukul 18.00 WIB tanpa biaya sewa hari tambahan.
                </div>
              </div>

              <div class="shadcn-accordion-item">
                <span class="ac-beam-node" aria-hidden="true"></span>
                <button type="button" class="shadcn-accordion-trigger">
                  <span>Apakah bisa membayar DP 25% terlebih dahulu?</span>
                  <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="shadcn-accordion-content">
                  Ya! Cukup bayar DP minimal 25% untuk mengunci unit. Pelunasan sisa 75% dibayarkan saat mengambil busana di kasir Galeri SBF.
                </div>
              </div>

              <div class="shadcn-accordion-item">
                <span class="ac-beam-node" aria-hidden="true"></span>
                <button type="button" class="shadcn-accordion-trigger">
                  <span>Apakah busana harus dicuci sebelum dikembalikan?</span>
                  <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="shadcn-accordion-content">
                  Tidak perlu dicuci sendiri karena bahan brokat, sutra, dan bordir prada membutuhkan perawatan uap khusus oleh tim laundry Galeri SBF.
                </div>
              </div>

              <div class="shadcn-accordion-item">
                <span class="ac-beam-node" aria-hidden="true"></span>
                <button type="button" class="shadcn-accordion-trigger">
                  <span>Bisakah fitting ukuran &amp; multi-booking di tanggal sama?</span>
                  <svg class="accordion-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </button>
                <div class="shadcn-accordion-content">
                  Bisa. Galeri SBF menyediakan ruang fitting privat ber-AC dan mendukung pemesanan beberapa busana sekaligus selama unit fisik tersedia pada tanggal tersebut.
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right: Lokasi Galeri SBF (Spotlight) -->
        <div class="sbf-location-box ac-spotlight" data-spotlight="true">
          <span class="sbf-eyebrow">Lokasi Galeri Fisik</span>
          <h3>Galeri Sanggar Bunda Febri (SBF)</h3>
          <p class="sbf-loc-addr">
            <strong>Alamat:</strong> Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta, Jawa Barat.<br>
            <strong>Jam Buka:</strong> Setiap Hari, 08.00 – 20.00 WIB
          </p>

          <div class="sbf-loc-actions">
            <a href="https://wa.me/6287782130481?text=Halo%20Admin%20Sanggara%20SBF%2C%20saya%20ingin%20konsultasi%20jadwal%20sewa%20busana" target="_blank" rel="noopener" class="sbf-btn-primary">WhatsApp Admin</a>
            <a href="https://maps.google.com/?q=Purwakarta" target="_blank" rel="noopener" class="sbf-btn-outline">Buka Google Maps</a>
          </div>

          <div class="sbf-map-frame">
            <iframe
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.856999298455!2d107.4414!3d-6.5398!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMzInMjMuMyJTIDEwN8KwMjYnMjkuMCJF!5e0!3m2!1sen!2sid!4v1600000000000"
              width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" title="Lokasi Galeri SBF Purwakarta">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= 9. CLEAN MULTI-COLUMN FOOTER (MIRIP FOOTER REFERENSI) ================= -->
  <footer class="sbf-footer">
    <div class="shadcn-container">
      <div class="sbf-footer-grid">
        <div class="sbf-footer-brand">
          <a href="#home" class="sbf-brand" style="margin-bottom: 10px;">
            <img src="{{ asset('image/logo.png') }}" alt="Logo Sanggara" class="sbf-brand-logo-img" loading="lazy" decoding="async">
            <span class="sbf-brand-text">sanggara<span>.</span></span>
          </a>
          <p>Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta, Jawa Barat.</p>
          <span class="sbf-footer-hours">Buka Setiap Hari &bull; 08.00 – 20.00 WIB</span>
        </div>

        <div class="sbf-footer-col">
          <h5>Koleksi</h5>
          <a href="#katalog" onclick="selectCatalogCategory('kebaya', true)">Kebaya &amp; Wisuda</a>
          <a href="#katalog" onclick="selectCatalogCategory('tari', true)">Busana Tari Jaipong</a>
          <a href="#katalog" onclick="selectCatalogCategory('pengantin', true)">Pengantin Sunda</a>
          <a href="#katalog" onclick="selectCatalogCategory('aksesoris', true)">Siger &amp; Aksesoris</a>
        </div>

        <div class="sbf-footer-col">
          <h5>Layanan</h5>
          <a href="#populer">Koleksi Populer</a>
          <a href="#keunggulan">Alokasi Unit H-1 / H+1</a>
          <a href="#simulasi-dp">Simulasi DP 25%</a>
          <a href="#faq">Syarat &amp; FAQ</a>
        </div>

        <div class="sbf-footer-col">
          <h5>Akun &amp; Portal</h5>
          <a href="{{ url('/login') }}">Masuk (Pelanggan / Admin)</a>
          <a href="{{ url('/pelanggan') }}">Dashboard Pelanggan</a>
          <a href="{{ url('/pelanggan/tracking') }}">Tracking Pesanan</a>
          <a href="https://wa.me/6287782130481" target="_blank" rel="noopener">WhatsApp Admin</a>
        </div>

        <div class="sbf-footer-cta-box">
          <h5>Mulai Reservasi Online</h5>
          <p>Daftar sekali dengan verifikasi WhatsApp, lalu kelola semua pesanan Anda dari portal.</p>
          <button type="button" class="sbf-btn-primary" style="width:100%;" onclick="openBookingDialog()">Daftar &amp; Booking</button>
        </div>
      </div>

      <div class="sbf-footer-bottom">
        <span>&copy; {{ date('Y') }} Sanggara (Sanggar Bunda Febri). Purwakarta, Jawa Barat.</span>
        <span>Sistem Reservasi &amp; Manajemen Persewaan Busana</span>
      </div>
    </div>
  </footer>

  <!-- ================= DIALOG: DAFTAR AKUN & VERIFIKASI WA ================= -->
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

        <!-- PANEL 3 & 4 fallback placeholders kept for JS compatibility -->
        <div id="bookingFormPanel" style="display: none;">
          <div class="verified-customer-banner">
            <div class="verified-cust-info">
              <strong id="verifiedCustNameLabel">✓ Terverifikasi WA</strong>
              <span id="verifiedCustPhoneLabel">-</span>
            </div>
            <button type="button" class="btn-switch-wa" onclick="logoutVerifiedCustomer()">Ganti Nomor</button>
          </div>
          <form onsubmit="submitBookingDialog(event)">
            <div class="shadcn-form-item">
              <label class="shadcn-label" for="dialogProductSelect">Koleksi Busana</label>
              <select id="dialogProductSelect" class="shadcn-select" onchange="calculateDialogPrice()"></select>
            </div>
            <div class="shadcn-form-row">
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="dialogTglPakai">Tanggal Pakai</label>
                <input type="date" id="dialogTglPakai" class="shadcn-input" onchange="syncDialogPickupDate()">
              </div>
              <div class="shadcn-form-item">
                <label class="shadcn-label" for="dialogTglAmbil">Jadwal Ambil (H-1)</label>
                <input type="date" id="dialogTglAmbil" class="shadcn-input" readonly>
              </div>
            </div>
            <button type="submit" id="btnConfirmOnlineBooking" class="btn-dialog-submit">Konfirmasi Booking</button>
          </form>
        </div>

        <div id="bookingSuccessPanel" class="booking-success-card" style="display: none;">
          <div class="booking-success-hero">
            <h4>Booking Online Berhasil Terdaftar!</h4>
            <p id="bookingSuccessWaStatus"></p>
          </div>
          <div class="booking-success-meta" id="bookingSuccessMeta"></div>
          <a href="{{ url('/pelanggan') }}" class="btn-shadcn-outline" style="width: 100%; height: 40px; text-decoration: none;">Lihat Portal Pelanggan</a>
        </div>
      </div>
    </div>
  </div>

  <script>
    window.SANGGARA_LOGGED_IN_CUSTOMER = @json(auth()->check() && auth()->user()?->role === 'pelanggan');
    window.SANGGARA_LOGIN_URL = @json(url('/login'));
    window.SANGGARA_PORTAL_BOOKING_URL = @json(url('/pelanggan/booking'));
  </script>
  <script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>
