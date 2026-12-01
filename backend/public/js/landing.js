/**
 * SANGGARA - ULTRA-MODERN CLIENT CONTROLLER
 * Architecture: Interactive Hero Costume Deck, Bento Calculator, Shadcn Tabs & Dialog
 */

let catalogProducts = [];
let activeTab = 'all';

// Interactive Hero Costume Showcase Data
const heroCostumes = [
  {
    id: 1,
    name: "Busana Tari Jaipong Sutra",
    category: "Busana Tari Tradisional",
    desc: "Bahan sutra halus, bordir prada emas, lengkap selendang &bull; Grade A",
    price: 150000,
    dp: 37500,
    statusText: "3 Unit Bebas &bull; Siap Disewa",
    image: "/uploads/produk/prod_1_1795514255.png",
    stepper: {
      ambil: "Jumat, 29 Nov",
      pakai: "Sabtu, 30 Nov",
      kembali: "Minggu, 01 Des"
    }
  },
  {
    id: 2,
    name: "Kebaya Modern Brokat Emas",
    category: "Kebaya Wisuda & Resepsi",
    desc: "Brokat perancis premium, furing katun adem, kancing mutiara &bull; Grade A",
    price: 120000,
    dp: 30000,
    statusText: "2 Unit Bebas &bull; Siap Disewa",
    image: "/image/logo.png",
    stepper: {
      ambil: "Kamis, 28 Nov",
      pakai: "Jumat, 29 Nov",
      kembali: "Sabtu, 30 Nov"
    }
  },
  {
    id: 5,
    name: "Gaun Pengantin Sunda Siger Melati",
    category: "Pengantin & Adat Sunda",
    desc: "Paket lengkap siger sunda, kembang goyang, ronce melati steril &bull; Super Premium",
    price: 350000,
    dp: 87500,
    statusText: "1 Unit Tersedia &bull; Reservasi Cepat",
    image: "/image/logo.png",
    stepper: {
      ambil: "Sabtu, 30 Nov",
      pakai: "Minggu, 01 Des",
      kembali: "Senin, 02 Des"
    }
  }
];

document.addEventListener('DOMContentLoaded', () => {
  initHeroDeck();
  initCatalogFeed();
  initTabsAndSearch();
  initAccordions();
  initPaymentRadioCards();
  initBentoCalculator();
  initAceternityLandingEffects();
});

// Format Currency
function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(num);
}

// 1. Interactive Hero Costume Deck Switcher
function initHeroDeck() {
  const switchBtns = document.querySelectorAll('.btn-deck-switch');
  switchBtns.forEach((btn, index) => {
    btn.addEventListener('click', () => {
      switchBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      renderHeroDeck(index);
    });
  });
  renderHeroDeck(0);
}

function renderHeroDeck(index) {
  const data = heroCostumes[index] || heroCostumes[0];
  const thumbEl = document.getElementById('heroDeckThumb');
  const catEl = document.getElementById('heroDeckCat');
  const nameEl = document.getElementById('heroDeckName');
  const descEl = document.getElementById('heroDeckDesc');
  const statusEl = document.getElementById('heroDeckStatus');
  const dpEl = document.getElementById('heroDeckDpPill');
  const stepAmbil = document.getElementById('heroStepAmbil');
  const stepPakai = document.getElementById('heroStepPakai');
  const stepKembali = document.getElementById('heroStepKembali');
  const quickBookBtn = document.getElementById('heroQuickBookBtn');

  if (thumbEl) {
    thumbEl.src = data.image;
    thumbEl.alt = data.name;
  }
  if (catEl) catEl.textContent = data.category;
  if (nameEl) nameEl.textContent = data.name;
  if (descEl) descEl.innerHTML = data.desc;
  if (statusEl) statusEl.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>${data.statusText}</span>`;
  if (dpEl) dpEl.textContent = `DP 25% (${formatRupiah(data.dp)})`;

  if (stepAmbil) stepAmbil.textContent = data.stepper.ambil;
  if (stepPakai) stepPakai.textContent = data.stepper.pakai;
  if (stepKembali) stepKembali.textContent = data.stepper.kembali;

  if (quickBookBtn) {
    quickBookBtn.onclick = () => openBookingDialog(data.id);
  }
}

// 2. Bento Interactive DP Calculator
function initBentoCalculator() {
  const select = document.getElementById('bentoCalcSelect');
  if (!select) return;

  const updateCalc = () => {
    const val = Number(select.value || 150000);
    const dp = Math.round(val * 0.25);
    const sisa = val - dp;

    const dpEl = document.getElementById('bentoDpResult');
    const sisaEl = document.getElementById('bentoSisaResult');

    if (dpEl) dpEl.textContent = formatRupiah(dp);
    if (sisaEl) sisaEl.textContent = formatRupiah(sisa);
  };

  select.addEventListener('change', updateCalc);
  updateCalc();
}

// 3. Fetch & Initialize Products Catalog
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

  // Fallback high-fidelity sample data if API is offline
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

// 4. Render Products into Shadcn Card Grid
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
    counterEl.textContent = `Menampilkan ${filtered.length} busana siap pakai`;
  }

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 60px 20px; border-radius: 16px; border: 1px dashed var(--border-color); background: #ffffff;">
        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.8" style="margin-bottom: 12px;"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
        <p style="margin: 0; font-size: 15px; color: var(--text-main); font-weight: 600;">Tidak ada busana yang cocok</p>
        <p style="margin: 4px 0 0; font-size: 13.5px; color: var(--text-muted);">Coba ubah kata kunci atau pilih tab kategori lainnya.</p>
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered.map(item => {
    const isReady = (item.stok_siap || 0) > 0;
    const badgeText = isReady ? `● ${item.stok_siap} Unit Siap` : 'Disewa';
    const badgeClass = isReady ? 'ready' : '';

    return `
      <div class="shadcn-card-product ac-spotlight" data-spotlight="true">
        <div class="product-image-ratio">
          ${item.foto_url
            ? `<img src="${item.foto_url}" alt="${item.nama_produk}" loading="lazy">`
            : `<svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#a1a1aa" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>`
          }
          <span class="product-badge-float ${badgeClass}">${badgeText}</span>
        </div>
        <div class="product-content-body">
          <span class="product-cat-label">${item.kategori || 'Koleksi Sanggara'}</span>
          <h4 class="product-card-title" title="${item.nama_produk}">${item.nama_produk}</h4>
          <span class="product-grade-muted">Kualitas: ${item.kualitas || 'Grade A'}</span>
          <div class="product-card-footer">
            <span class="product-price-val">${formatRupiah(item.harga_sewa)}<span style="font-size: 11px; font-weight: 500; color: #71717a;">/hari</span></span>
            <button type="button" class="btn-card-book" onclick="openBookingDialog(${item.id_produk})">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
              <span>Booking</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// 5. Tabs & Search Binding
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

// 6. Accordion + Tracing Beam Binding
function initAccordions() {
  const items = Array.from(document.querySelectorAll('.shadcn-accordion-item'));
  const progressEl = document.getElementById('faqTracingProgress');

  const syncBeamProgress = (activeIndex) => {
    if (!progressEl || items.length === 0) return;
    const pct = Math.min(100, Math.max(18, Math.round(((activeIndex + 1) / items.length) * 100)));
    progressEl.style.height = `${pct}%`;
  };

  items.forEach((item, idx) => {
    const trig = item.querySelector('.shadcn-accordion-trigger');
    if (!trig) return;
    trig.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      items.forEach(i => i.classList.remove('open'));

      if (!isOpen) {
        item.classList.add('open');
        syncBeamProgress(idx);
      } else {
        syncBeamProgress(0);
      }
    });
  });

  const initialIdx = items.findIndex(i => i.classList.contains('open'));
  syncBeamProgress(initialIdx >= 0 ? initialIdx : 0);
}

