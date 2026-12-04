<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Data Booking & Pesanan (Kalender) - Sanggara Management System</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/booking-kalender.css') }}">
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
  <style>
    .today-cell {
      background-color: #f0fdf4 !important;
      border: 2px solid #10b981 !important;
    }
    .today-number {
      color: #059669 !important;
      font-weight: 800 !important;
    }
    .today-badge-pill {
      font-size: 10px;
      font-weight: 700;
      color: #059669;
      background: #dcfce7;
      border: 1px solid #a7f3d0;
      padding: 1px 6px;
      border-radius: 4px;
      margin-left: 5px;
      vertical-align: 1px;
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

        <a href="{{ url('/kelola-unit') }}" class="nav-item">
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

        <a href="{{ url('/booking-kalender') }}" class="nav-item active">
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
        <div class="card">
          <!-- Title Row -->
          <div class="page-title-row">
            <div class="title-with-icons">
              <h2 class="card-title" style="font-size: 22px;">Data Booking & Pesanan</h2>
              <span class="icon-hint" title="Bantuan">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"></circle><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
              </span>
              <span class="icon-fav" title="Favorit">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg>
              </span>
            </div>

            <div class="calendar-top-actions">
              <button type="button" class="btn btn-outline-muted" id="btnToday" onclick="goToToday()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                <span>Hari Ini</span>
              </button>
              <a href="{{ url('/booking-tabel') }}" class="btn btn-primary">Lihat detail</a>
            </div>
          </div>

          <!-- Calendar Toolbar -->
          <div class="calendar-toolbar">
            <div class="search-input-wrapper" style="width: 320px;">
              <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
              <input type="text" class="search-input" id="searchCalInput" placeholder="Cari pelanggan, busana, nota..." oninput="filterCalendarEvents()">
            </div>

            <div class="calendar-filter-group">
              <div class="calendar-filter-label">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
                <span>Filter Kalender:</span>
              </div>
              <select class="calendar-select" id="monthSelect" onchange="onMonthYearChange()">
                <option value="1">Januari</option>
                <option value="2">Februari</option>
                <option value="3">Maret</option>
                <option value="4">April</option>
                <option value="5">Mei</option>
                <option value="6">Juni</option>
                <option value="7">Juli</option>
                <option value="8">Agustus</option>
                <option value="9">September</option>
                <option value="10">Oktober</option>
                <option value="11">November</option>
                <option value="12">Desember</option>
              </select>
              <select class="calendar-select" id="yearSelect" onchange="onMonthYearChange()">
                <option value="2025">2025</option>
                <option value="2026">2026</option>
                <option value="2027">2027</option>
              </select>
              <button type="button" class="calendar-nav-btn" id="btnPrevMonth" onclick="prevMonth()" aria-label="Previous Month" title="Bulan Sebelumnya">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"></polyline></svg>
              </button>
              <button type="button" class="calendar-nav-btn" id="btnNextMonth" onclick="nextMonth()" aria-label="Next Month" title="Bulan Berikutnya">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"></polyline></svg>
              </button>
            </div>
          </div>

          <!-- Calendar Grid -->
          <div class="calendar-grid-container">
            <div class="calendar-weekdays-row">
              <div class="weekday-col weekday-minggu">Minggu</div>
              <div class="weekday-col">Senin</div>
              <div class="weekday-col">Selasa</div>
              <div class="weekday-col">Rabu</div>
              <div class="weekday-col">Kamis</div>
              <div class="weekday-col">Jumat</div>
              <div class="weekday-col weekday-sabtu">Sabtu</div>
            </div>

            <div class="calendar-days-grid" id="calendarDaysGrid">
              <!-- Grid dinamis di-render via JavaScript dari API backend real -->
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

  <!-- MODAL: DETAIL BOOKING KALENDER (Ketika Event Pill Diklik) -->
  <div class="modal-backdrop-overlay" id="bookingDetailModal" onclick="if(event.target===this) closeBookingDetailModal()">
    <div class="modal-card-custom" style="background:#fff; border-radius:18px; width:450px; max-width:92vw; padding:24px; box-shadow:0 20px 45px rgba(15,23,42,0.2); border:1px solid #e2e8f0; animation:calPopIn 0.2s ease;">
      <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; border-bottom:1px solid #f1f5f9; padding-bottom:12px;">
        <div style="display:flex; align-items:center; gap:10px;">
          <div id="modalTypeBadge" style="padding:4px 12px; border-radius:20px; font-size:11.5px; font-weight:700; text-transform:uppercase;">Ambil</div>
          <h4 id="modalNotaTitle" style="margin:0; font-size:15px; font-weight:700; color:#1e293b;">CS/01/...</h4>
        </div>
        <button type="button" onclick="closeBookingDetailModal()" style="background:none; border:none; cursor:pointer; color:#94a3b8; font-size:22px; line-height:1;">&times;</button>
      </div>

      <div style="display:flex; flex-direction:column; gap:14px; font-size:13px;">
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:#64748b;">Nama Peminjam / Pelanggan:</span>
          <strong id="modalCustName" style="color:#1e293b; font-size:13.5px;">-</strong>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:flex-start;">
          <span style="color:#64748b;">Busana / Pakaian Sewa:</span>
          <strong id="modalProdName" style="color:#1e293b; text-align:right; max-width:260px; line-height:1.4;">-</strong>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:#64748b;">Tanggal & Fase:</span>
          <span id="modalDatePhase" style="font-weight:600; color:#0f172a;">-</span>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center;">
          <span style="color:#64748b;">Status Pembayaran:</span>
          <span id="modalPaymentBadge" style="padding:3px 10px; border-radius:6px; font-weight:700; font-size:11.5px;">-</span>
        </div>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px; margin-top:22px; border-top:1px solid #f1f5f9; padding-top:16px;">
        <button type="button" class="btn btn-outline-muted" onclick="closeBookingDetailModal()" style="font-size:12.5px; padding:8px 18px;">Tutup</button>
        <a id="modalDetailBtn" href="{{ url('/booking-tabel') }}" class="btn btn-primary" style="font-size:12.5px; padding:8px 20px;">Buka di Tabel Nota</a>
      </div>
    </div>
  </div>

  <!-- Dynamic Calendar JavaScript Engine -->
  <script>
    const MONTH_NAMES_ID = [
      'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
      'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    const MONTH_SHORT_ID = [
      'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun',
      'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'
    ];

    const todayNow = new Date();
    let activeYear = todayNow.getFullYear();
    let activeMonth = todayNow.getMonth() + 1; // 1-12
    let calendarBookings = {}; // keyed by YYYY-MM-DD
    let searchKeyword = '';

    async function loadCalendarData() {
      try {
        const res = await SanggaraAPI.getBookingKalender({
          month: activeMonth,
          year: activeYear
        });
        if (res && res.status === 'success' && res.data) {
          calendarBookings = res.data;
        } else {
          calendarBookings = {};
        }
      } catch (err) {
        console.warn('Gagal memuat kalender booking dari API:', err);
        calendarBookings = {};
      }
      renderDaysGrid();
    }

    let renderedCalendarEventsByDay = {};

    function openBookingDetailByIndex(dateKey, idx) {
      const list = renderedCalendarEventsByDay[dateKey] || [];
      const ev = list[idx];
      if (ev) openBookingDetailModal(ev, dateKey);
    }

    function renderDaysGrid() {
      const grid = document.getElementById('calendarDaysGrid');
      if (!grid) return;
      grid.innerHTML = '';
      renderedCalendarEventsByDay = {};

      const monthIndex = activeMonth - 1; // 0-indexed
      const firstDay = new Date(activeYear, monthIndex, 1).getDay(); // 0 is Sunday
      const daysInMonth = new Date(activeYear, activeMonth, 0).getDate();
      const prevMonthDays = new Date(activeYear, monthIndex, 0).getDate();

      // 1. Padding hari dari bulan sebelumnya
      for (let i = firstDay - 1; i >= 0; i--) {
        const cell = document.createElement('div');
        cell.className = 'cal-day-cell muted-day';
        cell.innerHTML = `
          <span class="day-number">${prevMonthDays - i}</span>
          <span class="day-cell-id"></span>
        `;
        grid.appendChild(cell);
      }

      // 2. Hari-hari bulan aktif
      const todayObj = new Date();
      const isCurrentMonthYear = (todayObj.getFullYear() === activeYear && (todayObj.getMonth() + 1) === activeMonth);
      const todayDate = todayObj.getDate();

      for (let day = 1; day <= daysInMonth; day++) {
        const mStr = String(activeMonth).padStart(2, '0');
        const dStr = String(day).padStart(2, '0');
        const dateKey = `${activeYear}-${mStr}-${dStr}`;

        const isToday = isCurrentMonthYear && (day === todayDate);
        const cell = document.createElement('div');
        cell.className = 'cal-day-cell' + (isToday ? ' today-cell' : '');

        let innerHTML = `<span class="day-number ${isToday ? 'today-number' : ''}">${day}${isToday ? '<span class="today-badge-pill">Hari ini</span>' : ''}</span>`;

        const dayData = calendarBookings[dateKey];
        if (dayData && dayData.events && dayData.events.length > 0) {
          let events = dayData.events;
          if (searchKeyword.trim() !== '') {
            const kw = searchKeyword.toLowerCase();
            events = events.filter(e => 
              (e.customer && e.customer.toLowerCase().includes(kw)) ||
              (e.produk && e.produk.toLowerCase().includes(kw)) ||
              (e.no_nota && e.no_nota.toLowerCase().includes(kw))
            );
          }

          if (events.length > 0) {
            renderedCalendarEventsByDay[dateKey] = events;
            innerHTML += '<div class="event-pills-stack">';
            events.forEach((ev, idx) => {
              const safeType = String(ev.type || 'booking').replace(/[^a-zA-Z0-9_-]/g, '');
              const typeClass = `event-${safeType}`;
              const numCircle = idx + 1;
              const custRaw = String(ev.customer || '');
              const shortCust = custRaw.length > 13 ? custRaw.substring(0, 12) + '..' : custRaw;
              const typeLabel = ev.type_label || (safeType.charAt(0).toUpperCase() + safeType.slice(1));

              innerHTML += `
                <div class="event-pill ${typeClass}" title="${escapeHtml(typeLabel)}: ${escapeHtml(custRaw)} (${escapeHtml(ev.produk || '')})" onclick="openBookingDetailByIndex('${dateKey}', ${idx})" style="cursor: pointer;">
                  <div class="event-pill-left">
                    <span class="event-num-circle">${numCircle}</span>
                    <span class="event-tag-sub">Sewa SBF</span>
                    <span>${escapeHtml(typeLabel)}: ${escapeHtml(shortCust)}</span>
                  </div>
                  <span class="event-dot-indicator"></span>
                </div>
              `;
            });
            innerHTML += '</div>';
          }
        }

        innerHTML += `<span class="day-cell-id">#${day}</span>`;
        cell.innerHTML = innerHTML;
        grid.appendChild(cell);
      }

      // 3. Padding hari ke bulan berikutnya
      const totalCells = firstDay + daysInMonth;
      const nextMonthPadding = (totalCells % 7 === 0) ? 0 : 7 - (totalCells % 7);
      for (let n = 1; n <= nextMonthPadding; n++) {
        const cell = document.createElement('div');
        cell.className = 'cal-day-cell muted-day';
        cell.innerHTML = `
          <span class="day-number">${n}</span>
          <span class="day-cell-id"></span>
        `;
        grid.appendChild(cell);
      }
    }

    function onMonthYearChange() {
      activeMonth = parseInt(document.getElementById('monthSelect').value, 10);
      activeYear = parseInt(document.getElementById('yearSelect').value, 10);
      loadCalendarData();
    }

    function prevMonth() {
      activeMonth--;
      if (activeMonth < 1) {
        activeMonth = 12;
        activeYear--;
      }
      document.getElementById('monthSelect').value = activeMonth;
      document.getElementById('yearSelect').value = activeYear;
      loadCalendarData();
    }

    function nextMonth() {
      activeMonth++;
      if (activeMonth > 12) {
        activeMonth = 1;
        activeYear++;
      }
      document.getElementById('monthSelect').value = activeMonth;
      document.getElementById('yearSelect').value = activeYear;
      loadCalendarData();
    }

    function goToToday() {
      const now = new Date();
      activeYear = now.getFullYear();
      activeMonth = now.getMonth() + 1;
      const mSel = document.getElementById('monthSelect');
      const ySel = document.getElementById('yearSelect');
      if (mSel) mSel.value = activeMonth;
      if (ySel) {
        if (![...ySel.options].some(o => o.value == activeYear)) {
          ySel.add(new Option(activeYear, activeYear, true, true));
        }
        ySel.value = activeYear;
      }
      loadCalendarData();
    }

    function filterCalendarEvents() {
      searchKeyword = document.getElementById('searchCalInput').value;
      renderDaysGrid();
    }

    function openBookingDetailModal(ev, dateKey) {
      document.getElementById('modalNotaTitle').textContent = ev.no_nota || 'Detail Booking';
      document.getElementById('modalCustName').textContent = ev.customer || '-';
      document.getElementById('modalProdName').textContent = ev.produk || '-';
      document.getElementById('modalDatePhase').textContent = `${dateKey} (${ev.type_label})`;

      const typeBadge = document.getElementById('modalTypeBadge');
      typeBadge.textContent = ev.type_label;
      if (ev.type === 'ambil') {
        typeBadge.style.backgroundColor = '#d1fae5';
        typeBadge.style.color = '#00875a';
      } else if (ev.type === 'pakai') {
        typeBadge.style.backgroundColor = '#e0f2fe';
        typeBadge.style.color = '#0369a1';
      } else {
        typeBadge.style.backgroundColor = '#fef3c7';
        typeBadge.style.color = '#b45309';
      }

      const payBadge = document.getElementById('modalPaymentBadge');
      payBadge.textContent = ev.status_pembayaran || 'DP';
      if (ev.status_pembayaran === 'LUNAS') {
        payBadge.style.backgroundColor = '#dcfce7';
        payBadge.style.color = '#15803d';
      } else {
        payBadge.style.backgroundColor = '#fef9c3';
        payBadge.style.color = '#854d0e';
      }

      document.getElementById('bookingDetailModal').classList.add('active');
    }

    function closeBookingDetailModal() {
      const modal = document.getElementById('bookingDetailModal');
      if (modal) modal.classList.remove('active');
    }

    function initBookingCalendar() {
      const now = new Date();
      activeYear = now.getFullYear();
      activeMonth = now.getMonth() + 1;

      const mSel = document.getElementById('monthSelect');
      const ySel = document.getElementById('yearSelect');
      if (mSel) mSel.value = activeMonth;
      if (ySel) {
        if (![...ySel.options].some(o => o.value == activeYear)) {
          ySel.add(new Option(activeYear, activeYear, true, true));
        }
        ySel.value = activeYear;
      }
      loadCalendarData();
    }

    if (document.readyState === 'loading') {
      window.addEventListener('DOMContentLoaded', initBookingCalendar);
    } else {
      initBookingCalendar();
    }
  </script>
</body>
</html>
