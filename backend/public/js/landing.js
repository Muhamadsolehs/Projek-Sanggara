/**
 * SANGGARA - ULTRA-MODERN CLIENT CONTROLLER
 * Architecture: Interactive Hero Costume Deck, Bento Calculator, Shadcn Tabs & Dialog
 */

let catalogProducts = [];
let catalogCategories = [];
let activeTab = 'all';
let catalogShowAll = true;
let selectedHeroDate = '';

function formatIdShortDate(offsetDays = 0) {
  const d = new Date();
  d.setDate(d.getDate() + offsetDays);
  return new Intl.DateTimeFormat('id-ID', {
    weekday: 'long',
    day: '2-digit',
    month: 'short'
  }).format(d);
}

// Interactive Hero Costume Showcase Data (populated dynamically from database)
let heroCostumes = [
  {
    id: 1,
    tabLabel: "Koleksi Pilihan",
    name: "Memuat koleksi galeri...",
    category: "Galeri SBF",
    desc: "Mengambil data real-time dari database Sanggara...",
    price: 150000,
    dp: 37500,
    statusText: "Memeriksa ketersediaan unit...",
    image: "/image/logo.png",
    stepper: {
      ambil: formatIdShortDate(0),
      pakai: formatIdShortDate(1),
      kembali: formatIdShortDate(2)
    }
  }
];

document.addEventListener('DOMContentLoaded', () => {
  initHeroSearchDock();
  initTabsAndSearch();
  initAccordions();
  initPaymentRadioCards();
  initBentoCalculator();
  initCatalogFeed();
  initAceternityLandingEffects();

  const urlParams = new URLSearchParams(window.location.search);
  if (urlParams.get('daftar') === '1') {
    const prodParam = urlParams.get('produk');
    openBookingDialog(prodParam ? Number(prodParam) : null);
  }
});

// Format Currency
function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(num);
}

function normalizeCategoryKey(name) {
  return String(name || 'Lainnya').trim().toLowerCase();
}

function escapeHtmlAttr(str) {
  return String(str || '').replace(/&/g, '&amp;').replace(/"/g, '&quot;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
}

function resolveCategoryImage(kategori) {
  const k = normalizeCategoryKey(kategori);
  if (k.includes('tari') || k.includes('jaipong') || k.includes('merak')) return '/image/landing/cat-tari.jpg';
  if (k.includes('pengantin') || k.includes('sunda') || k.includes('beskap')) return '/image/landing/cat-pengantin.jpg';
  if (k.includes('aksesoris') || k.includes('siger')) return '/image/landing/cat-aksesoris.jpg';
  return '/image/landing/cat-kebaya.jpg';
}

function resolveAttireImage(item) {
  const raw = item?.foto_url || '';
  if (!raw || raw.includes('logo.png')) {
    return resolveCategoryImage(item?.kategori);
  }
  return raw;
}

function toggleLandingMobileMenu() {
  const nav = document.getElementById('sbfNavLinks');
  if (nav) nav.classList.toggle('open');
}

function initHeroSearchDock() {
  const dateEl = document.getElementById('heroDatePakai');
  const searchEl = document.getElementById('heroSearchInput');
  const catSearchEl = document.getElementById('catalogSearchInput');

  if (dateEl) {
    const today = new Date();
    const tomorrow = new Date(today);
    tomorrow.setDate(tomorrow.getDate() + 1);
    const toYmd = dt => `${dt.getFullYear()}-${String(dt.getMonth() + 1).padStart(2, '0')}-${String(dt.getDate()).padStart(2, '0')}`;
    dateEl.min = toYmd(today);
    dateEl.value = toYmd(tomorrow);
    selectedHeroDate = dateEl.value;
    updateHeroScheduleHint(selectedHeroDate);

    dateEl.addEventListener('change', () => {
      selectedHeroDate = dateEl.value || '';
      updateHeroScheduleHint(selectedHeroDate);
      initCatalogFeed(selectedHeroDate);
    });
  }

  if (searchEl && catSearchEl) {
    searchEl.addEventListener('input', () => {
      catSearchEl.value = searchEl.value;
      renderCatalog();
    });
    catSearchEl.addEventListener('input', () => {
      searchEl.value = catSearchEl.value;
    });
  }

  document.querySelectorAll('#sbfNavLinks a').forEach(a => {
    a.addEventListener('click', () => {
      document.getElementById('sbfNavLinks')?.classList.remove('open');
    });
  });
}

function updateHeroScheduleHint(ymd) {
  const hintEl = document.getElementById('heroScheduleRange');
  const catDateEl = document.getElementById('catalogDateStatus');
  if (!ymd) return;
  const parts = ymd.split('-').map(Number);
  if (parts.length !== 3) return;

  const fmt = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'short' });
  const pakai = new Date(parts[0], parts[1] - 1, parts[2]);
  const ambil = new Date(pakai);
  ambil.setDate(ambil.getDate() - 1);
  const kembali = new Date(pakai);
  kembali.setDate(kembali.getDate() + 1);

  if (hintEl) {
    hintEl.textContent = `Ambil ${fmt.format(ambil)} • Kembali ${fmt.format(kembali)}`;
  }
  if (catDateEl) {
    catDateEl.textContent = `Stok real-time untuk pemakaian ${fmt.format(pakai)} (Ambil H-1, Kembali H+1)`;
  }
}

function applyHeroSearchToCatalog() {
  const heroSearch = document.getElementById('heroSearchInput');
  const catSearch = document.getElementById('catalogSearchInput');
  if (heroSearch && catSearch) {
    catSearch.value = heroSearch.value;
  }
  renderCatalog();
  document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
}

function selectCatalogCategory(keyword, shouldScroll = true) {
  const kw = normalizeCategoryKey(keyword);
  if (kw === 'all' || !kw) {
    activeTab = 'all';
  } else {
    const matched = catalogCategories.find(c => c.key === kw || c.key.includes(kw));
    activeTab = matched ? matched.key : kw;
  }

  document.querySelectorAll('#heroQuickTabs .sbf-dock-tab').forEach(btn => {
    const t = (btn.getAttribute('data-tab') || '').toLowerCase();
    btn.classList.toggle('active', t === kw || (kw !== 'all' && activeTab.includes(t) && t !== 'all'));
  });

  renderLandingCatalogTabs();
  renderCatalog();
  if (shouldScroll) {
    document.getElementById('katalog')?.scrollIntoView({ behavior: 'smooth' });
  }
}

