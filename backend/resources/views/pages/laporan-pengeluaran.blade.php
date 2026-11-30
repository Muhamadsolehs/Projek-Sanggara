<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Pengeluaran - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/laporan-pengeluaran.css') }}">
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

        <!-- Laporan Open -->
        <div class="nav-group open">
          <div class="nav-item active">
            <span class="nav-icon"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline><line x1="16" y1="13" x2="8" y2="13"></line><line x1="16" y1="17" x2="8" y2="17"></line><polyline points="10 9 9 9 8 9"></polyline></svg></span>
            <span class="nav-label">Laporan</span>
            <span class="nav-arrow"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"></polyline></svg></span>
          </div>
          <div class="nav-sublist">
            <a href="{{ url('/laporan-pemasukan') }}" class="subnav-item">Laporan Pemasukan</a>
            <a href="{{ url('/laporan-pengeluaran') }}" class="subnav-item active">Laporan Pengeluaran</a>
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
          <!-- Page Header -->
          <div class="page-header-container">
            <div class="page-header-info">
              <h2 class="page-title">Data Pengeluaran</h2>
              <div class="date-range-badge">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>01 April 2022 - 10 September 2022</span>
              </div>
            </div>
            <div class="page-header-actions">
              <button class="btn btn-outline-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><polyline points="7 10 12 15 17 10"></polyline><line x1="12" y1="15" x2="12" y2="3"></line></svg>
                <span>Ekspor Laporan</span>
              </button>
              <button class="btn btn-primary">
                <span>Tambah Pengeluaran</span>
              </button>
            </div>
          </div>

          <!-- Toolbar -->
          <div class="toolbar-container">
            <div class="search-input-wrapper">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" id="searchPengeluaranInput" class="search-input" placeholder="Cari transaksi, beban, PIC...">
            </div>

            <div class="date-filter-picker">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span id="pengeluaranPeriodeLabel">Semua Pengeluaran</span>
            </div>
          </div>

          <!-- Table -->
          <div class="table-responsive">
            <table class="data-table pengeluaran-table">
              <thead>
                <tr>
                  <th>NO.TRANSAKSI</th>
                  <th>TANGGAL</th>
                  <th>KATEGORI BEBAN</th>
                  <th>NOMINAL</th>
                  <th>METODE PEMBAYARAN</th>
                  <th>PIC / STAF</th>
                  <th>KETERANGAN</th>
                  <th style="text-align: center; width: 140px;">AKSI</th>
                </tr>
              </thead>
              <tbody id="pengeluaranTableBody">
                <!-- Data dinamis dari MySQL via SanggaraAPI.getLaporanPengeluaran() -->
              </tbody>
            </table>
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
    let allPengeluaran = [];

    async function loadPengeluaranData(params = {}) {
      const tbody = document.getElementById('pengeluaranTableBody');
      if (!tbody) return;

      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding: 24px; color: #888;">Memuat data mutasi kas keluar dari database...</td></tr>`;

      try {
        const res = await SanggaraAPI.getLaporanPengeluaran(params);
        if (res.status === 'success' && res.data && res.data.length > 0) {
          allPengeluaran = res.data;
          renderPengeluaranTable(allPengeluaran);
        } else {
          tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding: 28px; color: #64748b;">Belum ada catatan mutasi kas pengeluaran.</td></tr>`;
        }
      } catch (e) {
        console.error('Gagal memuat pengeluaran:', e);
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding: 24px; color: #ef4444;">Gagal terhubung ke database. Pastikan server backend Laravel berjalan.</td></tr>`;
      }
    }

    function renderPengeluaranTable(list) {
      const tbody = document.getElementById('pengeluaranTableBody');
      if (!tbody) return;

      if (!list || list.length === 0) {
        tbody.innerHTML = `<tr><td colspan="8" style="text-align:center; padding: 24px; color: #64748b;">Tidak ada data yang sesuai pencarian.</td></tr>`;
        return;
      }

      tbody.innerHTML = list.map(item => `
        <tr>
          <td style="font-weight: 700; color: #ef4444;">${item.no_transaksi}</td>
          <td style="color: #475569; font-size: 13px;">${item.tanggal}</td>
          <td><span class="badge badge-info" style="font-size: 11.5px;">${item.kategori_beban || '-'}</span></td>
          <td class="nominal-expense" style="font-weight: 700; color: #ef4444;">${item.nominal_formatted || ('Rp ' + Number(item.nominal).toLocaleString('id-ID'))}</td>
          <td>
            <span class="badge" style="background:#f1f5f9; color:#475569; font-size: 11.5px;">${item.metode_pembayaran || 'TUNAI'}</span>
          </td>
          <td style="font-weight: 600; color: #334155; font-size: 12.5px;">${item.pic_staf || '-'}</td>
          <td style="color: #64748b; font-size: 12.5px;">${item.keterangan || '-'}</td>
          <td style="text-align: center;">
            <div class="table-action-btns">
              <!-- Tombol Lihat -->
              <button type="button" class="btn-action-icon btn-action-view" onclick="viewPengeluaran(${item.id_pengeluaran})" title="Lihat Detail Pengeluaran" aria-label="Lihat">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
              </button>
              <!-- Tombol Edit -->
              <button type="button" class="btn-action-icon btn-action-edit" onclick="openEditPengeluaranModal(${item.id_pengeluaran})" title="Edit Pengeluaran" aria-label="Edit">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
              </button>
              <!-- Tombol Hapus -->
              <button type="button" class="btn-action-icon btn-action-delete" onclick="deletePengeluaranAction(${item.id_pengeluaran}, '${item.no_transaksi}')" title="Hapus Pengeluaran" aria-label="Hapus">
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

    // 1. LIHAT DETAIL PENGELUARAN
    async function viewPengeluaran(id) {
      try {
        const item = allPengeluaran.find(p => p.id_pengeluaran === id) || (await SanggaraAPI.getPengeluaranDetail(id)).data;
        if (!item) return;

        document.getElementById('detailNoTransaksi').textContent = item.no_transaksi;
        document.getElementById('detailTanggal').textContent = `Tanggal: ${item.tanggal}`;
        document.getElementById('detailKategoriBadge').textContent = item.kategori_beban || 'Pengeluaran';
        document.getElementById('detailNominal').textContent = item.nominal_formatted || ('Rp ' + Number(item.nominal).toLocaleString('id-ID'));
        document.getElementById('detailMetodeBayar').textContent = item.metode_pembayaran || 'CASH';
        document.getElementById('detailPicStaf').textContent = item.pic_staf || '-';
        document.getElementById('detailKeterangan').textContent = item.keterangan || '-';

        const btnEdit = document.getElementById('btnEditFromDetail');
        btnEdit.onclick = () => {
          closeModal('detailPengeluaranModal');
          openEditPengeluaranModal(id);
        };

        document.getElementById('detailPengeluaranModal').classList.add('active');
      } catch (e) {
        alert('Gagal mengambil rincian pengeluaran: ' + e.message);
      }
    }

    // 2. BUKA MODAL EDIT PENGELUARAN
    async function openEditPengeluaranModal(id) {
      try {
        const item = allPengeluaran.find(p => p.id_pengeluaran === id) || (await SanggaraAPI.getPengeluaranDetail(id)).data;
        if (!item) return;

        document.getElementById('editPengeluaranId').value = item.id_pengeluaran;
        document.getElementById('editNoTransaksi').value = item.no_transaksi;
        document.getElementById('editTanggal').value = item.tanggal;
        document.getElementById('editKategoriBeban').value = item.kategori_beban || 'Beban Operasional';
        document.getElementById('editNominal').value = item.nominal;
        document.getElementById('editMetodeBayar').value = item.metode_pembayaran || 'CASH';
        document.getElementById('editPicStaf').value = item.pic_staf || '';
        document.getElementById('editKeterangan').value = item.keterangan || '';

        document.getElementById('editPengeluaranModal').classList.add('active');
      } catch (e) {
        alert('Gagal memuat formulir edit: ' + e.message);
      }
    }

    // 3. SUBMIT EDIT PENGELUARAN
    async function submitEditPengeluaran(e) {
      e.preventDefault();
      const id = document.getElementById('editPengeluaranId').value;
      const btn = document.getElementById('btnSubmitEditPengeluaran');
      const originalText = btn.textContent;
      btn.textContent = 'Menyimpan...';
      btn.disabled = true;

      const payload = {
        tanggal: document.getElementById('editTanggal').value,
        kategori_beban: document.getElementById('editKategoriBeban').value,
        nominal: parseFloat(document.getElementById('editNominal').value),
        metode_pembayaran: document.getElementById('editMetodeBayar').value,
        pic_staf: document.getElementById('editPicStaf').value,
        keterangan: document.getElementById('editKeterangan').value
      };

      try {
        const res = await SanggaraAPI.updatePengeluaran(id, payload);
        if (res.status === 'success') {
          closeModal('editPengeluaranModal');
          loadPengeluaranData();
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

    // 4. HAPUS PENGELUARAN
    async function deletePengeluaranAction(id, noTrx) {
      const confirmDelete = await SanggaraModal.confirm(`Apakah Anda yakin ingin menghapus data pengeluaran ${noTrx} dari database?`, {
        title: 'Hapus Data Pengeluaran',
        type: 'danger',
        confirmText: 'Ya, Hapus'
      });
      if (!confirmDelete) return;

      try {
        const res = await SanggaraAPI.deletePengeluaran(id);
        if (res.status === 'success') {
          SanggaraModal.toast('Data pengeluaran berhasil dihapus', 'success');
          loadPengeluaranData();
        } else {
          SanggaraModal.alert('Gagal menghapus: ' + (res.message || 'Terjadi kesalahan'), { type: 'danger' });
        }
      } catch (err) {
        SanggaraModal.alert('Error: ' + err.message, { type: 'danger' });
      }
    }

    document.addEventListener('DOMContentLoaded', () => {
      loadPengeluaranData();

      const searchInput = document.getElementById('searchPengeluaranInput');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          const val = e.target.value.toLowerCase().trim();
          if (!val) {
            renderPengeluaranTable(allPengeluaran);
          } else {
            const filtered = allPengeluaran.filter(p => 
              (p.no_transaksi && p.no_transaksi.toLowerCase().includes(val)) ||
              (p.kategori_beban && p.kategori_beban.toLowerCase().includes(val)) ||
              (p.pic_staf && p.pic_staf.toLowerCase().includes(val)) ||
              (p.keterangan && p.keterangan.toLowerCase().includes(val))
            );
            renderPengeluaranTable(filtered);
          }
        });
      }

      // Tutup modal jika klik overlay luar
      document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', (e) => {
          if (e.target === overlay) {
            overlay.classList.remove('active');
          }
        });
      });
    });
  </script>

  <!-- Modal 1: Detail Pengeluaran -->
  <div class="modal-overlay" id="detailPengeluaranModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Detail Pengeluaran</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('detailPengeluaranModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <div class="modal-card-body">
        <div style="margin-bottom: 20px; padding-bottom: 16px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: flex-start;">
          <div>
            <span class="badge badge-danger" id="detailKategoriBadge" style="font-size: 11.5px; margin-bottom: 6px; display: inline-block;">Kategori Beban</span>
            <h4 id="detailNoTransaksi" style="font-size: 18px; font-weight: 800; color: #ef4444; margin: 2px 0;">BKK-00000</h4>
            <span id="detailTanggal" style="font-size: 12.5px; color: #64748b; font-weight: 500;">Tanggal: -</span>
          </div>
          <div style="text-align: right;">
            <div style="font-size: 11.5px; color: #94a3b8; font-weight: 600;">NOMINAL PENGELUARAN</div>
            <div id="detailNominal" style="font-size: 20px; font-weight: 800; color: #ef4444;">Rp 0</div>
          </div>
        </div>

        <div class="detail-row-item">
          <span class="detail-label">Metode Pembayaran</span>
          <span class="detail-value" id="detailMetodeBayar">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">PIC / Staf Penanggung Jawab</span>
          <span class="detail-value" id="detailPicStaf">-</span>
        </div>
        <div class="detail-row-item">
          <span class="detail-label">Keterangan / Keperluan</span>
          <span class="detail-value" id="detailKeterangan" style="max-width: 260px; word-break: break-word;">-</span>
        </div>
      </div>
      <div class="modal-card-footer">
        <button type="button" class="btn btn-outline-primary" onclick="closeModal('detailPengeluaranModal')" style="padding: 8px 18px; font-size: 13px;">Tutup</button>
        <button type="button" class="btn btn-primary" id="btnEditFromDetail" style="padding: 8px 20px; font-size: 13px; background-color: #059669; border-color: #059669;">Edit Data</button>
      </div>
    </div>
  </div>

  <!-- Modal 2: Edit Data Pengeluaran -->
  <div class="modal-overlay" id="editPengeluaranModal">
    <div class="modal-card-box">
      <div class="modal-card-header">
        <h3 class="modal-card-title">Edit Data Pengeluaran</h3>
        <button type="button" class="btn-close-x" onclick="closeModal('editPengeluaranModal')" aria-label="Tutup">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
        </button>
      </div>
      <form id="formEditPengeluaran" onsubmit="submitEditPengeluaran(event)">
        <div class="modal-card-body">
          <input type="hidden" id="editPengeluaranId">

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nomor Transaksi</label>
            <input type="text" id="editNoTransaksi" class="search-input" style="width: 100%; background: #f8fafc; font-weight: 700; color: #ef4444;" readonly>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Tanggal Pengeluaran</label>
              <input type="date" id="editTanggal" class="search-input" style="width: 100%;" required>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Metode Pembayaran</label>
              <select id="editMetodeBayar" class="search-input" style="width: 100%; height: 38px;">
                <option value="CASH">CASH (TUNAI)</option>
                <option value="BANK">TRANSFER BANK</option>
                <option value="QRIS">QRIS</option>
              </select>
            </div>
          </div>

          <div style="margin-bottom: 14px;">
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Kategori Beban</label>
            <select id="editKategoriBeban" class="search-input" style="width: 100%; height: 38px;" required>
              <option value="Beban Operasional">Beban Operasional</option>
              <option value="Beban Gaji">Beban Gaji</option>
              <option value="Beban Listrik & Air">Beban Listrik & Air</option>
              <option value="Beban Pemeliharaan Busana">Beban Pemeliharaan Busana</option>
              <option value="Beban Sewa Tempat">Beban Sewa Tempat</option>
              <option value="Beban Promosi & Iklan">Beban Promosi & Iklan</option>
              <option value="Beban Lain-lain">Beban Lain-lain</option>
            </select>
          </div>

          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 14px;">
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Nominal (Rp)</label>
              <input type="number" id="editNominal" min="0" step="500" class="search-input" style="width: 100%; font-weight: 700; color: #ef4444;" required>
            </div>
            <div>
              <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">PIC / Staf Penanggung Jawab</label>
              <input type="text" id="editPicStaf" class="search-input" style="width: 100%;" placeholder="Nama staf...">
            </div>
          </div>

          <div>
            <label style="display: block; font-size: 12.5px; font-weight: 600; color: #475569; margin-bottom: 6px;">Keterangan / Keperluan</label>
            <textarea id="editKeterangan" rows="3" class="search-input" style="width: 100%; height: auto; padding: 10px; resize: vertical;" placeholder="Keterangan pengeluaran kas..."></textarea>
          </div>
        </div>
        <div class="modal-card-footer">
          <button type="button" class="btn btn-outline-primary" onclick="closeModal('editPengeluaranModal')" style="padding: 8px 18px; font-size: 13px;">Batal</button>
          <button type="submit" id="btnSubmitEditPengeluaran" class="btn btn-primary" style="padding: 8px 22px; font-size: 13px;">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
