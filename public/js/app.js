// MENEMACA - Main JavaScript

document.addEventListener('DOMContentLoaded', function () {
    initHeroSlider();
    initStickyPurchaseBar();
    initLiveSearch();
    initCartCounter();
    initMobileMenu();
});

// ==========================================
// 1. AUTOMATIC HERO SLIDER (5s Autoplay)
// ==========================================
function initHeroSlider() {
    const root = document.getElementById('hero-slider');
    if (!root) return;

    const slides = Array.from(root.querySelectorAll('.hero-slide'));
    const total = slides.length;
    if (total === 0) return;

    const dotsWrap = document.getElementById('slider-dots');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    const toggleBtn = document.getElementById('slider-toggle');
    const counter = document.getElementById('slider-counter');
    const live = document.getElementById('slider-live');

    const DURATION = 6500; // ms per slide
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    root.style.setProperty('--hero-ms', DURATION + 'ms');
    if (reduceMotion) root.classList.add('no-autoplay');

    let index = 0;
    let timer = null;
    let startedAt = 0;      // kapan hitung mundur slide ini dimulai
    let remaining = DURATION;
    let userPaused = reduceMotion;
    let hovering = false;
    const pad = n => String(n).padStart(2, '0');

    // Titik navigasi + bar progres
    const dots = slides.map((_, i) => {
        const b = document.createElement('button');
        b.type = 'button';
        b.className = 'hero-dot';
        b.setAttribute('role', 'tab');
        b.setAttribute('aria-label', 'Slide ' + (i + 1));
        b.innerHTML = '<span class="hero-dot-fill"></span>';
        b.addEventListener('click', () => { goTo(i); });
        dotsWrap.appendChild(b);
        return b;
    });

    const isRunning = () => !userPaused && !hovering && !document.hidden;

    function clearTimer() { if (timer) { clearTimeout(timer); timer = null; } }

    function schedule(ms) {
        clearTimer();
        remaining = ms;
        startedAt = performance.now();
        if (isRunning()) timer = setTimeout(() => goTo(index + 1), ms);
    }

    function restartProgress() {
        dots.forEach(d => d.querySelector('.hero-dot-fill').classList.remove('run'));
        const fill = dots[index].querySelector('.hero-dot-fill');
        void fill.offsetWidth; // paksa reflow agar animasi mulai dari awal
        if (!reduceMotion) fill.classList.add('run');
    }

    function render() {
        slides.forEach((s, i) => {
            const active = i === index;
            s.classList.toggle('is-active', active);
            s.setAttribute('aria-hidden', active ? 'false' : 'true');
            // matikan fokus pada tautan slide yang tersembunyi
            s.querySelectorAll('a').forEach(a => a.tabIndex = active ? 0 : -1);
        });
        dots.forEach((d, i) => {
            d.classList.toggle('is-active', i === index);
            d.setAttribute('aria-selected', i === index ? 'true' : 'false');
        });
        if (counter) counter.textContent = pad(index + 1) + ' / ' + pad(total);
        if (live) live.textContent = 'Slide ' + (index + 1) + ' dari ' + total;
    }

    function goTo(i) {
        index = (i + total) % total;
        render();
        restartProgress();
        schedule(DURATION);
        applyPause();
    }

    // Jeda / lanjut tanpa mereset bar progres
    function applyPause() {
        root.classList.toggle('is-paused', !isRunning());
    }
    function pause() {
        if (timer) {
            clearTimer();
            remaining = Math.max(200, remaining - (performance.now() - startedAt));
        }
        applyPause();
    }
    function resume() {
        applyPause();
        if (isRunning() && !timer) {
            startedAt = performance.now();
            timer = setTimeout(() => goTo(index + 1), remaining);
        }
    }

    // Tombol
    nextBtn && nextBtn.addEventListener('click', () => goTo(index + 1));
    prevBtn && prevBtn.addEventListener('click', () => goTo(index - 1));
    if (toggleBtn) {
        const syncToggle = () => {
            toggleBtn.querySelector('[data-icon-pause]').classList.toggle('hidden', userPaused);
            toggleBtn.querySelector('[data-icon-play]').classList.toggle('hidden', !userPaused);
            toggleBtn.setAttribute('aria-label', userPaused ? 'Putar slide otomatis' : 'Jeda slide otomatis');
        };
        toggleBtn.addEventListener('click', () => {
            userPaused = !userPaused;
            root.classList.toggle('no-autoplay', userPaused && reduceMotion);
            syncToggle();
            userPaused ? pause() : resume();
        });
        syncToggle();
    }

    // Hover / fokus keyboard menjeda
    root.addEventListener('mouseenter', () => { hovering = true; pause(); });
    root.addEventListener('mouseleave', () => { hovering = false; resume(); });
    root.addEventListener('keydown', e => {
        if (e.key === 'ArrowRight') { e.preventDefault(); goTo(index + 1); }
        if (e.key === 'ArrowLeft') { e.preventDefault(); goTo(index - 1); }
    });

    // Hemat sumber daya: berhenti saat tab tidak terlihat
    document.addEventListener('visibilitychange', () => { document.hidden ? pause() : resume(); });

    // Geser (swipe) di layar sentuh
    let sx = 0, sy = 0, swiping = false;
    root.addEventListener('touchstart', e => { sx = e.touches[0].clientX; sy = e.touches[0].clientY; swiping = true; hovering = true; pause(); }, { passive: true });
    root.addEventListener('touchend', e => {
        if (!swiping) return;
        swiping = false; hovering = false;
        const dx = e.changedTouches[0].clientX - sx, dy = e.changedTouches[0].clientY - sy;
        if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.4) goTo(index + (dx < 0 ? 1 : -1));
        else resume();
    }, { passive: true });

    // Parallax ringan mengikuti mouse (hanya perangkat dengan mouse)
    if (!reduceMotion && window.matchMedia('(hover: hover)').matches) {
        root.addEventListener('mousemove', e => {
            const r = root.getBoundingClientRect();
            const x = (e.clientX - r.left) / r.width - 0.5;
            const y = (e.clientY - r.top) / r.height - 0.5;
            root.querySelectorAll('[data-parallax]').forEach(el => {
                el.style.setProperty('--px', (x * -26).toFixed(1) + 'px');
                el.style.setProperty('--py', (y * -18).toFixed(1) + 'px');
            });
        });
        root.addEventListener('mouseleave', () => {
            root.querySelectorAll('[data-parallax]').forEach(el => { el.style.setProperty('--px', '0px'); el.style.setProperty('--py', '0px'); });
        });
    }

    render();
    restartProgress();
    schedule(DURATION);
    applyPause();
}

