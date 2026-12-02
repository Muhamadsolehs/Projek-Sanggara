/**
 * Sanggara Management System - Portal Pelanggan (/pelanggan)
 * Riwayat Pesanan, Riwayat Pembayaran, dan Live Tracking Penyewaan Customer
 */
'use strict';

const LS_CUST_TOKEN = 'sanggara_customer_token';
const LS_CUST_PROFILE = 'sanggara_customer_profile';

let portalAuthMode = 'login';
let portalPendingPhone = '';
let portalPendingPayload = null;
let portalData = {
  customer: null,
  summary: {},
  bookings: [],
  payments: [],
  wa_logs: []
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
    localStorage.setItem(LS_CUST_TOKEN, token);
    localStorage.setItem(LS_CUST_PROFILE, JSON.stringify(customer));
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
  box.className = `dialog-alert-box ${type === 'info' ? 'dialog-alert-info' : 'dialog-alert-error'}`;
  box.textContent = msg;
  box.style.display = 'block';
}

function switchPortalAuthMode(mode) {
  portalAuthMode = mode === 'register' ? 'register' : 'login';
  document.querySelectorAll('[data-portal-mode]').forEach(btn => {
    btn.classList.toggle('active', btn.getAttribute('data-portal-mode') === portalAuthMode);
  });
  const isReg = portalAuthMode === 'register';
  document.getElementById('portalRegNameWrap').style.display = isReg ? 'block' : 'none';
  document.getElementById('portalRegAddressWrap').style.display = isReg ? 'block' : 'none';
  document.getElementById('portalAuthName').required = isReg;
  showPortalAlert('');
}

function backPortalAuthForm() {
  document.getElementById('portalVerifyOtpForm').style.display = 'none';
  document.getElementById('portalRequestOtpForm').style.display = 'block';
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
  const origHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span>Mengirim Kode OTP...</span>';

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
    btn.innerHTML = origHtml;
  }
}

function renderPortalOtpState(json) {
  const d = json.data || {};
  const hint = document.getElementById('portalOtpHint');
  const banner = document.getElementById('portalOtpFallbackBanner');

  hint.textContent = `Kode OTP 6 digit telah dikirim ke WhatsApp ${d.masked_wa || portalPendingPhone} (berlaku 10 menit).`;
  if (d.gateway_sent) {
    showPortalAlert('Permintaan OTP telah dikirim ke WhatsApp Anda.', 'info');
    if (d.provider === 'meta_cloud_api' && !d.used_template && d.wa_business_link) {
      banner.innerHTML = `Belum masuk di WhatsApp? Kirim 1 chat ke <a href="${escapeHtml(d.wa_business_link)}" target="_blank" style="font-weight:700; color:#047857; text-decoration:underline;">WhatsApp Galeri (${escapeHtml(d.wa_business_phone || '+62 877-8213-0481')})</a> lalu klik Kirim Ulang OTP.`;
      banner.style.display = 'block';
    } else {
      banner.style.display = 'none';
    }
    return;
  }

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
  const origHtml = btn.innerHTML;
  btn.disabled = true;
  btn.innerHTML = '<span>Memverifikasi...</span>';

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
    await loadCustomerPortal();
  } catch (err) {
    showPortalAlert('Gagal memverifikasi kode OTP.');
  } finally {
    btn.disabled = false;
    btn.innerHTML = origHtml;
  }
}

function logoutPortalCustomer() {
  clearSession();
  backPortalAuthForm();
  document.getElementById('portalDashboardSection').style.display = 'none';
  document.getElementById('portalAuthSection').style.display = 'block';
}

async function loadCustomerPortal() {
  const token = getToken();
  const authSec = document.getElementById('portalAuthSection');
  const dashSec = document.getElementById('portalDashboardSection');

  if (!token) {
    authSec.style.display = 'block';
    dashSec.style.display = 'none';
    return;
  }

  try {
    const res = await fetch('/api/public/customer/status', {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      }
    });
    if (!res.ok) {
      clearSession();
      authSec.style.display = 'block';
      dashSec.style.display = 'none';
      return;
    }
    const json = await res.json();
    if (json.status !== 'success' || !json.data) {
      throw new Error('Data portal tidak tersedia');
    }

    portalData = json.data;
    saveSession(token, portalData.customer);
    authSec.style.display = 'none';
    dashSec.style.display = 'block';
    renderPortalDashboard();
  } catch (err) {
    console.error('Portal load error:', err);
    authSec.style.display = 'block';
    dashSec.style.display = 'none';
  }
}