function toggleShowAllCatalog() {
  catalogShowAll = !catalogShowAll;
  renderCatalog();
}

function renderPopularProducts() {
  const grid = document.getElementById('popularProductsGrid');
  if (!grid || catalogProducts.length === 0) return;

  const picked = [];
  const usedCat = new Set();
  const sorted = [...catalogProducts].sort((a, b) => (b.stok_siap || 0) - (a.stok_siap || 0));

  for (const p of sorted) {
    if (picked.length >= 4) break;
    const ck = normalizeCategoryKey(p.kategori);
    if (!usedCat.has(ck)) {
      usedCat.add(ck);
      picked.push(p);
    }
  }
  for (const p of sorted) {
    if (picked.length >= 4) break;
    if (!picked.some(x => x.id_produk === p.id_produk)) {
      picked.push(p);
    }
  }

  grid.innerHTML = picked.map(item => {
    const imgSrc = resolveAttireImage(item);
    const fallbackSrc = resolveCategoryImage(item.kategori);
    const ready = Number(item.stok_siap || 0);
    return `
      <div class="sbf-popular-card ac-spotlight" data-spotlight="true" onclick="openBookingDialog(${Number(item.id_produk)})">
        <div class="sbf-popular-thumb">
          <img src="${escapeHtmlAttr(imgSrc)}" alt="${escapeHtmlAttr(item.nama_produk)}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='${escapeHtmlAttr(fallbackSrc)}';">
          <span class="sbf-float-stock">${ready > 0 ? `✓ ${ready} Unit Siap` : 'Terjadwal'}</span>
        </div>
        <div class="sbf-popular-body">
          <h4 title="${escapeHtmlAttr(item.nama_produk)}">${escapeHtmlAttr(item.nama_produk)}</h4>
          <div class="sbf-popular-meta">
            <span>${escapeHtmlAttr(item.kategori || 'Busana Adat')}</span>
            <strong>${formatRupiah(item.harga_sewa)}</strong>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// 1. Legacy stub kept harmlessly if called
function initHeroDeck() {}

function renderHeroDeck(index) {
  const data = heroCostumes[index] || heroCostumes[0];
  if (!data) return;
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
    thumbEl.src = data.image || '/image/logo.png';
    thumbEl.alt = data.name;
  }
  if (catEl) catEl.textContent = data.category;
  if (nameEl) nameEl.textContent = data.name;
  if (descEl) descEl.textContent = data.desc || '';
  if (statusEl) statusEl.innerHTML = `<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"></polyline></svg> <span>${escapeHtmlAttr(data.statusText)}</span>`;
  if (dpEl) dpEl.textContent = `DP 25% (${formatRupiah(data.dp)})`;

  if (stepAmbil) stepAmbil.textContent = data.stepper.ambil;
  if (stepPakai) stepPakai.textContent = data.stepper.pakai;
  if (stepKembali) stepKembali.textContent = data.stepper.kembali;

  if (quickBookBtn) {
    quickBookBtn.onclick = () => openBookingDialog(data.id);
  }
}

// 2. Bento Interactive DP Calculator
function updateBentoCalculator() {
  const select = document.getElementById('bentoCalcSelect');
  if (!select) return;
  const val = Number(select.value || 150000);
  const dp = Math.round(val * 0.25);
  const sisa = val - dp;

  const dpEl = document.getElementById('bentoDpResult');
  const sisaEl = document.getElementById('bentoSisaResult');

  if (dpEl) dpEl.textContent = formatRupiah(dp);
  if (sisaEl) sisaEl.textContent = formatRupiah(sisa);
}

function initBentoCalculator() {
  const select = document.getElementById('bentoCalcSelect');
  if (!select) return;
  select.addEventListener('change', updateBentoCalculator);
  updateBentoCalculator();
}

function hydrateHeroAndBentoFromDB() {
  // A. Hero Metrics Strip
  const totalReadyUnits = catalogProducts.reduce((sum, p) => sum + (Number(p.stok_siap) || 0), 0);
  const metricUnitsEl = document.getElementById('heroMetricUnitsVal');
  const metricProdukEl = document.getElementById('heroMetricProdukVal');
  const metricKatEl = document.getElementById('heroMetricKategoriVal');

  if (metricUnitsEl) metricUnitsEl.textContent = String(totalReadyUnits);
  if (metricProdukEl) metricProdukEl.textContent = String(catalogProducts.length);
  if (metricKatEl) metricKatEl.textContent = String(catalogCategories.length);

  // B. Hero Showcase Console (Pick up to 3 featured products, preferring distinct categories & available stock)
  const featured = [];
  const usedCat = new Set();
  const sortedProds = [...catalogProducts].sort((a, b) => (b.stok_siap || 0) - (a.stok_siap || 0));

  for (const p of sortedProds) {
    if (featured.length >= 3) break;
    const ck = normalizeCategoryKey(p.kategori);
    if (!usedCat.has(ck)) {
      usedCat.add(ck);
      featured.push(p);
    }
  }
  for (const p of sortedProds) {
    if (featured.length >= 3) break;
    if (!featured.some(f => f.id_produk === p.id_produk)) {
      featured.push(p);
    }
  }

  if (featured.length > 0) {
    const ambilStr = formatIdShortDate(0);
    const pakaiStr = formatIdShortDate(1);
    const kembaliStr = formatIdShortDate(2);

    heroCostumes = featured.map(p => {
      const price = Number(p.harga_sewa || 0);
      const dp = Math.round(price * 0.25);
      const stokSiap = Number(p.stok_siap || 0);
      const stokTotal = Number(p.stok_total || stokSiap || 1);
      const shortName = p.nama_produk.length > 22 ? p.nama_produk.slice(0, 20) + '…' : p.nama_produk;

      return {
        id: p.id_produk,
        tabLabel: shortName,
        name: p.nama_produk,
        category: p.kategori || 'Koleksi Sanggara',
        desc: `Kualitas ${escapeHtmlAttr(p.kualitas || 'Grade A')} &bull; Tarif Sewa ${formatRupiah(price)}/hari`,
        price,
        dp,
        statusText: stokSiap > 0
          ? `${stokSiap} dari ${stokTotal} Unit Bebas &bull; Siap Disewa`
          : `Semua Unit (${stokTotal}) Sedang Terjadwal`,
        image: p.foto_url || '/image/logo.png',
        stepper: {
          ambil: ambilStr,
          pakai: pakaiStr,
          kembali: kembaliStr
        }
      };
    });

    const deckSelector = document.getElementById('heroDeckSelector');
    if (deckSelector) {
      deckSelector.innerHTML = heroCostumes.map((c, idx) => `
        <button type="button" class="btn-deck-switch ${idx === 0 ? 'active' : ''}" data-deck="${idx}" title="${escapeHtmlAttr(c.name)}">${escapeHtmlAttr(c.tabLabel)}</button>
      `).join('');
    }
    renderHeroDeck(0);
  }

  // C. Bento 2 Real Unit Demo
  const unitDemoEl = document.getElementById('bentoUnitDemo');
  const multiUnitProd = catalogProducts.find(p => Array.isArray(p.units) && p.units.length >= 2) || catalogProducts[0];
  if (unitDemoEl && multiUnitProd && Array.isArray(multiUnitProd.units) && multiUnitProd.units.length > 0) {
    const sampleUnits = multiUnitProd.units.slice(0, 2);
    const prodShort = multiUnitProd.nama_produk.length > 20 ? multiUnitProd.nama_produk.slice(0, 18) + '…' : multiUnitProd.nama_produk;
    unitDemoEl.innerHTML = sampleUnits.map(u => {
      const isAvail = u.status === 'tersedia';
      const statusLabel = isAvail ? '● Siap Disewa' : (u.status === 'disewa' ? 'Terjadwal' : 'Perawatan');
      return `
        <div class="unit-demo-row ${isAvail ? 'free' : 'busy'}">
          <span>${escapeHtmlAttr(u.nama_unit)} &bull; ${escapeHtmlAttr(prodShort)}</span>
          <span class="unit-status-pill">${statusLabel}</span>
        </div>
      `;
    }).join('');
  }

  // D. Bento 3 DP Calculator Select Options from Database
  const calcSelect = document.getElementById('bentoCalcSelect');
  if (calcSelect && catalogProducts.length > 0) {
    calcSelect.innerHTML = catalogProducts.map((p, idx) => `
      <option value="${Number(p.harga_sewa || 0)}" ${idx === 0 ? 'selected' : ''}>
        ${escapeHtmlAttr(p.nama_produk)} (${formatRupiah(p.harga_sewa)})
      </option>
    `).join('');
    updateBentoCalculator();
  }
}

function buildLandingCategories(apiCategories, products) {
  const counts = {};
  products.forEach(p => {
    const k = normalizeCategoryKey(p.kategori);
    counts[k] = (counts[k] || 0) + 1;
  });

  const merged = [];
  const seen = new Set();

  (apiCategories || []).forEach(c => {
    const label = (c.nama_kategori || '').trim();
    if (!label) return;
    const key = normalizeCategoryKey(label);
    if (!seen.has(key)) {
      seen.add(key);
      merged.push({ key, label, count: counts[key] || 0 });
    }
  });

  products.forEach(p => {
    const label = (p.kategori || 'Lainnya').trim();
    const key = normalizeCategoryKey(label);
    if (!seen.has(key)) {
      seen.add(key);
      merged.push({ key, label, count: counts[key] || 0 });
    }
  });

  return merged;
}

function renderLandingCatalogTabs() {
  const tabsWrap = document.getElementById('landingCatalogTabs');
  if (!tabsWrap) return;

  tabsWrap.innerHTML = [
    `<button type="button" class="sbf-tab-pill ${activeTab === 'all' ? 'active' : ''}" data-tab="all">Semua Koleksi (${catalogProducts.length})</button>`,
    ...catalogCategories.map(cat => `
      <button type="button" class="sbf-tab-pill ${activeTab === cat.key ? 'active' : ''}" data-tab="${escapeHtmlAttr(cat.key)}">
        ${escapeHtmlAttr(cat.label)} (${cat.count})
      </button>
    `)
  ].join('');
}

// 3. Fetch & Initialize Products + Categories from Database API (Instant SSR Hydration on First Load)
async function initCatalogFeed(tglPakaiOverride = '') {
  const grid = document.getElementById('catalogProductsGrid');
  if (!grid) return;

  let apiCategories = [];

  if (!tglPakaiOverride && Array.isArray(window.__INITIAL_CATALOG) && window.__INITIAL_CATALOG.length > 0) {
    catalogProducts = window.__INITIAL_CATALOG;
    apiCategories = Array.isArray(window.__INITIAL_CATEGORIES) ? window.__INITIAL_CATEGORIES : [];
    window.__INITIAL_CATALOG = null;
  } else {
    const tgl = tglPakaiOverride || selectedHeroDate || '';
    const produkUrl = tgl ? `/api/kasir/produk?tgl_pakai=${encodeURIComponent(tgl)}` : '/api/kasir/produk';

    try {
      const [prodRes, katRes] = await Promise.allSettled([
        fetch(produkUrl, { headers: { 'Accept': 'application/json' } }),
        fetch('/api/kategori', { headers: { 'Accept': 'application/json' } })
      ]);

      if (prodRes.status === 'fulfilled' && prodRes.value.ok) {
        const json = await prodRes.value.json();
        if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
          catalogProducts = json.data;
        }
      }

      if (katRes.status === 'fulfilled' && katRes.value.ok) {
        const kJson = await katRes.value.json();
        if (kJson.status === 'success' && Array.isArray(kJson.data)) {
          apiCategories = kJson.data;
        }
      }
    } catch (err) {
      console.warn('API lookup fallback:', err);
    }
  }

  // Fallback high-fidelity sample data if API is offline
  if (catalogProducts.length === 0) {
    catalogProducts = [
      { id_produk: 1, nama_produk: "Busana Tari Jaipong Sutra", kategori: "Busana Tari", harga_sewa: 150000, kualitas: "Grade A", stok_siap: 3, stok_total: 3, foto_url: "/uploads/produk/prod_1_1795514255.png" },
      { id_produk: 2, nama_produk: "Kebaya Modern Brokat Emas", kategori: "Kebaya & Wisuda", harga_sewa: 120000, kualitas: "Grade A", stok_siap: 2, stok_total: 2, foto_url: null },
      { id_produk: 5, nama_produk: "Gaun Pengantin Sunda Siger Melati", kategori: "Pengantin & Adat", harga_sewa: 350000, kualitas: "Super Premium", stok_siap: 1, stok_total: 1, foto_url: null },
      { id_produk: 6, nama_produk: "Aksesoris Siger Sunda & Kembang Goyang", kategori: "Aksesoris & Siger", harga_sewa: 50000, kualitas: "Kuningan Emas", stok_siap: 2, stok_total: 2, foto_url: null }
    ];
  }

  catalogCategories = buildLandingCategories(apiCategories, catalogProducts);
  hydrateHeroAndBentoFromDB();
  renderPopularProducts();
  renderLandingCatalogTabs();
  renderCatalog();
  populateDialogProductSelect();
}

// 4. Render Products into Clean Editorial Card Grid
function renderCatalog() {
  const grid = document.getElementById('catalogProductsGrid');
  const counterEl = document.getElementById('catalogItemCounter');
  const moreWrap = document.getElementById('catalogShowMoreWrap');
  const moreBtn = document.getElementById('btnToggleShowAllCatalog');
  if (!grid) return;

  const searchQuery = (document.getElementById('catalogSearchInput')?.value || '').toLowerCase().trim();

  const filtered = catalogProducts.filter(item => {
    const katKey = normalizeCategoryKey(item.kategori);
    const matchTab = (activeTab === 'all') || (katKey === activeTab) || katKey.includes(activeTab);

    const matchSearch = !searchQuery ||
      item.nama_produk.toLowerCase().includes(searchQuery) ||
      katKey.includes(searchQuery);

    return matchTab && matchSearch;
  });

  if (counterEl) {
    counterEl.textContent = `Menampilkan ${filtered.length} busana`;
  }

  if (filtered.length === 0) {
    if (moreWrap) moreWrap.style.display = 'none';
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 56px 20px; border-radius: 16px; border: 1px dashed var(--border-color); background: #ffffff;">
        <p style="margin: 0; font-size: 15px; color: var(--text-main); font-weight: 700;">Tidak ada busana yang cocok</p>
        <p style="margin: 4px 0 0; font-size: 13px; color: var(--text-muted);">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
      </div>
    `;
    return;
  }

  const shouldCap = !catalogShowAll && activeTab === 'all' && !searchQuery && filtered.length > 6;
  const visibleItems = shouldCap ? filtered.slice(0, 6) : filtered;

  if (moreWrap && moreBtn) {
    if (activeTab === 'all' && !searchQuery && filtered.length > 6) {
      moreWrap.style.display = 'flex';
      moreBtn.textContent = catalogShowAll ? 'Tampilkan Lebih Sedikit' : `Lihat Semua (${filtered.length} Koleksi)`;
    } else {
      moreWrap.style.display = 'none';
    }
  }

  grid.innerHTML = visibleItems.map(item => {
    const isReady = (item.stok_siap || 0) > 0;
    const badgeText = isReady ? `● ${item.stok_siap} Unit Siap` : 'Unit Penuh';
    const badgeClass = isReady ? 'ready' : '';
    const imgSrc = resolveAttireImage(item);
    const fallbackSrc = resolveCategoryImage(item.kategori);

    return `
      <div class="sbf-product-card ac-spotlight" data-spotlight="true">
        <div class="sbf-product-thumb">
          <img src="${escapeHtmlAttr(imgSrc)}" alt="${escapeHtmlAttr(item.nama_produk)}" loading="lazy" decoding="async" onerror="this.onerror=null;this.src='${escapeHtmlAttr(fallbackSrc)}';">
          <span class="sbf-product-badge ${badgeClass}">${badgeText}</span>
        </div>
        <div class="sbf-product-body">
          <span class="sbf-product-cat">${escapeHtmlAttr(item.kategori || 'Koleksi Sanggara')}</span>
          <h4 class="sbf-product-title" title="${escapeHtmlAttr(item.nama_produk)}">${escapeHtmlAttr(item.nama_produk)}</h4>
          <span class="sbf-product-grade">Kualitas: ${escapeHtmlAttr(item.kualitas || 'Grade A')}</span>
          <div class="sbf-product-footer">
            <span class="sbf-product-price">${formatRupiah(item.harga_sewa)}<span>/hari</span></span>
            <button type="button" class="btn-card-book" onclick="openBookingDialog(${Number(item.id_produk)})">
              <span>Booking</span>
            </button>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

// 5. Delegated Tabs & Search Binding
function initTabsAndSearch() {
  const tabsWrap = document.getElementById('landingCatalogTabs');
  if (tabsWrap) {
    tabsWrap.addEventListener('click', (e) => {
      const tab = e.target.closest('.sbf-tab-pill');
      if (!tab) return;
      activeTab = (tab.getAttribute('data-tab') || 'all').toLowerCase();
      renderLandingCatalogTabs();
      renderCatalog();
    });
  }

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
      <option value="${Number(p.id_produk)}" data-price="${Number(p.harga_sewa || 0)}">
        ${escapeHtmlAttr(p.nama_produk)} — ${formatRupiah(p.harga_sewa)}/hari
      </option>
    `).join('')}
  `;
}

// Verified Customer State (persisted in localStorage)
let waAuthMode = 'register';
let pendingWaPhone = '';
let pendingWaPayload = null;
let regDistrictsLoaded = false;
let selectedDialogProductId = null;

const LS_CUST_TOKEN = 'sanggara_customer_token';
const LS_CUST_PROFILE = 'sanggara_customer_profile';

function getStoredCustomerToken() {
  try { return localStorage.getItem(LS_CUST_TOKEN) || ''; } catch (e) { return ''; }
}

function getStoredCustomerProfile() {
  try {
    const raw = localStorage.getItem(LS_CUST_PROFILE);
    return raw ? JSON.parse(raw) : null;
  } catch (e) { return null; }
}

function saveVerifiedCustomerSession(token, customer) {
  try {
    localStorage.setItem(LS_CUST_TOKEN, token);
    localStorage.setItem(LS_CUST_PROFILE, JSON.stringify(customer));
  } catch (e) {}
}

function clearVerifiedCustomerSession() {
  try {
    localStorage.removeItem(LS_CUST_TOKEN);
    localStorage.removeItem(LS_CUST_PROFILE);
  } catch (e) {}
}

function showDialogAlert(message, type = 'error') {
  const box = document.getElementById('waDialogAlert');
  if (!box) return;
  if (!message) {
    box.style.display = 'none';
    box.textContent = '';
    return;
  }
  box.className = `dialog-alert-box ${type === 'info' ? 'dialog-alert-info' : 'dialog-alert-error'}`;
  box.textContent = message;
  box.style.display = 'block';
}

function setDialogPanel(panelName) {
  const authPanel = document.getElementById('waAuthPanel');
  const otpPanel = document.getElementById('waOtpPanel');
  const formPanel = document.getElementById('bookingFormPanel');
  const successPanel = document.getElementById('bookingSuccessPanel');
  const stepWa = document.getElementById('stepPillWa');
  const stepBook = document.getElementById('stepPillBooking');

  if (authPanel) authPanel.style.display = panelName === 'auth' ? 'block' : 'none';
  if (otpPanel) otpPanel.style.display = panelName === 'otp' ? 'block' : 'none';
  if (formPanel) formPanel.style.display = panelName === 'booking' ? 'block' : 'none';
  if (successPanel) successPanel.style.display = panelName === 'success' ? 'block' : 'none';

  if (stepWa && stepBook) {
    stepWa.classList.remove('active', 'done');
    stepBook.classList.remove('active', 'done');
    if (panelName === 'auth' || panelName === 'otp') {
      stepWa.classList.add('active');
    } else if (panelName === 'booking') {
      stepWa.classList.add('done');
      stepBook.classList.add('active');
    } else if (panelName === 'success') {
      stepWa.classList.add('done');
      stepBook.classList.add('done');
    }
  }
}

function switchWaAuthMode(mode) {
  waAuthMode = mode === 'login' ? 'login' : 'register';
  document.querySelectorAll('.wa-mode-tab').forEach(tab => {
    tab.classList.toggle('active', tab.getAttribute('data-wa-mode') === waAuthMode);
  });

  const showRegFields = waAuthMode === 'register';
  const nameGroup = document.getElementById('regNameGroup');
  const pwdGroup = document.getElementById('regPasswordGroup');
  const regionGroup = document.getElementById('regRegionGroup');
  const addrGroup = document.getElementById('regAddressGroup');
  const nameInput = document.getElementById('regCustName');

  if (nameGroup) nameGroup.style.display = showRegFields ? 'block' : 'none';
  if (pwdGroup) pwdGroup.style.display = showRegFields ? 'grid' : 'none';
  if (regionGroup) regionGroup.style.display = showRegFields ? 'grid' : 'none';
  if (addrGroup) addrGroup.style.display = showRegFields ? 'block' : 'none';
  if (nameInput) nameInput.required = showRegFields;

  showDialogAlert('');
}

async function loadRegDistricts() {
  if (regDistrictsLoaded) return;
  const kecEl = document.getElementById('regCustKec');
  if (!kecEl) return;

  try {
    const res = await fetch('/api/regions/districts?regency=3214', { headers: { 'Accept': 'application/json' } });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
        kecEl.innerHTML = json.data.map(d => `
          <option value="${d.id}" data-name="${escapeHtmlAttr(d.name)}" ${String(d.name).toLowerCase() === 'purwakarta' ? 'selected' : ''}>
            ${escapeHtmlAttr(d.label || ('Kec. ' + d.name))}
          </option>
        `).join('');
        regDistrictsLoaded = true;
        await onRegDistrictChange();
      }
    }
  } catch (err) {
    console.warn('Region districts fallback:', err);
  }
}

async function onRegDistrictChange() {
  const kecEl = document.getElementById('regCustKec');
  const kelEl = document.getElementById('regCustKel');
  if (!kecEl || !kelEl) return;

  const districtId = kecEl.value || '3214100';
  try {
    const res = await fetch(`/api/regions/villages/${encodeURIComponent(districtId)}`, { headers: { 'Accept': 'application/json' } });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
        kelEl.innerHTML = json.data.map(v => `
          <option value="${escapeHtmlAttr(v.name)}" ${String(v.name).toLowerCase() === 'nagri kaler' ? 'selected' : ''}>
            ${escapeHtmlAttr(v.label || v.name)}
          </option>
        `).join('');
      }
    }
  } catch (err) {
    console.warn('Region villages fallback:', err);
  }
}

