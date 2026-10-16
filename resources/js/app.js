import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import Lenis from 'lenis';
import { qs, qsa, prefersReducedMotion, isLowEndDevice } from './utils';
import { initAssistant } from './assistant';

window.Alpine = Alpine;

Alpine.plugin(collapse);

/* ==========================================================================
   ADMIN — konfirmasi hapus (dipakai oleh x-confirm-delete)
   ========================================================================== */
let confirmDialogState = null;

/**
 * Dialog konfirmasi hapus — state dibagikan ke seluruh halaman.
 *
 * State-nya dibungkus Alpine.reactive() dan yang disimpan adalah PROXY-nya,
 * bukan objek mentah. Ini bukan hiasan: ask() dipanggil dari handler submit
 * biasa (lihat initConfirm), di luar konteks Alpine. Kalau yang disimpan objek
 * mentah, penulisan this.title di dalam ask() tidak melewati set-trap proxy,
 * sehingga efek reaktif Alpine tidak pernah dijalankan — dialog tetap terbuka
 * tetapi judul dan label tombolnya tetap nilai awal, dan staf melihat
 * "Konfirmasi Penghapusan / Ya, Hapus" untuk setiap data yang dihapus.
 *
 * Alpine.reactive() mengembalikan proxy yang sama bila dipanggil ulang untuk
 * objek yang sudah reaktif, jadi Alpine boleh tetap memanggilnya saat
 * menginisialisasi komponen tanpa menghasilkan dua state terpisah.
 */
function confirmDialog() {
    if (confirmDialogState) return confirmDialogState;

    confirmDialogState = Alpine.reactive({
        open: false,
        title: 'Konfirmasi Penghapusan',
        message: 'Tindakan ini tidak dapat dibatalkan.',
        confirmLabel: 'Ya, Hapus',
        onConfirm: null,

        ask(config) {
            this.title = config.title || this.title;
            this.message = config.message || this.message;
            this.confirmLabel = config.confirmLabel || this.confirmLabel;
            this.onConfirm = config.onConfirm || null;
            this.open = true;
        },

        cancel() {
            this.open = false;
            this.onConfirm = null;
        },

        confirm() {
            const callback = this.onConfirm;
            this.open = false;
            this.onConfirm = null;
            if (typeof callback === 'function') callback();
        },
    });

    return confirmDialogState;
}

Alpine.data('confirmDialog', confirmDialog);

/* ==========================================================================
   RICH EDITOR — konten kaya ringan untuk field konten/deskripsi panjang
   ========================================================================== */
Alpine.data('richEditor', () => ({
    init() {
        this.$nextTick(() => this.sync());
    },

    exec(command) {
        this.$refs.editor.focus();
        document.execCommand(command, false);
        this.sync();
    },

    sync() {
        if (this.$refs.input && this.$refs.editor) {
            this.$refs.input.value = this.$refs.editor.innerHTML;
        }
    },
}));

/* ==========================================================================
   SCROLL LOCK — dipakai drawer & modal.
   `overflow-hidden` saja tidak cukup saat Lenis aktif (Lenis menggerakkan
   scroll lewat JS), jadi instance Lenis juga dihentikan lalu dijalankan lagi.
   ========================================================================== */
function setScrollLock(locked) {
    document.body.classList.toggle('overflow-hidden', locked);

    const lenis = window.lenis;
    if (!lenis) return;

    if (locked) lenis.stop();
    else lenis.start();
}

/* ==========================================================================
   NAVBAR — sticky, scroll state, mobile drawer, keyboard accessible
   ========================================================================== */
