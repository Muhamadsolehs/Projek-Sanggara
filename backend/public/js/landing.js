/**
 * SANGGARA - LANDING PAGE CLIENT CONTROLLER
 * Architecture: Shadcn UI Inspired Interactive Components
 */

let catalogProducts = [];
let activeTab = 'all';

document.addEventListener('DOMContentLoaded', () => {
  initCatalogFeed();
  initTabsAndSearch();
  initAccordions();
  initPaymentRadioCards();
});

// Format Currency
function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(num);
}

// 1. Fetch & Initialize Products Catalog
async function initCatalogFeed() {
  const grid = document.getElementById('catalogProductsGrid');
  if (!grid) return;

  try {
    const res = await fetch('/api/kasir/produk', {
      headers: { 'Accept': 'application/json' }
    });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
        catalogProducts = json.data;
      }
    }
  } catch (err) {
    console.warn('API lookup fallback:', err);
  }

  // Fallback high-fidelity sample data if API is loading or offline
  if (catalogProducts.length === 0) {
    catalogProducts = [
      { id_produk: 1, nama_produk: "Busana Tari Jaipong Sutra", kategori: "Busana Tari", harga_sewa: 150000, kualitas: "Grade A", stok_siap: 3, foto_url: "/uploads/produk/prod_1_1795514255.png" },
      { id_produk: 2, nama_produk: "Kebaya Modern Brokat Emas", kategori: "Kebaya & Wisuda", harga_sewa: 120000, kualitas: "Grade A", stok_siap: 2, foto_url: null },
      { id_produk: 3, nama_produk: "Baju Tari Jaipong Daun Asih (Atasan)", kategori: "Busana Tari", harga_sewa: 60000, kualitas: "Super", stok_siap: 2, foto_url: null },
      { id_produk: 4, nama_produk: "Kain Sinjang Jaipong Prada Emas", kategori: "Busana Tari", harga_sewa: 40000, kualitas: "Grade A", stok_siap: 2, foto_url: null },
      { id_produk: 5, nama_produk: "Gaun Pengantin Sunda Siger Melati", kategori: "Pengantin & Adat", harga_sewa: 350000, kualitas: "Super Premium", stok_siap: 1, foto_url: null },
      { id_produk: 6, nama_produk: "Aksesoris Siger Sunda & Kembang Goyang", kategori: "Aksesoris & Siger", harga_sewa: 50000, kualitas: "Kuningan Emas", stok_siap: 2, foto_url: null },
      { id_produk: 7, nama_produk: "Kebaya Kartini Beludru Hitam", kategori: "Kebaya & Wisuda", harga_sewa: 95000, kualitas: "Grade A", stok_siap: 2, foto_url: null },
      { id_produk: 8, nama_produk: "Paket Kostum Tambahan & Selendang", kategori: "Aksesoris & Siger", harga_sewa: 30000, kualitas: "Standar", stok_siap: 4, foto_url: null }
    ];
  }

  renderCatalog();
  populateDialogProductSelect();
}

