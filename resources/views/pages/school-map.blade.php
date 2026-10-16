@extends('layouts.app')

@section('title', 'School Map & 360 Virtual Tour | SMK Negeri 1 Bantul')
@section('meta_description', 'Jelajahi denah dan ruang SMK Negeri 1 Bantul secara virtual dengan panorama 360 derajat interaktif.')

{{-- Halaman imersif: hanya navbar di atas, sisanya viewer 360 penuh layar. --}}
@section('dark-hero', true)
@section('navbar-transparent', true)
@section('no-footer', true)

@push('head')
    <link rel="stylesheet" href="{{ asset('vendor/pannellum/pannellum.css') }}">
    <style>
        /* Viewer 360 penuh layar, berada di belakang navbar transparan. */
        .pnlm-container {
            font-family: inherit !important;
            background: #0f172a;
        }

        /* Nama lokasi bawaan Pannellum di kiri bawah foto dihilangkan:
           judul lokasi sudah ada di kotak navigasi bawah. */
        .pnlm-panorama-info { display: none !important; }

        #panorama-viewer {
            height: 100vh;
            height: 100svh;
        }

        #schoolmap-minimap {
            position: fixed;
            right: max(1rem, env(safe-area-inset-right));
            /* Naik ke atas tombol AI mengambang (h-14 + pb-4/sm:pb-6 = 80px). */
            bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 5.5rem);
            z-index: 55;
            /* Sedikit lebih lebar daripada sebelumnya supaya bingkai putih di
               sekeliling denah tetap menyisakan area peta yang lega. */
            width: min(240px, 42vw);
            /* Bingkai putih: peta tidak lagi menyentuh tepi kartu. */
            padding: 0.5rem;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.1);
            border-radius: 0.85rem;
            background: #fff;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.32);
        }

        #schoolmap-minimap-backdrop {
            position: fixed;
            inset: 0;
            z-index: 59;
            border: 0;
            background: rgba(15, 23, 42, 0.46);
            cursor: default;
        }

        #schoolmap-minimap-backdrop[hidden] { display: none !important; }

        #schoolmap-minimap.is-expanded {
            top: 50%;
            right: auto;
            bottom: auto;
            left: 50%;
            z-index: 60;
            display: flex;
            width: min(960px, 92vw);
            height: min(82dvh, 780px);
            flex-direction: column;
            transform: translate(-50%, -50%);
        }

        /* Kotak informasi bawah ala Google Maps (bottom sheet). */
        #schoolmap-bottomsheet {
            position: fixed;
            left: max(1rem, env(safe-area-inset-left));
            bottom: max(1rem, env(safe-area-inset-bottom));
            z-index: 55;
            width: min(24rem, calc(100vw - 2rem - 4.25rem));
            padding: 0 1rem 0.8rem;
            border-radius: 1.25rem;
            background: #fff;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.35);
        }

        .schoolmap-sheet-handle {
            width: 2.75rem;
            height: 0.28rem;
            margin: 0.5rem auto 0.45rem;
            border-radius: 9999px;
            background: #dadce0;
        }

        .schoolmap-sheet-header {
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        #schoolmap-sheet-title {
            flex: 1;
            min-width: 0;
            margin: 0;
            overflow: hidden;
            color: #202124;
            font-size: 1.02rem;
            font-weight: 600;
            line-height: 1.3;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .schoolmap-sheet-iconbutton {
            display: inline-flex;
            width: 2.35rem;
            height: 2.35rem;
            flex: none;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 9999px;
            background: #eef2f6;
            color: #1f2937;
            cursor: pointer;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .schoolmap-sheet-iconbutton:hover { background: #e2e8f0; }
        .schoolmap-sheet-iconbutton:active { transform: scale(0.94); }
        .schoolmap-sheet-iconbutton:focus-visible { outline: 2px solid #0284c7; outline-offset: 2px; }

        /* Notifikasi kecil di atas kotak saat link lokasi disalin. */
        #schoolmap-share-toast {
            position: absolute;
            right: 0;
            bottom: calc(100% + 0.55rem);
            padding: 0.4rem 0.7rem;
            border-radius: 0.6rem;
            background: rgba(15, 23, 42, 0.92);
            color: #fff;
            font-size: 0.7rem;
            font-weight: 600;
            white-space: nowrap;
            opacity: 0;
            transform: translateY(4px);
            transition: opacity 0.2s ease, transform 0.2s ease;
            pointer-events: none;
        }

        #schoolmap-share-toast.is-visible { opacity: 1; transform: translateY(0); }

        .schoolmap-sheet-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 0.7rem;
        }

        .schoolmap-sheet-button {
            display: inline-flex;
            flex: 1;
            min-width: 0;
            min-height: 2.5rem;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
            padding: 0 0.55rem;
            border: 0;
            border-radius: 9999px;
            background: #e8f3f1;
            color: #00796b;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            white-space: nowrap;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, transform 0.15s ease;
        }

        .schoolmap-sheet-button:hover { background: #d9ece8; }
        .schoolmap-sheet-button:active { transform: scale(0.97); }
        .schoolmap-sheet-button:focus-visible { outline: 2px solid #00796b; outline-offset: 2px; }
        .schoolmap-sheet-button[aria-pressed="true"],
        .schoolmap-sheet-button[aria-expanded="true"] { background: #00796b; color: #fff; }

        /* Panel Cari Rute kini muncul di atas bottom sheet. */
        #schoolmap-route-panel {
            position: fixed;
            left: max(1rem, env(safe-area-inset-left));
            bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 8.5rem);
            top: auto;
            z-index: 58;
            display: flex;
            width: min(320px, calc(100vw - 2rem - 4.25rem));
            max-height: calc(100dvh - 12rem);
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.85);
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 14px 44px rgba(15, 23, 42, 0.32);
            backdrop-filter: blur(10px);
        }

        #schoolmap-route-panel[hidden],
        #schoolmap-route-panel [hidden] { display: none !important; }

        #schoolmap-minimap-map {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            border-radius: 0.5rem;
            background: #f1f5f9;
            cursor: grab;
            /* Matikan gestur bawaan browser (scroll/zoom halaman, ketuk-ganda
               zoom) agar geser satu jari & cubit di minimap selalu diterima
               penuh sebagai pointer event — tidak dibatalkan di tengah geser. */
            touch-action: none;
            /* Peta digeser lewat pointer event, bukan seleksi/teks. */
            user-select: none;
            -webkit-user-select: none;
            -webkit-touch-callout: none;
        }

        #schoolmap-minimap.is-expanded #schoolmap-minimap-map {
            height: auto;
            min-height: 0;
            flex: 1;
        }

        /* Kursor berubah selama peta digeser (klik kiri mouse ditahan). */
        #schoolmap-minimap-map.is-panning { cursor: grabbing; }

        /* Kontrol zoom (+/−) mengapung di pojok kanan atas peta. Ditaruh di
           atas — bukan bawah — supaya tidak tertutup kotak navigasi di layar
           HP, tempat minimap memenuhi paruh bawah layar. */
        #schoolmap-minimap-zoom {
            position: absolute;
            right: 0.5rem;
            top: 0.5rem;
            z-index: 3;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            border: 1px solid rgba(15, 23, 42, 0.12);
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.94);
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
        }

        #schoolmap-minimap-zoom button {
            display: flex;
            width: 2rem;
            height: 2rem;
            align-items: center;
            justify-content: center;
            border: 0;
            background: transparent;
            color: #172033;
            font-size: 1.15rem;
            font-weight: 700;
            line-height: 1;
            cursor: pointer;
            transition: background 0.12s ease;
        }

        #schoolmap-minimap-zoom button:hover { background: #eef2f6; }
        #schoolmap-minimap-zoom button:active { background: #e2e8f0; }
        #schoolmap-minimap-zoom button:focus-visible { outline: 2px solid #0284c7; outline-offset: -2px; }
        #schoolmap-minimap-zoom button + button { border-top: 1px solid rgba(15, 23, 42, 0.12); }
        #schoolmap-minimap-zoom button:disabled { color: #cbd5e1; cursor: default; }
        #schoolmap-minimap-zoom button:disabled:hover { background: transparent; }

        /* Tombol "ikuti posisi saya": menempel di kiri atas peta, sejajar
           dengan kontrol zoom. Saat aktif (mengikuti), warnanya menyala. */
        #schoolmap-follow-button {
            position: absolute;
            left: 0.5rem;
            top: 0.5rem;
            z-index: 3;
            display: flex;
            width: 2rem;
            height: 2rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(15, 23, 42, 0.12);
            border-radius: 0.5rem;
            background: rgba(255, 255, 255, 0.94);
            color: #172033;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.18);
            transition: background 0.15s ease, color 0.15s ease;
        }

        #schoolmap-follow-button:hover { background: #eef2f6; }
        #schoolmap-follow-button:focus-visible { outline: 2px solid #0284c7; outline-offset: 2px; }
        #schoolmap-follow-button[aria-pressed="true"] {
            background: #0284c7;
            border-color: #0284c7;
            color: #fff;
        }

        #schoolmap-floor-notice {
            display: none;
            position: fixed;
            top: max(5rem, calc(env(safe-area-inset-top) + 4rem));
            left: 50%;
            z-index: 58;
            width: max-content;
            max-width: min(90vw, 28rem);
            padding: 0.75rem 1rem;
            transform: translateX(-50%);
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 0.75rem;
            background: rgba(15, 23, 42, 0.88);
            color: #fff;
            font-size: 0.8rem;
            font-weight: 600;
            line-height: 1.45;
            text-align: center;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.32);
            backdrop-filter: blur(10px);
        }

        #schoolmap-minimap-canvas {
            position: absolute;
            top: 0;
            left: 0;
            transform-origin: top left;
            transition: top 0.45s ease, left 0.45s ease, width 0.25s ease, height 0.25s ease;
        }

        /* Saat digeser, dicubit, atau di-zoom, transisi dimatikan agar peta
           mengikuti jari/kursor 1:1. Transisi top/left 0.45s hanya dipakai
           untuk animasi pindah lantai/scene, bukan untuk zoom — kalau ikut
           aktif saat zoom, ukuran (0.25s) dan posisi (0.45s) berjalan tidak
           sinkron sehingga peta terlihat "melayang" dulu sebelum diam. */
        #schoolmap-minimap-canvas.is-dragging,
        #schoolmap-minimap-canvas.is-zooming { transition: none; }

        /* `pointer-events: none` + `-webkit-user-drag: none` penting: tanpa ini
           menekan & menyeret di atas gambar memicu drag-and-drop bawaan browser
           (gambar ikut terangkat), bukan gestur geser peta. */
        #schoolmap-minimap-canvas,
        #schoolmap-minimap-canvas img {
            pointer-events: none;
            -webkit-user-drag: none;
            user-select: none;
            -webkit-user-select: none;
        }

        #schoolmap-minimap-canvas img { display: block; width: 100%; height: 100%; }
        #schoolmap-minimap-marker {
            position: absolute;
            z-index: 2;
            top: 94.8%;
            left: 63.6%;
            width: 13px;
            height: 13px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #168cff;
            box-shadow: 0 0 0 3px rgba(22, 140, 255, 0.32), 0 0 12px 5px rgba(22, 140, 255, 0.9);
            transform: translate(-50%, -50%);
            transition: top 0.5s ease, left 0.5s ease;
            animation: minimap-pulse 1.6s ease-out infinite;
            pointer-events: none;
        }

        @keyframes minimap-pulse {
            0%, 100% { box-shadow: 0 0 0 3px rgba(22, 140, 255, 0.32), 0 0 12px 5px rgba(22, 140, 255, 0.9); }
            50% { box-shadow: 0 0 0 7px rgba(22, 140, 255, 0.12), 0 0 18px 8px rgba(22, 140, 255, 0.75); }
        }

        #schoolmap-minimap-route {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
        }

        #schoolmap-minimap-route polyline {
            fill: none;
            stroke-linecap: round;
            stroke-linejoin: round;
            /* Lebar garis tetap dalam piksel layar walau viewBox minimap melar. */
            vector-effect: non-scaling-stroke;
        }

        #schoolmap-minimap-route .schoolmap-route-casing { stroke: rgba(255, 255, 255, 0.92); stroke-width: 7px; }
        #schoolmap-minimap-route .schoolmap-route-line { stroke: #1a73e8; stroke-width: 3.5px; }

        .schoolmap-route-pin {
            position: absolute;
            z-index: 1;
            width: 12px;
            height: 12px;
            border: 2px solid #fff;
            border-radius: 50%;
            background: #16a34a;
            box-shadow: 0 1px 4px rgba(15, 23, 42, 0.4);
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .schoolmap-route-pin--target {
            background: #dc2626;
            animation: route-target-pulse 1.6s ease-out infinite;
        }

        @keyframes route-target-pulse {
            0%, 100% { box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.30), 0 1px 4px rgba(15, 23, 42, 0.4); }
            50% { box-shadow: 0 0 0 7px rgba(220, 38, 38, 0.10), 0 1px 4px rgba(15, 23, 42, 0.4); }
        }

        #schoolmap-route-header {            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.7rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .schoolmap-route-badge {
            display: flex;
            width: 2rem;
            height: 2rem;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: #0284c7;
            color: #fff;
        }

        .schoolmap-route-heading { min-width: 0; flex: 1; }
        .schoolmap-route-heading p { margin: 0; font-size: 0.82rem; font-weight: 700; color: #172033; }
        .schoolmap-route-heading small { display: block; font-size: 0.66rem; line-height: 1.35; color: #64748b; }

        /* `min-height: 0` penting: tanpa itu, isi kolom flex tidak bisa
           menyusut di bawah tinggi kontennya, sehingga daftar pencarian yang
           terbuka akan terpotong `overflow: hidden` panel, bukan digulir. */
        #schoolmap-route-body { flex: 1; min-height: 0; padding: 0.75rem; overflow-y: auto; }

        .schoolmap-route-field {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.7rem;
            font-weight: 700;
            color: #334155;
        }

        /* Kolom pencarian rute (combobox): ketik untuk memfilter daftar
           ruangan, panah atas/bawah untuk menyorot, Enter untuk memilih. */
        .schoolmap-combobox {
            position: relative;
            margin-top: 0.25rem;
        }

        .schoolmap-combobox-icon {
            position: absolute;
            top: 50%;
            left: 0.55rem;
            display: flex;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .schoolmap-combobox-input {
            width: 100%;
            padding: 0.5rem 0.75rem 0.5rem 1.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background: #fff;
            color: #172033;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .schoolmap-combobox-input::placeholder { color: #94a3b8; font-weight: 400; }
        .schoolmap-combobox-input:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; border-color: #0284c7; }

        /* Daftar pilihan mengalir di dalam panel (bukan melayang), jadi tidak
           pernah menutupi kolom pasangan atau tombol aksi; panel yang menggulir
           sendiri saat daftar terbuka. */
        .schoolmap-combobox-list {
            margin: 0.25rem 0 0;
            padding: 0.25rem;
            max-height: 13rem;
            overflow-y: auto;
            overscroll-behavior: contain;
            list-style: none;
            border: 1px solid #e2e8f0;
            border-radius: 0.6rem;
            background: #f8fafc;
        }

        .schoolmap-combobox-option {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.5rem;
            border-radius: 0.45rem;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 500;
            line-height: 1.3;
            cursor: pointer;
        }

        .schoolmap-combobox-option.is-active { background: #eff6ff; color: #075985; }
        .schoolmap-combobox-option[aria-selected="true"] .schoolmap-combobox-label { font-weight: 700; color: #075985; }
        .schoolmap-combobox-option mark { background: transparent; color: #0284c7; font-weight: 700; }

        .schoolmap-combobox-label {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .schoolmap-combobox-floor {
            flex: none;
            padding: 0.1rem 0.35rem;
            border-radius: 9999px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.6rem;
            font-weight: 700;
        }

        .schoolmap-combobox-check { display: flex; flex: none; color: #0284c7; }

        .schoolmap-combobox-empty {
            padding: 0.55rem 0.5rem;
            color: #64748b;
            font-size: 0.74rem;
            text-align: center;
        }

        .schoolmap-route-actions { display: flex; gap: 0.5rem; margin-top: 0.25rem; }

        #schoolmap-route-note {
            margin: 0.6rem 0 0;
            padding: 0.5rem 0.6rem;
            border-radius: 0.5rem;
            background: #fef9c3;
            color: #854d0e;
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1.4;
        }

        #schoolmap-route-result { margin-top: 0.75rem; padding-top: 0.7rem; border-top: 1px solid #e2e8f0; }

        #schoolmap-route-summary { margin: 0 0 0.5rem; font-size: 0.74rem; font-weight: 700; color: #075985; }

        #schoolmap-route-steps { margin: 0; padding: 0; list-style: none; display: grid; gap: 0.25rem; }

        .schoolmap-route-step {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.35rem 0.45rem;
            border-radius: 0.5rem;
            font-size: 0.74rem;
            line-height: 1.35;
            color: #334155;
        }

        .schoolmap-route-step-index {
            display: flex;
            width: 1.3rem;
            height: 1.3rem;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: #e2e8f0;
            color: #475569;
            font-size: 0.62rem;
            font-weight: 700;
        }

        .schoolmap-route-step p { margin: 0.05rem 0 0; }
        .schoolmap-route-step small { display: block; color: #64748b; font-size: 0.66rem; }
        .schoolmap-route-step strong { color: #172033; }
        .schoolmap-route-step.is-active { background: #eff6ff; }
        .schoolmap-route-step.is-active strong { color: #075985; }
        .schoolmap-route-step.is-active .schoolmap-route-step-index { background: #0284c7; color: #fff; }
        .schoolmap-route-step.is-done { opacity: 0.55; }
        .schoolmap-route-step.is-done .schoolmap-route-step-index { background: #16a34a; color: #fff; }

        .schoolmap-route-go { width: 100%; margin-top: 0.75rem; justify-content: center; }

        #schoolmap-route-header {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.7rem 0.75rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .schoolmap-route-badge {
            display: flex;
            width: 2rem;
            height: 2rem;
            flex: none;
            align-items: center;
            justify-content: center;
            border-radius: 9999px;
            background: #0284c7;
            color: #fff;
        }

        .schoolmap-route-heading { min-width: 0; flex: 1; }
        .schoolmap-route-heading p { margin: 0; font-size: 0.82rem; font-weight: 700; color: #172033; }
        .schoolmap-route-heading small { display: block; font-size: 0.66rem; line-height: 1.35; color: #64748b; }

        /* `min-height: 0` penting: tanpa itu, isi kolom flex tidak bisa
           menyusut di bawah tinggi kontennya, sehingga daftar pencarian yang
           terbuka akan terpotong `overflow: hidden` panel, bukan digulir. */
        #schoolmap-route-body { flex: 1; min-height: 0; padding: 0.75rem; overflow-y: auto; }

        .schoolmap-route-field {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.7rem;
            font-weight: 700;
            color: #334155;
        }

        /* Kolom pencarian rute (combobox): ketik untuk memfilter daftar
           ruangan, panah atas/bawah untuk menyorot, Enter untuk memilih. */
        .schoolmap-combobox {
            position: relative;
            margin-top: 0.25rem;
        }

        .schoolmap-combobox-icon {
            position: absolute;
            top: 50%;
            left: 0.55rem;
            display: flex;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .schoolmap-combobox-input {
            width: 100%;
            padding: 0.5rem 0.75rem 0.5rem 1.85rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background: #fff;
            color: #172033;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .schoolmap-combobox-input::placeholder { color: #94a3b8; font-weight: 400; }
        .schoolmap-combobox-input:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; border-color: #0284c7; }

        /* Daftar pilihan mengalir di dalam panel (bukan melayang), jadi tidak
           pernah menutupi kolom pasangan atau tombol aksi; panel yang menggulir
           sendiri saat daftar terbuka. */
        .schoolmap-combobox-list {
            margin: 0.25rem 0 0;
            padding: 0.25rem;
            max-height: 13rem;
            overflow-y: auto;
            overscroll-behavior: contain;
            list-style: none;
            border: 1px solid #e2e8f0;
            border-radius: 0.6rem;
            background: #f8fafc;
        }

        .schoolmap-combobox-option {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.45rem 0.5rem;
            border-radius: 0.45rem;
            color: #334155;
            font-size: 0.78rem;
            font-weight: 500;
            line-height: 1.3;
            cursor: pointer;
        }

        .schoolmap-combobox-option.is-active { background: #eff6ff; color: #075985; }
        .schoolmap-combobox-option[aria-selected="true"] .schoolmap-combobox-label { font-weight: 700; color: #075985; }
        .schoolmap-combobox-option mark { background: transparent; color: #0284c7; font-weight: 700; }

        .schoolmap-combobox-label {
            flex: 1;
            min-width: 0;
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;
        }

        .schoolmap-combobox-floor {
            flex: none;
            padding: 0.1rem 0.35rem;
            border-radius: 9999px;
            background: #e0f2fe;
            color: #0369a1;
            font-size: 0.6rem;
            font-weight: 700;
        }

        .schoolmap-combobox-check { display: flex; flex: none; color: #0284c7; }

        .schoolmap-combobox-empty {
            padding: 0.55rem 0.5rem;
            color: #64748b;
            font-size: 0.74rem;
            text-align: center;
        }

        .schoolmap-route-actions { display: flex; gap: 0.5rem; margin-top: 0.25rem; }

        #schoolmap-route-note {
            margin: 0.6rem 0 0;
            padding: 0.5rem 0.6rem;
            border-radius: 0.5rem;
            background: #fef9c3;
            color: #854d0e;
            font-size: 0.72rem;
            font-weight: 600;
            line-height: 1.4;
        }

        #schoolmap-route-result { margin-top: 0.75rem; padding-top: 0.7rem; border-top: 1px solid #e2e8f0; }

        #schoolmap-route-summary { margin: 0 0 0.5rem; font-size: 0.74rem; font-weight: 700; color: #075985; }

        #schoolmap-route-steps { margin: 0; padding: 0; list-style: none; display: grid; gap: 0.25rem; }

        @media (max-width: 640px) {
            /* Di HP layar dibagi dua: foto 360 paruh atas, minimap paruh bawah
               (edge-to-edge seperti Google Maps di contoh1.jpeg). Kotak
               navigasi tombol duduk di paling bawah; tinggi kotak itu
               disediakan sebagai ruang putih di dalam minimap (lihat
               padding-bottom di bawah) supaya denah tidak tertutup.
               Desktop tidak terpengaruh.
               CATATAN: jangan reset .site-main-overlay di sini — panorama tetap
               harus naik 4rem ke belakang navbar transparan, kalau tidak yang
               terlihat di belakang navbar adalah body putih. */
            :root {
                /* Tinggi kotak navigasi bawah (bottom sheet) yang harus
                   disediakan minimap. Nilai rem mengikuti perhitungan isi
                   #schoolmap-bottomsheet (handle + judul + tombol + padding),
                   lalu ditambah safe-area agar aman di HP berponi. */
                --schoolmap-sheet-h: calc(7.4rem + env(safe-area-inset-bottom));
            }

            /* Panorama paruh atas: +4rem untuk tetap menutupi navbar transparan
               (setara .site-main-overlay), dikurangi tinggi kotak navigasi
               supaya ruang itu berpindah ke minimap, bukan menutupinya. */
            #panorama-viewer {
                height: calc(50svh + 4rem - var(--schoolmap-sheet-h));
            }

            #schoolmap-minimap {
                top: calc(50svh + 4rem - var(--schoolmap-sheet-h));
                bottom: 0;
                left: 0;
                right: 0;
                width: auto;
                /* Kartu tetap mentok layar, tetapi bingkai putih di sekeliling
                   denah tetap dipertahankan (dikecilkan sedikit) supaya peta
                   terlihat "diperluas" dengan latar putih. Ruang bawah
                   disisakan setinggi kotak navigasi: denah berakhir tepat di
                   atas kotak itu, sisa ruangnya menjadi bingkai putih. */
                padding: 0.4rem 0.4rem calc(var(--schoolmap-sheet-h) + 0.4rem);
                border: 0;
                border-radius: 0;
                box-shadow: none;
            }

            #schoolmap-minimap-map { height: 100%; }

            #schoolmap-minimap.is-expanded {
                top: max(0.75rem, env(safe-area-inset-top));
                right: max(0.75rem, env(safe-area-inset-right));
                bottom: max(0.75rem, env(safe-area-inset-bottom));
                left: max(0.75rem, env(safe-area-inset-left));
                width: auto;
                height: auto;
                padding: 0.5rem;
                transform: none;
                border: 1px solid rgba(15, 23, 42, 0.1);
                border-radius: 0.85rem;
                box-shadow: 0 8px 28px rgba(15, 23, 42, 0.32);
            }

            /* Kotak navigasi (share, Lt 1, Lt 2, Rute, Start) memenuhi sisi
               bawah layar: mentok kiri, kanan, dan bawah tanpa celah, seperti
               bottom sheet Google Maps. Hanya sudut atas yang dibulatkan. */
            #schoolmap-bottomsheet {
                left: 0;
                right: 0;
                bottom: 0;
                width: auto;
                padding: 0 max(0.85rem, env(safe-area-inset-left)) calc(0.7rem + env(safe-area-inset-bottom));
                border-radius: 1.25rem 1.25rem 0 0;
                box-shadow: 0 -10px 30px rgba(15, 23, 42, 0.28);
            }
            #schoolmap-sheet-title { font-size: 0.95rem; }
            .schoolmap-sheet-button { font-size: 0.7rem; min-height: 2.3rem; }

            /* Tombol asisten pindah ke kanan bawah kotak foto 360 (di batas
               foto & minimap, seperti tombol perluas di contoh1.jpeg), karena
               sisi bawah kini dipakai kotak navigasi. Garis bawah foto ada di
               y = 50svh + 4rem − tinggi kotak navigasi, jadi tombol
               diletakkan tepat di atasnya: kurangi tinggi tombol (3.5rem)
               dan jarak (0.85rem).
               Panel percakapan tetap membuka dari kanan bawah saat ditekan. */
            #assistant[data-assistant] { z-index: 57; }
            #assistant[data-assistant] [data-assistant-toggle] {
                position: fixed;
                top: calc(50svh - var(--schoolmap-sheet-h) - 0.35rem);
                right: max(1rem, env(safe-area-inset-right));
                bottom: auto;
            }
            /* Saat panel percakapan terbuka, tombol bulat disembunyikan supaya
               tidak menutupi panel (tutup lewat tombol X di header panel). */
            #assistant[data-assistant] [data-assistant-toggle][aria-expanded="true"] { display: none; }

            /* Panel rute membuka menimpa minimap. */
            #schoolmap-route-panel {
                bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 8.5rem);
                width: min(300px, calc(100vw - 2rem - 4rem));
                max-height: min(24rem, calc(100dvh - 14rem));
            }
        }

        @media (max-width: 400px) {
            #schoolmap-floor-notice { top: max(4.5rem, calc(env(safe-area-inset-top) + 3.75rem)); font-size: 0.72rem; }
        }

        /* Hotspot ala Google Maps: panah navigasi rata lantai. */
        .tour-hotspot {
            display: block;
            cursor: pointer;
        }

        /* Pannellum sudah menaruh titik hotspot di posisi proyeksi yang benar, jadi
           panah cukup dibuat "datar" (rotateX) agar terbaca seperti di lantai. */
        .tour-hotspot--nav {
            width: 120px;
            height: 60px;
        }

        .tour-arrow {
            position: absolute;
            top: 50%;
            left: 50%;
            width: 120px;
            height: 60px;
            margin: -30px 0 0 -60px;
            transform: translateY(-14px) perspective(280px) rotateX(62deg);
            transform-origin: 50% 50%;
            opacity: 0.72;
            transition: opacity 0.2s ease;
            will-change: transform;
        }

        /* Dipisah dari transform yang ditulis tiap frame, supaya pembesarannya
           saat kursor mendekat bisa dianimasikan halus lewat CSS. */
        .tour-arrow__glyph {
            display: block;
            width: 100%;
            height: 100%;
            transform-origin: 50% 50%;
            filter: drop-shadow(0 3px 4px rgba(15, 23, 42, 0.5));
            transition: transform 0.18s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .tour-arrow svg {
            display: block;
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .tour-arrow__shape {
            fill: #1a73e8;
            fill-opacity: 0.92;
            stroke: rgba(255, 255, 255, 0.95);
            stroke-width: 5;
            stroke-linejoin: round;
            paint-order: stroke fill;
        }

        .tour-hotspot--nav:hover .tour-arrow {
            opacity: 1;
        }

        .tour-hotspot--nav:hover .tour-arrow__glyph {
            transform: scale(1.35);
        }

        .tour-hotspot--nav:hover .tour-arrow__shape {
            fill: #4285f4;
        }

        /* Chip label ala Google Maps, muncul saat hover. */
        .tour-chip {
            position: absolute;
            left: 50%;
            bottom: 100%;
            margin-bottom: 6px;
            padding: 4px 8px;
            transform: translateX(-50%);
            border-radius: 4px;
            background: #ffffff;
            color: #202124;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.4;
            white-space: nowrap;
            box-shadow: 0 1px 3px rgba(60, 64, 67, 0.3);
            opacity: 0;
            transition: opacity 0.15s ease;
            pointer-events: none;
        }

        .tour-hotspot:hover .tour-chip {
            opacity: 1;
        }
    </style>
@endpush

@section('content')
    <div id="panorama-viewer" class="w-full select-none"></div>

    <aside id="schoolmap-minimap" aria-label="Minimap lokasi tur 360">
        <div id="schoolmap-minimap-map" aria-label="Peta sekolah, sentuh untuk geser, cubit untuk zoom">
            <div id="schoolmap-minimap-canvas">
                <img src="{{ asset('images/denah-lantai-1-360.png') }}"
                     data-floor-one-src="{{ asset('images/denah-lantai-1-360.png') }}"
                     data-floor-two-src="{{ asset('images/denah-lantai-2.svg') }}"
                     draggable="false"
                     alt="Denah sekolah lantai 1 yang menjadi peta tur 360">
                <svg id="schoolmap-minimap-route" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"></svg>
                <span id="schoolmap-minimap-marker" aria-label="Posisi pengguna"></span>
            </div>
            <div id="schoolmap-minimap-zoom" role="group" aria-label="Zoom peta">
                <button type="button" id="schoolmap-zoom-in" aria-label="Perbesar peta">+</button>
                <button type="button" id="schoolmap-zoom-out" aria-label="Perkecil peta">&minus;</button>
                <button type="button" id="schoolmap-minimap-expand" aria-label="Perbesar panel peta" aria-expanded="false" title="Perbesar panel peta">
                    <svg class="schoolmap-minimap-expand-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 4H4v4M16 4h4v4M4 16v4h4M20 16v4h-4" />
                    </svg>
                    <svg class="schoolmap-minimap-collapse-icon" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="17" height="17" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" hidden>
                        <path d="M4 8h5V3M20 8h-5V3M4 16h5v5M20 16h-5v5" />
                    </svg>
                </button>
            </div>
            <button type="button" id="schoolmap-follow-button" aria-label="Ikuti posisi saya" aria-pressed="false" title="Ikuti posisi saya">
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="3.4" />
                    <path d="M12 2v3.2M12 18.8V22M2 12h3.2M18.8 12H22" />
                    <circle cx="12" cy="12" r="8.2" />
                </svg>
            </button>
        </div>
    </aside>
    <button type="button" id="schoolmap-minimap-backdrop" aria-label="Tutup panel peta" hidden></button>

    {{-- Kotak informasi bawah ala Google Maps. --}}
    <section id="schoolmap-bottomsheet" aria-label="Informasi lokasi tur 360">
        <span class="schoolmap-sheet-handle" aria-hidden="true"></span>
        <div class="schoolmap-sheet-header">
            <h2 id="schoolmap-sheet-title">Gerbang Utama</h2>
            <button type="button" id="schoolmap-share-button" class="schoolmap-sheet-iconbutton" aria-label="Bagikan lokasi ini">
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="18" cy="5" r="2.6" /><circle cx="6" cy="12" r="2.6" /><circle cx="18" cy="19" r="2.6" />
                    <path d="m8.4 10.8 7.2-4.2M8.4 13.2l7.2 4.2" />
                </svg>
            </button>
            <span id="schoolmap-share-toast" role="status" aria-live="polite">Link lokasi disalin</span>
        </div>
        <div class="schoolmap-sheet-actions">
            <button type="button" class="schoolmap-sheet-button" data-schoolmap-floor="1" aria-pressed="true">Lt 1</button>
            <button type="button" class="schoolmap-sheet-button" data-schoolmap-floor="2" aria-pressed="false">Lt 2</button>
            <button type="button" id="schoolmap-search-button" class="schoolmap-sheet-button" aria-label="Cari rute lokasi"
                    aria-controls="schoolmap-route-panel" aria-expanded="false" aria-pressed="false">
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <span>Rute</span>
            </button>
        </div>
    </section>

    <section id="schoolmap-route-panel" aria-label="Panduan arah tur 360" hidden>
        <header id="schoolmap-route-header">
            <span class="schoolmap-route-badge" aria-hidden="true">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <div class="schoolmap-route-heading">
                <p>Cari Rute</p>
                <small>Pilih titik awal &amp; tujuan, garis biru muncul di minimap</small>
            </div>
            <button type="button" id="schoolmap-route-close" aria-label="Tutup panduan arah">
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
            </button>
        </header>

        <div id="schoolmap-route-body">
            <div class="schoolmap-route-field">
                <label for="schoolmap-route-start">Titik awal</label>
                <div class="schoolmap-combobox" data-schoolmap-combobox>
                    <span class="schoolmap-combobox-icon" aria-hidden="true">
                        <svg focusable="false" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                    </span>
                    <input type="text" id="schoolmap-route-start" class="schoolmap-combobox-input"
                           placeholder="Cari ruangan awal…" autocomplete="off" spellcheck="false"
                           role="combobox" aria-autocomplete="list" aria-expanded="false"
                           aria-controls="schoolmap-route-start-list" aria-haspopup="listbox">
                </div>
                <small id="schoolmap-route-start-hint" style="display: block; margin-top: 0.25rem; font-size: 0.64rem; font-weight: 500; color: #64748b;"></small>
            </div>

            <div class="schoolmap-route-field">
                <label for="schoolmap-route-target">Tujuan</label>
                <div class="schoolmap-combobox" data-schoolmap-combobox>
                    <span class="schoolmap-combobox-icon" aria-hidden="true">
                        <svg focusable="false" viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.686-7-11a7 7 0 1 1 14 0c0 5.314-7 11-7 11Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                    </span>
                    <input type="text" id="schoolmap-route-target" class="schoolmap-combobox-input"
                           placeholder="Cari ruangan tujuan…" autocomplete="off" spellcheck="false"
                           role="combobox" aria-autocomplete="list" aria-expanded="false"
                           aria-controls="schoolmap-route-target-list" aria-haspopup="listbox">
                </div>
            </div>

            <div class="schoolmap-route-actions">
                <button type="button" id="schoolmap-route-go" class="btn btn-primary btn-sm" style="flex: 1; justify-content: center;">Tampilkan Rute</button>
                <button type="button" id="schoolmap-route-clear" class="btn btn-outline btn-sm">Hapus</button>
            </div>

            <p id="schoolmap-route-note" hidden>
                Rute digambar di minimap. Buka minimap lebih besar
                (tombol perluas) untuk melihat garis dengan jelas.
            </p>

            <div id="schoolmap-route-result" hidden>
                <p id="schoolmap-route-summary"></p>
                <ol id="schoolmap-route-steps"></ol>
                <button type="button" id="schoolmap-route-teleport" class="btn btn-primary btn-sm schoolmap-route-go">Mulai dari Titik Awal</button>
            </div>
        </div>
    </section>

    <div id="schoolmap-floor-notice" role="status" aria-live="polite">
        Denah lantai 2. Tampilan 360&deg; baru tersedia untuk sebagian ruangan.
    </div>

    {{-- Peringatan: halaman belum selesai (dihapus) --}}
@endsection

@push('scripts')
    <script src="{{ asset('vendor/pannellum/pannellum.js') }}"></script>
    <script>
        (function () {
            const navArrowSvg =
                '<svg viewBox="0 0 120 76" aria-hidden="true" focusable="false">' +
                '<path class="tour-arrow__shape" d="M6 34 60 4l54 30-13 11-41-25-41 25z" />' +
                '<path class="tour-arrow__shape" d="M6 62 60 32l54 30-13 12-41-22-41 22z" />' +
                '</svg>';

            /**
             * Ganti tampilan bawaan Pannellum: panah rata lantai untuk navigasi
             * antar scene, dengan chip label yang muncul saat hover. Scene tujuan
             * ditandai di dataset untuk dipakai intersep klik di initViewer().
             */
            function createNavHotspot(hotSpotDiv, args) {
                const arrow = document.createElement('span');
                const glyph = document.createElement('span');
                const chip = document.createElement('span');

                arrow.className = 'tour-arrow';
                glyph.className = 'tour-arrow__glyph';
                glyph.innerHTML = navArrowSvg;
                chip.className = 'tour-chip';
                chip.textContent = args.text;

                arrow.appendChild(glyph);
                hotSpotDiv.dataset.navYaw = String(args.yaw);
                hotSpotDiv.appendChild(arrow);
                hotSpotDiv.appendChild(chip);
            }

            const scenesConfig = {
                gerbang: {
                    title: 'Gerbang Utama',
                    image: "{{ asset('panoramas/optimized/gerbang.jpg') }}",
                    preview: "{{ asset('panoramas/preview/gerbang.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 17,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Depan Lobby",
                            sceneId: "depan-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'depan-lobby': {
                    title: 'Depan Lobby',
                    image: "{{ asset('panoramas/optimized/depan-lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/depan-lobby.jpg') }}",
                    pitch: -2,
                    yaw: 180,
                    northOffset: 197,
                    hotSpots: [
                        {
                            // Tombol gerbang digeser 30° ke kiri (yaw 0 → −30)
                            // supaya sejajar dengan arah gerbang pada foto.
                            pitch: -25.0,
                            yaw: -30.0,
                            type: "scene",
                            text: "Gerbang",
                            sceneId: "gerbang",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Lobby",
                            sceneId: "lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lobby: {
                    title: 'Lobby Utama',
                    image: "{{ asset('panoramas/optimized/lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lobby.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Depan Lobby",
                            sceneId: "depan-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'belakang-lobby': {
                    title: 'Belakang Lobby',
                    image: "{{ asset('panoramas/optimized/belakang-lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/belakang-lobby.jpg') }}",
                    pitch: -2,
                    yaw: 180,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Lobby",
                            sceneId: "lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Kiri Belakang Lobby",
                            sceneId: "kiri-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Kanan Belakang Lobby",
                            sceneId: "kanan-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Taman Selatan",
                            sceneId: "taman-selatan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'kanan-belakang-lobby': {
                    title: 'Kanan Belakang Lobby',
                    image: "{{ asset('panoramas/optimized/kanan-belakang-lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kanan-belakang-lobby.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 17,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Pertigaan Lab IPA",
                            sceneId: "pertigaanlabipa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 355.0,
                            type: "scene",
                            text: "Lorong Timur Taman",
                            sceneId: "lorongtimurtaman",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                kmcewcow: {
                    title: 'Kamar Mandi Cewe Cowo',
                    image: "{{ asset('panoramas/optimized/kmcwecwo.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kmcwecwo.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 217,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 28.0,
                            type: "scene",
                            text: "Pertigaan Lab IPA",
                            sceneId: "pertigaanlabipa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // 100° ke kanan dari tombol "Pertigaan Lab IPA"
                            // (yaw 28 → 128): jalan menuju Ruang LSP.
                            pitch: -25.0,
                            yaw: 128.0,
                            type: "scene",
                            text: "Ruang LSP",
                            sceneId: "ruanglsp",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruanglsp: {
                    title: 'Ruang LSP',
                    image: "{{ asset('panoramas/optimized/ruanglsp.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruanglsp.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 217,
                    hotSpots: [
                        {
                            // Jalan balik ke Kamar Mandi Cewe Cowo.
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Kamar Mandi Cewe Cowo",
                            sceneId: "kmcewcow",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                pertigaanlabipa: {
                    title: 'Pertigaan Lab IPA',
                    image: "{{ asset('panoramas/optimized/pertigaanlabipa.jpg') }}",
                    preview: "{{ asset('panoramas/preview/pertigaanlabipa.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 47,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 18.0,
                            type: "scene",
                            text: "Kamar Mandi Cewe Cowo",
                            sceneId: "kmcewcow",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 186.0,
                            type: "scene",
                            text: "Lab IPA",
                            sceneId: "labipa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -70.0,
                            type: "scene",
                            text: "Kanan Belakang Lobby",
                            sceneId: "kanan-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                labipa: {
                    title: 'Lab IPA',
                    image: "{{ asset('panoramas/optimized/labipa.jpg') }}",
                    preview: "{{ asset('panoramas/preview/labipa.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 243,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 170.0,
                            type: "scene",
                            text: "Pertigaan Lab IPA",
                            sceneId: "pertigaanlabipa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 350.0,
                            type: "scene",
                            text: "Ruang Jahit",
                            sceneId: "ruangjahit",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruangjahit: {
                    title: 'Ruang Jahit',
                    image: "{{ asset('panoramas/optimized/ruangjahit.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruangjahit.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 47,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 6.0,
                            type: "scene",
                            text: "Lab IPA",
                            sceneId: "labipa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 186.0,
                            type: "scene",
                            text: "Bank Bantul",
                            sceneId: "bankbantul",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                bankbantul: {
                    title: 'Bank Bantul',
                    image: "{{ asset('panoramas/optimized/bankbantul.jpg') }}",
                    preview: "{{ asset('panoramas/preview/bankbantul.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 53,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang Jahit",
                            sceneId: "ruangjahit",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 186.0,
                            type: "scene",
                            text: "Depan KOPSIS",
                            sceneId: "depankopsis",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                depankopsis: {
                    title: 'Depan KOPSIS',
                    image: "{{ asset('panoramas/optimized/depankopsis.jpg') }}",
                    preview: "{{ asset('panoramas/preview/depankopsis.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 64,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 75.0,
                            type: "scene",
                            text: "Masuk KOPSIS",
                            sceneId: "kopsis",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 355.0,
                            type: "scene",
                            text: "Bank Mini",
                            sceneId: "bankbantul",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                kopsis: {
                    title: 'KOPSIS',
                    image: "{{ asset('panoramas/optimized/kopsis.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kopsis.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 269,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 50.0,
                            type: "scene",
                            text: "Depan KOPSIS",
                            sceneId: "depankopsis",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lorongtimurtaman: {
                    title: 'Lorong Timur Taman',
                    image: "{{ asset('panoramas/optimized/lorongtimurtaman.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lorongtimurtaman.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 12,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Taman Timur",
                            sceneId: "taman-timur",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Kanan Belakang Lobby",
                            sceneId: "kanan-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 5.0,
                            type: "scene",
                            text: "Ruang Wijaya Kusuma",
                            sceneId: "ruangwijayakusuma",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruangwijayakusuma: {
                    title: 'Ruang Wijaya Kusuma',
                    image: "{{ asset('panoramas/optimized/ruangwijayakusuma.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruangwijayakusuma.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 198,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Perpus 1",
                            sceneId: "perpus1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -1.0,
                            type: "scene",
                            text: "Lorong Timur Taman",
                            sceneId: "lorongtimurtaman",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 190.0,
                            type: "scene",
                            text: "Tangga Aula",
                            sceneId: "tanggaaula",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                perpus1: {
                    title: 'Perpus 1',
                    image: "{{ asset('panoramas/optimized/perpus1.jpg') }}",
                    preview: "{{ asset('panoramas/preview/perpus1.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 198,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: -20.0,
                            type: "scene",
                            text: "Taman Utara",
                            sceneId: "taman-utara",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -90.0,
                            type: "scene",
                            text: "Ruang Wijaya Kusuma",
                            sceneId: "ruangwijayakusuma",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Perempatan UKS",
                            sceneId: "perempatandepanuks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                loronguks: {
                    title: 'Lorong UKS',
                    image: "{{ asset('panoramas/optimized/loronguks.jpg') }}",
                    preview: "{{ asset('panoramas/preview/loronguks.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 287,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: -90.0,
                            type: "scene",
                            text: "Perempatan UKS",
                            sceneId: "perempatandepanuks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 85.0,
                            type: "scene",
                            text: "Lab 9",
                            sceneId: "lab9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                perempatandepanuks: {
                    title: 'Perempatan UKS',
                    image: "{{ asset('panoramas/optimized/perempatandepanuks.jpg') }}",
                    preview: "{{ asset('panoramas/preview/perempatandepanuks.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 340.0,
                            type: "scene",
                            text: "Lorong UKS",
                            sceneId: "loronguks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 235.0,
                            type: "scene",
                            text: "Tefa TKJ",
                            sceneId: "tefatkj",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 185.0,
                            type: "scene",
                            text: "Lab 17",
                            sceneId: "lab17",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 80.0,
                            type: "scene",
                            text: "Perpus 1",
                            sceneId: "perpus1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lab9: {
                    title: 'Lab 9',
                    image: "{{ asset('panoramas/optimized/lab9.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab9.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 12,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Lorong UKS",
                            sceneId: "loronguks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Lab 10 Belokan",
                            sceneId: "lab10-belokan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Lab 7-8",
                            sceneId: "lab7_8",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lab7_8: {
                    title: 'Lab 7-8',
                    image: "{{ asset('panoramas/optimized/lab7_8.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab7_8.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 192,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: -270.0,
                            type: "scene",
                            text: "Lab 9",
                            sceneId: "lab9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Lab 6-7",
                            sceneId: "lab6_7",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lab6_7: {
                    title: 'Lab 6-7',
                    image: "{{ asset('panoramas/optimized/lab6_7.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab6_7.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 148,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 80.0,
                            type: "scene",
                            text: "Lab 7-8",
                            sceneId: "lab7_8",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -100.0,
                            type: "scene",
                            text: "Tangga Aula",
                            sceneId: "tanggaaula",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                tanggaaula: {
                    title: 'Tangga Aula',
                    image: "{{ asset('panoramas/optimized/tanggaaula_lab6.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tanggaaula_lab6.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Lab 6-7",
                            sceneId: "lab6_7",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 190.0,
                            type: "scene",
                            text: "Ruang Wijaya Kusuma",
                            sceneId: "ruangwijayakusuma",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 380.0,
                            type: "scene",
                            text: "Aula Bawah",
                            sceneId: "aulabawah",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                aulabawah: {
                    title: 'Aula Bawah',
                    image: "{{ asset('panoramas/optimized/aulabawah.jpg') }}",
                    preview: "{{ asset('panoramas/preview/aulabawah.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 268,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 300.0,
                            type: "scene",
                            text: "Tangga Aula",
                            sceneId: "tanggaaula",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 80.0,
                            type: "scene",
                            text: "Tangga Ruang 1",
                            sceneId: "tanggaruang1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                tanggaruang1: {
                    title: 'Tangga Ruang 1',
                    image: "{{ asset('panoramas/optimized/tanggaruang1.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tanggaruang1.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 170.0,
                            type: "scene",
                            text: "Aula Bawah",
                            sceneId: "aulabawah",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 10.0,
                            type: "scene",
                            text: "Ruang 1",
                            sceneId: "ruang1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // 35° ke kanan dari tombol "Ruang 1" (yaw 10 → 45):
                            // jalan naik ke lantai 2 lewat tangga bagian atas.
                            pitch: -25.0,
                            yaw: 45.0,
                            type: "scene",
                            text: "Lantai 2",
                            sceneId: "tanggaruang1atas",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                tanggaruang1atas: {
                    title: 'Tangga Ruang 1 (Atas)',
                    image: "{{ asset('panoramas/optimized/tanggaruang1atas.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tanggaruang1atas.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            // Tombol balik turun ke lantai 1, diputar 90° ke kiri
                            // dari posisi semula (yaw 180 → 90).
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Lantai 1",
                            sceneId: "tanggaruang1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // 90° ke kiri dari tombol "Lantai 1" (yaw 90 → 0):
                            // masuk ke Ruang 23 di lantai 2.
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 23",
                            sceneId: "ruang23",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang23: {
                    title: 'Ruang 23',
                    image: "{{ asset('panoramas/optimized/ruang23.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang23.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            // Jalan balik ke tangga Ruang 1 bagian atas.
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Tangga Ruang 1 (Atas)",
                            sceneId: "tanggaruang1atas",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // 180° dari tombol "Tangga Ruang 1 (Atas)" (yaw 180 → 0):
                            // lanjut ke Ruang 22.
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 22",
                            sceneId: "ruang22",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang22: {
                    title: 'Ruang 22',
                    image: "{{ asset('panoramas/optimized/ruang22.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang22.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            // Jalan balik ke Ruang 23.
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 23",
                            sceneId: "ruang23",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // 180° dari tombol "Ruang 23" (yaw 180 → 0):
                            // lanjut ke Ruang 21.
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 21",
                            sceneId: "ruang21",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang21: {
                    title: 'Ruang 21',
                    image: "{{ asset('panoramas/optimized/ruang21.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang21.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            // Jalan balik ke Ruang 22.
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 22",
                            sceneId: "ruang22",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang1: {
                    title: 'Ruang 1',
                    image: "{{ asset('panoramas/optimized/ruang1.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang1.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Tangga Ruang 1",
                            sceneId: "tanggaruang1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 2",
                            sceneId: "ruang2",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang2: {
                    title: 'Ruang 2',
                    image: "{{ asset('panoramas/optimized/ruang2.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang2.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 1",
                            sceneId: "ruang1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 3",
                            sceneId: "ruang3",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang3: {
                    title: 'Ruang 3',
                    image: "{{ asset('panoramas/optimized/ruang3.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang3.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 2",
                            sceneId: "ruang2",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 4",
                            sceneId: "ruang4",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang4: {
                    title: 'Ruang 4',
                    image: "{{ asset('panoramas/optimized/ruang4.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang4.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 3",
                            sceneId: "ruang3",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 355.0,
                            type: "scene",
                            text: "Ruang 5",
                            sceneId: "ruang5",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang5: {
                    title: 'Tangga Ruang 5',
                    routeTitle: 'Ruang 5',
                    image: "{{ asset('panoramas/optimized/ruang5.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang5.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 165.0,
                            type: "scene",
                            text: "Ruang 4",
                            sceneId: "ruang4",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 265.0,
                            type: "scene",
                            text: "Ruang 6",
                            sceneId: "ruang6",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang6: {
                    title: 'Ruang 6',
                    image: "{{ asset('panoramas/optimized/ruang6.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang6.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 260.0,
                            type: "scene",
                            text: "Ruang 5",
                            sceneId: "ruang5",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Ruang 7",
                            sceneId: "ruang7",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang7: {
                    title: 'Ruang 7',
                    image: "{{ asset('panoramas/optimized/ruang7.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang7.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Ruang 6",
                            sceneId: "ruang6",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Ruang 8",
                            sceneId: "ruang8",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang8: {
                    title: 'Ruang 8',
                    image: "{{ asset('panoramas/optimized/ruang8.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang8.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Ruang 7",
                            sceneId: "ruang7",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Ruang 9",
                            sceneId: "ruang9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang9: {
                    title: 'Ruang 9',
                    image: "{{ asset('panoramas/optimized/ruang9.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang9.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 275.0,
                            type: "scene",
                            text: "Ruang 8",
                            sceneId: "ruang8",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 10",
                            sceneId: "ruang10",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Ruang DAK - Cafetaria",
                            sceneId: "ruangdak-kafetaria",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang10: {
                    title: 'Ruang 10',
                    image: "{{ asset('panoramas/optimized/ruang10.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang10.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 9",
                            sceneId: "ruang9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 11",
                            sceneId: "ruang11",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang11: {
                    title: 'Ruang 11',
                    image: "{{ asset('panoramas/optimized/ruang11.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang11.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 10",
                            sceneId: "ruang10",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 12",
                            sceneId: "ruang12",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang12: {
                    title: 'Ruang 12',
                    image: "{{ asset('panoramas/optimized/ruang12.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang12.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 11",
                            sceneId: "ruang11",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            // Menuju tangga Ruang Doa (bukan langsung ke pertigaan),
                            // sehingga alurnya: Ruang 12 → Tangga Ruang Doa → Pertigaan.
                            text: "Tangga Ruang Doa",
                            sceneId: "tanggaruangdoa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'lab10-belokan': {
                    title: 'Lab 10 Belokan',
                    image: "{{ asset('panoramas/optimized/lab10_belokan.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab10_belokan.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 12,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Lab 9",
                            sceneId: "lab9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 360.0,
                            type: "scene",
                            text: "Pertigaan Lab 18",
                            sceneId: "pertigaanlab18",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                pertigaanlab18: {
                    title: 'Pertigaan Lab 18',
                    image: "{{ asset('panoramas/optimized/pertigaanlab18.jpg') }}",
                    preview: "{{ asset('panoramas/preview/pertigaanlab18.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 100.0,
                            type: "scene",
                            text: "Lab 10 Belokan",
                            sceneId: "lab10-belokan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 10.0,
                            type: "scene",
                            text: "Pertigaan Ruang Doa",
                            sceneId: "ruangdoapertigaan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 190.0,
                            type: "scene",
                            text: "Lab 18",
                            sceneId: "lab18",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                tanggaruangdoa: {
                    title: 'Tangga Ruang Doa',
                    image: "{{ asset('panoramas/optimized/tanggaruangdoa.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tanggaruangdoa.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            // Kembali ke Ruang 12.
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 12",
                            sceneId: "ruang12",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            // Lanjut ke Pertigaan Ruang Doa.
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Pertigaan Ruang Doa",
                            sceneId: "ruangdoapertigaan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruangdoapertigaan: {
                    title: 'Pertigaan Ruang Doa',
                    image: "{{ asset('panoramas/optimized/ruangdoapertigaan.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruangdoapertigaan.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Pertigaan Lab 18",
                            sceneId: "pertigaanlab18",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Tangga Ruang Doa",
                            sceneId: "tanggaruangdoa",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lab18: {
                    title: 'Lab 18',
                    image: "{{ asset('panoramas/optimized/lab18.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab18.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 340.0,
                            type: "scene",
                            text: "Pertigaan Lab 18",
                            sceneId: "pertigaanlab18",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang Guru RPL",
                            sceneId: "kantorgururpl",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                kantorgururpl: {
                    title: 'Ruang Guru RPL',
                    image: "{{ asset('panoramas/optimized/kantorgururpl.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kantorgururpl.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Lab 18",
                            sceneId: "lab18",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "KM Guru - KM Cewe",
                            sceneId: "kmguru-kmcewe",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'kmguru-kmcewe': {
                    title: 'KM Guru - KM Cewe',
                    image: "{{ asset('panoramas/optimized/kmguru-kmcwe.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kmguru-kmcwe.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang Guru RPL",
                            sceneId: "kantorgururpl",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang DAK - Cafetaria",
                            sceneId: "ruangdak-kafetaria",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'ruangdak-kafetaria': {
                    title: 'Ruang DAK - Cafetaria',
                    image: "{{ asset('panoramas/optimized/ruangdak-kafetaria-tanggaruang16.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruangdak-kafetaria-tanggaruang16.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "KM Guru - KM Cewe",
                            sceneId: "kmguru-kmcewe",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -90.0,
                            type: "scene",
                            text: "Ruang 9",
                            sceneId: "ruang9",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'kiri-belakang-lobby': {
                    title: 'Kiri Belakang Lobby',
                    image: "{{ asset('panoramas/optimized/kiri-belakang-lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kiri-belakang-lobby.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 17,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Area Lebih Jauh",
                            sceneId: "kiri-belakang-lobby-jauh",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Lab 17",
                            sceneId: "lab17",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'depan-lab-16': {
                    title: 'Depan Lab 16',
                    image: "{{ asset('panoramas/optimized/lab14-lab16.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab14-lab16.jpg') }}",
                    pitch: -2,
                    yaw: 180,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Kiri Belakang Lobby (Jauh)",
                            sceneId: "kiri-belakang-lobby-jauh",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Lab 13",
                            sceneId: "lab-16",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'lab-16': {
                    // Fotonya (lab13.jpg) adalah Laboratorium 13 — papan nama di
                    // foto berbunyi "LABORATORIUM 13". Kunci scene dipertahankan
                    // agar tautan lama (?lokasi=lab-16) tidak rusak.
                    title: 'Lab 13',
                    image: "{{ asset('panoramas/optimized/lab13.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab13.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Depan Lab 16",
                            sceneId: "depan-lab-16",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -150.0,
                            type: "scene",
                            text: "TEFA TKJ",
                            sceneId: "tefatkj",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                tefatkj: {
                    title: 'TEFA TKJ',
                    image: "{{ asset('panoramas/optimized/tefatkj.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tefatkj.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 227,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Lab 13",
                            sceneId: "lab-16",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Ruang 28",
                            sceneId: "ruang28",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Perempatan UKS",
                            sceneId: "perempatandepanuks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang28: {
                    title: 'Ruang 28',
                    image: "{{ asset('panoramas/optimized/ruang28.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang28.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 227,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "TEFA TKJ",
                            sceneId: "tefatkj",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 27",
                            sceneId: "ruang27",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                ruang27: {
                    title: 'Ruang 27',
                    image: "{{ asset('panoramas/optimized/ruang27.jpg') }}",
                    preview: "{{ asset('panoramas/preview/ruang27.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 227,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Ruang 28",
                            sceneId: "ruang28",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'kiri-belakang-lobby-jauh': {
                    title: 'Kiri Belakang Lobby (Jauh)',
                    image: "{{ asset('panoramas/optimized/kiri-belakang-lobby-jauh.jpg') }}",
                    preview: "{{ asset('panoramas/preview/kiri-belakang-lobby-jauh.jpg') }}",
                    pitch: -2,
                    yaw: 90,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 270.0,
                            type: "scene",
                            text: "Kiri Belakang Lobby",
                            sceneId: "kiri-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 90.0,
                            type: "scene",
                            text: "Depan Lab 16",
                            sceneId: "depan-lab-16",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'taman-selatan': {
                    title: 'Taman Selatan',
                    image: "{{ asset('panoramas/optimized/tamanselatan.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tamanselatan.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 17,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 280.0,
                            type: "scene",
                            text: "Menuju Taman Barat",
                            sceneId: "taman-barat",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 70.0,
                            type: "scene",
                            text: "Menuju Taman Timur",
                            sceneId: "taman-timur",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'taman-barat': {
                    title: 'Taman Barat',
                    image: "{{ asset('panoramas/optimized/tamanbarat.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tamanbarat.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 147,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 330.0,
                            type: "scene",
                            text: "Kembali ke Taman Selatan",
                            sceneId: "taman-selatan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 210.0,
                            type: "scene",
                            text: "Menuju Taman Utara",
                            sceneId: "taman-utara",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: -270.0,
                            type: "scene",
                            text: "Lab 17",
                            sceneId: "lab17",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                lab17: {
                    title: 'Lab 17',
                    image: "{{ asset('panoramas/optimized/lab17.jpg') }}",
                    preview: "{{ asset('panoramas/preview/lab17.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 197,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: -90.0,
                            type: "scene",
                            text: "Taman Barat",
                            sceneId: "taman-barat",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Kiri Belakang Lobby",
                            sceneId: "kiri-belakang-lobby",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Perempatan UKS",
                            sceneId: "perempatandepanuks",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'taman-timur': {
                    title: 'Taman Timur',
                    image: "{{ asset('panoramas/optimized/tamantimur.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tamantimur.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 327,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 300.0,
                            type: "scene",
                            text: "Kembali ke Taman Selatan",
                            sceneId: "taman-selatan",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 60.0,
                            type: "scene",
                            text: "Menuju Taman Utara",
                            sceneId: "taman-utara",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 175.0,
                            type: "scene",
                            text: "Lorong Timur Taman",
                            sceneId: "lorongtimurtaman",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'taman-utara': {
                    title: 'Taman Utara',
                    image: "{{ asset('panoramas/optimized/tamanutara.jpg') }}",
                    preview: "{{ asset('panoramas/preview/tamanutara.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 107,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Perpus 1",
                            sceneId: "perpus1",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 310.0,
                            type: "scene",
                            text: "Menuju Taman Timur",
                            sceneId: "taman-timur",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 70.0,
                            type: "scene",
                            text: "Menuju Taman Barat",
                            sceneId: "taman-barat",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                }
            };

            const clamp = (value, min, max) => Math.max(min, Math.min(max, value));
            // Lokasi dari link yang dibagikan (?lokasi=id-scene) langsung dibuka.
            const requestedScene = new URLSearchParams(window.location.search).get('lokasi');
            let firstScene = requestedScene && scenesConfig[requestedScene] ? requestedScene : 'gerbang';
            const minimapPositions = {
                gerbang: [94.8, 63.7],
                'depan-lobby': [86.3, 60.0],
                lobby: [83.4, 60.0],
                'belakang-lobby': [81.3, 60.0],
                'kanan-belakang-lobby': [81.3, 82.8],
                kmcewcow: [78.9, 93.4],
                ruanglsp: [79.0, 89.0],
                pertigaanlabipa: [83.5, 88.5],
                labipa: [86.0, 88.5],
                ruangjahit: [88.5, 88.5],
                bankbantul: [92.5, 88.5],
                depankopsis: [94.0, 88.5],
                kopsis: [95.0, 92.5],
                lorongtimurtaman: [72.0, 82.5],
                ruangwijayakusuma: [58.1, 82.8],
                aulabawah: [52.8, 86.5],
                tanggaruang1: [50.2, 82.8],
                ruang1: [39.1, 82.8],
                ruang2: [35.4, 82.8],
                ruang3: [29.0, 82.8],
                ruang4: [24.0, 82.8],
                ruang5: [23.2, 78.2],
                ruang6: [23.2, 61.0],
                ruang7: [23.2, 51.0],
                ruang8: [23.2, 42.1],
                ruang9: [23.2, 31.0],
                ruangdoapertigaan: [48.4, 30.5],
                lab18: [47.4, 18.1],
                kantorgururpl: [37.5, 18.1],
                'kmguru-kmcewe': [31.5, 18.1],
                'ruangdak-kafetaria': [21.8, 18.1],
                ruang10: [28.0, 26.5],
                ruang11: [33.0, 26.5],
                ruang12: [38.0, 26.5],
                tanggaruangdoa: [46.6, 27.0],
                ruang27: [58.0, 22.2],
                ruang28: [60.0, 22.2],
                tanggaaula: [55.5, 82.8],
                perpus1: [61.2, 60.4],
                loronguks: [61.5, 35.1],
                perempatandepanuks: [64.0, 34.2],
                lab9: [52.6, 33.6],
                lab7_8: [55.0, 58.5],
                lab6_7: [55.0, 68.5],
                pertigaanlab18: [50.7, 24.3],
                'lab10-belokan': [54.5, 24.3],
                lab17: [70.6, 34.2  ],
                'kiri-belakang-lobby': [81.3, 34.2],
                'kiri-belakang-lobby-jauh': [81.3, 28.0],
                'depan-lab-16': [79.0, 19.0],
                'lab-16': [72.8, 17.7],
                'taman-selatan': [79.0, 60.0],
                'taman-barat': [72.1, 41.8],
                'taman-timur': [72.1, 78.7],
                'taman-utara': [65.2, 60.0],
                tefatkj: [64.5, 22.2],
            };

            /* Posisi scene di denah lantai 2 (gambar denah-lantai-2.svg,
               viewBox 520x780). Dipisah dari denah lantai 1 karena sistem
               koordinat gambarnya berbeda; fitur rute memakai keduanya dan
               menggambar garis sesuai lantai yang sedang ditampilkan. */
            const minimapPositionsFloor2 = {
                // Tangga Ruang 1 atas: disejajarkan dengan tangga di lantai 1
                // (x 82.8%) supaya naik-turun terasa di titik yang sama.
                tanggaruang1atas: [50.2, 82.8],
                ruang21: [22.6, 86.5],
                ruang22: [29.6, 86.5],
                ruang23: [36.8, 86.5],
            };

            /** Posisi scene di denah, dari lantai mana pun. `null` bila belum ada. */
            const scenePosition = function (sceneId) {
                return minimapPositions[sceneId] || minimapPositionsFloor2[sceneId] || null;
            };

            /** Lantai denah tempat sebuah scene berada ('1' atau '2'). */
            const sceneFloor = function (sceneId) {
                return minimapPositionsFloor2[sceneId] ? '2' : '1';
            };

            /**
             * Graf konektivitas antar scene, dibangun otomatis dari scenesConfig
             * supaya rute selalu konsisten dengan hotspot navigasi yang ada.
             */
            const buildSceneGraph = function () {
                const graph = {};

                Object.keys(scenesConfig).forEach((sceneId) => {
                    graph[sceneId] = [];
                });

                Object.entries(scenesConfig).forEach(([sceneId, scene]) => {
                    scene.hotSpots.forEach((hotspot) => {
                        if (hotspot.type !== 'scene' || ! graph[hotspot.sceneId]) {
                            return;
                        }

                        if (! graph[sceneId].includes(hotspot.sceneId)) {
                            graph[sceneId].push(hotspot.sceneId);
                        }
                    });
                });

                return graph;
            };

            const sceneGraph = buildSceneGraph();

            /** BFS: rute dengan langkah paling sedikit dari start ke target. */
            const findRoute = function (startId, targetId) {
                if (startId === targetId) {
                    return [startId];
                }

                const queue = [[startId]];
                const visited = new Set([startId]);

                while (queue.length) {
                    const path = queue.shift();
                    const last = path[path.length - 1];

                    for (const neighbour of sceneGraph[last] || []) {
                        if (neighbour === targetId) {
                            return path.concat(neighbour);
                        }

                        if (! visited.has(neighbour)) {
                            visited.add(neighbour);
                            queue.push(path.concat(neighbour));
                        }
                    }
                }

                return null;
            };

            /**
             * Nama scene untuk keperluan fitur rute. Scene boleh punya
             * `routeTitle` sendiri bila namanya di daftar rute sebaiknya
             * berbeda dari judul yang tampil pada keterangan foto.
             */
            const routeLabel = function (sceneId) {
                const scene = scenesConfig[sceneId];

                if (! scene) {
                    return '';
                }

                return scene.routeTitle || scene.title;
            };

            /** Ambil daftar scene yang punya posisi di minimap, urut abjad. */
            const getRoutableScenes = function () {
                return Object.keys(scenesConfig)
                    .filter((sceneId) => Array.isArray(scenePosition(sceneId)))
                    .sort((a, b) => routeLabel(a).localeCompare(routeLabel(b), 'id'));
            };

            function initViewer() {
                if (typeof pannellum === 'undefined') {
                    setTimeout(initViewer, 100);
                    return;
                }

                /* Arah masuk untuk jalur taman dihitung dari arah perpindahan
                   pada denah. Area lain tetap memakai targetYaw lama yang sudah
                   benar, termasuk rangkaian di lobby. */
                const gardenRouteScenes = new Set([
                    'taman-selatan', 'taman-barat', 'taman-timur', 'taman-utara',
                    'lab17', 'perpus1', 'lorongtimurtaman', 'ruangwijayakusuma',
                    'aulabawah', 'tanggaaula', 'lab6_7', 'lab7_8', 'lab9', 'loronguks',
                    'perempatandepanuks',
                ]);
                const targetYawForHotspot = function (sourceId, hotspot) {
                    const targetId = hotspot.sceneId;
                    const sourcePosition = minimapPositions[sourceId];
                    const targetPosition = minimapPositions[targetId];
                    const targetScene = scenesConfig[targetId];

                    if (! gardenRouteScenes.has(sourceId) || ! gardenRouteScenes.has(targetId) ||
                        ! sourcePosition || ! targetPosition || ! targetScene) {
                        return hotspot.targetYaw;
                    }

                    /* Koordinat denah berbentuk [utaraY, timurX]. Ubah vektor
                       antar titik menjadi heading kompas, lalu ke yaw panorama
                       dengan memperhitungkan northOffset tujuan. */
                    /* Denah berukuran 1086 × 1600 px, jadi koreksi rasio ini
                       diperlukan agar arah diagonal sesuai jarak di gambar. */
                    const east = (targetPosition[1] - sourcePosition[1]) * (1086 / 1600);
                    const north = sourcePosition[0] - targetPosition[0];
                    const compassHeading = (Math.atan2(east, north) * 180 / Math.PI + 360) % 360;
                    const northOffset = targetScene.northOffset || 0;

                    return (compassHeading - northOffset + 360) % 360;
                };

                const scenes = {};
                for (const [key, item] of Object.entries(scenesConfig)) {
                    scenes[key] = {
                        title: item.title,
                        type: "equirectangular",
                        panorama: item.image,
                        preview: item.preview,
                        pitch: item.pitch,
                        yaw: item.yaw,
                        northOffset: item.northOffset,
                        hfov: 110,
                        autoLoad: true,
                        hotSpots: item.hotSpots.map((hotspot) => ({
                            ...hotspot,
                            targetYaw: targetYawForHotspot(key, hotspot),
                            createTooltipFunc: createNavHotspot,
                            createTooltipArgs: {
                                text: hotspot.text,
                                yaw: hotspot.yaw,
                                sceneId: hotspot.sceneId
                            }
                        }))
                    };
                }

                const container = document.getElementById('panorama-viewer');
                const viewer = pannellum.viewer(container, {
                    default: {
                        firstScene: firstScene,
                        sceneFadeDuration: 800,
                        autoLoad: true,
                        showControls: false,
                        mouseZoom: false,
                        compass: false,
                        northOffset: 107
                    },
                    scenes: scenes
                });

                // Arah masuk panorama area taman diatur memakai heading rute di
                // denah; koneksi lainnya mempertahankan konfigurasi sebelumnya.

                // Supaya perpindahan scene terasa instan, panorama scene tujuan
                // dimuat diam-diam sebelum hotspot diklik, sehingga klik berikutnya
                // hanya ambil dari cache browser. Panorama berukuran besar, jadi
                // hanya scene yang terhubung langsung dari scene sekarang yang diantri.
                const queuedScenes = new Set([firstScene]);
                const preloadQueue = [];

                const preloadNextScene = function () {
                    const next = preloadQueue.shift();

                    if (! next) {
                        return;
                    }

                    const image = new Image();

                    image.onload = image.onerror = preloadNextScene;
                    image.src = next;
                };

                const queueNeighbourScenes = function (sceneId) {
                    const scene = scenesConfig[sceneId];

                    if (! scene) {
                        return;
                    }

                    scene.hotSpots.forEach((hotspot) => {
                        if (hotspot.type !== 'scene' || queuedScenes.has(hotspot.sceneId)) {
                            return;
                        }

                        queuedScenes.add(hotspot.sceneId);
                        preloadQueue.push(scenesConfig[hotspot.sceneId].image);
                    });

                    preloadNextScene();
                };

                const onIdle = window.requestIdleCallback || function (callback) { return setTimeout(callback, 400); };

                let currentSceneId = firstScene;
                const minimapMarker = document.getElementById('schoolmap-minimap-marker');
                const sheetTitle = document.getElementById('schoolmap-sheet-title');
                const minimap = document.getElementById('schoolmap-minimap');
                const minimapViewport = document.getElementById('schoolmap-minimap-map');
                const minimapCanvas = document.getElementById('schoolmap-minimap-canvas');
                const minimapImage = minimapCanvas.querySelector('img');
                const zoomInButton = document.getElementById('schoolmap-zoom-in');
                const zoomOutButton = document.getElementById('schoolmap-zoom-out');
                const floorButtons = document.querySelectorAll('[data-schoolmap-floor]');
                const floorNotice = document.getElementById('schoolmap-floor-notice');
                let selectedFloor = '1';
                let minimapPosition = scenePosition(firstScene);
                /* Zoom mengikuti skala dasar "cover" (1 = peta tepat menutup
                   area minimap). 1.4 ≈ framing awal yang sama dengan skala
                   lama yang memakai "fit". */
                let minimapZoom = 1.4;
                /* Posisi peta disimpan sebagai OFFSET PIKsel (left/top canvas),
                   bukan titik fokus persen. Model inilah yang dipakai peta
                   sungguhan (mis. OpenStreetMap): setiap geseran mengubah
                   offset sebesar delta jari, sehingga peta selalu mengikuti
                   jari 1:1 dan tidak ada "zona mati" di awal.
                   Nilai `null` berarti belum dihitung (menunggu drawMinimap). */
                let minimapOffset = null;
                let isFollowingUser = true;
                /* Timer singkat untuk melepas kelas `is-zooming` setelah zoom
                   selesai, supaya transisi pindah lantai/scene tetap halus. */
                let minimapZoomTimer = null;

                // === Panduan arah (rute) ===
                const routePanel = document.getElementById('schoolmap-route-panel');
                const routeSvg = document.getElementById('schoolmap-minimap-route');
                const routeStartInput = document.getElementById('schoolmap-route-start');
                const routeTargetInput = document.getElementById('schoolmap-route-target');
                const routeStartHint = document.getElementById('schoolmap-route-start-hint');
                const routeNote = document.getElementById('schoolmap-route-note');
                const routeResult = document.getElementById('schoolmap-route-result');
                const routeSummary = document.getElementById('schoolmap-route-summary');
                const routeSteps = document.getElementById('schoolmap-route-steps');
                const routeOpenButton = document.getElementById('schoolmap-search-button');
                let activeRoute = null;

                /* === Kombobox pencarian ruangan ===
                   Dua kolom (titik awal & tujuan) memakai komponen yang sama:
                   input teks + daftar pilihan yang bisa difilter. Dipilih
                   daripada <select> bawaan karena daftar ruangan panjang dan
                   mencari dengan mengetik jauh lebih cepat di HP. */

                /** Samakan bentuk teks untuk pencocokan: huruf kecil tanpa spasi
                    & tanda baca, supaya "lab17", "Lab 17", dan "lab-17" cocok. */
                const compactSearch = function (value) {
                    return String(value || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                };

                /** Petakan tiap huruf teks ringkas ke posisinya di teks asli. */
                const buildSearchMap = function (label) {
                    const map = [];
                    let compacted = '';

                    for (let i = 0; i < label.length; i += 1) {
                        const char = label.charAt(i).toLowerCase();

                        if (/[a-z0-9]/.test(char)) {
                            compacted += char;
                            map.push(i);
                        }
                    }

                    return { compacted: compacted, map: map };
                };

                const escapeHtmlText = function (value) {
                    return String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
                };

                /** Bungkus bagian teks yang cocok agar tersorot di daftar. */
                const highlightMatch = function (label, query) {
                    if (! query) {
                        return escapeHtmlText(label);
                    }

                    const { compacted, map } = buildSearchMap(label);
                    const index = compacted.indexOf(query);
                    const start = index > -1 ? map[index] : undefined;
                    const end = index > -1 ? map[index + query.length - 1] : undefined;

                    if (start === undefined || end === undefined) {
                        return escapeHtmlText(label);
                    }

                    return escapeHtmlText(label.slice(0, start)) +
                        '<mark>' + escapeHtmlText(label.slice(start, end + 1)) + '</mark>' +
                        escapeHtmlText(label.slice(end + 1));
                };

                /* Pilihan awal sengaja KOSONG: pengunjung mengisi sendiri lewat
                   pencarian, supaya tidak perlu menghapus teks bawaan dulu.
                   `null` berarti belum ada yang dipilih. */
                const routeValue = { start: null, target: null };
                const comboboxes = [];

                const setupRouteCombobox = function (input, key, onPick) {
                    const wrapper = input.closest('[data-schoolmap-combobox]');
                    const list = document.createElement('ul');

                    list.id = input.id + '-list';
                    list.className = 'schoolmap-combobox-list';
                    list.setAttribute('role', 'listbox');
                    list.hidden = true;
                    /* Mengalir tepat di bawah kolom input di dalam panel rute. */
                    wrapper.appendChild(list);

                    let matches = [];
                    let activeIndex = -1;
                    let isOpen = false;

                    const sceneIds = function () {
                        return getRoutableScenes();
                    };

                    const filterScenes = function (query) {
                        const scenes = sceneIds();
                        const normalizedQuery = compactSearch(query);

                        if (! normalizedQuery) {
                            return scenes;
                        }

                        const startsWith = [];
                        const contains = [];

                        scenes.forEach((sceneId) => {
                            const label = compactSearch(routeLabel(sceneId));
                            const position = label.indexOf(normalizedQuery);

                            if (position === 0) {
                                startsWith.push(sceneId);
                            } else if (position > 0) {
                                contains.push(sceneId);
                            }
                        });

                        return startsWith.concat(contains);
                    };

                    const renderList = function (query) {
                        matches = filterScenes(query);

                        if (! matches.length) {
                            list.innerHTML = '<li class="schoolmap-combobox-empty">Ruangan tidak ditemukan</li>';
                            activeIndex = -1;

                            return;
                        }

                        const normalizedQuery = compactSearch(query);
                        const selected = routeValue[key];

                        list.innerHTML = matches.map((sceneId, index) => {
                            const label = routeLabel(sceneId);
                            const floor = sceneFloor(sceneId);
                            const isSelected = sceneId === selected;
                            const isActive = index === activeIndex;

                            return '<li class="schoolmap-combobox-option' + (isActive ? ' is-active' : '') + '"' +
                                ' role="option" id="' + input.id + '-option-' + index + '"' +
                                ' data-scene-id="' + sceneId + '"' +
                                ' aria-selected="' + (isSelected ? 'true' : 'false') + '">' +
                                '<span class="schoolmap-combobox-label">' + highlightMatch(label, normalizedQuery) + '</span>' +
                                (floor === '2' ? '<span class="schoolmap-combobox-floor">Lt 2</span>' : '') +
                                (isSelected ? '<span class="schoolmap-combobox-check" aria-hidden="true"><svg focusable="false" viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m5 13 4 4L19 7" /></svg></span>' : '') +
                                '</li>';
                        }).join('');
                    };

                    const setActive = function (index) {
                        activeIndex = index;
                        list.querySelectorAll('.schoolmap-combobox-option').forEach((node, nodeIndex) => {
                            node.classList.toggle('is-active', nodeIndex === index);

                            if (nodeIndex === index) {
                                input.setAttribute('aria-activedescendant', node.id);
                                node.scrollIntoView({ block: 'nearest' });
                            }
                        });

                        if (index < 0) {
                            input.removeAttribute('aria-activedescendant');
                        }
                    };

                    const openList = function (query) {
                        renderList(query);
                        isOpen = true;
                        list.hidden = false;
                        input.setAttribute('aria-expanded', 'true');

                        /* Sorot pilihan yang sedang aktif, atau hasil pertama. */
                        const selectedIndex = matches.indexOf(routeValue[key]);

                        setActive(selectedIndex > -1 ? selectedIndex : (matches.length ? 0 : -1));
                    };

                    const closeList = function () {
                        isOpen = false;
                        list.hidden = true;
                        input.setAttribute('aria-expanded', 'false');
                        input.removeAttribute('aria-activedescendant');
                    };

                    const choose = function (sceneId) {
                        routeValue[key] = sceneId;
                        input.value = routeLabel(sceneId);
                        closeList();
                        onPick(sceneId);
                    };

                    /* Saat fokus, tampilkan seluruh daftar (tanpa filter) supaya
                       pengunjung bisa langsung melihat pilihan yang ada. */
                    input.addEventListener('focus', function () {
                        openList('');
                    });

                    /* Tanpa tombol panah, klik ulang pada kolom yang sudah fokus
                       (mis. setelah daftar ditutup dengan Esc) harus membuka
                       daftar lagi — event `focus` tidak terpicu dalam kondisi itu. */
                    input.addEventListener('click', function () {
                        if (! isOpen) {
                            openList(input.value);
                        }
                    });

                    input.addEventListener('input', function () {
                        openList(input.value);
                    });

                    input.addEventListener('keydown', function (event) {
                        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                            event.preventDefault();

                            if (! isOpen) {
                                openList(input.value);

                                return;
                            }

                            if (! matches.length) {
                                return;
                            }

                            const step = event.key === 'ArrowDown' ? 1 : -1;
                            const next = (activeIndex + step + matches.length) % matches.length;

                            setActive(next);

                            return;
                        }

                        if (event.key === 'Enter') {
                            event.preventDefault();

                            if (isOpen && activeIndex > -1 && matches[activeIndex]) {
                                choose(matches[activeIndex]);

                                return;
                            }

                            /* Belum ada yang disorot: pakai hasil pertama. */
                            if (matches.length) {
                                choose(matches[0]);
                            }

                            return;
                        }

                        if (event.key === 'Escape') {
                            closeList();
                        }
                    });

                    /* Klik pilihan. `mousedown` dicegah agar fokus tidak lepas
                       dari input sebelum klik diproses. */
                    list.addEventListener('mousedown', function (event) {
                        event.preventDefault();

                        const option = event.target.closest('.schoolmap-combobox-option');

                        if (option && option.dataset.sceneId) {
                            choose(option.dataset.sceneId);
                        }
                    });

                    list.addEventListener('mousemove', function (event) {
                        const option = event.target.closest('.schoolmap-combobox-option');

                        if (option) {
                            setActive(matches.indexOf(option.dataset.sceneId));
                        }
                    });

                    input.addEventListener('blur', function () {
                        /* Setelah fokus lepas: teks dikembalikan ke label
                           pilihan yang sah. Bila belum ada pilihan, kolom
                           dikosongkan lagi supaya placeholder muncul dan
                           pencarian berikutnya mulai dari bersih. */
                        window.setTimeout(function () {
                            if (document.activeElement === input) {
                                return;
                            }

                            closeList();

                            const current = routeValue[key];

                            input.value = current && scenesConfig[current] ? routeLabel(current) : '';
                        }, 120);
                    });

                    comboboxes.push({
                        input: input,
                        key: key,
                        sync: function () {
                            const current = routeValue[key];

                            /* Tanpa pilihan, kolom dibiarkan benar-benar kosong
                               supaya placeholder terlihat. */
                            input.value = current && scenesConfig[current] ? routeLabel(current) : '';
                        },
                        close: closeList,
                    });

                    return { close: closeList };
                };

                setupRouteCombobox(routeStartInput, 'start', function () {
                    updateRouteHint();
                });
                setupRouteCombobox(routeTargetInput, 'target', function () {
                    updateRouteHint();
                });

                /* Panel rute punya `overflow-y: auto`, dan daftar pilihan
                   mengalir di dalamnya; gulir panel tidak perlu perhitungan
                   posisi tambahan karena daftar ikut mengalir. */
                const syncRouteInputs = function () {
                    comboboxes.forEach((item) => item.sync());
                };

                const closeRouteComboboxes = function () {
                    comboboxes.forEach((item) => item.close());
                };

                /* Kolom TIDAK diisi otomatis: pilihan tetap kosong sampai
                   pengunjung memilih sendiri, dan pilihan yang sudah dibuat
                   dipertahankan. Fungsi ini hanya menjaga agar pilihan yang
                   menunjuk scene tanpa posisi minimap tidak tertinggal. */
                const syncRouteFields = function () {
                    ['start', 'target'].forEach((key) => {
                        const current = routeValue[key];

                        if (current && ! scenePosition(current)) {
                            routeValue[key] = null;
                        }
                    });

                    syncRouteInputs();
                };

                const clearRoute = function (keepPanel) {
                    activeRoute = null;
                    routeSvg.innerHTML = '';
                    minimapCanvas.querySelectorAll('.schoolmap-route-pin').forEach((pin) => pin.remove());
                    routeResult.hidden = true;
                    routeSteps.innerHTML = '';
                    closeRouteComboboxes();

                    if (! keepPanel) {
                        routeNote.hidden = true;
                        routePanel.hidden = true;
                        routeOpenButton.setAttribute('aria-pressed', 'false');
                        routeOpenButton.setAttribute('aria-expanded', 'false');
                    }
                };

                /**
                 * Gambar rute di minimap: garis biru (dengan casing putih agar
                 * terbaca), pin hijau di titik awal, pin merah berdenyut di tujuan.
                 * Hanya titik pada lantai yang sedang tampil yang digambar,
                 * supaya rute lintas-lantai tidak tergambar di denah yang salah.
                 */
                const renderRouteOnFloor = function (path, floor) {
                    const positions = (path || [])
                        .filter((sceneId) => sceneFloor(sceneId) === floor)
                        .map((sceneId) => scenePosition(sceneId))
                        .filter(Array.isArray);
                    const points = positions.map((position) => position[1] + ',' + position[0]);

                    routeSvg.innerHTML = '';
                    minimapCanvas.querySelectorAll('.schoolmap-route-pin').forEach((pin) => pin.remove());

                    if (points.length < 2) {
                        return;
                    }

                    const makePin = function (position, isTarget) {
                        const pin = document.createElement('span');

                        pin.className = 'schoolmap-route-pin' + (isTarget ? ' schoolmap-route-pin--target' : '');
                        pin.style.top = position[0] + '%';
                        pin.style.left = position[1] + '%';
                        minimapCanvas.appendChild(pin);
                    };

                    routeSvg.innerHTML =
                        '<polyline class="schoolmap-route-casing" points="' + points.join(' ') + '" />' +
                        '<polyline class="schoolmap-route-line" points="' + points.join(' ') + '" />';
                    makePin(positions[0], false);
                    makePin(positions[positions.length - 1], true);
                };

                const drawRouteOnMinimap = function (path) {
                    renderRouteOnFloor(path, selectedFloor);
                };

                const showRoute = function () {
                    const startId = routeValue.start;
                    const targetId = routeValue.target;

                    /* Kolom masih kosong: beri tahu apa yang perlu diisi,
                       bukan diam saja seperti tombol rusak. */
                    if (! startId || ! targetId) {
                        routeSummary.textContent = ! startId && ! targetId
                            ? 'Pilih titik awal dan tujuan terlebih dahulu.'
                            : (! startId
                                ? 'Pilih titik awal terlebih dahulu.'
                                : 'Pilih tujuan terlebih dahulu.');
                        routeSteps.innerHTML = '';
                        routeResult.hidden = false;
                        routeNote.hidden = true;

                        return;
                    }

                    if (startId === targetId) {
                        routeSummary.textContent = 'Titik awal dan tujuan sama.';
                        routeSteps.innerHTML = '';
                        routeResult.hidden = false;
                        routeNote.hidden = true;

                        return;
                    }

                    const path = findRoute(startId, targetId);

                    if (! path) {
                        routeSummary.textContent = 'Rute tidak ditemukan.';
                        routeSteps.innerHTML = '';
                        routeResult.hidden = false;
                        routeNote.hidden = true;

                        return;
                    }

                    activeRoute = path;
                    routeNote.hidden = false;
                    routeResult.hidden = false;
                    routeSummary.textContent = 'Rute: ' + routeLabel(startId) + ' \u2192 ' +
                        routeLabel(targetId) + ' (' + (path.length - 1) + ' langkah)';
                    routeSteps.innerHTML = path.map((sceneId, index) => {
                        const isLast = index === path.length - 1;
                        const label = isLast ? 'Sampai di tujuan' : 'Menuju';

                        return '<li class="schoolmap-route-step" data-route-scene="' + sceneId + '">' +
                            '<span class="schoolmap-route-step-index">' + (index + 1) + '</span>' +
                            '<p><strong>' + (isLast ? '' : label + ' ') + routeLabel(sceneId) + '</strong>' +
                            (isLast ? '' : '<small>lewat hotspot ke ' + routeLabel(sceneId) + '</small>') +
                            '</p></li>';
                    }).join('');

                    drawRouteOnMinimap(path);

                    // Tampilkan denah lantai tempat tujuan berada, supaya rute
                    // (termasuk yang naik-turun lantai) langsung terlihat.
                    const targetFloor = sceneFloor(targetId);

                    if (selectedFloor !== targetFloor) {
                        selectFloor(targetFloor);
                    }

                    if (isFollowingUser && scenePosition(targetId)) {
                        minimapOffset = null;
                        drawMinimap();
                    }

                    // Jika pengguna belum berada di titik awal, pindahkan
                    // panorama ke titik awal itu secara otomatis supaya rute
                    // bisa langsung diikuti. Bila sudah di titik awal, panorama
                    // dibiarkan apa adanya.
                    if (currentSceneId !== startId) {
                        goToScene(startId);
                    }
                };

                const syncRouteStep = function (sceneId) {
                    if (! activeRoute) {
                        return;
                    }

                    const index = activeRoute.indexOf(sceneId);

                    routeSteps.querySelectorAll('.schoolmap-route-step').forEach((node, stepIndex) => {
                        node.classList.toggle('is-done', index > -1 && stepIndex < index);
                        node.classList.toggle('is-active', index > -1 && stepIndex === index);
                    });
                };

                /** Pindah ke sebuah scene sekaligus menyinkronkan minimap & langkah rute. */
                const goToScene = function (sceneId) {
                    const target = scenesConfig[sceneId];

                    if (! target) {
                        return;
                    }

                    currentSceneId = sceneId;
                    viewer.loadScene(sceneId, target.pitch, target.yaw, viewer.getHfov());
                    renderMinimap(sceneId);
                    syncRouteStep(sceneId);
                };

                const teleportToRouteStart = function () {
                    if (! activeRoute || ! activeRoute.length) {
                        return;
                    }

                    goToScene(activeRoute[0]);
                };

                routeOpenButton.addEventListener('click', function () {
                    const willShow = routePanel.hidden;

                    if (willShow) {
                        syncRouteFields();
                        routePanel.hidden = false;
                        routeNote.hidden = activeRoute !== null;
                        routeOpenButton.setAttribute('aria-pressed', 'true');
                        routeOpenButton.setAttribute('aria-expanded', 'true');
                    } else {
                        closeRouteComboboxes();
                        routePanel.hidden = true;
                        routeOpenButton.setAttribute('aria-pressed', 'false');
                        routeOpenButton.setAttribute('aria-expanded', 'false');
                    }
                });

                document.getElementById('schoolmap-route-close').addEventListener('click', function () {
                    closeRouteComboboxes();
                    routePanel.hidden = true;
                    routeOpenButton.setAttribute('aria-pressed', 'false');
                    routeOpenButton.setAttribute('aria-expanded', 'false');
                });

                document.getElementById('schoolmap-route-go').addEventListener('click', showRoute);
                document.getElementById('schoolmap-route-clear').addEventListener('click', function () {
                    /* "Hapus" mengosongkan rute sekaligus pilihan kolom, supaya
                       pengunjung bisa langsung mencari titik awal baru. */
                    clearRoute(true);
                    routeValue.start = null;
                    routeValue.target = null;
                    syncRouteFields();
                    updateRouteHint();
                });
                document.getElementById('schoolmap-route-teleport').addEventListener('click', teleportToRouteStart);

                const updateRouteHint = function () {
                    const startId = routeValue.start;
                    const targetId = routeValue.target;

                    /* Selama salah satu kolom belum dipilih, belum ada rute
                       yang bisa diperkirakan — petunjuk dikosongkan. */
                    if (! startId || ! targetId) {
                        routeStartHint.textContent = '';

                        return;
                    }

                    if (startId === targetId) {
                        routeStartHint.textContent = 'Titik awal dan tujuan sama — pilih tujuan yang berbeda.';

                        return;
                    }

                    const path = findRoute(startId, targetId);

                    routeStartHint.textContent = path && path.length > 1
                        ? 'Perkiraan ' + (path.length - 1) + ' langkah lewat ' + (path.length - 2) + ' titik perantara.'
                        : '';
                };

                updateRouteHint();

                /* Batas zoom. Skala dasar memakai "cover" (1 = denah tepat
                   menutup area peta). Karena area minimap di HP tinggi (rasio
                   layar 1:1,6), "cover" membuat sisi kiri-kanan denah pas
                   mentok sehingga tidak ada ruang geser horizontal. Karena itu
                   zoom minimum dibiarkan sedikit di bawah 1 (mode "contain"):
                   seluruh denah terlihat utuh dan tetap bisa digeser ke segala
                   arah, seperti peta sungguhan. */
                const MINIMAP_ZOOM_MIN = 0.55;
                const MINIMAP_ZOOM_MAX = 4;
                const MINIMAP_ZOOM_STEP = 0.25;

                /* Ukuran peta (px) untuk zoom saat ini. Dipakai drawMinimap,
                   gestur geser, dan tombol zoom supaya semuanya memakai
                   perhitungan yang sama. */
                const minimapMapSize = function () {
                    const viewportWidth = minimapViewport.clientWidth;
                    const viewportHeight = minimapViewport.clientHeight;
                    const naturalWidth = minimapImage.naturalWidth;
                    const naturalHeight = minimapImage.naturalHeight;

                    if (! viewportWidth || ! viewportHeight || ! naturalWidth || ! naturalHeight) {
                        return null;
                    }

                    /* Skala dasar "cover": pada zoom 1 denah tepat menutup
                       seluruh area minimap. */
                    const fitScale = Math.max(viewportWidth / naturalWidth, viewportHeight / naturalHeight);

                    return {
                        viewportWidth: viewportWidth,
                        viewportHeight: viewportHeight,
                        width: naturalWidth * fitScale * minimapZoom,
                        height: naturalHeight * fitScale * minimapZoom,
                    };
                };

                /* Jepit offset agar peta tidak keluar dari area minimap.
                   - Peta lebih besar dari viewport: left ∈ [vw−mw, 0].
                   - Peta lebih kecil (zoom di bawah 1): left ∈ [0, vw−mw],
                     artinya peta bebas berada di dalam area dan bisa
                     di tengah. */
                const clampMinimapOffset = function (offset, size) {
                    const minLeft = Math.min(0, size.viewportWidth - size.width);
                    const maxLeft = Math.max(0, size.viewportWidth - size.width);
                    const minTop = Math.min(0, size.viewportHeight - size.height);
                    const maxTop = Math.max(0, size.viewportHeight - size.height);

                    return {
                        left: clamp(offset.left, minLeft, maxLeft),
                        top: clamp(offset.top, minTop, maxTop),
                    };
                };

                /* Offset yang menempatkan titik fokus (dalam persen peta) di
                   tengah viewport — dipakai saat mengikuti posisi pengguna. */
                const minimapOffsetForFocus = function (focusX, focusY, size) {
                    return clampMinimapOffset({
                        left: size.viewportWidth / 2 - (focusX / 100) * size.width,
                        top: size.viewportHeight / 2 - (focusY / 100) * size.height,
                    }, size);
                };

                const drawMinimap = function () {
                    let size = minimapMapSize();

                    if (! size) {
                        return;
                    }

                    /* Terapkan posisi dari URL sekali saja, saat ukuran denah
                       pertama kali bisa dihitung (layout sudah siap). Bila
                       belum bisa (gambar belum termuat), jangan tandai selesai
                       supaya percobaan berikutnya masih mengikuti URL. */
                    if (! minimapUrlApplied) {
                        if (! /^#peta=/.test(window.location.hash || '')) {
                            minimapUrlApplied = true;
                        } else if (applyMinimapUrl()) {
                            minimapUrlApplied = true;
                            size = minimapMapSize();

                            if (! size) {
                                return;
                            }
                        }
                    }

                    /* Saat mengikuti pengguna, offset dihitung ulang dari
                       posisi scene aktif tiap kali digambar (mis. setelah
                       ganti scene / ganti lantai / resize). */
                    if (isFollowingUser) {
                        minimapOffset = minimapOffsetForFocus(minimapPosition[1], minimapPosition[0], size);
                    }

                    if (! minimapOffset) {
                        minimapOffset = clampMinimapOffset({ left: 0, top: 0 }, size);
                    } else {
                        minimapOffset = clampMinimapOffset(minimapOffset, size);
                    }

                    minimapCanvas.style.width = size.width + 'px';
                    minimapCanvas.style.height = size.height + 'px';
                    minimapCanvas.style.left = minimapOffset.left + 'px';
                    minimapCanvas.style.top = minimapOffset.top + 'px';

                    /* Titik peta yang sedang di tengah viewport disimpan,
                       supaya saat ukuran viewport berubah (resize/orientasi)
                       peta tidak melompat ke posisi lain. */
                    minimapCenter = {
                        x: ((size.viewportWidth / 2 - minimapOffset.left) / size.width) * 100,
                        y: ((size.viewportHeight / 2 - minimapOffset.top) / size.height) * 100,
                    };

                    /* Tombol +/− ikut nonaktif saat sudah di batas zoom. */
                    if (zoomInButton) {
                        zoomInButton.disabled = minimapZoom >= MINIMAP_ZOOM_MAX - 0.001;
                    }
                    if (zoomOutButton) {
                        zoomOutButton.disabled = minimapZoom <= MINIMAP_ZOOM_MIN + 0.001;
                    }

                    /* Status tombol ikuti selalu disamakan dengan keadaan
                       sebenarnya — termasuk saat halaman baru dibuka. */
                    syncFollowButton();

                    syncMinimapUrl();
                };

                /* === URL peta (ala OpenStreetMap) ===
                   Seperti openstreetmap.org yang menulis #map=zoom/lat/lon saat
                   peta digeser, di sini hash URL ikut diperbarui setiap kali
                   peta digeser / di-zoom:
                       #peta=1.40/63.60/94.80   (zoom / x% / y%)
                   Nilainya adalah persentase koordinat denah pada titik tengah
                   area peta. Hash dipakai (bukan query) supaya browser tidak
                   memuat ulang halaman dan riwayat tidak menumpuk — persis
                   perilaku OpenStreetMap. */
                let urlSyncScheduled = false;
                /* True setelah posisi dari hash URL diterapkan (sekali saja),
                   supaya "mengikuti pengguna" tidak menimpa posisi dari link. */
                let minimapUrlApplied = false;
                /* Titik peta (persen) yang ada di tengah viewport. Dipakai
                   untuk mempertahankan pusat pandangan saat ukuran viewport
                   berubah (resize / ganti orientasi). */
                let minimapCenter = { x: 50, y: 50 };

                const minimapUrlValue = function () {
                    const size = minimapMapSize();

                    if (! size || ! minimapOffset) {
                        return null;
                    }

                    /* Titik tengah viewport dalam koordinat persen denah. */
                    const centerX = ((size.viewportWidth / 2 - minimapOffset.left) / size.width) * 100;
                    const centerY = ((size.viewportHeight / 2 - minimapOffset.top) / size.height) * 100;

                    return minimapZoom.toFixed(2) + '/' + centerX.toFixed(2) + '/' + centerY.toFixed(2);
                };

                const syncMinimapUrl = function () {
                    /* Dijadwalkan sekali per frame: drawMinimap bisa dipanggil
                       puluhan kali selama satu geseran, dan menulis hash di
                       tengah gestur membuat Safari tersendat. */
                    if (urlSyncScheduled) {
                        return;
                    }

                    urlSyncScheduled = true;

                    window.requestAnimationFrame(function () {
                        urlSyncScheduled = false;

                        const value = minimapUrlValue();

                        if (! value) {
                            return;
                        }

                        const nextHash = '#peta=' + value;

                        if (window.location.hash === nextHash) {
                            return;
                        }

                        /* history.replaceState tidak menumpuk riwayat dan
                           tidak memicu scroll, jadi aman dipanggil terus. */
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', nextHash);
                        } else {
                            window.location.hash = nextHash;
                        }
                    });
                };

                /* Resize / ganti orientasi: pertahankan titik peta yang sedang
                   dilihat di tengah, bukan melompat kembali ke posisi awal. */
                const handleMinimapResize = function () {
                    const size = minimapMapSize();

                    if (! size) {
                        return;
                    }

                    if (! isFollowingUser && minimapOffset) {
                        minimapOffset = clampMinimapOffset({
                            left: size.viewportWidth / 2 - (minimapCenter.x / 100) * size.width,
                            top: size.viewportHeight / 2 - (minimapCenter.y / 100) * size.height,
                        }, size);
                    }

                    drawMinimap();
                };

                /* Terapkan posisi/zoom dari hash bila pengunjung membuka link
                   peta yang sudah digeser (mis. #peta=2.10/63.60/94.80). */
                const applyMinimapUrl = function () {
                    const match = /^#peta=([0-9.]+)\/([0-9.]+)\/([0-9.]+)$/.exec(window.location.hash || '');

                    if (! match) {
                        return false;
                    }

                    const zoom = parseFloat(match[1]);
                    const centerX = parseFloat(match[2]);
                    const centerY = parseFloat(match[3]);

                    if (! Number.isFinite(zoom) || ! Number.isFinite(centerX) || ! Number.isFinite(centerY)) {
                        return false;
                    }

                    const size = minimapMapSize();

                    if (! size) {
                        return false;
                    }

                    isFollowingUser = false;
                    syncFollowButton();
                    minimapZoom = clamp(zoom, MINIMAP_ZOOM_MIN, MINIMAP_ZOOM_MAX);

                    const nextSize = minimapMapSize();

                    if (! nextSize) {
                        return false;
                    }

                    minimapOffset = clampMinimapOffset({
                        left: nextSize.viewportWidth / 2 - (centerX / 100) * nextSize.width,
                        top: nextSize.viewportHeight / 2 - (centerY / 100) * nextSize.height,
                    }, nextSize);

                    return true;
                };

                /* Zoom sambil mempertahankan titik peta yang ada tepat di bawah
                   kursor/jari (bukan selalu tengah viewport). Ini yang membuat
                   zoom terasa seperti peta sungguhan: titik yang ditunjuk tidak
                   bergeser, peta hanya membesar/mengecil di sekitarnya.

                   `anchor` adalah koordinat dalam area minimap (relatif terhadap
                   viewport peta). Bila tidak diberikan, dipakai titik tengah
                   viewport — dipakai oleh tombol +/− yang tidak punya kursor. */
                const setMinimapZoom = function (zoom, anchor) {
                    isFollowingUser = false;
                    syncFollowButton();

                    const previousSize = minimapMapSize();
                    const previousOffset = minimapOffset;

                    minimapZoom = clamp(zoom, MINIMAP_ZOOM_MIN, MINIMAP_ZOOM_MAX);

                    const size = minimapMapSize();

                    if (! size) {
                        return;
                    }

                    const focusX = anchor ? anchor.x : size.viewportWidth / 2;
                    const focusY = anchor ? anchor.y : size.viewportHeight / 2;

                    if (previousSize && previousOffset) {
                        /* Titik peta (persen) yang berada tepat di bawah
                           kursor/jari sebelum zoom. */
                        const anchorMapX = (focusX - previousOffset.left) / previousSize.width;
                        const anchorMapY = (focusY - previousOffset.top) / previousSize.height;

                        minimapOffset = clampMinimapOffset({
                            left: focusX - anchorMapX * size.width,
                            top: focusY - anchorMapY * size.height,
                        }, size);
                    } else {
                        minimapOffset = minimapOffsetForFocus(minimapPosition[1], minimapPosition[0], size);
                    }

                    /* Transisi top/left/width/height dimatikan selama zoom supaya
                       peta tidak "melayang" dulu (ukuran & posisi beranimasi
                       dengan durasi berbeda). */
                    minimapCanvas.classList.add('is-zooming');
                    drawMinimap();
                    window.clearTimeout(minimapZoomTimer);
                    minimapZoomTimer = window.setTimeout(function () {
                        minimapCanvas.classList.remove('is-zooming');
                    }, 180);
                };

                /* Tombol "ikuti posisi saya" di minimap. Selama aktif, minimap
                   terus memusatkan diri ke lokasi foto yang sedang dibuka —
                   termasuk saat pengunjung berpindah lokasi. Menekan tombol
                   saat sudah aktif akan mematikan mode ikuti. */
                const followButton = document.getElementById('schoolmap-follow-button');

                const syncFollowButton = function () {
                    if (followButton) {
                        followButton.setAttribute('aria-pressed', isFollowingUser ? 'true' : 'false');
                    }
                };

                const followUser = function () {
                    /* Lantai 2 kini punya koordinat sendiri, jadi mode ikuti
                       berlaku di kedua lantai; hanya skala awal yang beda
                       supaya denah lantai 2 yang lebih kecil tetap lega. */
                    isFollowingUser = true;
                    minimapZoom = selectedFloor === '2' ? 1 : 1.4;
                    minimapOffset = null;
                    syncFollowButton();
                    drawMinimap();
                };

                const selectFloor = function (floor) {
                    selectedFloor = floor;
                    const isFloorOne = floor === '1';

                    floorButtons.forEach((button) => {
                        button.setAttribute('aria-pressed', String(button.dataset.schoolmapFloor === floor));
                    });

                    // Rute digambar ulang untuk lantai yang sedang tampil; titik
                    // pada lantai lain tidak ikut digambar supaya tidak salah
                    // tempat. Jika rute aktif hanya berisi satu titik di lantai
                    // ini, garisnya otomatis kosong (butuh minimal dua titik).
                    renderRouteOnFloor(activeRoute, floor);

                    minimapImage.src = isFloorOne ? minimapImage.dataset.floorOneSrc : minimapImage.dataset.floorTwoSrc;
                    /* Marker posisi pengguna tampil di lantai yang sesuai
                       dengan foto aktif (bukan selalu lantai 1). */
                    minimapMarker.style.display = sceneFloor(currentSceneId) === floor ? '' : 'none';
                    floorNotice.style.display = isFloorOne ? 'none' : 'block';
                    minimapViewport.style.aspectRatio = isFloorOne ? '1086 / 1600' : '520 / 780';
                    minimapViewport.setAttribute(
                        'aria-label',
                        isFloorOne ? 'Peta lantai 1, terpusat pada posisi pengguna' : 'Denah lantai 2'
                    );
                    sheetTitle.textContent = isFloorOne
                        ? (scenesConfig[currentSceneId]?.title || 'Lantai 1')
                        : 'Denah Lantai 2';

                    /* Ikuti posisi hanya bila foto aktif memang berada di
                       lantai yang baru ditampilkan; kalau pengunjung memilih
                       lantai lain secara manual, peta dibiarkan bisa digeser
                       bebas tanpa melompat. */
                    if (sceneFloor(currentSceneId) === floor) {
                        followUser();
                    } else {
                        isFollowingUser = false;
                        syncFollowButton();
                        requestAnimationFrame(drawMinimap);
                    }
                };

                floorButtons.forEach((button) => {
                    button.addEventListener('click', function () {
                        selectFloor(button.dataset.schoolmapFloor);
                    });
                });

                // === Gestur minimap ala Google Maps ===
                // Mobile: geser satu jari langsung menggeser peta, cubit dua
                // jari untuk zoom (jari menjauh = zoom in, mendekat = zoom
                // out), ketuk dua kali kembali mengikuti pengguna.
                // Desktop: tahan klik kiri lalu geser untuk menggeser peta,
                // zoom lewat roda tetikus / cubit touchpad, atau tombol +/−.
                let pinchStartDistance = 0;
                let pinchStartZoom = 1;
                /* Kondisi saat cubit dimulai: titik tengah jari, offset peta,
                   dan ukuran peta. Dipakai agar zoom berpusat pada titik yang
                   dipegang jari (bukan melompat ke tengah viewport). */
                let pinchStartMidpoint = null;
                let pinchStartOffset = null;
                let pinchStartMapSize = null;
                let activePointers = new Map();
                let pointerPrevious = null;
                /* Deteksi ketuk-ganda manual (bukan `dblclick`), karena
                   `preventDefault()` pada pointerdown dapat menekan event
                   `dblclick` di sebagian browser. */
                let gestureMoved = false;
                let lastTapTime = 0;
                let lastTapPoint = null;
                const DOUBLE_TAP_MS = 320;
                const DOUBLE_TAP_DISTANCE = 28;

                const stopFollowing = function () {
                    isFollowingUser = false;
                    syncFollowButton();
                };

                /* Posisi viewport di layar (dipakai untuk mengubah koordinat
                   jari menjadi koordinat dalam area peta). */
                const minimapViewportRect = function () {
                    return minimapViewport.getBoundingClientRect();
                };

                /* Pastikan `minimapOffset` sudah terisi sebelum gestur dimulai.
                   Tanpa ini, gestur pertama bisa memakai offset basi/null
                   sehingga peta terasa "diam" walau jari sudah bergerak. */
                const ensureMinimapOffset = function () {
                    const size = minimapMapSize();

                    if (! size) {
                        return null;
                    }

                    if (! minimapOffset) {
                        minimapOffset = isFollowingUser
                            ? minimapOffsetForFocus(minimapPosition[1], minimapPosition[0], size)
                            : clampMinimapOffset({ left: 0, top: 0 }, size);
                    }

                    return size;
                };

                /* Rekam kondisi awal cubit: jarak jari, zoom, titik tengah,
                   offset peta, dan ukuran peta saat itu. Dipakai agar zoom
                   berpusat pada titik yang dipegang jari. */
                const beginPinch = function () {
                    if (activePointers.size !== 2) {
                        return;
                    }

                    const [a, b] = Array.from(activePointers.values());

                    ensureMinimapOffset();

                    pinchStartDistance = Math.hypot(a.x - b.x, a.y - b.y);
                    pinchStartZoom = minimapZoom;
                    pinchStartMidpoint = { x: (a.x + b.x) / 2, y: (a.y + b.y) / 2 };
                    pinchStartOffset = minimapOffset ? { ...minimapOffset } : null;
                    pinchStartMapSize = minimapMapSize();
                };

                const pointerMove = function (event) {
                    if (! activePointers.has(event.pointerId)) {
                        return;
                    }

                    activePointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

                    /* Dua jari = cubit untuk zoom, sekaligus menggeser peta
                       mengikuti pergerakan titik tengah kedua jari — persis
                       seperti peta sungguhan. */
                    if (activePointers.size === 2) {
                        if (! pinchStartOffset || pinchStartDistance === 0) {
                            beginPinch();
                        }

                        const [a, b] = Array.from(activePointers.values());
                        const distance = Math.hypot(a.x - b.x, a.y - b.y);
                        const midpoint = { x: (a.x + b.x) / 2, y: (a.y + b.y) / 2 };

                        gestureMoved = true;
                        /* Matikan transisi juga saat cubit, supaya peta
                           mengikuti jari tanpa jeda animasi. */
                        minimapCanvas.classList.add('is-dragging');
                        minimapCanvas.classList.add('is-zooming');

                        if (pinchStartOffset && pinchStartMapSize && pinchStartDistance > 0) {
                            const rect = minimapViewportRect();

                            /* Titik peta (persen) yang berada di bawah titik
                               tengah jari saat cubit dimulai. */
                            const anchorX = (pinchStartMidpoint.x - rect.left - pinchStartOffset.left) / pinchStartMapSize.width;
                            const anchorY = (pinchStartMidpoint.y - rect.top - pinchStartOffset.top) / pinchStartMapSize.height;

                            minimapZoom = clamp(
                                pinchStartZoom * (distance / pinchStartDistance),
                                MINIMAP_ZOOM_MIN,
                                MINIMAP_ZOOM_MAX
                            );

                            const nextSize = minimapMapSize();

                            if (nextSize) {
                                /* Pertahankan titik peta itu tepat di bawah
                                   titik tengah jari, lalu geser mengikuti
                                   pergerakan jari. */
                                stopFollowing();
                                minimapOffset = clampMinimapOffset({
                                    left: (midpoint.x - rect.left) - anchorX * nextSize.width,
                                    top: (midpoint.y - rect.top) - anchorY * nextSize.height,
                                }, nextSize);
                            }
                        }

                        drawMinimap();

                        return;
                    }

                    /* Satu jari / klik kiri mouse ditahan = geser peta.
                       Delta jari diterapkan LANGSUNG ke offset piksel peta
                       (bukan lewat titik fokus persen), jadi peta mengikuti
                       jari 1:1 sejak piksel pertama — sama seperti peta
                       sungguhan (OpenStreetMap/Google Maps). */
                    if (activePointers.size === 1 && pinchStartDistance === 0) {
                        const previous = pointerPrevious;

                        if (previous) {
                            const deltaX = event.clientX - previous.x;
                            const deltaY = event.clientY - previous.y;

                            /* Ambang kecil supaya ketukan (tap) tetap terdeteksi. */
                            if (Math.abs(deltaX) + Math.abs(deltaY) > 3) {
                                gestureMoved = true;
                            }

                            const size = ensureMinimapOffset();

                            if (size && minimapOffset) {
                                stopFollowing();
                                minimapCanvas.classList.add('is-dragging');
                                minimapViewport.classList.add('is-panning');

                                minimapOffset = clampMinimapOffset({
                                    left: minimapOffset.left + deltaX,
                                    top: minimapOffset.top + deltaY,
                                }, size);

                                drawMinimap();
                            }
                        }

                        pointerPrevious = { x: event.clientX, y: event.clientY };
                    }
                };

                minimapViewport.addEventListener('pointerdown', function (event) {
                    /* Hanya tombol kiri mouse yang menggeser di desktop. */
                    if (event.pointerType === 'mouse' && event.button !== 0) {
                        return;
                    }

                    /* Jangan mulai geser saat yang ditekan adalah tombol peta
                       (zoom +/− dan tombol ikuti posisi). */
                    if (event.target.closest('#schoolmap-minimap-zoom, #schoolmap-follow-button')) {
                        return;
                    }

                    /* Cegah drag-and-drop bawaan browser atas elemen di dalam
                       peta (mis. gambar denah) supaya seret selalu jadi geser
                       peta, bukan mengangkat gambar. */
                    event.preventDefault();
                    minimapViewport.setPointerCapture(event.pointerId);

                    /* Kunci offset saat ini sebelum gestur berjalan, supaya
                       gerakan pertama langsung terasa (tanpa "zona mati"). */
                    ensureMinimapOffset();

                    activePointers.set(event.pointerId, { x: event.clientX, y: event.clientY });

                    if (activePointers.size === 2) {
                        pinchStartDistance = 0;
                        beginPinch();
                        pointerPrevious = null;
                        gestureMoved = true;
                    } else {
                        pinchStartDistance = 0;
                        pinchStartMidpoint = null;
                        pinchStartOffset = null;
                        pinchStartMapSize = null;
                        pointerPrevious = { x: event.clientX, y: event.clientY };
                        gestureMoved = false;
                    }
                });

                minimapViewport.addEventListener('pointermove', pointerMove);

                const endPointer = function (event) {
                    const wasTracked = activePointers.has(event.pointerId);

                    activePointers.delete(event.pointerId);
                    minimapCanvas.classList.remove('is-dragging');
                    minimapViewport.classList.remove('is-panning');

                    /* Lepas juga kelas zoom supaya transisi pindah lantai/scene
                       kembali aktif setelah gestur selesai. */
                    if (activePointers.size === 0) {
                        minimapCanvas.classList.remove('is-zooming');
                    }

                    if (activePointers.size < 2) {
                        pinchStartDistance = 0;
                        pinchStartMidpoint = null;
                        pinchStartOffset = null;
                        pinchStartMapSize = null;
                    }

                    if (activePointers.size === 1) {
                        const remaining = Array.from(activePointers.values())[0];

                        pointerPrevious = { x: remaining.x, y: remaining.y };

                        return;
                    }

                    pointerPrevious = null;

                    /* Ketuk-ganda tanpa menggeser → kembali mengikuti pengguna. */
                    if (! wasTracked || activePointers.size !== 0) {
                        return;
                    }

                    if (gestureMoved) {
                        lastTapTime = 0;
                        lastTapPoint = null;

                        return;
                    }

                    const now = Date.now();
                    const point = { x: event.clientX, y: event.clientY };
                    const isDoubleTap = lastTapPoint
                        && now - lastTapTime < DOUBLE_TAP_MS
                        && Math.hypot(point.x - lastTapPoint.x, point.y - lastTapPoint.y) < DOUBLE_TAP_DISTANCE;

                    if (isDoubleTap) {
                        lastTapTime = 0;
                        lastTapPoint = null;
                        followUser();
                    } else {
                        lastTapTime = now;
                        lastTapPoint = point;
                    }
                };

                minimapViewport.addEventListener('pointerup', endPointer);
                minimapViewport.addEventListener('pointercancel', endPointer);
                /* Lepas penangkapan pointer agar tidak tersangkut bila kursor
                   keluar area peta saat tombol masih ditekan. */
                minimapViewport.addEventListener('lostpointercapture', endPointer);

                /* Zoom lewat roda tetikus / cubit touchpad. Cubit touchpad
                   mengirim wheel dengan ctrlKey = true. Titik acuan zoom adalah
                   posisi kursor di atas peta, jadi peta membesar tepat di bawah
                   penunjuk — bukan melompat ke tengah. */
                minimapViewport.addEventListener('wheel', function (event) {
                    event.preventDefault();
                    stopFollowing();

                    const rect = minimapViewport.getBoundingClientRect();
                    const anchor = {
                        x: clamp(event.clientX - rect.left, 0, rect.width),
                        y: clamp(event.clientY - rect.top, 0, rect.height),
                    };

                    setMinimapZoom(minimapZoom * (event.deltaY > 0 ? 0.94 : 1.06), anchor);
                }, { passive: false });

                /* Tombol +/− di pojok peta. */
                zoomInButton?.addEventListener('click', function () {
                    setMinimapZoom(minimapZoom + MINIMAP_ZOOM_STEP);
                });

                zoomOutButton?.addEventListener('click', function () {
                    setMinimapZoom(minimapZoom - MINIMAP_ZOOM_STEP);
                });

                /* Tombol "ikuti posisi saya": aktif/matikan mode ikuti. */
                followButton?.addEventListener('click', function () {
                    if (isFollowingUser) {
                        stopFollowing();
                        drawMinimap();

                        return;
                    }

                    followUser();
                });

                // === Bagikan lokasi ===
                // Menyalin (atau membagikan lewat Web Share API) link yang
                // langsung membuka scene lokasi, mis. /school-map?lokasi=labipa
                const shareButton = document.getElementById('schoolmap-share-button');
                const shareToast = document.getElementById('schoolmap-share-toast');
                let shareToastTimer = null;

                const buildLocationLink = function (sceneId) {
                    const url = new URL(window.location.href);

                    url.searchParams.set('lokasi', sceneId);

                    return url.toString();
                };

                const showToast = function (message) {
                    shareToast.textContent = message;
                    shareToast.classList.add('is-visible');
                    clearTimeout(shareToastTimer);
                    shareToastTimer = setTimeout(function () {
                        shareToast.classList.remove('is-visible');
                    }, 2200);
                };

                shareButton.addEventListener('click', function () {
                    const sceneId = scenePosition(currentSceneId) ? currentSceneId : firstScene;
                    const link = buildLocationLink(sceneId);
                    const title = scenesConfig[sceneId].title;

                    if (navigator.share) {
                        navigator.share({ title: title, url: link }).catch(function () {});

                        return;
                    }

                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(link).then(function () {
                            showToast('Link "' + title + '" disalin');
                        }).catch(function () {
                            showToast('Gagal menyalin link');
                        });

                        return;
                    }

                    const helper = document.createElement('textarea');

                    helper.value = link;
                    helper.style.position = 'fixed';
                    helper.style.opacity = '0';
                    document.body.appendChild(helper);
                    helper.select();

                    try {
                        document.execCommand('copy');
                        showToast('Link "' + title + '" disalin');
                    } catch (error) {
                        showToast('Gagal menyalin link');
                    }

                    helper.remove();
                });

                /* Saat denah selesai dimuat: bila URL membawa posisi peta
                   (#peta=zoom/x/y), terapkan posisi itu; kalau tidak, ikuti
                   posisi pengguna seperti biasa. */
                minimapImage.addEventListener('load', function () {
                    applyMinimapUrl();
                    drawMinimap();
                });

                const minimapExpandButton = document.getElementById('schoolmap-minimap-expand');
                const minimapBackdrop = document.getElementById('schoolmap-minimap-backdrop');
                const setMinimapExpanded = function (expanded) {
                    minimap.classList.toggle('is-expanded', expanded);
                    minimapBackdrop.hidden = ! expanded;
                    minimapExpandButton.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                    minimapExpandButton.setAttribute('aria-label', expanded ? 'Kecilkan panel peta' : 'Perbesar panel peta');
                    minimapExpandButton.title = expanded ? 'Kecilkan panel peta' : 'Perbesar panel peta';
                    minimapExpandButton.querySelector('.schoolmap-minimap-expand-icon').hidden = expanded;
                    minimapExpandButton.querySelector('.schoolmap-minimap-collapse-icon').hidden = ! expanded;
                    window.requestAnimationFrame(handleMinimapResize);
                };

                minimapExpandButton.addEventListener('click', function () {
                    setMinimapExpanded(minimapExpandButton.getAttribute('aria-expanded') !== 'true');
                });
                minimapBackdrop.addEventListener('click', function () { setMinimapExpanded(false); });
                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && minimapExpandButton.getAttribute('aria-expanded') === 'true') {
                        setMinimapExpanded(false);
                    }
                });
                window.addEventListener('resize', handleMinimapResize);

                const renderMinimap = function (sceneId) {
                    const position = scenePosition(sceneId);
                    const floor = sceneFloor(sceneId);

                    /* Ikuti lantai tempat foto aktif berada, supaya saat masuk
                       ruangan lantai 2 denahnya ikut berpindah. */
                    if (selectedFloor !== floor) {
                        selectFloor(floor);
                    }

                    if (position && minimapMarker) {
                        minimapPosition = position;
                        minimapMarker.style.top = position[0] + '%';
                        minimapMarker.style.left = position[1] + '%';

                        /* drawMinimap() sendiri yang memusatkan peta ke posisi
                           baru selama mode "mengikuti pengguna" aktif. */
                        drawMinimap();
                    }

                    if (sheetTitle && scenesConfig[sceneId]) {
                        sheetTitle.textContent = scenesConfig[sceneId].title;
                    }
                };

                viewer.on('load', function () {
                    renderMinimap(currentSceneId);
                    syncRouteStep(currentSceneId);
                    onIdle(function () {
                        queueNeighbourScenes(currentSceneId);
                    });
                });

                viewer.on('scenechange', function (sceneId) {
                    currentSceneId = sceneId;

                    renderMinimap(sceneId);
                    syncRouteStep(sceneId);
                    onIdle(function () {
                        queueNeighbourScenes(sceneId);
                    });
                });

                // Pannellum 2.5 masih memakai event "mousewheel" lama untuk zoom,
                // sehingga gestur dua jari di trackpad ikut jadi zoom. Kita matikan
                // mouseZoom lalu tangani wheel-nya sendiri: geser + zoom cubit.
                container.addEventListener(
                    'wheel',
                    function (event) {
                        event.preventDefault();
                        event.stopPropagation();

                        const unit = event.deltaMode === 1 ? 16 : 1;
                        const deltaX = event.deltaX * unit;
                        const deltaY = event.deltaY * unit;

                        if (event.ctrlKey || event.metaKey) {
                            viewer.setHfov(clamp(viewer.getHfov() + deltaY * 0.05, 50, 120));
                            return;
                        }

                        viewer.setYaw(viewer.getYaw() + deltaX * 0.2);
                        viewer.setPitch(clamp(viewer.getPitch() - deltaY * 0.15, -85, 85));
                    },
                    { capture: true, passive: false }
                );

                // Panah navigasi dibuat rata lantai, lalu ikut diputar dan
                // diperbesar mengikuti sudut pandang pengguna.
                const pointer = { x: -9999, y: -9999 };

                container.addEventListener('mousemove', (event) => {
                    pointer.x = event.clientX;
                    pointer.y = event.clientY;
                });

                container.addEventListener('mouseleave', () => {
                    pointer.x = -9999;
                    pointer.y = -9999;
                });

                viewer.on('render', function () {
                    const halfFov = Math.min(viewer.getHfov(), 110) / 2;
                    const viewYaw = viewer.getYaw();
                    const arrows = [];

                    container.querySelectorAll('.tour-hotspot--nav').forEach((node) => {
                        if (node.style.visibility === 'hidden') {
                            return;
                        }

                        const rect = node.getBoundingClientRect();
                        const distance = Math.hypot(
                            pointer.x - (rect.left + rect.width / 2),
                            pointer.y - (rect.top + rect.height / 2)
                        );

                        arrows.push([node, Math.max(0, Math.min(1, (160 - distance) / 110))]);
                    });

                    arrows.forEach(([node, proximity]) => {
                        const offset = ((Number(node.dataset.navYaw) - viewYaw + 540) % 360) - 180;
                        const edge = Math.min(Math.abs(offset) / halfFov, 1);
                        const scale = (0.62 + 0.42 * edge) * (1 + 0.6 * proximity);
                        const tilt = offset * 0.45;
                        const arrow = node.querySelector('.tour-arrow');

                        arrow.style.opacity = (0.7 + 0.3 * proximity).toFixed(2);
                        arrow.style.transform =
                            'translateY(-14px) perspective(280px) rotateX(62deg) rotateZ(' +
                            tilt.toFixed(2) + 'deg) scale(' + scale.toFixed(3) + ')';
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initViewer, { once: true });
            } else {
                initViewer();
            }

            /* Tinggi kotak navigasi bawah dipakai CSS untuk menyediakan ruang
               putih di dalam minimap di HP, supaya denah tidak tertutup kotak
               itu. Diukur langsung dari elemennya agar presisi; variabel CSS
               hanya cadangan sebelum skrip ini jalan. Saat kotak disembunyikan
               (panel asisten terbuka) tingginya 0 — nilai lama dipertahankan. */
            const bottomSheet = document.getElementById('schoolmap-bottomsheet');

            if (bottomSheet) {
                const syncSheetHeight = function () {
                    const height = bottomSheet.offsetHeight;

                    if (height > 0) {
                        document.documentElement.style.setProperty('--schoolmap-sheet-h', height + 'px');
                    }
                };

                syncSheetHeight();
                window.addEventListener('resize', syncSheetHeight);
                window.addEventListener('orientationchange', syncSheetHeight);
            }

            const warning = document.getElementById('schoolmap-warning');
            if (warning) {
                warning.remove();
            }

            // Minimap dan kotak bawah (z-55) berada di atas panel asisten
            // (z-50), jadi saat percakapan dibuka keduanya disembunyikan.
            const assistantPanel = document.getElementById('assistant-panel');
            const overlayElements = [
                document.getElementById('schoolmap-minimap'),
                document.getElementById('schoolmap-minimap-backdrop'),
                document.getElementById('schoolmap-bottomsheet'),
                document.getElementById('schoolmap-route-panel'),
            ].filter(Boolean);

            if (assistantPanel && overlayElements.length) {
                const syncMinimap = () => {
                    overlayElements.forEach((element) => {
                        element.style.display = assistantPanel.hidden ? '' : 'none';
                    });
                };

                syncMinimap();
                new MutationObserver(syncMinimap).observe(assistantPanel, {
                    attributes: true,
                    attributeFilter: ['hidden']
                });
            }
        })();
    </script>
@endpush
