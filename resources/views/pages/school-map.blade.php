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

        /* Kompas Pannellum default di kanan bawah — bertabrakan dengan tombol
           asisten. Pindahkan ke kanan atas, turun sedikit agar tidak tertutup navbar. */
        #panorama-viewer .pnlm-compass {
            top: 4.75rem;
            right: 4px;
            bottom: auto;
        }

        @media (min-width: 64rem) {
            #panorama-viewer .pnlm-compass {
                top: 5.25rem;
            }
        }

        /* Hotspot ala Google Maps: panah navigasi rata lantai + titik info bulat. */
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

        .tour-hotspot--info {
            display: flex;
            width: 22px;
            height: 22px;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #1a73e8;
            border: 2px solid #ffffff;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35);
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            line-height: 1;
            transition: transform 0.15s ease;
        }

        .tour-hotspot--info::after {
            content: 'i';
        }

        .tour-hotspot--info:hover {
            transform: scale(1.15);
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
                        Tur 360° School Map ini masih dalam tahap pengembangan. Saat ini baru tersedia area
                        Gerbang, Depan Lobby, Lobby, dan Belakang Lobby; ruangan lain akan menyusul. Titik
                        hotspot masih bisa berubah sewaktu-waktu.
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
             * antar scene, titik bulat untuk hotspot informasi.
             */
            function createHotspotTooltip(hotSpotDiv, args) {
                if (args.variant === 'nav') {
                    const arrow = document.createElement('span');
                    const glyph = document.createElement('span');

                    arrow.className = 'tour-arrow';
                    glyph.className = 'tour-arrow__glyph';
                    glyph.innerHTML = navArrowSvg;
                    arrow.appendChild(glyph);
                    hotSpotDiv.dataset.navYaw = String(args.yaw);
                    hotSpotDiv.appendChild(arrow);
                }

                const chip = document.createElement('span');

                chip.className = 'tour-chip';
                chip.textContent = args.text;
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
                            text: "Menuju Depan Lobby",
                            sceneId: "depan-lobby",
                            targetYaw: 180,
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
                    northOffset: 185,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Menuju Gerbang",
                            sceneId: "gerbang",
                            targetYaw: 180,
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Masuk ke Lobby",
                            sceneId: "lobby",
                            targetYaw: 180,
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
                    northOffset: 176,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Keluar ke Depan Lobby",
                            sceneId: "depan-lobby",
                            targetYaw: 0,
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -25.0,
                            yaw: 180.0,
                            type: "scene",
                            text: "Menuju Belakang Lobby",
                            sceneId: "belakang-lobby",
                            targetYaw: 180,
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -5.0,
                            yaw: -50.0,
                            type: "info",
                            text: "Resepsionis & Pusat Informasi",
                            cssClass: "tour-hotspot tour-hotspot--info"
                        },
                        {
                            pitch: -2.0,
                            yaw: 82.0,
                            type: "info",
                            text: "Lemari Piala & Galeri Prestasi",
                            cssClass: "tour-hotspot tour-hotspot--info"
                        }
                    ]
                },
                'belakang-lobby': {
                    title: 'Belakang Lobby',
                    image: "{{ asset('panoramas/optimized/belakang-lobby.jpg') }}",
                    preview: "{{ asset('panoramas/preview/belakang-lobby.jpg') }}",
                    pitch: -2,
                    yaw: 0,
                    northOffset: 186,
                    hotSpots: [
                        {
                            pitch: -25.0,
                            yaw: 0.0,
                            type: "scene",
                            text: "Kembali ke Lobby",
                            sceneId: "lobby",
                            targetYaw: 0,
                            targetPitch: -2,
                            cssClass: "tour-hotspot tour-hotspot--nav"
                        },
                        {
                            pitch: -2.0,
                            yaw: 180.0,
                            type: "info",
                            text: "Teras & Taman Belakang",
                            cssClass: "tour-hotspot tour-hotspot--info"
                        }
                    ]
                }
            };

            const clamp = (value, min, max) => Math.max(min, Math.min(max, value));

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
                            createTooltipFunc: createHotspotTooltip,
                            createTooltipArgs: {
                                text: hotspot.text,
                                yaw: hotspot.yaw,
                                variant: hotspot.type === "scene" ? "nav" : "info"
                            }
                        }))
                    };
                }

                const container = document.getElementById('panorama-viewer');
                const viewer = pannellum.viewer(container, {
                    default: {
                        firstScene: 'gerbang',
                        sceneFadeDuration: 800,
                        autoLoad: true,
                        showControls: false,
                        mouseZoom: false,
                        compass: true,
                        northOffset: 0
                    },
                    scenes: scenes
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
        })();
    </script>
@endpush
