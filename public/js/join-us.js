/*
 * join-us.js
 * Filter guru Normada (pencarian, chip mata pelajaran, hitungan, empty state)
 * dan reveal halus saat section masuk viewport.
 */

(function () {
    "use strict";

    // -----------------------------------------------------------------
    // Reveal saat section masuk viewport.
    //
    // Ditaruh PALING ATAS dan di IIFE sendiri, di luar blok filter Normada
    // di bawah. Sebelumnya blok ini ada di urutan terakhir dan ikut mati
    // ketika filter berhenti lebih awal — akibatnya SELURUH halaman tetap
    // transparan kalau salah satu elemen filter tidak ditemukan.
    //
    // Kelasnya `join-reveal`, bukan `reveal`, karena app.css (Tailwind)
    // sudah memakai `.reveal` untuk seluruh situs. Nama berbeda membuat
    // keduanya tidak saling menimpa.
    // -----------------------------------------------------------------
    (function () {
        var revealTargets = document.querySelectorAll(
            ".benefit-card, .jurusan-detail-card, .org-card, .normada-card, .stat-item, .alur-step, .faq-item"
        );

        if (!("IntersectionObserver" in window)) {
            return;
        }

        var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
        if (reduceMotion) {
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
        );

        revealTargets.forEach(function (element) {
            element.classList.add("join-reveal");
            observer.observe(element);
        });
    })();

    var searchInput = document.getElementById("normada-search-input");
    var clearButton = document.getElementById("normada-search-clear");
    var chipsContainer = document.getElementById("normada-chips");
    var teachersContainer = document.getElementById("normada-teachers-container");
    var countBadge = document.getElementById("normada-count-badge");
    var countText = document.getElementById("normada-count-text");
    var emptyState = document.getElementById("normada-empty-state");
    var resetButton = document.getElementById("reset-filter-btn");

    if (!searchInput || !clearButton || !chipsContainer || !teachersContainer || !countBadge || !countText || !emptyState) {
        return;
    }

    var cards = Array.prototype.slice.call(
        teachersContainer.querySelectorAll(".normada-card")
    );

    var state = {
        query: "",
        subject: "all"
    };

    function normalize(text) {
        return (text || "").toLowerCase().replace(/\s+/g, " ").trim();
    }

    function cardHaystack(card) {
        var keywords = card.getAttribute("data-keywords") || "";
        return normalize(card.textContent + " " + keywords);
    }

    function matches(card) {
        var subjectOk =
            state.subject === "all" ||
            card.getAttribute("data-subject") === state.subject;

        if (!subjectOk) {
            return false;
        }

        if (state.query === "") {
            return true;
        }

        return cardHaystack(card).indexOf(state.query) !== -1;
    }

    function render() {
        var visible = 0;

        cards.forEach(function (card) {
            var show = matches(card);
            card.hidden = !show;

            // Kartu yang tersaring keluar harus kembali tertutup. Tanpa ini,
            // kartu yang dibuka lalu direset filternya akan muncul lagi dalam
            // keadaan terbuka — padahal aria-expanded-nya sudah tidak sinkron
            // dengan apa yang terlihat.
            if (!show) {
                closeCard(card);
            }

            if (show) {
                visible += 1;
            }
        });

        // Ditulis ke #normada-count-text, BUKAN ke #normada-count-badge.
        // Menulis ke elemen induk akan menghapus ikon di dalamnya.
        countText.textContent = "Menampilkan " + visible + " dari " + cards.length + " Guru";
        emptyState.classList.toggle("is-hidden", visible !== 0);
        clearButton.classList.toggle("is-hidden", state.query === "");
    }

    // Buka/tutup detail kartu guru Normada. Keadaan terbuka ditandai kelas
    // .is-open pada kartu, dan tombolnya melaporkan keadaan itu lewat
    // aria-expanded supaya pembaca layar ikut tahu.
    function closeCard(card) {
        card.classList.remove("is-open");
        var toggle = card.querySelector(".normada-card-toggle");
        if (toggle) {
            toggle.setAttribute("aria-expanded", "false");
        }
    }

    teachersContainer.addEventListener("click", function (event) {
        var toggle = event.target.closest(".normada-card-toggle");
        if (!toggle) {
            return;
        }

        var card = toggle.closest(".normada-card");
        var isOpen = card.classList.toggle("is-open");
        toggle.setAttribute("aria-expanded", isOpen ? "true" : "false");
    });

    searchInput.addEventListener("input", function () {
        state.query = normalize(searchInput.value);
        render();
    });

    clearButton.addEventListener("click", function () {
        searchInput.value = "";
        state.query = "";
        searchInput.focus();
        render();
    });

    chipsContainer.addEventListener("click", function (event) {
        var chip = event.target.closest(".filter-chip");
        if (!chip) {
            return;
        }

        chipsContainer.querySelectorAll(".filter-chip").forEach(function (item) {
            var isActive = item === chip;
            item.classList.toggle("active", isActive);
            item.setAttribute("aria-pressed", isActive ? "true" : "false");
        });

        state.subject = chip.getAttribute("data-subject");
        render();
    });

    if (resetButton) {
        resetButton.addEventListener("click", function () {
            searchInput.value = "";
            state.query = "";
            state.subject = "all";

            chipsContainer.querySelectorAll(".filter-chip").forEach(function (item) {
                var isActive = item.getAttribute("data-subject") === "all";
                item.classList.toggle("active", isActive);
                item.setAttribute("aria-pressed", isActive ? "true" : "false");
            });

            render();
        });
    }

    render();
})();

