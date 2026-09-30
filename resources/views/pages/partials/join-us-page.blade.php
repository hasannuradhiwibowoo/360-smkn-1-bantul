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

            @foreach ($programs as $program)
                @php
                    // Nama variabel sengaja bukan $teachers: di section guru
                    // normada di bawah, $teachers dipakai untuk daftar guru
                    // mapel umum. Menimpanya di sini akan membuat section itu
                    // menampilkan guru kejuruan.
                    $pengajar = $program->teachers;
                    $slug = $program->slug;
                @endphp

                <article class="jurusan-detail-card" id="jurusan-{{ $slug }}">
                    <img class="jurusan-card-img" src="{{ $program->imageUrl() }}" alt="" aria-hidden="true" loading="lazy" decoding="async" width="800" height="450">
                    <div class="jurusan-card-header">
                        <div class="jurusan-badge-icon">
                            <i aria-hidden="true" class="fa-solid fa-{{ $program->icon }}"></i>
                        </div>
                        <div class="jurusan-header-info">
                            <div class="jurusan-tag-code">{{ $program->short_name }}</div>
                            <h3>{{ $program->name }}</h3>
                            <p class="jurusan-short-desc">{{ $program->description }}</p>
                        </div>
                    </div>
                    <div class="jurusan-card-body">
                        <div class="jurusan-info-block">
                            <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-book-open"></i> {{ $content['programs_learned_label'] }}</p>
                            <ul class="jurusan-check-list">
                                @foreach ($program->what_is_learned ?? [] as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="jurusan-info-block">
                            <p class="jurusan-block-label"><i aria-hidden="true" class="fa-solid fa-briefcase"></i> {{ $content['programs_career_label'] }}</p>
                            <div class="career-tags">
                                @foreach ($program->career_prospects ?? [] as $career)
                                    <span class="career-tag">{{ $career }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="jurusan-teacher-box">
                        {{-- {kode} diganti kode singkat jurusan (mis. RPL). Admin
                             boleh menghapusnya kalau tidak ingin kode tampil. --}}
                        <div class="teacher-box-title"><i aria-hidden="true" class="fa-solid fa-chalkboard-user"></i> {{ str_replace('{kode}', $program->short_name, $content['programs_teacher_label']) }}</div>

                        <div class="teacher-deck" data-teacher-deck>
                            <div class="teacher-deck-stage">
                                @foreach ($pengajar as $urutan => $guru)
                                    <article class="teacher-card" data-pos="{{ $urutan }}">
                                        <button type="button" class="teacher-photo-btn" aria-expanded="false" aria-controls="jurusan-{{ $slug }}-bio-{{ $urutan + 1 }}">
                                            <img src="{{ $guru->photoUrl() }}" alt="" class="teacher-img" loading="lazy" decoding="async" width="300" height="300">
                                        </button>
                                        <p class="teacher-name">{{ $guru->name }}</p>
                                        <div class="teacher-card-detail" id="jurusan-{{ $slug }}-bio-{{ $urutan + 1 }}">
                                            <div class="teacher-card-detail-inner">
                                                @if (filled($guru->position))
                                                    <span class="teacher-role">{{ $guru->position }}</span>
                                                @endif
                                                @if (filled($guru->expertise))
                                                    <p class="teacher-expertise"><strong>Keahlian:</strong> {{ $guru->expertise }}</p>
                                                @endif
                                                @if (filled($guru->description))
                                                    <p class="teacher-bio">{{ $guru->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                            <div class="teacher-deck-controls">
                                <button type="button" class="teacher-deck-arrow" data-deck-prev aria-label="Guru sebelumnya"><i aria-hidden="true" class="fa-solid fa-chevron-left"></i></button>
                                <button type="button" class="teacher-deck-arrow" data-deck-next aria-label="Guru berikutnya"><i aria-hidden="true" class="fa-solid fa-chevron-right"></i></button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach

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

                {{--
                    Chip dibaca dari tabel subjects lewat SchoolContent::joinUsSubjects(),
                    yang hanya menyertakan mapel yang punya guru normada aktif.
                    Chip "Semua Guru" di atas sengaja tetap harfiah: ia bukan
                    mata pelajaran, jadi tidak punya baris di tabel.

                    data-subject memakai NAMA mapel, bukan teks pendeknya,
                    karena join-us.js mencocokkannya dengan data-subject pada
                    kartu guru — dan kartu memakai nama mapel.
                --}}
                @foreach ($subjectChips as $chip)
                    <button type="button" aria-pressed="false" class="filter-chip" data-subject="{{ $chip['name'] }}">
                        <i aria-hidden="true" class="fa-solid fa-{{ $chip['icon'] }}"></i> {{ $chip['label'] }}
                    </button>
                @endforeach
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
            <h3>{{ $content['teachers_empty_title'] }}</h3>
            <p>{{ $content['teachers_empty_message'] }}</p>
            <button type="button" id="reset-filter-btn" class="join-btn join-btn-primary"><i aria-hidden="true" class="fa-solid fa-rotate-left"></i> {{ $content['teachers_reset_label'] }}</button>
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
                        <div class="org-benefit-title"><i aria-hidden="true" class="fa-solid fa-check-circle"></i> {{ $content['organizations_benefit_label'] }}</div>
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
                        <div class="org-benefit-title"><i aria-hidden="true" class="fa-solid fa-check-circle"></i> {{ $content['organizations_benefit_label'] }}</div>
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