function syncDialogPickupDate() {
  const pakaiInput = document.getElementById('dialogTglPakai');
  const ambilInput = document.getElementById('dialogTglAmbil');
  if (!pakaiInput || !ambilInput || !pakaiInput.value) return;

  const parts = pakaiInput.value.split('-').map(Number);
  if (parts.length !== 3) return;
  const dt = new Date(parts[0], parts[1] - 1, parts[2]);
  dt.setDate(dt.getDate() - 1);
  const y = dt.getFullYear();
  const m = String(dt.getMonth() + 1).padStart(2, '0');
  const d = String(dt.getDate()).padStart(2, '0');
  ambilInput.value = `${y}-${m}-${d}`;
}

function hydrateVerifiedBanner(cust) {
  const nameEl = document.getElementById('verifiedCustNameLabel');
  const phoneEl = document.getElementById('verifiedCustPhoneLabel');
  const notifCheck = document.getElementById('dialogWaNotifCheck');

  if (nameEl) nameEl.textContent = `✓ Terverifikasi WA: ${cust.nama_pelanggan || 'Pelanggan'}`;
  if (phoneEl) phoneEl.textContent = `${cust.no_telepon || cust.no_wa_normalized || '-'} • ${cust.nama_kecamatan || 'Purwakarta'}`;
  if (notifCheck && typeof cust.wa_notif_enabled === 'boolean') {
    notifCheck.checked = cust.wa_notif_enabled;
  }
}

