<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Katalog Interaktif & TV Display — SANGGARA | Galeri Sanggar Bunda Febri</title>
  <meta name="description" content="Katalog interaktif digital signage untuk display TV dan pengunjung online. Koleksi busana tari Jaipong, kebaya wisuda, dan pengantin Sunda Galeri SBF Purwakarta.">
  
  <!-- Plus Jakarta Sans & Playfair Display (Luxury Editorial) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/katalog-tv.css') }}">
</head>
<body class="katalog-tv-body">

  <!-- ================= DYNAMIC AMBIENT BACKDROP ================= -->
  <div class="tv-ambient-backdrop" id="ambientBackdrop"></div>
  <div class="tv-ambient-overlay"></div>

  <!-- ================= DIGITAL SIGNAGE HEADER / TOPBAR ================= -->
  <header class="tv-header-bar">
    <!-- Brand & Status -->
    <div class="tv-header-left">
      <a href="{{ url('/') }}" class="tv-logo-wrap" title="Kembali ke Beranda Sanggara">
        <img src="{{ asset('image/logo.png') }}" alt="Sanggara Logo" class="tv-logo-img">
        <div class="tv-brand-info">
          <span class="tv-brand-name">sanggara<span>.</span></span>
          <span class="tv-brand-sub">Galeri Sanggar Bunda Febri</span>
        </div>
      </a>
      <div class="tv-live-pill">
        <span class="pulsating-dot"></span>
        <span id="liveInventoryStatus">Live Catalog &bull; Galeri SBF</span>
      </div>
    </div>

    <!-- Center: Clock & Weather / Greeting (Digital Signage Essential) -->
    <div class="tv-header-center">
      <div class="tv-clock-badge">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        <span id="tvClockTime">18:30:00 WIB</span>
        <span class="tv-clock-sep">&bull;</span>
        <span id="tvClockDay">Senin, 30 November 2026</span>
      </div>
      <div class="tv-greeting-text">
        <span>📍 Purwakarta &bull; Buka Setiap Hari (08.00 - 20.00 WIB)</span>
      </div>
    </div>

    <!-- Right: Mode Switches & Remote / Controls -->
    <div class="tv-header-right">
      <!-- Mode View Toggle (Showcase vs Grid) -->
      <div class="tv-view-toggle">
        <button type="button" class="btn-tv-mode active" id="btnModeShowcase" title="Mode TV Cinematic Showcase (Otomatis)">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
          <span>TV Showcase</span>
        </button>
        <button type="button" class="btn-tv-mode" id="btnModeGrid" title="Mode Grid Katalog Pengunjung">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
          <span>Grid Katalog</span>
        </button>
      </div>

      <!-- Action Utilities -->
      <div class="tv-utility-btns">
        <button type="button" class="btn-tv-icon" id="btnSoundToggle" title="Suara Interaksi (Aktif/Mute)">
          <svg id="iconSoundOn" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"></path></svg>
          <svg id="iconSoundOff" style="display: none;" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"></polygon><line x1="23" y1="9" x2="17" y2="15"></line><line x1="17" y1="9" x2="23" y2="15"></line></svg>
        </button>

        <button type="button" class="btn-tv-icon" id="btnFullscreen" title="Layar Penuh TV (Tekan F)">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"></path></svg>
        </button>

        <a href="{{ url('/') }}" class="btn-tv-home" title="Kembali ke Beranda">
          <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
          <span>Beranda</span>
        </a>
      </div>
    </div>
  </header>

  <!-- ================= MAIN CONTENT CONTAINER ================= -->
  <main class="tv-main-viewport">

    <!-- ================= VIEW 1: CINEMATIC SHOWCASE (TV MODE) ================= -->
    <section class="tv-showcase-stage" id="stageShowcaseView">
      <div class="stage-grid-wrapper">

        <!-- LEFT: VISUAL SHOWCASE FRAME -->
        <div class="stage-visual-col">
          <div class="stage-image-card">
            <!-- Floating Stage Badges -->
            <div class="stage-floating-badges">
              <span class="badge-glass-cat" id="stageCategory">Busana Tari Tradisional</span>
              <span class="badge-glass-stock" id="stageStockBadge">● 3 Unit Siap</span>
            </div>

            <!-- Big Costume Image -->
            <div class="stage-img-container">
              <img id="stageImg" src="{{ asset('uploads/produk/prod_1_1795514255.png') }}" alt="Busana Sanggara" class="stage-main-photo">
            </div>

            <!-- Quality Rating Tag -->
            <div class="stage-quality-tag" id="stageQualityBadge">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="#fbbf24" stroke="#d97706" stroke-width="1.5"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              <span>Grade A &bull; Steril Uap Panas</span>
            </div>

            <!-- Image Navigation Chevrons -->
            <button type="button" class="stage-nav-arrow prev" id="btnPrevCostume" aria-label="Busana Sebelumnya">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="15 18 9 12 15 6"></polyline></svg>
            </button>
            <button type="button" class="stage-nav-arrow next" id="btnNextCostume" aria-label="Busana Berikutnya">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="9 18 15 12 9 6"></polyline></svg>
            </button>
          </div>

          <!-- Bottom Thumbnails Strip -->
          <div class="stage-thumbnails-strip" id="thumbnailsStrip">
            <!-- Generated dynamically by katalog-tv.js -->
          </div>
        </div>

        <!-- RIGHT: COSTUME STORY, SPECS, UNIT MATRIX & INSTANT QR BOOKING -->
        <div class="stage-info-col">
          <div class="stage-info-card">

            <!-- Title & Code Header -->
            <div class="stage-title-wrap">
              <div class="stage-code-pill" id="stageKode">KT-JAI-01</div>
              <h1 class="stage-title-text" id="stageTitle">Busana Tari Jaipong Sutra</h1>
              <p class="stage-desc-text" id="stageDesc">
                Koleksi busana tari Jaipong tradisional dengan kain sutra halus, prada bordir emas khas Jawa Barat, dan kelengkapan selendang panggung. Dirawat khusus untuk kenyamanan penari.
              </p>
            </div>

            <!-- Pricing Banner -->
            <div class="stage-price-banner">
              <div class="price-col">
                <span class="price-label">Tarif Sewa Harian:</span>
                <div class="price-val-wrap">
                  <span class="price-val" id="stagePrice">Rp 150.000</span>
                  <span class="price-unit">/ 1 hari pakai</span>
                </div>
              </div>
              <div class="dp-col">
                <span class="dp-label">Kunci Jadwal (Uang Muka):</span>
                <span class="dp-val" id="stageDpVal">DP 25%: Rp 37.500</span>
              </div>
            </div>

            <!-- Real-Time Unit Physical Matrix (Zero Conflict) -->
            <div class="stage-units-section">
              <div class="units-header-row">
                <span class="units-section-title">Status Unit Fisik &bull; Anti-Bentrok</span>
                <span class="units-sub-text">Pilih unit sesuai ukuran yang Anda butuhkan</span>
              </div>
              <div class="stage-units-grid" id="stageUnitsContainer">
                <!-- Injected via JavaScript from backend unit inventory -->
                <div class="unit-item-badge available">
                  <span class="unit-code-lbl">Unit 1 (Ukuran M)</span>
                  <span class="unit-status-chip ready">Siap Disewa</span>
                </div>
                <div class="unit-item-badge available">
                  <span class="unit-code-lbl">Unit 2 (Ukuran L)</span>
                  <span class="unit-status-chip ready">Siap Disewa</span>
                </div>
                <div class="unit-item-badge busy">
                  <span class="unit-code-lbl">Unit 3 (Ukuran XL)</span>
                  <span class="unit-status-chip busy">Disewa</span>
                </div>
              </div>
            </div>

            <!-- Heritage & Spec Highlights -->
            <div class="stage-specs-grid">
              <div class="spec-cell">
                <span class="spec-cell-icon">🧵</span>
                <div>
                  <strong class="spec-cell-title">Material Berkualitas</strong>
                  <span class="spec-cell-desc" id="specMaterial">Sutra Halus & Prada Bordir Emas</span>
                </div>
              </div>
              <div class="spec-cell">
                <span class="spec-cell-icon">🌸</span>
                <div>
                  <strong class="spec-cell-title">Kebersihan & Wangi</strong>
                  <span class="spec-cell-desc">Sterilisasi Uap & Aroma Melati Segar</span>
                </div>
              </div>
              <div class="spec-cell">
                <span class="spec-cell-icon">👑</span>
                <div>
                  <strong class="spec-cell-title">Kelengkapan Paket</strong>
                  <span class="spec-cell-desc" id="specPackage">Baju, Sinjang, Sabuk & Selendang</span>
                </div>
              </div>
              <div class="spec-cell">
                <span class="spec-cell-icon">📅</span>
                <div>
                  <strong class="spec-cell-title">Jadwal Pengambilan</strong>
                  <span class="spec-cell-desc">Ambil H-1 &bull; Kembali H+1</span>
                </div>
              </div>
            </div>

            <!-- Instant QR Code & Action Panel (For TV Viewers) -->
            <div class="stage-qr-booking-card">
              <div class="qr-canvas-wrap">
                <img id="stageQrCode" src="" alt="Scan QR Booking WhatsApp" class="qr-code-img">
                <div class="qr-scan-badge">Scan di HP</div>
              </div>
              <div class="qr-desc-col">
                <strong class="qr-title-lead">Reservasi Langsung via Smartphone</strong>
                <p class="qr-sub-text">
                  Arahkan kamera smartphone Anda ke QR Code untuk terhubung otomatis ke WhatsApp Kasir SBF dengan busana ini.
                </p>
                <div class="qr-action-buttons">
                  <a id="btnDirectWa" href="#" target="_blank" class="btn-qr-action wa">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
                    <span>Buka WhatsApp</span>
                  </a>
                  <button type="button" class="btn-qr-action modal" onclick="openTvBookingModal()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                    <span>Isi Formulir Online</span>
                  </button>
                </div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </section>

    <!-- ================= VIEW 2: INTERACTIVE GRID (VISITOR BROWSE MODE) ================= -->
    <section class="tv-grid-stage" id="stageGridView" style="display: none;">
      <div class="tv-grid-container">

        <!-- Grid Top Control Bar -->
        <div class="grid-controls-row">
          <div class="grid-tabs-wrap">
            <button type="button" class="grid-cat-tab active" data-tab="all">Semua Koleksi</button>
            <button type="button" class="grid-cat-tab" data-tab="tari">Busana Tari</button>
            <button type="button" class="grid-cat-tab" data-tab="kebaya">Kebaya & Wisuda</button>
            <button type="button" class="grid-cat-tab" data-tab="pengantin">Pengantin & Adat</button>
            <button type="button" class="grid-cat-tab" data-tab="aksesoris">Aksesoris & Siger</button>
          </div>

          <div class="grid-search-wrap">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
            <input type="text" id="gridSearchInput" placeholder="Cari busana, kode, atau kualitas...">
          </div>
        </div>

        <!-- Counter Header -->
        <div class="grid-meta-row">
          <span id="gridItemCount">Menampilkan koleksi busana Galeri SBF</span>
          <span class="grid-tip-text">Klik pada busana untuk melihat mode showcase TV</span>
        </div>

        <!-- Products Grid Container -->
        <div class="tv-products-cards-grid" id="tvProductsCardsGrid">
          <!-- Dynamically populated by katalog-tv.js -->
        </div>

      </div>
    </section>

  </main>

  <!-- ================= TV AUTOPLAY & REMOTE CONTROLS BAR ================= -->
  <footer class="tv-bottom-bar">
    <div class="tv-playback-controls">
      <button type="button" class="btn-tv-play" id="btnPlayPause" title="Jeda / Lanjutkan Slideshow Otomatis (Tekan Spasi)">
        <svg id="iconPause" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16"></rect><rect x="14" y="4" width="4" height="16"></rect></svg>
        <svg id="iconPlay" style="display: none;" width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
      </button>
      <span class="tv-playback-status" id="tvPlaybackStatus">Showcase TV Aktif &bull; Berputar Otomatis</span>
    </div>

    <!-- Live Progress Bar -->
    <div class="tv-progress-container" title="Waktu tayang busana aktif">
      <div class="tv-progress-fill" id="tvProgressFill"></div>
    </div>

    <!-- Slide Index Counter & Keyboard Cheatsheet -->
    <div class="tv-index-counter">
      <span id="tvSlideIndex">1 / 8</span>
      <div class="tv-keyboard-cheatsheet">
        <span class="key-pill">←</span>
        <span class="key-pill">→</span>
        <span class="key-pill">Spasi</span>
        <span class="key-pill">F</span>
      </div>
    </div>
  </footer>

  <!-- ================= RUNNING MARQUEE TICKER ================= -->
  <div class="tv-marquee-ticker">
    <div class="marquee-track">
      <span>✨ WILUJENG SUMPING DI GALERI SANGGAR BUNDA FEBRI (SBF) PURWAKARTA</span>
      <span class="marquee-sep">•</span>
      <span>JL. VETERAN GG. KERAMIK PERUM CIHIDEUNG INDAH BLOK A1</span>
      <span class="marquee-sep">•</span>
      <span>RESERVASI SEWA BUSANA TARI JAIPONG, KEBAYA WISUDA, GAUN PENGANTIN SUNDA & AKSESORIS SIGER</span>
      <span class="marquee-sep">•</span>
      <span>100% STERIL UAP PANAS & WANGI MELATI GRADE A</span>
      <span class="marquee-sep">•</span>
      <span>ALOKASI UNIT PRESISI ANTI-BENTROK JADWAL</span>
      <span class="marquee-sep">•</span>
      <span>KUNCI JADWAL CUKUP DP 25%</span>
      <span class="marquee-sep">•</span>
      <span>WHATSAPP KASIR: 0812-3456-7890</span>
      <span class="marquee-sep">•</span>
      <span>BUKA SETIAP HARI: 08.00 - 20.00 WIB</span>
    </div>
  </div>

  <!-- ================= SHADCN RESERVASI DIALOG MODAL (ONLINE VISITORS) ================= -->
  <div class="tv-dialog-overlay" id="tvBookingModal" onclick="if(event.target===this) closeTvBookingModal()">
    <div class="tv-dialog-card">
      <div class="tv-dialog-header">
        <div>
          <h3 class="dialog-title">Reservasi Busana Sanggara</h3>
          <p class="dialog-desc">Isi formulir di bawah ini untuk konfirmasi ketersediaan unit ke Kasir SBF.</p>
        </div>
        <button type="button" class="btn-dialog-close" onclick="closeTvBookingModal()">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form class="tv-dialog-body" onsubmit="submitTvBooking(event)">
        <!-- Pilihan Busana -->
        <div class="form-field">
          <label class="form-label" for="tvModalSelectProduk">Busana Pilihan <span style="color: #ef4444;">*</span></label>
          <select id="tvModalSelectProduk" class="form-select" onchange="updateTvModalPrice()" required></select>
        </div>

        <!-- Tanggal Ambil & Pakai -->
        <div class="form-row">
          <div class="form-field">
            <label class="form-label" for="tvModalTglAmbil">Tanggal Pengambilan <span style="color: #ef4444;">*</span></label>
            <input type="date" id="tvModalTglAmbil" class="form-input" required>
          </div>
          <div class="form-field">
            <label class="form-label" for="tvModalTglPakai">Tanggal Pemakaian (Hari-H) <span style="color: #ef4444;">*</span></label>
            <input type="date" id="tvModalTglPakai" class="form-input" required>
          </div>
        </div>

        <!-- Nama & WhatsApp -->
        <div class="form-row">
          <div class="form-field">
            <label class="form-label" for="tvModalNama">Nama Pemesan <span style="color: #ef4444;">*</span></label>
            <input type="text" id="tvModalNama" class="form-input" placeholder="Nama Lengkap" required>
          </div>
          <div class="form-field">
            <label class="form-label" for="tvModalWa">Nomor WhatsApp <span style="color: #ef4444;">*</span></label>
            <input type="tel" id="tvModalWa" class="form-input" placeholder="08xxxxxxxxxx" required>
          </div>
        </div>

        <!-- Opsi Bayar -->
        <div class="form-field">
          <label class="form-label">Opsi Pembayaran</label>
          <div class="payment-cards-row">
            <label class="pay-radio-card active">
              <input type="radio" name="tvModalOpsiBayar" value="dp" checked onchange="updateTvModalPrice()">
              <div>
                <strong>DP 25% (Uang Muka)</strong>
                <span>Kunci jadwal sewa</span>
              </div>
            </label>
            <label class="pay-radio-card">
              <input type="radio" name="tvModalOpsiBayar" value="lunas" onchange="updateTvModalPrice()">
              <div>
                <strong>Lunas 100%</strong>
                <span>Selesai di awal</span>
              </div>
            </label>
          </div>
        </div>

        <!-- Catatan -->
        <div class="form-field">
          <label class="form-label" for="tvModalCatatan">Catatan / Ukuran</label>
          <input type="text" id="tvModalCatatan" class="form-input" placeholder="Ukuran tubuh, warna selendang, aksesoris...">
        </div>

        <!-- Pricing Summary -->
        <div class="modal-pricing-box">
          <div class="modal-price-row">
            <span>Tarif Sewa:</span>
            <span id="tvModalPriceTotal">Rp 0</span>
          </div>
          <div class="modal-price-row highlight">
            <span id="tvModalPayLabel">Bayar Uang Muka (DP 25%):</span>
            <span id="tvModalPayable">Rp 0</span>
          </div>
        </div>

        <button type="submit" class="btn-modal-submit">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          <span>Kirim Reservasi ke WhatsApp Kasir SBF</span>
        </button>
      </form>
    </div>
  </div>

  <!-- SCRIPT -->
  <script src="{{ asset('js/katalog-tv.js') }}"></script>
</body>
</html>