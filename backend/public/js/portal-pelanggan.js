/**
 * Sanggara Management System - Portal Pelanggan (Login + Sidebar Menu Dashboard)
 */
'use strict';

const LS_CUST_TOKEN = 'sanggara_customer_token';
const LS_CUST_PROFILE = 'sanggara_customer_profile';

let portalAuthMode = 'login';
let portalPendingPhone = '';
let portalPendingPayload = null;
let activePortalMenu = 'overview';
let portalCatalogProducts = [];
let portalCatalogCategories = [];
let portalCatalogLoaded = false;
let portalData = {
  customer: null,
  summary: {},
  bookings: [],
  payments: [],
  wa_logs: []
};

const PORTAL_MENU_META = {
  overview: {
    header: 'Dashboard Saya',
    title: 'Ringkasan Akun Pelanggan',
    subtitle: 'Pantau pesanan aktif, total pembayaran, dan status sewa busana Anda.'
  },
  tracking: {
    header: 'Tracking Pesanan',
    title: 'Tracking Status Penyewaan',
    subtitle: 'Lihat posisi tahap booking Anda mulai dari konfirmasi hingga pengembalian.'
  },
  history: {
    header: 'History Pesanan',
    title: 'History Semua Pesanan',
    subtitle: 'Daftar seluruh pesanan Anda baik dari Booking Online maupun Kasir Galeri SBF.'
  },
  payments: {
    header: 'Riwayat Pembayaran',
    title: 'Riwayat Pembayaran & Tagihan',
    subtitle: 'Catatan lengkap bukti pembayaran DP, pelunasan, serta sisa tagihan Anda.'
  },
  profile: {
    header: 'Profil & Notif WA',
    title: 'Profil & Preferensi WhatsApp',
    subtitle: 'Kelola pengaturan notifikasi WhatsApp dan lihat riwayat pesan terkirim.'
  },
  katalog: {
    header: 'Katalog Busana',
    title: 'Katalog Koleksi Busana Galeri SBF',
    subtitle: 'Pilih busana tari, kebaya, atau pengantin lalu klik Booking untuk memesan.'
  },
  booking: {
    header: 'Booking Sewa',
    title: 'Form Booking Busana Online',
    subtitle: 'Pilih tanggal pemakaian, busana, dan unit yang tersedia langsung dari portal Anda.'
  }
};

function formatRupiah(num) {
  return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
}

function escapeHtml(str) {
  return String(str ?? '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;');
}

function formatDateId(ymd) {
  if (!ymd) return '-';
  const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
  const clean = String(ymd).slice(0, 10);
  const parts = clean.split('-');
  if (parts.length !== 3) return ymd;
  const m = months[Number(parts[1]) - 1] || parts[1];
  return `${Number(parts[2])} ${m} ${parts[0]}`;
}

function getToken() {
  try { return localStorage.getItem(LS_CUST_TOKEN) || ''; } catch (e) { return ''; }
}

function saveSession(token, customer) {
  try {
    if (token) localStorage.setItem(LS_CUST_TOKEN, token);
    if (customer) localStorage.setItem(LS_CUST_PROFILE, JSON.stringify(customer));
  } catch (e) {}
}

function clearSession() {
  try {
    localStorage.removeItem(LS_CUST_TOKEN);
    localStorage.removeItem(LS_CUST_PROFILE);
  } catch (e) {}
}

function showPortalAlert(msg, type = 'error') {
  const box = document.getElementById('portalAuthAlert');
  if (!box) return;
  if (!msg) {
    box.style.display = 'none';
    box.textContent = '';
    return;
  }
  box.className = `portal-alert-box ${type === 'info' ? 'portal-alert-info' : 'portal-alert-error'}`;
  box.textContent = msg;
  box.style.display = 'block';
}

function switchPortalAuthMode(mode) {
  portalAuthMode = mode === 'register' ? 'register' : 'login';
  document.querySelectorAll('[data-portal-mode]').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-portal-mode') === portalAuthMode);
  });
  const isReg = portalAuthMode === 'register';
  const nameWrap = document.getElementById('portalRegNameWrap');
  const addrWrap = document.getElementById('portalRegAddressWrap');
  const nameInp = document.getElementById('portalAuthName');
  if (nameWrap) nameWrap.style.display = isReg ? 'block' : 'none';
  if (addrWrap) addrWrap.style.display = isReg ? 'block' : 'none';
  if (nameInp) nameInp.required = isReg;
  showPortalAlert('');
}

function backPortalAuthForm() {
  const v = document.getElementById('portalVerifyOtpForm');
  const r = document.getElementById('portalRequestOtpForm');
  if (v) v.style.display = 'none';
  if (r) r.style.display = 'block';
  showPortalAlert('');
}