async function openBookingDialog(productId = null) {
  selectedDialogProductId = productId ? Number(productId) : null;

  // Jika pelanggan sudah login via unified Login Laravel, langsung arahkan ke menu booking di portal pelanggan
  if (window.SANGGARA_LOGGED_IN_CUSTOMER) {
    const basePortalBooking = window.SANGGARA_PORTAL_BOOKING_URL || '/pelanggan/booking';
    window.location.href = selectedDialogProductId
      ? `${basePortalBooking}?produk=${encodeURIComponent(selectedDialogProductId)}`
      : basePortalBooking;
    return;
  }

  const dialog = document.getElementById('bookingDialogOverlay');
  if (!dialog) return;

  showDialogAlert('');
  loadRegDistricts();

  const loginLink = document.getElementById('dialogLoginRedirectLink');
  if (loginLink) {
    const loginBase = window.SANGGARA_LOGIN_URL || '/login';
    loginLink.href = selectedDialogProductId
      ? `${loginBase}?produk=${encodeURIComponent(selectedDialogProductId)}`
      : loginBase;
  }

  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);
  const toYmd = dt => {
    const y = dt.getFullYear();
    const m = String(dt.getMonth() + 1).padStart(2, '0');
    const d = String(dt.getDate()).padStart(2, '0');
    return `${y}-${m}-${d}`;
  };

  const pakaiInput = document.getElementById('dialogTglPakai');
  if (pakaiInput) {
    pakaiInput.min = toYmd(today);
    if (!pakaiInput.value || pakaiInput.value < toYmd(today)) {
      pakaiInput.value = toYmd(tomorrow);
    }
    syncDialogPickupDate();
  }

  if (selectedDialogProductId) {
    const select = document.getElementById('dialogProductSelect');
    if (select) select.value = selectedDialogProductId;
  }

  calculateDialogPrice();
  switchWaAuthMode('register');
  setDialogPanel('auth');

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
  if (labelEl) labelEl.textContent = (paymentType === 'dp') ? 'Uang Muka (DP 25%):' : 'Pembayaran Penuh (100%):';
  if (totalEl) totalEl.textContent = formatRupiah(payable);
}

