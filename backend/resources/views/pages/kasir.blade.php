<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Kasir - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/kasir.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
  <script src="{{ asset('js/wa-verif.js') }}" defer></script>
</head>
<body class="kasir-pos-page">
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

        <a href="{{ url('/kasir') }}" class="nav-item active">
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
          
          @include('partials.user-profile')
        </div>
      </header>

      <main class="content-body">
        <div class="kasir-container">
          <!-- LEFT: KATALOG PRODUK -->
          <div class="catalog-section">
            <!-- Search & Action -->
            <div class="catalog-header-bar">
              <div class="catalog-search-wrapper">
                <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <input type="text" id="catalogSearchInput" class="catalog-search-input" placeholder="Cari nama pakaian, kebaya, adat, aksesoris...">
              </div>
              <a href="{{ url('/data-nota') }}" class="btn-lihat-nota">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span>Lihat Nota</span>
              </a>
            </div>

            <!-- Category Pills (Rendered Dynamically from Database Categories) -->
            <div class="category-filter-pills" id="categoryFilterPills">
              <button type="button" class="cat-pill active" data-category="all">Semua Koleksi</button>
            </div>

            <!-- Products Catalog Grid -->
            <div class="products-catalog-grid" id="productsGrid">
              <!-- Item 1 -->
              <div class="product-card" data-category="tari" data-id="1" data-name="Busana Tari Jaipong Sutra" data-cat-name="Kostum Tari" data-price="50000">
                <div class="product-visual-box tint-green">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3c0 .77.29 1.48.77 2L2 14l3 3 7-5 7 5 3-3-7.77-7A3 3 0 0 0 15 5a3 3 0 0 0-3-3z"></path></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Kostum Tari</span>
                  <h4 class="product-name-txt" title="Busana Tari Jaipong Sutra">Busana Tari Jaipong Sutra</h4>
                  <span class="product-grade-txt">Grade A (Sutra)</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 150.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(1)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>

              <!-- Item 2 -->
              <div class="product-card" data-category="tari" data-id="2" data-name="Kostum Tari Saman Aceh" data-cat-name="Kostum Tari" data-price="200000">
                <div class="product-visual-box tint-blue">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Kostum Tari</span>
                  <h4 class="product-name-txt" title="Kostum Tari Saman Aceh">Kostum Tari Saman Aceh</h4>
                  <span class="product-grade-txt">Grade B (Lengkap)</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 200.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(2)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>

              <!-- Item 3 -->
              <div class="product-card" data-category="pengantin" data-id="3" data-name="Mahkota Siger Sunda & Bros" data-cat-name="Aksesoris" data-price="100000">
                <div class="product-visual-box tint-yellow">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"></polygon><polyline points="2 17 12 22 22 17"></polyline><polyline points="2 12 12 17 22 12"></polyline></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Aksesoris</span>
                  <h4 class="product-name-txt" title="Mahkota Siger Sunda & Bros">Mahkota Siger Sunda & Bros</h4>
                  <span class="product-grade-txt">Kuningan Tebal</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 120.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(3)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>

              <!-- Item 4 -->
              <div class="product-card" data-category="tari" data-id="4" data-name="Tari Piring Minangkabau" data-cat-name="Kostum Tari" data-price="175000">
                <div class="product-visual-box tint-orange">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="4"></circle><line x1="4.93" y1="4.93" x2="9.17" y2="9.17"></line><line x1="14.83" y1="14.83" x2="19.07" y2="19.07"></line></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Kostum Tari</span>
                  <h4 class="product-name-txt" title="Tari Piring Minangkabau">Tari Piring Minangkabau</h4>
                  <span class="product-grade-txt">Grade A (Songket)</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 175.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(4)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>

              <!-- Item 5 -->
              <div class="product-card" data-category="tari" data-id="5" data-name="Kostum Tari Gambyong..." data-cat-name="Kostum Tari" data-price="160000">
                <div class="product-visual-box tint-pink">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="7" r="4"></circle><path d="M6 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2"></path></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Kostum Tari</span>
                  <h4 class="product-name-txt" title="Kostum Tari Gambyong">Kostum Tari Gambyong...</h4>
                  <span class="product-grade-txt">Grade A (Kemben Jarik)</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 160.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(5)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>

              <!-- Item 6 -->
              <div class="product-card" data-category="pengantin" data-id="6" data-name="Beskap Jawa Solo Pria..." data-cat-name="Pengantin Adat" data-price="250000">
                <div class="product-visual-box tint-slate">
                  <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="6" r="3"></circle><path d="M12 9v12m-5-8h10"></path></svg>
                </div>
                <div class="product-info-block">
                  <span class="product-cat-tag">Pengantin Adat</span>
                  <h4 class="product-name-txt" title="Beskap Jawa Solo Pria">Beskap Jawa Solo Pria...</h4>
                  <span class="product-grade-txt">Grade A (Jarik & Keris)</span>
                </div>
                <div class="product-card-footer">
                  <div class="product-pricing">
                    <span class="tariff-label">Tarif/Hari</span>
                    <span class="tariff-price">Rp 250.000</span>
                  </div>
                  <button class="btn-add-cart" onclick="addToCart(6)" aria-label="Tambah item">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- RIGHT: KERANJANG SEWA PANEL -->
          <div class="cart-panel-card">
            <!-- Cart Header -->
            <div class="cart-header-row">
              <div class="cart-title-group">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path></svg>
                <span>Keranjang Sewa</span>
              </div>
              <span class="cart-count-badge" id="cartCountBadge">0 Item</span>
            </div>

            <!-- Meta: Penyewa / Pelanggan & Tanggal -->
            <div class="cart-meta-group">
              <div class="meta-field-item">
                <div class="meta-field-header">
                  <span>Penyewa / Pelanggan:</span>
                  <button type="button" class="btn-add-customer-link" onclick="openCustomerModal()">+ Pelanggan Baru</button>
                </div>
                <div class="customer-select-control">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                  <select id="customerSelect">
                    <option value="" disabled selected>-- Pilih Penyewa / Pelanggan --</option>
                    <option value="siti">Siti Nurhaliza — Kec. Purwakarta (0812-9988-7711)</option>
                    <option value="cordelia">Cordelia — Kec. Purwakarta (0818-0223-8821)</option>
                    <option value="sarah">Ibu Sarah — Kec. Babakancikao (0877-1234-5678)</option>
                  </select>
                </div>
              </div>

              <div class="meta-field-item">
                <label class="meta-field-header" for="bookingDateInput">Pilih tanggal booking</label>
                <div class="date-input-control" id="dateInputControl" onclick="toggleKasirCalendar(event)">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                  <input type="text" id="bookingDateInput" value="" placeholder="Pilih tanggal booking..." readonly style="cursor: pointer; background: transparent;">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color: #94a3b8; margin-left: auto; margin-right: 0;"><polyline points="6 9 12 15 18 9"></polyline></svg>
                </div>
              </div>
            </div>

            <!-- Cart Items Container (Dynamic) -->
            <div class="cart-items-wrapper" id="cartItemsWrapper">
              <!-- Empty State by default -->
              <div class="cart-empty-box" id="cartEmptyState">
                <svg class="cart-empty-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2a3 3 0 0 0-3 3c0 .77.29 1.48.77 2L2 14l3 3 7-5 7 5 3-3-7.77-7A3 3 0 0 0 15 5a3 3 0 0 0-3-3z"></path></svg>
                <h5 class="cart-empty-title">Keranjang masih kosong</h5>
                <p class="cart-empty-sub">Pilih baju atau kostum di katalog sebelah kiri</p>
              </div>

              <!-- List of active cart items will be injected here -->
              <div id="cartItemsList" style="display: none; flex-direction: column; gap: 8px;"></div>
            </div>

            <!-- Payment Calculation & Controls -->
            <div class="cart-payment-section">
              <div class="total-payment-row">
                <span class="total-payment-label">Total Pembayaran:</span>
                <span class="total-payment-amount" id="totalPaymentDisplay">Rp 0</span>
              </div>

              <!-- Payment Options (Bayar Lunas / DP) -->
              <div class="payment-options-block">
                <span class="payment-options-label">Opsi Pembayaran:</span>
                <div class="payment-options-row">
                  <label class="radio-pill-item">
                    <input type="radio" name="paymentType" value="lunas" checked onchange="togglePaymentOption()">
                    <span>Bayar Lunas</span>
                  </label>
                  <label class="radio-pill-item">
                    <input type="radio" name="paymentType" value="dp" onchange="togglePaymentOption()">
                    <span>Bayar DP (25%)</span>
                  </label>
                </div>
              </div>

              <!-- Cash Input Box (Visible when items > 0) -->
              <div class="cash-input-box" id="cashInputBox" style="display: none;">
                <div class="cash-box-header">
                  <div class="cash-box-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"></rect><circle cx="12" cy="12" r="2"></circle><path d="M6 12h.01M18 12h.01"></path></svg>
                    <span>UANG YANG DIBAYARKAN:</span>
                  </div>
                  <span class="badge-payment-status status-lunas" id="statusBadgeTxt">LUNAS</span>
                </div>
                <input type="text" id="cashReceivedInput" class="cash-input-field" placeholder="Rp 0" oninput="calculateChange()">
                <div class="change-amount-row">
                  <span class="change-label">Kembalian Customer:</span>
                  <span class="change-val" id="changeAmountTxt">Rp 0</span>
                </div>
              </div>

              <!-- Payment Methods Grid -->
              <div class="payment-methods-grid">
                <button type="button" class="btn-method active" onclick="selectPaymentMethod(this)">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"></rect><line x1="2" y1="10" x2="22" y2="10"></line></svg>
                  <span>Tunai</span>
                </button>
                <button type="button" class="btn-method" onclick="selectPaymentMethod(this)">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 10h18M5 10v11M19 10v11M9 10v11M15 10v11M12 2l10 8H2l10-8z"></path></svg>
                  <span>BANK</span>
                </button>
                <button type="button" class="btn-method" onclick="selectPaymentMethod(this)">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg>
                  <span>QRIS</span>
                </button>
              </div>

              <!-- Checkout Process Button -->
              <button type="button" id="btnCheckout" class="btn-process-checkout disabled" onclick="proceedToNota()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line></svg>
                <span id="btnCheckoutText">Lanjut</span>
              </button>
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

  <!-- MODAL: TAMBAH PELANGGAN BARU -->
  <div class="modal-backdrop-overlay" id="customerModalBackdrop" onclick="if(event.target===this) closeCustomerModal()">
    <div class="customer-modal-card">
      <div class="customer-modal-header">
        <h3 class="customer-modal-title">Tambah Pelanggan Baru</h3>
        <button type="button" class="btn-close-modal-x" onclick="closeCustomerModal()" aria-label="Tutup" title="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>

      <form class="customer-modal-form" id="customerModalForm" onsubmit="saveCustomer(event)">
        <div class="modal-form-group">
          <label class="modal-form-label" for="newCustomerName">Nama konsumen <span style="color: var(--color-red);">*</span></label>
          <input type="text" id="newCustomerName" class="modal-form-input" placeholder="Nama lengkap konsumen" required>
        </div>

        <div class="modal-form-group">
          <label class="modal-form-label" for="newCustomerPhone">Nomor Telepon <span style="color: var(--color-red);">*</span></label>
          <input type="tel" id="newCustomerPhone" class="modal-form-input" placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="modal-form-group" style="align-items: flex-start;">
          <span class="modal-form-label" style="padding-top: 8px;">Verifikasi WA</span>
          <div id="kasirWaVerifBox" style="flex: 1; min-width: 0;"></div>
        </div>

        <div class="modal-form-group">
          <label class="modal-form-label" for="newCustomerKec">Alamat <span style="color: var(--color-red);">*</span></label>
          <div class="modal-dual-selects">
            <select class="modal-form-select" id="newCustomerKec" onchange="onDistrictChange()" required>
              <option value="3214100" data-name="Purwakarta" selected>Kecamatan Purwakarta</option>
            </select>
            <select class="modal-form-select" id="newCustomerKel" required>
              <option value="Nagri Kaler" selected>Kelurahan Nagri Kaler</option>
            </select>
          </div>
        </div>

        <div class="modal-form-group" style="align-items: flex-start;">
          <label class="modal-form-label" for="newCustomerAddress" style="padding-top: 8px;">Alamat Lengkap</label>
          <textarea id="newCustomerAddress" class="modal-form-textarea" rows="2" placeholder="Nama jalan, nomor rumah, RT/RW..."></textarea>
        </div>

        <div class="modal-actions-footer">
          <button type="button" class="btn btn-text" onclick="closeCustomerModal()">Batal</button>
          <button type="submit" id="btnSubmitNewCustomer" class="btn btn-primary" style="padding: 9px 26px;">Simpan</button>
        </div>
      </form>
    </div>
  </div>

  <!-- MODAL: KALENDER SEWA SBF / JADWAL BOOKING AKTIF (Pop-up Interaktif) -->
  <div class="kasir-calendar-overlay" id="kasirCalendarOverlay" onclick="if(event.target===this) closeKasirCalendar()">
    <div class="kasir-calendar-card" id="kasirCalendarCard">
      <!-- Header -->
      <div class="cal-card-header">
        <div class="cal-header-left">
          <div class="cal-header-icon">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
          </div>
          <div class="cal-header-titles">
            <h4 class="cal-title">Kalender Sewa SBF</h4>
            <span class="cal-subtitle">Jadwal Booking Aktif</span>
          </div>
        </div>
        <div class="cal-nav-controls">
          <button type="button" class="btn-cal-arrow" onclick="prevCalMonth()" title="Bulan Sebelumnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
          </button>
          <button type="button" class="btn-cal-today" onclick="goToTodayCal()">Hari ini</button>
          <button type="button" class="btn-cal-arrow" onclick="nextCalMonth()" title="Bulan Berikutnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
          </button>
        </div>
      </div>

      <!-- Month & Year Selector Bar -->
      <div class="cal-selector-bar">
        <div class="cal-select-pills">
          <div class="cal-select-wrap">
            <select id="calMonthSelect" onchange="onCalSelectChange()">
              <option value="0">Jan</option>
              <option value="1">Feb</option>
              <option value="2">Mar</option>
              <option value="3">Apr</option>
              <option value="4">Mei</option>
              <option value="5">Jun</option>
              <option value="6">Jul</option>
              <option value="7">Ags</option>
              <option value="8">Sep</option>
              <option value="9">Okt</option>
              <option value="10">Nov</option>
              <option value="11" selected>Des</option>
            </select>
            <svg class="select-arr" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>

          <div class="cal-select-wrap">
            <select id="calYearSelect" onchange="onCalSelectChange()">
              <option value="2025">2025</option>
              <option value="2026" selected>2026</option>
              <option value="2027">2027</option>
            </select>
            <svg class="select-arr" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg>
          </div>
        </div>

        <div class="cal-current-label" id="calCurrentLabel">Desember 2026</div>
      </div>

      <!-- Weekdays -->
      <div class="cal-weekdays">
        <div class="cal-weekday col-sun">Min</div>
        <div class="cal-weekday">Sen</div>
        <div class="cal-weekday">Sel</div>
        <div class="cal-weekday">Rab</div>
        <div class="cal-weekday">Kam</div>
        <div class="cal-weekday">Jum</div>
        <div class="cal-weekday col-sat">Sab</div>
      </div>

      <!-- Days Grid -->
      <div class="cal-days-grid" id="calDaysGrid"></div>

      <!-- Legend -->
      <div class="cal-legend-row">
        <span class="legend-item"><span class="legend-dot dot-ambil"></span> Ambil</span>
        <span class="legend-item"><span class="legend-dot dot-pakai"></span> Pakai</span>
        <span class="legend-item"><span class="legend-dot dot-kembali"></span> Kembali</span>
      </div>

      <!-- Bottom Card for Clicked Booking / Selected Date -->
      <div class="cal-info-card" id="calInfoCard">
        <div class="cal-info-texts">
          <div class="cal-info-title" id="calInfoTitle">1 Des • Pengambilan Barang</div>
          <div class="cal-info-sub" id="calInfoSub">Peminjam: Cordelia (Busana Tari Jaipong Sutra)</div>
        </div>
        <div class="cal-info-badge" id="calInfoBadge">DP 25%</div>
      </div>

      <!-- Temporary Booked Warning Notice -->
      <div class="cal-booked-warning" id="calBookedWarning" style="display: none;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
        <span id="calBookedWarningText">Tanggal ini sudah dibooking & tidak dapat dipilih</span>
      </div>
    </div>
  </div>

  <!-- Interactive JavaScript Engine -->
  <script>
    // Initial catalog data
    let productsData = [
      { id: 1, name: "Busana Tari Jaipong Sutra", category: "Kostum Tari", catKey: "tari", price: 150000, grade: "Grade A (Sutra)", stock: 8 },
      { id: 2, name: "Kostum Tari Saman Aceh", category: "Kostum Tari", catKey: "tari", price: 200000, grade: "Grade B (Lengkap)", stock: 10 },
      { id: 3, name: "Mahkota Siger Sunda & Bros", category: "Aksesoris", catKey: "pengantin", price: 120000, grade: "Kuningan Tebal", stock: 3 },
      { id: 4, name: "Tari Piring Minangkabau", category: "Kostum Tari", catKey: "tari", price: 175000, grade: "Grade A (Songket)", stock: 6 },
      { id: 5, name: "Kostum Tari Gambyong", category: "Kostum Tari", catKey: "tari", price: 160000, grade: "Grade A (Kemben Jarik)", stock: 5 },
      { id: 6, name: "Beskap Jawa Solo Pria", category: "Baju Pengantin Adat", catKey: "pengantin", price: 250000, grade: "Grade A (Jarik & Keris)", stock: 4 }
    ];

    // Cart & Filter state
    let cart = [];
    let rawApiCategories = [];
    let categoriesData = [];
    let activeCategoryFilter = 'all';
    let paymentOption = 'lunas'; // 'lunas' or 'dp'

    function mapApiProducts(apiRows) {
      return (apiRows || []).map(p => ({
        id: p.id_produk,
        name: p.nama_produk,
        category: p.kategori || 'Lainnya',
        catKey: normalizeCategoryKey(p.kategori || 'Lainnya'),
        price: p.harga_sewa,
        grade: p.kualitas,
        stock: p.stok_siap,
        stok_total: p.stok_total,
        units: p.units || [],
        available_units: p.available_units || (p.units ? p.units.filter(u => u.status === 'tersedia') : []),
        foto_url: p.foto_url || null,
        status: p.status
      }));
    }

    function formatRupiah(num) {
      return 'Rp ' + Number(num).toLocaleString('id-ID');
    }

    function normalizeCategoryKey(name) {
      return String(name || 'Lainnya').trim().toLowerCase();
    }

    function escapeHtmlAttr(str) {
      return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    function buildDynamicCategories(apiCategories, products) {
      const counts = {};
      products.forEach(p => {
        const key = normalizeCategoryKey(p.category);
        counts[key] = (counts[key] || 0) + 1;
      });

      const merged = [];
      const seenKeys = new Set();

      (apiCategories || []).forEach(c => {
        const label = (c.nama_kategori || '').trim();
        if (!label) return;
        const key = normalizeCategoryKey(label);
        if (!seenKeys.has(key)) {
          seenKeys.add(key);
          merged.push({ key, label, count: counts[key] || 0 });
        }
      });

      products.forEach(p => {
        const label = (p.category || 'Lainnya').trim();
        const key = normalizeCategoryKey(label);
        if (!seenKeys.has(key)) {
          seenKeys.add(key);
          merged.push({ key, label, count: counts[key] || 0 });
        }
      });

      return merged;
    }

    function renderCategoryPills(categories, totalProducts) {
      const container = document.getElementById('categoryFilterPills');
      if (!container) return;

      const pillsHtml = [
        `<button type="button" class="cat-pill ${activeCategoryFilter === 'all' ? 'active' : ''}" data-category="all">Semua Koleksi (${totalProducts})</button>`,
        ...categories.map(cat => `
          <button type="button" class="cat-pill ${activeCategoryFilter === cat.key ? 'active' : ''}" data-category="${escapeHtmlAttr(cat.key)}">
            ${escapeHtmlAttr(cat.label)} (${cat.count})
          </button>
        `)
      ].join('');

      container.innerHTML = pillsHtml;
    }

    function applyCatalogFilter() {
      const searchEl = document.getElementById('catalogSearchInput');
      const query = (searchEl ? searchEl.value : '').toLowerCase().trim();
      const cards = document.querySelectorAll('.product-card');
      let visibleCount = 0;

      cards.forEach(card => {
        const cardCat = (card.getAttribute('data-category') || '').toLowerCase();
        const title = (card.getAttribute('data-name') || '').toLowerCase();
        const catName = (card.getAttribute('data-cat-name') || '').toLowerCase();

        const matchCategory = activeCategoryFilter === 'all' || cardCat === activeCategoryFilter;
        const matchSearch = !query || title.includes(query) || catName.includes(query);

        if (matchCategory && matchSearch) {
          card.style.display = 'flex';
          visibleCount++;
        } else {
          card.style.display = 'none';
        }
      });

      const emptyCard = document.getElementById('catalogEmptyFilterState');
      if (emptyCard) {
        emptyCard.style.display = visibleCount === 0 ? 'flex' : 'none';
      }
    }

    async function loadKasirRealCatalog() {
      try {
        const isOnline = await SanggaraAPI.isOnline();
        if (!isOnline) {
          categoriesData = buildDynamicCategories([], productsData);
          renderCategoryPills(categoriesData, productsData.length);
          return;
        }

        const [resCustResult, resProdResult, resKatResult] = await Promise.allSettled([
          SanggaraAPI.getPelanggan(),
          SanggaraAPI.getKasirProduk(),
          SanggaraAPI.getKategori()
        ]);

        // Load Customers from API
        if (resCustResult.status === 'fulfilled') {
          const resCust = resCustResult.value;
          if (resCust.status === 'success' && resCust.data && resCust.data.length > 0) {
            const select = document.getElementById('customerSelect');
            if (select) {
              select.innerHTML = `
                <option value="" disabled selected>-- Pilih Penyewa / Pelanggan --</option>
                ${resCust.data.map(c => `
                  <option value="${c.id_pelanggan}">
                    ${c.nama_pelanggan} — ${c.kecamatan || 'Purwakarta'} (${c.no_telepon})
                  </option>
                `).join('')}
              `;
            }
          }
        }

        // Load Products from API
        if (resProdResult.status === 'fulfilled') {
          const resProd = resProdResult.value;
          if (resProd.status === 'success' && Array.isArray(resProd.data)) {
            productsData = mapApiProducts(resProd.data);
          }
        }

        const apiCategories = (resKatResult.status === 'fulfilled' && resKatResult.value && resKatResult.value.status === 'success')
          ? (resKatResult.value.data || [])
          : [];
        rawApiCategories = apiCategories;

        categoriesData = buildDynamicCategories(apiCategories, productsData);
        renderCategoryPills(categoriesData, productsData.length);
        renderCatalogGrid(productsData);
        applyCatalogFilter();
      } catch (e) {
        console.warn('API Kasir fallback to default:', e);
        categoriesData = buildDynamicCategories([], productsData);
        renderCategoryPills(categoriesData, productsData.length);
      }
    }

    function renderCatalogGrid(items) {
      const grid = document.getElementById('productsGrid');
      if (!grid) return;
      const tintClasses = ['tint-green', 'tint-blue', 'tint-yellow', 'tint-orange', 'tint-purple'];

      const cardsHtml = items.map((p, idx) => {
        const tint = tintClasses[idx % tintClasses.length];
        const availUnits = p.available_units || [];
        const totalUnits = (p.units || []).length || p.stok_total || 1;
        const isRentedOrMaintenance = p.status === 'maintenance' || availUnits.length === 0;
        const badgeLabel = p.status === 'maintenance' ? 'Maintenance' : 'Habis Disewa';

        return `
          <div class="product-card" data-category="${escapeHtmlAttr(p.catKey)}" data-id="${p.id}" data-name="${escapeHtmlAttr(p.name)}" data-cat-name="${escapeHtmlAttr(p.category)}" data-price="${p.price}">
            <div class="product-visual-box ${tint}" style="position: relative; overflow: hidden;">
              ${p.foto_url ? `<img src="${p.foto_url}" alt="${escapeHtmlAttr(p.name)}" style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover;">` : `<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a3 3 0 0 0-3 3c0 .77.29 1.48.77 2L2 14l3 3 7-5 7 5 3-3-7.77-7A3 3 0 0 0 15 5a3 3 0 0 0-3-3z"></path></svg>`}
              ${isRentedOrMaintenance ? `<span class="product-stock-badge" style="z-index: 2; background: ${p.status === 'maintenance' ? '#f59e0b' : '#ef4444'}; color: #fff;">${badgeLabel}</span>` : ''}
            </div>
            <div class="product-info-block">
              <span class="product-cat-tag">${p.category}</span>
              <h4 class="product-name-txt" title="${escapeHtmlAttr(p.name)}">${p.name}</h4>
              <span class="product-grade-txt">${p.grade}</span>
              <!-- Indikator Unit Tersedia -->
              <div style="margin-top: 5px; font-size: 11px; font-weight: 600; color: ${availUnits.length > 0 ? '#059669' : '#dc2626'}; display: flex; align-items: center; gap: 4px;">
                <span style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: ${availUnits.length > 0 ? '#10b981' : '#ef4444'};"></span>
                <span>${availUnits.length > 0 ? `${availUnits.length} Unit Siap (${totalUnits} Total)` : 'Semua Unit Sedang Disewa'}</span>
              </div>
            </div>
            <div class="product-card-footer">
              <div class="product-pricing">
                <span class="tariff-label">Tarif/Hari</span>
                <span class="tariff-price">${formatRupiah(p.price)}</span>
              </div>
              <button class="btn-add-cart" onclick="addToCart(${p.id})" aria-label="Tambah item" ${isRentedOrMaintenance ? 'disabled style="opacity:0.35; cursor:not-allowed;" title="Semua unit sedang disewa"' : ''}>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              </button>
            </div>
          </div>
        `;
      }).join('');

      grid.innerHTML = cardsHtml + `
        <div id="catalogEmptyFilterState" style="display: none; grid-column: 1 / -1; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 48px 20px; background: #ffffff; border: 1px dashed #e4e4e7; border-radius: 12px; color: #71717a;">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" style="margin-bottom: 10px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <div style="font-size: 14px; font-weight: 600; color: #09090b; margin-bottom: 4px;">Tidak ada produk pada filter ini</div>
          <div style="font-size: 12.5px;">Pilih kategori lain atau ubah kata kunci pencarian.</div>
        </div>
      `;
    }

    // Delegated Category Pill Filtering (supports dynamic categories)
    document.getElementById('categoryFilterPills').addEventListener('click', function(e) {
      const pill = e.target.closest('.cat-pill');
      if (!pill) return;
      this.querySelectorAll('.cat-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      activeCategoryFilter = (pill.getAttribute('data-category') || 'all').toLowerCase();
      applyCatalogFilter();
    });

    // Search filter (combined with active category)
    document.getElementById('catalogSearchInput').addEventListener('input', applyCatalogFilter);

    // Add item to cart dengan pemilihan unit
    function addToCart(productId, unitId = null) {
      const prod = productsData.find(p => p.id === productId);
      if (!prod) return;

      const availUnits = prod.available_units || [];
      if (availUnits.length === 0) {
        if (window.SanggaraModal && SanggaraModal.toast) {
          SanggaraModal.toast(`Semua unit untuk "${prod.name}" sedang disewa.`, 'warning');
        }
        return;
      }

      // Unit yang sudah ada di keranjang untuk produk ini
      const bookedUnitIdsInCart = cart.filter(item => item.id === productId).map(item => item.id_unit);
      const freeUnits = availUnits.filter(u => !bookedUnitIdsInCart.includes(u.id_unit));

      if (freeUnits.length === 0) {
        if (window.SanggaraModal && SanggaraModal.toast) {
          SanggaraModal.toast(`Semua unit tersedia untuk "${prod.name}" sudah dimasukkan ke keranjang.`, 'info');
        }
        return;
      }

      const selectedUnit = (unitId ? freeUnits.find(u => u.id_unit === unitId) : null) || freeUnits[0];
      const cartItemKey = `${prod.id}_u${selectedUnit.id_unit}`;

      cart.push({
        ...prod,
        cart_item_key: cartItemKey,
        id_unit: selectedUnit.id_unit,
        unit_name: selectedUnit.nama_unit,
        unit_nomor: selectedUnit.nomor_unit,
        unit_spesifikasi: selectedUnit.detail_spesifikasi || '',
        qty: 1
      });

      renderCart();
      if (window.SanggaraModal && SanggaraModal.toast) {
        SanggaraModal.toast(`Ditambahkan: ${prod.name} (${selectedUnit.nama_unit})`, 'success');
      }
    }

    // Ganti unit untuk item di keranjang
    function changeCartItemUnit(cartItemKey, newUnitId) {
      const item = cart.find(i => i.cart_item_key === cartItemKey);
      if (!item) return;

      const prod = productsData.find(p => p.id === item.id);
      if (!prod) return;

      const newUnit = (prod.available_units || []).find(u => u.id_unit == newUnitId);
      if (!newUnit) return;

      item.id_unit = newUnit.id_unit;
      item.unit_name = newUnit.nama_unit;
      item.unit_nomor = newUnit.nomor_unit;
      item.unit_spesifikasi = newUnit.detail_spesifikasi || '';
      item.cart_item_key = `${item.id}_u${newUnit.id_unit}`;

      renderCart();
    }

    // Remove from cart
    function removeFromCart(cartItemKey) {
      cart = cart.filter(i => (i.cart_item_key || i.id) !== cartItemKey);
      renderCart();
    }

    // Render Cart state
    function renderCart() {
      const emptyState = document.getElementById('cartEmptyState');
      const listContainer = document.getElementById('cartItemsList');
      const countBadge = document.getElementById('cartCountBadge');
      const totalDisplay = document.getElementById('totalPaymentDisplay');
      const cashBox = document.getElementById('cashInputBox');
      const btnCheckout = document.getElementById('btnCheckout');
      const btnCheckoutText = document.getElementById('btnCheckoutText');

      const totalItemsCount = cart.length;
      countBadge.textContent = totalItemsCount + ' Item';

      if (cart.length === 0) {
        emptyState.style.display = 'flex';
        listContainer.style.display = 'none';
        totalDisplay.textContent = 'Rp 0';
        cashBox.style.display = 'none';
        btnCheckout.className = 'btn-process-checkout disabled';
        btnCheckoutText.textContent = 'Lanjut';
        return;
      }

      emptyState.style.display = 'none';
      listContainer.style.display = 'flex';
      cashBox.style.display = 'flex';
      btnCheckout.className = 'btn-process-checkout ready';
      btnCheckoutText.textContent = 'Proses & Cetak Struk';

      // Render items dengan layout vertikal rapi (bebas overflow horizontal)
      listContainer.innerHTML = cart.map(item => {
        const prod = productsData.find(p => p.id === item.id);
        const otherInCartUnitIds = cart.filter(c => c.id === item.id && c.cart_item_key !== item.cart_item_key).map(c => c.id_unit);
        const selectableUnits = (prod && prod.available_units) ? prod.available_units.filter(u => !otherInCartUnitIds.includes(u.id_unit)) : [];
        const unitLabel = item.unit_name || 'Unit 1';
        const fullSpec = item.unit_spesifikasi ? `${unitLabel} — ${item.unit_spesifikasi}` : unitLabel;

        return `
        <div class="cart-item-row">
          <div class="cart-item-top">
            <div class="cart-item-badges">
              <span class="cart-item-cat">${escapeHtmlAttr(item.category)}</span>
              <span class="cart-unit-pill" title="${escapeHtmlAttr(fullSpec)}">${escapeHtmlAttr(unitLabel)}</span>
            </div>
            <button type="button" class="btn-remove-item" onclick="removeFromCart('${item.cart_item_key}')" title="Hapus dari Keranjang" aria-label="Hapus item">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
          </div>

          <div class="cart-item-title">${escapeHtmlAttr(item.name)}</div>
          ${item.unit_spesifikasi ? `<div class="cart-item-spec" title="${escapeHtmlAttr(item.unit_spesifikasi)}">${escapeHtmlAttr(item.unit_spesifikasi)}</div>` : ''}

          ${selectableUnits.length > 1 ? `
            <div class="cart-unit-picker-row">
              <label class="cart-unit-picker-lbl">Pilih Unit:</label>
              <select class="cart-unit-select" onchange="changeCartItemUnit('${item.cart_item_key}', this.value)" title="${escapeHtmlAttr(fullSpec)}">
                ${selectableUnits.map(u => `
                  <option value="${u.id_unit}" ${u.id_unit === item.id_unit ? 'selected' : ''}>
                    ${escapeHtmlAttr(u.nama_unit)}${u.detail_spesifikasi ? ' — ' + escapeHtmlAttr(u.detail_spesifikasi) : ''}
                  </option>
                `).join('')}
              </select>
            </div>
          ` : ''}

          <div class="cart-item-bottom">
            <span style="font-size: 11px; color: #71717a; font-weight: 500;">Tarif Sewa</span>
            <span class="cart-item-subcalc">${formatRupiah(item.price)}</span>
          </div>
        </div>
      `;
      }).join('');

      // Calculate Total
      const subtotal = cart.reduce((sum, item) => sum + item.price, 0);
      let payableAmount = subtotal;

      if (paymentOption === 'dp') {
        payableAmount = Math.round(subtotal * 0.25);
        document.getElementById('statusBadgeTxt').textContent = 'BELUM LUNAS';
        document.getElementById('statusBadgeTxt').className = 'badge-payment-status status-dp';
      } else {
        document.getElementById('statusBadgeTxt').textContent = 'LUNAS';
        document.getElementById('statusBadgeTxt').className = 'badge-payment-status status-lunas';
      }

      totalDisplay.textContent = formatRupiah(payableAmount);

      // Auto default cash input if empty
      const cashInput = document.getElementById('cashReceivedInput');
      if (!cashInput.value || Number(cashInput.value.replace(/\D/g, '')) < payableAmount) {
        cashInput.value = formatRupiah(payableAmount);
      }
      calculateChange();
    }

    // Toggle payment option (Lunas vs DP)
    function togglePaymentOption() {
      const selected = document.querySelector('input[name="paymentType"]:checked').value;
      paymentOption = selected;
      renderCart();
    }

    // Calculate Change
    function calculateChange() {
      const cashInput = document.getElementById('cashReceivedInput');
      const changeTxt = document.getElementById('changeAmountTxt');
      const subtotal = cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
      const payable = paymentOption === 'dp' ? Math.round(subtotal * 0.25) : subtotal;

      const rawVal = Number(cashInput.value.replace(/\D/g, '')) || 0;
      const change = rawVal - payable;

      if (change >= 0) {
        changeTxt.textContent = formatRupiah(change);
        changeTxt.style.color = '#1e293b';
      } else {
        changeTxt.textContent = 'Kurang ' + formatRupiah(Math.abs(change));
        changeTxt.style.color = '#ef4444';
      }
    }

    // Payment method selector
    function selectPaymentMethod(btn) {
      document.querySelectorAll('.btn-method').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    }

    // OGAN LOPIAN REGION API INTEGRATION (Regency 3214 - Kabupaten Purwakarta)
    let oganDistrictsList = [];

    async function loadOganDistricts() {
      const kecSelect = document.getElementById('newCustomerKec');
      if (!kecSelect) return;

      try {
        const res = await SanggaraAPI.getDistricts('3214');
        if (res.status === 'success' && res.data && res.data.length > 0) {
          oganDistrictsList = res.data;
          kecSelect.innerHTML = res.data.map(d => `
            <option value="${d.id}" data-name="${d.name}" ${d.name.toLowerCase() === 'purwakarta' ? 'selected' : ''}>
              ${d.label || ('Kecamatan ' + d.name)}
            </option>
          `).join('');

          const selectedOption = kecSelect.options[kecSelect.selectedIndex];
          const districtId = selectedOption ? selectedOption.value : 3214100;
          await loadOganVillages(districtId);
        }
      } catch (err) {
        console.warn('Gagal memuat kecamatan dari API Ogan, fallback aktif:', err);
        await loadOganVillages(3214100);
      }
    }

    async function onDistrictChange() {
      const kecSelect = document.getElementById('newCustomerKec');
      const districtId = kecSelect ? kecSelect.value : 3214100;
      await loadOganVillages(districtId);
    }

    async function loadOganVillages(districtId) {
      const kelSelect = document.getElementById('newCustomerKel');
      if (!kelSelect) return;

      kelSelect.disabled = true;
      kelSelect.innerHTML = '<option value="" disabled selected>Memuat kelurahan/desa...</option>';

      try {
        const res = await SanggaraAPI.getVillages(districtId);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          kelSelect.innerHTML = res.data.map(v => {
            const isNagriKaler = v.name.toLowerCase() === 'nagri kaler';
            return `<option value="${v.name}" ${isNagriKaler ? 'selected' : ''}>${v.label || v.name}</option>`;
          }).join('');

          if (!kelSelect.value && res.data[0]) {
            kelSelect.value = res.data[0].name;
          }
        } else {
          kelSelect.innerHTML = '<option value="Pusat Wilayah">Pusat Wilayah</option>';
        }
      } catch (err) {
        console.warn('Gagal memuat kelurahan dari API Ogan, fallback aktif:', err);
        kelSelect.innerHTML = `
          <option value="Nagri Kaler" selected>Kelurahan Nagri Kaler</option>
          <option value="Nagri Kidul">Kelurahan Nagri Kidul</option>
          <option value="Cipaisan">Kelurahan Cipaisan</option>
          <option value="Ciseureuh">Kelurahan Ciseureuh</option>
        `;
      } finally {
        kelSelect.disabled = false;
      }
    }

    // Customer Modal Controls
    let kasirWaVerif = null;
    function ensureKasirWaVerif() {
      if (!kasirWaVerif && window.SanggaraWaVerif) {
        kasirWaVerif = SanggaraWaVerif.create({
          containerId: 'kasirWaVerifBox',
          phoneInputId: 'newCustomerPhone',
          nameInputId: 'newCustomerName'
        });
      }
      return kasirWaVerif;
    }

    function openCustomerModal() {
      const modal = document.getElementById('customerModalBackdrop');
      if (modal) {
        modal.classList.add('active');
        const wv = ensureKasirWaVerif();
        if (wv) wv.reset({ wa_verified: false, wa_notif_enabled: false });
        if (!oganDistrictsList || oganDistrictsList.length === 0) {
          loadOganDistricts();
        }
        const inputName = document.getElementById('newCustomerName');
        if (inputName) setTimeout(() => inputName.focus(), 150);
      }
    }

    function closeCustomerModal() {
      const modal = document.getElementById('customerModalBackdrop');
      if (modal) modal.classList.remove('active');
    }

    async function saveCustomer(e) {
      e.preventDefault();
      const nameInput = document.getElementById('newCustomerName');
      const phoneInput = document.getElementById('newCustomerPhone');
      const addressInput = document.getElementById('newCustomerAddress');
      const kecSelect = document.getElementById('newCustomerKec');
      const kelSelect = document.getElementById('newCustomerKel');
      const btnSubmit = document.getElementById('btnSubmitNewCustomer');

      const name = nameInput ? nameInput.value.trim() : '';
      const phone = phoneInput ? phoneInput.value.trim() : '';
      const addressDetail = addressInput ? addressInput.value.trim() : '';
      const selectedKecOpt = kecSelect ? kecSelect.options[kecSelect.selectedIndex] : null;
      const kecName = selectedKecOpt ? (selectedKecOpt.getAttribute('data-name') || selectedKecOpt.text.replace(/^Kecamatan\s*/i, '')) : 'Purwakarta';
      const kelName = kelSelect ? kelSelect.value : '';

      if (!name) {
        SanggaraModal.alert('Silakan masukkan nama konsumen terlebih dahulu.', { type: 'warning', title: 'Data Belum Lengkap' });
        if (nameInput) nameInput.focus();
        return;
      }

      if (!phone) {
        SanggaraModal.alert('Silakan masukkan nomor telepon konsumen.', { type: 'warning', title: 'Data Belum Lengkap' });
        if (phoneInput) phoneInput.focus();
        return;
      }

      const fullAddress = addressDetail 
        ? `${addressDetail}, ${kelName ? kelName + ', ' : ''}Kec. ${kecName}` 
        : (kelName ? `${kelName}, Kec. ${kecName}` : `Kec. ${kecName}, Purwakarta`);

      const wv = ensureKasirWaVerif();
      const payload = {
        nama_pelanggan: name,
        no_telepon: phone,
        nama_kecamatan: 'Kec. ' + kecName,
        kelurahan_desa: kelName || null,
        alamat_lengkap: fullAddress,
        wa_notif_enabled: wv ? wv.isNotifEnabled() : false
      };

      const originalBtnText = btnSubmit ? btnSubmit.textContent : 'Simpan';
      try {
        if (btnSubmit) {
          btnSubmit.disabled = true;
          btnSubmit.textContent = 'Menyimpan...';
        }

        const res = await SanggaraAPI.tambahPelanggan(payload);
        const newCustomer = res.data;

        // Tambahkan ke dropdown kasir dan langsung jadikan aktif/terpilih
        const select = document.getElementById('customerSelect');
        if (select) {
          const newOption = document.createElement('option');
          newOption.value = newCustomer.id_pelanggan;
          newOption.textContent = `${newCustomer.nama_pelanggan} — ${newCustomer.kecamatan || ('Kec. ' + kecName)} (${newCustomer.no_telepon})`;
          newOption.selected = true;
          select.appendChild(newOption);
          select.value = newCustomer.id_pelanggan;
        }

        // Reset form modal
        if (nameInput) nameInput.value = '';
        if (phoneInput) phoneInput.value = '';
        if (addressInput) addressInput.value = '';
        if (wv) wv.reset({ wa_verified: false, wa_notif_enabled: false });

        closeCustomerModal();
        SanggaraModal.toast(`Pelanggan "${newCustomer.nama_pelanggan}" berhasil disimpan ke database!`, 'success');
      } catch (err) {
        console.error('Gagal menambahkan pelanggan:', err);
        SanggaraModal.alert('Gagal menyimpan pelanggan ke database: ' + (err.message || 'Terjadi kesalahan'), {
          type: 'danger',
          title: 'Gagal Menyimpan'
        });
      } finally {
        if (btnSubmit) {
          btnSubmit.disabled = false;
          btnSubmit.textContent = originalBtnText;
        }
      }
    }

    // Proceed to Nota / Receipt (Tersimpan ke Database Real via API)
    async function proceedToNota() {
      if (cart.length === 0) return;

      const customerSelect = document.getElementById('customerSelect');
      if (!customerSelect.value) {
        SanggaraModal.alert('Silakan pilih penyewa / pelanggan terlebih dahulu.', { type: 'warning', title: 'Pilih Pelanggan' });
        customerSelect.focus();
        return;
      }

      const bookingDateInput = document.getElementById('bookingDateInput');
      if (!selectedBookingDate && (!bookingDateInput || !bookingDateInput.value)) {
        SanggaraModal.alert('Silakan pilih tanggal booking terlebih dahulu melalui kalender.', { type: 'warning', title: 'Pilih Tanggal' });
        openKasirCalendar();
        return;
      }

      const btnCheckout = document.getElementById('btnCheckout');
      const btnCheckoutText = document.getElementById('btnCheckoutText');
      if (btnCheckout) {
        btnCheckout.disabled = true;
        btnCheckout.classList.add('disabled');
        if (btnCheckoutText) btnCheckoutText.textContent = 'Memproses Transaksi...';
      }

      const customerId = parseInt(customerSelect.value) || 1;
      const selectedOption = customerSelect.options[customerSelect.selectedIndex];
      const customerText = selectedOption ? selectedOption.text : "Pelanggan";
      const customerNameOnly = customerText.split('—')[0].split('-')[0].trim();

      const subtotal = cart.reduce((sum, item) => sum + (item.price * (item.qty || 1)), 0);
      const isDp = paymentOption === 'dp';
      const dpAmount = isDp ? Math.round(subtotal * 0.25) : subtotal;
      const sisaBayar = isDp ? (subtotal - dpAmount) : 0;
      const cashReceivedInput = document.getElementById('cashReceivedInput');
      const rawCash = cashReceivedInput ? Number(cashReceivedInput.value.replace(/\D/g, '')) : 0;
      const cashReceived = rawCash > 0 ? rawCash : dpAmount;
      const kembalian = Math.max(0, cashReceived - dpAmount);

      let activeMethod = 'TUNAI';
      const activeBtn = document.querySelector('.btn-method.active');
      if (activeBtn) {
        const text = activeBtn.innerText.toUpperCase();
        if (text.includes('QRIS')) activeMethod = 'QRIS';
        else if (text.includes('TRANSFER') || text.includes('BANK')) activeMethod = 'BANK';
      }

      // Aturan Sewa: Baju dipakai maksimal 1 hari (Hari-H).
      // Ambil (Pickup) = H-1, Pakai = Hari-H, Kembali (Pickin) = H+1
      let pakaiDateObj = new Date();
      if (selectedBookingDate) {
        pakaiDateObj = new Date(selectedBookingDate + 'T00:00:00');
      } else if (bookingDateInput && bookingDateInput.value) {
        const matched = bookingDateInput.value.match(/(\d+)\s+([A-Za-z]+)\s+(\d{4})/);
        if (matched) {
          const mNames = ['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember'];
          const mIdx = mNames.findIndex(m => m === matched[2].toLowerCase());
          if (mIdx !== -1) {
            pakaiDateObj = new Date(parseInt(matched[3]), mIdx, parseInt(matched[1]));
          }
        }
      }

      const dAmbil = new Date(pakaiDateObj);
      dAmbil.setDate(dAmbil.getDate() - 1);
      const dKembali = new Date(pakaiDateObj);
      dKembali.setDate(dKembali.getDate() + 1);

      const toYmd = dt => {
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
      };

      const dateDisplay = (bookingDateInput && bookingDateInput.value) ? bookingDateInput.value : `${pakaiDateObj.getDate()} Des 2026`;

      const currentLoggedInUser = @json(auth()->check() ? ['id_user' => auth()->user()->id_user, 'nama' => auth()->user()->nama_lengkap] : null);

      // Backup ke localStorage
      const orderData = {
        customer: customerText,
        customerName: customerNameOnly,
        items: cart,
        subtotal: subtotal,
        isDp: isDp,
        dpAmount: dpAmount,
        sisaBayar: sisaBayar,
        cashReceived: cashReceived,
        kembalian: kembalian >= 0 ? kembalian : 0,
        metode: activeMethod,
        date: dateDisplay,
        noNota: "CS/01/" + Date.now().toString().slice(-6),
        noBooking: "1",
        kasir: currentLoggedInUser ? currentLoggedInUser.nama : "Kasir SBF"
      };
      localStorage.setItem('sanggara_current_order', JSON.stringify(orderData));

      // Kirim transaksi ke backend database
      try {
        const payload = {
          id_pelanggan: customerId,
          id_user: currentLoggedInUser ? currentLoggedInUser.id_user : null,
          tgl_ambil: toYmd(dAmbil),
          tgl_pakai: toYmd(pakaiDateObj),
          tgl_kembali_rencana: toYmd(dKembali),
          opsi_pembayaran: paymentOption,
          metode_bayar: activeMethod,
          uang_diterima: cashReceived,
          items: cart.map(item => ({ 
            id_produk: item.id, 
            id_unit: item.id_unit || null,
            jumlah: 1 
          }))
        };
        const res = await SanggaraAPI.checkoutKasir(payload);
        if (res && res.status === 'success' && res.data && res.data.id_booking) {
          orderData.idBooking = res.data.id_booking;
          orderData.noNota = res.data.no_nota;
          orderData.noBooking = res.data.no_booking;
          orderData.waNotification = res.data.wa_notification || null;
          if (res.data.kasir) orderData.kasir = res.data.kasir;
          localStorage.setItem('sanggara_current_order', JSON.stringify(orderData));
          window.location.href = `{{ url('/nota') }}?id=${res.data.id_booking}`;
          return;
        } else {
          throw new Error((res && res.message) || 'Gagal memproses pesanan kasir');
        }
      } catch (err) {
        console.error('Checkout API error:', err);
        SanggaraModal.alert('Gagal memproses transaksi kasir: ' + (err.message || 'Terjadi kesalahan sistem'), {
          type: 'danger',
          title: 'Transaksi Gagal'
        });
        if (btnCheckout) {
          btnCheckout.disabled = false;
          btnCheckout.classList.remove('disabled');
          if (btnCheckoutText) btnCheckoutText.textContent = 'Proses & Cetak Struk';
        }
      }
    }

    // =========================================================================
    // KASIR INTERACTIVE CALENDAR ENGINE (Auto-disable Booked Dates)
    // =========================================================================
    const MONTH_NAMES_ID = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const MONTH_SHORT_ID = [
      'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
      'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    let calActiveYear = 2026;
    let calActiveMonth = 11; // 0-indexed: 11 = Desember
    let selectedBookingDate = null; // YYYY-MM-DD
    let cachedBookedDates = {}; // Keyed by YYYY-MM-DD

    function toggleKasirCalendar(e) {
      if (e) e.stopPropagation();
      const overlay = document.getElementById('kasirCalendarOverlay');
      if (overlay.classList.contains('active')) {
        closeKasirCalendar();
      } else {
        openKasirCalendar();
      }
    }

    async function openKasirCalendar() {
      const overlay = document.getElementById('kasirCalendarOverlay');
      overlay.classList.add('active');

      const mSel = document.getElementById('calMonthSelect');
      const ySel = document.getElementById('calYearSelect');
      if (mSel) mSel.value = calActiveMonth;
      if (ySel) ySel.value = calActiveYear;

      await loadAndRenderCalendar();
    }

    function closeKasirCalendar() {
      const overlay = document.getElementById('kasirCalendarOverlay');
      if (overlay) overlay.classList.remove('active');
    }

    async function loadAndRenderCalendar() {
      const mSel = document.getElementById('calMonthSelect');
      const ySel = document.getElementById('calYearSelect');
      if (mSel) mSel.value = calActiveMonth;
      if (ySel) ySel.value = calActiveYear;

      const label = document.getElementById('calCurrentLabel');
      if (label) label.textContent = `${MONTH_NAMES_ID[calActiveMonth]} ${calActiveYear}`;

      // Fetch booked dates for active month & year from API
      try {
        const res = await SanggaraAPI.getBookedDates({
          month: calActiveMonth + 1,
          year: calActiveYear
        });
        if (res && res.status === 'success' && res.data) {
          cachedBookedDates = res.data;
        } else {
          cachedBookedDates = {};
        }
      } catch (err) {
        console.warn('Gagal memuat jadwal booking dari API:', err);
        cachedBookedDates = {};
      }

      renderCalendarDays();
      updateDefaultInfoCard();
    }

    function renderCalendarDays() {
      const grid = document.getElementById('calDaysGrid');
      if (!grid) return;
      grid.innerHTML = '';

      const firstDay = new Date(calActiveYear, calActiveMonth, 1).getDay(); // 0 is Sunday
      const daysInMonth = new Date(calActiveYear, calActiveMonth + 1, 0).getDate();
      const prevMonthDays = new Date(calActiveYear, calActiveMonth, 0).getDate();

      // Previous month padding days
      for (let i = firstDay - 1; i >= 0; i--) {
        const dayNum = prevMonthDays - i;
        const cell = document.createElement('div');
        cell.className = 'cal-day-cell muted';
        cell.textContent = dayNum;
        grid.appendChild(cell);
      }

      // Current month days
      for (let day = 1; day <= daysInMonth; day++) {
        const cell = document.createElement('div');
        const mStr = String(calActiveMonth + 1).padStart(2, '0');
        const dStr = String(day).padStart(2, '0');
        const dateKey = `${calActiveYear}-${mStr}-${dStr}`;

        cell.textContent = day;

        // Check if date has an active booking in database
        const booking = cachedBookedDates[dateKey];

        if (booking) {
          // Tanggal memiliki booking aktif: TETAP BISA DIKLIK untuk booking unit/produk lain
          cell.className = `cal-day-cell booked booked-${booking.type}`;
          cell.title = `${booking.type_label}: ${booking.customer} (${booking.produk}) - Klik untuk pilih tanggal ini`;
          if (selectedBookingDate === dateKey) {
            cell.classList.add('selected');
          }

          cell.onclick = (e) => {
            e.stopPropagation();
            onDateSelected(dateKey, day, booking);
          };
        } else {
          // Tanggal tersedia penuh
          cell.className = 'cal-day-cell available';
          if (selectedBookingDate === dateKey) {
            cell.classList.add('selected');
          }

          cell.onclick = (e) => {
            e.stopPropagation();
            onDateSelected(dateKey, day, null);
          };
        }

        grid.appendChild(cell);
      }

      // Next month padding days
      const totalCells = firstDay + daysInMonth;
      const nextMonthPadding = (totalCells % 7 === 0) ? 0 : 7 - (totalCells % 7);
      for (let n = 1; n <= nextMonthPadding; n++) {
        const cell = document.createElement('div');
        cell.className = 'cal-day-cell muted';
        cell.textContent = n;
        grid.appendChild(cell);
      }
    }

    async function onDateSelected(dateKey, day, booking) {
      selectedBookingDate = dateKey;
      const baseDate = new Date(dateKey + 'T00:00:00');
      const dAmbil = new Date(baseDate); dAmbil.setDate(dAmbil.getDate() - 1);
      const dKembali = new Date(baseDate); dKembali.setDate(dKembali.getDate() + 1);

      const toYmd = dt => {
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
      };

      const dAmbilStr = toYmd(dAmbil);
      const dKembaliStr = toYmd(dKembali);

      const formattedDate = `${day} ${MONTH_NAMES_ID[calActiveMonth]} ${calActiveYear} (Pakai 1 Hari)`;

      // Update date input display di Keranjang Sewa
      const input = document.getElementById('bookingDateInput');
      if (input) input.value = formattedDate;

      // Update Info Card
      const titleEl = document.getElementById('calInfoTitle');
      const subEl = document.getElementById('calInfoSub');
      const badgeEl = document.getElementById('calInfoBadge');

      const warning = document.getElementById('calBookedWarning');
      const warningTxt = document.getElementById('calBookedWarningText');

      if (booking) {
        if (titleEl) titleEl.textContent = `${day} ${MONTH_SHORT_ID[calActiveMonth]} • Tanggal Dipilih`;
        if (subEl) subEl.textContent = `Ada booking: ${booking.customer} (${booking.produk}). Unit lain & busana berbeda tetap dapat Anda booking!`;
        if (badgeEl) {
          badgeEl.textContent = 'Bisa Booking';
          badgeEl.style.background = '#dcfce7';
          badgeEl.style.color = '#15803d';
        }

        if (warning && warningTxt) {
          warning.style.background = '#ecfdf5';
          warning.style.border = '1px solid #a7f3d0';
          warning.style.color = '#065f46';
          warningTxt.textContent = `Tanggal ${day} ${MONTH_NAMES_ID[calActiveMonth]} dipilih. Unit yang bebas dan busana berbeda tetap dapat dibooking!`;
          warning.style.display = 'flex';
        }
      } else {
        if (titleEl) titleEl.textContent = `${day} ${MONTH_SHORT_ID[calActiveMonth]} • Hari Pakai (1 Hari)`;
        if (subEl) subEl.textContent = `Ambil: ${dAmbil.getDate()} ${MONTH_SHORT_ID[dAmbil.getMonth()]} • Kembali: ${dKembali.getDate()} ${MONTH_SHORT_ID[dKembali.getMonth()]}`;
        if (badgeEl) {
          badgeEl.textContent = 'Tersedia Penuh';
          badgeEl.style.background = '#dcfce7';
          badgeEl.style.color = '#15803d';
        }
        if (warning) warning.style.display = 'none';
      }

      renderCalendarDays();

      // Refresh ketersediaan unit katalog produk secara real-time berdasarkan tanggal sewa
      await fetchKasirProductsForDate(dAmbilStr, dKembaliStr, dateKey);

      // Tutup kalender dengan transisi halus
      setTimeout(() => {
        closeKasirCalendar();
      }, 350);
    }

    async function fetchKasirProductsForDate(tglAmbil, tglKembali, tglPakai) {
      try {
        const res = await SanggaraAPI.getKasirProduk({
          tgl_ambil: tglAmbil,
          tgl_kembali: tglKembali,
          tgl_pakai: tglPakai
        });
        if (res && res.status === 'success' && res.data) {
          productsData = mapApiProducts(res.data);

          categoriesData = buildDynamicCategories(rawApiCategories, productsData);
          renderCategoryPills(categoriesData, productsData.length);
          renderCatalogGrid(productsData);
          applyCatalogFilter();

          // Update unit pilihan di keranjang jika ada unit yang berubah ketersediaannya
          if (cart.length > 0) {
            renderCart();
          }
        }
      } catch (err) {
        console.warn('Gagal refresh ketersediaan produk per tanggal:', err);
      }
    }

    function updateDefaultInfoCard() {
      const titleEl = document.getElementById('calInfoTitle');
      const subEl = document.getElementById('calInfoSub');
      const badgeEl = document.getElementById('calInfoBadge');

      const sortedKeys = Object.keys(cachedBookedDates).sort();
      if (sortedKeys.length > 0) {
        const first = cachedBookedDates[sortedKeys[0]];
        if (titleEl) titleEl.textContent = first.info_title;
        if (subEl) subEl.textContent = first.info_sub;
        if (badgeEl) badgeEl.textContent = first.badge;
      } else {
        if (titleEl) titleEl.textContent = `${MONTH_NAMES_ID[calActiveMonth]} ${calActiveYear}`;
        if (subEl) subEl.textContent = `Semua tanggal tersedia untuk disewa`;
        if (badgeEl) badgeEl.textContent = 'Tersedia';
      }
    }

    function prevCalMonth() {
      calActiveMonth--;
      if (calActiveMonth < 0) {
        calActiveMonth = 11;
        calActiveYear--;
      }
      loadAndRenderCalendar();
    }

    function nextCalMonth() {
      calActiveMonth++;
      if (calActiveMonth > 11) {
        calActiveMonth = 0;
        calActiveYear++;
      }
      loadAndRenderCalendar();
    }

    function goToTodayCal() {
      calActiveYear = 2026;
      calActiveMonth = 11;
      loadAndRenderCalendar();
    }

    function onCalSelectChange() {
      calActiveMonth = parseInt(document.getElementById('calMonthSelect').value, 10);
      calActiveYear = parseInt(document.getElementById('calYearSelect').value, 10);
      loadAndRenderCalendar();
    }

    async function initKasirPage() {
      // 1. Muat katalog produk & pelanggan asli dari database jika backend aktif
      await loadKasirRealCatalog();

      // 2. Inisialisasi tampilan awal keranjang kosong
      renderCart();

      // 3. Preload data kalender booking
      loadAndRenderCalendar();

      // 4. Preload data wilayah 17 Kecamatan Purwakarta dari API Ogan Lopian
      loadOganDistricts();
    }

    if (document.readyState === 'loading') {
      window.addEventListener('DOMContentLoaded', initKasirPage);
    } else {
      initKasirPage();
    }
  </script>
</body>
</html>
