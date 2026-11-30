/**
 * SANGGARA - INTERACTIVE TV & DIGITAL SIGNAGE CONTROLLER
 * Architecture: Widescreen Cinematic Showcase, Smart Inactivity Pausing,
 * Dynamic QR Code Generation, Web Audio Synthesized Chimes, & Touch Gestures
 */

// Application State
let tvProducts = [];
let currentIndex = 0;
let currentMode = 'showcase'; // 'showcase' | 'grid'
let isPlaying = true;
let soundEnabled = true;
let activeGridFilter = 'all';

// Autoplay Timing
const SLIDE_DURATION = 10000; // 10 seconds per slide
let slideTimer = null;
let slideStartTime = null;
let pauseTimeout = null;
let progressAnimFrame = null;

// Audio Context for UI Sound Feedback
let audioCtx = null;

document.addEventListener('DOMContentLoaded', () => {
  initLiveClock();
  initAudio();
  initKeyboardAndTouch();
  initViewToggles();
  fetchProductsAndStart();
});

// ================= 1. LIVE CLOCK & DATE (DIGITAL SIGNAGE) =================
function initLiveClock() {
  const timeEl = document.getElementById('tvClockTime');
  const dayEl = document.getElementById('tvClockDay');

  const updateClock = () => {
    const now = new Date();

    if (timeEl) {
      const hours = String(now.getHours()).padStart(2, '0');
      const mins = String(now.getMinutes()).padStart(2, '0');
      const secs = String(now.getSeconds()).padStart(2, '0');
      timeEl.textContent = `${hours}:${mins}:${secs} WIB`;
    }

    if (dayEl) {
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      dayEl.textContent = now.toLocaleDateString('id-ID', options);
    }
  };

  updateClock();
  setInterval(updateClock, 1000);
}

// ================= 2. WEB AUDIO SYNTHESIZED CHIMES =================
function initAudio() {
  const btnSound = document.getElementById('btnSoundToggle');
  const iconOn = document.getElementById('iconSoundOn');
  const iconOff = document.getElementById('iconSoundOff');

  if (btnSound) {
    btnSound.addEventListener('click', () => {
      soundEnabled = !soundEnabled;
      if (iconOn && iconOff) {
        iconOn.style.display = soundEnabled ? 'block' : 'none';
        iconOff.style.display = soundEnabled ? 'none' : 'block';
      }
      if (soundEnabled) playChime(640, 0.12);
    });
  }
}