function renderWaOtpState(json, fallbackPhone = '') {
  const data = json.data || {};
  const hintEl = document.getElementById('waOtpTargetHint');
  if (hintEl) {
    hintEl.textContent = data.gateway_sent
      ? `Kode OTP telah dikirim via WhatsApp ke ${data.masked_wa || fallbackPhone} (berlaku 10 menit).`
      : `Menunggu verifikasi untuk nomor ${data.masked_wa || fallbackPhone} (berlaku 10 menit).`;
  }

  const sandboxBanner = document.getElementById('waOtpSandboxBanner');
  if (!sandboxBanner) return;

  if (data.gateway_sent) {
    showDialogAlert('Permintaan OTP telah dikirim ke sistem Meta WhatsApp. Silakan cek chat masuk.', 'info');
    if (data.provider === 'meta_cloud_api' && !data.used_template && data.wa_business_link) {
      sandboxBanner.innerHTML =
        `<strong>Belum masuk di WhatsApp?</strong> Karena belum menggunakan Template OTP Meta khusus Sanggara, WhatsApp mewajibkan nomor baru untuk mengirim <strong>1 pesan pembuka</strong> ke `
        + `<a href="${escapeHtmlAttr(data.wa_business_link)}" target="_blank" rel="noopener" style="font-weight:700; color:#047857; text-decoration:underline;">WhatsApp Galeri (${escapeHtmlAttr(data.wa_business_phone || '+62 877-8213-0481')})</a> `
        + `terlebih dahulu (aturan 24 jam Meta), lalu klik <strong>Kirim Ulang OTP</strong>.`;
      sandboxBanner.style.display = 'block';
    } else {
      sandboxBanner.style.display = 'none';
    }
    return;
  }

  const parts = [];
  if (data.needs_customer_chat_first && data.wa_business_link) {
    parts.push(
      `<strong>Aktifkan Chat WhatsApp 24 Jam:</strong> Agar Meta Cloud API dapat mengirim OTP &amp; notifikasi otomatis, kirim pesan pembuka ke <a href="${escapeHtmlAttr(data.wa_business_link)}" target="_blank" style="font-weight:700; color:#047857; text-decoration:underline;">WhatsApp Galeri (${escapeHtmlAttr(data.wa_business_phone || '+62 877-8213-0481')})</a> lalu klik <strong>Kirim Ulang OTP</strong>.`
    );
  } else if (data.sandbox_mode) {
    parts.push('<strong>Mode Sandbox Lokal:</strong> Pengiriman eksternal tidak aktif.');
  } else if (data.meta_error_message) {
    parts.push(`<strong>Info WA Cloud API:</strong> ${escapeHtmlAttr(data.meta_error_message)}`);
  }

  if (data.dev_otp) {
    parts.push(`Kode OTP Uji Lokal: <strong style="font-size: 15px; letter-spacing: 2px;">${escapeHtmlAttr(data.dev_otp)}</strong>`);
  }

  if (parts.length > 0) {
    sandboxBanner.innerHTML = parts.join('<br>');
    sandboxBanner.style.display = 'block';
  } else {
    sandboxBanner.style.display = 'none';
  }
}