function initNavbar() {
    const nav = qs('[data-navbar]');
    if (!nav) return;

    /* State scroll — stabil, tanpa layout shift (hanya warna & shadow). */
    let ticking = false;
    const applyScrollState = () => {
        nav.classList.toggle('is-scrolled', window.scrollY > 8);
        ticking = false;
    };
    const onScroll = () => {
        if (ticking) return;
        ticking = true;
        window.requestAnimationFrame(applyScrollState);
    };

    applyScrollState();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* --- Mobile drawer --- */
    const toggle = qs('[data-nav-toggle]');
    const drawer = qs('[data-nav-drawer]');
    const backdrop = qs('[data-nav-backdrop]');
    const closeBtn = qs('[data-nav-close]');

    if (!toggle || !drawer) return;

    const setDrawer = (open) => {
        drawer.classList.toggle('hidden', !open);
        drawer.classList.toggle('translate-x-full', !open);
        backdrop?.classList.toggle('hidden', !open);
        toggle.setAttribute('aria-expanded', String(open));
        setScrollLock(open);
        if (open) {
            drawer.querySelector('a, button')?.focus();
        } else {
            toggle.focus();
        }
    };

    toggle.addEventListener('click', () => setDrawer(true));
    closeBtn?.addEventListener('click', () => setDrawer(false));
    backdrop?.addEventListener('click', () => setDrawer(false));

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !drawer.classList.contains('hidden')) setDrawer(false);
    });

    /* --- Desktop dropdown — klik untuk buka/tutup (tanpa hover) --- */
    const dropdownItems = [];

    const closeAllDropdowns = () => {
        dropdownItems.forEach((item) => item.close());
    };

    qsa('[data-dropdown]').forEach((dd) => {
        const trigger = dd.querySelector('[data-dropdown-trigger]');
        const panel = dd.querySelector('[data-dropdown-panel]');
        if (!trigger || !panel) return;

        const open = () => {
            closeAllDropdowns();
            dd.classList.add('is-open');
            panel.classList.remove('invisible', 'opacity-0', 'translate-y-1');
            panel.setAttribute('aria-hidden', 'false');
            trigger.setAttribute('aria-expanded', 'true');
        };

        const close = () => {
            panel.classList.add('invisible', 'opacity-0', 'translate-y-1');
            panel.setAttribute('aria-hidden', 'true');
            trigger.setAttribute('aria-expanded', 'false');
            dd.classList.remove('is-open');
        };

        trigger.addEventListener('click', (e) => {
            if (window.matchMedia('(max-width: 1023px)').matches) return;
            e.preventDefault();
            e.stopPropagation();
            dd.classList.contains('is-open') ? close() : open();
        });

        trigger.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                open();
                panel.querySelector('a')?.focus();
            }
            if (e.key === 'Escape') {
                close();
                trigger.focus();
            }
        });

        panel.addEventListener('keydown', (e) => {
            const items = qsa('a, button:not([disabled])', panel);
            const index = items.indexOf(document.activeElement);

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                items[(index + 1) % items.length]?.focus();
            }
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (index <= 0) trigger.focus();
                else items[index - 1]?.focus();
            }
            if (e.key === 'Escape') {
                close();
                trigger.focus();
            }
            if (e.key === 'Tab') close();
        });

        dropdownItems.push({ dd, trigger, panel, open, close });
    });

    /* Klik di luar dropdown menutup dropdown yang terbuka. */
    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-dropdown]')) return;
        closeAllDropdowns();
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAllDropdowns();
    });

    /* Tutup dropdown saat berpindah halaman lewat link di dalam panel. */
    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-dropdown-panel] a')) closeAllDropdowns();
    });

    /* --- Mobile accordion --- */
    qsa('[data-accordion-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const panel = trigger.nextElementSibling;
            if (!panel) return;
            const icon = trigger.querySelector('[data-accordion-icon]');
            const open = panel.classList.toggle('hidden') === false;
            icon?.classList.toggle('rotate-180', open);
            trigger.setAttribute('aria-expanded', String(open));
        });
    });
}

/* ==========================================================================
   SCROLL REVEAL — IntersectionObserver, hemat performa
   - Urutan animasi mengikuti urutan elemen di dalam induknya (bukan indeks global).
   - Animasi dijalankan ulang setiap kali elemen kembali masuk ke layar,
     kecuali elemen bertanda `data-reveal-once` (mis. grid logo mitra):
     setelah tampil, observer dilepas supaya scroll tetap ringan.
   ========================================================================== */
