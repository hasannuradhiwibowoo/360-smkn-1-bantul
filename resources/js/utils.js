/**
 * Utility helpers yang dipakai di seluruh halaman publik.
 */

/** Ambil elemen */
export const qs = (selector, scope = document) => scope.querySelector(selector);
export const qsa = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

/** throttle sederhana berbasis requestAnimationFrame */
export function rafThrottle(callback) {
    let ticking = false;

    return (...args) => {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(() => {
            callback(...args);
            ticking = false;
        });
    };
}

/** Debounce */
export function debounce(callback, delay = 250) {
    let timer;
    return (...args) => {
        clearTimeout(timer);
        timer = setTimeout(() => callback(...args), delay);
    };
}

/** Format ukuran file */
export function formatBytes(bytes) {
    if (!bytes || bytes <= 0) return '0 B';
    const units = ['B', 'KB', 'MB', 'GB'];
    const i = Math.min(Math.floor(Math.log(bytes) / Math.log(1024)), units.length - 1);
    return `${(bytes / 1024 ** i).toFixed(i === 0 ? 0 : 1)} ${units[i]}`;
}

/** Delegasi event global via data attribute */
export function onDelegated(eventName, selector, handler) {
    document.addEventListener(eventName, (event) => {
        const target = event.target.closest(selector);
        if (target) handler(event, target);
    });
}

/** Deteksi perangkat low-end untuk mengurangi beban animasi */
export function isLowEndDevice() {
    if (typeof navigator === 'undefined') return false;
    const mem = navigator.deviceMemory ?? 8;
    const cores = navigator.hardwareConcurrency ?? 8;
    const conn = navigator.connection?.saveData === true;
    return mem <= 2 || cores <= 2 || conn;
}

export const prefersReducedMotion = () =>
    typeof window !== 'undefined'
    && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