async function submitPortalRequestOtp(e) {
  e.preventDefault();
  showPortalAlert('');

  const phone = document.getElementById('portalAuthPhone').value.trim();
  const name = document.getElementById('portalAuthName').value.trim();
  const addr = document.getElementById('portalAuthAddress').value.trim();

  if (!phone) {
    showPortalAlert('Silakan isi nomor WhatsApp aktif Anda.');
    return;
  }
  if (portalAuthMode === 'register' && !name) {
    showPortalAlert('Silakan isi nama lengkap untuk mendaftar.');
    return;
  }

  const payload = {
    mode: portalAuthMode,
    no_wa: phone,
    nama_pelanggan: name,
    alamat_lengkap: addr
  };

  const btn = document.getElementById('btnPortalSendOtp');
  const origText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Mengirim Kode OTP...';

  try {
    const res = await fetch('/api/public/customer/request-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const json = await res.json();
    if (!res.ok || json.status !== 'success') {
      if (json.status === 'not_registered') {
        switchPortalAuthMode('register');
        showPortalAlert('Nomor WhatsApp ini belum terdaftar. Silakan isi nama untuk daftar baru.');
      } else {
        showPortalAlert(json.message || 'Gagal mengirim OTP WhatsApp.');
      }
      return;
    }

    portalPendingPhone = json.data?.no_wa || phone;
    portalPendingPayload = payload;

    renderPortalOtpState(json);
    document.getElementById('portalRequestOtpForm').style.display = 'none';
    document.getElementById('portalVerifyOtpForm').style.display = 'block';
    const otpInput = document.getElementById('portalOtpInput');
    otpInput.value = '';
    setTimeout(() => otpInput.focus(), 100);
  } catch (err) {
    showPortalAlert('Gagal menghubungi server. Pastikan server aktif.');
  } finally {
    btn.disabled = false;
    btn.textContent = origText;
  }
}

function renderPortalOtpState(json) {
  const d = json.data || {};
  const hint = document.getElementById('portalOtpHint');
  const banner = document.getElementById('portalOtpFallbackBanner');

  if (hint) {
    hint.textContent = `Kode OTP 6 digit telah dikirim ke WhatsApp ${d.masked_wa || portalPendingPhone} (berlaku 10 menit).`;
  }
  if (d.gateway_sent) {
    showPortalAlert('Permintaan OTP telah dikirim ke WhatsApp Anda.', 'info');
    if (d.provider === 'meta_cloud_api' && !d.used_template && d.wa_business_link && banner) {
      banner.innerHTML = `Belum masuk di WhatsApp? Kirim 1 chat ke <a href="${escapeHtml(d.wa_business_link)}" target="_blank" style="font-weight:700; color:#047857; text-decoration:underline;">WhatsApp Galeri (${escapeHtml(d.wa_business_phone || '+62 877-8213-0481')})</a> lalu klik Kirim Ulang OTP.`;
      banner.style.display = 'block';
    } else if (banner) {
      banner.style.display = 'none';
    }
    return;
  }

  if (!banner) return;
  const notes = [];
  if (d.needs_customer_chat_first && d.wa_business_link) {
    notes.push(`Kirim 1 chat ke <a href="${escapeHtml(d.wa_business_link)}" target="_blank" style="font-weight:700; color:#047857; text-decoration:underline;">WhatsApp Galeri</a> dulu lalu klik Kirim Ulang OTP.`);
  }
  if (d.dev_otp) {
    notes.push(`Kode OTP Uji Lokal: <strong>${escapeHtml(d.dev_otp)}</strong>`);
  }
  if (notes.length > 0) {
    banner.innerHTML = notes.join('<br>');
    banner.style.display = 'block';
  } else {
    banner.style.display = 'none';
  }
}

async function resendPortalOtp() {
  if (!portalPendingPayload) {
    backPortalAuthForm();
    return;
  }
  showPortalAlert('');
  try {
    const res = await fetch('/api/public/customer/request-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(portalPendingPayload)
    });
    const json = await res.json();
    if (!res.ok || json.status !== 'success') {
      showPortalAlert(json.message || 'Belum dapat mengirim ulang OTP.');
      return;
    }
    renderPortalOtpState(json);
  } catch (err) {
    showPortalAlert('Gagal mengirim ulang OTP.');
  }
}

async function submitPortalVerifyOtp(e) {
  e.preventDefault();
  showPortalAlert('');
  const otp = document.getElementById('portalOtpInput').value.trim();
  if (!/^\d{6}$/.test(otp)) {
    showPortalAlert('Masukkan 6 digit angka OTP dengan benar.');
    return;
  }

  const btn = document.getElementById('btnPortalVerifyOtp');
  const origText = btn.textContent;
  btn.disabled = true;
  btn.textContent = 'Memverifikasi...';

  try {
    const res = await fetch('/api/public/customer/verify-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({
        no_wa: portalPendingPhone,
        otp,
        wa_notif_enabled: true
      })
    });
    const json = await res.json();
    if (!res.ok || json.status !== 'success') {
      showPortalAlert(json.message || 'Kode OTP tidak sesuai.');
      return;
    }

    saveSession(json.data.customer_token, json.data.customer);
    window.location.href = window.PORTAL_REDIRECT_URL || '/pelanggan';
  } catch (err) {
    showPortalAlert('Gagal memverifikasi kode OTP.');
  } finally {
    btn.disabled = false;
    btn.textContent = origText;
  }
}

async function trySyncExistingTokenFromLoginPage() {
  const token = getToken();
  if (!token) return;
  try {
    const res = await fetch('/api/public/customer/session-sync', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    });
    if (res.ok) {
      window.location.href = window.PORTAL_REDIRECT_URL || '/pelanggan';
    } else {
      clearSession();
    }
  } catch (e) {}
}

async function handleCustomerLogout(e, logoutUrl) {
  if (e) e.preventDefault();
  clearSession();
  try {
    await fetch('/api/public/customer/logout', {
      method: 'POST',
      headers: { 'Accept': 'application/json' }
    });
  } catch (err) {}
  window.location.href = logoutUrl || '/pelanggan/logout';
  return false;
}

function togglePortalSidebar() {
  if (window.innerWidth <= 1024) {
    document.body.classList.toggle('portal-mobile-nav-open');
    return;
  }
  if (typeof toggleSidebar === 'function') {
    toggleSidebar();
  }
}

function closeMobilePortalSidebar() {
  document.body.classList.remove('portal-mobile-nav-open');
}

function setActivePortalMenu(menuKey, pushUrl = null) {
  const key = PORTAL_MENU_META[menuKey] ? menuKey : 'overview';
  activePortalMenu = key;
  closeMobilePortalSidebar();

  document.querySelectorAll('.sidebar-nav .nav-item[data-menu]').forEach(el => {
    el.classList.toggle('active', el.getAttribute('data-menu') === key);
  });

  const viewMap = {
    overview: 'portalMenuOverview',
    tracking: 'portalMenuTracking',
    history: 'portalMenuHistory',
    payments: 'portalMenuPayments',
    profile: 'portalMenuProfile',
    katalog: 'portalMenuKatalog',
    booking: 'portalMenuBooking'
  };
  Object.entries(viewMap).forEach(([k, id]) => {
    const el = document.getElementById(id);
    if (el) el.style.display = k === key ? 'block' : 'none';
  });

  if (key === 'katalog' || key === 'booking') {
    ensurePortalCatalogInitialized();
  }

  const meta = PORTAL_MENU_META[key];
  const hTitle = document.getElementById('portalHeaderTitle');
  const sTitle = document.getElementById('portalSectionTitle');
  const sSub = document.getElementById('portalSectionSubtitle');
  if (hTitle) hTitle.textContent = meta.header;
  if (sTitle) sTitle.textContent = meta.title;
  if (sSub && portalData.customer) {
    sSub.innerHTML = `${escapeHtml(meta.subtitle)} &bull; <strong>${escapeHtml(portalData.customer.nama_pelanggan)}</strong>`;
  }

  if (pushUrl && window.history && typeof window.history.pushState === 'function') {
    window.history.pushState({ menu: key }, '', pushUrl);
  }
}