// ==========================================
// 2. STICKY PURCHASE BAR
// ==========================================
function initStickyPurchaseBar() {
    const stickyBar = document.getElementById('sticky-purchase-bar');
    const mainActionArea = document.getElementById('main-purchase-actions');
    if (!stickyBar) return;

    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY || window.pageYOffset;
        if (scrollPos > 450) {
            stickyBar.classList.add('visible');
        } else {
            stickyBar.classList.remove('visible');
        }
    }, { passive: true });
}

// ==========================================
// 3. LIVE SEARCH WITH AUTO-SUGGESTIONS
// ==========================================
function initLiveSearch() {
    const searchInputs = document.querySelectorAll('.live-search-input');
    
    searchInputs.forEach(input => {
        const container = input.closest('.search-container');
        if (!container) return;

        let resultsBox = container.querySelector('.search-results-dropdown');
        if (!resultsBox) {
            resultsBox = document.createElement('div');
            resultsBox.className = 'search-results-dropdown absolute left-0 right-0 top-full mt-2 bg-white rounded-2xl shadow-2xl border border-[#EAE8E2] hidden z-50 overflow-hidden';
            container.appendChild(resultsBox);
        }

        let debounceTimeout = null;

        input.addEventListener('input', function () {
            clearTimeout(debounceTimeout);
            const query = this.value.trim();

            if (query.length < 2) {
                resultsBox.innerHTML = '';
                resultsBox.classList.add('hidden');
                return;
            }

            debounceTimeout = setTimeout(() => {
                fetch(`/api/search?q=${encodeURIComponent(query)}`)
                    .then(res => res.json())
                    .then(data => {
                        if (!data.results || data.results.length === 0) {
                            resultsBox.innerHTML = `
                                <div class="p-4 text-center text-sm text-gray-500">
                                    Tidak ada buku yang cocok dengan "<span class="font-medium text-[#234638]">${escapeHtml(query)}</span>"
                                </div>
                            `;
                            resultsBox.classList.remove('hidden');
                            return;
                        }

                        let html = '<div class="py-2 divide-y divide-gray-100 max-h-96 overflow-y-auto">';
                        data.results.forEach(item => {
                            html += `
                                <a href="${item.url}" class="flex items-center gap-3.5 px-4 py-2.5 hover:bg-[#F8F5EF] transition duration-150">
                                    <img src="${item.cover_image}" alt="${escapeHtml(item.title)}" class="w-10 h-14 object-cover rounded shadow-sm flex-shrink-0">
                                    <div class="flex-grow min-w-0">
                                        <h4 class="text-xs font-semibold text-[#292D2B] truncate">${escapeHtml(item.title)}</h4>
                                        <p class="text-[11px] text-gray-500 truncate">${escapeHtml(item.author)}</p>
                                        <div class="flex items-center gap-2 mt-0.5">
                                            <span class="text-xs font-bold text-[#234638]">${item.price}</span>
                                            ${item.normal_price ? `<span class="text-[10px] text-gray-400 line-through">${item.normal_price}</span>` : ''}
                                        </div>
                                    </div>
                                </a>
                            `;
                        });
                        html += `
                            <a href="/katalog?q=${encodeURIComponent(query)}" class="block py-2.5 text-center text-xs font-semibold text-[#234638] bg-[#F8F5EF] hover:bg-[#EAE8E2] transition">
                                Lihat Semua Hasil Pencarian &rarr;
                            </a>
                        </div>`;
                        resultsBox.innerHTML = html;
                        resultsBox.classList.remove('hidden');
                    })
                    .catch(err => {
                        console.error('Search error:', err);
                    });
            }, 300);
        });

        // Close when clicking outside
        document.addEventListener('click', (e) => {
            if (!container.contains(e.target)) {
                resultsBox.classList.add('hidden');
            }
        });
    });
}

