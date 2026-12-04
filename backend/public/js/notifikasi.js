/**
 * Sanggara Management System - Notification Center & Realtime Schedule Alerts
 * File: js/notifikasi.js
 * Fitur: Notifikasi Pengambilan & Penyerahan/Pengembalian Barang Sesuai Tanggal
 */

(function () {
  'use strict';

  const NotifikasiSanggara = {
    unreadCount: 0,
    notifications: [],
    summary: {},
    activeTab: 'all',
    popoverOpen: false,

    lastLoadedAt: 0,

    async init() {
      this.injectStyles();
      this.setupHeaderBell();
      await this.loadJadwalNotifikasi();
      this.lastLoadedAt = Date.now();

      // Inisialisasi Firebase Notification Manager saat idle agar tidak memblokir render awal
      if (window.SanggaraFirebase) {
        const initFirebase = () => window.SanggaraFirebase.init();
        if (typeof window.requestIdleCallback === 'function') {
          window.requestIdleCallback(initFirebase, { timeout: 2500 });
        } else {
          setTimeout(initFirebase, 1500);
        }
      }

      // Polling berkala setiap 60 detik hanya ketika tab sedang aktif
      setInterval(() => {
        if (document.hidden) return;
        this.lastLoadedAt = Date.now();
        this.loadJadwalNotifikasi(true);
      }, 60000);

      document.addEventListener('visibilitychange', () => {
        if (!document.hidden && Date.now() - this.lastLoadedAt >= 60000) {
          this.lastLoadedAt = Date.now();
          this.loadJadwalNotifikasi(true);
        }
      });
    },

    injectStyles() {
      if (document.getElementById('sanggara-notif-styles')) return;

      const style = document.createElement('style');
      style.id = 'sanggara-notif-styles';
      style.textContent = `
        /* Notification Bell Badge Counter */
        .btn-icon-badge {
          position: relative;
          cursor: pointer;
        }
        .notif-badge-count {
          position: absolute;
          top: 3px;
          right: 3px;
          min-width: 18px;
          height: 18px;
          padding: 0 4px;
          border-radius: 9px;
          background: #ef4444;
          color: #ffffff;
          font-size: 10.5px;
          font-weight: 700;
          display: flex;
          align-items: center;
          justify-content: center;
          border: 2px solid #ffffff;
          box-shadow: 0 2px 4px rgba(239, 68, 68, 0.35);
        }

        /* Popover Container */
        .notif-popover-panel {
          position: absolute;
          top: calc(100% + 12px);
          right: 0;
          width: 390px;
          max-width: 92vw;
          background: #ffffff;
          border-radius: 14px;
          box-shadow: 0 10px 30px rgba(15, 23, 42, 0.15), 0 0 1px rgba(0,0,0,0.1);
          border: 1px solid #e2e8f0;
          z-index: 1000;
          display: none;
          flex-direction: column;
          overflow: hidden;
          font-family: inherit;
        }
        .notif-popover-panel.active {
          display: flex;
          animation: popoverFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes popoverFadeIn {
          from { opacity: 0; transform: translateY(-8px); }
          to { opacity: 1; transform: translateY(0); }
        }

        /* Header */
        .notif-header {
          padding: 14px 18px;
          border-bottom: 1px solid #f1f5f9;
          background: #f8fafc;
          display: flex;
          align-items: center;
          justify-content: space-between;
        }
        .notif-title {
          font-size: 14px;
          font-weight: 700;
          color: #0f172a;
          margin: 0;
          display: flex;
          align-items: center;
          gap: 6px;
        }
        .notif-date-badge {
          font-size: 11px;
          font-weight: 600;
          color: #059669;
          background: #ecfdf5;
          padding: 2px 8px;
          border-radius: 12px;
          border: 1px solid #a7f3d0;
        }

        /* Tabs Filter */
        .notif-tabs-bar {
          display: flex;
          border-bottom: 1px solid #f1f5f9;
          background: #ffffff;
          padding: 0 12px;
        }
        .notif-tab-btn {
          flex: 1;
          background: none;
          border: none;
          padding: 10px 4px;
          font-size: 12px;
          font-weight: 600;
          color: #64748b;
          border-bottom: 2px solid transparent;
          cursor: pointer;
          transition: all 0.2s;
        }
        .notif-tab-btn:hover {
          color: #0f172a;
        }
        .notif-tab-btn.active {
          color: #059669;
          border-bottom-color: #059669;
        }

        /* List Items */
        .notif-items-list {
          max-height: 380px;
          overflow-y: auto;
          display: flex;
          flex-direction: column;
        }
        .notif-card-item {
          padding: 12px 16px;
          border-bottom: 1px solid #f8fafc;
          display: flex;
          gap: 12px;
          transition: background 0.15s;
          text-decoration: none;
          color: inherit;
        }
        .notif-card-item:hover {
          background: #f8fafc;
        }
        .notif-card-item.level-danger {
          background: #fffafa;
          border-left: 3px solid #ef4444;
        }
        .notif-card-item.level-warning {
          background: #fffdfa;
          border-left: 3px solid #f59e0b;
        }
        .notif-card-item.level-success {
          background: #fafdfb;
          border-left: 3px solid #10b981;
        }
        .notif-card-item.level-info {
          border-left: 3px solid #3b82f6;
        }

        .notif-icon-circle {
          width: 32px;
          height: 32px;
          border-radius: 8px;
          display: flex;
          align-items: center;
          justify-content: center;
          flex-shrink: 0;
          margin-top: 2px;
        }
        .icon-circle-danger { background: #fee2e2; color: #dc2626; }
        .icon-circle-warning { background: #fef3c7; color: #d97706; }
        .icon-circle-success { background: #dcfce7; color: #16a34a; }
        .icon-circle-info { background: #dbeafe; color: #2563eb; }

        .notif-content-block {
          flex: 1;
        }
        .notif-item-header {
          display: flex;
          align-items: center;
          justify-content: space-between;
          margin-bottom: 3px;
        }
        .notif-tag-pill {
          font-size: 10px;
          font-weight: 700;
          padding: 1px 6px;
          border-radius: 4px;
          text-transform: uppercase;
        }
        .tag-danger { background: #fee2e2; color: #dc2626; }
        .tag-warning { background: #fef3c7; color: #b45309; }
        .tag-success { background: #dcfce7; color: #15803d; }
        .tag-info { background: #dbeafe; color: #1d4ed8; }

        .notif-item-title {
          font-size: 13px;
          font-weight: 700;
          color: #0f172a;
          margin: 0 0 3px 0;
          line-height: 1.3;
        }
        .notif-item-text {
          font-size: 12px;
          color: #475569;
          margin: 0 0 6px 0;
          line-height: 1.4;
        }
        .notif-item-meta {
          font-size: 11px;
          color: #94a3b8;
          display: flex;
          align-items: center;
          gap: 10px;
        }
        .notif-action-link {
          font-size: 11.5px;
          font-weight: 600;
          color: #059669;
          text-decoration: underline;
          cursor: pointer;
        }
        .notif-actions-row {
          margin-top: 6px;
          display: flex;
          align-items: center;
          justify-content: space-between;
          gap: 8px;
          flex-wrap: wrap;
        }
        .btn-notif-wa {
          display: inline-flex;
          align-items: center;
          gap: 4px;
          padding: 3px 9px;
          border-radius: 999px;
          border: 1px solid #86efac;
          background: #f0fdf4;
          color: #15803d;
          font-size: 11px;
          font-weight: 600;
          cursor: pointer;
          transition: all 0.15s;
        }
        .btn-notif-wa:hover:not(:disabled) {
          background: #dcfce7;
          border-color: #4ade80;
        }
        .btn-notif-wa:disabled {
          opacity: 0.6;
          cursor: wait;
        }

        /* Footer */
        .notif-footer {
          padding: 10px 16px;
          border-top: 1px solid #f1f5f9;
          background: #f8fafc;
          display: flex;
          align-items: center;
          justify-content: space-between;
          font-size: 11.5px;
        }
        .btn-notif-action {
          background: none;
          border: none;
          font-size: 11.5px;
          font-weight: 600;
          color: #059669;
          cursor: pointer;
          padding: 4px 6px;
          border-radius: 4px;
        }
        .btn-notif-action:hover {
          background: #ecfdf5;
        }
        @media print {
          .notif-popover-panel { display: none !important; }
        }
      `;
      document.head.appendChild(style);
    },

    setupHeaderBell() {
      const bellBtn = document.querySelector('.btn-icon-badge');
      if (!bellBtn) return;

      // Jadikan container relative
      bellBtn.parentElement.style.position = 'relative';

      // Ganti badge dot dengan badge counter
      let badgeEl = bellBtn.querySelector('.notif-badge-count');
      if (!badgeEl) {
        badgeEl = document.createElement('span');
        badgeEl.className = 'notif-badge-count';
        badgeEl.style.display = 'none';
        badgeEl.textContent = '0';
        bellBtn.appendChild(badgeEl);
      }

      // Hapus dot lama jika ada
      const oldDot = bellBtn.querySelector('.badge-dot');
      if (oldDot) oldDot.style.display = 'none';

      // Buat panel popover jika belum ada
      let popover = document.getElementById('sanggaraNotifPopover');
      if (!popover) {
        popover = document.createElement('div');
        popover.id = 'sanggaraNotifPopover';
        popover.className = 'notif-popover-panel';
        popover.innerHTML = `
          <div class="notif-header">
            <div class="notif-title">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
              <span>Jadwal Sewa Busana</span>
            </div>
            <span class="notif-date-badge" id="notifHeaderDate">Hari Ini</span>
          </div>

          <div class="notif-tabs-bar">
            <button class="notif-tab-btn active" onclick="SanggaraNotifikasi.filterTab('all', this)">Semua (<span id="tabCountAll">0</span>)</button>
            <button class="notif-tab-btn" onclick="SanggaraNotifikasi.filterTab('pengambilan', this)">Pengambilan (<span id="tabCountAmbil">0</span>)</button>
            <button class="notif-tab-btn" onclick="SanggaraNotifikasi.filterTab('pengembalian', this)">Pengembalian (<span id="tabCountKembali">0</span>)</button>
          </div>

          <div class="notif-items-list" id="notifListContainer">
            <div style="text-align: center; padding: 30px; color: #94a3b8; font-size: 12.5px;">Memuat pemberitahuan jadwal...</div>
          </div>

          <div class="notif-footer">
            <button class="btn-notif-action" onclick="SanggaraNotifikasi.mintaIzinPushNotif()" title="Aktifkan notifikasi desktop browser/Firebase">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align:-1px; margin-right:3px;"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
              Aktifkan Push Notif
            </button>
            <button class="btn-notif-action" onclick="SanggaraNotifikasi.tesNotifikasi()" style="color:#64748b;">
              Tes Notif
            </button>
          </div>
        `;

        bellBtn.parentElement.appendChild(popover);
      }

      // Toggle click
      bellBtn.onclick = (e) => {
        e.stopPropagation();
        this.togglePopover();
      };

      // Tutup jika klik di luar
      document.addEventListener('click', (e) => {
        if (!popover.contains(e.target) && !bellBtn.contains(e.target)) {
          this.closePopover();
        }
      });
    },

    togglePopover() {
      const popover = document.getElementById('sanggaraNotifPopover');
      if (!popover) return;
      this.popoverOpen = !this.popoverOpen;
      if (this.popoverOpen) {
        popover.classList.add('active');
        this.renderNotificationsList();
      } else {
        popover.classList.remove('active');
      }
    },

    closePopover() {
      const popover = document.getElementById('sanggaraNotifPopover');
      if (popover) {
        popover.classList.remove('active');
        this.popoverOpen = false;
      }
    },

    async loadJadwalNotifikasi(silent = false) {
      try {
        const apiUrl = (typeof SanggaraAPI !== 'undefined' && SanggaraAPI.baseUrl)
          ? `${SanggaraAPI.baseUrl}/notifikasi/jadwal`
          : (window.location.protocol === 'file:' ? 'http://127.0.0.1:8000/api/notifikasi/jadwal' : `${window.location.origin}/api/notifikasi/jadwal`);
        const res = await fetch(apiUrl, {
          headers: { 'Accept': 'application/json' }
        });
        if (!res.ok) throw new Error('Gagal memuat jadwal notifikasi');
        const json = await res.json();

        if (json.status === 'success') {
          const prevCount = this.unreadCount;
          this.notifications = json.data || [];
          this.summary = json.summary || {};
          this.unreadCount = this.notifications.length;

          this.updateBadgeUI();

          // Mainkan suara jika ada notifikasi baru saat polling
          if (!silent && this.unreadCount > prevCount && prevCount > 0) {
            this.playChime();
          }

          if (this.popoverOpen) {
            this.renderNotificationsList();
          }
        }
      } catch (err) {
        console.warn('Gagal memuat notifikasi jadwal sewa:', err);
      }
    },

    updateBadgeUI() {
      const badgeEl = document.querySelector('.notif-badge-count');
      if (badgeEl) {
        if (this.unreadCount > 0) {
          badgeEl.textContent = this.unreadCount;
          badgeEl.style.display = 'flex';
        } else {
          badgeEl.style.display = 'none';
        }
      }

      const dateBadge = document.getElementById('notifHeaderDate');
      if (dateBadge && this.summary.tanggal_sekarang) {
        dateBadge.textContent = this.summary.tanggal_sekarang;
      }

      // Tab counters
      const tabAll = document.getElementById('tabCountAll');
      const tabAmbil = document.getElementById('tabCountAmbil');
      const tabKembali = document.getElementById('tabCountKembali');

      if (tabAll) tabAll.textContent = this.notifications.length;
      if (tabAmbil) {
        const ambilCount = this.notifications.filter(n => n.kategori.startsWith('pengambilan')).length;
        tabAmbil.textContent = ambilCount;
      }
      if (tabKembali) {
        const kembaliCount = this.notifications.filter(n => n.kategori === 'pengembalian' || n.kategori === 'overdue').length;
        tabKembali.textContent = kembaliCount;
      }
    },

    filterTab(tab, btnEl) {
      this.activeTab = tab;
      document.querySelectorAll('.notif-tab-btn').forEach(btn => btn.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      this.renderNotificationsList();
    },

    renderNotificationsList() {
      const container = document.getElementById('notifListContainer');
      if (!container) return;

      let filtered = this.notifications;
      if (this.activeTab === 'pengambilan') {
        filtered = this.notifications.filter(n => n.kategori.startsWith('pengambilan'));
      } else if (this.activeTab === 'pengembalian') {
        filtered = this.notifications.filter(n => n.kategori === 'pengembalian' || n.kategori === 'overdue');
      }

      if (filtered.length === 0) {
        container.innerHTML = `
          <div style="text-align: center; padding: 36px 20px; color: #94a3b8;">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.8" style="margin-bottom:8px;"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 14 14"></polyline></svg>
            <div style="font-size: 13px; font-weight: 600; color: #64748b;">Tidak Ada Jadwal Sewa</div>
            <div style="font-size: 11.5px; color: #94a3b8; margin-top: 2px;">Tidak ada pengambilan atau pengembalian untuk filter ini.</div>
          </div>
        `;
        return;
      }

      let html = '';
      filtered.forEach(notif => {
        let iconSvg = '';
        if (notif.level === 'danger') {
          iconSvg = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>`;
        } else if (notif.level === 'warning') {
          iconSvg = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><polyline points="9 14 4 9 9 4"></polyline><path d="M20 20v-7a4 4 0 0 0-4-4H4"></path></svg>`;
        } else {
          iconSvg = `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3"><rect x="3" y="3" width="18" height="18" rx="2"></rect><polyline points="9 11 12 14 22 4"></polyline></svg>`;
        }

        const esc = typeof window.escapeHtml === 'function'
          ? window.escapeHtml
          : (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        const safeLevel = ['danger', 'warning', 'info', 'success'].includes(String(notif.level || '')) ? String(notif.level) : 'info';
        const safeBookingId = Number(notif.id_booking) || 0;
        const safeKategori = esc(String(notif.kategori || 'pengingat_jadwal').replace(/[^a-zA-Z0-9_-]/g, ''));

        const actionText = notif.kategori === 'overdue' || notif.kategori === 'pengembalian' 
          ? 'Proses Pengembalian Barang &rarr;' 
          : 'Lihat Detail & Serah Terima &rarr;';

        const actionUrl = notif.kategori === 'overdue' || notif.kategori === 'pengembalian'
          ? `booking-tabel.html?aksi=kembali&id=${safeBookingId}`
          : `booking-tabel.html?id=${safeBookingId}`;

        html += `
          <div class="notif-card-item level-${safeLevel}">
            <div class="notif-icon-circle icon-circle-${safeLevel}">
              ${iconSvg}
            </div>
            <div class="notif-content-block">
              <div class="notif-item-header">
                <span class="notif-tag-pill tag-${safeLevel}">${esc(notif.kategori_label)}</span>
                <span style="font-size: 10.5px; color: #94a3b8; font-weight: 500;">${esc(notif.tanggal_target_formatted)}</span>
              </div>
              <h5 class="notif-item-title">${esc(notif.judul)}</h5>
              <p class="notif-item-text">${esc(notif.pesan)}</p>
              <div class="notif-item-meta">
                <span>Nota: <strong>${esc(notif.no_nota || '-')}</strong></span>
                <span>Telp: <strong>${esc(notif.no_telepon || '-')}</strong></span>
              </div>
              <div class="notif-actions-row">
                <a href="${actionUrl}" class="notif-action-link">${actionText}</a>
                ${safeBookingId ? `<button type="button" class="btn-notif-wa" onclick="SanggaraNotifikasi.kirimWa(${safeBookingId}, this, '${safeKategori}')">Kirim WA</button>` : ''}
              </div>
            </div>
          </div>
        `;
      });

      container.innerHTML = html;
    },

    async kirimWa(idBooking, btnEl, tipe = 'pengingat_jadwal') {
      if (!idBooking) return;
      const notif = (this.notifications || []).find(n => Number(n.id_booking) === Number(idBooking)) || {};
      const customerName = notif.pelanggan || 'Pelanggan';
      const customerPhone = notif.no_telepon || '-';
      const defaultMsg = this.buildDefaultReminderText({
        customerName,
        noBooking: notif.no_booking || idBooking,
        items: notif.produk || 'Busana Sewa',
        kategori: tipe || notif.kategori,
        tanggalTarget: notif.tanggal_target_formatted || '-'
      });
      this.openWaModal({
        idBooking,
        customerName,
        customerPhone,
        defaultMsg,
        tipe: tipe || 'pengingat_jadwal',
        triggerBtn: btnEl
      });
    },

    buildDefaultReminderText({ customerName, noBooking, items, kategori, tanggalTarget, pickup, pickin }) {
      const nama = customerName || 'Pelanggan';
      const no = noBooking || '-';
      const prod = items || 'Busana Sewa';
      if (kategori === 'overdue') {
        return `*PENGINGAT PENGEMBALIAN TERLAMBAT - SANGGARA (GALERI SBF)*\n\nHalo *${nama}*,\nBooking *#${no}* (${prod}) sudah melewati batas pengembalian (${tanggalTarget || pickin || '-'}).\nMohon konfirmasi pengembalian busana hari ini. Terima kasih.`;
      }
      if (kategori === 'pengembalian') {
        return `*PENGINGAT PENGEMBALIAN HARI INI - SANGGARA (GALERI SBF)*\n\nHalo *${nama}*,\nMengingatkan jadwal pengembalian busana Booking *#${no}* (${prod}) hari ini (${tanggalTarget || pickin || '-'}, maks 18.00 WIB).\nTerima kasih.`;
      }
      return `*PENGINGAT JADWAL SEWA - SANGGARA (GALERI SBF)*\n\nHalo *${nama}*,\nMengingatkan jadwal Booking *#${no}* (${prod}):\n- Jadwal Ambil: *${pickup || tanggalTarget || '-'}*\n- Batas Kembali: *${pickin || '-'}*\n\nMohon konfirmasi jika ada kendala. Terima kasih.`;
    },

    openWaModal(opts) {
      let modal = document.getElementById('sanggaraWaCustomModal');
      if (!modal) {
        modal = document.createElement('div');
        modal.id = 'sanggaraWaCustomModal';
        modal.style.cssText = 'position:fixed;inset:0;background:rgba(15,23,42,0.5);z-index:9999;display:none;align-items:center;justify-content:center;padding:16px;';
        modal.innerHTML = `
          <div style="width:100%;max-width:480px;background:#fff;border-radius:14px;border:1px solid #e4e4e7;box-shadow:0 20px 40px rgba(15,23,42,0.2);overflow:hidden;font-family:inherit;">
            <div style="padding:14px 18px;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;">
              <div>
                <h4 style="margin:0;font-size:15px;font-weight:700;color:#0f172a;">Kirim Pengingat WhatsApp</h4>
                <div id="waModalTargetInfo" style="font-size:12px;color:#64748b;margin-top:2px;">-</div>
              </div>
              <button type="button" id="waModalCloseBtn" style="background:none;border:none;font-size:20px;line-height:1;color:#64748b;cursor:pointer;">&times;</button>
            </div>
            <div style="padding:16px 18px;">
              <div style="display:flex;gap:8px;margin-bottom:12px;">
                <label style="flex:1;display:flex;align-items:center;gap:6px;padding:8px 10px;border:1px solid #e4e4e7;border-radius:8px;cursor:pointer;font-size:12px;font-weight:600;color:#1e293b;">
                  <input type="radio" name="waModalMode" value="template" checked style="accent-color:#059669;">
                  <span>Template Meta (Otomatis)</span>
                </label>
                <label style="flex:1;display:flex;align-items:center;gap:6px;padding:8px 10px;border:1px solid #e4e4e7;border-radius:8px;cursor:pointer;font-size:12px;font-weight:600;color:#1e293b;">
                  <input type="radio" name="waModalMode" value="custom" style="accent-color:#059669;">
                  <span>Pesan Custom</span>
                </label>
              </div>
              <div id="waModalTemplateInfo" style="display:block;padding:10px 12px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:8px;font-size:12px;color:#065f46;line-height:1.45;margin-bottom:10px;">
                Memakai template resmi <strong>sanggara_pengingat_jadwal</strong> (kategori UTILITY) — dapat masuk langsung ke nomor customer tanpa perlu chat duluan.
              </div>
              <div id="waModalCustomWrap" style="display:none;">
                <label for="waModalMessageInput" style="display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:6px;">Isi Pesan WhatsApp (dapat diedit):</label>
                <textarea id="waModalMessageInput" rows="6" style="width:100%;box-sizing:border-box;padding:10px;border:1px solid #d4d4d8;border-radius:8px;font-size:12.5px;line-height:1.45;resize:vertical;"></textarea>
                <div style="font-size:11px;color:#b45309;background:#fffbeb;border:1px solid #fde68a;border-radius:6px;padding:6px 8px;margin-top:6px;">
                  <strong>Catatan Meta:</strong> Pesan Custom via API hanya masuk jika customer sudah chat/membalas ke <strong>+62 877-8213-0481</strong> dalam 24 jam terakhir. Jika belum, klik <strong>Buka WA Manual</strong> di bawah.
                </div>
              </div>
            </div>
            <div style="padding:12px 18px;border-top:1px solid #f1f5f9;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
              <button type="button" id="waModalManualBtn" style="padding:8px 12px;border-radius:8px;border:1px solid #86efac;background:#f0fdf4;color:#15803d;font-size:12px;font-weight:600;cursor:pointer;">Buka WA Manual</button>
              <div style="display:flex;gap:8px;">
                <button type="button" id="waModalCancelBtn" style="padding:8px 14px;border-radius:8px;border:1px solid #e4e4e7;background:#fff;color:#475569;font-size:12.5px;font-weight:600;cursor:pointer;">Batal</button>
                <button type="button" id="waModalSendBtn" style="padding:8px 16px;border-radius:8px;border:none;background:#059669;color:#fff;font-size:12.5px;font-weight:600;cursor:pointer;">Kirim WhatsApp</button>
              </div>
            </div>
          </div>
        `;
        document.body.appendChild(modal);
        const closeFn = () => { modal.style.display = 'none'; };
        modal.addEventListener('click', (e) => { if (e.target === modal) closeFn(); });
        document.getElementById('waModalCloseBtn').onclick = closeFn;
        document.getElementById('waModalCancelBtn').onclick = closeFn;
        modal.querySelectorAll('input[name="waModalMode"]').forEach((r) => {
          r.addEventListener('change', () => {
            const isCustom = r.value === 'custom' && r.checked;
            document.getElementById('waModalCustomWrap').style.display = isCustom ? 'block' : 'none';
            document.getElementById('waModalTemplateInfo').style.display = isCustom ? 'none' : 'block';
          });
        });
      }

      document.getElementById('waModalTargetInfo').textContent = `${opts.customerName || 'Pelanggan'} • ${opts.customerPhone || '-'}`;
      const msgBox = document.getElementById('waModalMessageInput');
      msgBox.value = opts.defaultMsg || '';
      const tplRadio = modal.querySelector('input[name="waModalMode"][value="template"]');
      if (tplRadio) tplRadio.checked = true;
      document.getElementById('waModalCustomWrap').style.display = 'none';
      document.getElementById('waModalTemplateInfo').style.display = 'block';
      modal.style.display = 'flex';

      const manualBtn = document.getElementById('waModalManualBtn');
      if (manualBtn) {
        manualBtn.onclick = () => {
          let digits = String(opts.customerPhone || '').replace(/\D+/g, '');
          if (digits.startsWith('0')) digits = '62' + digits.slice(1);
          else if (digits.startsWith('8')) digits = '62' + digits;
          if (!digits) {
            alert('Nomor telepon customer tidak valid untuk WhatsApp.');
            return;
          }
          const txt = encodeURIComponent(msgBox.value.trim() || opts.defaultMsg || '');
          window.open(`https://wa.me/${digits}?text=${txt}`, '_blank', 'noopener');
        };
      }

      const sendBtn = document.getElementById('waModalSendBtn');
      sendBtn.disabled = false;
      sendBtn.textContent = 'Kirim WhatsApp';
      sendBtn.onclick = async () => {
        const mode = modal.querySelector('input[name="waModalMode"]:checked')?.value || 'template';
        const customText = mode === 'custom' ? msgBox.value.trim() : '';
        if (mode === 'custom' && !customText) {
          alert('Silakan isi pesan WhatsApp atau pilih mode Template Meta.');
          msgBox.focus();
          return;
        }
        sendBtn.disabled = true;
        sendBtn.textContent = 'Mengirim...';
        try {
          const base = (typeof SanggaraAPI !== 'undefined' && SanggaraAPI.baseUrl)
            ? SanggaraAPI.baseUrl
            : (window.location.protocol === 'file:' ? 'http://127.0.0.1:8000/api' : `${window.location.origin}/api`);
          const res = await fetch(`${base}/notifikasi/kirim-wa`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
              id_booking: opts.idBooking,
              pesan: customText || undefined,
              tipe: opts.tipe || 'pengingat_jadwal'
            })
          });
          const json = await res.json();
          const data = json.data || {};
          modal.style.display = 'none';
          if (res.ok && data.sent) {
            if (opts.triggerBtn && opts.triggerBtn.classList.contains('btn-notif-wa')) {
              opts.triggerBtn.textContent = 'WA Terkirim';
            }
            if (window.SanggaraModal && SanggaraModal.toast) {
              SanggaraModal.toast(json.message || 'Notifikasi WhatsApp terkirim ke customer.', 'success');
            } else {
              alert(json.message || 'Notifikasi WhatsApp terkirim ke customer.');
            }
          } else {
            const msg = json.message || 'Notifikasi dicatat di log.';
            if (data.wa_link && confirm(`${msg}\n\nBuka WhatsApp Web/App untuk kirim manual ke customer?`)) {
              window.open(data.wa_link, '_blank', 'noopener');
            } else if (window.SanggaraModal && SanggaraModal.toast) {
              SanggaraModal.toast(msg, 'warning');
            } else {
              alert(msg);
            }
          }
        } catch (err) {
          alert('Gagal mengirim WA: ' + (err.message || 'Kesalahan jaringan'));
        } finally {
          sendBtn.disabled = false;
          sendBtn.textContent = 'Kirim WhatsApp';
        }
      };
    },

    async mintaIzinPushNotif() {
      if (window.SanggaraFirebase) {
        const token = await window.SanggaraFirebase.mintaIzinDanAmbilToken();
        if (token) {
          alert('Notifikasi browser untuk admin telah AKTIF!\nAnda akan menerima pemberitahuan setiap ada jadwal pengambilan dan pengembalian barang sesuai tanggal.');
          this.tesNotifikasi();
        } else {
          alert('Izin notifikasi tidak diberikan atau ditolak di browser.');
        }
      } else {
        if ('Notification' in window) {
          const perm = await Notification.requestPermission();
          if (perm === 'granted') {
            alert('Notifikasi browser aktif!');
            this.tesNotifikasi();
          }
        }
      }
    },

    tesNotifikasi() {
      this.playChime();
      if ('Notification' in window && Notification.permission === 'granted') {
        new Notification('Sanggara: Notifikasi Aktif', {
          body: 'Notifikasi jadwal pengambilan & penyerahan barang berhasil terhubung ke browser!',
          icon: '/image/logo.png'
        });
      } else {
        alert('Notifikasi Berhasil Diuji!\n(Catatan: Klik "Aktifkan Push Notif" untuk memunculkan notifikasi pop-up desktop di luar browser)');
      }
    },

    /**
     * Efek suara notifikasi menggunakan Web Audio API (Synthesizer Chime)
     */
    playChime() {
      try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();

        osc.type = 'sine';
        osc.frequency.setValueAtTime(587.33, audioCtx.currentTime); // D5
        osc.frequency.setValueAtTime(880, audioCtx.currentTime + 0.1); // A5

        gain.gain.setValueAtTime(0.15, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.4);

        osc.connect(gain);
        gain.connect(audioCtx.destination);

        osc.start();
        osc.stop(audioCtx.currentTime + 0.4);
      } catch (e) {
        // Abaikan jika audio context diblokir oleh browser sebelum interaksi pengguna
      }
    }
  };

  // Expose ke global
  window.SanggaraNotifikasi = NotifikasiSanggara;

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => NotifikasiSanggara.init());
  } else {
    NotifikasiSanggara.init();
  }
})();
