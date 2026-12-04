<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="shortcut icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <link rel="icon" href="{{ asset('image/logo.png') }}" type="image/png">
  <title>Struk Pembayaran - Sanggara Bunda Febri</title>
  <link rel="stylesheet" href="{{ asset('css/global.css') }}">
  <link rel="stylesheet" href="{{ asset('css/nota.css') }}">
  <style id="notaPrintPageStyle">@page { size: 80mm auto; margin: 2.5mm; }</style>
  <script src="{{ asset('js/global.js') }}" defer></script>
  <script src="{{ asset('js/api.js') }}" defer></script>
  <script src="{{ asset('js/firebase-config.js') }}" defer></script>
  <script src="{{ asset('js/notifikasi.js') }}" defer></script>
</head>
<body>
  <!-- Header Bar -->
  <header class="app-header" style="justify-content: space-between; border-bottom: 1px solid var(--color-border-light);">
    <a href="{{ url('/kasir') }}" class="brand-logo" style="color: var(--color-primary); font-size: 22px;">sanggara<span>.</span></a>

    <div class="header-actions">
      <button class="btn-icon-badge" aria-label="Notifications">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>
        <span class="badge-dot"></span>
      </button>
      
      @include('partials.user-profile')
    </div>
  </header>

  <!-- Receipt Paper Section -->
  <div class="receipt-page-wrapper">
    <div class="receipt-paper-card" id="receiptPaperCard" data-paper="80mm">
      <!-- Receipt Brand Header -->
      <div class="receipt-header">
        <div class="receipt-brand-name">Sanggar Bunda Febri</div>
        <div class="receipt-brand-logo">SBF</div>
        <div class="receipt-city">Purwakarta</div>
        <div class="receipt-address">
          Galeri SBF<br>
          Jln. veteran gang keramik perum cihideung indah blok A 1
        </div>
        <div class="receipt-phone">081802238821</div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Metadata -->
      <div class="receipt-meta-grid">
        <div class="receipt-meta-row">
          <span class="meta-label">No Nota</span>
          <span class="meta-colon">:</span>
          <span class="meta-val" id="notaNum">CS/01/261116/0001</span>
        </div>
        <div class="receipt-meta-row">
          <span class="meta-label">Waktu</span>
          <span class="meta-colon">:</span>
          <span class="meta-val" id="notaTime">16 Nov 26 10:50</span>
        </div>
        <div class="receipt-meta-row">
          <span class="meta-label">No Urut</span>
          <span class="meta-colon">:</span>
          <span class="meta-val" id="bookingNum">1</span>
        </div>
        <div class="receipt-meta-row">
          <span class="meta-label">Kasir</span>
          <span class="meta-colon">:</span>
          <span class="meta-val" id="kasirName">Ahmad Rivaldy</span>
        </div>
        <div class="receipt-meta-row">
          <span class="meta-label">Customer</span>
          <span class="meta-colon">:</span>
          <span class="meta-val" id="customerName">Cordelia</span>
        </div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Rincian Item Barang -->
      <div class="receipt-items-list" id="receiptItemsList">
        <div class="receipt-item-block">
          <span class="receipt-item-name">Baju Tari Jaipong Daun Asih (Atasan)</span>
          <div class="receipt-item-calc">
            <span>1x @60.000</span>
            <span>60.000</span>
          </div>
        </div>
        <div class="receipt-item-block">
          <span class="receipt-item-name">Kain Sinjang Jaipong Prada Emas</span>
          <div class="receipt-item-calc">
            <span>1x @30.000</span>
            <span>30.000</span>
          </div>
        </div>
        <div class="receipt-item-block">
          <span class="receipt-item-name">Aksesoris Siger Sunda & Kembang Goyang</span>
          <div class="receipt-item-calc">
            <span>1x @20.000</span>
            <span>20.000</span>
          </div>
        </div>
        <div class="receipt-item-block">
          <span class="receipt-item-name">Paket Kostum Tambahan & Selendang</span>
          <div class="receipt-item-calc">
            <span>1x @265.000</span>
            <span>265.000</span>
          </div>
        </div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Calculation Table -->
      <div class="receipt-calc-table" id="calcTableContainer">
        <div class="receipt-calc-row">
          <span id="subtotalLabel">Subtotal 4 Produk</span>
          <span id="subtotalVal">375.000</span>
        </div>
        <div class="receipt-calc-row bold-row">
          <span>Total Harga Sewa</span>
          <span id="totalSewaVal">375.000</span>
        </div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Status Highlight Box (Green tint container in screenshot) -->
      <div class="receipt-status-card" id="statusCardBox">
        <div class="receipt-calc-row" id="statusPembayaranRow">
          <span>Status Pembayaran</span>
          <span class="badge-lunas-receipt">LUNAS 100%</span>
        </div>
        <div class="receipt-calc-row" id="dpTerbayarRow">
          <span>DP Terbayar Sebelumnya</span>
          <span id="dpTerbayarVal">Rp 93.750</span>
        </div>
        <div class="receipt-calc-row" id="pelunasanHariIniRow">
          <span>Pelunasan Hari Ini</span>
          <span id="pelunasanHariIniVal">+ Rp 281.250</span>
        </div>
        <div class="receipt-calc-row sisa-bayar-row" id="sisaBayarRow">
          <span id="sisaBayarLabel">SISA BAYAR (PELUNASAN)</span>
          <span id="sisaBayarVal" class="sisa-bayar-lunas">Rp 0 (LUNAS)</span>
        </div>
        <div class="sisa-bayar-note" id="sisaBayarNote" style="display: none;">*Wajib dilunasi saat pengambilan kostum</div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Payment Breakdown -->
      <div class="receipt-calc-table">
        <div class="receipt-calc-row" id="rowMetodeDp" style="display: none;">
          <span id="paymentDpMethodLabel">Metode Bayar DP</span>
          <span id="dpReceivedMethodVal">Tunai (Cash)</span>
        </div>
        <div class="receipt-calc-row">
          <span id="paymentMethodLabel">Metode Pelunasan</span>
          <span id="tunaiReceivedVal">Tunai (Cash)</span>
        </div>
        <div class="receipt-calc-row">
          <span>Uang Diterima</span>
          <span id="totalReceivedVal">300.000</span>
        </div>
        <div class="receipt-calc-row">
          <span>Kembalian Customer</span>
          <span id="kembalianVal">18.750</span>
        </div>
        <div class="receipt-calc-row bold-row" id="totalBersihRow" style="margin-top: 2px;">
          <span>Total Bersih Terbayar</span>
          <span id="totalBersihVal">375.000</span>
        </div>
      </div>

      <hr class="receipt-dashed-line">

      <!-- Policy Info -->
      <div class="receipt-policy-box" id="policyBox">
        Pastikan Pesanan Anda Sudah Sesuai. Pembayaran telah Lunas 100%. Pengembalian sewa tepat waktu maksimal H+3 dari hari pemakaian acara.
      </div>

      <!-- Socials -->
      <div class="receipt-socials">
        youtube: sanggarbundafebri<br>
        instagram: sewakostumpurwakarta
      </div>

      <!-- Footer Stamp -->
      <div class="receipt-stamp-footer">
        <span id="footerPaymentStatus">Terbayar (DP) 16 Nov 26 14 13</span><br>
        <span id="footerPrinter">dicetak: Ahmad Rivaldy</span>
      </div>
    </div>

    <!-- Action Buttons below paper -->
    <div class="receipt-actions-container">
      <div class="receipt-actions-row">
        <select id="notaPaperSizeSelect" class="receipt-paper-size-select" onchange="setNotaPaperSize(this.value)" aria-label="Ukuran Kertas Nota">
          <option value="80mm" selected>Kertas 80mm (Standar)</option>
          <option value="58mm">Kertas 58mm (Mini)</option>
        </select>

        <button type="button" class="btn-print-receipt" onclick="printNotaReceipt()">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"></polyline><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><rect x="6" y="14" width="12" height="8"></rect></svg>
          <span>Cetak Struk SBF</span>
        </button>
      </div>

      <div class="receipt-actions-row">
        <button type="button" id="btnKirimWaNota" class="btn-back-kasir btn-wa-nota" style="display: none;" onclick="kirimWaDariNota()">
          <span>Kirim Notif WA Customer</span>
        </button>

        <a href="#" id="btnSwitchReceiptType" class="btn-back-kasir btn-switch-nota" style="display: none;">
          <span id="btnSwitchReceiptLabel">Lihat Nota Lainnya</span>
        </a>

        <a href="{{ url('/data-nota') }}" class="btn-back-kasir btn-nota-back">
          <span>Kembali</span>
        </a>
      </div>

      <div id="notaWaStatusBox" class="nota-wa-status-box" style="display: none;"></div>
    </div>
  </div>

  <!-- Dynamic Receipt Hydration Script -->
  <script>
    let activeViewType = null;
    let activeNotaBookingId = null;

    function setNotaPaperSize(size) {
      const normalized = size === '58mm' ? '58mm' : '80mm';
      const card = document.getElementById('receiptPaperCard');
      const select = document.getElementById('notaPaperSizeSelect');
      const styleEl = document.getElementById('notaPrintPageStyle');

      if (card) card.setAttribute('data-paper', normalized);
      if (select && select.value !== normalized) select.value = normalized;
      if (styleEl) {
        styleEl.textContent = normalized === '58mm'
          ? '@page { size: 58mm auto; margin: 2mm; }'
          : '@page { size: 80mm auto; margin: 2.5mm; }';
      }
      try {
        localStorage.setItem('sanggara_nota_paper_size', normalized);
      } catch (e) {}
    }

    function printNotaReceipt() {
      const select = document.getElementById('notaPaperSizeSelect');
      setNotaPaperSize(select ? select.value : '80mm');
      window.print();
    }

    window.addEventListener('DOMContentLoaded', () => {
      try {
        const savedSize = localStorage.getItem('sanggara_nota_paper_size');
        if (savedSize === '58mm' || savedSize === '80mm') {
          setNotaPaperSize(savedSize);
        } else {
          setNotaPaperSize('80mm');
        }
      } catch (e) {
        setNotaPaperSize('80mm');
      }
      const urlParams = new URLSearchParams(window.location.search);
      const bookingId = urlParams.get('id');
      activeViewType = (urlParams.get('type') || '').toLowerCase() || null;

      // 1. Jika ada parameter ?id=... muat langsung data real dari Laravel API
      if (bookingId) {
        activeNotaBookingId = Number(bookingId) || bookingId;
        try {
          const stored = JSON.parse(localStorage.getItem('sanggara_current_order') || 'null');
          if (stored && String(stored.idBooking) === String(bookingId) && stored.waNotification) {
            renderWaStatusNota(stored.waNotification);
          }
        } catch (e) {}
        loadNotaFromApi(bookingId);
        return;
      }

      // 2. Jika ada data transaksi aktif di localStorage (setelah checkout dari kasir)
      const stored = localStorage.getItem('sanggara_current_order');
      if (stored && !activeViewType) {
        try {
          const order = JSON.parse(stored);
          if (order && order.items && order.items.length > 0) {
            renderFromOrder(order);
            return;
          }
        } catch (e) {}
      }

      // 3. Fallback: muat transaksi terbaru dari database API
      loadNotaFromApi('latest');
    });

    async function loadNotaFromApi(id) {
      try {
        const res = await SanggaraAPI.getNotaDetail(id);
        if (res.status === 'success' && res.data) {
          renderReceiptFromApiData(res.data, activeViewType);
        } else {
          fallbackFromLocalStorageOrOrder();
        }
      } catch (err) {
        console.warn('API getNotaDetail fallback:', err);
        fallbackFromLocalStorageOrOrder();
      }
    }

    function fallbackFromLocalStorageOrOrder() {
      const stored = localStorage.getItem('sanggara_current_order');
      if (stored) {
        try {
          const order = JSON.parse(stored);
          if (order && order.items && order.items.length > 0) {
            renderFromOrder(order);
            return;
          }
        } catch (e) {}
      }
    }

    function renderReceiptFromApiData(data, viewType = null) {
      const hasDpFlow = Boolean(data.has_dp_flow || data.opsi_pembayaran === 'dp' || data.is_dua_metode);
      const hasPelunasan = Boolean(data.has_pelunasan || data.status_pembayaran === 'LUNAS');
      const forceDpView = (viewType === 'dp') && hasDpFlow;
      const isLunasView = !forceDpView && (data.status_pembayaran === 'LUNAS' || data.sisa_bayar <= 0);

      const dpDetail = data.pembayaran_dp_detail || null;
      const pelunasanDetail = data.pembayaran_pelunasan_detail || null;

      document.getElementById('customerName').textContent = data.customer || 'Pelanggan';
      document.getElementById('notaNum').textContent = (data.no_nota || '-') + (forceDpView ? ' (DP)' : '');
      document.getElementById('notaTime').textContent = forceDpView
        ? ((dpDetail && dpDetail.waktu) || data.waktu || '-')
        : ((pelunasanDetail && pelunasanDetail.waktu) || data.waktu || '-');
      document.getElementById('bookingNum').textContent = data.no_booking || '1';
      document.getElementById('kasirName').textContent = data.kasir || @json(auth()->user()?->nama_lengkap ?? 'Kasir SBF');

      const itemsContainer = document.getElementById('receiptItemsList');
      itemsContainer.innerHTML = '';

      if (data.items && data.items.length > 0) {
        data.items.forEach(it => {
          const block = document.createElement('div');
          block.className = 'receipt-item-block';
          block.innerHTML = `
            <span class="receipt-item-name">${escapeHtml(it.nama_produk)}</span>
            <div class="receipt-item-calc">
              <span>${Number(it.jumlah || 1)}x @${escapeHtml(it.harga_formatted)}</span>
              <span>${escapeHtml(it.subtotal_formatted)}</span>
            </div>
          `;
          itemsContainer.appendChild(block);
        });
      }

      document.getElementById('subtotalLabel').textContent = `Subtotal ${data.total_items_count || (data.items ? data.items.length : 1)} Produk`;
      document.getElementById('subtotalVal').textContent = data.subtotal_formatted;
      document.getElementById('totalSewaVal').textContent = data.total_harga_sewa_formatted;

      if (isLunasView) {
        document.getElementById('statusPembayaranRow').style.display = 'flex';
        const badgeLunas = document.getElementById('statusPembayaranRow').querySelector('.badge-lunas-receipt');
        if (badgeLunas) {
          badgeLunas.textContent = 'LUNAS 100%';
          badgeLunas.className = 'badge-lunas-receipt';
        }

        const hasPriorDp = hasDpFlow || (data.riwayat_pembayaran && data.riwayat_pembayaran.length > 1);

        if (hasPriorDp) {
          document.getElementById('dpTerbayarRow').style.display = 'flex';
          document.getElementById('dpTerbayarRow').querySelector('span:first-child').textContent = 'DP Terbayar Sebelumnya';
          document.getElementById('dpTerbayarVal').textContent = data.total_dp_formatted;

          document.getElementById('pelunasanHariIniRow').style.display = 'flex';
          document.getElementById('pelunasanHariIniRow').querySelector('span:first-child').textContent = 'Pelunasan Hari Ini';
          const pelunasanVal = pelunasanDetail ? pelunasanDetail.nominal : Math.max(0, data.total_harga_sewa - data.total_dp);
          document.getElementById('pelunasanHariIniVal').textContent = '+ Rp ' + Number(pelunasanVal).toLocaleString('id-ID');
        } else {
          document.getElementById('dpTerbayarRow').style.display = 'none';
          document.getElementById('pelunasanHariIniRow').style.display = 'none';
        }

        document.getElementById('sisaBayarLabel').textContent = 'SISA BAYAR (PELUNASAN)';
        document.getElementById('sisaBayarVal').textContent = 'Rp 0 (LUNAS)';
        document.getElementById('sisaBayarVal').className = 'sisa-bayar-lunas';
        document.getElementById('sisaBayarNote').style.display = 'none';

        const rowDp = document.getElementById('rowMetodeDp');
        if (hasPriorDp && (data.metode_bayar_dp || data.metode_bayar_pelunasan)) {
          if (rowDp) {
            rowDp.style.display = 'flex';
            document.getElementById('paymentDpMethodLabel').textContent = 'Metode Bayar DP';
            const mDp = (data.metode_bayar_dp || 'TUNAI').toUpperCase();
            document.getElementById('dpReceivedMethodVal').textContent = mDp + (mDp === 'TUNAI' ? ' (Cash)' : '');
          }
          document.getElementById('paymentMethodLabel').textContent = 'Metode Pelunasan';
          const mPel = (data.metode_bayar_pelunasan || (pelunasanDetail && pelunasanDetail.metode) || data.metode_bayar || 'TUNAI').toUpperCase();
          document.getElementById('tunaiReceivedVal').textContent = mPel + (mPel === 'TUNAI' ? ' (Cash)' : '');
        } else {
          if (rowDp) rowDp.style.display = 'none';
          document.getElementById('paymentMethodLabel').textContent = 'Metode Pembayaran';
          const metodeStr = (data.metode_bayar || 'Tunai').toUpperCase();
          document.getElementById('tunaiReceivedVal').textContent = metodeStr + (metodeStr === 'TUNAI' ? ' (Cash)' : '');
        }

        document.getElementById('totalReceivedVal').textContent = pelunasanDetail ? pelunasanDetail.uang_diterima_formatted : data.uang_diterima_formatted;
        document.getElementById('kembalianVal').textContent = pelunasanDetail ? pelunasanDetail.kembalian_formatted : data.kembalian_formatted;
        document.getElementById('totalBersihRow').style.display = 'flex';
        document.getElementById('totalBersihVal').textContent = data.total_bersih_terbayar_formatted;

        document.getElementById('policyBox').innerHTML = `Pastikan Pesanan Anda Sudah Sesuai. Pembayaran telah Lunas 100%. Pengembalian sewa tepat waktu maksimal 1 hari setelah hari pemakaian acara (H+1).`;
        const lunasTime = (pelunasanDetail && pelunasanDetail.waktu) || data.waktu || '';
        document.getElementById('footerPaymentStatus').textContent = `Terbayar (LUNAS) ${lunasTime}`;
      } else {
        // Tampilan Nota DP (baik yang masih status DP maupun yang sudah lunas tapi melihat nota DP awal)
        const dpNom = dpDetail ? dpDetail.nominal : data.total_dp;
        const sisaSaatDp = Math.max(0, (data.total_harga_sewa || 0) - dpNom);

        document.getElementById('statusPembayaranRow').style.display = 'none';

        document.getElementById('dpTerbayarRow').style.display = 'flex';
        document.getElementById('dpTerbayarRow').querySelector('span:first-child').textContent = 'DP Sewa (25%)';
        document.getElementById('dpTerbayarVal').textContent = 'Rp ' + Number(dpNom).toLocaleString('id-ID');

        document.getElementById('pelunasanHariIniRow').style.display = 'flex';
        document.getElementById('pelunasanHariIniRow').querySelector('span:first-child').textContent = 'Total Tagihan Saat Ini';
        document.getElementById('pelunasanHariIniVal').textContent = 'Rp ' + Number(dpNom).toLocaleString('id-ID');

        document.getElementById('sisaBayarLabel').textContent = 'SISA BAYAR (Pelunasan)';
        document.getElementById('sisaBayarVal').textContent = 'Rp ' + Number(sisaSaatDp).toLocaleString('id-ID');
        document.getElementById('sisaBayarVal').className = '';
        document.getElementById('sisaBayarNote').style.display = 'block';

        const rowDp = document.getElementById('rowMetodeDp');
        if (rowDp) rowDp.style.display = 'none';

        const metodeDpStr = ((dpDetail && dpDetail.metode) || data.metode_bayar_dp || data.metode_bayar || 'TUNAI').toUpperCase();
        document.getElementById('paymentMethodLabel').textContent = 'Metode Bayar DP';
        document.getElementById('tunaiReceivedVal').textContent = metodeDpStr + (metodeDpStr === 'TUNAI' ? ' (Cash)' : '');
        document.getElementById('totalReceivedVal').textContent = dpDetail ? dpDetail.uang_diterima_formatted : data.uang_diterima_formatted;
        document.getElementById('kembalianVal').textContent = dpDetail ? dpDetail.kembalian_formatted : data.kembalian_formatted;
        document.getElementById('totalBersihRow').style.display = 'none';

        document.getElementById('policyBox').innerHTML = `Pastikan Pesanan Anda Sudah Sesuai &amp;<br>Untuk DP 100% Tidak Dapat Dikembalikan<br>Apabila Pesanan dibatalkan. Sisa sewa<br>wajib dilunasi saat pengambilan barang.`;
        const dpTime = (dpDetail && dpDetail.waktu) || data.waktu || '';
        document.getElementById('footerPaymentStatus').textContent = `Terbayar (DP) ${dpTime}`;
      }

      // Tombol switch cepat antara Nota DP <-> Nota Pelunasan
      const switchBtn = document.getElementById('btnSwitchReceiptType');
      const switchLbl = document.getElementById('btnSwitchReceiptLabel');
      if (switchBtn && switchLbl && hasDpFlow && hasPelunasan) {
        if (forceDpView) {
          switchBtn.style.display = 'inline-flex';
          switchBtn.href = `{{ url('/nota') }}?id=${data.id_booking}&type=pelunasan`;
          switchLbl.textContent = 'Lihat Nota Pelunasan';
        } else if (isLunasView) {
          switchBtn.style.display = 'inline-flex';
          switchBtn.href = `{{ url('/nota') }}?id=${data.id_booking}&type=dp`;
          switchLbl.textContent = 'Lihat Nota DP';
        }
      } else if (switchBtn) {
        switchBtn.style.display = 'none';
      }

      const footerPrinter = document.getElementById('footerPrinter');
      if (footerPrinter) {
        footerPrinter.textContent = `dicetak: ${data.kasir || @json(auth()->user()?->nama_lengkap ?? 'Kasir SBF')}`;
      }

      if (data.id_booking) {
        activeNotaBookingId = data.id_booking;
        const btnWa = document.getElementById('btnKirimWaNota');
        if (btnWa) btnWa.style.display = 'inline-flex';
      }
    }

    function renderWaStatusNota(waInfo) {
      const box = document.getElementById('notaWaStatusBox');
      if (!box || !waInfo || waInfo.status_kirim === 'skipped') return;
      box.style.display = 'block';

      const safeWaUrl = (url) => (typeof url === 'string' && /^https:\/\/wa\.me\//i.test(url)) ? escapeHtml(url) : '#';
      if (waInfo.sent) {
        box.style.background = '#ecfdf5';
        box.style.borderColor = '#a7f3d0';
        box.style.color = '#065f46';
        box.innerHTML = `Notifikasi WhatsApp otomatis berhasil dikirim ke nomor customer (<strong>+${escapeHtml(waInfo.target || '')}</strong>).`;
      } else if (waInfo.needs_customer_chat_first) {
        box.style.background = '#fffbeb';
        box.style.borderColor = '#fde68a';
        box.style.color = '#92400e';
        const manualLink = waInfo.wa_link ? `<a href="${safeWaUrl(waInfo.wa_link)}" target="_blank" rel="noopener" style="font-weight:700; color:#15803d; text-decoration:underline;">Kirim via WA Manual</a>` : '';
        box.innerHTML = `Nomor customer (<strong>+${escapeHtml(waInfo.target || '')}</strong>) belum mengirim chat pembuka ke <strong>${escapeHtml(waInfo.wa_business_phone || '+62 877-8213-0481')}</strong> dalam 24 jam terakhir. ${manualLink}`;
      } else {
        box.style.background = '#f8fafc';
        box.style.borderColor = '#e2e8f0';
        box.style.color = '#475569';
        const manualLink = waInfo.wa_link ? `<a href="${safeWaUrl(waInfo.wa_link)}" target="_blank" rel="noopener" style="font-weight:700; color:#15803d; text-decoration:underline;">Kirim via WA Web/App</a>` : '';
        box.innerHTML = `Status notif WA otomatis: <strong>${escapeHtml(waInfo.status_kirim || 'pending')}</strong>. ${manualLink}`;
      }
    }

    async function kirimWaDariNota() {
      if (!activeNotaBookingId) return;
      const btn = document.getElementById('btnKirimWaNota');
      const lbl = btn ? btn.querySelector('span') : null;
      try {
        if (btn) btn.disabled = true;
        if (lbl) lbl.textContent = 'Mengirim WA...';
        const res = await SanggaraAPI.kirimWaBooking(activeNotaBookingId, '', 'konfirmasi_booking');
        if (res && res.data) {
          renderWaStatusNota(res.data);
          if (res.data.sent && lbl) {
            lbl.textContent = 'WA Terkirim';
            return;
          }
        }
      } catch (err) {
        alert('Gagal mengirim notifikasi WA: ' + (err.message || 'Kesalahan jaringan'));
      } finally {
        if (btn) btn.disabled = false;
        if (lbl && lbl.textContent === 'Mengirim WA...') lbl.textContent = 'Kirim Notif WA Customer';
      }
    }

    function renderFromOrder(order) {
      if (!order) return;
      const defaultKasir = @json(auth()->user()?->nama_lengkap ?? 'Kasir SBF');
      document.getElementById('customerName').textContent = order.customerName || order.customer || 'Pelanggan';
      document.getElementById('notaNum').textContent = order.noNota || ('CS/01/' + Date.now().toString().slice(-6));
      document.getElementById('notaTime').textContent = order.date || new Date().toLocaleString('id-ID');
      document.getElementById('bookingNum').textContent = order.noBooking || '1';
      document.getElementById('kasirName').textContent = order.kasir || defaultKasir;

      const itemsContainer = document.getElementById('receiptItemsList');
      itemsContainer.innerHTML = '';

      if (order.items && order.items.length > 0) {
        order.items.forEach(it => {
          const block = document.createElement('div');
          block.className = 'receipt-item-block';
          const qty = it.qty || 1;
          const price = Number(it.price) || 0;
          const sub = price * qty;
          block.innerHTML = `
            <span class="receipt-item-name">${escapeHtml(it.name || it.nama_produk)}</span>
            <div class="receipt-item-calc">
              <span>${Number(qty)}x @${Number(price).toLocaleString('id-ID')}</span>
              <span>${Number(sub).toLocaleString('id-ID')}</span>
            </div>
          `;
          itemsContainer.appendChild(block);
        });
      }

      const totalItems = (order.items || []).length;
      const subtotal = Number(order.subtotal) || 0;
      document.getElementById('subtotalLabel').textContent = `Subtotal ${totalItems} Produk`;
      document.getElementById('subtotalVal').textContent = subtotal.toLocaleString('id-ID');
      document.getElementById('totalSewaVal').textContent = subtotal.toLocaleString('id-ID');

      const isLunas = !order.isDp;
      const cashReceived = Number(order.cashReceived) || (order.isDp ? order.dpAmount : subtotal);
      const kembalian = Number(order.kembalian) || Math.max(0, cashReceived - (order.isDp ? order.dpAmount : subtotal));
      const metode = (order.metode || 'Tunai').toUpperCase();

      if (isLunas) {
        document.getElementById('statusPembayaranRow').style.display = 'flex';
        const badgeLunas = document.getElementById('statusPembayaranRow').querySelector('.badge-lunas-receipt');
        if (badgeLunas) {
          badgeLunas.textContent = 'LUNAS 100%';
          badgeLunas.className = 'badge-lunas-receipt';
        }
        document.getElementById('dpTerbayarRow').style.display = 'none';
        document.getElementById('pelunasanHariIniRow').style.display = 'none';

        document.getElementById('sisaBayarLabel').textContent = 'SISA BAYAR (PELUNASAN)';
        document.getElementById('sisaBayarVal').textContent = 'Rp 0 (LUNAS)';
        document.getElementById('sisaBayarVal').className = 'sisa-bayar-lunas';
        document.getElementById('sisaBayarNote').style.display = 'none';

        document.getElementById('paymentMethodLabel').textContent = 'Metode Pembayaran';
        document.getElementById('tunaiReceivedVal').textContent = metode + (metode === 'TUNAI' ? ' (Cash)' : '');
        document.getElementById('totalReceivedVal').textContent = cashReceived.toLocaleString('id-ID');
        document.getElementById('kembalianVal').textContent = kembalian.toLocaleString('id-ID');
        document.getElementById('totalBersihRow').style.display = 'flex';
        document.getElementById('totalBersihVal').textContent = subtotal.toLocaleString('id-ID');

        document.getElementById('policyBox').innerHTML = `Pastikan Pesanan Anda Sudah Sesuai. Pembayaran telah Lunas 100%. Pengembalian sewa tepat waktu maksimal 1 hari setelah hari pemakaian acara (H+1).`;
        document.getElementById('footerPaymentStatus').textContent = `Terbayar (LUNAS) ${order.date || ''}`;
      } else {
        document.getElementById('statusPembayaranRow').style.display = 'none';
        document.getElementById('dpTerbayarRow').style.display = 'flex';
        document.getElementById('dpTerbayarRow').querySelector('span:first-child').textContent = 'DP Sewa (25%)';
        document.getElementById('dpTerbayarVal').textContent = Number(order.dpAmount).toLocaleString('id-ID');

        document.getElementById('pelunasanHariIniRow').style.display = 'flex';
        document.getElementById('pelunasanHariIniRow').querySelector('span:first-child').textContent = 'Total Tagihan Saat Ini';
        document.getElementById('pelunasanHariIniVal').textContent = Number(order.dpAmount).toLocaleString('id-ID');

        document.getElementById('sisaBayarLabel').textContent = 'SISA BAYAR (Pelunasan)';
        document.getElementById('sisaBayarVal').textContent = 'Rp ' + Number(order.sisaBayar).toLocaleString('id-ID');
        document.getElementById('sisaBayarVal').className = '';
        document.getElementById('sisaBayarNote').style.display = 'block';

        document.getElementById('paymentMethodLabel').textContent = metode;
        document.getElementById('tunaiReceivedVal').textContent = metode + (metode === 'TUNAI' ? ' (Cash)' : '');
        document.getElementById('totalReceivedVal').textContent = cashReceived.toLocaleString('id-ID');
        document.getElementById('kembalianVal').textContent = kembalian.toLocaleString('id-ID');
        document.getElementById('totalBersihRow').style.display = 'none';

        document.getElementById('policyBox').innerHTML = `Pastikan Pesanan Anda Sudah Sesuai &amp;<br>Untuk DP 100% Tidak Dapat Dikembalikan<br>Apabila Pesanan dibatalkan. Sisa sewa<br>wajib dilunasi saat pengambilan barang.`;
        document.getElementById('footerPaymentStatus').textContent = `Terbayar (DP) ${order.date || ''}`;
      }

      const footerPrinter = document.getElementById('footerPrinter');
      if (footerPrinter) {
        footerPrinter.textContent = `dicetak: ${order.kasir || defaultKasir}`;
      }
    }
  </script>
</body>
</html>
