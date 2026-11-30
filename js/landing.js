/**
 * SANGGARA - LANDING PAGE CLIENT SCRIPT
 * Handling Live Catalog, Category Filtering, and Online Booking Modal
 */

let allProducts = [];
let activeCategory = 'all';

document.addEventListener('DOMContentLoaded', () => {
  initCatalog();
  setupEventListeners();
});

// Format currency Rupiah
function formatRupiah(number) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(number);
}

// 1. Fetch products from Sanggara API
async function initCatalog() {
  const grid = document.getElementById('landingProductsGrid');
  if (!grid) return;

  try {
    const res = await fetch('/api/kasir/produk', {
      headers: { 'Accept': 'application/json' }
    });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
        allProducts = json.data;
      }
    }
  } catch (err) {
    console.warn('API error, using fallback catalog data:', err);
  }

  // Fallback demo products if API returns empty
  if (allProducts.length === 0) {
    allProducts = [
      { id_produk: 1, nama_produk: "Busana Tari Jaipong Sutra", kategori: "Busana Tari", harga_sewa: 150000, kualitas: "Grade A", stok_siap: 3, stok_total: 3, foto_url: "/uploads/produk/prod_1_1795514255.png" },
      { id_produk: 2, nama_produk: "Kebaya Modern Brokat Emas", kategori: "Kebaya & Wisuda", harga_sewa: 120000, kualitas: "Grade A", stok_siap: 2, stok_total: 2, foto_url: null },
      { id_produk: 3, nama_produk: "Baju Tari Jaipong Daun Asih (Atasan)", kategori: "Busana Tari", harga_sewa: 60000, kualitas: "Super", stok_siap: 2, stok_total: 3, foto_url: null },
      { id_produk: 4, nama_produk: "Kain Sinjang Jaipong Prada Emas", kategori: "Busana Tari", harga_sewa: 40000, kualitas: "Grade A", stok_siap: 2, stok_total: 3, foto_url: null },
      { id_produk: 5, nama_produk: "Gaun Pengantin Sunda Siger Melati", kategori: "Pengantin & Adat", harga_sewa: 350000, kualitas: "Super Premium", stok_siap: 1, stok_total: 1, foto_url: null },
      { id_produk: 6, nama_produk: "Aksesoris Siger Sunda & Kembang Goyang", kategori: "Aksesoris & Perhiasan", harga_sewa: 50000, kualitas: "Kuningan Emas", stok_siap: 2, stok_total: 2, foto_url: null },
      { id_produk: 7, nama_produk: "Kebaya Kartini Beludru Hitam", kategori: "Kebaya & Wisuda", harga_sewa: 95000, kualitas: "Grade A", stok_siap: 2, stok_total: 2, foto_url: null },
      { id_produk: 8, nama_produk: "Paket Kostum Tambahan & Selendang Sutra", kategori: "Aksesoris & Perhiasan", harga_sewa: 30000, kualitas: "Standar", stok_siap: 4, stok_total: 4, foto_url: null }
    ];
  }

  renderProductsGrid();
  populateModalProductOptions();
}