function navigatePortalMenu(e, menuKey, targetUrl) {
  if (e) e.preventDefault();
  setActivePortalMenu(menuKey, targetUrl);
  return false;
}

async function loadCustomerPortal() {
  const token = getToken();
  const headers = { 'Accept': 'application/json' };
  if (token) headers['Authorization'] = `Bearer ${token}`;

  try {
    const res = await fetch('/api/public/customer/status', { headers });
    if (!res.ok) {
      clearSession();
      window.location.href = window.PORTAL_LOGIN_URL || '/pelanggan/login';
      return;
    }
    const json = await res.json();
    if (json.status !== 'success' || !json.data) {
      throw new Error('Data portal tidak tersedia');
    }

    portalData = json.data;
    if (token) saveSession(token, portalData.customer);
    renderPortalDashboard();
    setActivePortalMenu(activePortalMenu, null);
  } catch (err) {
    console.error('Portal load error:', err);
  }
}

async function refreshPortalData() {
  await loadCustomerPortal();
}

async function togglePortalWaNotif(checkboxEl) {
  const token = getToken();
  const enabled = Boolean(checkboxEl.checked);
  const headers = {
    'Content-Type': 'application/json',
    'Accept': 'application/json'
  };
  if (token) headers['Authorization'] = `Bearer ${token}`;

  try {
    const res = await fetch('/api/public/customer/notif-preference', {
      method: 'POST',
      headers,
      body: JSON.stringify({ wa_notif_enabled: enabled })
    });
    const json = await res.json();
    if (res.ok && json.data?.customer) {
      portalData.customer = json.data.customer;
      if (token) saveSession(token, portalData.customer);
    }
  } catch (err) {
    checkboxEl.checked = !enabled;
    alert('Gagal memperbarui preferensi notifikasi WA.');
  }
}

function renderPortalDashboard() {
  const c = portalData.customer || {};
  const sum = portalData.summary || {};
  const bookings = portalData.bookings || [];
  const payments = portalData.payments || [];
  const waLogs = portalData.wa_logs || [];

  const nama = c.nama_pelanggan || 'Pelanggan';
  const initial = nama.trim().charAt(0).toUpperCase() || 'P';

  const hAvatar = document.getElementById('portalHeaderAvatar');
  const hName = document.getElementById('portalHeaderName');
  const hRole = document.getElementById('portalHeaderRole');
  if (hAvatar) hAvatar.textContent = initial;
  if (hName) hName.textContent = nama;
  if (hRole) hRole.textContent = `Pelanggan • ${c.kode_pelanggan || '-'}`;

  const pAvatar = document.getElementById('portalCustAvatar');
  const pName = document.getElementById('portalCustName');
  const pCode = document.getElementById('portalCustCode');
  const pAddr = document.getElementById('portalCustAddressMeta');
  if (pAvatar) pAvatar.textContent = initial;
  if (pName) pName.textContent = nama;
  if (pCode) pCode.textContent = c.kode_pelanggan || '-';
  if (pAddr) pAddr.textContent = `${c.no_telepon || c.no_wa_normalized || '-'} • ${c.alamat_lengkap || c.nama_kecamatan || 'Purwakarta'}`;

  const toggleEl = document.getElementById('portalWaNotifToggle');
  if (toggleEl) toggleEl.checked = Boolean(c.wa_notif_enabled);

  document.getElementById('statTotalPesanan').textContent = sum.total_pesanan ?? bookings.length;
  document.getElementById('statPesananAktif').textContent = sum.pesanan_aktif ?? 0;
  document.getElementById('statTotalTerbayar').textContent = formatRupiah(sum.total_terbayar || 0);
  document.getElementById('statSisaTagihan').textContent = formatRupiah(sum.sisa_tagihan || 0);
  document.getElementById('statDendaSub').textContent = `Denda tercatat: ${formatRupiah(sum.total_denda || 0)}`;

  const activeList = bookings.filter(b => ['booking', 'diambil'].includes(b.status_sewa));
  document.getElementById('navBadgeTracking').textContent = activeList.length;
  document.getElementById('navBadgeHistory').textContent = bookings.length;
  document.getElementById('navBadgePayments').textContent = payments.length;

  renderOverviewActiveList(activeList, bookings);
  renderTrackingList();
  renderHistoryList();
  renderPaymentsList();
  renderWaLogsList(waLogs);
}

function getStatusPillHtml(b) {
  const s = b.status_sewa;
  if (s === 'dibatalkan') return '<span class="portal-pill pill-red">Dibatalkan</span>';
  if (s === 'selesai' || s === 'kembali') return '<span class="portal-pill pill-emerald">Selesai</span>';
  if (s === 'diambil') {
    return b.tracking?.is_overdue
      ? `<span class="portal-pill pill-red">Terlambat ${b.tracking.days_overdue} Hari</span>`
      : '<span class="portal-pill pill-amber">Sedang Disewa</span>';
  }
  return '<span class="portal-pill pill-blue">Booking Aktif</span>';
}

function getPayPillHtml(b) {
  if (b.status_pembayaran === 'LUNAS') return '<span class="portal-pill pill-emerald">LUNAS</span>';
  if ((b.total_terbayar || 0) <= 0 && b.sumber === 'Online') return '<span class="portal-pill pill-amber">Menunggu Pembayaran</span>';
  return `<span class="portal-pill pill-amber">${escapeHtml(b.status_pembayaran || 'DP')}</span>`;
}