// 7. Payment Radio Cards Selection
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

// 8. Booking Dialog Operations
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

// 9. Dispatch to WhatsApp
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

// 10. Aceternity UI Interactions: Cursor Spotlight, 3D Console Tilt, Scroll-Spy & Reveal
function initAceternityLandingEffects() {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Delegated cursor-tracking spotlight for all [data-spotlight="true"] surfaces
  document.addEventListener('mousemove', (e) => {
    const card = e.target.closest('[data-spotlight="true"]');
    if (card) {
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--spot-x', `${e.clientX - rect.left}px`);
      card.style.setProperty('--spot-y', `${e.clientY - rect.top}px`);
    }
  }, { passive: true });

  // Hero stage ambient spotlight
  const heroStage = document.getElementById('heroStage');
  if (heroStage && !prefersReduced) {
    heroStage.addEventListener('mousemove', (e) => {
      const rect = heroStage.getBoundingClientRect();
      heroStage.style.setProperty('--hero-spot-x', `${e.clientX - rect.left}px`);
      heroStage.style.setProperty('--hero-spot-y', `${e.clientY - rect.top}px`);
    }, { passive: true });
  }

  // Subtle 3D perspective tilt on Obsidian Showcase Console (desktop pointer only)
  const consoleEl = document.getElementById('heroShowcaseConsole');
  if (consoleEl && !prefersReduced && window.matchMedia('(pointer: fine)').matches) {
    consoleEl.addEventListener('mousemove', (e) => {
      if (window.innerWidth <= 1024) return;
      const rect = consoleEl.getBoundingClientRect();
      const x = (e.clientX - rect.left) / rect.width - 0.5;
      const y = (e.clientY - rect.top) / rect.height - 0.5;
      const rotateX = (-y * 3.2).toFixed(2);
      const rotateY = (x * 3.8).toFixed(2);
      consoleEl.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });
    consoleEl.addEventListener('mouseleave', () => {
      consoleEl.style.transform = 'rotateX(0deg) rotateY(0deg)';
    });
  }

  // Sticky navbar scroll elevation + scroll-spy active link
  const navbar = document.getElementById('topNavbar');
  const navLinks = Array.from(document.querySelectorAll('.ac-floating-nav a'));
  const sections = navLinks
    .map(link => {
      const id = link.getAttribute('href');
      const el = id && id.startsWith('#') ? document.querySelector(id) : null;
      return el ? { link, el } : null;
    })
    .filter(Boolean);

  const onScroll = () => {
    if (navbar) {
      navbar.classList.toggle('is-scrolled', window.scrollY > 18);
    }
    const scrollPos = window.scrollY + 140;
    let current = sections[0];
    for (const item of sections) {
      if (item.el.offsetTop <= scrollPos) {
        current = item;
      }
    }
    if (current) {
      navLinks.forEach(l => l.classList.remove('active'));
      current.link.classList.add('active');
    }
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Progressive Scroll Reveal
  const revealEls = document.querySelectorAll('.ac-reveal');
  if (!prefersReduced && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          entry.target.classList.remove('will-reveal');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    revealEls.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (rect.top > window.innerHeight * 0.92) {
        el.classList.add('will-reveal');
        observer.observe(el);
      } else {
        el.classList.add('is-visible');
      }
    });
  }
}

// Expose globally
window.openBookingDialog = openBookingDialog;
window.closeBookingDialog = closeBookingDialog;
window.calculateDialogPrice = calculateDialogPrice;
window.submitBookingDialog = submitBookingDialog;
