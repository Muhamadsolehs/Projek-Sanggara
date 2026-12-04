<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Kelola Unit Barang - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/kelola-kategori.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
  <style>
    .stat-cards-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 16px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.02);
      transition: all 0.2s;
    }
    .stat-card:hover {
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      border-color: #cbd5e1;
    }
    .stat-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .stat-val {
      font-size: 22px;
      font-weight: 700;
      color: #0f172a;
      line-height: 1.2;
    }
    .stat-lbl {
      font-size: 12px;
      color: #64748b;
      font-weight: 500;
    }
    .filter-bar-row {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 20px;
    }
    .filter-group {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
      flex: 1;
    }
    .unit-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 20px;
      font-size: 11.5px;
      font-weight: 600;
    }
    .badge-tersedia { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .badge-disewa { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
    .badge-dibooking { background: #f5f3ff; color: #7c3aed; border: 1px solid #ddd6fe; }
    .badge-perawatan { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .badge-rusak { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .badge-hilang { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    
    .kondisi-badge {
      display: inline-flex;
      align-items: center;
      padding: 2px 8px;
      border-radius: 6px;
      font-size: 11px;
      font-weight: 600;
    }
    .kondisi-baik { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
    .kondisi-rusak { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .kondisi-hilang { background: #f8fafc; color: #64748b; border: 1px solid #e2e8f0; }

    .form-control {
      width: 100%;
      box-sizing: border-box;
      padding: 9px 12px;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      font-size: 13.5px;
      color: #1e293b;
      outline: none;
      background: #ffffff;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus {
      border-color: #059669;
      box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15);
    }
    .form-label {
      display: block;
      margin-bottom: 6px;
      font-size: 12.5px;
      color: #334155;
    }

    .unit-code-pill {
      font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
      font-size: 12px;
      font-weight: 700;
      color: #0f172a;
      background: #f1f5f9;
      padding: 2px 8px;
      border-radius: 6px;
      border: 1px solid #e2e8f0;
      letter-spacing: 0.5px;
    }
    .unit-table th {
      background: #f8fafc;
      color: #475569;
      font-size: 12px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      padding: 12px 14px;
      border-bottom: 2px solid #e2e8f0;
    }
    .unit-table td {
      padding: 12px 14px;
      font-size: 13px;
      border-bottom: 1px solid #f1f5f9;
      vertical-align: middle;
    }
    .unit-table tr:hover td {
      background: #fbfdff;
    }
  </style>
</head>
<body>
  <div class="app-container">
    <!-- Sidebar -->
    <aside class="app-sidebar">
      <div class="sidebar-header">
        <a href="{{ url(auth()->user()?->role === 'kasir' ? '/kasir' : '/dashboard') }}" class="brand-logo">sanggara<span>.</span></a>
        <button class="btn-sidebar-toggle" onclick="toggleSidebar()" aria-label="Toggle Menu">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>

      <nav class="sidebar-nav">
        @if(in_array(auth()->user()?->role, ['admin', 'pemilik'], true))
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
        @endif

        <!-- Menu Kelola Unit -->
        <a href="{{ url('/kelola-unit') }}" class="nav-item active">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg></span>
          <span class="nav-label">Kelola Unit</span>
        </a>

        <a href="{{ url('/kelola-pelanggan') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
          <span class="nav-label">Kelola Pelanggan</span>
        </a>

        @if(in_array(auth()->user()?->role, ['admin', 'pemilik'], true))
        <a href="{{ url('/kelola-kategori') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg></span>
          <span class="nav-label">Kelola Kategori</span>
        </a>
        @endif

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
          
          @include('partials.user-profile')
        </div>
      </header>

      <main class="content-body">
        <!-- Summary Stat Cards -->
        <div class="stat-cards-grid">
          <div class="stat-card">
            <div class="stat-icon" style="background: #e0f2fe; color: #0284c7;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg>
            </div>
            <div>
              <div class="stat-val" id="statTotalUnit">0</div>
              <div class="stat-lbl">Total Unit Fisik</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #dcfce7; color: #16a34a;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
            </div>
            <div>
              <div class="stat-val" id="statTersedia" style="color: #16a34a;">0</div>
              <div class="stat-lbl">Unit Tersedia (Siap)</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #dbeafe; color: #2563eb;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            </div>
            <div>
              <div class="stat-val" id="statDisewa" style="color: #2563eb;">0</div>
              <div class="stat-lbl">Sedang Disewa</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #fef3c7; color: #d97706;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"></path></svg>
            </div>
            <div>
              <div class="stat-val" id="statPerawatan" style="color: #d97706;">0</div>
              <div class="stat-lbl">Perawatan / Cuci</div>
            </div>
          </div>
          <div class="stat-card">
            <div class="stat-icon" style="background: #fee2e2; color: #dc2626;">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"></circle><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
            </div>
            <div>
              <div class="stat-val" id="statRusak" style="color: #dc2626;">0</div>
              <div class="stat-lbl">Rusak / Hilang</div>
            </div>
          </div>
        </div>

        <div class="card" style="min-height: calc(100vh - 340px); margin-bottom: 24px;">
          <!-- Top Row -->
          <div class="page-title-row">
            <div>
              <h2 class="card-title" style="font-size: 22px; margin-bottom: 4px;">Kelola Unit Barang</h2>
              <p style="font-size: 13px; color: #64748b; margin: 0;">Kontrol nomor unit fisik (Unit 1, 2, 3...), kondisi, spesifikasi ukuran, dan status sewa per busana.</p>
            </div>
            <button class="btn btn-primary" onclick="openTambahUnitModal()" style="display: flex; align-items: center; gap: 8px;">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>Tambah Unit Baru</span>
            </button>
          </div>

          <!-- Filters Row -->
          <div class="filter-bar-row">
            <div class="filter-group">
              <!-- Search Input -->
              <div style="position: relative; min-width: 240px;">
                <input type="text" id="unitSearchInput" class="form-control" placeholder="Cari kode unit, pakaian, ukuran..." style="padding-left: 36px;" oninput="debounceFilter()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%);"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              </div>

              <!-- Filter Produk -->
              <select id="filterProdukSelect" class="form-control" style="min-width: 180px;" onchange="loadUnits()">
                <option value="">Semua Busana / Produk</option>
              </select>

              <!-- Filter Status -->
              <select id="filterStatusSelect" class="form-control" style="min-width: 140px;" onchange="loadUnits()">
                <option value="all">Semua Status</option>
                <option value="tersedia">Tersedia (Siap)</option>
                <option value="disewa">Sedang Disewa</option>
                <option value="dibooking">Dibooking</option>
                <option value="perawatan">Perawatan / Cuci</option>
                <option value="rusak">Rusak</option>
                <option value="hilang">Hilang</option>
              </select>

              <!-- Filter Kondisi -->
              <select id="filterKondisiSelect" class="form-control" style="min-width: 130px;" onchange="loadUnits()">
                <option value="all">Semua Kondisi</option>
                <option value="Baik">Kondisi Baik</option>
                <option value="Rusak">Kondisi Rusak</option>
                <option value="Hilang">Kondisi Hilang</option>
              </select>
            </div>

            <button class="btn btn-secondary" onclick="resetFilters()" title="Reset Filter" style="padding: 8px 12px;">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"></path><path d="M3 3v5h5"></path></svg>
            </button>
          </div>

          <!-- Table Container -->
          <div class="table-container" style="overflow-x: auto;">
            <table class="kategori-table unit-table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr>
                  <th style="width: 50px; text-align: center;">NO</th>
                  <th style="width: 140px;">KODE UNIT</th>
                  <th style="min-width: 200px;">PRODUK / KOLEKSI</th>
                  <th style="width: 110px;">UNIT</th>
                  <th style="min-width: 220px;">SPESIFIKASI FISIK</th>
                  <th style="width: 100px; text-align: center;">KONDISI</th>
                  <th style="width: 120px; text-align: center;">STATUS</th>
                  <th style="width: 110px; text-align: center;">AKSI</th>
                </tr>
              </thead>
              <tbody id="unitTableBody">
                <tr>
                  <td colspan="8" style="text-align: center; padding: 40px; color: #94a3b8;">
                    Memuat data unit fisik barang...
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </main>

      <footer class="app-footer">
        <p>&copy; 2026 <strong>Sanggar Bunda Febri (SBF)</strong> &bull; Sanggara Management System</p>
        <p>Powered by <span>Pratama Solusi Teknologi</span></p>
      </footer>
    </div>
  </div>

  <!-- ==================== MODAL TAMBAH UNIT ==================== -->
  <div class="modal-overlay" id="modalTambahUnit">
    <div class="modal-card-box" style="max-width: 520px;">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Tambah Unit Baru</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('modalTambahUnit')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formTambahUnit" onsubmit="handleTambahUnit(event)">
        <div class="modal-card-body" style="display: flex; flex-direction: column; gap: 14px;">
          <div>
            <label class="form-label" style="font-weight: 600;">Pilih Produk / Busana <span style="color:#ef4444;">*</span></label>
            <select id="tambahIdProduk" class="form-control" required onchange="handleSelectProdukChange()">
              <option value="">-- Pilih Busana --</option>
            </select>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
              <label class="form-label" style="font-weight: 600;">Nomor Unit</label>
              <input type="number" id="tambahNomorUnit" class="form-control" placeholder="Otomatis (Next)" min="1">
              <small style="color: #64748b; font-size: 11px;">Biarkan kosong untuk urutan berikutnya</small>
            </div>
            <div>
              <label class="form-label" style="font-weight: 600;">Nama Unit</label>
              <input type="text" id="tambahNamaUnit" class="form-control" placeholder="Contoh: Unit 4">
            </div>
          </div>

          <div>
            <label class="form-label" style="font-weight: 600;">Detail Spesifikasi Fisik</label>
            <textarea id="tambahSpesifikasi" class="form-control" rows="2" placeholder="Contoh: Ukuran M - Warna Biru Muda, Payet Rapi, Bros Emas"></textarea>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
              <label class="form-label" style="font-weight: 600;">Kondisi Fisik</label>
              <select id="tambahKondisi" class="form-control">
                <option value="Baik" selected>Baik</option>
                <option value="Rusak">Rusak</option>
                <option value="Hilang">Hilang</option>
              </select>
            </div>
            <div>
              <label class="form-label" style="font-weight: 600;">Status Ketersediaan</label>
              <select id="tambahStatus" class="form-control">
                <option value="tersedia" selected>Tersedia (Siap Sewa)</option>
                <option value="perawatan">Perawatan / Cuci</option>
                <option value="rusak">Rusak</option>
                <option value="hilang">Hilang</option>
              </select>
            </div>
          </div>
        </div>
        <div class="modal-card-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn btn-secondary" onclick="closeModal('modalTambahUnit')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitTambahUnit" style="background:#059669; border-color:#059669;">Simpan Unit</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ==================== MODAL EDIT UNIT ==================== -->
  <div class="modal-overlay" id="modalEditUnit">
    <div class="modal-card-box" style="max-width: 520px;">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Unit Barang</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('modalEditUnit')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditUnit" onsubmit="handleEditUnit(event)">
        <input type="hidden" id="editUnitId">
        <div class="modal-card-body" style="display: flex; flex-direction: column; gap: 14px;">
          <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px;">
            <div style="font-size: 11px; text-transform: uppercase; color: #64748b; font-weight: 600;">Busana Induk</div>
            <div id="editProdukNama" style="font-size: 14px; font-weight: 700; color: #0f172a; margin-top: 2px;">-</div>
            <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px;">
              <span id="editKodeUnit" class="unit-code-pill">-</span>
              <span id="editProdukKategori" style="font-size: 12px; color: #64748b;">-</span>
            </div>
          </div>

          <div>
            <label class="form-label" style="font-weight: 600;">Nama Unit</label>
            <input type="text" id="editNamaUnit" class="form-control" required placeholder="Contoh: Unit 1">
          </div>

          <div>
            <label class="form-label" style="font-weight: 600;">Detail Spesifikasi Fisik</label>
            <textarea id="editSpesifikasi" class="form-control" rows="2" placeholder="Detail ukuran, kelengkapan, dll"></textarea>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
            <div>
              <label class="form-label" style="font-weight: 600;">Kondisi Fisik</label>
              <select id="editKondisi" class="form-control" onchange="handleEditKondisiChange()">
                <option value="Baik">Baik</option>
                <option value="Rusak">Rusak</option>
                <option value="Hilang">Hilang</option>
              </select>
            </div>
            <div>
              <label class="form-label" style="font-weight: 600;">Status Ketersediaan</label>
              <select id="editStatus" class="form-control">
                <option value="tersedia">Tersedia (Siap Sewa)</option>
                <option value="disewa">Sedang Disewa</option>
                <option value="dibooking">Dibooking</option>
                <option value="perawatan">Perawatan / Cuci</option>
                <option value="rusak">Rusak</option>
                <option value="hilang">Hilang</option>
              </select>
            </div>
          </div>
          <div style="font-size: 11.5px; color: #64748b; line-height: 1.4;">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.2" style="vertical-align: -2px; margin-right: 4px;"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
            Setiap perubahan status unit akan otomatis mengupdate ketersediaan stok siap sewa pada katalog kasir.
          </div>
        </div>
        <div class="modal-card-footer" style="display: flex; justify-content: flex-end; gap: 10px;">
          <button type="button" class="btn btn-secondary" onclick="closeModal('modalEditUnit')">Batal</button>
          <button type="submit" class="btn btn-primary" id="btnSubmitEditUnit" style="background:#059669; border-color:#059669;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    const api = window.SanggaraAPI || SanggaraAPI;
    let allUnitsData = [];
    let allProdukList = [];
    let searchTimeout = null;

    document.addEventListener('DOMContentLoaded', async () => {
      await loadProdukOptions();
      await loadUnits();
    });

    function openModal(modalId) {
      const m = document.getElementById(modalId);
      if (m) m.classList.add('active');
    }

    function closeModal(modalId) {
      const m = document.getElementById(modalId);
      if (m) m.classList.remove('active');
    }

    async function loadProdukOptions() {
      try {
        const res = await api.getProduk();
        if (res && res.data) {
          allProdukList = res.data;
          const selectFilter = document.getElementById('filterProdukSelect');
          const selectTambah = document.getElementById('tambahIdProduk');
          
          allProdukList.forEach(p => {
            const opt1 = document.createElement('option');
            opt1.value = p.id_produk;
            opt1.textContent = `${p.nama_produk} (${p.kode_produk})`;
            selectFilter.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = p.id_produk;
            opt2.textContent = `${p.nama_produk} (${p.kode_produk})`;
            selectTambah.appendChild(opt2);
          });
        }
      } catch (e) {
        console.error('Gagal memuat opsi produk:', e);
      }
    }

    async function loadUnits() {
      const tableBody = document.getElementById('unitTableBody');
      const idProduk = document.getElementById('filterProdukSelect').value;
      const status = document.getElementById('filterStatusSelect').value;
      const kondisi = document.getElementById('filterKondisiSelect').value;
      const search = document.getElementById('unitSearchInput').value.trim();

      const params = {};
      if (idProduk) params.id_produk = idProduk;
      if (status && status !== 'all') params.status = status;
      if (kondisi && kondisi !== 'all') params.kondisi = kondisi;
      if (search) params.search = search;

      try {
        const res = await api.getAllUnits(params);
        if (res && res.data) {
          allUnitsData = res.data;
          renderUnitsTable(allUnitsData);
          updateSummaryStats(allUnitsData);
        } else {
          tableBody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:30px; color:#94a3b8;">Tidak ada data unit yang sesuai filter.</td></tr>`;
        }
      } catch (err) {
        console.error(err);
        tableBody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:30px; color:#ef4444;">Gagal memuat unit: ${escapeHtml(err.message)}</td></tr>`;
      }
    }

    function handleHapusUnitById(idUnit) {
      const u = allUnitsData.find(item => Number(item.id_unit) === Number(idUnit));
      const prodName = u && u.produk ? u.produk.nama_produk : '';
      handleHapusUnit(idUnit, u ? u.kode_unit : `#${idUnit}`, prodName);
    }

    function renderUnitsTable(units) {
      const tableBody = document.getElementById('unitTableBody');
      if (!units || units.length === 0) {
        tableBody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding:30px; color:#94a3b8;">Tidak ada unit ditemukan.</td></tr>`;
        return;
      }

      let html = '';
      units.forEach((u, index) => {
        const prod = u.produk || {};
        const kat = prod.kategori || {};
        const safeStatusKey = String(u.status || 'tersedia').toLowerCase().replace(/[^a-z0-9_-]/g, '');
        const safeKondisiKey = String(u.kondisi || 'baik').toLowerCase().replace(/[^a-z0-9_-]/g, '');
        const statusClass = `badge-${safeStatusKey}`;
        const kondisiClass = `kondisi-${safeKondisiKey}`;

        let statusLabel = u.status;
        if (u.status === 'tersedia') statusLabel = 'Tersedia (Siap)';
        else if (u.status === 'disewa') statusLabel = 'Sedang Disewa';
        else if (u.status === 'dibooking') statusLabel = 'Dibooking';
        else if (u.status === 'perawatan') statusLabel = 'Perawatan / Cuci';
        else if (u.status === 'rusak') statusLabel = 'Rusak';
        else if (u.status === 'hilang') statusLabel = 'Hilang';

        html += `
          <tr>
            <td style="text-align: center; color: #64748b; font-weight: 500;">${index + 1}</td>
            <td>
              <span class="unit-code-pill">${escapeHtml(u.kode_unit)}</span>
            </td>
            <td>
              <div style="font-weight: 600; color: #0f172a;">${escapeHtml(prod.nama_produk || '-')}</div>
              <div style="font-size: 11.5px; color: #64748b;">${escapeHtml(kat.nama_kategori || 'Umum')} &bull; ${escapeHtml(prod.kualitas || 'Standar')}</div>
            </td>
            <td>
              <span style="font-weight: 600; color: #1e293b;">${escapeHtml(u.nama_unit || `Unit ${u.nomor_unit}`)}</span>
              <div style="font-size: 11px; color: #94a3b8;">No. ${Number(u.nomor_unit || 0)}</div>
            </td>
            <td>
              <div style="color: #334155; font-size: 12.5px;">${u.detail_spesifikasi ? escapeHtml(u.detail_spesifikasi) : '<span style="color:#cbd5e1;">-</span>'}</div>
            </td>
            <td style="text-align: center;">
              <span class="kondisi-badge ${kondisiClass}">${escapeHtml(u.kondisi || 'Baik')}</span>
            </td>
            <td style="text-align: center;">
              <span class="unit-badge ${statusClass}">
                <span style="width: 6px; height: 6px; border-radius: 50%; background: currentColor;"></span>
                <span>${escapeHtml(statusLabel)}</span>
              </span>
            </td>
            <td style="text-align: center;">
              <div class="table-action-btns">
                <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditUnitModal(${Number(u.id_unit)})" title="Edit Unit" aria-label="Edit">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                </button>
                <button type="button" class="btn-action-icon btn-action-delete" onclick="handleHapusUnitById(${Number(u.id_unit)})" title="Hapus Unit" aria-label="Hapus">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path></svg>
                </button>
              </div>
            </td>
          </tr>
        `;
      });
      tableBody.innerHTML = html;
    }

    function updateSummaryStats(units) {
      document.getElementById('statTotalUnit').textContent = units.length;
      document.getElementById('statTersedia').textContent = units.filter(u => u.status === 'tersedia').length;
      document.getElementById('statDisewa').textContent = units.filter(u => u.status === 'disewa' || u.status === 'dibooking').length;
      document.getElementById('statPerawatan').textContent = units.filter(u => u.status === 'perawatan').length;
      document.getElementById('statRusak').textContent = units.filter(u => u.status === 'rusak' || u.status === 'hilang').length;
    }

    function debounceFilter() {
      clearTimeout(searchTimeout);
      searchTimeout = setTimeout(() => {
        loadUnits();
      }, 300);
    }

    function resetFilters() {
      document.getElementById('unitSearchInput').value = '';
      document.getElementById('filterProdukSelect').value = '';
      document.getElementById('filterStatusSelect').value = 'all';
      document.getElementById('filterKondisiSelect').value = 'all';
      loadUnits();
    }

    function openTambahUnitModal() {
      document.getElementById('formTambahUnit').reset();
      const currentSelectedProduk = document.getElementById('filterProdukSelect').value;
      if (currentSelectedProduk) {
        document.getElementById('tambahIdProduk').value = currentSelectedProduk;
        handleSelectProdukChange();
      }
      openModal('modalTambahUnit');
    }

    function handleSelectProdukChange() {
      const prodId = document.getElementById('tambahIdProduk').value;
      if (!prodId) return;

      const existingUnitsForProd = allUnitsData.filter(u => u.id_produk == prodId);
      const nextNomor = existingUnitsForProd.length > 0 
        ? Math.max(...existingUnitsForProd.map(u => u.nomor_unit || 0)) + 1 
        : 1;

      document.getElementById('tambahNomorUnit').value = nextNomor;
      document.getElementById('tambahNamaUnit').value = `Unit ${nextNomor}`;
    }

    async function handleTambahUnit(event) {
      event.preventDefault();
      const idProduk = document.getElementById('tambahIdProduk').value;
      if (!idProduk) {
        alert('Silakan pilih produk terlebih dahulu!');
        return;
      }

      const btn = document.getElementById('btnSubmitTambahUnit');
      btn.disabled = true;
      btn.textContent = 'Menyimpan...';

      const payload = {
        nomor_unit: document.getElementById('tambahNomorUnit').value ? parseInt(document.getElementById('tambahNomorUnit').value) : null,
        nama_unit: document.getElementById('tambahNamaUnit').value.trim() || undefined,
        detail_spesifikasi: document.getElementById('tambahSpesifikasi').value.trim() || undefined,
        kondisi: document.getElementById('tambahKondisi').value,
        status: document.getElementById('tambahStatus').value,
      };

      try {
        await api.tambahProdukUnit(idProduk, payload);
        closeModal('modalTambahUnit');
        alert('Unit baru berhasil ditambahkan dan stok produk telah disinkronkan!');
        await loadUnits();
      } catch (err) {
        alert('Gagal menambah unit: ' + err.message);
      } finally {
        btn.disabled = false;
        btn.textContent = 'Simpan Unit';
      }
    }

    function openEditUnitModal(idUnit) {
      const u = allUnitsData.find(item => item.id_unit === idUnit);
      if (!u) return;

      const prod = u.produk || {};
      const kat = prod.kategori || {};

      document.getElementById('editUnitId').value = u.id_unit;
      document.getElementById('editProdukNama').textContent = prod.nama_produk || '-';
      document.getElementById('editKodeUnit').textContent = u.kode_unit;
      document.getElementById('editProdukKategori').textContent = `${kat.nama_kategori || 'Umum'} (ID: ${prod.id_produk})`;

      document.getElementById('editNamaUnit').value = u.nama_unit || `Unit ${u.nomor_unit}`;
      document.getElementById('editSpesifikasi').value = u.detail_spesifikasi || '';
      document.getElementById('editKondisi').value = u.kondisi || 'Baik';
      document.getElementById('editStatus').value = u.status || 'tersedia';

      openModal('modalEditUnit');
    }

    function handleEditKondisiChange() {
      const k = document.getElementById('editKondisi').value;
      const statusSelect = document.getElementById('editStatus');
      if (k === 'Rusak') {
        statusSelect.value = 'rusak';
      } else if (k === 'Hilang') {
        statusSelect.value = 'hilang';
      } else if (k === 'Baik' && (statusSelect.value === 'rusak' || statusSelect.value === 'hilang')) {
        statusSelect.value = 'tersedia';
      }
    }

    async function handleEditUnit(event) {
      event.preventDefault();
      const unitId = document.getElementById('editUnitId').value;
      const btn = document.getElementById('btnSubmitEditUnit');

      btn.disabled = true;
      btn.textContent = 'Menyimpan...';

      const payload = {
        nama_unit: document.getElementById('editNamaUnit').value.trim(),
        detail_spesifikasi: document.getElementById('editSpesifikasi').value.trim(),
        kondisi: document.getElementById('editKondisi').value,
        status: document.getElementById('editStatus').value,
      };

      try {
        await api.updateProdukUnit(unitId, payload);
        closeModal('modalEditUnit');
        alert('Data unit berhasil diperbarui dan stok siap sewa telah disinkronkan!');
        await loadUnits();
      } catch (err) {
        alert('Gagal mengupdate unit: ' + err.message);
      } finally {
        btn.disabled = false;
        btn.textContent = 'Simpan Perubahan';
      }
    }

    async function handleHapusUnit(unitId, kodeUnit, namaProduk) {
      if (!confirm(`Apakah Anda yakin ingin menghapus unit [${kodeUnit}] untuk busana "${namaProduk}"?\n\nTindakan ini otomatis akan mengurangi total stok produk.`)) {
        return;
      }

      try {
        await api.deleteProdukUnit(unitId);
        alert(`Unit ${kodeUnit} berhasil dihapus.`);
        await loadUnits();
      } catch (err) {
        alert('Gagal menghapus unit: ' + err.message);
      }
    }
  </script>
</body>
</html>