function renderOrderCard(b, showStepper = true) {
  const tr = b.tracking || {};
  const stage = Number(tr.stage || 1);

  const stepClass = (idx) => {
    if (tr.is_cancelled) return '';
    if (idx < stage) return 'done';
    if (idx === stage) return tr.is_overdue && idx === 3 ? 'overdue' : 'current';
    return '';
  };

  const stepperHtml = (!showStepper || tr.is_cancelled) ? '' : `
    <div class="portal-stepper">
      <div class="portal-step ${stepClass(1)}">
        <div class="portal-step-head">
          <span class="portal-step-dot">${stage > 1 ? '✓' : '1'}</span>
          <span class="portal-step-title">Booking Tercatat</span>
        </div>
        <div class="portal-step-date">${escapeHtml(formatDateId(b.tgl_transaksi))}</div>
      </div>
      <div class="portal-step ${stepClass(2)}">
        <div class="portal-step-head">
          <span class="portal-step-dot">${stage > 2 ? '✓' : '2'}</span>
          <span class="portal-step-title">Ambil (H-1)</span>
        </div>
        <div class="portal-step-date">${escapeHtml(formatDateId(b.tgl_ambil))}</div>
      </div>
      <div class="portal-step ${stepClass(3)}">
        <div class="portal-step-head">
          <span class="portal-step-dot">${stage > 3 ? '✓' : '3'}</span>
          <span class="portal-step-title">Dipakai / Disewa</span>
        </div>
        <div class="portal-step-date">${escapeHtml(formatDateId(b.tgl_pakai))}</div>
      </div>
      <div class="portal-step ${stepClass(4)}">
        <div class="portal-step-head">
          <span class="portal-step-dot">${stage >= 4 ? '✓' : '4'}</span>
          <span class="portal-step-title">Kembali &amp; Selesai</span>
        </div>
        <div class="portal-step-date">${escapeHtml(formatDateId(b.tgl_kembali_aktual || b.tgl_kembali_rencana))}</div>
      </div>
    </div>
  `;

  const itemsHtml = (b.items || []).map(it => `
    <div class="portal-item-chip">
      ${escapeHtml(it.nama_produk)} <span class="portal-item-unit">(${escapeHtml(it.nama_unit)} • ${formatRupiah(it.subtotal)})</span>
    </div>
  `).join('') || `<div class="portal-item-chip">${escapeHtml(b.produk)}</div>`;

  return `
    <div class="portal-order-card">
      <div class="portal-order-top">
        <div>
          <div class="portal-order-code">
            <span class="portal-booking-num">#${String(b.no_booking).padStart(4, '0')}</span>
            <span class="portal-nota-num">${escapeHtml(b.no_nota || '-')}</span>
            <span class="portal-pill pill-zinc">${escapeHtml(b.sumber || 'Kasir')}</span>
          </div>
          <div style="font-size: 12.5px; color: #52525b; margin-top: 4px;">
            <strong>${escapeHtml(tr.label || '')}</strong> — ${escapeHtml(tr.description || '')}
          </div>
        </div>
        <div style="display: flex; gap: 6px; flex-wrap: wrap;">
          ${getStatusPillHtml(b)}
          ${getPayPillHtml(b)}
        </div>
      </div>

      ${stepperHtml}

      <div class="portal-order-body">
        <div class="portal-items-list">
          ${itemsHtml}
          <div style="font-size: 12px; color: #71717a; margin-top: 2px;">
            Ambil: <strong>${escapeHtml(formatDateId(b.tgl_ambil))}</strong> &bull;
            Pakai: <strong>${escapeHtml(formatDateId(b.tgl_pakai))}</strong> &bull;
            Kembali: <strong>${escapeHtml(formatDateId(b.tgl_kembali_rencana))}</strong>
          </div>
        </div>
        <div class="portal-order-finance">
          <div>
            <div style="font-size: 11.5px; color: #71717a;">Total Tagihan</div>
            <div class="portal-amount-total">${formatRupiah(b.total_tagihan)}</div>
          </div>
          <div style="font-size: 12px; color: #52525b;">
            Terbayar: <strong style="color:#059669;">${formatRupiah(b.total_terbayar)}</strong>
            ${b.sisa_tagihan > 0 ? ` • Sisa: <strong style="color:#b45309;">${formatRupiah(b.sisa_tagihan)}</strong>` : ''}
            ${b.total_denda > 0 ? ` • Denda: <strong style="color:#dc2626;">${formatRupiah(b.total_denda)}</strong>` : ''}
          </div>
          <button type="button" class="portal-btn-detail" onclick="openPortalOrderDetail(${b.id_booking})">
            Lihat Rincian &amp; Nota
          </button>
        </div>
      </div>
    </div>
  `;
}

function renderOverviewActiveList(activeList, allBookings) {
  const container = document.getElementById('portalOverviewActiveContainer');
  if (!container) return;
  if (activeList.length === 0) {
    container.innerHTML = `
      <div class="portal-empty-box">
        <h4>Tidak Ada Pesanan Aktif Saat Ini</h4>
        <p>${allBookings.length > 0 ? 'Semua pesanan sebelumnya sudah selesai. Buka menu History Pesanan untuk melihat arsip transaksi.' : 'Anda belum memiliki pesanan sewa busana di Galeri SBF.'}</p>
        <a href="/pelanggan/katalog" onclick="return navigatePortalMenu(event, 'katalog', '/pelanggan/katalog')" class="btn btn-primary" style="display: inline-flex; text-decoration: none; padding: 9px 18px;">Lihat Katalog &amp; Booking</a>
      </div>
    `;
    return;
  }
  container.innerHTML = activeList.slice(0, 3).map(b => renderOrderCard(b, true)).join('');
}

function renderTrackingList() {
  const container = document.getElementById('portalTrackingContainer');
  if (!container) return;
  const bookings = portalData.bookings || [];
  const active = bookings.filter(b => ['booking', 'diambil'].includes(b.status_sewa));

  if (active.length === 0) {
    container.innerHTML = `
      <div class="portal-empty-box">
        <h4>Tidak Ada Pesanan Aktif Saat Ini</h4>
        <p>${bookings.length > 0 ? 'Semua pesanan Anda sebelumnya sudah selesai. Cek menu History Pesanan atau mulai booking baru.' : 'Anda belum memiliki pesanan sewa busana di Galeri SBF.'}</p>
        <a href="/pelanggan/katalog" onclick="return navigatePortalMenu(event, 'katalog', '/pelanggan/katalog')" class="btn btn-primary" style="display: inline-flex; text-decoration: none; padding: 9px 18px;">Lihat Katalog &amp; Booking</a>
      </div>
    `;
    return;
  }

  container.innerHTML = active.map(b => renderOrderCard(b, true)).join('');
}

