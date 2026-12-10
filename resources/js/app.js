import Lenis from 'lenis';
import { qs, qsa, prefersReducedMotion, isLowEndDevice } from './utils';

/* ==========================================================================
   NAVBAR — status scroll (warna & bayangan)
   ========================================================================== */
function initNavbar() {
    const nav = qs('[data-navbar]');
    if (!nav) return;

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
}

/* ==========================================================================
   SCROLL REVEAL — IntersectionObserver, hemat performa
   - Urutan animasi mengikuti urutan elemen di dalam induknya (bukan indeks global).
   - Animasi dijalankan ulang setiap kali elemen kembali masuk ke layar,
     kecuali elemen bertanda `data-reveal-once`: setelah tampil, observer
     dilepas supaya scroll tetap ringan.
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
        const promise = video.play();
        if (promise?.catch) promise.catch(() => {});
    };

    video.loop = false;
    video.addEventListener('ended', () => {
        video.currentTime = 0;
        tryPlay();
    });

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
        else if (!prefersReducedMotion()) tryPlay();
    });
}

/* ==========================================================================
   SMOOTH SCROLL — Lenis (inertia halus seperti web referensi)
   - Dimatikan untuk prefers-reduced-motion dan perangkat low-end: mereka
     tetap memakai scroll native agar tidak berat dan tetap aksesibel.
   - `anchors: true` membuat tautan dalam-halaman (#id) ikut dianimasikan.
   ========================================================================== */
function initSmoothScroll() {
    if (prefersReducedMotion() || isLowEndDevice()) return;

    const lenis = new Lenis({
        lerp: 0.1,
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
    initSmoothScroll();
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
    boot();
}

export { initNavbar, initScrollReveal, initHeroVideo };