function playChime(freq = 520, duration = 0.15) {
  if (!soundEnabled) return;
  try {
    if (!audioCtx) {
      audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    if (audioCtx.state === 'suspended') {
      audioCtx.resume();
    }

    const osc = audioCtx.createOscillator();
    const gain = audioCtx.createGain();

    osc.type = 'sine';
    osc.frequency.setValueAtTime(freq, audioCtx.currentTime);
    osc.frequency.exponentialRampToValueAtTime(freq * 1.5, audioCtx.currentTime + duration);

    gain.gain.setValueAtTime(0.08, audioCtx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + duration);

    osc.connect(gain);
    gain.connect(audioCtx.destination);

    osc.start();
    osc.stop(audioCtx.currentTime + duration);
  } catch (e) {
    // Audio context may be blocked by autoplay policies until user interacts
  }
}

// ================= 3. FETCH PRODUCTS DATA =================
async function fetchProductsAndStart() {
  try {
    const res = await fetch('/api/kasir/produk', {
      headers: { 'Accept': 'application/json' }
    });
    if (res.ok) {
      const json = await res.json();
      if (json.status === 'success' && Array.isArray(json.data) && json.data.length > 0) {
        tvProducts = json.data;
      }
    }
  } catch (err) {
    console.warn('API fetch warning:', err);
  }

  // Realistic Fallback if API is offline
  if (tvProducts.length === 0) {
    tvProducts = [
      {
        id_produk: 1,
        kode_produk: "KT-JAI-01",
        nama_produk: "Busana Tari Jaipong Sutra",
        kategori: "Busana Tari Tradisional",
        kualitas: "Grade A (Sutra)",
        harga_sewa: 150000,
        harga_formatted: "Rp 150.000",
        stok_total: 3,
        stok_siap: 3,
        foto_url: "/uploads/produk/prod_1_1795514255.png",
        units: [
          { nomor_unit: 1, nama_unit: "Unit 1 (Ukuran M)", kondisi: "Baik", status: "tersedia", is_available: true },
          { nomor_unit: 2, nama_unit: "Unit 2 (Ukuran L)", kondisi: "Baik", status: "tersedia", is_available: true },
          { nomor_unit: 3, nama_unit: "Unit 3 (Ukuran XL)", kondisi: "Baik", status: "tersedia", is_available: true }
        ]
      },
      {
        id_produk: 2,
        kode_produk: "KB-BRK-02",
        nama_produk: "Kebaya Modern Brokat Emas",
        kategori: "Kebaya & Wisuda",
        kualitas: "Grade A (Brokat Perancis)",
        harga_sewa: 120000,
        harga_formatted: "Rp 120.000",
        stok_total: 2,
        stok_siap: 2,
        foto_url: null,
        units: [
          { nomor_unit: 1, nama_unit: "Unit 1 (Ukuran S-M)", kondisi: "Baik", status: "tersedia", is_available: true },
          { nomor_unit: 2, nama_unit: "Unit 2 (Ukuran L)", kondisi: "Baik", status: "tersedia", is_available: true }
        ]
      },
      {
        id_produk: 3,
        kode_produk: "GP-SND-05",
        nama_produk: "Gaun Pengantin Sunda Siger Melati",
        kategori: "Pengantin & Adat Sunda",
        kualitas: "Super Premium",
        harga_sewa: 350000,
        harga_formatted: "Rp 350.000",
        stok_total: 1,
        stok_siap: 1,
        foto_url: null,
        units: [
          { nomor_unit: 1, nama_unit: "Unit 1 (All Size Fleksibel)", kondisi: "Sangat Baik", status: "tersedia", is_available: true }
        ]
      },
      {
        id_produk: 4,
        kode_produk: "AK-SIG-06",
        nama_produk: "Aksesoris Siger Sunda & Kembang Goyang",
        kategori: "Aksesoris & Siger",
        kualitas: "Kuningan Emas Asli",
        harga_sewa: 50000,
        harga_formatted: "Rp 50.000",
        stok_total: 2,
        stok_siap: 2,
        foto_url: null,
        units: [
          { nomor_unit: 1, nama_unit: "Paket Siger 1", kondisi: "Lengkap", status: "tersedia", is_available: true },
          { nomor_unit: 2, nama_unit: "Paket Siger 2", kondisi: "Lengkap", status: "tersedia", is_available: true }
        ]
      }
    ];
  }

  // Populate UI
  renderThumbnails();
  renderGridCards();
  populateTvModalSelect();
  showCostume(0);
  startAutoplay();
}

// Format Currency
function formatRupiah(num) {
  return new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    maximumFractionDigits: 0
  }).format(num);
}