function renderHistoryList() {
  const container = document.getElementById('portalHistoryContainer');
  if (!container) return;
  const q = (document.getElementById('portalHistorySearch')?.value || '').trim().toLowerCase();
  const statusFilter = (document.getElementById('portalHistoryFilter')?.value || '').toLowerCase();

  let list = portalData.bookings || [];
  if (statusFilter) {
    list = list.filter(b => {
      if (statusFilter === 'selesai') return ['selesai', 'kembali'].includes(b.status_sewa);
      return b.status_sewa === statusFilter;
    });
  }
  if (q) {
    list = list.filter(b =>
      String(b.no_booking).toLowerCase().includes(q)
      || String(b.no_nota || '').toLowerCase().includes(q)
      || String(b.produk || '').toLowerCase().includes(q)
    );
  }

  if (list.length === 0) {
    container.innerHTML = `
      <div class="portal-empty-box">
        <h4>Riwayat Pesanan Tidak Ditemukan</h4>
        <p>Belum ada pesanan yang cocok dengan filter atau kata kunci Anda.</p>
      </div>
    `;
    return;
  }

  container.innerHTML = list.map(b => renderOrderCard(b, false)).join('');
}

function renderPaymentsList() {
  const tbody = document.getElementById('portalPaymentsBody');
  const summaryBox = document.getElementById('portalPaymentsSummaryBox');
  if (!tbody || !summaryBox) return;

  const payments = portalData.payments || [];
  const bookings = portalData.bookings || [];

  const unpaidBookings = bookings.filter(b => b.status_sewa !== 'dibatalkan' && (b.sisa_tagihan > 0 || b.sisa_denda > 0));
  if (unpaidBookings.length > 0) {
    summaryBox.innerHTML = `
      <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:12px; padding:12px 16px; font-size:12.5px; color:#92400e;">
        <strong>Tagihan Menunggu Pelunasan:</strong>
        ${unpaidBookings.map(b => `#${String(b.no_booking).padStart(4, '0')} (Sisa ${formatRupiah((b.sisa_tagihan || 0) + (b.sisa_denda || 0))})`).join(', ')}
        — dapat dibayarkan langsung di Galeri SBF saat pengambilan atau pengembalian.
      </div>
    `;
  } else {
    summaryBox.innerHTML = '';
  }

  if (payments.length === 0) {
    tbody.innerHTML = `
      <tr>
        <td colspan="6" style="text-align: center; padding: 36px 16px; color: #71717a;">
          Belum ada catatan transaksi pembayaran yang masuk ke kasir.
        </td>
      </tr>
    `;
    return;
  }

  tbody.innerHTML = payments.map(p => `
    <tr>
      <td style="font-weight: 700; color: #09090b;">${escapeHtml(p.no_bukti_bayar || '-')}</td>
      <td>
        <div style="font-weight: 600;">#${String(p.no_booking).padStart(4, '0')}</div>
        <div style="font-size: 11.5px; color: #71717a;">${escapeHtml(p.no_nota || '-')}</div>
      </td>
      <td>${escapeHtml(p.tgl_bayar || '-')}</td>
      <td><span class="portal-pill pill-zinc">${escapeHtml(p.jenis_pembayaran || '-')}</span></td>
      <td><span class="portal-pill pill-blue">${escapeHtml(p.metode_bayar || '-')}</span></td>
      <td style="text-align: right; font-weight: 700; color: #059669;">${formatRupiah(p.jumlah_bayar)}</td>
    </tr>
  `).join('');
}

function renderWaLogsList(logs) {
  const tbody = document.getElementById('portalWaLogsBody');
  if (!tbody) return;
  if (!logs || logs.length === 0) {
    tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:24px; color:#71717a;">Belum ada log notifikasi WhatsApp.</td></tr>';
    return;
  }
  tbody.innerHTML = logs.map(l => `
    <tr>
      <td>${escapeHtml(String(l.created_at || '-').replace('T', ' ').slice(0, 16))}</td>
      <td><span class="portal-pill pill-zinc">${escapeHtml(l.tipe || '-')}</span></td>
      <td>${escapeHtml(l.provider || '-')}</td>
      <td><span class="portal-pill ${l.status_kirim === 'sent' ? 'pill-emerald' : 'pill-amber'}">${escapeHtml(l.status_kirim || '-')}</span></td>
    </tr>
  `).join('');
}

function openPortalOrderDetail(idBooking) {
  const b = (portalData.bookings || []).find(item => Number(item.id_booking) === Number(idBooking));
  if (!b) return;

  document.getElementById('detailModalTitle').textContent = `Rincian Booking #${String(b.no_booking).padStart(4, '0')}`;
  document.getElementById('detailModalSubtitle').textContent = `${b.no_nota || '-'} • Sumber: ${b.sumber || 'Kasir'}`;

  const itemRows = (b.items || []).map(it => `
    <div style="display:flex; justify-content:space-between; gap:10px; padding:8px 0; border-bottom:1px dashed #e4e4e7; font-size:13px;">
      <div>
        <div style="font-weight:600; color:#09090b;">${escapeHtml(it.nama_produk)}</div>
        <div style="font-size:11.5px; color:#71717a;">${escapeHtml(it.nama_unit)} • Kondisi ambil: ${escapeHtml(it.kondisi_ambil || 'Baik')}${it.kondisi_kembali ? ' • Kembali: ' + escapeHtml(it.kondisi_kembali) : ''}</div>
      </div>
      <div style="font-weight:700;">${formatRupiah(it.subtotal)}</div>
    </div>
  `).join('');

  const payRows = (b.payments || []).length > 0
    ? b.payments.map(p => `
      <div style="display:flex; justify-content:space-between; font-size:12px; padding:5px 0; border-bottom:1px solid #f4f4f5;">
        <span>${escapeHtml(p.no_bukti_bayar)} (${escapeHtml(p.jenis_pembayaran)} • ${escapeHtml(p.metode_bayar)})</span>
        <strong style="color:#059669;">${formatRupiah(p.jumlah_bayar)}</strong>
      </div>
    `).join('')
    : '<div style="font-size:12px; color:#71717a;">Belum ada pembayaran tercatat di kasir.</div>';

  document.getElementById('portalDetailBody').innerHTML = `
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:12px;">
      ${getStatusPillHtml(b)}
      ${getPayPillHtml(b)}
    </div>
    <div style="background:#fafafa; border:1px solid #e4e4e7; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:12px;">
      <div><strong>Jadwal Ambil (H-1):</strong> ${escapeHtml(formatDateId(b.tgl_ambil))}</div>
      <div><strong>Hari Pemakaian:</strong> ${escapeHtml(formatDateId(b.tgl_pakai))}</div>
      <div><strong>Batas Kembali (H+1):</strong> ${escapeHtml(formatDateId(b.tgl_kembali_rencana))}</div>
      ${b.tgl_kembali_aktual ? `<div><strong>Dikembalikan Aktual:</strong> ${escapeHtml(formatDateId(b.tgl_kembali_aktual))}</div>` : ''}
    </div>
    <h4 style="margin:0 0 6px; font-size:13px; color:#09090b;">Daftar Busana</h4>
    <div style="margin-bottom:12px;">${itemRows}</div>
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:10px; padding:10px 12px; font-size:12.5px; margin-bottom:12px;">
      <div style="display:flex; justify-content:space-between;"><span>Total Tagihan Sewa:</span><strong>${formatRupiah(b.total_tagihan)}</strong></div>
      <div style="display:flex; justify-content:space-between;"><span>Sudah Dibayar:</span><strong style="color:#047857;">${formatRupiah(b.total_terbayar)}</strong></div>
      ${b.total_denda > 0 ? `<div style="display:flex; justify-content:space-between; color:#b91c1c;"><span>Total Denda:</span><strong>${formatRupiah(b.total_denda)}</strong></div>` : ''}
      <div style="display:flex; justify-content:space-between; border-top:1px dashed #86efac; margin-top:6px; padding-top:6px;">
        <span>Sisa Tagihan:</span><strong>${formatRupiah((b.sisa_tagihan || 0) + (b.sisa_denda || 0))}</strong>
      </div>
    </div>
    <h4 style="margin:0 0 6px; font-size:13px; color:#09090b;">Bukti Pembayaran</h4>
    <div>${payRows}</div>
  `;

  const waMsg = `Halo Galeri SBF Sanggara, saya ${portalData.customer?.nama_pelanggan || ''} ingin menanyakan Booking #${b.no_booking} (${b.no_nota}).`;
  document.getElementById('detailModalWaAdmin').href = `https://wa.me/6287782130481?text=${encodeURIComponent(waMsg)}`;
  document.getElementById('portalDetailOverlay').classList.add('active');
}

function closePortalDetailModal() {
  document.getElementById('portalDetailOverlay').classList.remove('active');
}

window.addEventListener('popstate', (e) => {
  if (window.PORTAL_PAGE_MODE === 'dashboard' && e.state?.menu) {
    setActivePortalMenu(e.state.menu, null);
  }
});

document.addEventListener('DOMContentLoaded', () => {
  if (window.PORTAL_PAGE_MODE === 'login') {
    trySyncExistingTokenFromLoginPage();
  } else {
    activePortalMenu = window.PORTAL_INITIAL_MENU || 'overview';
    setActivePortalMenu(activePortalMenu, null);
    loadCustomerPortal();
  }
});

// ================= KATALOG & BOOKING INSIDE PORTAL PELANGGAN =================
function portalToYmd(dt) {
  const y = dt.getFullYear();
  const m = String(dt.getMonth() + 1).padStart(2, '0');
  const d = String(dt.getDate()).padStart(2, '0');
  return `${y}-${m}-${d}`;
}

function initPortalBookingDefaults() {
  const tglEl = document.getElementById('portalBookingTglPakai');
  if (!tglEl) return;
  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);
  tglEl.min = portalToYmd(today);
  if (!tglEl.value) {
    tglEl.value = portalToYmd(tomorrow);
  }
  updatePortalScheduleHint();
}

