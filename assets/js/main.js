/**
 * Fresh Consultant — JavaScript utama.
 *
 * Isi:
 * 1. Header transparan -> solid saat scroll, menu mobile, toggle pencarian
 * 2. Accordion modul pelatihan
 * 3. Scrollspy tab detail pelatihan
 * 4. Animasi reveal saat elemen masuk viewport
 * 5. Validasi form + notifikasi toast sukses/gagal
 * 6. Form pendaftaran multi-step (3 langkah)
 */
(function () {
    'use strict';

    /* ---------- 1. Header ---------- */
    var header = document.getElementById('siteHeader');
    if (header) {
        var onScroll = function () {
            header.classList.toggle('is-scrolled', window.scrollY > 40);
        };
        window.addEventListener('scroll', onScroll, { passive: true });
        onScroll();
    }

    var menuToggle = document.getElementById('menuToggle');
    var mainNav = document.getElementById('mainNav');
    if (menuToggle && mainNav) {
        menuToggle.addEventListener('click', function () {
            var isOpen = mainNav.classList.toggle('is-open');
            menuToggle.classList.toggle('is-open', isOpen);
            menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            if (header) header.classList.add('is-scrolled');
        });

        // Submenu di mobile dibuka dengan ketukan, bukan hover.
        mainNav.querySelectorAll('.menu-item-has-children > a').forEach(function (link) {
            link.addEventListener('click', function (event) {
                if (window.innerWidth <= 900) {
                    event.preventDefault();
                    link.parentElement.classList.toggle('is-open');
                }
            });
        });
    }

    /* ---------- 1b. Command palette (Ctrl+K) ---------- */
    var palette = document.getElementById('commandPalette');
    var cpInput = document.getElementById('cpInput');
    var cpList = document.getElementById('cpList');
    var cpItems = window.FC_PALETTE_ITEMS || [];
    var cpResults = [];
    var cpActive = 0;

    function cpRender() {
        var query = cpInput.value.trim().toLowerCase();
        cpResults = cpItems.filter(function (item) {
            return !query || (item.title + ' ' + item.hint).toLowerCase().indexOf(query) !== -1;
        }).slice(0, 9);
        if (query) {
            cpResults.push({
                title: 'Cari "' + cpInput.value.trim() + '" di Program Pelatihan',
                hint: 'Pencarian',
                url: '/?cari=' + encodeURIComponent(cpInput.value.trim()) + '#sertifikasi',
                group: 'Pencarian'
            });
        }
        if (cpActive >= cpResults.length) cpActive = Math.max(0, cpResults.length - 1);

        var html = '';
        var lastGroup = '';
        cpResults.forEach(function (item, index) {
            if (item.group !== lastGroup) {
                html += '<li class="cp-group" aria-hidden="true">' + item.group + '</li>';
                lastGroup = item.group;
            }
            html += '<li class="cp-item' + (index === cpActive ? ' is-active' : '') + '" data-index="' + index + '" role="option">' +
                '<span class="cp-item-title">' + item.title + '</span>' +
                (item.hint ? '<span class="cp-item-hint">' + item.hint + '</span>' : '') +
                '</li>';
        });
        cpList.innerHTML = html || '<li class="cp-empty">Tidak ada hasil untuk "' + cpInput.value.trim() + '"</li>';

        cpList.querySelectorAll('.cp-item').forEach(function (el) {
            el.addEventListener('mouseenter', function () {
                cpActive = parseInt(el.getAttribute('data-index'), 10);
                cpRender();
            });
            el.addEventListener('click', function () {
                window.location.href = cpResults[cpActive].url;
            });
        });
    }

    function cpOpen() {
        if (!palette) return;
        palette.hidden = false;
        requestAnimationFrame(function () { palette.classList.add('is-open'); });
        cpInput.value = '';
        cpActive = 0;
        cpRender();
        cpInput.focus();
        document.body.style.overflow = 'hidden';
    }

    function cpClose() {
        if (!palette) return;
        palette.classList.remove('is-open');
        palette.hidden = true;
        document.body.style.overflow = '';
    }

    if (palette && cpInput && cpList) {
        document.querySelectorAll('.cp-trigger').forEach(function (trigger) {
            trigger.addEventListener('click', cpOpen);
        });
        palette.querySelectorAll('[data-cp-close]').forEach(function (el) {
            el.addEventListener('click', cpClose);
        });
        document.addEventListener('keydown', function (event) {
            if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
                event.preventDefault();
                if (palette.hidden) cpOpen(); else cpClose();
            }
        });
        cpInput.addEventListener('input', function () {
            cpActive = 0;
            cpRender();
        });
        cpInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                cpClose();
            } else if (event.key === 'ArrowDown') {
                event.preventDefault();
                cpActive = Math.min(cpActive + 1, cpResults.length - 1);
                cpRender();
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                cpActive = Math.max(cpActive - 1, 0);
                cpRender();
            } else if (event.key === 'Enter' && cpResults[cpActive]) {
                window.location.href = cpResults[cpActive].url;
            }
        });
    }

    /* ---------- 2. Accordion ---------- */
    document.querySelectorAll('.accordion-item').forEach(function (item) {
        var head = item.querySelector('.accordion-head');
        var panel = item.querySelector('.accordion-panel');
        if (!head || !panel) return;

        var setHeight = function () {
            panel.style.maxHeight = item.classList.contains('is-open')
                ? panel.scrollHeight + 'px'
                : '0px';
        };
        setHeight();
        window.addEventListener('resize', setHeight);

        head.addEventListener('click', function () {
            var willOpen = !item.classList.contains('is-open');
            item.classList.toggle('is-open', willOpen);
            head.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            setHeight();
        });
    });

    /* ---------- 3. Scrollspy tab detail ---------- */
    var tabLinks = document.querySelectorAll('#detailTabs a');
    if (tabLinks.length) {
        var sections = [];
        tabLinks.forEach(function (link) {
            var target = document.querySelector(link.getAttribute('href'));
            if (target) sections.push({ link: link, target: target });
        });

        var spy = function () {
            var offset = window.scrollY + 220;
            var current = sections[0];
            sections.forEach(function (section) {
                if (section.target.offsetTop <= offset) current = section;
            });
            tabLinks.forEach(function (link) {
                link.classList.toggle('is-active', current && link === current.link);
            });
        };
        window.addEventListener('scroll', spy, { passive: true });
        spy();
    }

    /* ---------- 4. Reveal saat scroll ---------- */
    var revealEls = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                    setTimeout(function () {
                        entry.target.classList.remove('reveal', 'is-visible');
                    }, 1200);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach(function (el) { observer.observe(el); });
    } else {
        revealEls.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---------- 5. Validasi form & toast ---------- */
    function showToast(type, title, message) {
        var toast = document.getElementById('fcToast');
        if (!toast) return;
        toast.className = 'toast toast--' + type;
        toast.innerHTML = '<strong></strong><span></span>';
        toast.querySelector('strong').textContent = title;
        toast.querySelector('span').textContent = message;
        requestAnimationFrame(function () {
            toast.classList.add('is-show');
        });
        setTimeout(function () {
            toast.classList.remove('is-show');
        }, 6000);
    }

    // Notifikasi setelah redirect dari proses submit (admin-post.php).
    var params = new URLSearchParams(window.location.search);
    if (params.get('status') === 'sukses') {
        showToast('success', 'Pendaftaran terkirim!', 'Terima kasih, data Anda sudah kami terima. Tim kami akan menghubungi Anda untuk konfirmasi jadwal.');
    } else if (params.get('status') === 'gagal') {
        showToast('error', 'Pendaftaran gagal terkirim', 'Periksa kembali data yang Anda isi, lalu coba kirim ulang.');
    }
    if (params.has('status')) {
        params.delete('status');
        var cleanUrl = window.location.pathname + (params.toString() ? '?' + params.toString() : '') + window.location.hash;
        window.history.replaceState({}, '', cleanUrl);
    }

    function validateField(input) {
        var field = input.closest('.form-field');
        var errorEl = field ? field.querySelector('.field-error') : null;
        var value = (input.value || '').trim();
        var message = '';

        if (input.hasAttribute('required') && value === '') {
            message = 'Field ini wajib diisi.';
        } else if (input.type === 'email' && value !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) {
            message = 'Format email tidak valid. Contoh: nama@perusahaan.com';
        } else if (input.type === 'tel' && value !== '' && (value.replace(/\D/g, '').length < 9 || value.replace(/\D/g, '').length > 15)) {
            message = 'Nomor HP harus 9-15 digit angka.';
        }

        if (field) field.classList.toggle('has-error', message !== '');
        if (errorEl) errorEl.textContent = message;
        return message === '';
    }

    function validateFields(container) {
        var valid = true;
        var firstInvalid = null;
        container.querySelectorAll('input, select, textarea').forEach(function (input) {
            if (input.type === 'hidden' || input.classList.contains('honeypot')) return;
            if (!validateField(input)) {
                valid = false;
                if (!firstInvalid) firstInvalid = input;
            }
        });
        if (firstInvalid) firstInvalid.focus();
        return valid;
    }

    // Validasi realtime: error hilang begitu user memperbaiki isian.
    document.querySelectorAll('.form-field input, .form-field select, .form-field textarea').forEach(function (input) {
        input.addEventListener('blur', function () { validateField(input); });
        input.addEventListener('input', function () {
            var field = input.closest('.form-field');
            if (field && field.classList.contains('has-error')) validateField(input);
        });
    });

    // Form tunggal (di halaman detail pelatihan).
    var singleForm = document.getElementById('form-pendaftaran');
    if (singleForm) {
        singleForm.addEventListener('submit', function (event) {
            if (!validateFields(singleForm)) {
                event.preventDefault();
                showToast('error', 'Data belum lengkap', 'Masih ada field wajib yang belum diisi atau formatnya salah.');
            }
        });
    }

    /* ---------- 6. Form multi-step ---------- */
    var multiForm = document.getElementById('multiStepForm');
    if (multiForm) {
        var steps = multiForm.querySelectorAll('.form-step');
        var bars = document.querySelectorAll('.step-bar');
        var counter = document.getElementById('stepCounter');
        var label = document.getElementById('stepLabel');
        var btnPrev = document.getElementById('btnPrev');
        var btnNext = document.getElementById('btnNext');
        var btnSubmit = document.getElementById('btnSubmit');
        var labels = ['Kebutuhan Pelatihan', 'Data Penanggung Jawab', 'Konfirmasi'];
        var current = 0;

        function fillSummary() {
            var box = document.getElementById('summaryBox');
            if (!box) return;
            var get = function (name) {
                var el = multiForm.querySelector('[name="' + name + '"]');
                return el ? el.value.trim() : '';
            };
            var rows = [
                ['Judul Pelatihan', get('judul_pelatihan')],
                ['Jumlah Peserta', get('jumlah_peserta')],
                ['Nama Perusahaan', get('nama_perusahaan')],
                ['Nama Lengkap', get('nama_lengkap')],
                ['Email', get('email')],
                ['No Hp', get('no_hp')],
                ['Metode Pelaksanaan', get('metode')]
            ];
            box.innerHTML = '<h4>Ringkasan Pendaftaran</h4>';
            rows.forEach(function (row) {
                if (!row[1]) return;
                var div = document.createElement('div');
                div.className = 'summary-row';
                var span = document.createElement('span');
                span.textContent = row[0];
                var strong = document.createElement('strong');
                strong.textContent = row[1];
                div.appendChild(span);
                div.appendChild(strong);
                box.appendChild(div);
            });
        }

        function render() {
            steps.forEach(function (step, index) {
                step.classList.toggle('is-active', index === current);
            });
            bars.forEach(function (bar, index) {
                bar.classList.toggle('is-active', index <= current);
            });
            counter.textContent = 'Langkah ' + (current + 1) + ' dari ' + steps.length;
            label.textContent = labels[current];
            btnPrev.hidden = current === 0;
            btnNext.hidden = current === steps.length - 1;
            btnSubmit.hidden = current !== steps.length - 1;
            if (current === steps.length - 1) fillSummary();
        }

        btnNext.addEventListener('click', function () {
            if (!validateFields(steps[current])) {
                showToast('error', 'Data belum lengkap', 'Lengkapi field wajib di langkah ini sebelum melanjutkan.');
                return;
            }
            current = Math.min(current + 1, steps.length - 1);
            render();
        });

        btnPrev.addEventListener('click', function () {
            current = Math.max(current - 1, 0);
            render();
        });

        multiForm.addEventListener('submit', function (event) {
            if (!validateFields(multiForm)) {
                event.preventDefault();
                showToast('error', 'Data belum lengkap', 'Periksa kembali data Anda sebelum mengirim.');
                // Kembali ke langkah pertama yang masih bermasalah.
                for (var i = 0; i < steps.length; i++) {
                    if (steps[i].querySelector('.has-error')) {
                        current = i;
                        render();
                        break;
                    }
                }
            }
        });

        render();
    }
    /* ---------- 7. Slideshow hero (ganti otomatis tiap 5 detik) ---------- */
    var hero = document.getElementById('heroSlider');
    if (hero) {
        var slides = hero.querySelectorAll('.hero-slide');
        var dotsWrap = hero.querySelector('.hero-dots');

        if (slides.length > 1 && dotsWrap) {
            var currentSlide = 0;
            var timer = null;
            var dots = [];

            slides.forEach(function (_, index) {
                var dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'hero-dot' + (index === 0 ? ' is-active' : '');
                dot.setAttribute('aria-label', 'Slide ' + (index + 1));
                dot.addEventListener('click', function () {
                    goTo(index);
                    restart();
                });
                dotsWrap.appendChild(dot);
                dots.push(dot);
            });

            function goTo(index) {
                slides[currentSlide].classList.remove('is-active');
                dots[currentSlide].classList.remove('is-active');
                currentSlide = index;
                slides[currentSlide].classList.add('is-active');
                dots[currentSlide].classList.add('is-active');
            }

            function next() {
                goTo((currentSlide + 1) % slides.length);
            }

            function restart() {
                clearInterval(timer);
                timer = setInterval(next, 5000);
            }

            restart();
        }
    }

    /* ---------- 8. Filter pelatihan langsung berlaku saat diganti ----------
       Dropdown filter (kategori, metode, sertifikasi, lokasi, urutkan)
       langsung menerapkan pilihan tanpa perlu klik tombol "Cari Pelatihan".
       Tombol itu khusus untuk pencarian lewat search bar. */
    var filterForm = document.querySelector('.filter-form');
    if (filterForm) {
        filterForm.querySelectorAll('select').forEach(function (select) {
            select.addEventListener('change', function () {
                filterForm.submit();
            });
        });
    }
})();