{{--
    Halaman Join Us — tata letak dari join-us.html (uji-coba).

    Dipindahkan apa adanya: seluruh kelas di sini di-scope oleh .join-us-page
    sehingga tidak menyentuh navbar, footer, maupun widget asisten.
    Lihat public/css/join-us.css dan public/js/join-us.js.

    CATATAN: blok main TIDAK ikut dipindah. Layout Laravel sudah membungkus
    konten halaman dengan elemen main sendiri; menambah satu lagi akan
    menghasilkan main bersarang dan merusak skip-link.

    Isi teks diambil dari $content (setting admin, lihat JoinUsSetting) dan
    $alur / $benefits / $faq / $organisasi dari controller, supaya bisa diubah
    lewat panel admin. Struktur kelas dan urutan elemen sengaja tidak diubah
    supaya tampilannya tetap sama dengan uji-coba.
--}}
<!-- HERO SECTION -->
<section class="join-hero">
    <img class="join-hero-bg" src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1600&q=70" alt="" aria-hidden="true" fetchpriority="high" decoding="async" width="1600" height="900">
    <div class="join-container">
        <div class="join-hero-copy">
            <span class="hero-badge"><i aria-hidden="true" class="fa-solid fa-bullhorn"></i> {{ $content['hero_badge'] }}</span>
            <h1 class="join-hero-title">{{ $content['hero_title'] }}</h1>
            <p class="join-hero-subtitle">
                {{ $content['hero_subtitle'] }}
            </p>
            <div class="join-hero-actions">
                <a href="{{ $content['hero_cta_primary_url'] }}" target="_blank" rel="noopener" class="join-btn join-btn-primary"><i aria-hidden="true" class="fa-solid fa-paper-plane"></i> {{ $content['hero_cta_primary_label'] }}</a>
                <a href="{{ $content['hero_cta_secondary_url'] }}" class="join-btn join-btn-outline"><i aria-hidden="true" class="fa-solid fa-layer-group"></i> {{ $content['hero_cta_secondary_label'] }}</a>
            </div>
            <a href="#join-alur" class="join-hero-link">Lihat alur pendaftaran <i aria-hidden="true" class="fa-solid fa-arrow-down"></i></a>
        </div>

        <ul class="join-stats-rail">
            @foreach ($stats as $stat)
                <li class="stat-item">
                    <span class="stat-number">{{ $stat['value'] }}</span>
                    <span class="stat-label">{{ $stat['label'] }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<!-- SECTION: ALUR PENDAFTARAN -->
<section class="join-section join-bg-light" id="join-alur">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-route"></i> {{ $content['alur_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['alur_title'] }}</h2>
            <p class="section-sub-title">{{ $content['alur_subtitle'] }}</p>
        </div>

        <ol class="alur-grid">
            @foreach ($alur as $index => $step)
                <li class="alur-step">
                    <span class="alur-number">{{ $index + 1 }}</span>
                    <h3>{{ $step['title'] }}</h3>
                    <p>{{ $step['desc'] }}</p>
                </li>
            @endforeach
        </ol>

        <p class="alur-note"><i aria-hidden="true" class="fa-solid fa-circle-info"></i> Jadwal dan ketentuan resmi SPMB DIY berubah setiap tahun. Selalu cek jadwal terbaru di portal spmb.jogjaprov.go.id sebelum melakukan setiap langkah.</p>
    </div>
</section>

<!-- SECTION B: BENEFIT SISWA -->
<section class="join-section" id="join-benefits">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-star"></i> {{ $content['benefits_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['benefits_title'] }}</h2>
            <p class="section-sub-title">{{ $content['benefits_subtitle'] }}</p>
        </div>

        <div class="benefits-grid">
            @foreach ($benefits as $benefit)
                <article class="benefit-card">
                    <div class="benefit-icon-wrapper">
                        <i aria-hidden="true" class="fa-solid fa-{{ $benefit['icon'] }}"></i>
                    </div>
                    <h3>{{ $benefit['title'] }}</h3>
                    <p>{{ $benefit['desc'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION C: JURUSAN YANG TERSEDIA & GURU PENGARAH -->
<section class="join-section join-bg-light" id="join-jurusan">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-shapes"></i> {{ $content['programs_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['programs_title'] }}</h2>
            <p class="section-sub-title">{{ $content['programs_subtitle'] }}</p>
        </div>

        <div class="jurusan-list">

            <!-- 1. RPL -->
            <article class="jurusan-detail-card" id="jurusan-rpl">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-code"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">RPL</div>
                        <h3>Rekayasa Perangkat Lunak</h3>
                        <p class="jurusan-short-desc">Fokus pada pembuatan software, aplikasi web, mobile app, UI/UX design, dan basis data modern.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Pemrograman Web (HTML, CSS, JavaScript, Framework React/Laravel)</li>
                            <li> Pemrograman Aplikasi Mobile (Android / Flutter)</li>
                            <li> Desain Antarmuka & Pengalaman Pengguna (UI/UX)</li>
                            <li> Pengelolaan Basis Data (MySQL, PostgreSQL, Firebase)</li>
                            <li> Object Oriented Programming & Algoritma Lanjut</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Full-Stack Web Developer</span>
                            <span class="career-tag">Mobile App Developer</span>
                            <span class="career-tag">UI/UX Designer</span>
                            <span class="career-tag">Software QA Tester</span>
                            <span class="career-tag">Database Administrator</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar RPL</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-rpl-bio-1">
                                    <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Drs. Eko Prasetyo, M.Kom</p>
                                <div class="teacher-card-detail" id="jurusan-rpl-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Ketua Program Keahlian</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> web architecture, software engineering, cloud systems.</p>
                                        <p class="teacher-bio">12+ tahun mengajar. Membimbing siswa juara LKS IT Software Solution.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-rpl-bio-2">
                                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Rina Kusumawati, S.Kom., M.T.</p>
                                <div class="teacher-card-detail" id="jurusan-rpl-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> pemrograman mobile, Flutter, Android native.</p>
                                        <p class="teacher-bio">Mendampingi proyek aplikasi mobile dan tugas akhir berbasis kebutuhan industri.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-rpl-bio-3">
                                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Yoga Pratama, S.Kom.</p>
                                <div class="teacher-card-detail" id="jurusan-rpl-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Coding Club</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> frontend development, React, UI implementation.</p>
                                        <p class="teacher-bio">Mendampingi siswa di kompetisi web design dan proyek open source sekolah.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 2. TKJ -->
            <article class="jurusan-detail-card" id="jurusan-tkj">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-network-wired"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">TKJ</div>
                        <h3>Teknik Komputer & Jaringan</h3>
                        <p class="jurusan-short-desc">Pendalaman arsitektur jaringan komputer, keamanan siber, administrator server, dan teknologi Fiber Optic.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Administrasi Infrastruktur Jaringan (MikroTik & Cisco)</li>
                            <li> Pengoperasian & Keamanan Server Linux/Windows</li>
                            <li> Instalasi & Splicing Jaringan Fiber Optic</li>
                            <li> Fundamentals Cyber Security & Ethical Hacking</li>
                            <li> Cloud Computing & Internet of Things (IoT)</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Network Engineer</span>
                            <span class="career-tag">System Administrator</span>
                            <span class="career-tag">Cyber Security Specialist</span>
                            <span class="career-tag">Fiber Optic Technician</span>
                            <span class="career-tag">IT Support Specialist</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar TKJ</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-tkj-bio-1">
                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Rahmad Hidayat, S.ST., M.T.</p>
                                <div class="teacher-card-detail" id="jurusan-tkj-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Koordinator Lab Jaringan</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> jaringan Cisco, MikroTik MTCNA, keamanan server.</p>
                                        <p class="teacher-bio">Praktisi jaringan tersertifikasi internasional. Fokus pada infrastruktur jaringan modern.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-tkj-bio-2">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Slamet Riyadi, S.Kom., M.Kom.</p>
                                <div class="teacher-card-detail" id="jurusan-tkj-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> fiber optic, routing MikroTik, routing Cisco.</p>
                                        <p class="teacher-bio">Instruktur instalasi jaringan. Pembimbing siswa di uji kompetensi keahlian.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-tkj-bio-3">
                                    <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Dwi Lestari, S.T.</p>
                                <div class="teacher-card-detail" id="jurusan-tkj-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Laboratorium</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> keamanan siber, server Linux, administrasi jaringan.</p>
                                        <p class="teacher-bio">Mengelola laboratorium jaringan sekolah. Melatih simulasi pengujian keamanan dasar.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 3. LPS -->
            <article class="jurusan-detail-card" id="jurusan-lps">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-coins"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">LPS</div>
                        <h3>Layanan Perbankan Syariah</h3>
                        <p class="jurusan-short-desc">Menguasai transaksi keuangan syariah, operasional teller & customer service bank syariah, serta manajemen microfinance.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Akad dan Pengelolaan Keuangan Syariah (Mudharabah, Musyarakah, dll)</li>
                            <li> Simulasi Operasional Bank & Praktik Mini Bank</li>
                            <li> Pelayanan Nasabah (Customer Service & Frontliner)</li>
                            <li> Akuntansi & Penyusunan Laporan Keuangan Lembaga Syariah</li>
                            <li> Manajemen BMT & Lembaga Keuangan Mikro Syariah</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Teller Bank Syariah</span>
                            <span class="career-tag">Customer Service Bank</span>
                            <span class="career-tag">Staff Akuntansi Syariah</span>
                            <span class="career-tag">Financial Advisor</span>
                            <span class="career-tag">Pengelola BMT & Koperasi</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar LPS</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-lps-bio-1">
                                    <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Hj. Siti Nurjanah, S.E., M.Si.</p>
                                <div class="teacher-card-detail" id="jurusan-lps-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Mini Bank Syariah</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> keuangan syariah, microbanking, relasi nasabah.</p>
                                        <p class="teacher-bio">Pakar transaksi keuangan syariah. Mendampingi laboratorium perbankan sekolah.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-lps-bio-2">
                                    <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Ahmad Fauzi, S.E.</p>
                                <div class="teacher-card-detail" id="jurusan-lps-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> akuntansi perbankan, analisis kredit, operasional teller.</p>
                                        <p class="teacher-bio">Membimbing simulasi transaksi perbankan dan pelayanan nasabah di mini bank.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-lps-bio-3">
                                    <img src="https://images.unsplash.com/photo-1552058544-f2b08422138a?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Ratna Puspita, S.E., M.M.</p>
                                <div class="teacher-card-detail" id="jurusan-lps-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing PKL</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> manajemen keuangan, pasar modal, asuransi syariah.</p>
                                        <p class="teacher-bio">Menjembatani siswa dengan industri perbankan dan lembaga keuangan mitra.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 4. BD -->
            <article class="jurusan-detail-card" id="jurusan-bd">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-chart-line"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">BD</div>
                        <h3>Bisnis Digital</h3>
                        <p class="jurusan-short-desc">Mengembangkan strategi pemasaran online, pengelolaan marketplace, social media marketing, dan bisnis e-commerce.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Digital Marketing & Social Media Management (Instagram, TikTok, Meta Ads)</li>
                            <li> Search Engine Optimization (SEO) & Copywriting</li>
                            <li> Operasional Marketplace & E-Commerce Store Management</li>
                            <li> Digital Content Creation & Live Streaming Commerce</li>
                            <li> Analisis Data Penjualan & Digital Advertising</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Digital Marketer</span>
                            <span class="career-tag">Social Media Specialist</span>
                            <span class="career-tag">E-Commerce Specialist</span>
                            <span class="career-tag">SEO Content Creator</span>
                            <span class="career-tag">Digital Entrepreneur</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar Bisnis Digital</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-bd-bio-1">
                                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Andi Wijaya, S.Pd., M.M.</p>
                                <div class="teacher-card-detail" id="jurusan-bd-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Ketua Konsentrasi</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> operasional e-commerce, performance marketing, SEO.</p>
                                        <p class="teacher-bio">Praktisi digital marketing. Mendampingi siswa membangun toko online dan startup.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-bd-bio-2">
                                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Nadia Safira, S.E., M.B.A.</p>
                                <div class="teacher-card-detail" id="jurusan-bd-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> digital marketing, e-commerce, business analytics.</p>
                                        <p class="teacher-bio">Mendampingi siswa mengelola toko online sekolah dan strategi pemasaran digital.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-bd-bio-3">
                                    <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Rizky Ramadhan, S.Kom.</p>
                                <div class="teacher-card-detail" id="jurusan-bd-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Startup</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> social media marketing, copywriting, SEO.</p>
                                        <p class="teacher-bio">Melatih siswa membangun brand digital dan mengikuti kompetisi rencana bisnis.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 5. BR -->
            <article class="jurusan-detail-card" id="jurusan-br">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-store"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">BR</div>
                        <h3>Bisnis Ritel</h3>
                        <p class="jurusan-short-desc">Pengelolaan manajemen toko ritel modern, penataan produk (visual merchandising), serta pelayanan kasir POS modern.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Management Ritel Modern & Supply Chain Management</li>
                            <li> Visual Merchandising (Penataan Display Produk)</li>
                            <li> Pengoperasian Mesin Kasir & Point of Sale (POS) System</li>
                            <li> Pengelolaan Stok Barang (Inventory Control)</li>
                            <li> Service Excellence & Manajemen Kepuasan Pelanggan</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Store Manager / Supervisor</span>
                            <span class="career-tag">Visual Merchandiser</span>
                            <span class="career-tag">Inventory Control Staff</span>
                            <span class="career-tag">Head Cashier Modern Store</span>
                            <span class="career-tag">Wirausahawan Ritel</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar Bisnis Ritel</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-br-bio-1">
                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Budi Santoso, S.E.</p>
                                <div class="teacher-card-detail" id="jurusan-br-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pengelola Business Center</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> manajemen ritel, kontrol inventaris, sistem POS.</p>
                                        <p class="teacher-bio">Praktisi manajemen ritel modern. Membimbing siswa mengelola mini-market sekolah.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-br-bio-2">
                                    <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Sari Wulandari, S.Pd.</p>
                                <div class="teacher-card-detail" id="jurusan-br-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> manajemen ritel, visual merchandising, pelayanan konsumen.</p>
                                        <p class="teacher-bio">Mengelola business center sekolah. Melatih siswa praktik pelayanan konsumen.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-br-bio-3">
                                    <img src="https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Hendra Gunawan, S.E.</p>
                                <div class="teacher-card-detail" id="jurusan-br-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Praktik</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> supply chain, manajemen stok, kasir digital.</p>
                                        <p class="teacher-bio">Membimbing pengelolaan stok, penataan produk, dan transaksi ritel modern.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 6. AK / AKL -->
            <article class="jurusan-detail-card" id="jurusan-ak">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1554224154-26032ffc0d07?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-calculator"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">AKL</div>
                        <h3>Akuntansi & Keuangan Lembaga</h3>
                        <p class="jurusan-short-desc">Penyusunan laporan keuangan akurat, sistem perpajakan, komputer akuntansi (MYOB/Accurate), serta analisis audit.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Siklus Akuntansi Perusahaan Jasa, Dagang & Manufaktur</li>
                            <li> Pengoperasian Software Komputer Akuntansi (MYOB / Accurate)</li>
                            <li> Administrasi Perpajakan Indonesia (PPh, PPN, e-SPT)</li>
                            <li> Akuntansi Keuangan Pemerintah & Lembaga Nirlaba</li>
                            <li> Audit Keuangan Dasar & Analisis Laporan Keuangan</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Junior Accountant</span>
                            <span class="career-tag">Tax Officer / Admin Pajak</span>
                            <span class="career-tag">Financial Auditor Assistant</span>
                            <span class="career-tag">Payroll & Staff Ledger</span>
                            <span class="career-tag">Analisis Keuangan Publik</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar Akuntansi (AKL)</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-ak-bio-1">
                                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Dra. Endang Sri Wahyuni, M.Pd.</p>
                                <div class="teacher-card-detail" id="jurusan-ak-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Asesor Kompetensi LSP</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> akuntansi keuangan, administrasi pajak, MYOB.</p>
                                        <p class="teacher-bio">Asesor LSP Akuntansi Nasional. Telah meluluskan ribuan akuntan muda.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-ak-bio-2">
                                    <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Bambang Riyanto, S.Pd., M.Ak.</p>
                                <div class="teacher-card-detail" id="jurusan-ak-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> akuntansi keuangan, perpajakan, aplikasi Accurate.</p>
                                        <p class="teacher-bio">Menyiapkan siswa menghadapi sertifikasi akuntansi dan praktik pembukuan.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-ak-bio-3">
                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Fitri Handayani, S.E.</p>
                                <div class="teacher-card-detail" id="jurusan-ak-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing LSP</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> auditing, akuntansi biaya, laporan keuangan.</p>
                                        <p class="teacher-bio">Mendampingi siswa menyusun laporan keuangan dan asesmen kompetensi BNSP.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 7. DKV -->
            <article class="jurusan-detail-card" id="jurusan-dkv">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1561070791-2526d30994b5?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-pen-nib"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">DKV</div>
                        <h3>Desain Komunikasi Visual</h3>
                        <p class="jurusan-short-desc">Eksplorasi kreativitas melalui desain grafis, ilustrasi digital, videografi, perancangan brand identity, dan animasi.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Desain Grafis & Typography (Photoshop, Illustrator, CorelDRAW)</li>
                            <li> Ilustrasi Digital & Character Design</li>
                            <li> Fotografi Studio & Videografi Komersial</li>
                            <li> Branding, Logo Design & Visual Identity Systems</li>
                            <li> Motion Graphic & Animasi 2D/3D Basic</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Graphic Designer</span>
                            <span class="career-tag">Digital Illustrator</span>
                            <span class="career-tag">Video Editor & Videographer</span>
                            <span class="career-tag">Brand Identity Specialist</span>
                            <span class="career-tag">Creative Content Creator</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar DKV</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-dkv-bio-1">
                                    <img src="https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Farhan Kurniawan, S.Sn., M.Ds.</p>
                                <div class="teacher-card-detail" id="jurusan-dkv-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Kepala Studio Kreatif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> desain grafis, motion graphics, visual branding.</p>
                                        <p class="teacher-bio">Desainer dan videografer profesional. Pembimbing lomba LKS Design.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-dkv-bio-2">
                                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Arif Maulana, S.Ds.</p>
                                <div class="teacher-card-detail" id="jurusan-dkv-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> desain grafis, Adobe Creative Suite, tipografi.</p>
                                        <p class="teacher-bio">Membimbing karya visual sekolah dan lomba desain poster tingkat provinsi.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-dkv-bio-3">
                                    <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Maya Anggraini, S.Sn.</p>
                                <div class="teacher-card-detail" id="jurusan-dkv-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Studio Kreatif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> fotografi, videografi, motion graphics.</p>
                                        <p class="teacher-bio">Mengelola studio kreatif sekolah. Melatih produksi konten visual media sosial.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

            <!-- 8. MP -->
            <article class="jurusan-detail-card" id="jurusan-mp">
                <img class="jurusan-card-img" src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=800&q=70" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                <div class="jurusan-card-header">
                    <div class="jurusan-badge-icon">
                        <i aria-hidden="true" class="fa-solid fa-file-signature"></i>
                    </div>
                    <div class="jurusan-header-info">
                        <div class="jurusan-tag-code">MP</div>
                        <h3>Manajemen Perkantoran</h3>
                        <p class="jurusan-short-desc">Pengelolaan tata kelola administrasi perkantoran modern, kearsipan digital (E-Filing), public relations, dan layanan bisnis.</p>
                    </div>
                </div>
                <div class="jurusan-card-body">
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> Garis Besar Yang Dipelajari:</p>
                        <ul class="jurusan-check-list">
                            <li> Otomatisasi Tata Kelola Perkantoran & Kearsipan Digital (E-Filing System)</li>
                            <li> Administrasi Keuangan Perkantoran & Pengelolaan Agenda Rapat/Dinas</li>
                            <li> Komunikasi Bisnis, Public Relations & Service Excellence Front Office</li>
                            <li> Pengoperasian Aplikasi Office Modern (Microsoft 365, Google Workspace, Typist 10 Jari)</li>
                            <li> Manajemen Logistik Perkantoran & Protokoler Kepresidensial/Instansi</li>
                        </ul>
                    </div>
                    <div class="jurusan-info-block">
                        <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Prospek Profesi & Karir:</p>
                        <div class="career-tags">
                            <span class="career-tag">Administrative Assistant</span>
                            <span class="career-tag">Executive Secretary / Sekretaris Direksi</span>
                            <span class="career-tag">Public Relations Officer</span>
                            <span class="career-tag">Front Office & Guest Relations</span>
                            <span class="career-tag">E-Filing & Records Specialist</span>
                        </div>
                    </div>
                </div>
                <div class="jurusan-teacher-box">
                    <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> Guru Pengajar MP</div>

                    <div class="teacher-deck" data-teacher-deck>
                        <div class="teacher-deck-stage">
                            <article class="teacher-card" data-pos="0">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-mp-bio-1">
                                    <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Drs. Hj. Nurul Hidayah, M.Pd.</p>
                                <div class="teacher-card-detail" id="jurusan-mp-bio-1">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Ketua Program Keahlian</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> office automation, kearsipan digital, public relations.</p>
                                        <p class="teacher-bio">Asesor kompetensi perkantoran nasional. Membimbing juara LKS Office Administration.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="1">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-mp-bio-2">
                                    <img src="https://images.unsplash.com/photo-1531427186611-ecfd6d936c79?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Lilis Suryani, S.Pd., M.M.</p>
                                <div class="teacher-card-detail" id="jurusan-mp-bio-2">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Guru Produktif</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> kearsipan digital, korespondensi, manajemen agenda.</p>
                                        <p class="teacher-bio">Melatih administrasi perkantoran modern dan otomatisasi tata kelola dokumen.</p>
                                    </div>
                                </div>
                            </article>
                            <article class="teacher-card" data-pos="2">
                                <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-mp-bio-3">
                                    <img src="https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&w=300&q=80" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                </button>
                                <p class="teacher-name">Taufik Hidayat, S.Kom.</p>
                                <div class="teacher-card-detail" id="jurusan-mp-bio-3">
                                    <div class="teacher-card-detail-inner">
                                        <span class="teacher-role">Pembimbing Otomatisasi</span>
                                        <p class="teacher-expertise"><strong>Keahlian:</strong> Microsoft Office, aplikasi perkantoran, pengolahan data.</p>
                                        <p class="teacher-bio">Mendampingi praktik pengelolaan data dan administrasi berbasis teknologi.</p>
                                    </div>
                                </div>
                            </article>
                        </div>
                        <div class="teacher-deck-controls">
                            <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                            <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                        </div>
                    </div>
                </div>
            </article>

        </div>
    </div>
</section>

<!-- SECTION D: GURU NORMADA & FITUR FILTER -->
<section class="join-section join-bg-light" id="normada-section">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-user-graduate"></i> {{ $content['teachers_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['teachers_title'] }}</h2>
            <p class="section-sub-title">{{ $content['teachers_subtitle'] }}</p>
        </div>

        <!-- FILTER & SEARCH BAR -->
        <div class="normada-filter-wrapper">
            <div class="normada-search-box">
                <i aria-hidden="true" class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" id="normada-search-input" placeholder="{{ $content['teachers_search_placeholder'] }}" autocomplete="off" aria-label="Cari guru berdasarkan nama, mata pelajaran, atau gelar">
                <button type="button" id="normada-search-clear" class="clear-btn is-hidden" aria-label="Hapus kata kunci pencarian"><i aria-hidden="true" class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="normada-chips-container" id="normada-chips">
                <button type="button" aria-pressed="true" class="filter-chip active" data-subject="all">
                    <i aria-hidden="true" class="fa-solid fa-border-all"></i> Semua Guru
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="Bahasa Indonesia">
                    <i aria-hidden="true" class="fa-solid fa-book"></i> Bahasa Indonesia
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="Bahasa Jawa">
                    <i aria-hidden="true" class="fa-solid fa-scroll"></i> Bahasa Jawa
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="Bahasa Inggris">
                    <i aria-hidden="true" class="fa-solid fa-language"></i> Bahasa Inggris
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="Matematika">
                    <i aria-hidden="true" class="fa-solid fa-calculator"></i> Matematika
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="PJOK / Olahraga">
                    <i aria-hidden="true" class="fa-solid fa-volleyball"></i> PJOK / Olahraga
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="Pendidikan Agama">
                    <i aria-hidden="true" class="fa-solid fa-hands-praying"></i> Pendidikan Agama
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="PPKn & Sejarah">
                    <i aria-hidden="true" class="fa-solid fa-landmark"></i> PPKn & Sejarah
                </button>
                <button type="button" aria-pressed="false" class="filter-chip" data-subject="IPAS & Seni Budaya">
                    <i aria-hidden="true" class="fa-solid fa-palette"></i> IPAS & Seni
                </button>
            </div>

            <div class="normada-result-meta">
                {{-- Ikon dan teks dipisah: JS memperbarui angkanya lewat
                     #normada-count-text, bukan lewat elemen induknya. Kalau JS
                     menulis ke elemen induk, ikon di dalamnya ikut terhapus
                     setiap kali halaman dimuat atau filter dipakai. --}}
                <span id="normada-count-badge" class="count-badge" role="status" aria-live="polite">
                    <i aria-hidden="true" class="fa-solid fa-user-check"></i>
                    <span id="normada-count-text">Menampilkan {{ $teachers->count() }} dari {{ $teachers->count() }} Guru</span>
                </span>
            </div>
        </div>

        <!-- TEACHERS GRID -->
        <div class="normada-teachers-grid" id="normada-teachers-container">

            @foreach ($teachers as $index => $teacher)
                @php
                    $subjectName = $teacher->subject?->name;
                    $education = $teacher->education();
                    $experience = $teacher->experience();
                    $cardNumber = $index + 1;
                @endphp

                {{-- data-subject harus sama persis dengan data-subject chip filter
                     di atas, karena JS mencocokkannya langsung (join-us.js). --}}
                <article class="normada-card" data-subject="{{ $subjectName }}">
                    <button type="button" class="normada-card-toggle" aria-expanded="false" aria-controls="normada-detail-{{ $cardNumber }}">
                        <span class="normada-card-img-wrapper">
                            <img src="{{ $teacher->photoUrl() }}" alt="" class="normada-img" loading="lazy" decoding="async" width="350" height="230">
                            <span class="subject-badge">{{ $subjectName }}</span>
                        </span>
                        <span class="normada-name">{{ $teacher->name }}</span>
                        <span class="normada-toggle-hint">Lihat detail <i aria-hidden="true" class="fa-solid fa-chevron-down"></i></span>
                    </button>
                    <div class="normada-card-detail" id="normada-detail-{{ $cardNumber }}">
                        <div class="normada-card-detail-inner">
                            @if ($education)
                                <span class="normada-education"><i aria-hidden="true" class="fa-solid fa-graduation-cap"></i> {{ $education }}</span>
                            @endif
                            <p class="normada-desc">{{ $teacher->description }}</p>
                            @if ($experience)
                                <div class="normada-meta-footer">
                                    <span><i aria-hidden="true" class="fa-solid fa-briefcase"></i> Pengalaman: {{ $experience }} Tahun</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach

        </div>

        <!-- EMPTY STATE IF SEARCH NO MATCH -->
        <div id="normada-empty-state" class="normada-empty-box is-hidden">
            <i aria-hidden="true" class="fa-solid fa-user-slash empty-icon"></i>
            <h3>Guru Tidak Ditemukan</h3>
            <p>{{ $content['teachers_empty_message'] }}</p>
            <button type="button" id="reset-filter-btn" class="join-btn join-btn-primary"><i aria-hidden="true" class="fa-solid fa-rotate-left"></i> Reset Filter</button>
        </div>
    </div>
</section>

<!-- SECTION E: ORGANISASI SISWA -->
<section class="join-section" id="join-organisasi">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-users"></i> {{ $content['organizations_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['organizations_title'] }}</h2>
            <p class="section-sub-title">{{ $content['organizations_subtitle'] }}</p>
        </div>

        <div class="org-grid">
            @foreach ($organisasi as $index => $org)
                {{-- Kartu OSIS dibedakan: membentang penuh lewat .org-card-featured --}}
                @if ($index === 0)
                    <div class="org-card org-card-featured">
                        <div class="org-header">
                            <div class="org-icon"><i aria-hidden="true" class="fa-solid fa-{{ $org['icon'] }}"></i></div>
                            <div>
                                <h3>{{ $org['name'] }}</h3>
                                <span class="org-badge">{{ $org['badge'] }}</span>
                            </div>
                        </div>
                        <p class="org-desc">{{ $org['description'] }}</p>
                        <div class="org-benefit-title"><i aria-hidden="true" class="fa-solid fa-check-circle"></i> Benefit Yang Didapat:</div>
                        <ul class="org-benefit-list">
                            @foreach ($org['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <article class="org-card">
                        <div class="org-header">
                            <div class="org-icon"><i aria-hidden="true" class="fa-solid fa-{{ $org['icon'] }}"></i></div>
                            <div>
                                <h3>{{ $org['name'] }}</h3>
                                <span class="org-badge">{{ $org['badge'] }}</span>
                            </div>
                        </div>
                        <p class="org-desc">{{ $org['description'] }}</p>
                        <div class="org-benefit-title"><i aria-hidden="true" class="fa-solid fa-check-circle"></i> Benefit Yang Didapat:</div>
                        <ul class="org-benefit-list">
                            @foreach ($org['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endif
            @endforeach
        </div>
    </div>
</section>

<!-- SECTION: FAQ -->
<section class="join-section" id="join-faq">
    <div class="join-container">
        <div class="section-header-center">
            <span class="section-tag"><i aria-hidden="true" class="fa-solid fa-circle-question"></i> {{ $content['faq_eyebrow'] }}</span>
            <h2 class="section-main-title">{{ $content['faq_title'] }}</h2>
            <p class="section-sub-title">{{ $content['faq_subtitle'] }}</p>
        </div>

        <div class="faq-list">
            @foreach ($faq as $item)
                <details class="faq-item">
                    <summary>{{ $item['question'] }}</summary>
                    <p>{{ $item['answer'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

<!-- CALL TO ACTION BANNER -->
<section class="join-cta-banner">
    <div class="join-container cta-content">
        <h2>{{ $content['cta_title'] }}</h2>
        <p>{{ $content['cta_subtitle'] }}</p>
        <div class="cta-actions">
            <a href="{{ $content['cta_primary_url'] }}" target="_blank" rel="noopener" class="join-btn join-btn-white"><i aria-hidden="true" class="fa-solid fa-paper-plane"></i> {{ $content['cta_primary_label'] }}</a>
            <a href="{{ $content['cta_secondary_url'] }}" target="_blank" rel="noopener" class="join-btn join-btn-whatsapp"><i aria-hidden="true" class="fa-brands fa-whatsapp"></i> {{ $content['cta_secondary_label'] }}</a>
        </div>
    </div>
</section>