// 2. Render Products into Shadcn Card Grid
function renderCatalog() {
  const grid = document.getElementById('catalogProductsGrid');
  const counterEl = document.getElementById('catalogItemCounter');
  if (!grid) return;

  const searchQuery = (document.getElementById('catalogSearchInput')?.value || '').toLowerCase().trim();

  const filtered = catalogProducts.filter(item => {
    const kat = (item.kategori || '').toLowerCase();
    const matchTab = (activeTab === 'all') ||
      (activeTab === 'tari' && kat.includes('tari')) ||
      (activeTab === 'kebaya' && (kat.includes('kebaya') || kat.includes('wisuda'))) ||
      (activeTab === 'pengantin' && (kat.includes('pengantin') || kat.includes('adat'))) ||
      (activeTab === 'aksesoris' && (kat.includes('aksesoris') || kat.includes('siger') || kat.includes('perhiasan')));

    const matchSearch = !searchQuery ||
      item.nama_produk.toLowerCase().includes(searchQuery) ||
      kat.includes(searchQuery);

    return matchTab && matchSearch;
  });

  if (counterEl) {
    counterEl.textContent = `Menampilkan ${filtered.length} busana`;
  }

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 50px 20px; border-radius: 12px; border: 1px dashed var(--border-color); background: #ffffff;">
        <p style="margin: 0; font-size: 14px; color: var(--text-muted); font-weight: 500;">
          Tidak ada koleksi busana yang sesuai dengan pencarian atau kategori ini.
        </p>
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered.map(item => {
    const isReady = (item.stok_siap || 0) > 0;
    const badgeText = isReady ? `${item.stok_siap} Unit Siap` : 'Disewa';
    const badgeClass = isReady ? 'ready' : '';

    return `
      <div class="shadcn-card-product">
        <div class="product-image-ratio">
          ${item.foto_url
            ? `<img src="${item.foto_url}" alt="${item.nama_produk}" loading="lazy">`
            : `<svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>`
          }
          <span class="product-badge-float ${badgeClass}">${badgeText}</span>
        </div>
        <div class="product-content-body">
          <span class="product-cat-label">${item.kategori || 'Busana Sanggara'}</span>
          <h4 class="product-card-title" title="${item.nama_produk}">${item.nama_produk}</h4>
          <span class="product-grade-muted">Kualitas: ${item.kualitas || 'Grade A'}</span>
          <div class="product-card-footer">
            <span class="product-price-val">${formatRupiah(item.harga_sewa)}<span style="font-size: 11px; font-weight: 500; color: #71717a;">/hari</span></span>
            <button type="button" class="btn-card-book" onclick="openBookingDialog(${item.id_produk})">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span>Booking</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// 3. Shadcn Segmented Tabs & Search Binding
function initTabsAndSearch() {
  const tabs = document.querySelectorAll('.shadcn-tab-trigger');
  tabs.forEach(tab => {
    tab.addEventListener('click', () => {
      tabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      activeTab = tab.getAttribute('data-tab') || 'all';
      renderCatalog();
    });
  });

  const searchInput = document.getElementById('catalogSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      renderCatalog();
    });
  }
}

// 4. Shadcn Collapsible Accordion (FAQ)
function initAccordions() {
  const triggers = document.querySelectorAll('.shadcn-accordion-trigger');
  triggers.forEach(trig => {
    trig.addEventListener('click', () => {
      const item = trig.closest('.shadcn-accordion-item');
      if (!item) return;

      const isOpen = item.classList.contains('open');
      document.querySelectorAll('.shadcn-accordion-item').forEach(i => i.classList.remove('open'));

      if (!isOpen) {
        item.classList.add('open');
      }
    });
  });
}

// 5. Payment Radio Cards Selection
function initPaymentRadioCards() {
  const cards = document.querySelectorAll('.radio-card-item');
  cards.forEach(card => {
    card.addEventListener('click', () => {
      cards.forEach(c => c.classList.remove('selected'));
      card.classList.add('selected');
      const radio = card.querySelector('input[type="radio"]');
      if (radio) {
        radio.checked = true;
        calculateDialogPrice();
      }
    });
  });
}

// 6. Booking Dialog (Modal) Operations
function populateDialogProductSelect() {
  const select = document.getElementById('dialogProductSelect');
  if (!select) return;

  select.innerHTML = `
    <option value="" disabled selected>-- Pilih Busana Koleksi --</option>
    ${catalogProducts.map(p => `
      <option value="${p.id_produk}" data-price="${p.harga_sewa}">
        ${p.nama_produk} — ${formatRupiah(p.harga_sewa)}/hari
      </option>
    `).join('')}
  `;
}

function openBookingDialog(productId = null) {
  const dialog = document.getElementById('bookingDialogOverlay');
  if (!dialog) return;

  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const nextDay = new Date(tomorrow);
  nextDay.setDate(nextDay.getDate() + 1);

  const toYmd = d => d.toISOString().split('T')[0];
  const pakaiInput = document.getElementById('dialogTglPakai');
  const ambilInput = document.getElementById('dialogTglAmbil');

  if (pakaiInput && !pakaiInput.value) pakaiInput.value = toYmd(tomorrow);
  if (ambilInput && !ambilInput.value) ambilInput.value = toYmd(today);

  if (productId) {
    const select = document.getElementById('dialogProductSelect');
    if (select) select.value = productId;
  }

  calculateDialogPrice();
  dialog.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeBookingDialog() {
  const dialog = document.getElementById('bookingDialogOverlay');
  if (dialog) dialog.classList.remove('active');
  document.body.style.overflow = '';
}

function calculateDialogPrice() {
  const select = document.getElementById('dialogProductSelect');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const paymentType = document.querySelector('input[name="dialogOpsiBayar"]:checked')?.value || 'dp';

  const subtotalEl = document.getElementById('dialogPriceSubtotal');
  const labelEl = document.getElementById('dialogPaymentLabel');
  const totalEl = document.getElementById('dialogPriceTotal');

  const payable = (paymentType === 'dp') ? Math.round(price * 0.25) : price;

  if (subtotalEl) subtotalEl.textContent = formatRupiah(price);
  if (labelEl) labelEl.textContent = (paymentType === 'dp') ? 'Uang Muka (DP 25%)' : 'Pembayaran Penuh (100%)';
  if (totalEl) totalEl.textContent = formatRupiah(payable);
}

// 7. Submit via WhatsApp Dispatch
function submitBookingDialog(e) {
  e.preventDefault();

  const name = document.getElementById('dialogCustName')?.value.trim();
  const phone = document.getElementById('dialogCustPhone')?.value.trim();
  const select = document.getElementById('dialogProductSelect');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const productName = selectedOpt ? selectedOpt.text.split('—')[0].trim() : '-';
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const tglPakai = document.getElementById('dialogTglPakai')?.value;
  const tglAmbil = document.getElementById('dialogTglAmbil')?.value;
  const paymentType = document.querySelector('input[name="dialogOpsiBayar"]:checked')?.value || 'dp';
  const note = document.getElementById('dialogCustNotes')?.value.trim() || '-';

  if (!name || !phone || !select?.value || !tglPakai) {
    alert('Silakan lengkapi formulir reservasi busana.');
    return;
  }

  const payable = (paymentType === 'dp') ? Math.round(price * 0.25) : price;
  const payTypeStr = (paymentType === 'dp') ? 'DP 25%' : 'LUNAS (100%)';

  const waMessage = 
`*RESERVASI SEWA BUSANA ONLINE - SANGGARA (GALERI SBF)*
----------------------------------------------
👤 *Nama Pelanggan*: ${name}
📞 *Nomor WhatsApp*: ${phone}
👗 *Busana Dipilih*: ${productName}
📅 *Tanggal Ambil*: ${tglAmbil}
🎉 *Tanggal Pemakaian*: ${tglPakai}
💳 *Opsi Pembayaran*: ${payTypeStr}
💰 *Estimasi Tagihan*: ${formatRupiah(payable)}
📝 *Catatan Khusus*: ${note}
----------------------------------------------
_Pesan dibuat melalui Portal Resmi Sanggara. Mohon konfirmasi ketersediaan unit fisik. Hatur nuhun!_`;

  const adminWa = '6281234567890';
  const waUrl = `https://wa.me/${adminWa}?text=${encodeURIComponent(waMessage)}`;

  closeBookingDialog();
  window.open(waUrl, '_blank');
}

// Expose globally
window.openBookingDialog = openBookingDialog;
window.closeBookingDialog = closeBookingDialog;
window.calculateDialogPrice = calculateDialogPrice;
window.submitBookingDialog = submitBookingDialog;