function updatePortalScheduleHint() {
  const tglEl = document.getElementById('portalBookingTglPakai');
  const hintEl = document.getElementById('portalBookingScheduleHint');
  if (!tglEl || !hintEl || !tglEl.value) return;
  const parts = tglEl.value.split('-').map(Number);
  if (parts.length !== 3) return;
  const pakai = new Date(parts[0], parts[1] - 1, parts[2]);
  const ambil = new Date(pakai);
  ambil.setDate(ambil.getDate() - 1);
  const kembali = new Date(pakai);
  kembali.setDate(kembali.getDate() + 1);
  hintEl.textContent = `Jadwal Ambil: ${formatDateId(portalToYmd(ambil))} (H-1) • Batas Kembali: ${formatDateId(portalToYmd(kembali))} (H+1)`;
}

async function ensurePortalCatalogInitialized(forceReload = false) {
  initPortalBookingDefaults();
  if (portalCatalogLoaded && !forceReload) return;
  await loadPortalCatalogForDate();
}

async function loadPortalCatalogForDate(useInitialSsr = true) {
  if (useInitialSsr && Array.isArray(window.PORTAL_INITIAL_PRODUCTS) && window.PORTAL_INITIAL_PRODUCTS.length > 0) {
    portalCatalogProducts = window.PORTAL_INITIAL_PRODUCTS;
    portalCatalogCategories = Array.isArray(window.PORTAL_INITIAL_CATEGORIES) ? window.PORTAL_INITIAL_CATEGORIES : [];
    window.PORTAL_INITIAL_PRODUCTS = null;
    portalCatalogLoaded = true;
    populatePortalCategorySelect();
    renderPortalCatalog();
    populatePortalBookingProductSelect();
    return;
  }

  const tglPakai = document.getElementById('portalBookingTglPakai')?.value || '';
  const query = tglPakai ? `?tgl_pakai=${encodeURIComponent(tglPakai)}` : '';

  try {
    const [prodRes, catRes] = await Promise.all([
      fetch(`/api/kasir/produk${query}`, { headers: { 'Accept': 'application/json' } }),
      fetch('/api/kategori', { headers: { 'Accept': 'application/json' } })
    ]);

    const prodJson = await prodRes.json().catch(() => ({}));
    const catJson = await catRes.json().catch(() => ({}));

    if (prodRes.ok && Array.isArray(prodJson.data)) {
      portalCatalogProducts = prodJson.data;
    }
    if (catRes.ok && Array.isArray(catJson.data)) {
      portalCatalogCategories = catJson.data;
    }
    portalCatalogLoaded = true;

    populatePortalCategorySelect();
    renderPortalCatalog();
    populatePortalBookingProductSelect();
  } catch (err) {
    console.error('Portal catalog error:', err);
  }
}

