/**
 * Sanggara Management System - Shared WhatsApp Verification & Notification Opt-In Widget
 * Digunakan di Tambah Pelanggan (Kasir), Tambah Pelanggan (Admin), dan Edit Pelanggan.
 */
(function () {
  'use strict';

  function getApiBase() {
    if (typeof SanggaraAPI !== 'undefined' && SanggaraAPI.baseUrl) {
      return SanggaraAPI.baseUrl;
    }
    return window.location.protocol === 'file:'
      ? 'http://127.0.0.1:8000/api'
      : `${window.location.origin}/api`;
  }

  function normalizeDigits(raw) {
    let d = String(raw || '').replace(/\D+/g, '');
    if (!d) return '';
    if (d.startsWith('0')) return '62' + d.slice(1);
    if (d.startsWith('8')) return '62' + d;
    return d;
  }

  function createWidget(opts) {
    const container = document.getElementById(opts.containerId);
    const phoneInput = document.getElementById(opts.phoneInputId);
    if (!container || !phoneInput) return null;

    const uid = opts.containerId;
    let verifiedNormalized = '';
    let isVerifiedState = false;

    container.innerHTML = `
      <div style="border: 1px solid #e4e4e7; border-radius: 10px; padding: 12px 14px; background: #fafafa; margin-top: 6px;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap;">
          <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
            <span id="${uid}_badge" style="display: inline-flex; align-items: center; gap: 5px; font-size: 11.5px; font-weight: 700; padding: 3px 9px; border-radius: 999px; background: #f4f4f5; color: #52525b; border: 1px solid #e4e4e7;">
              Belum Verifikasi WA
            </span>
            <span id="${uid}_hint" style="font-size: 11.5px; color: #71717a;">
              Verifikasi OTP untuk mengaktifkan notifikasi WA otomatis
            </span>
          </div>
          <button type="button" id="${uid}_btnSendOtp" style="padding: 6px 12px; border-radius: 8px; border: 1px solid #86efac; background: #f0fdf4; color: #15803d; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap;">
            Kirim OTP WA
          </button>
        </div>

        <div id="${uid}_otpRow" style="display: none; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #e4e4e7;">
          <div style="display: flex; gap: 8px; align-items: center; flex-wrap: wrap;">
            <input type="text" id="${uid}_otpInput" maxlength="6" inputmode="numeric" placeholder="Kode OTP 6 digit" style="flex: 1; min-width: 150px; height: 34px; padding: 0 10px; border: 1px solid #d4d4d8; border-radius: 8px; font-size: 13px; letter-spacing: 2px; font-weight: 700; background: #fff;">
            <button type="button" id="${uid}_btnVerifyOtp" style="height: 34px; padding: 0 14px; border-radius: 8px; border: none; background: #059669; color: #fff; font-size: 12px; font-weight: 600; cursor: pointer;">
              Verifikasi OTP
            </button>
          </div>
        </div>

        <div id="${uid}_statusBox" style="display: none; margin-top: 8px; font-size: 11.5px; line-height: 1.45; padding: 8px 10px; border-radius: 8px;"></div>

        <label style="display: flex; align-items: flex-start; gap: 8px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #e4e4e7; cursor: pointer; font-size: 12px; color: #18181b;">
          <input type="checkbox" id="${uid}_notifCheck" style="margin-top: 2px; width: 15px; height: 15px; accent-color: #059669;">
          <span>
            <strong>Aktifkan Notifikasi WhatsApp Booking</strong><br>
            <span style="color: #71717a; font-size: 11px;">Otomatis aktif setelah verifikasi OTP berhasil (atau aktifkan manual jika nomor sudah dikonfirmasi customer).</span>
          </span>
        </label>
      </div>
    `;

    const badgeEl = document.getElementById(`${uid}_badge`);
    const hintEl = document.getElementById(`${uid}_hint`);
    const btnSend = document.getElementById(`${uid}_btnSendOtp`);
    const otpRow = document.getElementById(`${uid}_otpRow`);
    const otpInput = document.getElementById(`${uid}_otpInput`);
    const btnVerify = document.getElementById(`${uid}_btnVerifyOtp`);
    const statusBox = document.getElementById(`${uid}_statusBox`);
    const notifCheck = document.getElementById(`${uid}_notifCheck`);

    function setBadge(verified, verifiedAtText = '') {
      isVerifiedState = Boolean(verified);
      if (isVerifiedState) {
        badgeEl.style.background = '#dcfce7';
        badgeEl.style.color = '#15803d';
        badgeEl.style.borderColor = '#86efac';
        badgeEl.textContent = '✓ WA Terverifikasi';
        hintEl.textContent = verifiedAtText ? `Terverifikasi (${verifiedAtText})` : 'Nomor WA aktif & terverifikasi';
        btnSend.textContent = 'Verifikasi Ulang';
      } else {
        badgeEl.style.background = '#f4f4f5';
        badgeEl.style.color = '#52525b';
        badgeEl.style.borderColor = '#e4e4e7';
        badgeEl.textContent = 'Belum Verifikasi WA';
        hintEl.textContent = 'Verifikasi OTP untuk mengaktifkan notifikasi WA otomatis';
        btnSend.textContent = 'Kirim OTP WA';
      }
    }

    function showStatus(html, tone = 'info') {
      if (!statusBox) return;
      if (!html) {
        statusBox.style.display = 'none';
        statusBox.innerHTML = '';
        return;
      }
      const styles = {
        success: { bg: '#ecfdf5', border: '#a7f3d0', color: '#065f46' },
        warning: { bg: '#fffbeb', border: '#fde68a', color: '#92400e' },
        danger: { bg: '#fef2f2', border: '#fecaca', color: '#991b1b' },
        info: { bg: '#f4f4f5', border: '#e4e4e7', color: '#3f3f46' }
      }[tone] || { bg: '#f4f4f5', border: '#e4e4e7', color: '#3f3f46' };

      statusBox.style.display = 'block';
      statusBox.style.background = styles.bg;
      statusBox.style.border = `1px solid ${styles.border}`;
      statusBox.style.color = styles.color;
      statusBox.innerHTML = html;
    }

    phoneInput.addEventListener('input', () => {
      const currNorm = normalizeDigits(phoneInput.value);
      if (verifiedNormalized && currNorm !== verifiedNormalized) {
        setBadge(false);
        otpRow.style.display = 'none';
        showStatus('Nomor telepon berubah — kirim ulang OTP untuk memverifikasi nomor baru.', 'info');
      }
    });

    btnSend.addEventListener('click', async () => {
      const rawPhone = phoneInput.value.trim();
      const nameInput = opts.nameInputId ? document.getElementById(opts.nameInputId) : null;
      const nama = nameInput ? nameInput.value.trim() : '';

      if (!rawPhone) {
        showStatus('Isi nomor WhatsApp customer terlebih dahulu sebelum mengirim OTP.', 'warning');
        phoneInput.focus();
        return;
      }
      if (!nama) {
        showStatus('Isi nama customer terlebih dahulu sebelum mengirim OTP.', 'warning');
        if (nameInput) nameInput.focus();
        return;
      }

      const origText = btnSend.textContent;
      btnSend.disabled = true;
      btnSend.textContent = 'Mengirim OTP...';
      showStatus('');

      const esc = typeof window.escapeHtml === 'function'
        ? window.escapeHtml
        : (s) => String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
      const safeWaLink = (url) => (typeof url === 'string' && /^https:\/\/wa\.me\//i.test(url)) ? esc(url) : '#';

      try {
        const res = await fetch(`${getApiBase()}/public/customer/request-otp`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({
            mode: 'register',
            no_wa: rawPhone,
            nama_pelanggan: nama
          })
        });
        const json = await res.json();
        const d = json.data || {};

        if (!res.ok) {
          showStatus(esc(json.message || 'Gagal mengirim OTP WhatsApp.'), 'danger');
          return;
        }

        otpRow.style.display = 'block';
        otpInput.value = '';
        otpInput.focus();

        if (d.gateway_sent) {
          if (d.provider === 'meta_cloud_api' && !d.used_template && d.wa_business_link) {
            showStatus(
              `Permintaan OTP 6 digit dikirim ke <strong>${esc(d.masked_wa || rawPhone)}</strong>. Jika chat belum masuk (nomor belum chat dalam 24 jam terakhir), `
              + `<a href="${safeWaLink(d.wa_business_link)}" target="_blank" rel="noopener" style="font-weight:700; color:#15803d; text-decoration:underline;">kirim 1 pesan pembuka ke ${esc(d.wa_business_phone || '+62 877-8213-0481')}</a> lalu klik <strong>Kirim OTP WA</strong> lagi.`,
              'warning'
            );
          } else {
            showStatus(`Kode OTP 6 digit telah dikirim ke WhatsApp <strong>${esc(d.masked_wa || rawPhone)}</strong>. Minta customer membacakan kodenya.`, 'success');
          }
        } else if (d.needs_customer_chat_first && d.wa_business_link) {
          showStatus(
            `Nomor customer belum pernah chat ke <strong>${esc(d.wa_business_phone || '+62 877-8213-0481')}</strong> dalam 24 jam terakhir. `
            + `<a href="${safeWaLink(d.wa_business_link)}" target="_blank" rel="noopener" style="font-weight:700; color:#15803d; text-decoration:underline;">Buka Link Chat WA Pembuka</a> lalu klik Kirim OTP lagi.`
            + (d.dev_otp ? ` <span style="display:block; margin-top:4px;">Kode dev lokal: <strong>${esc(d.dev_otp)}</strong></span>` : ''),
            'warning'
          );
        } else if (d.dev_otp) {
          showStatus(`Mode lokal/sandbox: gunakan kode OTP <strong>${esc(d.dev_otp)}</strong> untuk verifikasi.`, 'info');
        } else {
          showStatus(esc(json.message || 'Kode OTP dibuat. Masukkan 6 digit OTP untuk verifikasi.'), 'warning');
        }
      } catch (err) {
        showStatus('Gagal menghubungi server OTP: ' + esc(err.message || 'Kesalahan jaringan'), 'danger');
      } finally {
        btnSend.disabled = false;
        btnSend.textContent = origText;
      }
    });

    btnVerify.addEventListener('click', async () => {
      const rawPhone = phoneInput.value.trim();
      const otp = otpInput.value.trim();
      if (!/^\d{6}$/.test(otp)) {
        showStatus('Masukkan kode OTP 6 digit angka dengan benar.', 'warning');
        otpInput.focus();
        return;
      }

      btnVerify.disabled = true;
      btnVerify.textContent = 'Memeriksa...';

      try {
        const res = await fetch(`${getApiBase()}/public/customer/verify-otp`, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({
            no_wa: rawPhone,
            otp,
            wa_notif_enabled: true,
            verify_only: true
          })
        });
        const json = await res.json();
        if (!res.ok) {
          showStatus(esc(json.message || 'Kode OTP tidak sesuai.'), 'danger');
          return;
        }

        verifiedNormalized = normalizeDigits(rawPhone);
        setBadge(true);
        notifCheck.checked = true;
        otpRow.style.display = 'none';
        showStatus('Nomor WhatsApp berhasil diverifikasi & notifikasi WA otomatis diaktifkan!', 'success');
      } catch (err) {
        showStatus('Gagal memverifikasi OTP: ' + esc(err.message || 'Kesalahan jaringan'), 'danger');
      } finally {
        btnVerify.disabled = false;
        btnVerify.textContent = 'Verifikasi OTP';
      }
    });

    return {
      isVerified: () => isVerifiedState,
      isNotifEnabled: () => Boolean(notifCheck.checked),
      reset(state = {}) {
        const verified = Boolean(state.wa_verified || state.wa_verified_at);
        verifiedNormalized = verified ? normalizeDigits(state.no_wa_normalized || state.no_telepon || phoneInput.value) : '';
        setBadge(verified);
        notifCheck.checked = typeof state.wa_notif_enabled === 'boolean' ? state.wa_notif_enabled : verified;
        otpRow.style.display = 'none';
        otpInput.value = '';
        showStatus('');
      }
    };
  }

  window.SanggaraWaVerif = { create: createWidget };
})();