// 2. Render Products into Grid
function renderProductsGrid() {
  const grid = document.getElementById('landingProductsGrid');
  if (!grid) return;

  const searchQuery = (document.getElementById('catalogSearchInput')?.value || '').toLowerCase().trim();

  const filtered = allProducts.filter(item => {
    const kat = (item.kategori || '').toLowerCase();
    const matchCat = (activeCategory === 'all') ||
      (activeCategory === 'tari' && kat.includes('tari')) ||
      (activeCategory === 'kebaya' && (kat.includes('kebaya') || kat.includes('wisuda'))) ||
      (activeCategory === 'pengantin' && (kat.includes('pengantin') || kat.includes('adat'))) ||
      (activeCategory === 'aksesoris' && (kat.includes('aksesoris') || kat.includes('perhiasan')));

    const matchSearch = !searchQuery ||
      item.nama_produk.toLowerCase().includes(searchQuery) ||
      kat.includes(searchQuery);

    return matchCat && matchSearch;
  });

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 48px 20px; background: #ffffff; border-radius: 16px; border: 1px dashed #cbd5e1;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2" style="margin-bottom: 12px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <h4 style="margin: 0 0 6px; font-size: 16px; color: #334155;">Busana Tidak Ditemukan</h4>
        <p style="margin: 0; font-size: 13.5px; color: #64748b;">Silakan ubah kata kunci pencarian atau pilih kategori busana lainnya.</p>
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered.map(item => {
    const isAvail = (item.stok_siap || 0) > 0;
    const stockBadge = isAvail
      ? `<span class="prod-stock-pill">${item.stok_siap} Unit Siap</span>`
      : `<span class="prod-stock-pill habis">Sedang Disewa</span>`;

    return `
      <div class="landing-prod-card">
        <div class="landing-prod-imgbox">
          ${item.foto_url
            ? `<img src="${item.foto_url}" alt="${item.nama_produk}" loading="lazy">`
            : `<svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="1.8"><path d="M12 2a3 3 0 0 0-3 3c0 .77.29 1.48.77 2L2 14l3 3 7-5 7 5 3-3-7.77-7A3 3 0 0 0 15 5a3 3 0 0 0-3-3z"></path></svg>`
          }
          ${stockBadge}
        </div>
        <div class="landing-prod-content">
          <span class="landing-prod-cat">${item.kategori || 'Busana Sanggara'}</span>
          <h4 class="landing-prod-name" title="${item.nama_produk}">${item.nama_produk}</h4>
          <span class="landing-prod-grade">Kualitas: ${item.kualitas || 'Grade A'}</span>
          <div class="landing-prod-footer">
            <div class="prod-price-wrap">
              <span class="price-label">Tarif Sewa/Hari</span>
              <span class="price-val">${formatRupiah(item.harga_sewa)}</span>
            </div>
            <button type="button" class="btn-book-item" onclick="openBookingModal(${item.id_produk})">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
              <span>Booking</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// 3. Filter category pill click
function setupEventListeners() {
  const pills = document.querySelectorAll('.cat-pill-btn');
  pills.forEach(pill => {
    pill.addEventListener('click', () => {
      pills.forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      activeCategory = pill.getAttribute('data-cat') || 'all';
      renderProductsGrid();
    });
  });

  const searchInput = document.getElementById('catalogSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      renderProductsGrid();
    });
  }

  // Mobile menu toggle
  const mobileToggle = document.getElementById('btnMobileToggle');
  const navMenu = document.getElementById('navMenuLinks');
  if (mobileToggle && navMenu) {
    mobileToggle.addEventListener('click', () => {
      const isVisible = navMenu.style.display === 'flex';
      navMenu.style.display = isVisible ? 'none' : 'flex';
      if (!isVisible) {
        navMenu.style.flexDirection = 'column';
        navMenu.style.position = 'absolute';
        navMenu.style.top = '74px';
        navMenu.style.left = '0';
        navMenu.style.right = '0';
        navMenu.style.background = '#ffffff';
        navMenu.style.padding = '20px';
        navMenu.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
      }
    });
  }
}

// 4. Modal Booking Online Operations
function populateModalProductOptions() {
  const select = document.getElementById('modalProductSelect');
  if (!select) return;

  select.innerHTML = `
    <option value="" disabled selected>-- Pilih Koleksi Busana --</option>
    ${allProducts.map(p => `
      <option value="${p.id_produk}" data-price="${p.harga_sewa}">
        ${p.nama_produk} — ${formatRupiah(p.harga_sewa)}/hari
      </option>
    `).join('')}
  `;
}

function openBookingModal(productId = null) {
  const modal = document.getElementById('bookingModalOverlay');
  if (!modal) return;

  // Set default dates: tgl_pakai = tomorrow, tgl_ambil = today, tgl_kembali = H+2
  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const nextDay = new Date(tomorrow);
  nextDay.setDate(nextDay.getDate() + 1);

  const toYmd = d => d.toISOString().split('T')[0];
  const pakaiInput = document.getElementById('modalTglPakai');
  const ambilInput = document.getElementById('modalTglAmbil');
  const kembaliInput = document.getElementById('modalTglKembali');

  if (pakaiInput && !pakaiInput.value) pakaiInput.value = toYmd(tomorrow);
  if (ambilInput && !ambilInput.value) ambilInput.value = toYmd(today);
  if (kembaliInput && !kembaliInput.value) kembaliInput.value = toYmd(nextDay);

  if (productId) {
    const select = document.getElementById('modalProductSelect');
    if (select) select.value = productId;
  }

  calculateModalPrice();
  modal.classList.add('active');
}

function closeBookingModal() {
  const modal = document.getElementById('bookingModalOverlay');
  if (modal) modal.classList.remove('active');
}

function calculateModalPrice() {
  const select = document.getElementById('modalProductSelect');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const paymentType = document.querySelector('input[name="modalOpsiBayar"]:checked')?.value || 'dp';

  const subtotalEl = document.getElementById('modalPriceSubtotal');
  const labelEl = document.getElementById('modalPaymentLabel');
  const totalEl = document.getElementById('modalPriceTotal');

  const payable = (paymentType === 'dp') ? Math.round(price * 0.25) : price;

  if (subtotalEl) subtotalEl.textContent = formatRupiah(price);
  if (labelEl) labelEl.textContent = (paymentType === 'dp') ? 'Uang Muka (DP 25%)' : 'Pembayaran Lunas (100%)';
  if (totalEl) totalEl.textContent = formatRupiah(payable);
}

// 5. Submit Booking Form -> WhatsApp Official Admin Hotline
function submitBookingForm(e) {
  e.preventDefault();

  const name = document.getElementById('modalCustName')?.value.trim();
  const phone = document.getElementById('modalCustPhone')?.value.trim();
  const select = document.getElementById('modalProductSelect');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const productName = selectedOpt ? selectedOpt.text.split('—')[0].trim() : '-';
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const tglPakai = document.getElementById('modalTglPakai')?.value;
  const tglAmbil = document.getElementById('modalTglAmbil')?.value;
  const paymentType = document.querySelector('input[name="modalOpsiBayar"]:checked')?.value || 'dp';
  const note = document.getElementById('modalCustNotes')?.value.trim() || '-';

  if (!name || !phone || !select?.value || !tglPakai) {
    alert('Mohon lengkapi formulir booking busana terlebih dahulu.');
    return;
  }

  const payable = (paymentType === 'dp') ? Math.round(price * 0.25) : price;
  const payTypeStr = (paymentType === 'dp') ? 'DP 25%' : 'LUNAS (100%)';

  // Format WhatsApp Message
  const waMessage = 
`*FORMULIR BOOKING ONLINE SANGGARA (GALERI SBF)*
----------------------------------------------
👤 *Nama Pelanggan*: ${name}
📞 *No. WhatsApp*: ${phone}
👗 *Busana Disewa*: ${productName}
📅 *Tanggal Ambil*: ${tglAmbil}
🎉 *Tanggal Pakai*: ${tglPakai}
💳 *Opsi Pembayaran*: ${payTypeStr}
💰 *Estimasi Biaya*: ${formatRupiah(payable)}
📝 *Catatan Khusus*: ${note}
----------------------------------------------
_Mohon konfirmasi ketersediaan unit dan rekening pembayaran. Terima kasih Sanggara!_`;

  const adminWaNumber = '6281234567890'; // WhatsApp Hotline Galeri SBF
  const waUrl = `https://wa.me/${adminWaNumber}?text=${encodeURIComponent(waMessage)}`;

  // Close modal and open WhatsApp
  closeBookingModal();
  window.open(waUrl, '_blank');
}

// Expose globally
window.openBookingModal = openBookingModal;
window.closeBookingModal = closeBookingModal;
window.calculateModalPrice = calculateModalPrice;
window.submitBookingForm = submitBookingForm;