function initScrollReveal() {
    const items = qsa('[data-reveal]');
    if (!items.length) return;

    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        items.forEach((el) => el.classList.add('is-visible'));
        return;
    }

    /* Stagger per induk: delay berdasarkan posisi elemen di antara saudaranya. */
    const groups = new Map();
    items.forEach((el) => {
        const parent = el.parentElement ?? document.body;
        if (!groups.has(parent)) groups.set(parent, []);
        groups.get(parent).push(el);
    });

    groups.forEach((siblings) => {
        siblings.forEach((el, index) => {
            el.style.setProperty('--reveal-delay', `${Math.min(index, 5) * 60}ms`);
        });
    });

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');

                    if (entry.target.hasAttribute('data-reveal-once')) {
                        observer.unobserve(entry.target);
                    }
                } else {
                    /* Elemen keluar layar → reset agar animasi berjalan lagi saat muncul kembali. */
                    entry.target.classList.remove('is-visible');
                }
            });
        },
        { rootMargin: '0px 0px -8% 0px', threshold: 0 },
    );

    items.forEach((el) => observer.observe(el));
}

/* ==========================================================================
   HERO VIDEO — lazy play, hemat data untuk perangkat low-end
   ========================================================================== */
function initHeroVideo() {
    const video = qs('[data-hero-video]');
    if (!video) return;

    const poster = video.dataset.poster;

    /* Lazy load sumber video lewat IntersectionObserver */
    if (video.dataset.src && 'IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            (entries, obs) => {
                if (!entries.some((e) => e.isIntersecting)) return;
                video.src = video.dataset.src;
                video.load();
                obs.disconnect();
            },
            { rootMargin: '200px' },
        );
        io.observe(video);
    }

    const tryPlay = () => {
        /* Jangan play saat video di luar viewport (di-pause oleh observer). */
        if (video.paused && !isHeroVideoInView) return;
        const promise = video.play();
        if (promise?.catch) promise.catch(() => {});
    };

    /* Hemat decoding: video di-pause saat keluar viewport, lanjut lagi
       saat kembali terlihat. Loop memakai atribut `loop` bawaan. */
    let isHeroVideoInView = true;
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver(
            (entries) => {
                isHeroVideoInView = entries.some((e) => e.isIntersecting);
                if (isHeroVideoInView) {
                    if (!prefersReducedMotion() && video.paused) tryPlay();
                } else {
                    video.pause();
                }
            },
            { threshold: 0.05 },
        );
        io.observe(video);
    }

    if (poster) video.poster = poster;

    video.addEventListener('canplay', () => video.closest('section')?.classList.add('can-play'), { once: true });
    video.addEventListener('error', () => video.classList.add('hidden'), { once: true });

    if (!prefersReducedMotion()) {
        if (document.visibilityState === 'visible') tryPlay();
        video.addEventListener('loadeddata', tryPlay, { once: true });
    } else {
        video.pause();
    }

    document.addEventListener('visibilitychange', () => {
        if (document.visibilityState === 'hidden') video.pause();
        else if (!prefersReducedMotion() && isHeroVideoInView) tryPlay();
    });
}

/* ==========================================================================
   COUNTER ANGKA
   ========================================================================== */
function initCounters() {
    const counters = qsa('[data-counter]');
    if (!counters.length || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseFloat(el.dataset.counter) || 0;
                const suffix = el.dataset.counterSuffix ?? '';
                const duration = 1200;

                if (prefersReducedMotion()) {
                    el.textContent = target.toLocaleString('id-ID') + suffix;
                    observer.unobserve(el);
                    return;
                }

                const start = performance.now();
                const tick = (now) => {
                    const p = Math.min((now - start) / duration, 1);
                    const eased = 1 - (1 - p) ** 3;
                    el.textContent = Math.round(target * eased).toLocaleString('id-ID') + suffix;
                    if (p < 1) requestAnimationFrame(tick);
                    else observer.unobserve(el);
                };
                requestAnimationFrame(tick);
            });
        },
        { threshold: 0.4 },
    );

    counters.forEach((c) => observer.observe(c));
}

/* ==========================================================================
   FILTER / SEARCH FORM — submit otomatis + chip removal
   ========================================================================== */
