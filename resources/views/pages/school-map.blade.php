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

        /* Modern Pulsing Hotspot Marker */
        .tour-hotspot {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(0, 144, 224, 0.85);
            border: 2px solid #ffffff;
            box-shadow: 0 0 15px rgba(0, 144, 224, 0.9), 0 0 0 4px rgba(255, 255, 255, 0.4);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), background-color 0.2s;
            animation: pulse-ring 2s infinite;
        }

        .tour-hotspot:hover {
            transform: scale(1.22);
            background: #0077b6;
            box-shadow: 0 0 25px rgba(0, 144, 224, 1), 0 0 0 6px rgba(255, 255, 255, 0.7);
        }

        .tour-hotspot-info {
            background: rgba(224, 168, 0, 0.9);
            box-shadow: 0 0 15px rgba(224, 168, 0, 0.9), 0 0 0 4px rgba(255, 255, 255, 0.4);
        }

        .tour-hotspot-info:hover {
            background: #c59100;
        }

        @keyframes pulse-ring {
            0% {
                box-shadow: 0 0 0 0 rgba(0, 144, 224, 0.7), 0 0 12px rgba(0, 144, 224, 0.8);
            }
            70% {
                box-shadow: 0 0 0 12px rgba(0, 144, 224, 0), 0 0 20px rgba(0, 144, 224, 0.5);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(0, 144, 224, 0), 0 0 12px rgba(0, 144, 224, 0.8);
            }
        }

        /* Tooltip text styling */
        .pnlm-tooltip span {
            background: rgba(15, 23, 42, 0.9) !important;
            color: #f8fafc !important;
            border-radius: 8px !important;
            padding: 6px 12px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
            border: 1px solid rgba(255, 255, 255, 0.15) !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3) !important;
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
                        Tur 360° School Map ini masih dalam tahap pengembangan. Sebagian ruangan masih memakai
                        foto uji coba dan titik hotspot belum final, jadi tampilan bisa berubah sewaktu-waktu.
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
            const scenesConfig = {
                lab18: {
                    title: 'Laboratorium 18 (Lab RPL / Komputer)',
                    image: "{{ asset('panoramas/Lab18.jpg') }}",
                    pitch: -2,
                    yaw: 10,
                    hotSpots: [
                        {
                            pitch: -4.0,
                            yaw: -170.0,
                            type: "scene",
                            text: "Pintu Keluar menuju Koridor & Lobby",
                            sceneId: "lobby",
                            cssClass: "tour-hotspot"
                        },
                        {
                            pitch: 2.0,
                            yaw: -35.0,
                            type: "info",
                            text: "Workstation & Fasilitas Komputer Siswa Lab 18",
                            cssClass: "tour-hotspot tour-hotspot-info"
                        },
                        {
                            pitch: 5.0,
                            yaw: 40.0,
                            type: "info",
                            text: "Papan Interaktif & Area Instruksi Guru",
                            cssClass: "tour-hotspot tour-hotspot-info"
                        }
                    ]
                },
                lobby: {
                    title: 'Lobby Utama & Gedung Utama',
                    image: "{{ asset('panoramas/sample-lobby.jpg') }}",
                    pitch: -3,
                    yaw: 110,
                    hotSpots: [
                        {
                            pitch: -2.1,
                            yaw: 132.9,
                            type: "scene",
                            text: "Masuk ke Laboratorium 18 (RPL)",
                            sceneId: "lab18",
                            cssClass: "tour-hotspot"
                        },
                        {
                            pitch: -1.0,
                            yaw: 45.0,
                            type: "scene",
                            text: "Pergi ke Area Terbuka / Lapangan",
                            sceneId: "field",
                            cssClass: "tour-hotspot"
                        },
                        {
                            pitch: 5.5,
                            yaw: 90.2,
                            type: "info",
                            text: "Pusat Informasi & Pelayanan Administrasi Siswa",
                            cssClass: "tour-hotspot tour-hotspot-info"
                        }
                    ]
                },
                field: {
                    title: 'Area Terbuka / Lapangan Sekolah',
                    image: "{{ asset('panoramas/sample-field.jpg') }}",
                    pitch: 0,
                    yaw: 0,
                    hotSpots: [
                        {
                            pitch: -1.5,
                            yaw: -45.0,
                            type: "scene",
                            text: "Kembali ke Lobby Utama",
                            sceneId: "lobby",
                            cssClass: "tour-hotspot"
                        },
                        {
                            pitch: -1.0,
                            yaw: 15.0,
                            type: "scene",
                            text: "Masuk ke Lab 18",
                            sceneId: "lab18",
                            cssClass: "tour-hotspot"
                        }
                    ]
                }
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
                        pitch: item.pitch,
                        yaw: item.yaw,
                        hfov: 110,
                        autoLoad: true,
                        hotSpots: item.hotSpots
                    };
                }

                pannellum.viewer('panorama-viewer', {
                    default: {
                        firstScene: 'lab18',
                        sceneFadeDuration: 800,
                        autoLoad: true,
                        showControls: false,
                        compass: true,
                        northOffset: 0
                    },
                    scenes: scenes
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
