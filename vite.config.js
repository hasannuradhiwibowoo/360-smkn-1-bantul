import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';
import os from 'node:os';

/* Deteksi IP LAN (Wi-Fi/Ethernet) agar dev server bisa dibuka dari HP
   di jaringan yang sama. Diprioritaskan 192.168.x / 10.x dan mengabaikan
   interface internal Docker (172.17–31.x). */
function lanIp() {
    const candidates = [];

    for (const nets of Object.values(os.networkInterfaces())) {
        for (const net of nets ?? []) {
            if (net.family === 'IPv4' && ! net.internal) {
                candidates.push(net.address);
            }
        }
    }

    return candidates.find((ip) => /^(192\.168|10)\./.test(ip)) ?? candidates[0] ?? 'localhost';
}

const devHost = lanIp();

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        /* host: true → listen di semua interface (0.0.0.0) supaya HP di
           Wi-Fi yang sama bisa memuat aset & HMR. origin memastikan file
           public/hot berisi alamat LAN, bukan 127.0.0.1. */
        host: true,
        port: 5173,
        strictPort: true,
        origin: `http://${devHost}:5173`,
        cors: true,
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