/*
 * Dek guru jurusan: kartu bertumpuk yang bergilir otomatis.
 *
 * Sengaja ditulis sebagai IIFE terpisah, bukan di dalam blok di atas. Blok itu
 * berhenti lebih awal (return) begitu salah satu elemen filter Normada tidak
 * ditemukan — jadi apa pun yang ditulis setelahnya ikut mati bersama filter.
 */
(function () {
    "use strict";

    var decks = Array.prototype.slice.call(
        document.querySelectorAll("[data-teacher-deck]")
    );

    if (decks.length === 0) {
        return;
    }

    var ROTATE_MS = 3000;
    var VISIBLE_BEHIND = 2; // berapa kartu yang boleh "mengintip" di belakang
    // Timer berdetak lebih rapat daripada interval rotasinya. Dengan begitu
    // ROTATE_MS dihitung dari stempel waktu tiap dek (akurat ±250ms), bukan
    // dari jumlah detak — dan itu penting untuk dua hal: panah bisa memulai
    // ulang hitungannya tepat saat diklik, dan penahan yang dilepas tidak
    // membuat kartu melompat seketika. Lihat rotatedAt di bawah.
    var TICK_MS = 250;

    var states = decks.map(function (root) {
        var cards = Array.prototype.slice.call(root.querySelectorAll(".teacher-card"));

        if (cards.length < 2) {
            root.setAttribute("data-deck-single", "true");
        }

        return {
            root: root,
            cards: cards,
            index: 0,
            visible: false,
            // Apakah dek dipegang dengan keyboard (Tab), bukan sekadar
            // difokus oleh klik. Bedanya menentukan: klik panah juga
            // memindahkan fokus ke tombolnya, dan kalau itu dihitung sebagai
            // "sedang dipakai keyboard", rotasi berhenti selamanya sesudah
            // satu klik.
            keyboardFocus: false,
            // Tombol sedang ditekan. Menahan maju selama jari masih menempel,
            // supaya klik kedua tidak jatuh di kartu yang baru bergeser.
            pointerActive: false,
            // Kapan dek ini terakhir berpindah. Bukan sekadar bookkeeping:
            // rotasi dihitung dari selisihnya terhadap sekarang, dan panah
            // memundurkannya ke 0 supaya hitungannya mulai dari nol lagi.
            rotatedAt: 0
        };
    });

    function stateFor(root) {
        for (var i = 0; i < states.length; i += 1) {
            if (states[i].root === root) {
                return states[i];
            }
        }
        return null;
    }

    function setExpanded(button, expanded) {
        if (button) {
            button.setAttribute("aria-expanded", expanded ? "true" : "false");
        }
    }

    function closeDetails(state) {
        state.cards.forEach(function (card) {
            card.classList.remove("is-open");
            setExpanded(card.querySelector(".teacher-photo-btn"), false);
        });
    }

    // Menyusun ulang tumpukan: kartu terdepan dapat data-pos="0", yang di
    // belakang "1" dan "2", sisanya "off" (tetap ada di DOM agar tidak perlu
    // membangun ulang, tapi disembunyikan CSS).
    function paint(state) {
        var total = state.cards.length;

        state.cards.forEach(function (card, i) {
            var offset = (i - state.index + total) % total;
            var isFront = offset === 0;
            card.setAttribute("data-pos", offset > VISIBLE_BEHIND ? "off" : String(offset));

            // Kartu belakang hanya terlihat sebagian dan separuh transparan,
            // jadi isinya tidak boleh masuk urutan Tab maupun dibacakan —
            // pengguna akan mendengar tiga guru berturut-turut tanpa tahu mana
            // yang sedang tampil. Kartu belakang tetap bisa dipilih dengan
            // panah, yang membawanya ke depan; panah itu juga satu-satunya jalur
            // navigasi saat rotasi otomatis dimatikan (prefers-reduced-motion).
            // aria-hidden aman di sini justru karena tabindex="-1" di bawah
            // memastikan tidak ada elemen terfokus di dalamnya.
            //
            // Catatan: kartu belakang yang disentuh dibawa ke depan, dan rotasi
            // berjalan tiap 3 detik. Jadi kartu belakang memang bisa disentuh,
            // tapi sering kali sudah berpindah sebelum jari sampai — itu
            // konsekuensi rotasi cepat, bukan bug. Panah adalah jalur yang
            // tenang kalau itu mengganggu.
            card.setAttribute("aria-hidden", isFront ? "false" : "true");

            var photo = card.querySelector(".teacher-photo-btn");
            if (photo) {
                photo.setAttribute("tabindex", isFront ? "0" : "-1");
            }
        });
    }

    function advance(state, delta) {
        var total = state.cards.length;

        if (total < 2) {
            return;
        }

        state.index = (state.index + delta + total) % total;
        // Satu-satunya tempat jam rotasi disetel. Karena panah, klik kartu
        // belakang, dan rotasi otomatis semuanya lewat sini, ketiganya otomatis
        // memulai ulang hitungan 3 detik — tidak ada jalur yang bisa lupa.
        state.rotatedAt = Date.now();
        closeDetails(state);
        paint(state);
    }

    /*
     * Kapan dek boleh maju sendiri. Ini bagian yang paling menentukan
     * perilaku dek, dan jawabannya adalah pilihan desain — bukan pilihan
     * teknis. Ubah syaratnya di sini.
     *
     * Trade-off: makin banyak syarat berhenti, makin sopan terhadap pembaca,
     * tapi makin jarang rotasinya benar-benar jalan sehingga kartu di belakang
     * tidak pernah terlihat. Syarat yang sekarang dipakai sengaja ketat, karena
     * bergerak sendiri saat sedang dibaca lebih mengganggu daripada diam.
     */
    function shouldRotate(state, now) {
        // Belum 3 detik sejak perpindahan terakhir. Karena panah memanggil
        // advance() dan advance() menyetel rotatedAt, klik panah berarti
        // hitungannya mulai dari nol lagi — persis yang diminta.
        //
        // Bedanya dengan penahan di bawah: yang ini cuma menunda, ia tidak
        // pernah mematikan rotasi. Jadi saat penahan dilepas (kursor keluar,
        // Tab pindah, jari terangkat), kartunya TIDAK langsung melompat —
        // ia menunggu sisa waktunya habis dulu.
        if (now - state.rotatedAt < ROTATE_MS) {
            return false;
        }

        if (!state.visible) {
            return false; // dek di luar viewport — tidak ada yang melihatnya
        }

        // Keyboard tetap boleh menahan: menggeser kartu di bawah jari Tab yang
        // sedang menjelajah detail membuat fokus berpindah ke elemen yang baru
        // saja bergeser. Ini satu-satunya penahan yang tersisa — lihat catatan
        // di handler focusin.
        if (state.keyboardFocus) {
            return false;
        }

        // Jari masih menempel di tombol. Menggeser kartu di bawah jari yang
        // belum diangkat membuat klik berikutnya mendarat di kartu yang baru
        // saja bergeser.
        if (state.pointerActive) {
            return false;
        }

        // Detail sedang terbuka. Bergeser di tengah orang membaca adalah
        // gangguan paling menyakitkan, jadi ini menghentikan rotasi sampai
        // detailnya ditutup.
        if (state.root.querySelector(".teacher-card.is-open")) {
            return false;
        }

        return true;
    }

    states.forEach(function (state) {
        state.root.addEventListener("click", function (event) {
            // Panah hanya menggeser. Ia sengaja TIDAK menjeda rotasi: rotasi
            // memang berjalan terus tiap 3 detik, dipencet atau tidak. Karena
            // itu pointerenter/pointerleave juga tidak lagi menahan rotasi —
            // menahannya saat kursor kebetulan melintas akan membuat janji
            // "selalu bergeser" itu tidak benar.
            //
            // Ia diperiksa lebih dulu karena panah adalah saudara
            // .teacher-deck-stage, bukan keturunan .teacher-card, jadi
            // closest(".teacher-photo-btn") tidak akan pernah menemukannya —
            // urutan ini murni supaya jelas, bukan karena wajib. closest() dari
            // <i> di dalam tombol tetap menemukan tombolnya, jadi ikonnya tidak
            // perlu pointer-events: none.
            if (event.target.closest("[data-deck-prev]")) {
                advance(state, -1);
                return;
            }

            if (event.target.closest("[data-deck-next]")) {
                advance(state, 1);
                return;
            }

            var photo = event.target.closest(".teacher-photo-btn");

            if (photo) {
                var card = photo.closest(".teacher-card");

                // Kartu belakang yang disentuh dibawa ke depan, bukan membuka
                // detailnya. Membuka detail kartu yang separuh tertutup membuat
                // dek melompat tinggi tanpa alasan yang jelas, sedangkan
                // membiarkannya diam berarti ada klik yang tidak melakukan
                // apa-apa sama sekali.
                if (card.getAttribute("data-pos") !== "0") {
                    advance(state, state.cards.indexOf(card) - state.index);
                    return;
                }

                setExpanded(photo, card.classList.toggle("is-open"));
            }
        });

        // pointerenter/leave sudah tidak dipakai. Dulu keduanya menahan rotasi
        // saat kursor berhenti di atas dek; sekarang rotasi memang harus jalan
        // terus, jadi keduanya tidak punya tugas lagi. Yang tersisa menahan
        // hanyalah focusin (keyboard) dan pointerdown/up.

        // Fokus dari klik TIDAK dihitung sebagai "dipegang keyboard" — kalau
        // dihitung, satu klik panah akan menghentikan rotasi selamanya.
        // Klik menandai tombolnya dengan :focus-visible = false, sedangkan Tab
        // menandainya true, jadi penanda itulah yang membedakan keduanya.
        state.root.addEventListener("focusin", function (event) {
            var el = event.target;
            state.keyboardFocus = !!(
                el &&
                el.matches &&
                el.matches(":focus-visible")
            );
        });

        state.root.addEventListener("focusout", function () {
            state.keyboardFocus = false;
        });

        state.root.addEventListener("pointerdown", function () {
            state.pointerActive = true;
        });

        ["pointerup", "pointercancel"].forEach(function (type) {
            state.root.addEventListener(type, function () {
                state.pointerActive = false;
            });
        });

        paint(state);
    });

    // Hanya dek yang sedang terlihat yang berjalan. Satu timer untuk semua dek
    // jauh lebih murah daripada satu timer per dek — dan mencegah delapan
    // bagian halaman bergerak serentak.
    if (!("IntersectionObserver" in window)) {
        states.forEach(function (state) {
            state.visible = true;
        });
    } else {
        var deckObserver = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    var state = stateFor(entry.target);
                    if (state) {
                        state.visible = entry.isIntersecting;
                    }
                });
            },
            { threshold: 0.25 }
        );

        states.forEach(function (state) {
            deckObserver.observe(state.root);
        });
    }

    // Tanpa rotasi otomatis saat pengguna meminta gerak diminimalkan. Karena
    // tombol jeda sudah tidak ada, inilah satu-satunya jalan mematikan rotasi
    // sepenuhnya — sisanya hanya menghentikan sementara (fokus keyboard, jari
    // masih menempel, detail terbuka, dek di luar viewport, dan tab
    // tersembunyi). Kursor yang berhenti di atas dek sengaja TIDAK lagi
    // menahannya.
    //
    // bail ini hanya melewati setInterval di bawah; handler panah didaftarkan
    // jauh di atas, jadi panah tetap berfungsi — dan di sinilah letaknya
    // penting, karena tanpa rotasi otomatis panah adalah satu-satunya cara
    // berpindah guru.
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
        return;
    }

    window.setInterval(function () {
        // Tab tidak terlihat: tidak ada yang membaca, jadi tidak perlu berputar.
        if (document.hidden) {
            return;
        }

        // Satu stempel waktu untuk semua dek dalam detak ini, supaya delapan
        // dek yang sama-sama sudah waktunya tidak dihitung dengan selisih
        // beberapa mikrodetik.
        var now = Date.now();

        states.forEach(function (state) {
            if (shouldRotate(state, now)) {
                advance(state, 1);
            }
        });
    }, TICK_MS);
})();