// ================= 4. CINEMATIC SHOWCASE RENDERER =================
function showCostume(index, userTriggered = false) {
  if (tvProducts.length === 0) return;

  if (index < 0) index = tvProducts.length - 1;
  if (index >= tvProducts.length) index = 0;
  currentIndex = index;

  const item = tvProducts[currentIndex];

  // 1. Update Dynamic Ambient Backdrop
  const ambient = document.getElementById('ambientBackdrop');
  if (ambient) {
    if (item.foto_url) {
      ambient.style.backgroundImage = `url('${item.foto_url}')`;
      ambient.style.opacity = '0.65';
    } else {
      ambient.style.backgroundImage = `none`;
      ambient.style.opacity = '0.25';
    }
  }

  // 2. Stage Photo with Smooth Crossfade
  const imgEl = document.getElementById('stageImg');
  if (imgEl) {
    imgEl.classList.add('fade-out');
    setTimeout(() => {
      imgEl.src = item.foto_url || '/image/logo.png';
      imgEl.alt = item.nama_produk;
      imgEl.classList.remove('fade-out');
    }, 200);
  }

  // 3. Badges
  const catEl = document.getElementById('stageCategory');
  if (catEl) catEl.textContent = item.kategori || 'Busana Tradisional';

  const stockEl = document.getElementById('stageStockBadge');
  if (stockEl) {
    const ready = item.stok_siap || 0;
    const total = item.stok_total || ready;
    stockEl.textContent = `● ${ready} dari ${total} Unit Bebas`;
    stockEl.style.color = ready > 0 ? '#34d399' : '#fb7185';
  }

  const qualityEl = document.getElementById('stageQualityBadge');
  if (qualityEl) {
    qualityEl.querySelector('span').textContent = `${item.kualitas || 'Grade A'} • Higienis Steril Uap`;
  }

  // 4. Texts
  const kodeEl = document.getElementById('stageKode');
  if (kodeEl) kodeEl.textContent = item.kode_produk || `SB-${item.id_produk}`;

  const titleEl = document.getElementById('stageTitle');
  if (titleEl) titleEl.textContent = item.nama_produk;

  const descEl = document.getElementById('stageDesc');
  if (descEl) {
    descEl.textContent = item.deskripsi || `Koleksi ${item.nama_produk} berstandar ${item.kualitas || 'Grade A'}. Dirawat dengan sterilisasi uap berwewangian melati tahan lama, siap pakai untuk pertunjukan tari, wisuda, maupun resepsi adat.`;
  }

  // 5. Pricing & DP
  const priceEl = document.getElementById('stagePrice');
  if (priceEl) priceEl.textContent = formatRupiah(item.harga_sewa);

  const dpEl = document.getElementById('stageDpVal');
  const dpAmount = Math.round((item.harga_sewa || 0) * 0.25);
  if (dpEl) dpEl.textContent = `DP 25%: ${formatRupiah(dpAmount)}`;

  // 6. Units Physical Matrix
  const unitsContainer = document.getElementById('stageUnitsContainer');
  if (unitsContainer) {
    let unitsList = item.units;
    if (!Array.isArray(unitsList) || unitsList.length === 0) {
      // Mock realistic units if database unit breakdown is empty
      unitsList = [
        { nama_unit: 'Unit 1 (Ukuran M)', is_available: true },
        { nama_unit: 'Unit 2 (Ukuran L)', is_available: true }
      ];
    }

    unitsContainer.innerHTML = unitsList.map((u, i) => {
      const isAvail = u.is_available !== false && (u.status === 'tersedia' || !u.status);
      return `
        <div class="unit-item-badge">
          <span class="unit-code-lbl">${u.nama_unit || `Unit ${i + 1}`}</span>
          <span class="unit-status-chip ${isAvail ? 'ready' : 'busy'}">
            ${isAvail ? 'Siap Disewa' : 'Sedang Disewa'}
          </span>
        </div>
      `;
    }).join('');
  }

  // 7. Dynamic QR Code for Smartphone Scanning
  const qrImg = document.getElementById('stageQrCode');
  const directWaBtn = document.getElementById('btnDirectWa');

  const waText = 
`Halo Admin Sanggara Galeri SBF,
Saya tertarik untuk sewa busana berikut:
👗 *${item.nama_produk}* (Kode: ${item.kode_produk || item.id_produk})
💰 *Tarif*: ${formatRupiah(item.harga_sewa)}/hari (DP 25%: ${formatRupiah(dpAmount)})
Mohon info ketersediaan unit untuk tanggal acara saya. Terima kasih!`;

  const waUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(waText)}`;

  if (qrImg) {
    // Generate QR using high-resolution lightweight API
    const qrApiUrl = `https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=${encodeURIComponent(waUrl)}&color=09090b`;
    qrImg.src = qrApiUrl;
  }
  if (directWaBtn) {
    directWaBtn.href = waUrl;
  }

  // 8. Update Counter & Active Thumbnail
  const counterEl = document.getElementById('tvSlideIndex');
  if (counterEl) {
    counterEl.textContent = `${currentIndex + 1} / ${tvProducts.length}`;
  }

  updateActiveThumbnail(currentIndex);

  // Sound feedback on slide change
  if (userTriggered) {
    playChime(580, 0.1);
  }
}

// Thumbnails Strip
function renderThumbnails() {
  const container = document.getElementById('thumbnailsStrip');
  if (!container) return;

  container.innerHTML = tvProducts.map((p, idx) => `
    <div class="thumb-item ${idx === 0 ? 'active' : ''}" data-idx="${idx}" onclick="jumpToCostume(${idx})">
      <img src="${p.foto_url || '/image/logo.png'}" alt="${p.nama_produk}" loading="lazy">
    </div>
  `).join('');
}

function updateActiveThumbnail(idx) {
  const thumbs = document.querySelectorAll('.thumb-item');
  thumbs.forEach((t, i) => {
    if (i === idx) {
      t.classList.add('active');
      t.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
    } else {
      t.classList.remove('active');
    }
  });
}

function jumpToCostume(idx) {
  showCostume(idx, true);
  resetAutoplayProgress();
}

// ================= 5. AUTOPLAY & SMART PAUSE ENGINE =================
function startAutoplay() {
  isPlaying = true;
  slideStartTime = Date.now();
  updatePlaybackUI();
  tickProgress();
}

function tickProgress() {
  if (!isPlaying) return;

  const elapsed = Date.now() - slideStartTime;
  const progressPercent = Math.min((elapsed / SLIDE_DURATION) * 100, 100);

  const fillEl = document.getElementById('tvProgressFill');
  if (fillEl) {
    fillEl.style.width = `${progressPercent}%`;
  }

  if (elapsed >= SLIDE_DURATION) {
    nextCostume(false);
    slideStartTime = Date.now();
  }

  progressAnimFrame = requestAnimationFrame(tickProgress);
}

function resetAutoplayProgress() {
  slideStartTime = Date.now();
  const fillEl = document.getElementById('tvProgressFill');
  if (fillEl) fillEl.style.width = '0%';
}

function nextCostume(userTriggered = true) {
  showCostume(currentIndex + 1, userTriggered);
  resetAutoplayProgress();
}

function prevCostume(userTriggered = true) {
  showCostume(currentIndex - 1, userTriggered);
  resetAutoplayProgress();
}

function togglePlayPause() {
  isPlaying = !isPlaying;
  updatePlaybackUI();
  if (isPlaying) {
    slideStartTime = Date.now();
    tickProgress();
    playChime(660, 0.1);
  } else {
    cancelAnimationFrame(progressAnimFrame);
    playChime(440, 0.1);
  }
}

function updatePlaybackUI() {
  const iconPlay = document.getElementById('iconPlay');
  const iconPause = document.getElementById('iconPause');
  const statusEl = document.getElementById('tvPlaybackStatus');

  if (iconPlay && iconPause) {
    iconPlay.style.display = isPlaying ? 'none' : 'block';
    iconPause.style.display = isPlaying ? 'block' : 'none';
  }

  if (statusEl) {
    statusEl.textContent = isPlaying
      ? 'Showcase TV Aktif • Berputar Otomatis'
      : 'Showcase Dijeda (Interaksi Pengunjung)';
  }
}

// Inactivity Resume: Pauses on touch/hover, resumes after 15 seconds
function registerUserActivity() {
  if (pauseTimeout) clearTimeout(pauseTimeout);

  if (isPlaying) {
    // Temporarily pause while user is interacting
    cancelAnimationFrame(progressAnimFrame);
    const statusEl = document.getElementById('tvPlaybackStatus');
    if (statusEl) statusEl.textContent = 'Interaksi Pengunjung • Menunggu Selesai';
  }

  pauseTimeout = setTimeout(() => {
    if (isPlaying) {
      slideStartTime = Date.now();
      tickProgress();
      updatePlaybackUI();
    }
  }, 15000);
}

// ================= 6. VISITOR GRID MODE =================
function renderGridCards() {
  const grid = document.getElementById('tvProductsCardsGrid');
  const countEl = document.getElementById('gridItemCount');
  const query = (document.getElementById('gridSearchInput')?.value || '').toLowerCase().trim();

  if (!grid) return;

  const filtered = tvProducts.filter(item => {
    const kat = (item.kategori || '').toLowerCase();
    const matchFilter = (activeGridFilter === 'all') ||
      (activeGridFilter === 'tari' && kat.includes('tari')) ||
      (activeGridFilter === 'kebaya' && (kat.includes('kebaya') || kat.includes('wisuda'))) ||
      (activeGridFilter === 'pengantin' && (kat.includes('pengantin') || kat.includes('adat'))) ||
      (activeGridFilter === 'aksesoris' && (kat.includes('aksesoris') || kat.includes('siger')));

    const matchQuery = !query ||
      item.nama_produk.toLowerCase().includes(query) ||
      (item.kode_produk || '').toLowerCase().includes(query) ||
      kat.includes(query);

    return matchFilter && matchQuery;
  });

  if (countEl) {
    countEl.textContent = `Menampilkan ${filtered.length} busana Galeri SBF`;
  }

  if (filtered.length === 0) {
    grid.innerHTML = `
      <div style="grid-column: 1 / -1; text-align: center; padding: 48px; color: #a1a1aa; font-size: 14px;">
        Tidak ada busana yang sesuai dengan pencarian.
      </div>
    `;
    return;
  }

  grid.innerHTML = filtered.map((p, idx) => {
    const realIdx = tvProducts.findIndex(x => x.id_produk === p.id_produk);
    const isReady = (p.stok_siap || 0) > 0;

    return `
      <div class="tv-product-card" onclick="openProductFromGrid(${realIdx})">
        <div class="tv-card-thumb-wrap">
          <img src="${p.foto_url || '/image/logo.png'}" alt="${p.nama_produk}" loading="lazy">
          <span class="tv-card-badge ${isReady ? 'ready' : ''}">
            ${isReady ? `● ${p.stok_siap} Unit Siap` : 'Disewa'}
          </span>
        </div>
        <div class="tv-card-body">
          <span class="tv-card-cat">${p.kategori || 'Koleksi SBF'}</span>
          <h4 class="tv-card-title">${p.nama_produk}</h4>
          <span class="tv-card-grade">Kualitas: ${p.kualitas || 'Grade A'}</span>
          <div class="tv-card-footer">
            <span class="tv-card-price">${formatRupiah(p.harga_sewa)}<small style="font-size: 10px; font-weight: 500; color: #a1a1aa;">/hari</small></span>
            <span class="tv-card-btn">Tampilkan di TV →</span>
          </div>
        </div>
      </div>
    `;
  }).join('');
}

function openProductFromGrid(index) {
  switchMode('showcase');
  jumpToCostume(index);
}

// ================= 7. VIEW MODE TOGGLE & FULLSCREEN =================
function initViewToggles() {
  const btnShowcase = document.getElementById('btnModeShowcase');
  const btnGrid = document.getElementById('btnModeGrid');
  const btnFullscreen = document.getElementById('btnFullscreen');
  const btnPrev = document.getElementById('btnPrevCostume');
  const btnNext = document.getElementById('btnNextCostume');
  const btnPlay = document.getElementById('btnPlayPause');

  if (btnShowcase) btnShowcase.addEventListener('click', () => switchMode('showcase'));
  if (btnGrid) btnGrid.addEventListener('click', () => switchMode('grid'));

  if (btnFullscreen) {
    btnFullscreen.addEventListener('click', toggleFullscreen);
  }

  if (btnPrev) btnPrev.addEventListener('click', () => { registerUserActivity(); prevCostume(true); });
  if (btnNext) btnNext.addEventListener('click', () => { registerUserActivity(); nextCostume(true); });
  if (btnPlay) btnPlay.addEventListener('click', () => { registerUserActivity(); togglePlayPause(); });

  // Grid Category Filters
  const catTabs = document.querySelectorAll('.grid-cat-tab');
  catTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      catTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');
      activeGridFilter = tab.getAttribute('data-tab') || 'all';
      renderGridCards();
      playChime(600, 0.08);
    });
  });

  // Search Input
  const searchInput = document.getElementById('gridSearchInput');
  if (searchInput) {
    searchInput.addEventListener('input', () => {
      renderGridCards();
    });
  }
}

function switchMode(mode) {
  currentMode = mode;
  const stageShowcase = document.getElementById('stageShowcaseView');
  const stageGrid = document.getElementById('stageGridView');
  const btnShowcase = document.getElementById('btnModeShowcase');
  const btnGrid = document.getElementById('btnModeGrid');

  if (mode === 'showcase') {
    if (stageShowcase) stageShowcase.style.display = 'flex';
    if (stageGrid) stageGrid.style.display = 'none';
    if (btnShowcase) btnShowcase.classList.add('active');
    if (btnGrid) btnGrid.classList.remove('active');
  } else {
    if (stageShowcase) stageShowcase.style.display = 'none';
    if (stageGrid) stageGrid.style.display = 'flex';
    if (btnShowcase) btnShowcase.classList.remove('active');
    if (btnGrid) btnGrid.classList.add('active');
    renderGridCards();
  }
  playChime(700, 0.08);
}

function toggleFullscreen() {
  if (!document.fullscreenElement) {
    document.documentElement.requestFullscreen().catch(err => {
      console.warn(`Error attempting to enable fullscreen: ${err.message}`);
    });
  } else {
    if (document.exitFullscreen) {
      document.exitFullscreen();
    }
  }
}

// ================= 8. KEYBOARD SHORTCUTS & TOUCH SWIPES =================
function initKeyboardAndTouch() {
  // Remote & Keyboard
  window.addEventListener('keydown', (e) => {
    // Avoid interfering if user is typing in search or modal
    if (['INPUT', 'SELECT', 'TEXTAREA'].includes(document.activeElement.tagName)) {
      return;
    }

    registerUserActivity();

    switch (e.key) {
      case 'ArrowRight':
      case 'PageDown':
        e.preventDefault();
        nextCostume(true);
        break;
      case 'ArrowLeft':
      case 'PageUp':
        e.preventDefault();
        prevCostume(true);
        break;
      case ' ':
        e.preventDefault();
        togglePlayPause();
        break;
      case 'f':
      case 'F':
        e.preventDefault();
        toggleFullscreen();
        break;
      case 'g':
      case 'G':
        e.preventDefault();
        switchMode(currentMode === 'showcase' ? 'grid' : 'showcase');
        break;
      case 'm':
      case 'M':
        e.preventDefault();
        document.getElementById('btnSoundToggle')?.click();
        break;
    }
  });

  // Touch Swipes for Mobile / Touch Kiosk
  let touchStartX = 0;
  let touchStartY = 0;

  window.addEventListener('touchstart', (e) => {
    touchStartX = e.changedTouches[0].screenX;
    touchStartY = e.changedTouches[0].screenY;
    registerUserActivity();
  }, { passive: true });

  window.addEventListener('touchend', (e) => {
    const diffX = e.changedTouches[0].screenX - touchStartX;
    const diffY = e.changedTouches[0].screenY - touchStartY;

    if (Math.abs(diffX) > 50 && Math.abs(diffX) > Math.abs(diffY)) {
      if (diffX > 0) {
        prevCostume(true);
      } else {
        nextCostume(true);
      }
    }
  }, { passive: true });

  // Mouse Activity
  window.addEventListener('mousemove', registerUserActivity);
}

// ================= 9. SHADCN ONLINE BOOKING MODAL =================
function populateTvModalSelect() {
  const select = document.getElementById('tvModalSelectProduk');
  if (!select) return;

  select.innerHTML = `
    <option value="" disabled>-- Pilih Busana --</option>
    ${tvProducts.map(p => `
      <option value="${p.id_produk}" data-price="${p.harga_sewa}">
        ${p.nama_produk} — ${formatRupiah(p.harga_sewa)}/hari
      </option>
    `).join('')}
  `;
}

function openTvBookingModal(productId = null) {
  registerUserActivity();
  const modal = document.getElementById('tvBookingModal');
  if (!modal) return;

  const today = new Date();
  const tomorrow = new Date(today);
  tomorrow.setDate(tomorrow.getDate() + 1);

  const toYmd = d => d.toISOString().split('T')[0];
  const tglAmbil = document.getElementById('tvModalTglAmbil');
  const tglPakai = document.getElementById('tvModalTglPakai');

  if (tglAmbil && !tglAmbil.value) tglAmbil.value = toYmd(today);
  if (tglPakai && !tglPakai.value) tglPakai.value = toYmd(tomorrow);

  const select = document.getElementById('tvModalSelectProduk');
  if (select) {
    const targetId = productId || tvProducts[currentIndex]?.id_produk;
    if (targetId) select.value = targetId;
  }

  updateTvModalPrice();
  modal.classList.add('active');
}

function closeTvBookingModal() {
  const modal = document.getElementById('tvBookingModal');
  if (modal) modal.classList.remove('active');
}

function updateTvModalPrice() {
  const select = document.getElementById('tvModalSelectProduk');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const opsiBayar = document.querySelector('input[name="tvModalOpsiBayar"]:checked')?.value || 'dp';
  const payable = (opsiBayar === 'dp') ? Math.round(price * 0.25) : price;

  const totalEl = document.getElementById('tvModalPriceTotal');
  const payLabel = document.getElementById('tvModalPayLabel');
  const payableEl = document.getElementById('tvModalPayable');

  if (totalEl) totalEl.textContent = formatRupiah(price);
  if (payLabel) payLabel.textContent = (opsiBayar === 'dp') ? 'Bayar Uang Muka (DP 25%):' : 'Pelunasan Penuh (100%):';
  if (payableEl) payableEl.textContent = formatRupiah(payable);

  // Update card active class
  document.querySelectorAll('.pay-radio-card').forEach(card => {
    const radio = card.querySelector('input[type="radio"]');
    if (radio && radio.checked) {
      card.classList.add('active');
    } else {
      card.classList.remove('active');
    }
  });
}

function submitTvBooking(e) {
  e.preventDefault();

  const select = document.getElementById('tvModalSelectProduk');
  const selectedOpt = select ? select.options[select.selectedIndex] : null;
  const productName = selectedOpt ? selectedOpt.text.split('—')[0].trim() : '-';
  const price = selectedOpt ? Number(selectedOpt.getAttribute('data-price') || 0) : 0;

  const tglAmbil = document.getElementById('tvModalTglAmbil')?.value;
  const tglPakai = document.getElementById('tvModalTglPakai')?.value;
  const nama = document.getElementById('tvModalNama')?.value.trim();
  const wa = document.getElementById('tvModalWa')?.value.trim();
  const catatan = document.getElementById('tvModalCatatan')?.value.trim() || '-';
  const opsiBayar = document.querySelector('input[name="tvModalOpsiBayar"]:checked')?.value || 'dp';

  if (!select?.value || !tglPakai || !nama || !wa) {
    alert('Silakan lengkapi formulir reservasi.');
    return;
  }

  const payable = (opsiBayar === 'dp') ? Math.round(price * 0.25) : price;
  const paymentTypeStr = (opsiBayar === 'dp') ? 'DP 25%' : 'Lunas (100%)';

  const waMessage = 
`*RESERVASI BUSANA KATALOG DIGITAL SANGGARA (GALERI SBF)*
----------------------------------------------
👤 *Nama Pemesan*: ${nama}
📞 *WhatsApp*: ${wa}
👗 *Busana*: ${productName}
📅 *Tgl Pengambilan*: ${tglAmbil}
🎉 *Tgl Pemakaian*: ${tglPakai}
💳 *Opsi Pembayaran*: ${paymentTypeStr}
💰 *Estimasi Tagihan*: ${formatRupiah(payable)}
📝 *Catatan*: ${catatan}
----------------------------------------------
_Pesan dikirim dari Portal Katalog Display Sanggara. Mohon konfirmasi ketersediaan unit. Hatur nuhun!_`;

  const waUrl = `https://wa.me/6281234567890?text=${encodeURIComponent(waMessage)}`;

  closeTvBookingModal();
  window.open(waUrl, '_blank');
}

// Global Expose
window.openTvBookingModal = openTvBookingModal;
window.closeTvBookingModal = closeTvBookingModal;
window.updateTvModalPrice = updateTvModalPrice;
window.submitTvBooking = submitTvBooking;
window.jumpToCostume = jumpToCostume;
window.openProductFromGrid = openProductFromGrid;
