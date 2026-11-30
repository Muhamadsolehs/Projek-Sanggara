<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Kategori - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/kelola-kategori.css') }}">
  <script src="{{ asset('js/global.js') }}"></script>
  <script src="{{ asset('js/api.js') }}"></script>
</head>
<body>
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

        <a href="{{ url('/kelola-kategori') }}" class="nav-item active">
          <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"></path><line x1="7" y1="7" x2="7.01" y2="7"></line></svg></span>
          <span class="nav-label">Kelola Kategori</span>
        </a>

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
          
          <div class="user-profile">
            <div class="user-avatar">AS</div>
            <div class="user-info">
              <span class="user-name">Amanah</span>
              <span class="user-role">Solusi</span>
            </div>
            <button class="btn-user-more" aria-label="User Options">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="1"></circle><circle cx="12" cy="5" r="1"></circle><circle cx="12" cy="19" r="1"></circle></svg>
            </button>
          </div>
        </div>
      </header>

      <main class="content-body">
        <div class="card" style="min-height: calc(100vh - 240px); margin-bottom: 24px;">
          <!-- Top Row -->
          <div class="page-title-row">
            <div class="title-with-icons">
              <h2 class="card-title" style="font-size: 22px;">Data Kategori</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <a href="{{ url('/tambah-kategori') }}" class="btn btn-primary">Tambah</a>
          </div>

          <!-- Toolbar Search -->
          <div class="page-toolbar">
            <div class="search-input-wrapper" style="width: 320px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchKategoriInput" class="search-input" placeholder="Cari kategori...">
            </div>
          </div>

          <!-- Table Header -->
          <div class="table-responsive">
            <table class="data-table kategori-table">
              <thead>
                <tr>
                  <th>NAMA KATEGORI</th>
                  <th>DESKRIPSI</th>
                  <th>JUMLAH PRODUK</th>
                  <th style="text-align: center; width: 140px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="kategoriTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getKategori() -->
              </tbody>
            </table>
          </div>

          <!-- Empty State (Image 11) -->
          <div class="empty-state" id="kategoriEmptyState" style="display: none;">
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
    let allCategories = [];

    async function loadKategoriData() {
      const tbody = document.getElementById('kategoriTableBody');
      const emptyState = document.getElementById('kategoriEmptyState');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; padding: 24px; color: #888;">Memuat data kategori dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getKategori();
        if (res.status === 'success' && res.data && res.data.length > 0) {
          allCategories = res.data;
          renderKategoriTable(allCategories);
        } else {
          tbody.innerHTML = '';
          if (emptyState) emptyState.style.display = 'block';
        }
      } catch (e) {
        console.error('Gagal memuat kategori:', e);
        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center; padding: 24px; color: #ef4444;">Gagal memuat data dari database. Silakan pastikan server backend berjalan.</td></tr>`;
      }
    }

    function renderKategoriTable(list) {
      const tbody = document.getElementById('kategoriTableBody');
      const emptyState = document.getElementById('kategoriEmptyState');
      if (!tbody) return;

      if (!list || list.length === 0) {
        tbody.innerHTML = '';
        if (emptyState) emptyState.style.display = 'block';
        return;
      }

      if (emptyState) emptyState.style.display = 'none';
      tbody.innerHTML = list.map(k => `
        <tr>
          <td>
            <div style="font-weight: 700; color: #1e293b; font-size: 14px;">${k.nama_kategori}</div>
            <div style="font-size: 11.5px; color: #94a3b8;">Slug: ${k.slug}</div>
          </td>
          <td style="font-size: 13px; color: #475569;">${k.deskripsi || '-'}</td>
          <td>
            <span class="badge badge-info" style="font-size: 12px; font-weight: 600;">
              ${k.total_produk} Produk
            </span>
          </td>
          <td style="text-align: center;">
            <div class="table-action-btns">
              <!-- Tombol Lihat -->
              <button type="button" class="btn-action-icon btn-action-view" onclick="viewKategori(${k.id_kategori})" title="Lihat Detail Kategori" aria-label="Lihat">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
              <!-- Tombol Edit -->
              <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditKategoriModal(${k.id_kategori})" title="Edit Kategori" aria-label="Edit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              </button>
              <!-- Tombol Hapus -->
              <button type="button" class="btn-action-icon btn-action-delete" onclick="deleteKategoriAction(${k.id_kategori}, '${k.nama_kategori.replace(/'/g, "\\'")}')" title="Hapus Kategori" aria-label="Hapus">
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

    // 1. LIHAT DETAIL KATEGORI
    async function viewKategori(id) {
      try {
        const k = allCategories.find(item => item.id_kategori === id) || (await SanggaraAPI.getKategoriDetail(id)).data;
        if (!k) return;

        document.getElementById('detailNamaKategori').textContent = k.nama_kategori;
        document.getElementById('detailSlugKategori').textContent = `Slug: ${k.slug}`;
        document.getElementById('detailTotalBadge').textContent = `${k.total_produk} Produk Terdaftar`;
        document.getElementById('detailIdKategori').textContent = `#${k.id_kategori}`;
        document.getElementById('detailDeskripsiKategori').textContent = k.deskripsi || 'Tidak ada deskripsi.';
        document.getElementById('detailJumlahProduk').textContent = `${k.total_produk} Produk`;

        const btnEdit = document.getElementById('btnEditFromDetail');
        btnEdit.onclick = () => {
          closeModal('detailKategoriModal');
          openEditKategoriModal(id);
        };

        document.getElementById('detailKategoriModal').classList.add('active');
      } catch (e) {
        alert('Gagal mengambil rincian kategori: ' + e.message);
      }
    }

    // 2. BUKA MODAL EDIT KATEGORI
    async function openEditKategoriModal(id) {
      try {
        const k = allCategories.find(item => item.id_kategori === id) || (await SanggaraAPI.getKategoriDetail(id)).data;
        if (!k) return;

        document.getElementById('editKategoriId').value = k.id_kategori;
        document.getElementById('editNamaKategori').value = k.nama_kategori;
        document.getElementById('editSlugKategori').value = k.slug;
        document.getElementById('editDeskripsiKategori').value = k.deskripsi || '';

        document.getElementById('editKategoriModal').classList.add('active');
      } catch (e) {
        alert('Gagal memuat formulir edit: ' + e.message);
      }
    }

    // 3. SUBMIT EDIT KATEGORI
    async function submitEditKategori(e) {
      e.preventDefault();
      const id = document.getElementById('editKategoriId').value;
      const btn = document.getElementById('btnSubmitEditKategori');
      const originalText = btn.textContent;
      btn.textContent = 'Menyimpan...';
      btn.disabled = true;

      const payload = {
        nama_kategori: document.getElementById('editNamaKategori').value,
        slug: document.getElementById('editSlugKategori').value,
        deskripsi: document.getElementById('editDeskripsiKategori').value
      };

      try {
        const res = await SanggaraAPI.updateKategori(id, payload);
        if (res.status === 'success') {
          closeModal('editKategoriModal');
          loadKategoriData();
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

    // 4. HAPUS KATEGORI
    async function deleteKategoriAction(id, namaKategori) {
      const confirmDelete = await SanggaraModal.confirm(`Apakah Anda yakin ingin menghapus kategori "${namaKategori}"?`, {
        title: 'Hapus Kategori',
        type: 'danger',
        confirmText: 'Ya, Hapus'
      });
      if (!confirmDelete) return;

      try {
        const res = await SanggaraAPI.deleteKategori(id);
        if (res.status === 'success') {
          SanggaraModal.toast('Kategori berhasil dihapus', 'success');
          loadKategoriData();
        } else {
          SanggaraModal.alert('Gagal menghapus: ' + (res.message || 'Terjadi kesalahan'), { type: 'danger' });
        }
      } catch (err) {
        SanggaraModal.alert('Gagal menghapus kategori: ' + err.message, { type: 'danger' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadKategoriData();

      const searchInput = document.getElementById('searchKategoriInput');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          const val = e.target.value.toLowerCase().trim();
          if (!val) {
            renderKategoriTable(allCategories);
          } else {
            const filtered = allCategories.filter(k => 
              k.nama_kategori.toLowerCase().includes(val) || 
              (k.deskripsi && k.deskripsi.toLowerCase().includes(val))
            );
            renderKategoriTable(filtered);
          }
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

  <!-- Modal 1: Detail Kategori -->
  <div class="modal-overlay" id="detailKategoriModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Kategori</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailKategoriModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0;">
          <span class="badge badge-info" id="detailTotalBadge" style="font-size: 11.5px; margin-bottom: 6px; display: inline-block;">0 Produk Terdaftar</span>
          <h4 id="detailNamaKategori" style="font-size: 18px; font-weight: 800; color: #1e293b; margin: 2px 0;">Nama Kategori</h4>
          <span id="detailSlugKategori" style="font-size: 12.5px; color: #64748b; font-weight: 500;">Slug: -</span>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">ID Kategori</span>
          <span class="detail-value" id="detailIdKategori">#1</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Deskripsi</span>
          <span class="detail-value" id="detailDeskripsiKategori" style="max-width: 280px; word-break: break-word;">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Total Item Terkait</span>
          <span class="detail-value" id="detailJumlahProduk" style="color: #00b87c;">0 Produk</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-outline-primary" onclick="closeModal('detailKategoriModal')" style="padding: 8px 18px; font-size: 13px;">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetail" style="padding: 8px 20px; font-size: 13px; background-color: #059669; border-color: #059669;">Edit Data</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Edit Data Kategori -->
  <div class="modal-overlay" id="editKategoriModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Kategori</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editKategoriModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditKategori" onsubmit="submitEditKategori(event)">
        <div class="modal-card-body">
          <input type="hidden" id="editKategoriId">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nama Kategori</label>
            <input type="text" id="editNamaKategori" class="search-input" style="width: 100%;" placeholder="Contoh: Kostum Tari" required>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Slug URL (Otomatis jika dikosongkan)</label>
            <input type="text" id="editSlugKategori" class="search-input" style="width: 100%; font-family: monospace;" placeholder="kostum-tari">
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Deskripsi Kategori</label>
            <textarea id="editDeskripsiKategori" rows="3" class="search-input" style="width: 100%; height: auto; padding: 10px; resize: vertical;" placeholder="Deskripsi peruntukan atau koleksi busana kategori ini..."></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-outline-primary" onclick="closeModal('editKategoriModal')" style="padding: 8px 18px; font-size: 13px;">Batal</button>
          <button type="submit" id="btnSubmitEditKategori" class="btn btn-primary" style="padding: 8px 22px; font-size: 13px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