function populatePortalCategorySelect() {
  const sel = document.getElementById('portalCatalogCategory');
  if (!sel) return;
  const prev = sel.value || 'all';
  sel.innerHTML = `<option value="all">Semua Kategori</option>` + portalCatalogCategories.map(c => `
    <option value="${escapeHtml(c.nama_kategori)}">${escapeHtml(c.nama_kategori)}</option>
  `).join('');
  sel.value = prev;
}

function renderPortalCatalog() {
  const grid = document.getElementById('portalCatalogGrid');
  if (!grid) return;

  const q = (document.getElementById('portalCatalogSearch')?.value || '').trim().toLowerCase();
  const cat = (document.getElementById('portalCatalogCategory')?.value || 'all').toLowerCase();

  let list = portalCatalogProducts || [];
  if (cat && cat !== 'all') {
    list = list.filter(p => String(p.kategori || '').toLowerCase() === cat);
  }
  if (q) {
    list = list.filter(p =>
      String(p.nama_produk || '').toLowerCase().includes(q)
      || String(p.kategori || '').toLowerCase().includes(q)
    );
  }

  if (list.length === 0) {
    grid.innerHTML = `<div class="portal-empty-box" style="grid-column: 1 / -1;"><h4>Koleksi Tidak Ditemukan</h4><p>Coba ubah kata kunci pencarian atau pilih kategori lain.</p></div>`;
    return;
  }

  grid.innerHTML = list.map(p => {
    const imgUrl = p.foto_url || '/image/logo.png';
    const ready = Number(p.stok_siap ?? 0);
    return `
      <div class="portal-catalog-card">
        <div class="portal-catalog-thumb">
          <img src="${escapeHtml(imgUrl)}" alt="${escapeHtml(p.nama_produk)}" loading="lazy" decoding="async">
        </div>
        <div class="portal-catalog-body">
          <div class="portal-catalog-meta">
            <span class="portal-pill pill-zinc">${escapeHtml(p.kategori || 'Koleksi')}</span>
            <span class="portal-pill ${ready > 0 ? 'pill-emerald' : 'pill-amber'}">${ready > 0 ? `${ready} Unit Siap` : 'Unit Penuh'}</span>
          </div>
          <h3 class="portal-catalog-title">${escapeHtml(p.nama_produk)}</h3>
          <div class="portal-catalog-price">${formatRupiah(p.harga_sewa)} <span style="font-size:11.5px; font-weight:500; color:#64748b;">/ sewa</span></div>
          <button type="button" class="btn btn-primary" style="margin-top:auto; width:100%; padding:9px 12px;" onclick="startPortalBookingForProduct(${Number(p.id_produk)})">
            Booking Busana Ini
          </button>
        </div>
      </div>
    `;
  }).join('');
}

function populatePortalBookingProductSelect(overrideId = null) {
  const sel = document.getElementById('portalBookingProductSelect');
  if (!sel) return;

  const targetId = overrideId || window.PORTAL_SELECTED_PRODUCT || sel.value || '';
  sel.innerHTML = `<option value="" disabled ${!targetId ? 'selected' : ''}>-- Pilih Koleksi Busana --</option>` + portalCatalogProducts.map(p => `
    <option value="${Number(p.id_produk)}" data-price="${Number(p.harga_sewa || 0)}">
      ${escapeHtml(p.nama_produk)} — ${formatRupiah(p.harga_sewa)} (${Number(p.stok_siap || 0)} siap)
    </option>
  `).join('');

  if (targetId && portalCatalogProducts.some(p => Number(p.id_produk) === Number(targetId))) {
    sel.value = String(targetId);
    window.PORTAL_SELECTED_PRODUCT = null;
  }

  onPortalBookingProductChange();
}

function onPortalBookingProductChange() {
  const sel = document.getElementById('portalBookingProductSelect');
  const unitSel = document.getElementById('portalBookingUnitSelect');
  const stockHint = document.getElementById('portalBookingStockHint');
  const idProduk = Number(sel?.value || 0);
  const prod = portalCatalogProducts.find(p => Number(p.id_produk) === idProduk);

  if (unitSel) {
    const units = prod?.available_units || [];
    unitSel.innerHTML = `<option value="">Otomatis pilihkan unit tersedia terbaik</option>` + units.map(u => `
      <option value="${Number(u.id_unit)}">${escapeHtml(u.nama_unit)} (${escapeHtml(u.kondisi || 'Baik')})</option>
    `).join('');
  }

  if (stockHint) {
    if (!prod) {
      stockHint.textContent = 'Ketersediaan unit dicek real-time untuk tanggal pemakaian Anda.';
      stockHint.style.color = '#64748b';
    } else if (Number(prod.stok_siap || 0) > 0) {
      stockHint.textContent = `Tersedia ${prod.stok_siap} dari ${prod.stok_total || prod.stok_siap} unit untuk tanggal pemakaian tersebut.`;
      stockHint.style.color = '#059669';
    } else {
      stockHint.textContent = 'Semua unit untuk tanggal ini sedang dipesan. Silakan pilih tanggal lain atau busana lain.';
      stockHint.style.color = '#b91c1c';
    }
  }

  calculatePortalBookingPrice();
}