async function handleRequestWaOtp(e) {
  e.preventDefault();
  showDialogAlert('');

  const phone = document.getElementById('regCustPhone')?.value.trim() || '';
  const name = document.getElementById('regCustName')?.value.trim() || '';
  const password = document.getElementById('regCustPassword')?.value || '';
  const passwordConfirm = document.getElementById('regCustPasswordConfirm')?.value || '';
  const kecEl = document.getElementById('regCustKec');
  const kecOpt = kecEl ? kecEl.options[kecEl.selectedIndex] : null;
  const kecName = kecOpt ? (kecOpt.getAttribute('data-name') || kecOpt.textContent.replace(/^Kec\.?\s*/i, '').trim()) : 'Purwakarta';
  const kelName = document.getElementById('regCustKel')?.value || '';
  const address = document.getElementById('regCustAddress')?.value.trim() || '';

  if (!name) {
    showDialogAlert('Silakan isi nama lengkap (digunakan sebagai username login).');
    return;
  }
  if (!phone) {
    showDialogAlert('Silakan isi nomor WhatsApp aktif Anda.');
    return;
  }
  if (!password || password.length < 6) {
    showDialogAlert('Kata sandi akun minimal harus terdiri dari 6 karakter.');
    return;
  }
  if (password !== passwordConfirm) {
    showDialogAlert('Konfirmasi kata sandi tidak cocok.');
    return;
  }
  if (!address) {
    showDialogAlert('Silakan lengkapi alamat lengkap Anda sesuai domisili.');
    return;
  }

  const payload = {
    mode: 'register',
    no_wa: phone,
    nama_pelanggan: name,
    password,
    require_password: true,
    nama_kecamatan: kecName,
    kelurahan_desa: kelName,
    alamat_lengkap: address
  };

  const btn = document.getElementById('btnSendWaOtp');
  const oldHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span>Mengirim Kode OTP WA...</span>';
  }

  try {
    const res = await fetch('/api/public/customer/request-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(payload)
    });
    const json = await res.json();

    if (!res.ok || json.status !== 'success') {
      if (json.status === 'not_registered') {
        switchWaAuthMode('register');
        showDialogAlert('Nomor WhatsApp belum terdaftar. Silakan lengkapi nama dan alamat Anda untuk mendaftar.');
      } else {
        showDialogAlert(json.message || 'Gagal mengirim kode OTP WhatsApp.');
      }
      return;
    }

    pendingWaPhone = json.data?.no_wa || phone;
    pendingWaPayload = payload;

    renderWaOtpState(json, pendingWaPhone);

    const otpInput = document.getElementById('waOtpCodeInput');
    if (otpInput) {
      otpInput.value = '';
      setTimeout(() => otpInput.focus(), 120);
    }
    setDialogPanel('otp');
  } catch (err) {
    showDialogAlert('Terjadi kesalahan koneksi saat meminta kode OTP WhatsApp.');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    }
  }
}