function initFilters() {
    qsa('[data-filter-form]').forEach((form) => {
        qsa('select[data-auto-submit]', form).forEach((select) => {
            select.addEventListener('change', () => form.submit());
        });

        const search = qs('[data-filter-search]', form);
        if (search) {
            let timer = null;
            search.addEventListener('input', () => {
                clearTimeout(timer);
                if (search.value === '') {
                    form.submit();
                    return;
                }
                timer = setTimeout(() => form.submit(), 600);
            });
        }
    });

    /* Chip filter aktif */
    qsa('[data-filter-chip]').forEach((chip) => {
        chip.addEventListener('click', () => {
            const form = qs(`form[data-filter-form="${chip.dataset.filterChip}"]`);
            if (!form) return;
            const input = qs(`input[name="${chip.dataset.filterKey}"]`, form);
            if (input) input.value = '';
            form.submit();
        });
    });
}

/* ==========================================================================
   FILTER GURU NORMADA — cari nama + filter mata pelajaran (client-side)
   ========================================================================== */
function initTeacherFilter() {
    const root = qs('[data-teacher-filter]');
    if (!root) return;

    const search = qs('[data-teacher-search]', root);
    const grid = qs('[data-teacher-grid]', root);
    const empty = qs('[data-teacher-empty]', root);
    const count = qs('[data-teacher-count]', root);
    const chips = qsa('[data-teacher-chip]', root);
    const cards = qsa('[data-teacher-card]', root);

    if (!grid || cards.length === 0) return;

    let activeSubject = 'all';

    const apply = () => {
        const term = (search?.value ?? '').trim().toLowerCase();
        let visible = 0;

        cards.forEach((card) => {
            const name = card.dataset.teacherName ?? '';
            const subject = card.dataset.teacherSubject ?? '';

            const matchName = term === '' || name.includes(term);
            const matchSubject = activeSubject === 'all' || subject === activeSubject;
            const show = matchName && matchSubject;

            card.classList.toggle('is-hidden', !show);
            if (show) visible += 1;
        });

        if (empty) empty.classList.toggle('is-hidden', visible > 0);
        if (count) count.textContent = `Menampilkan ${visible} guru`;
    };

    if (search) {
        search.addEventListener('input', apply);
    }

    chips.forEach((chip) => {
        chip.addEventListener('click', () => {
            activeSubject = chip.dataset.teacherChip ?? 'all';

            chips.forEach((other) => {
                const isActive = other === chip;
                other.classList.toggle('is-active', isActive);
                other.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            apply();
        });
    });

    apply();
}

/* ==========================================================================
   MODAL — vanilla, accessible
   ========================================================================== */
function initModals() {
    let lastFocused = null;

    const openModal = (modal) => {
        lastFocused = document.activeElement;
        modal.classList.remove('hidden');
        setScrollLock(true);
        modal.querySelector('[data-modal-focus]')?.focus();
    };

    const closeModal = (modal) => {
        modal.classList.add('hidden');
        setScrollLock(false);
        lastFocused?.focus();
    };

    qsa('[data-modal-open]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = qs(`#${btn.dataset.modalOpen}`);
            if (modal) openModal(modal);
        });
    });

    qsa('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const modal = btn.closest('[data-modal]');
            if (modal) closeModal(modal);
        });
    });

    qsa('[data-modal]').forEach((modal) => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal(modal);
        });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key !== 'Escape') return;
        const open = qs('[data-modal]:not(.hidden)');
        if (open) closeModal(open);
    });
}

/* ==========================================================================
   KONFIRMASI HAPUS
   ========================================================================== */
function initConfirm() {
    document.addEventListener('submit', (e) => {
        const form = e.target.closest('[data-confirm]');
        if (!form || form.dataset.confirmed === '1') return;

        const dialog = confirmDialogState;

        if (!dialog) {
            // Fallback bila Alpine belum siap.
            if (window.confirm(form.dataset.confirm || 'Hapus data ini?')) {
                form.dataset.confirmed = '1';
                return;
            }
            e.preventDefault();
            e.stopPropagation();
            return;
        }

        e.preventDefault();
        e.stopPropagation();

        dialog.ask({
            title: form.dataset.confirmTitle || 'Konfirmasi Penghapusan',
            message: form.dataset.confirmMessage || form.dataset.confirm || 'Tindakan ini tidak dapat dibatalkan.',
            confirmLabel: form.dataset.confirmLabel || 'Ya, Hapus',
            onConfirm: () => {
                form.dataset.confirmed = '1';
                form.submit();
            },
        });
    });
}

