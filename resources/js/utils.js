/**
 * Utility helpers yang dipakai di halaman publik.
 */

/** Ambil elemen */
export const qs = (selector, scope = document) => scope.querySelector(selector);
export const qsa = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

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