// ==========================================
// 4. CART & WISHLIST AJAX HELPERS
// ==========================================
function addToCart(bookId, qty = 1, btn = null) {
    const formData = new FormData();
    formData.append('book_id', bookId);
    formData.append('quantity', qty);

    let originalText = '';
    if (btn) {
        originalText = btn.innerHTML;
        btn.innerHTML = `<svg class="animate-spin -ml-1 mr-2 h-4 w-4 inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Menambahkan...`;
        btn.disabled = true;
    }

    fetch('/keranjang/tambah', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showToast(data.message, 'success');
            updateCartBadges(data.cart_count);
        } else {
            showToast(data.message || 'Gagal menambahkan buku.', 'error');
        }
    })
    .catch(err => {
        showToast('Terjadi kesalahan jaringan.', 'error');
    })
    .finally(() => {
        if (btn) {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
}

function toggleWishlist(bookId, btn = null) {
    const formData = new FormData();
    formData.append('book_id', bookId);

    fetch('/wishlist/toggle', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => {
        if (res.status === 401) {
            window.location.href = (window.APP_BASE || '') + '/login';
            return null;
        }
        return res.json();
    })
    .then(data => {
        if (!data) return;
        if (data.success) {
            showToast(data.message, 'success');
            updateWishlistBadges(data.wishlist_count);
            if (btn) {
                const icon = btn.querySelector('svg');
                if (icon) {
                    if (data.added) {
                        icon.setAttribute('fill', 'currentColor');
                        btn.classList.add('text-rose-500');
                    } else {
                        icon.setAttribute('fill', 'none');
                        btn.classList.remove('text-rose-500');
                    }
                }
            }
        } else {
            showToast(data.message, 'error');
        }
    })
    .catch(err => {
        showToast('Gagal memproses wishlist.', 'error');
    });
}

function updateCartBadges(count) {
    document.querySelectorAll('.cart-badge-count').forEach(el => {
        el.textContent = count;
        el.classList.toggle('hidden', count === 0);
    });
}

function updateWishlistBadges(count) {
    document.querySelectorAll('.wishlist-badge-count').forEach(el => {
        el.textContent = count;
        el.classList.toggle('hidden', count === 0);
    });
}

function initCartCounter() {
    fetch('/api/cart/count')
        .then(res => res.json())
        .then(data => {
            if (data.count !== undefined) updateCartBadges(data.count);
        }).catch(() => {});

    fetch('/api/wishlist/count')
        .then(res => res.json())
        .then(data => {
            if (data.count !== undefined) updateWishlistBadges(data.count);
        }).catch(() => {});
}

// ==========================================
// 5. TOAST NOTIFICATIONS
// ==========================================
function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bgColors = {
        success: 'bg-[#234638] text-white',
        error: 'bg-rose-600 text-white',
        info: 'bg-[#292D2B] text-white'
    };

    const icons = {
        success: '✓',
        error: '✕',
        info: 'ℹ'
    };

    toast.className = `toast flex items-center gap-3 px-5 py-3.5 rounded-xl shadow-xl text-sm font-medium ${bgColors[type] || bgColors.info}`;
    toast.innerHTML = `
        <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center font-bold text-xs flex-shrink-0">${icons[type]}</span>
        <span>${escapeHtml(message)}</span>
    `;

    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(10px)';
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

// ==========================================
// 6. COPY TO CLIPBOARD HELPER
// ==========================================
function copyToClipboard(text, msg = 'Tersalin ke papan klip!') {
    navigator.clipboard.writeText(text).then(() => {
        showToast(msg, 'success');
    }).catch(() => {
        showToast('Gagal menyalin.', 'error');
    });
}

// ==========================================
// 7. MOBILE MENU
// ==========================================
function initMobileMenu() {
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('close-mobile-menu');

    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.remove('hidden');
        });
    }

    if (closeBtn && mobileMenu) {
        closeBtn.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
        });
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