function calculatePortalBookingPrice() {
  const sel = document.getElementById('portalBookingProductSelect');
  const opt = sel ? sel.options[sel.selectedIndex] : null;
  const rate = opt ? Number(opt.getAttribute('data-price') || 0) : 0;
  const method = document.getElementById('portalBookingPayMethod')?.value || 'dp';
  const total = method === 'dp' ? Math.round(rate * 0.25) : rate;

  const rateEl = document.getElementById('portalBookingRateVal');
  const payLabelEl = document.getElementById('portalBookingPayLabel');
  const totalEl = document.getElementById('portalBookingTotalVal');

  if (rateEl) rateEl.textContent = formatRupiah(rate);
  if (payLabelEl) payLabelEl.textContent = method === 'dp' ? 'Estimasi DP (25%)' : 'Pembayaran Penuh (100%)';
  if (totalEl) totalEl.textContent = formatRupiah(total);
}

async function onPortalBookingDateChange() {
  updatePortalScheduleHint();
  await loadPortalCatalogForDate(false);
}

function showPortalBookingAlert(msg) {
  const box = document.getElementById('portalBookingAlert');
  if (!box) return;
  if (!msg) {
    box.style.display = 'none';
    box.textContent = '';
    return;
  }
  box.textContent = msg;
  box.style.display = 'block';
}

function resetPortalBookingForm() {
  showPortalBookingAlert('');
  const wrap = document.getElementById('portalBookingFormWrap');
  const succ = document.getElementById('portalBookingSuccessBox');
  if (wrap) wrap.style.display = 'block';
  if (succ) succ.style.display = 'none';
}

async function startPortalBookingForProduct(idProduk) {
  resetPortalBookingForm();
  window.PORTAL_SELECTED_PRODUCT = idProduk;
  setActivePortalMenu('booking', '/pelanggan/booking');
  await ensurePortalCatalogInitialized();
  populatePortalBookingProductSelect(idProduk);
}

async function submitPortalBooking(e) {
  e.preventDefault();
  showPortalBookingAlert('');

  const tglPakai = document.getElementById('portalBookingTglPakai')?.value || '';
  const idProduk = Number(document.getElementById('portalBookingProductSelect')?.value || 0);
  const idUnitVal = document.getElementById('portalBookingUnitSelect')?.value || '';
  const opsiPembayaran = document.getElementById('portalBookingPayMethod')?.value || 'dp';
  const catatan = document.getElementById('portalBookingNotes')?.value.trim() || '';
  const waNotifEnabled = document.getElementById('portalBookingWaNotif')?.checked ?? true;

  if (!tglPakai || !idProduk) {
    showPortalBookingAlert('Silakan pilih tanggal pemakaian dan koleksi busana terlebih dahulu.');
    return;
  }

  const btn = document.getElementById('btnSubmitPortalBooking');
  const oldTxt = btn ? btn.textContent : '';
  if (btn) {
    btn.disabled = true;
    btn.textContent = 'Memproses Booking...';
  }

  try {
    const token = getToken();
    const headers = {
      'Content-Type': 'application/json',
      'Accept': 'application/json'
    };
    if (token) headers['Authorization'] = `Bearer ${token}`;

    const body = {
      id_produk: idProduk,
      tgl_pakai: tglPakai,
      opsi_pembayaran: opsiPembayaran,
      wa_notif_enabled: waNotifEnabled,
      catatan
    };
    if (idUnitVal) body.id_unit = Number(idUnitVal);

    const res = await fetch('/api/public/booking', {
      method: 'POST',
      headers,
      body: JSON.stringify(body)
    });
    const json = await res.json().catch(() => ({}));

    if (res.status === 401) {
      clearSession();
      window.location.href = window.PORTAL_LOGIN_URL || '/login';
      return;
    }

    if (!res.ok || json.status !== 'success') {
      showPortalBookingAlert(json.message || 'Booking gagal diproses. Silakan cek ketersediaan unit.');
      return;
    }

    const d = json.data || {};
    const wrap = document.getElementById('portalBookingFormWrap');
    const succ = document.getElementById('portalBookingSuccessBox');
    const meta = document.getElementById('portalBookingSuccessMeta');
    const waStatus = document.getElementById('portalBookingSuccessWa');
    const waLink = document.getElementById('portalBookingWaAdminLink');

    if (waStatus) {
      waStatus.textContent = d.wa_notification?.sent
        ? 'Notifikasi konfirmasi booking sudah dikirim ke WhatsApp Anda.'
        : 'Booking berhasil dicatat di sistem Galeri SBF.';
    }
    if (meta) {
      meta.innerHTML = `
        <div class="portal-summary-row"><span>No. Booking / Nota</span><strong>#${escapeHtml(d.no_booking)} &bull; ${escapeHtml(d.no_nota)}</strong></div>
        <div class="portal-summary-row"><span>Busana &amp; Unit</span><strong>${escapeHtml(d.produk)} (${escapeHtml(d.unit)})</strong></div>
        <div class="portal-summary-row"><span>Ambil (H-1) &rarr; Kembali (H+1)</span><strong>${escapeHtml(formatDateId(d.tgl_ambil))} s/d ${escapeHtml(formatDateId(d.tgl_kembali_rencana))}</strong></div>
        <div class="portal-summary-row"><span>Estimasi Bayar Awal</span><strong>${formatRupiah(d.estimasi_bayar_awal)}</strong></div>
      `;
    }
    if (waLink && d.admin_wa_link) waLink.href = d.admin_wa_link;
    if (wrap) wrap.style.display = 'none';
    if (succ) succ.style.display = 'block';

    await Promise.all([loadCustomerPortal(), loadPortalCatalogForDate(false)]);
  } catch (err) {
    showPortalBookingAlert('Terjadi gangguan jaringan saat memproses booking.');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.textContent = oldTxt;
    }
  }
}

window.togglePortalSidebar = togglePortalSidebar;
window.closeMobilePortalSidebar = closeMobilePortalSidebar;
window.renderPortalCatalog = renderPortalCatalog;
window.onPortalBookingDateChange = onPortalBookingDateChange;
window.onPortalBookingProductChange = onPortalBookingProductChange;
window.calculatePortalBookingPrice = calculatePortalBookingPrice;
window.startPortalBookingForProduct = startPortalBookingForProduct;
window.resetPortalBookingForm = resetPortalBookingForm;
window.submitPortalBooking = submitPortalBooking;
