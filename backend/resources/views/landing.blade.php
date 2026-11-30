<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>SANGGARA - Sewa Busana Tari, Kebaya, & Pengantin Purwakarta | Galeri SBF</title>
  <meta name="description" content="Pusat persewaan busana tari Jaipong, kebaya wisuda modern, baju pengantin adat Sunda, dan aksesoris terlengkap di Purwakarta. Bersih, wangi, siap pakai.">
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

  <!-- ================= TOP NAVIGATION BAR ================= -->
  <header class="landing-navbar">
    <div class="landing-container">
      <div class="navbar-inner">
        <!-- Logo -->
        <a href="#home" class="brand-wrapper">
          <img src="{{ asset('image/logo.png') }}" alt="Sanggara Logo" class="brand-logo-img">
          <span class="brand-title">sanggara<span>.</span></span>
        </a>

        <!-- Menu Links -->
        <ul class="nav-menu-links" id="navMenuLinks">
          <li><a href="#home" class="nav-link active">Beranda</a></li>
          <li><a href="#keunggulan" class="nav-link">Keunggulan</a></li>
          <li><a href="#katalog" class="nav-link">Katalog Busana</a></li>
          <li><a href="#cara-sewa" class="nav-link">Cara Sewa</a></li>
          <li><a href="#testimoni" class="nav-link">Testimoni</a></li>
          <li><a href="#lokasi" class="nav-link">Kontak & Lokasi</a></li>
        </ul>

        <!-- Action Buttons: Login & Booking Online -->
        <div class="navbar-actions">
          <a href="{{ url('/login') }}" class="btn-nav-login" title="Masuk ke Sistem Manajemen Internal Sanggara">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path><polyline points="10 17 15 12 10 7"></polyline><line x1="15" y1="12" x2="3" y2="12"></line></svg>
            <span>Masuk / Login</span>
          </a>
          <button type="button" class="btn-nav-booking" onclick="openBookingModal()">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
            <span>Booking Online</span>
          </button>
          <button type="button" class="btn-mobile-toggle" id="btnMobileToggle" aria-label="Menu Mobile">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- ================= HERO SECTION ================= -->
  <section class="hero-section" id="home">
    <div class="hero-glow-blob"></div>
    <div class="landing-container">
      <div class="hero-grid">
        <!-- Hero Text -->
        <div class="hero-text-col">
          <div class="hero-badge-pill">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
            <span>Galeri Sanggar Bunda Febri (SBF) Purwakarta</span>
          </div>
          <h1 class="hero-title">
            Pusat Sewa Busana Tari, Kebaya & Pengantin <span class="highlight-text">Terlengkap & Terbaik</span>
          </h1>
          <p class="hero-subtitle">
            Tampil anggun dan percaya diri di setiap panggung pertunjukan, wisuda, dan hari bahagia pernikahan Anda. Koleksi Grade A terawat, steril, wangi, dan bebas bentrok jadwal.
          </p>

          <!-- CTA Buttons -->
          <div class="hero-cta-group">
            <button type="button" class="btn-hero-primary" onclick="openBookingModal()">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
              <span>Booking Online Sekarang</span>
            </button>
            <a href="#katalog" class="btn-hero-secondary">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <span>Lihat Katalog Busana</span>
            </a>
          </div>

          <!-- Stats Ribbon -->
          <div class="hero-stats-ribbon">
            <div class="hero-stat-item">
              <h4>150+</h4>
              <p>Koleksi Busana</p>
            </div>
            <div class="hero-stat-item">
              <h4>2.800+</h4>
              <p>Penyewa Puas</p>
            </div>
            <div class="hero-stat-item">
              <h4>100%</h4>
              <p>Steril & Siap Pakai</p>
            </div>
            <div class="hero-stat-item">
              <h4>4.9 ★</h4>
              <p>Rating Ulasan</p>
            </div>
          </div>
        </div>

        <!-- Hero Visual Showcase -->
        <div class="hero-visual-card">
          <div class="hero-showcase-box">
            <span class="hero-badge-floating">✨ Best Seller SBF</span>
            <img src="{{ asset('uploads/produk/prod_1_1795514255.png') }}" alt="Busana Tari Sanggara" class="hero-image-display" onerror="this.src='{{ asset('image/logo.png') }}'">
          </div>
          <!-- Floating Card Info -->
          <div class="hero-floating-info-card">
            <div class="floating-icon-box">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg>
            </div>
            <div>
              <h5 class="floating-title">Bisa DP 25% Saja</h5>
              <p class="floating-sub">Pelunasan saat serah terima barang</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KEUNGGULAN SECTION ================= -->
  <section class="section-pad" id="keunggulan">
    <div class="landing-container">
      <div class="section-head-center">
        <span class="section-tag-pill">Kenapa Memilih Sanggara</span>
        <h2 class="section-headline">Standar Kualitas & Kenyamanan Sewa No. 1 di Purwakarta</h2>
        <p class="section-desc">
          Kami memastikan setiap helai kain dan perhiasan yang Anda kenakan berada dalam kondisi prima untuk menunjang performa terbaik Anda.
        </p>
      </div>

      <div class="features-grid">
        <!-- Feature 1 -->
        <div class="feature-card">
          <div class="feature-icon-box green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg>
          </div>
          <h3 class="feature-title">Higienis & Kualitas Grade A</h3>
          <p class="feature-desc">Setiap busana melewati proses pencucian khusus, sterilisasi uap, dan wangi segar sehingga nyaman langsung digunakan.</p>
        </div>

        <!-- Feature 2 -->
        <div class="feature-card">
          <div class="feature-icon-box blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          </div>
          <h3 class="feature-title">Jadwal Digital Anti-Bentrok</h3>
          <p class="feature-desc">Sistem kalender cerdas memastikan unit busana pilihan Anda terkunci aman pada tanggal sewa tanpa risiko double booking.</p>
        </div>

        <!-- Feature 3 -->
        <div class="feature-card">
          <div class="feature-icon-box amber">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
          </div>
          <h3 class="feature-title">Fleksibel Booking Cukup DP 25%</h3>
          <p class="feature-desc">Kunci busana idaman Anda dengan uang muka 25%. Sisa pembayaran dapat dilunasi saat serah terima barang di galeri.</p>
        </div>

        <!-- Feature 4 -->
        <div class="feature-card">
          <div class="feature-icon-box purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polygon points="12 8 8 12 12 16 16 12 12 8"></polygon></svg>
          </div>
          <h3 class="feature-title">Fitting & Aksesoris Lengkap</h3>
          <p class="feature-desc">Tersedia perhiasan siger Sunda, mahkota, kembang goyang, selendang, dan fasilitas ruang fitting nyaman di Galeri SBF.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KATALOG BUSANA SECTION ================= -->
  <section class="section-pad catalog-section" id="katalog">
    <div class="landing-container">
      <div class="section-head-center">
        <span class="section-tag-pill">Koleksi Busana</span>
        <h2 class="section-headline">Eksplor Koleksi Busana & Aksesoris Kami</h2>
        <p class="section-desc">Pilih busana favorit Anda, periksa ketersediaan unit, dan lakukan reservasi secara langsung secara online.</p>
      </div>

      <!-- Toolbar Filter & Search -->
      <div class="catalog-toolbar">
        <div class="cat-filter-pills">
          <button type="button" class="cat-pill-btn active" data-cat="all">Semua Koleksi</button>
          <button type="button" class="cat-pill-btn" data-cat="tari">Busana Tari</button>
          <button type="button" class="cat-pill-btn" data-cat="kebaya">Kebaya & Wisuda</button>
          <button type="button" class="cat-pill-btn" data-cat="pengantin">Pengantin & Adat</button>
          <button type="button" class="cat-pill-btn" data-cat="aksesoris">Aksesoris & Perhiasan</button>
        </div>

        <div class="catalog-search-wrap">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input type="text" id="catalogSearchInput" class="catalog-search-input" placeholder="Cari busana, kebaya, siger...">
        </div>
      </div>

      <!-- Live Dynamic Products Grid -->
      <div class="landing-products-grid" id="landingProductsGrid">
        <!-- Rendered by js/landing.js -->
        <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: #64748b;">
          Sedang memuat katalog busana Sanggara...
        </div>
      </div>
    </div>
  </section>

  <!-- ================= CARA SEWA SECTION ================= -->
  <section class="section-pad" id="cara-sewa">
    <div class="landing-container">
      <div class="section-head-center">
        <span class="section-tag-pill">Alur Mudah</span>
        <h2 class="section-headline">4 Langkah Praktis Booking Busana</h2>
        <p class="section-desc">Proses sewa yang cepat, transparan, dan dapat dilakukan langsung dari ponsel Anda.</p>
      </div>

      <div class="steps-grid">
        <div class="step-card">
          <div class="step-number-bubble">01</div>
          <h3 class="step-title">Pilih Koleksi Busana</h3>
          <p class="step-desc">Jelajahi katalog kami, pilih busana tari, kebaya, atau gaun pengantin yang sesuai dengan selera Anda.</p>
        </div>

        <div class="step-card">
          <div class="step-number-bubble">02</div>
          <h3 class="step-title">Tentukan Tanggal Sewa</h3>
          <p class="step-desc">Pilih tanggal pemakaian dan tanggal pengambilan barang. Jadwal Anda otomatis tercatat di sistem Sanggara.</p>
        </div>

        <div class="step-card">
          <div class="step-number-bubble">03</div>
          <h3 class="step-title">Bayar DP 25% / Lunas</h3>
          <p class="step-desc">Konfirmasi pesanan dengan membayar DP 25% atau pelunasan via Transfer Bank / QRIS / Tunai di kasir.</p>
        </div>

        <div class="step-card">
          <div class="step-number-bubble">04</div>
          <h3 class="step-title">Ambil & Tampil Memukau</h3>
          <p class="step-desc">Ambil busana fisik di Galeri SBF Purwakarta, lakukan fitting akhir, dan siap tampil memukau di panggung!</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= TESTIMONI SECTION ================= -->
  <section class="section-pad testimonials-section" id="testimoni">
    <div class="landing-container">
      <div class="section-head-center">
        <span class="section-tag-pill">Kepuasan Pelanggan</span>
        <h2 class="section-headline">Apa Kata Mereka Tentang Sanggara?</h2>
        <p class="section-desc">Ribuan pelanggan dari sanggar tari, wisudawati, dan calon pengantin telah mempercayakan busana mereka kepada kami.</p>
      </div>

      <div class="testi-grid">
        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-quote">"Kostum tari Jaipong Sutra-nya bersih banget, wangi, dan selendangnya tidak kaku saat dimainkan. Pelayanan Galeri SBF sangat memuaskan!"</p>
          <div class="testi-author">
            <div class="author-avatar">NS</div>
            <div>
              <h5 class="author-name">Nurul Safitri</h5>
              <p class="author-role">Penari Jaipong Purwakarta</p>
            </div>
          </div>
        </div>

        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-quote">"Sewa kebaya wisuda di sini pas banget di badan, brokat emasnya mewah dan fotogenik. Paling senang karena bisa booking online tanpa ribet."</p>
          <div class="testi-author">
            <div class="author-avatar">DA</div>
            <div>
              <h5 class="author-name">Dina Aprilia</h5>
              <p class="author-role">Wisudawati Universitas Purwakarta</p>
            </div>
          </div>
        </div>

        <div class="testi-card">
          <div class="testi-stars">★★★★★</div>
          <p class="testi-quote">"Paket pengantin Sunda siger melatinya super lengkap dan berkilau. Bikin momen akad nikah kami berkesan. Terima kasih Sanggar Bunda Febri!"</p>
          <div class="testi-author">
            <div class="author-avatar">AS</div>
            <div>
              <h5 class="author-name">Asep & Rina</h5>
              <p class="author-role">Pengantin Adat Sunda</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= KONTAK & LOKASI GALERI SBF ================= -->
  <section class="section-pad" id="lokasi">
    <div class="landing-container">
      <div class="about-grid">
        <div>
          <span class="section-tag-pill">Tentang Kami & Lokasi</span>
          <h2 class="section-headline">Kunjungi Galeri Sanggar Bunda Febri (SBF)</h2>
          <p class="section-desc" style="margin-bottom: 24px;">
            Kami menyambut Anda untuk berkonsultasi langsung, melihat koleksi kain dan busana, serta melakukan pengukuran / fitting langsung di galeri kami.
          </p>

          <div style="display: flex; gap: 14px; flex-wrap: wrap;">
            <a href="https://wa.me/6281234567890?text=Halo%20Galeri%20SBF%2C%20saya%20ingin%20tanya%20jadwal%20sewa%20busana" target="_blank" class="btn-hero-primary" style="padding: 12px 22px; font-size: 14px;">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
              <span>Hubungi WhatsApp Hotline</span>
            </a>
            <a href="https://maps.google.com/?q=Purwakarta" target="_blank" class="btn-hero-secondary" style="padding: 12px 20px; font-size: 14px;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
              <span>Buka Google Maps</span>
            </a>
          </div>
        </div>

        <div class="about-card-box">
          <div class="info-item-row">
            <div class="info-icon-sq">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            </div>
            <div class="info-text-col">
              <h5>Alamat Galeri Fisik</h5>
              <p>Jln. Veteran gang keramik perum Cihideung Indah blok A1, Purwakarta, Jawa Barat.</p>
            </div>
          </div>

          <div class="info-item-row">
            <div class="info-icon-sq">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div class="info-text-col">
              <h5>Jam Operasional Kasir & Fitting</h5>
              <p>Senin – Minggu: 08.00 – 20.00 WIB (Buka Setiap Hari)</p>
            </div>
          </div>

          <div class="info-item-row">
            <div class="info-icon-sq">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
            </div>
            <div class="info-text-col">
              <h5>Layanan Pelanggan & Konsultasi</h5>
              <p>WhatsApp: +62 812-3456-7890 | Email: sanggara.sbf@gmail.com</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ================= FOOTER ================= -->
  <footer class="landing-footer">
    <div class="landing-container">
      <div class="footer-grid">
        <div class="footer-brand">
          <h3>sanggara<span>.</span></h3>
          <p>
            Sistem Manajemen & Persewaan Busana Sanggar Bunda Febri (SBF). Menghadirkan solusi persewaan busana seni, tari tradisional, kebaya, dan pengantin modern terpercaya di Purwakarta.
          </p>
        </div>

        <div>
          <h4 class="footer-col-title">Navigasi Cepat</h4>
          <ul class="footer-links-list">
            <li><a href="#home">Beranda</a></li>
            <li><a href="#keunggulan">Keunggulan Layanan</a></li>
            <li><a href="#katalog">Katalog Busana</a></li>
            <li><a href="#cara-sewa">Tata Cara Sewa</a></li>
            <li><a href="#lokasi">Kontak & Lokasi</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-col-title">Kategori Busana</h4>
          <ul class="footer-links-list">
            <li><a href="#katalog">Busana Tari Jaipong</a></li>
            <li><a href="#katalog">Kebaya Modern & Wisuda</a></li>
            <li><a href="#katalog">Pengantin Adat Sunda</a></li>
            <li><a href="#katalog">Aksesoris & Siger Sunda</a></li>
            <li><a href="#katalog">Kain Sinjang & Selendang</a></li>
          </ul>
        </div>

        <div>
          <h4 class="footer-col-title">Portal Manajemen</h4>
          <ul class="footer-links-list">
            <li><a href="{{ url('/login') }}">Masuk Kasir / Admin</a></li>
            <li><a href="{{ url('/dashboard') }}">Dashboard Sistem</a></li>
            <li><a href="{{ url('/kasir') }}">Point of Sale (POS)</a></li>
            <li><a href="{{ url('/booking-kalender') }}">Kalender Sewa SBF</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom-bar">
        <span>&copy; {{ date('Y') }} Sanggara (Sanggar Bunda Febri). Hak Cipta Dilindungi Undang-Undang.</span>
        <span>Purwakarta, Jawa Barat &bull; Sistem Persewaan Busana Terpadu</span>
      </div>
    </div>
  </footer>

  <!-- ================= POPUP MODAL: BOOKING ONLINE ================= -->
  <div class="booking-modal-overlay" id="bookingModalOverlay" onclick="if(event.target===this) closeBookingModal()">
    <div class="booking-modal-dialog">
      <div class="booking-modal-head">
        <h3>Formulir Booking Busana Online</h3>
        <button type="button" class="btn-close-modal" onclick="closeBookingModal()" aria-label="Tutup">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form class="booking-modal-body" onsubmit="submitBookingForm(event)">
        <!-- Busana Pilihan -->
        <div class="form-group-landing">
          <label for="modalProductSelect">Pilih Busana / Kostum <span style="color: #ef4444;">*</span></label>
          <select id="modalProductSelect" class="form-control-landing" onchange="calculateModalPrice()" required>
            <option value="" disabled selected>-- Pilih Koleksi Busana --</option>
          </select>
        </div>

        <!-- Tanggal Ambil & Pakai -->
        <div class="form-row-dual">
          <div class="form-group-landing">
            <label for="modalTglAmbil">Tanggal Ambil <span style="color: #ef4444;">*</span></label>
            <input type="date" id="modalTglAmbil" class="form-control-landing" required>
          </div>
          <div class="form-group-landing">
            <label for="modalTglPakai">Tanggal Pemakaian <span style="color: #ef4444;">*</span></label>
            <input type="date" id="modalTglPakai" class="form-control-landing" required>
          </div>
        </div>

        <!-- Nama & No WhatsApp -->
        <div class="form-row-dual">
          <div class="form-group-landing">
            <label for="modalCustName">Nama Lengkap Pemesan <span style="color: #ef4444;">*</span></label>
            <input type="text" id="modalCustName" class="form-control-landing" placeholder="Contoh: Siti Rahmawati" required>
          </div>
          <div class="form-group-landing">
            <label for="modalCustPhone">Nomor WhatsApp Aktif <span style="color: #ef4444;">*</span></label>
            <input type="tel" id="modalCustPhone" class="form-control-landing" placeholder="08xxxxxxxxxx" required>
          </div>
        </div>

        <!-- Opsi Pembayaran -->
        <div class="form-group-landing">
          <label>Opsi Pembayaran Booking</label>
          <div style="display: flex; gap: 20px; margin-top: 6px;">
            <label style="display: flex; align-items: center; gap: 6px; font-weight: 600; cursor: pointer;">
              <input type="radio" name="modalOpsiBayar" value="dp" checked onchange="calculateModalPrice()">
              <span>Uang Muka (DP 25%)</span>
            </label>
            <label style="display: flex; align-items: center; gap: 6px; font-weight: 600; cursor: pointer;">
              <input type="radio" name="modalOpsiBayar" value="lunas" onchange="calculateModalPrice()">
              <span>Bayar Lunas (100%)</span>
            </label>
          </div>
        </div>

        <!-- Catatan Khusus -->
        <div class="form-group-landing">
          <label for="modalCustNotes">Catatan Khusus (Ukuran / Aksesoris Tambahan)</label>
          <input type="text" id="modalCustNotes" class="form-control-landing" placeholder="Ukuran M, butuh siger sunda emas, dsb...">
        </div>

        <!-- Price Summary Box -->
        <div class="price-summary-box">
          <div class="summary-row">
            <span>Tarif Sewa Busana:</span>
            <span id="modalPriceSubtotal">Rp 0</span>
          </div>
          <div class="summary-row">
            <span id="modalPaymentLabel">Uang Muka (DP 25%):</span>
            <span style="color: #0284c7; font-weight: 700;">Dihitung Otomatis</span>
          </div>
          <div class="summary-row total">
            <span>Estimasi Tagihan:</span>
            <span id="modalPriceTotal">Rp 0</span>
          </div>
        </div>

        <button type="submit" class="btn-submit-booking">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          <span>Kirim Pemesanan via WhatsApp Admin SBF</span>
        </button>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/landing.js') }}"></script>
</body>
</html>