async function refreshPortalData() {
  await loadCustomerPortal();
}

async function togglePortalWaNotif(checkboxEl) {
  const token = getToken();
  if (!token) return;
  const enabled = Boolean(checkboxEl.checked);
  try {
    const res = await fetch('/api/public/customer/notif-preference', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify({ wa_notif_enabled: enabled })
    });
    const json = await res.json();
    if (res.ok && json.data?.customer) {
      portalData.customer = json.data.customer;
      saveSession(token, portalData.customer);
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

  const nama = c.nama_pelanggan || 'Pelanggan';
  document.getElementById('portalCustAvatar').textContent = nama.trim().charAt(0).toUpperCase() || 'P';
  document.getElementById('portalCustName').textContent = nama;
  document.getElementById('portalCustCode').textContent = c.kode_pelanggan || '-';
  document.getElementById('portalCustAddressMeta').textContent = `${c.no_telepon || c.no_wa_normalized || '-'} • ${c.alamat_lengkap || c.nama_kecamatan || 'Purwakarta'}`;

  const toggleEl = document.getElementById('portalWaNotifToggle');
  if (toggleEl) toggleEl.checked = Boolean(c.wa_notif_enabled);

  document.getElementById('statTotalPesanan').textContent = sum.total_pesanan ?? bookings.length;
  document.getElementById('statPesananAktif').textContent = sum.pesanan_aktif ?? 0;
  document.getElementById('statTotalTerbayar').textContent = formatRupiah(sum.total_terbayar || 0);
  document.getElementById('statSisaTagihan').textContent = formatRupiah(sum.sisa_tagihan || 0);
  document.getElementById('statDendaSub').textContent = `Denda tercatat: ${formatRupiah(sum.total_denda || 0)}`;

  const activeList = bookings.filter(b => ['booking', 'diambil'].includes(b.status_sewa));
  document.getElementById('tabBadgeTracking').textContent = activeList.length;
  document.getElementById('tabBadgeHistory').textContent = bookings.length;
  document.getElementById('tabBadgePayments').textContent = payments.length;

  renderTrackingList();
  renderHistoryList();
  renderPaymentsList();
}

function switchPortalTab(tabName, btnEl) {
  document.querySelectorAll('[data-portal-tab]').forEach(b => b.classList.remove('active'));
  if (btnEl) btnEl.classList.add('active');
  document.getElementById('portalTabTracking').style.display = tabName === 'tracking' ? 'block' : 'none';
  document.getElementById('portalTabHistory').style.display = tabName === 'history' ? 'block' : 'none';
  document.getElementById('portalTabPayments').style.display = tabName === 'payments' ? 'block' : 'none';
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

function renderTrackingList() {
  const container = document.getElementById('portalTrackingContainer');
  const bookings = portalData.bookings || [];
  const active = bookings.filter(b => ['booking', 'diambil'].includes(b.status_sewa));

  if (active.length === 0) {
    container.innerHTML = `
      <div class="portal-empty-box">
        <h4>Tidak Ada Pesanan Aktif Saat Ini</h4>
        <p>${bookings.length > 0 ? 'Semua pesanan Anda sebelumnya sudah selesai. Cek tab History Pesanan atau mulai booking baru.' : 'Anda belum memiliki pesanan sewa busana di Galeri SBF.'}</p>
        <a href="/#katalog" class="btn-dialog-submit" style="display: inline-flex; text-decoration: none; padding: 9px 18px;">Booking Busana Sekarang</a>
      </div>
    `;
    return;
  }

  container.innerHTML = active.map(b => renderOrderCard(b, true)).join('');
}

function renderHistoryList() {
  const container = document.getElementById('portalHistoryContainer');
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

document.addEventListener('DOMContentLoaded', () => {
  loadCustomerPortal();
});