async function resendWaOtp() {
  if (!pendingWaPayload) {
    backToWaAuth();
    return;
  }
  showDialogAlert('');
  try {
    const res = await fetch('/api/public/customer/request-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify(pendingWaPayload)
    });
    const json = await res.json();
    if (!res.ok || json.status !== 'success') {
      showDialogAlert(json.message || 'Belum dapat mengirim ulang OTP.');
      return;
    }
    renderWaOtpState(json, pendingWaPhone);
  } catch (err) {
    showDialogAlert('Gagal mengirim ulang kode OTP.');
  }
}

function backToWaAuth() {
  showDialogAlert('');
  setDialogPanel('auth');
}

async function handleVerifyWaOtp(e) {
  e.preventDefault();
  showDialogAlert('');

  const otp = (document.getElementById('waOtpCodeInput')?.value || '').trim();
  const notifOptIn = document.getElementById('otpWaNotifOptIn')?.checked ?? true;

  if (!/^\d{6}$/.test(otp)) {
    showDialogAlert('Masukkan 6 digit angka kode OTP.');
    return;
  }

  const btn = document.getElementById('btnVerifyWaOtp');
  const oldHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span>Memverifikasi OTP...</span>';
  }

  try {
    const res = await fetch('/api/public/customer/verify-otp', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
      body: JSON.stringify({
        no_wa: pendingWaPhone,
        otp,
        wa_notif_enabled: notifOptIn
      })
    });
    const json = await res.json();

    if (!res.ok || json.status !== 'success') {
      showDialogAlert(json.message || 'Verifikasi OTP gagal.');
      return;
    }

    if (json.data?.requires_login) {
      clearVerifiedCustomerSession();
      showDialogAlert('Akun berhasil dibuat & nomor WhatsApp terverifikasi! Mengarahkan ke halaman Login...', 'info');
      const loginBase = window.SANGGARA_LOGIN_URL || '/login';
      const username = encodeURIComponent(json.data.login_username || json.data.customer?.nama_pelanggan || '');
      const prodQuery = selectedDialogProductId ? `&produk=${encodeURIComponent(selectedDialogProductId)}` : '';
      setTimeout(() => {
        window.location.href = `${loginBase}?registered=1&username=${username}${prodQuery}`;
      }, 900);
      return;
    }

    saveVerifiedCustomerSession(json.data.customer_token, json.data.customer);
    hydrateVerifiedBanner(json.data.customer);
    showDialogAlert('Nomor WhatsApp terverifikasi! Silakan lengkapi detail busana & tanggal sewa.', 'info');
    setDialogPanel('booking');
  } catch (err) {
    showDialogAlert('Gagal memverifikasi OTP karena gangguan jaringan.');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    }
  }
}

function logoutVerifiedCustomer() {
  clearVerifiedCustomerSession();
  showDialogAlert('');
  switchWaAuthMode('login');
  setDialogPanel('auth');
}

function resetDialogForAnotherBooking() {
  showDialogAlert('');
  setDialogPanel('booking');
}

