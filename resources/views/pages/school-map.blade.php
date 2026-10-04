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

        #panorama-viewer {
            height: 100vh;
            height: 100svh;
        }

        #schoolmap-minimap {
            position: fixed;
            right: max(1rem, env(safe-area-inset-right));
            /* Naik ke atas tombol AI mengambang (h-14 + pb-4/sm:pb-6 = Â±80px). */
            bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 5.5rem);
            z-index: 55;
            width: min(220px, 38vw);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
            border-radius: 0.75rem;
            background: #fff;
            box-shadow: 0 8px 28px rgba(15, 23, 42, 0.32);
        }

        #schoolmap-minimap-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.4rem;
            min-height: 2.25rem;
            padding: 0.3rem 0.4rem 0.3rem 0.6rem;
            color: #172033;
            font-size: 0.7rem;
            font-weight: 700;
        }

        #schoolmap-minimap-controls { display: flex; width: 100%; align-items: center; justify-content: flex-end; gap: 0.25rem; }
        #schoolmap-minimap-floors { display: flex; align-items: center; gap: 0.2rem; }
        .schoolmap-minimap-floor {
            min-height: 1.8rem;
            padding: 0 0.45rem;
            border: 0;
            border-radius: 0.4rem;
            background: #f1f5f9;
            color: #475569;
            font-size: 0.62rem;
            font-weight: 700;
            cursor: pointer;
        }
        .schoolmap-minimap-floor[aria-pressed="true"] { background: #0284c7; color: #fff; }
        .schoolmap-minimap-floor:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; }
        .schoolmap-minimap-button {
            display: inline-flex;
            min-width: 1.8rem;
            height: 1.8rem;
            padding: 0 0.35rem;
            align-items: center;
            justify-content: center;
            border: 0;
            border-radius: 0.4rem;
            background: #eff6ff;
            color: #075985;
            font-size: 1.1rem;
            line-height: 1;
            cursor: pointer;
        }
        .schoolmap-minimap-button:hover { background: #dbeafe; }
        .schoolmap-minimap-button:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; }

        #schoolmap-minimap-map {
            position: relative;
            width: 100%;
            height: 250px;
            overflow: hidden;
            background: #f1f5f9;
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

        /* Pemilih titik awal tur (starting point). */
        #schoolmap-startpoint-wrap {
            position: fixed;
            top: max(5.5rem, calc(env(safe-area-inset-top) + 5rem));
            left: max(1rem, env(safe-area-inset-left));
            z-index: 58;
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }

        #schoolmap-startpoint-toggle {
            display: inline-flex;
            align-items: center;
            padding: 0.55rem 1.1rem;
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 9999px;
            background: rgba(15, 23, 42, 0.35);
            color: rgba(255, 255, 255, 0.92);
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            white-space: nowrap;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: none;
            transition: background 0.15s ease, transform 0.15s ease;
        }

        #schoolmap-startpoint-toggle:hover { background: rgba(15, 23, 42, 0.55); }
        #schoolmap-startpoint-toggle:active { transform: scale(0.97); }
        #schoolmap-startpoint-toggle:focus-visible { outline: 2px solid rgba(255, 255, 255, 0.8); outline-offset: 2px; }

        #schoolmap-startpoint-menu {
            width: min(250px, calc(100vw - 2rem));
            max-height: min(26rem, calc(100dvh - 13rem));
            overflow-y: auto;
            padding: 0.45rem;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.97);
            box-shadow: 0 14px 44px rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(8px);
        }

        .schoolmap-startpoint-search {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.15rem 0.2rem 0.45rem;
            color: #64748b;
            border-bottom: 1px solid #e2e8f0;
        }

        #schoolmap-startpoint-search-input {
            width: 100%;
            min-width: 0;
            padding: 0.35rem 0.15rem;
            border: 0;
            background: transparent;
            color: #172033;
            font-size: 0.8rem;
            font-weight: 600;
        }

        #schoolmap-startpoint-search-input:focus { outline: none; }
        #schoolmap-startpoint-search-input:focus-visible { outline: 2px solid #0284c7; outline-offset: 2px; }
        #schoolmap-startpoint-search-input::placeholder { color: #94a3b8; font-weight: 500; }

        #schoolmap-startpoint-empty {
            margin: 0;
            padding: 0.6rem 0.65rem;
            color: #64748b;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .schoolmap-startpoint-item {
            display: block;
            width: 100%;
            padding: 0.6rem 0.65rem;
            border: 0;
            border-radius: 0.6rem;
            background: transparent;
            color: #172033;
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.35;
            text-align: left;
            cursor: pointer;
            transition: background 0.12s ease, color 0.12s ease;
        }

        .schoolmap-startpoint-item:hover { background: #eff6ff; color: #075985; }
        .schoolmap-startpoint-item:focus-visible { outline: 2px solid #0284c7; outline-offset: -2px; }
        .schoolmap-startpoint-item[aria-current="true"] { background: #0284c7; color: #fff; }

        /* Tombol pencarian rute mengambang di kanan atas, di bawah navigasi. */
        #schoolmap-search-button {
            position: fixed;
            top: max(5.5rem, calc(env(safe-area-inset-top) + 5rem));
            right: max(1rem, env(safe-area-inset-right));
            z-index: 58;
            display: inline-flex;
            width: 3rem;
            height: 3rem;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(255, 255, 255, 0.75);
            border-radius: 9999px;
            background: #fff;
            color: #075985;
            cursor: pointer;
            box-shadow: 0 10px 26px rgba(15, 23, 42, 0.35), 0 2px 6px rgba(15, 23, 42, 0.18);
            transition: background 0.15s ease, transform 0.15s ease, box-shadow 0.15s ease;
        }

        #schoolmap-search-button:hover {
            background: #eff6ff;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.42), 0 2px 6px rgba(15, 23, 42, 0.2);
        }

        #schoolmap-search-button:active { transform: scale(0.95); }
        #schoolmap-search-button:focus-visible { outline: 2px solid #0284c7; outline-offset: 2px; }
        #schoolmap-search-button[aria-expanded="true"] { background: #0284c7; color: #fff; }

        #schoolmap-route-panel {
            position: fixed;
            top: max(9.5rem, calc(env(safe-area-inset-top) + 9rem));
            right: max(1rem, env(safe-area-inset-right));
            left: auto;
            z-index: 58;
            display: flex;
            width: min(320px, calc(100vw - 2rem));
            max-height: calc(100dvh - 14rem);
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

        #schoolmap-route-body { padding: 0.75rem; overflow-y: auto; }

        .schoolmap-route-field {
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.7rem;
            font-weight: 700;
            color: #334155;
        }

        .schoolmap-route-field select {
            width: 100%;
            margin-top: 0.25rem;
            padding: 0.45rem 0.5rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            background: #fff;
            color: #172033;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .schoolmap-route-field select:focus-visible { outline: 2px solid #0284c7; outline-offset: 1px; }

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

        @media (max-width: 640px) {
            #schoolmap-startpoint-wrap { top: max(4.75rem, calc(env(safe-area-inset-top) + 4.25rem)); }
            #schoolmap-startpoint-toggle { padding: 0.45rem 0.9rem; font-size: 0.72rem; }
            #schoolmap-startpoint-menu { width: min(230px, calc(100vw - 2rem)); }
            #schoolmap-search-button { top: max(4.75rem, calc(env(safe-area-inset-top) + 4.25rem)); width: 2.75rem; height: 2.75rem; }
            #schoolmap-route-panel { top: max(8.25rem, calc(env(safe-area-inset-top) + 7.75rem)); width: min(300px, calc(100vw - 2rem)); }
        }

        #schoolmap-minimap-caption {
            margin: 0;
            padding: 0.4rem 0.55rem;
            background: rgba(255, 255, 255, 0.96);
            color: #172033;
            font-size: 0.68rem;
            font-weight: 700;
            line-height: 1.3;
        }

        #schoolmap-minimap.is-expanded {
            top: 50%;
            left: 50%;
            right: auto;
            bottom: auto;
            display: flex;
            width: min(86vw, 46vh, 46dvh, 980px);
            height: auto;
            flex-direction: column;
            border: 1px solid rgba(255, 255, 255, 0.88);
            border-radius: 1rem;
            z-index: 120;
            transform: translate(-50%, -50%);
            box-shadow: 0 18px 60px rgba(15, 23, 42, 0.42);
        }

        #schoolmap-minimap.is-expanded #schoolmap-minimap-toolbar {
            min-height: 3rem;
            padding: 0.55rem 0.75rem;
            font-size: 0.9rem;
        }

        #schoolmap-minimap.is-expanded .schoolmap-minimap-button { min-width: 2.25rem; height: 2.25rem; }
        #schoolmap-minimap.is-expanded #schoolmap-minimap-map {
            height: auto;
            min-height: 0;
            flex: none;
            aspect-ratio: 1086 / 1600;
        }
        #schoolmap-minimap.is-expanded #schoolmap-minimap-caption { padding: 0.7rem 0.85rem; font-size: 0.85rem; }

        #schoolmap-minimap-backdrop {
            position: fixed;
            inset: 0;
            z-index: 110;
            border: 0;
            background: rgba(15, 23, 42, 0.22);
            cursor: default;
        }

        @media (max-width: 640px) {
            #schoolmap-minimap { width: min(150px, 38vw); }
            #schoolmap-minimap-map { height: 205px; }
            #schoolmap-minimap-marker { width: 11px; height: 11px; }
            #schoolmap-minimap-toolbar { min-height: 1.9rem; padding: 0.2rem 0.3rem 0.2rem 0.45rem; font-size: 0.6rem; }
            .schoolmap-minimap-button { min-width: 1.35rem; width: 1.35rem; height: 1.55rem; padding: 0 0.2rem; }
            #schoolmap-minimap-controls { gap: 0.12rem; }
            .schoolmap-minimap-floor { min-height: 1.55rem; padding: 0 0.3rem; font-size: 0.56rem; }
            #schoolmap-minimap-caption { padding: 0.32rem 0.4rem; font-size: 0.58rem; }
        }

        /* Di layar kecil minimap kanan bisa bertabrakan dengan tombol asisten;
           kecilkan dan naikkan lebih jauh dari tinggi tombol asisten. */
        @media (max-width: 400px) {
            #schoolmap-minimap {
                width: min(140px, 36vw);
                bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 6.25rem);
            }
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
        <div id="schoolmap-minimap-toolbar">
            <span>Peta lokasi</span>
            <div id="schoolmap-minimap-floors" role="group" aria-label="Pilih lantai">
                <button type="button" class="schoolmap-minimap-floor" data-schoolmap-floor="1" aria-pressed="true">Lt. 1</button>
                <button type="button" class="schoolmap-minimap-floor" data-schoolmap-floor="2" aria-pressed="false">Lt. 2</button>
            </div>
            <div id="schoolmap-minimap-controls" aria-label="Kontrol minimap">
                <button type="button" class="schoolmap-minimap-button" id="schoolmap-minimap-zoom-out" aria-label="Perkecil peta">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14" /></svg>
                </button>
                <button type="button" class="schoolmap-minimap-button" id="schoolmap-minimap-zoom-in" aria-label="Perbesar peta">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M5 12h14M12 5v14" /></svg>
                </button>
                <button type="button" class="schoolmap-minimap-button" id="schoolmap-minimap-fit" aria-label="Tampilkan seluruh denah">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m13-5v3a2 2 0 0 1-2 2h-3" /></svg>
                </button>
                <button type="button" class="schoolmap-minimap-button" id="schoolmap-minimap-follow" aria-label="Ikuti posisi pengguna">
                    <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="3" /><path d="M12 2v3m0 14v3M2 12h3m14 0h3" /></svg>
                </button>
                <button type="button" class="schoolmap-minimap-button" id="schoolmap-minimap-expand" aria-label="Perluas minimap" aria-expanded="false">
                    <svg data-minimap-icon="expand" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 3H5a2 2 0 0 0-2 2v3m13-5h3a2 2 0 0 1 2 2v3M3 16v3a2 2 0 0 0 2 2h3m13-5v3a2 2 0 0 1-2 2h-3" /></svg>
                    <svg data-minimap-icon="close" aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" hidden><path d="M18 6 6 18M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
        <div id="schoolmap-minimap-map" aria-label="Peta sekolah, terpusat pada posisi pengguna">
            <div id="schoolmap-minimap-canvas">
                <img src="{{ asset('images/denah-lantai-1-360.png') }}"
                     data-floor-one-src="{{ asset('images/denah-lantai-1-360.png') }}"
                     data-floor-two-src="{{ asset('images/denah-lantai-2.svg') }}"
                     alt="Denah sekolah lantai 1 yang menjadi peta tur 360">
                <svg id="schoolmap-minimap-route" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"></svg>
                <span id="schoolmap-minimap-marker" aria-label="Posisi pengguna"></span>
            </div>
        </div>
        <p id="schoolmap-minimap-caption" aria-live="polite">Gerbang Utama</p>
    </aside>

    <div id="schoolmap-startpoint-wrap">
        <button type="button" id="schoolmap-startpoint-toggle" aria-expanded="false" aria-controls="schoolmap-startpoint-menu">
            Pilih Starting Point
        </button>
        <div id="schoolmap-startpoint-menu" aria-label="Daftar titik awal tur 360" hidden>
            <div class="schoolmap-startpoint-search">
                <x-icon name="search" class="h-4 w-4 shrink-0" />
                <input type="search" id="schoolmap-startpoint-search-input"
                       placeholder="Cari lokasi..." aria-label="Cari titik awal" autocomplete="off">
            </div>
            <div id="schoolmap-startpoint-list" role="listbox" aria-label="Hasil pencarian titik awal"></div>
            <p id="schoolmap-startpoint-empty" hidden>Lokasi tidak ditemukan.</p>
        </div>
    </div>

    <button type="button" id="schoolmap-search-button" aria-label="Cari rute lokasi"
            aria-controls="schoolmap-route-panel" aria-expanded="false" aria-pressed="false">
        <x-icon name="search" class="h-5 w-5" />
    </button>

    <section id="schoolmap-route-panel" aria-label="Panduan arah tur 360" hidden>
        <header id="schoolmap-route-header">
            <span class="schoolmap-route-badge" aria-hidden="true">
                <x-icon name="search" class="h-4 w-4" />
            </span>
            <div class="schoolmap-route-heading">
                <p>Cari Rute</p>
                <small>Pilih titik awal &amp; tujuan, garis biru muncul di minimap</small>
            </div>
            <button type="button" class="schoolmap-minimap-button" id="schoolmap-route-close" aria-label="Tutup panduan arah">
                <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12" /></svg>
            </button>
        </header>

        <div id="schoolmap-route-body">
            <label class="schoolmap-route-field">
                Titik awal
                <select id="schoolmap-route-start"></select>
                <small id="schoolmap-route-start-hint" style="display: block; margin-top: 0.25rem; font-size: 0.64rem; font-weight: 500; color: #64748b;"></small>
            </label>

            <label class="schoolmap-route-field">
                Tujuan
                <select id="schoolmap-route-target"></select>
            </label>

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
        Tampilan 360&deg; lantai 2 belum tersedia saat ini.
    </div>
    <button type="button" id="schoolmap-minimap-backdrop" aria-label="Tutup minimap" style="display: none;"></button>

    {{-- Riwayat scene, dipakai tombol "Kembali" supaya pengunjung tidak tersesat
         saat sudah menjelajah area yang lebih jauh. --}}
    <div class="pointer-events-none fixed inset-x-0 bottom-0 z-[60] flex justify-center p-4">
        <div class="pointer-events-auto flex items-center gap-2 rounded-full bg-ink/80 py-1.5 pl-1.5 pr-4 text-sm text-white shadow-card-hover backdrop-blur-sm"
             id="schoolmap-back"
             style="display: none;">
            <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white/15">
                <x-icon name="arrow-left" class="h-4 w-4" />
            </span>
            <span class="leading-tight">
                <span id="schoolmap-back-title" class="block font-semibold"></span>
                <span class="block text-[11px] text-white/70">Kembali</span>
            </span>
        </div>
    </div>

    {{-- Peringatan: halaman belum selesai --}}
    <div id="schoolmap-warning"
         class="fixed inset-0 z-[70] items-center justify-center p-4"
         style="display: none;"
         role="dialog" aria-modal="true" aria-labelledby="schoolmap-warning-title">
        <div class="absolute inset-0 bg-ink/70 backdrop-blur-sm" data-warning-dismiss></div>

        <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-card-hover">
            <div class="flex items-start gap-4">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-amber-100">
                    <x-icon name="alert-triangle" class="h-6 w-6 text-amber-600" />
                </span>
                <div class="min-w-0">
                    <h2 id="schoolmap-warning-title" class="text-base font-bold text-ink">Halaman Belum Selesai</h2>
                    <p class="mt-1.5 text-sm leading-relaxed text-ink-muted">
                        Tur 360&deg; School Map ini masih dalam tahap pengembangan. Saat ini baru tersedia area
                        Gerbang, Depan Lobby, Lobby, Belakang Lobby, Kanan Belakang Lobby, Kiri Belakang Lobby,
                        Kiri Belakang Lobby (Jauh), Kamar Mandi Cewe Cowo, Pertigaan Lab IPA, Lab IPA, Ruang Jahit, Bank Bantul,
                        KOPSIS, Depan KOPSIS, Lorong Timur Taman, Ruang Wijaya Kusuma, Depan Lab 16, Lab 16,
                        Lab 17, Lorong UKS, Perempatan UKS, TEFA TKJ, Ruang 28, Taman Selatan, Taman Barat, Taman Timur,
                        dan Taman Utara;
                        ruangan lain akan menyusul. Titik hotspot masih bisa berubah sewaktu-waktu.
                    </p>
                </div>
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-3">
                <a href="{{ route('beranda') }}" class="btn btn-outline btn-sm justify-center">Kembali ke Beranda</a>
                <button type="button" data-warning-dismiss class="btn btn-primary btn-sm justify-center">Tetap Jelajahi</button>
            </div>
        </div>
    </div>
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
                            pitch: -25.0,
                            yaw: 0.0,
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
                            text: "Lorong UKS",
                            sceneId: "loronguks",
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
                        }
                    ]
                },
                ruang1: {
                    title: 'Ruang 1',
                    image: "{{ asset('panoramas/preview/ruang1.jpg') }}",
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
                    image: "{{ asset('panoramas/preview/ruang2.jpg') }}",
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
                            text: "Lab 16",
                            sceneId: "lab-16",
                            targetYaw: "sameAzimuth",
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        }
                    ]
                },
                'lab-16': {
                    title: 'Lab 16',                    image: "{{ asset('panoramas/optimized/lab13.jpg') }}",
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
                            text: "Lab 16",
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
            const firstScene = 'gerbang';
            const minimapPositions = {
                gerbang: [94.8, 60.0],
                'depan-lobby': [86.3, 60.0],
                lobby: [83.4, 60.0],
                'belakang-lobby': [81.3, 60.0],
                'kanan-belakang-lobby': [80.5, 80.0],
                kmcewcow: [80.5, 90.5],
                pertigaanlabipa: [82.5, 89.0],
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
                tanggaaula: [55.5, 82.8],
                perpus1: [61.2, 60.4],
                loronguks: [61.5, 35.1],
                perempatandepanuks: [66.0, 35.1],
                lab9: [52.6, 33.6],
                lab7_8: [55.0, 58.5],
                lab6_7: [55.0, 68.5],
                pertigaanlab18: [50.7, 24.3],
                'lab10-belokan': [54.5, 24.3],
                lab17: [70.6, 35.1],
                'kiri-belakang-lobby': [80.5, 40.5],
                'kiri-belakang-lobby-jauh': [80.5, 37.0],
                'depan-lab-16': [80.5, 18.0],
                'lab-16': [72.8, 17.7],
                'taman-selatan': [79.9, 60.0],
                'taman-barat': [73.0, 41.7],
                'taman-timur': [73.0, 78.6],
                'taman-utara': [66.0, 60.0],
                tefatkj: [82.0, 38.0],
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

            /** Ambil daftar scene yang punya posisi di minimap, urut abjad. */
            const getRoutableScenes = function () {
                return Object.keys(scenesConfig)
                    .filter((sceneId) => Array.isArray(minimapPositions[sceneId]))
                    .sort((a, b) => scenesConfig[a].title.localeCompare(scenesConfig[b].title, 'id'));
            };

            function initViewer() {
                if (typeof pannellum === 'undefined') {
                    setTimeout(initViewer, 100);
                    return;
                }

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

                // Arah hadap saat pindah scene dipertahankan lewat
                // targetYaw: "sameAzimuth" pada tiap hotspot navigasi --
                // fitur bawaan Pannellum yang memakai ulang heading kompas
                // (yaw + northOffset scene asal - northOffset scene tujuan),
                // jadi pengguna tidak perlu memutar ulang pano.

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
                const sceneHistory = [];
                const minimapMarker = document.getElementById('schoolmap-minimap-marker');
                const minimapCaption = document.getElementById('schoolmap-minimap-caption');
                const minimap = document.getElementById('schoolmap-minimap');
                const minimapViewport = document.getElementById('schoolmap-minimap-map');
                const minimapCanvas = document.getElementById('schoolmap-minimap-canvas');
                const minimapImage = minimapCanvas.querySelector('img');
                const floorButtons = document.querySelectorAll('[data-schoolmap-floor]');
                const floorNotice = document.getElementById('schoolmap-floor-notice');
                let selectedFloor = '1';
                const expandMinimapButton = document.getElementById('schoolmap-minimap-expand');
                const minimapBackdrop = document.getElementById('schoolmap-minimap-backdrop');
                let minimapPosition = minimapPositions[firstScene];
                let minimapZoom = 1.8;
                let minimapFocus = [minimapPosition[1], minimapPosition[0]];
                let isFollowingUser = true;

                // === Panduan arah (rute) ===
                const routePanel = document.getElementById('schoolmap-route-panel');
                const routeSvg = document.getElementById('schoolmap-minimap-route');
                const routeStartSelect = document.getElementById('schoolmap-route-start');
                const routeTargetSelect = document.getElementById('schoolmap-route-target');
                const routeStartHint = document.getElementById('schoolmap-route-start-hint');
                const routeNote = document.getElementById('schoolmap-route-note');
                const routeResult = document.getElementById('schoolmap-route-result');
                const routeSummary = document.getElementById('schoolmap-route-summary');
                const routeSteps = document.getElementById('schoolmap-route-steps');
                const routeOpenButton = document.getElementById('schoolmap-search-button');
                let activeRoute = null;
                let routeStartScene = firstScene;

                const fillRouteSelects = function () {
                    const options = getRoutableScenes().map((sceneId) =>
                        '<option value="' + sceneId + '">' + scenesConfig[sceneId].title + '</option>'
                    ).join('');

                    routeStartSelect.innerHTML = options;
                    routeTargetSelect.innerHTML = options;
                    // Scene saat ini belum tentu punya posisi di minimap; jika
                    // tidak ada, fallback ke titik awal bawaan agar select valid.
                    routeStartSelect.value = minimapPositions[routeStartScene] ? routeStartScene : firstScene;
                };

                const clearRoute = function (keepPanel) {
                    activeRoute = null;
                    routeSvg.innerHTML = '';
                    minimapCanvas.querySelectorAll('.schoolmap-route-pin').forEach((pin) => pin.remove());
                    routeResult.hidden = true;
                    routeSteps.innerHTML = '';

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
                 */
                const drawRouteOnMinimap = function (path) {
                    const points = path
                        .map((sceneId) => minimapPositions[sceneId])
                        .filter(Array.isArray)
                        .map((position) => position[1] + ',' + position[0]);

                    routeSvg.innerHTML = '';
                    minimapCanvas.querySelectorAll('.schoolmap-route-pin').forEach((pin) => pin.remove());

                    if (points.length < 2) {
                        return;
                    }

                    const origin = minimapPositions[path[0]];
                    const destination = minimapPositions[path[path.length - 1]];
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
                    makePin(origin, false);
                    makePin(destination, true);
                };

                const showRoute = function () {
                    const startId = routeStartSelect.value;
                    const targetId = routeTargetSelect.value;

                    if (! startId || ! targetId) {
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
                    routeSummary.textContent = 'Rute: ' + scenesConfig[startId].title + ' \u2192 ' +
                        scenesConfig[targetId].title + ' (' + (path.length - 1) + ' langkah)';
                    routeSteps.innerHTML = path.map((sceneId, index) => {
                        const isLast = index === path.length - 1;
                        const label = isLast ? 'Sampai di tujuan' : 'Menuju';

                        return '<li class="schoolmap-route-step" data-route-scene="' + sceneId + '">' +
                            '<span class="schoolmap-route-step-index">' + (index + 1) + '</span>' +
                            '<p><strong>' + (isLast ? '' : label + ' ') + scenesConfig[sceneId].title + '</strong>' +
                            (isLast ? '' : '<small>lewat hotspot ke ' + scenesConfig[sceneId].title + '</small>') +
                            '</p></li>';
                    }).join('');

                    drawRouteOnMinimap(path);

                    if (selectedFloor === '2') {
                        selectFloor('1');
                    }

                    if (minimap.classList.contains('is-expanded')) {
                        fitWholeMap();
                    } else if (isFollowingUser && minimapPositions[targetId]) {
                        minimapFocus = [minimapPositions[targetId][1], minimapPositions[targetId][0]];
                        drawMinimap();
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

                const teleportToRouteStart = function () {
                    if (! activeRoute || ! activeRoute.length) {
                        return;
                    }

                    const startId = activeRoute[0];
                    const target = scenesConfig[startId];

                    sceneHistory.length = 0;
                    currentSceneId = startId;
                    viewer.loadScene(startId, target.pitch, target.yaw, viewer.getHfov());
                    renderMinimap(startId);
                    renderBackButton();
                    syncRouteStep(startId);
                };

                routeOpenButton.addEventListener('click', function () {
                    const willShow = routePanel.hidden;

                    if (willShow) {
                        fillRouteSelects();
                        routePanel.hidden = false;
                        routeNote.hidden = activeRoute !== null;
                        routeOpenButton.setAttribute('aria-pressed', 'true');
                        routeOpenButton.setAttribute('aria-expanded', 'true');
                    } else {
                        routePanel.hidden = true;
                        routeOpenButton.setAttribute('aria-pressed', 'false');
                        routeOpenButton.setAttribute('aria-expanded', 'false');
                    }
                });

                document.getElementById('schoolmap-route-close').addEventListener('click', function () {
                    routePanel.hidden = true;
                    routeOpenButton.setAttribute('aria-pressed', 'false');
                    routeOpenButton.setAttribute('aria-expanded', 'false');
                });

                document.getElementById('schoolmap-route-go').addEventListener('click', showRoute);
                document.getElementById('schoolmap-route-clear').addEventListener('click', function () {
                    clearRoute(true);
                    fillRouteSelects();
                });
                document.getElementById('schoolmap-route-teleport').addEventListener('click', teleportToRouteStart);

                const updateRouteHint = function () {
                    const startId = routeStartSelect.value;
                    const targetId = routeTargetSelect.value;

                    if (startId === targetId) {
                        routeStartHint.textContent = 'Titik awal dan tujuan sama — pilih tujuan yang berbeda.';

                        return;
                    }

                    const path = findRoute(startId, targetId);

                    routeStartHint.textContent = path && path.length > 1
                        ? 'Perkiraan ' + (path.length - 1) + ' langkah lewat ' + (path.length - 2) + ' titik perantara.'
                        : '';
                };

                routeTargetSelect.addEventListener('change', updateRouteHint);
                routeStartSelect.addEventListener('change', updateRouteHint);

                // === Pemilih titik awal (starting point) ===
                const startpointWrap = document.getElementById('schoolmap-startpoint-wrap');
                const startpointToggle = document.getElementById('schoolmap-startpoint-toggle');
                const startpointMenu = document.getElementById('schoolmap-startpoint-menu');
                const startpointList = document.getElementById('schoolmap-startpoint-list');
                const startpointSearch = document.getElementById('schoolmap-startpoint-search-input');
                const startpointEmpty = document.getElementById('schoolmap-startpoint-empty');

                const renderStartpointMenu = function () {
                    const query = startpointSearch.value.trim().toLowerCase();
                    const scenes = getRoutableScenes().filter((sceneId) =>
                        ! query || scenesConfig[sceneId].title.toLowerCase().includes(query)
                    );

                    startpointList.innerHTML = scenes.map((sceneId) =>
                        '<button type="button" class="schoolmap-startpoint-item" role="option" ' +
                        'data-startpoint="' + sceneId + '" aria-current="' + (sceneId === routeStartScene) + '">' +
                        scenesConfig[sceneId].title + '</button>'
                    ).join('');

                    startpointEmpty.hidden = scenes.length > 0;
                };

                const closeStartpointMenu = function () {
                    startpointMenu.hidden = true;
                    startpointToggle.setAttribute('aria-expanded', 'false');
                };

                startpointToggle.addEventListener('click', function () {
                    const willShow = startpointMenu.hidden;

                    if (willShow) {
                        startpointSearch.value = '';
                        renderStartpointMenu();
                        startpointMenu.hidden = false;
                        startpointToggle.setAttribute('aria-expanded', 'true');
                        startpointSearch.focus();
                    } else {
                        closeStartpointMenu();
                    }
                });

                startpointSearch.addEventListener('input', renderStartpointMenu);

                startpointMenu.addEventListener('click', function (event) {
                    const item = event.target.closest('[data-startpoint]');

                    if (! item) {
                        return;
                    }

                    const sceneId = item.dataset.startpoint;
                    const target = scenesConfig[sceneId];

                    routeStartScene = sceneId;
                    currentSceneId = sceneId;
                    sceneHistory.length = 0;
                    viewer.loadScene(sceneId, target.pitch, target.yaw, viewer.getHfov());
                    renderMinimap(sceneId);
                    renderBackButton();
                    syncRouteStep(sceneId);
                    closeStartpointMenu();
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && ! startpointMenu.hidden) {
                        closeStartpointMenu();
                        event.stopImmediatePropagation();
                    }
                });

                document.addEventListener('click', function (event) {
                    if (! startpointMenu.hidden && ! startpointWrap.contains(event.target)) {
                        closeStartpointMenu();
                    }
                });

                const drawMinimap = function () {
                    if (! minimapImage.naturalWidth || ! minimapViewport.clientWidth || ! minimapViewport.clientHeight) {
                        return;
                    }

                    const viewportWidth = minimapViewport.clientWidth;
                    const viewportHeight = minimapViewport.clientHeight;
                    const fitScale = Math.min(viewportWidth / minimapImage.naturalWidth, viewportHeight / minimapImage.naturalHeight);
                    const mapWidth = minimapImage.naturalWidth * fitScale * minimapZoom;
                    const mapHeight = minimapImage.naturalHeight * fitScale * minimapZoom;
                    const focusX = minimapFocus[0] / 100;
                    const focusY = minimapFocus[1] / 100;
                    const centeredLeft = viewportWidth / 2 - focusX * mapWidth;
                    const centeredTop = viewportHeight / 2 - focusY * mapHeight;
                    const mapLeft = mapWidth > viewportWidth
                        ? clamp(centeredLeft, viewportWidth - mapWidth, 0)
                        : (viewportWidth - mapWidth) / 2;
                    const mapTop = mapHeight > viewportHeight
                        ? clamp(centeredTop, viewportHeight - mapHeight, 0)
                        : (viewportHeight - mapHeight) / 2;

                    minimapCanvas.style.width = mapWidth + 'px';
                    minimapCanvas.style.height = mapHeight + 'px';
                    minimapCanvas.style.left = mapLeft + 'px';
                    minimapCanvas.style.top = mapTop + 'px';
                };

                const setMinimapZoom = function (zoom) {
                    isFollowingUser = false;
                    minimapZoom = clamp(zoom, 1, 4);
                    drawMinimap();
                };

                const fitWholeMap = function () {
                    isFollowingUser = false;
                    minimapZoom = 1;
                    minimapFocus = [50, 50];
                    drawMinimap();
                };

                const followUser = function () {
                    if (selectedFloor === '2') {
                        isFollowingUser = false;
                        minimapZoom = 1;
                        minimapFocus = [50, 50];
                        drawMinimap();

                        return;
                    }

                    isFollowingUser = true;
                    minimapZoom = 1.8;
                    minimapFocus = [minimapPosition[1], minimapPosition[0]];
                    drawMinimap();
                };

                const selectFloor = function (floor) {
                    selectedFloor = floor;
                    const isFloorOne = floor === '1';

                    floorButtons.forEach((button) => {
                        button.setAttribute('aria-pressed', String(button.dataset.schoolmapFloor === floor));
                    });

                    // Rute hanya berlaku untuk denah lantai 1; sembunyikan saat
                    // pindah ke denah lantai 2 supaya koordinatnya tidak salah.
                    routeSvg.style.display = isFloorOne ? '' : 'none';
                    minimapCanvas.querySelectorAll('.schoolmap-route-pin').forEach((pin) => {
                        pin.style.display = isFloorOne ? '' : 'none';
                    });

                    minimapImage.src = isFloorOne ? minimapImage.dataset.floorOneSrc : minimapImage.dataset.floorTwoSrc;
                    minimapMarker.style.display = isFloorOne ? '' : 'none';
                    floorNotice.style.display = isFloorOne ? 'none' : 'block';
                    minimapViewport.style.aspectRatio = isFloorOne ? '1086 / 1600' : '520 / 780';
                    minimapViewport.setAttribute(
                        'aria-label',
                        isFloorOne ? 'Peta lantai 1, terpusat pada posisi pengguna' : 'Denah lantai 2'
                    );
                    minimapCaption.textContent = isFloorOne
                        ? (scenesConfig[currentSceneId]?.title || 'Lantai 1')
                        : 'Denah Lantai 2';

                    if (isFloorOne) {
                        followUser();
                    } else {
                        isFollowingUser = false;
                        minimapZoom = 1;
                        minimapFocus = [50, 50];
                        requestAnimationFrame(drawMinimap);
                    }
                };

                floorButtons.forEach((button) => {
                    button.addEventListener('click', function () {
                        selectFloor(button.dataset.schoolmapFloor);
                    });
                });

                document.getElementById('schoolmap-minimap-zoom-in').addEventListener('click', function () {
                    setMinimapZoom(minimapZoom + 0.25);
                });

                document.getElementById('schoolmap-minimap-zoom-out').addEventListener('click', function () {
                    setMinimapZoom(minimapZoom - 0.25);
                });

                document.getElementById('schoolmap-minimap-fit').addEventListener('click', fitWholeMap);
                document.getElementById('schoolmap-minimap-follow').addEventListener('click', followUser);

                expandMinimapButton.addEventListener('click', function () {
                    const isExpanded = minimap.classList.toggle('is-expanded');

                    expandMinimapButton.setAttribute('aria-expanded', String(isExpanded));
                    expandMinimapButton.setAttribute('aria-label', isExpanded ? 'Kecilkan minimap' : 'Perluas minimap');
                    expandMinimapButton.querySelector('[data-minimap-icon="expand"]').hidden = isExpanded;
                    expandMinimapButton.querySelector('[data-minimap-icon="close"]').hidden = !isExpanded;
                    minimapBackdrop.style.display = isExpanded ? 'block' : 'none';

                    if (isExpanded) {
                        fitWholeMap();
                    } else {
                        followUser();
                    }

                    requestAnimationFrame(drawMinimap);
                });

                minimapBackdrop.addEventListener('click', function () {
                    expandMinimapButton.click();
                });

                document.addEventListener('keydown', function (event) {
                    if (event.key === 'Escape' && minimap.classList.contains('is-expanded')) {
                        expandMinimapButton.click();
                    }
                });

                minimapImage.addEventListener('load', drawMinimap);
                window.addEventListener('resize', drawMinimap);

                const renderMinimap = function (sceneId) {
                    const position = minimapPositions[sceneId];

                    if (position && minimapMarker) {
                        minimapPosition = position;
                        minimapMarker.style.top = position[0] + '%';
                        minimapMarker.style.left = position[1] + '%';

                        if (isFollowingUser) {
                            minimapFocus = [position[1], position[0]];
                        }

                        drawMinimap();
                    }

                    if (selectedFloor === '1' && minimapCaption && scenesConfig[sceneId]) {
                        minimapCaption.textContent = scenesConfig[sceneId].title;
                    }
                };

                const backButton = document.getElementById('schoolmap-back');
                const backTitle = document.getElementById('schoolmap-back-title');

                const renderBackButton = function () {
                    if (! backButton) {
                        return;
                    }

                    const previousSceneId = sceneHistory[sceneHistory.length - 1];

                    if (! previousSceneId) {
                        backButton.style.display = 'none';

                        return;
                    }

                    backTitle.textContent = scenesConfig[previousSceneId].title;
                    backButton.style.display = 'flex';
                };

                viewer.on('load', function () {
                    renderBackButton();
                    renderMinimap(currentSceneId);
                    syncRouteStep(currentSceneId);
                    routeStartScene = currentSceneId;
                    onIdle(function () {
                        queueNeighbourScenes(currentSceneId);
                    });
                });

                viewer.on('scenechange', function (sceneId) {
                    if (sceneId !== currentSceneId) {
                        sceneHistory.push(currentSceneId);
                        currentSceneId = sceneId;
                    }

                    renderBackButton();
                    renderMinimap(sceneId);
                    syncRouteStep(sceneId);
                    routeStartScene = sceneId;
                    onIdle(function () {
                        queueNeighbourScenes(sceneId);
                    });
                });

                if (backButton) {
                    backButton.addEventListener('click', function () {
                        const previousSceneId = sceneHistory.pop();

                        if (! previousSceneId) {
                            return;
                        }

                        currentSceneId = previousSceneId;
                        renderMinimap(previousSceneId);

                        // Pannellum memakai `undefined` sebagai penanda "tidak diubah",
                        // jadi pitch dan yaw harus selalu dikirim lengkap agar kamera
                        // tidak kehilangan sudut pandang.
                        const target = scenesConfig[previousSceneId];

                        viewer.loadScene(previousSceneId, target.pitch, target.yaw, viewer.getHfov());
                        renderBackButton();
                        syncRouteStep(previousSceneId);
                        routeStartScene = previousSceneId;
                    });
                }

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

            const warning = document.getElementById('schoolmap-warning');
            if (warning) {
                const openWarning = () => {
                    warning.style.display = 'flex';
                };

                const closeWarning = () => {
                    warning.style.display = 'none';
                };

                openWarning();

                warning.querySelectorAll('[data-warning-dismiss]').forEach((el) => {
                    el.addEventListener('click', closeWarning);
                });

                document.addEventListener('keydown', (e) => {
                    if (e.key === 'Escape') {
                        closeWarning();
                    }
                });
            }

            // Minimap (z-55) berada di atas panel asisten (z-50), jadi saat
            // percakapan dibuka minimap disembunyikan agar tidak menutupi panel.
            const assistantPanel = document.getElementById('assistant-panel');
            const minimapAside = document.getElementById('schoolmap-minimap');
            if (assistantPanel && minimapAside) {
                const syncMinimap = () => {
                    minimapAside.style.display = assistantPanel.hidden ? '' : 'none';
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