/* ==========================================================================
   IMAGE LAZY FALLBACK
   ========================================================================== */
function initImageFallback() {
    document.addEventListener(
        'error',
        (e) => {
            const img = e.target;
            if (img instanceof HTMLImageElement && img.dataset.fallback && !img.dataset.failed) {
                img.dataset.failed = '1';
                img.src = img.dataset.fallback;
            }
        },
        true,
    );
}

/* ==========================================================================
   TABS
   ========================================================================== */
function initTabs() {
    qsa('[data-tabs]').forEach((group) => {
        const tabs = qsa('[data-tab]', group);

        const activate = (tab) => {
            tabs.forEach((t) => {
                const target = qs(`#${t.dataset.tab}`);
                const panel = t.getAttribute('aria-controls') ? qs(`#${t.getAttribute('aria-controls')}`) : null;
                const selected = t === tab;

                t.setAttribute('aria-selected', String(selected));
                t.setAttribute('tabindex', selected ? '0' : '-1');
                t.classList.toggle('is-active', selected);
                panel?.classList.toggle('hidden', !selected);
            });
        };

        tabs.forEach((tab, i) => {
            tab.addEventListener('click', () => activate(tab));
            tab.addEventListener('keydown', (e) => {
                const dir = e.key === 'ArrowRight' ? 1 : e.key === 'ArrowLeft' ? -1 : 0;
                if (!dir) return;
                e.preventDefault();
                const next = tabs[(i + dir + tabs.length) % tabs.length];
                next.focus();
                activate(next);
            });
        });
    });
}

/* ==========================================================================
   SMOOTH SCROLL — Lenis (inertia halus seperti web referensi)
   - Dimatikan untuk prefers-reduced-motion dan perangkat low-end: mereka
     tetap memakai scroll native agar tidak berat dan tetap aksesibel.
   - `anchors: true` membuat tautan dalam-halaman (#id) ikut dianimasikan.
   - Lenis menangani scroll container global; area gulir bersarang (drawer
     mobile, panel asisten, sidebar admin) sudah memakai `overscroll-contain`
     sehingga tetap native dan tidak tertutup.
   ========================================================================== */
function initSmoothScroll() {
    if (prefersReducedMotion() || isLowEndDevice()) return;

    /* Panel admin memakai scroll native: lebih andal untuk tabel & form panjang. */
    if (qs('#admin-content')) return;

    const lenis = new Lenis({
<<<<<<< HEAD
        /* lerp tinggi (0.8): halaman mengikuti roda mouse hampir seketika —
           saat user berhenti scroll, halaman langsung berhenti juga, tanpa
           melayang panjang. Turunkan (mis. 0.5) jika ingin sedikit inersia. */
        lerp: 0.8,
=======
        lerp: 0.16,
>>>>>>> 224264d6bad971adc4cc74df63bb92b659838721
        wheelMultiplier: 1,
        smoothWheel: true,
        anchors: true,
    });

    window.lenis = lenis;

    const raf = (time) => {
        lenis.raf(time);
        requestAnimationFrame(raf);
    };
    requestAnimationFrame(raf);
}

/* ==========================================================================
   BOOT
   ========================================================================== */
function boot() {
    initNavbar();
    initScrollReveal();
    initHeroVideo();
    initCounters();
    initFilters();
    initTeacherFilter();
    initModals();
    initConfirm();
    initImageFallback();
    initTabs();
    initSmoothScroll();
    initAssistant();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        boot();
        Alpine.start();
    }, { once: true });
} else {
    boot();
    Alpine.start();
}

export { initNavbar, initScrollReveal, initHeroVideo, initModals, initTeacherFilter, initAssistant };