// 9. Submit Online Booking ke Database + Trigger Notifikasi WhatsApp
async function submitBookingDialog(e) {
  e.preventDefault();
  showDialogAlert('');

  const token = getStoredCustomerToken();
  if (!token) {
    setDialogPanel('auth');
    showDialogAlert('Silakan daftar dan verifikasi nomor WhatsApp Anda terlebih dahulu.');
    return;
  }

  const productSelect = document.getElementById('dialogProductSelect');
  const idProduk = Number(productSelect?.value || 0);
  const tglPakai = document.getElementById('dialogTglPakai')?.value;
  const paymentType = document.querySelector('input[name="dialogOpsiBayar"]:checked')?.value || 'dp';
  const waNotifEnabled = document.getElementById('dialogWaNotifCheck')?.checked ?? true;
  const note = document.getElementById('dialogCustNotes')?.value.trim() || '';

  if (!idProduk || !tglPakai) {
    showDialogAlert('Silakan pilih koleksi busana dan tanggal pemakaian.');
    return;
  }

  const btn = document.getElementById('btnConfirmOnlineBooking');
  const oldHtml = btn ? btn.innerHTML : '';
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span>Memproses Booking &amp; Mengunci Unit...</span>';
  }

  try {
    const res = await fetch('/api/public/booking', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'Authorization': `Bearer ${token}`
      },
      body: JSON.stringify({
        id_produk: idProduk,
        tgl_pakai: tglPakai,
        opsi_pembayaran: paymentType,
        wa_notif_enabled: waNotifEnabled,
        catatan: note
      })
    });
    const json = await res.json();

    if (res.status === 401) {
      clearVerifiedCustomerSession();
      setDialogPanel('auth');
      showDialogAlert(json.message || 'Sesi verifikasi WhatsApp habis. Silakan verifikasi ulang.');
      return;
    }

    if (!res.ok || json.status !== 'success') {
      showDialogAlert(json.message || 'Booking online gagal diproses.');
      return;
    }

    const d = json.data;
    const waInfo = d.wa_notification || {};
    const statusText = waInfo.sent
      ? 'Notifikasi konfirmasi telah dikirim otomatis ke WhatsApp Anda.'
      : (waNotifEnabled
          ? 'Booking tersimpan di sistem & notifikasi WhatsApp tercatat di log Galeri SBF.'
          : 'Booking tersimpan di sistem Galeri SBF.');

    const statusEl = document.getElementById('bookingSuccessWaStatus');
    if (statusEl) statusEl.textContent = statusText;

    const metaEl = document.getElementById('bookingSuccessMeta');
    if (metaEl) {
      metaEl.innerHTML = `
        <div class="success-meta-line"><span>No. Booking / Nota</span><strong>#${escapeHtmlAttr(d.no_booking)} &bull; ${escapeHtmlAttr(d.no_nota)}</strong></div>
        <div class="success-meta-line"><span>Busana &amp; Unit</span><strong>${escapeHtmlAttr(d.produk)} (${escapeHtmlAttr(d.unit)})</strong></div>
        <div class="success-meta-line"><span>Ambil (H-1) &rarr; Kembali (H+1)</span><strong>${escapeHtmlAttr(d.tgl_ambil)} s/d ${escapeHtmlAttr(d.tgl_kembali_rencana)}</strong></div>
        <div class="success-meta-line"><span>Pemakaian (Hari-H)</span><strong>${escapeHtmlAttr(d.tgl_pakai)}</strong></div>
        <div class="success-meta-line"><span>Estimasi Pembayaran (${d.opsi_pembayaran === 'lunas' ? 'Lunas' : 'DP 25%'})</span><strong style="color: #059669;">${formatRupiah(d.estimasi_bayar_awal)}</strong></div>
      `;
    }

    const adminWaBtn = document.getElementById('bookingSuccessWaAdminLink');
    if (adminWaBtn && d.admin_wa_link) {
      adminWaBtn.href = d.admin_wa_link;
    }

    // Refresh catalog stock after booking
    initCatalogFeed();
    setDialogPanel('success');
  } catch (err) {
    showDialogAlert('Terjadi kesalahan jaringan saat memproses booking online.');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = oldHtml;
    }
  }
}

// 10. Aceternity Interactions (rAF-Throttled Spotlight, 3D Tilt, Pause Offscreen & Scroll-Spy)
function initAceternityLandingEffects() {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

  // Single delegated rAF mousemove for CardSpotlight + 3D Portrait Tilt (desktop fine pointer only)
  if (finePointer && !prefersReduced) {
    let spotRaf = null;
    let lastEvt = null;
    const portraitCard = document.getElementById('portraitTiltCard');

    document.addEventListener('mousemove', (e) => {
      lastEvt = e;
      if (spotRaf) return;
      spotRaf = window.requestAnimationFrame(() => {
        const evt = lastEvt;
        spotRaf = null;
        if (!evt || !evt.target) return;

        const card = evt.target.closest('[data-spotlight="true"]');
        if (card) {
          const rect = card.getBoundingClientRect();
          card.style.setProperty('--spot-x', `${evt.clientX - rect.left}px`);
          card.style.setProperty('--spot-y', `${evt.clientY - rect.top}px`);
        }

        if (portraitCard && evt.target.closest('#portraitTiltCard')) {
          const r = portraitCard.getBoundingClientRect();
          const x = (evt.clientX - r.left) / r.width - 0.5;
          const y = (evt.clientY - r.top) / r.height - 0.5;
          portraitCard.style.transform = `perspective(900px) rotateX(${(-y * 4.5).toFixed(2)}deg) rotateY(${(x * 5.2).toFixed(2)}deg)`;
        } else if (portraitCard && portraitCard.style.transform) {
          portraitCard.style.transform = '';
        }
      });
    }, { passive: true });
  }

  // Pause animated surfaces when scrolled offscreen + progressive reveal
  if ('IntersectionObserver' in window) {
    const animObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        entry.target.classList.toggle('in-viewport', entry.isIntersecting);
      });
    }, { threshold: 0.05 });

    document.querySelectorAll('.ac-anim-surface').forEach(el => animObserver.observe(el));

    if (!prefersReduced) {
      const revealObserver = new IntersectionObserver((entries, obs) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            entry.target.classList.remove('will-reveal');
            obs.unobserve(entry.target);
          }
        });
      }, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });

      document.querySelectorAll('.ac-reveal').forEach(el => {
        const rect = el.getBoundingClientRect();
        if (rect.top > window.innerHeight * 0.92) {
          el.classList.add('will-reveal');
          revealObserver.observe(el);
        } else {
          el.classList.add('is-visible');
        }
      });
    }
  }

  // Sticky navbar scroll elevation + rAF scroll-spy
  const navbar = document.getElementById('topNavbar');
  const navLinks = Array.from(document.querySelectorAll('#sbfNavLinks a'));
  const sections = navLinks
    .map(link => {
      const id = link.getAttribute('href');
      const el = id && id.startsWith('#') ? document.querySelector(id) : null;
      return el ? { link, el } : null;
    })
    .filter(Boolean);

  let ticking = false;
  const onScroll = () => {
    if (ticking) return;
    ticking = true;
    window.requestAnimationFrame(() => {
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
      ticking = false;
    });
  };

  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
}

// Expose globally
window.openBookingDialog = openBookingDialog;
window.closeBookingDialog = closeBookingDialog;
window.calculateDialogPrice = calculateDialogPrice;
window.submitBookingDialog = submitBookingDialog;
window.switchWaAuthMode = switchWaAuthMode;
window.onRegDistrictChange = onRegDistrictChange;
window.syncDialogPickupDate = syncDialogPickupDate;
window.handleRequestWaOtp = handleRequestWaOtp;
window.resendWaOtp = resendWaOtp;
window.backToWaAuth = backToWaAuth;
window.handleVerifyWaOtp = handleVerifyWaOtp;
window.logoutVerifiedCustomer = logoutVerifiedCustomer;
window.resetDialogForAnotherBooking = resetDialogForAnotherBooking;
window.toggleLandingMobileMenu = toggleLandingMobileMenu;
window.applyHeroSearchToCatalog = applyHeroSearchToCatalog;
window.selectCatalogCategory = selectCatalogCategory;
window.toggleShowAllCatalog = toggleShowAllCatalog;
