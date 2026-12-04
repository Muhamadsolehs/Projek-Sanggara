<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Pelanggan - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/kelola-pelanggan.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
  <script src="{{ asset('js/wa-verif.js') }}" defer></script>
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

        <a href="{{ url('/kelola-unit') }}" class="nav-item">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"></rect><line x1="3" y1="9" x2="21" y2="9"></line><line x1="9" y1="21" x2="9" y2="9"></line></svg></span>
          <span class="nav-label">Kelola Unit</span>
        </a>

        <a href="{{ url('/kelola-pelanggan') }}" class="nav-item active">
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
        <div class="card" style="min-height: calc(100vh - 240px); margin-bottom: 24px;">
          <!-- Top Row -->
          <div class="page-title-row">
            <div class="title-with-icons">
              <h2 class="card-title" style="font-size: 22px;">Data Pelanggan</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <a href="{{ url('/tambah-pelanggan') }}" class="btn btn-primary">Tambah</a>
          </div>

          <!-- Toolbar Search & Filter -->
          <div class="page-toolbar">
            <div class="search-input-wrapper" style="width: 320px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchPelangganInput" class="search-input" placeholder="Cari nama, kode, telp...">
            </div>

            <div class="select-filter-wrapper">
              <div class="filter-badge-btn">Filter</div>
              <select id="filterKecamatanSelect" class="filter-select">
                <option value="">Semua Kecamatan</option>
                <option value="Babakancikao">Kec. Babakancikao</option>
                <option value="Bojong">Kec. Bojong</option>
                <option value="Bungursari">Kec. Bungursari</option>
                <option value="Campaka">Kec. Campaka</option>
                <option value="Cibatu">Kec. Cibatu</option>
                <option value="Darangdan">Kec. Darangdan</option>
                <option value="Jatiluhur">Kec. Jatiluhur</option>
                <option value="Kiarapedes">Kec. Kiarapedes</option>
                <option value="Maniis">Kec. Maniis</option>
                <option value="Pasawahan">Kec. Pasawahan</option>
                <option value="Plered">Kec. Plered</option>
                <option value="Pondoksalam">Kec. Pondoksalam</option>
                <option value="Purwakarta">Kec. Purwakarta</option>
                <option value="Sukasari">Kec. Sukasari</option>
                <option value="Sukatani">Kec. Sukatani</option>
                <option value="Tegalwaru">Kec. Tegalwaru</option>
                <option value="Wanayasa">Kec. Wanayasa</option>
              </select>
            </div>
          </div>

          <!-- Table Header -->
          <div class="table-responsive">
            <table class="data-table pelanggan-table">
              <thead>
                <tr>
                  <th>NO</th>
                  <th>NAMA KONSUMEN</th>
                  <th>NOMOR TELEPON</th>
                  <th>ALAMAT LENGKAP</th>
                  <th>TOTAL ORDER</th>
                  <th style="text-align: center; width: 140px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="pelangganTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getPelanggan() -->
              </tbody>
            </table>
          </div>

          <!-- Empty State (Image 9) -->
          <div class="empty-state" id="pelangganEmptyState" style="display: none;">
            <div class="empty-state-icon">
              <svg class="empty-state-svg" viewBox="0 0 80 80" fill="none">
                <rect x="15" y="10" width="50" height="60" rx="12" fill="#E6FAF2" stroke="#80DCBA" stroke-width="2.5"/>
                <line x1="26" y1="26" x2="54" y2="26" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <line x1="26" y1="36" x2="54" y2="36" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <line x1="26" y1="46" x2="44" y2="46" stroke="#80DCBA" stroke-width="3" stroke-linecap="round"/>
                <circle cx="56" cy="56" r="14" fill="#00B87C" stroke="#fff" stroke-width="2.5"/>
                <path d="M52 52L60 60M60 52A4 4 0 1 1 52 60" stroke="#fff" stroke-width="2" stroke-linecap="round"/>
              </svg>
            </div>
            <h4 class="empty-state-title">Data tidak tersedia</h4>
            <p class="empty-state-desc">Belum ada data yang dapat ditampilkan di halaman ini</p>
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

  <script>
    let allPelanggan = [];

    async function loadPelangganData(params = {}) {
      const tbody = document.getElementById('pelangganTableBody');
      const emptyState = document.getElementById('pelangganEmptyState');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding: 24px; color: #888;">Memuat data pelanggan dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getPelanggan(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          allPelanggan = res.data;
          renderPelangganTable(allPelanggan);
        } else {
          tbody.innerHTML = '';
          if (emptyState) emptyState.style.display = 'flex';
        }
      } catch (e) {
        console.error('Gagal memuat pelanggan:', e);
        tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend berjalan.</td></tr>`;
      }
    }

    function renderPelangganTable(list) {
      const tbody = document.getElementById('pelangganTableBody');
      const emptyState = document.getElementById('pelangganEmptyState');
      if (!tbody) return;

      if (!list || list.length === 0) {
        tbody.innerHTML = '';
        if (emptyState) emptyState.style.display = 'flex';
        return;
      }

    function deletePelangganById(idPelanggan) {
      const p = allPelanggan.find(item => Number(item.id_pelanggan) === Number(idPelanggan));
      deletePelangganAction(idPelanggan, p ? p.nama_pelanggan : `#${idPelanggan}`);
    }

      if (emptyState) emptyState.style.display = 'none';
      tbody.innerHTML = list.map((p, idx) => `
        <tr>
          <td style="font-weight: 600; color: #666;">${idx + 1}</td>
          <td>
            <div style="font-weight: 600; color: #1e293b;">${escapeHtml(p.nama_pelanggan)}</div>
            <div style="font-size: 11.5px; color: #94a3b8;">${escapeHtml(p.kode_pelanggan)}</div>
          </td>
          <td style="font-size: 13px; color: #334155;">
            <div>${escapeHtml(p.no_telepon)}</div>
            <div style="margin-top: 3px; display: flex; gap: 4px; flex-wrap: wrap;">
              ${p.wa_verified
                ? '<span style="font-size: 10.5px; font-weight: 700; padding: 1px 6px; border-radius: 999px; background: #dcfce7; color: #15803d;">✓ WA Terverifikasi</span>'
                : '<span style="font-size: 10.5px; font-weight: 600; padding: 1px 6px; border-radius: 999px; background: #f4f4f5; color: #71717a;">Belum Verif WA</span>'}
              <span style="font-size: 10.5px; font-weight: 600; padding: 1px 6px; border-radius: 999px; ${p.wa_notif_enabled ? 'background:#ecfdf5; color:#047857;' : 'background:#fef2f2; color:#b91c1c;'}">
                ${p.wa_notif_enabled ? 'Notif WA Aktif' : 'Notif Nonaktif'}
              </span>
            </div>
          </td>
          <td style="font-size: 12.5px; color: #475569; max-width: 280px;">
            ${escapeHtml(p.alamat_lengkap)} <span style="color:#00b87c; font-weight:600;">(${escapeHtml(p.kecamatan || '-')})</span>
          </td>
          <td>
            <span class="badge badge-info" style="font-size: 12px; font-weight: 600;">
              ${Number(p.total_transaksi || 0)} Transaksi
            </span>
          </td>
          <td style="text-align: center;">
            <div class="table-action-btns">
              <!-- Tombol Lihat -->
              <button type="button" class="btn-action-icon btn-action-view" onclick="viewPelanggan(${Number(p.id_pelanggan)})" title="Lihat Detail Pelanggan" aria-label="Lihat">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
              <!-- Tombol Edit -->
              <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditPelangganModal(${Number(p.id_pelanggan)})" title="Edit Pelanggan" aria-label="Edit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              </button>
              <!-- Tombol Hapus -->
              <button type="button" class="btn-action-icon btn-action-delete" onclick="deletePelangganById(${Number(p.id_pelanggan)})" title="Hapus Pelanggan" aria-label="Hapus">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg>
              </button>
            </div>
          </td>
        </tr>
      `).join('');
    }

    // Modal Control Functions
    function closeModal(modalId) {
      const modal = document.getElementById(modalId);
      if (modal) modal.classList.remove('active');
    }

    // 1. LIHAT DETAIL PELANGGAN
    async function viewPelanggan(id) {
      try {
        const p = allPelanggan.find(item => item.id_pelanggan === id) || (await SanggaraAPI.getPelangganDetail(id)).data;
        if (!p) return;

        document.getElementById('detailNamaPelanggan').textContent = p.nama_pelanggan;
        document.getElementById('detailKodePelanggan').textContent = `Kode: ${p.kode_pelanggan}`;
        document.getElementById('detailTotalBadge').textContent = `${p.total_transaksi} Transaksi`;
        document.getElementById('detailNoTelepon').textContent = p.no_telepon;
        const statusWaEl = document.getElementById('detailStatusWa');
        if (statusWaEl) {
          const verifLabel = p.wa_verified ? '✓ Terverifikasi WA' : 'Belum Verifikasi OTP';
          const notifLabel = p.wa_notif_enabled ? 'Notif Aktif' : 'Notif Nonaktif';
          statusWaEl.textContent = `${verifLabel} • ${notifLabel}`;
          statusWaEl.style.color = p.wa_verified ? '#15803d' : '#64748b';
        }
        document.getElementById('detailKecamatan').textContent = p.kecamatan || '-';
        document.getElementById('detailKelurahan').textContent = p.kelurahan || '-';
        document.getElementById('detailAlamatLengkap').textContent = p.alamat_lengkap || '-';

        const btnEdit = document.getElementById('btnEditFromDetail');
        btnEdit.onclick = () => {
          closeModal('detailPelangganModal');
          openEditPelangganModal(id);
        };

        document.getElementById('detailPelangganModal').classList.add('active');
      } catch (e) {
        alert('Gagal mengambil rincian pelanggan: ' + e.message);
      }
    }

    // 2. BUKA MODAL EDIT PELANGGAN
    let oganDistrictsList = [];
    let editWaVerif = null;
    function ensureEditWaVerif() {
      if (!editWaVerif && window.SanggaraWaVerif) {
        editWaVerif = SanggaraWaVerif.create({
          containerId: 'editWaVerifBox',
          phoneInputId: 'editNoTelepon',
          nameInputId: 'editNamaPelanggan'
        });
      }
      return editWaVerif;
    }

    async function loadOganDistrictsForEdit() {
      const editKecSelect = document.getElementById('editKecamatan');
      const filterSelect = document.getElementById('filterKecamatanSelect');

      try {
        const res = await SanggaraAPI.getDistricts('3214');
        if (res.status === 'success' && res.data && res.data.length > 0) {
          oganDistrictsList = res.data;
          
          if (editKecSelect) {
            editKecSelect.innerHTML = res.data.map(d => `
              <option value="${escapeHtml(d.id)}" data-name="${escapeHtml(d.name)}">
                ${escapeHtml(d.label || ('Kecamatan ' + d.name))}
              </option>
            `).join('');
          }

          if (filterSelect) {
            const currentVal = filterSelect.value;
            filterSelect.innerHTML = '<option value="">Semua Kecamatan</option>' + res.data.map(d => `
              <option value="${escapeHtml(d.name)}" ${currentVal === d.name ? 'selected' : ''}>
                ${escapeHtml(d.name)}
              </option>
            `).join('');
          }
        }
      } catch (err) {
        console.warn('Gagal memuat kecamatan dari API Ogan:', err);
      }
    }

    async function onEditKecamatanChange() {
      const kecSelect = document.getElementById('editKecamatan');
      const districtId = kecSelect ? kecSelect.value : 3214100;
      await loadOganVillagesForEdit(districtId);
    }

    async function loadOganVillagesForEdit(districtId, preSelectedName = null) {
      const kelSelect = document.getElementById('editKelurahanDesa');
      if (!kelSelect) return;

      kelSelect.disabled = true;
      kelSelect.innerHTML = '<option value="" disabled selected>Memuat kelurahan/desa...</option>';

      try {
        const res = await SanggaraAPI.getVillages(districtId);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          kelSelect.innerHTML = res.data.map(v => {
            const isSelected = preSelectedName ? (String(v.name).toLowerCase() === preSelectedName.toLowerCase()) : false;
            return `<option value="${escapeHtml(v.name)}" ${isSelected ? 'selected' : ''}>${escapeHtml(v.label || v.name)}</option>`;
          }).join('');

          if (!preSelectedName && res.data[0]) {
            kelSelect.value = res.data[0].name;
          }
        } else {
          kelSelect.innerHTML = '<option value="Pusat Wilayah">Pusat Wilayah</option>';
        }
      } catch (err) {
        console.warn('Gagal memuat kelurahan dari API Ogan:', err);
        kelSelect.innerHTML = '<option value="Pusat Wilayah">Pusat Wilayah</option>';
      } finally {
        kelSelect.disabled = false;
      }
    }

    async function openEditPelangganModal(id) {
      try {
        const p = allPelanggan.find(item => item.id_pelanggan === id) || (await SanggaraAPI.getPelangganDetail(id)).data;
        if (!p) return;

        document.getElementById('editPelangganId').value = p.id_pelanggan;
        document.getElementById('editKodePelanggan').value = p.kode_pelanggan;
        document.getElementById('editNamaPelanggan').value = p.nama_pelanggan;
        document.getElementById('editNoTelepon').value = p.no_telepon;
        
        if (oganDistrictsList.length === 0) {
          await loadOganDistrictsForEdit();
        }

        const kecSelect = document.getElementById('editKecamatan');
        const rawKec = p.kecamatan ? p.kecamatan.replace(/^Kec\.\s*/i, '').replace(/^Kecamatan\s*/i, '').trim().toLowerCase() : 'purwakarta';
        
        let districtId = 3214100;
        if (kecSelect && kecSelect.options.length > 0) {
          for (let i = 0; i < kecSelect.options.length; i++) {
            const opt = kecSelect.options[i];
            const optName = (opt.dataset.name || opt.text).toLowerCase();
            if (optName.includes(rawKec) || rawKec.includes(optName)) {
              kecSelect.selectedIndex = i;
              districtId = opt.value;
              break;
            }
          }
        }

        await loadOganVillagesForEdit(districtId, p.kelurahan);
        document.getElementById('editAlamatLengkap').value = p.alamat_lengkap || '';

        const ew = ensureEditWaVerif();
        if (ew) ew.reset(p);

        document.getElementById('editPelangganModal').classList.add('active');
      } catch (e) {
        alert('Gagal memuat formulir edit: ' + e.message);
      }
    }

    // 3. SUBMIT EDIT PELANGGAN
    async function submitEditPelanggan(e) {
      e.preventDefault();
      const id = document.getElementById('editPelangganId').value;
      const btn = document.getElementById('btnSubmitEditPelanggan');
      const originalText = btn.textContent;
      btn.textContent = 'Menyimpan...';
      btn.disabled = true;

      const kecOpt = document.getElementById('editKecamatan').options[document.getElementById('editKecamatan').selectedIndex];
      const kecName = kecOpt ? (kecOpt.dataset.name || kecOpt.text.replace(/^Kecamatan\s*/i, '').replace(/^Kec\.\s*/i, '')) : 'Purwakarta';
      const kelName = document.getElementById('editKelurahanDesa').value;

      const ew = ensureEditWaVerif();
      const payload = {
        nama_pelanggan: document.getElementById('editNamaPelanggan').value,
        no_telepon: document.getElementById('editNoTelepon').value,
        nama_kecamatan: 'Kec. ' + kecName,
        kelurahan_desa: kelName,
        alamat_lengkap: document.getElementById('editAlamatLengkap').value,
        wa_notif_enabled: ew ? ew.isNotifEnabled() : true
      };

      try {
        const res = await SanggaraAPI.updatePelanggan(id, payload);
        if (res.status === 'success') {
          closeModal('editPelangganModal');
          loadPelangganData();
        } else {
          alert('Gagal memperbarui: ' + (res.message || 'Terjadi kesalahan'));
        }
      } catch (err) {
        alert('Error: ' + err.message);
      } finally {
        btn.textContent = originalText;
        btn.disabled = false;
      }
    }

    // 4. HAPUS PELANGGAN
    async function deletePelangganAction(id, namaPelanggan) {
      const confirmDelete = await SanggaraModal.confirm(`Apakah Anda yakin ingin menghapus pelanggan "${namaPelanggan}" dari database?`, {
        title: 'Hapus Pelanggan',
        type: 'danger',
        confirmText: 'Ya, Hapus'
      });
      if (!confirmDelete) return;

      try {
        const res = await SanggaraAPI.deletePelanggan(id);
        if (res.status === 'success') {
          SanggaraModal.toast('Data pelanggan berhasil dihapus', 'success');
          loadPelangganData();
        } else {
          SanggaraModal.alert('Gagal menghapus: ' + (res.message || 'Terjadi kesalahan'), { type: 'danger' });
        }
      } catch (err) {
        SanggaraModal.alert('Gagal menghapus pelanggan: ' + err.message, { type: 'danger' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadPelangganData();
      loadOganDistrictsForEdit();

      const searchInput = document.getElementById('searchPelangganInput');
      if (searchInput) {
        let timeout = null;
        searchInput.addEventListener('input', (e) => {
          clearTimeout(timeout);
          timeout = setTimeout(() => {
            loadPelangganData({ q: e.target.value });
          }, 300);
        });
      }

      const filterKecamatan = document.getElementById('filterKecamatanSelect');
      if (filterKecamatan) {
        filterKecamatan.addEventListener('change', (e) => {
          loadPelangganData({ q: e.target.value });
        });
      }

      // Tutup modal jika klik overlay
      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) {
            overlay.classList.remove('active');
          }
        });
      });
    });
  </script>

  <!-- Modal 1: Detail Pelanggan -->
  <div class="modal-overlay" id="detailPelangganModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Pelanggan</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailPelangganModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start;">
          <div>
            <span class="badge badge-info" id="detailTotalBadge" style="font-size: 11.5px; margin-bottom: 6px; display: inline-block;">0 Transaksi</span>
            <h4 id="detailNamaPelanggan" style="font-size: 18px; font-weight: 800; color: #1e293b; margin: 2px 0;">Nama Konsumen</h4>
            <span id="detailKodePelanggan" style="font-size: 12.5px; color: #64748b; font-weight: 500;">Kode: -</span>
          </div>
          <div style="width: 48px; height: 48px; border-radius: 50%; background: #e6faf2; color: #00b87c; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 18px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">Nomor Telepon / WhatsApp</span>
          <span class="detail-value" id="detailNoTelepon" style="color: #00b87c;">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Status WhatsApp &amp; Notif</span>
          <span class="detail-value" id="detailStatusWa" style="font-weight: 600;">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Kecamatan</span>
          <span class="detail-value" id="detailKecamatan">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Kelurahan / Desa</span>
          <span class="detail-value" id="detailKelurahan">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Alamat Lengkap</span>
          <span class="detail-value" id="detailAlamatLengkap" style="max-width: 280px; word-break: break-word;">-</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-outline-primary" onclick="closeModal('detailPelangganModal')" style="padding: 8px 18px; font-size: 13px;">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetail" style="padding: 8px 20px; font-size: 13px; background-color: #059669; border-color: #059669;">Edit Data</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Edit Data Pelanggan -->
  <div class="modal-overlay" id="editPelangganModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Pelanggan</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editPelangganModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditPelanggan" onsubmit="submitEditPelanggan(event)">
        <div class="modal-card-body">
          <input type="hidden" id="editPelangganId">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kode Pelanggan</label>
            <input type="text" id="editKodePelanggan" class="search-input" style="width: 100%; background: #f8fafc; font-weight: 700; color: #64748b;" readonly>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nama Konsumen</label>
              <input type="text" id="editNamaPelanggan" class="search-input" style="width: 100%;" required>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nomor Telepon</label>
              <input type="text" id="editNoTelepon" class="search-input" style="width: 100%;" required>
            </div>
          </div>

          <div id="editWaVerifBox" style="margin-bottom: 14px;"></div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kecamatan (API Ogan)</label>
              <select id="editKecamatan" class="search-input" style="width: 100%; height: 38px;" onchange="onEditKecamatanChange()" required>
                <option value="" disabled selected>Memuat Kecamatan...</option>
              </select>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kelurahan / Desa (API Ogan)</label>
              <select id="editKelurahanDesa" class="search-input" style="width: 100%; height: 38px;" required>
                <option value="" disabled selected>Pilih Kelurahan / Desa...</option>
              </select>
            </div>
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Alamat Lengkap</label>
            <textarea id="editAlamatLengkap" rows="3" class="search-input" style="width: 100%; height: auto; padding: 10px; resize: vertical;" placeholder="Nama jalan, nomor rumah, RT/RW..." required></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-outline-primary" onclick="closeModal('editPelangganModal')" style="padding: 8px 18px; font-size: 13px;">Batal</button>
          <button type="submit" id="btnSubmitEditPelanggan" class="btn btn-primary" style="padding: 8px 22px; font-size: 13px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
