/* =====================================================================
   Landing Page Dashboard IKPA  (public/assets/js/landing.js)
   - menu HP, animasi muncul, hitung naik angka
   - pencarian / filter / urutan / halaman tabel satker
   (grafik dibuat di server sebagai SVG/CSS, jadi tidak butuh library lain)
   ===================================================================== */
(function () {
    'use strict';

    /* ---------- Navbar ---------- */
    var nav = document.getElementById('nav');
    var toggle = document.getElementById('navToggle');
    var links = document.getElementById('navLinks');

    function onScroll() {
        nav.classList.toggle('is-scrolled', window.scrollY > 10);
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    if (toggle) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.querySelector('i').className = open ? 'bi bi-x-lg' : 'bi bi-list';
        });
        links.addEventListener('click', function (e) {
            if (e.target.tagName === 'A') {
                nav.classList.remove('is-open');
                toggle.querySelector('i').className = 'bi bi-list';
            }
        });
    }

    // Lensa kaca yang meluncur mengikuti menu aktif (hanya tampilan desktop)
    if (links) {
        var lensa = document.createElement('span');
        lensa.className = 'nav__lensa';
        lensa.setAttribute('aria-hidden', 'true');
        links.insertBefore(lensa, links.firstChild);
        links.classList.add('has-lensa');
        var geserLensa = function () {
            var aktif = links.querySelector('a.is-active');
            if (!aktif || window.innerWidth <= 900) { lensa.style.opacity = '0'; return; }
            lensa.style.opacity = '1';
            lensa.style.width = aktif.offsetWidth + 'px';
            lensa.style.transform = 'translateX(' + aktif.offsetLeft + 'px)';
        };
        new MutationObserver(geserLensa).observe(links, { subtree: true, attributes: true, attributeFilter: ['class'] });
        window.addEventListener('resize', geserLensa);
        if (document.fonts && document.fonts.ready) { document.fonts.ready.then(geserLensa); }
        geserLensa();
    }

    // Tandai menu aktif sesuai bagian yang sedang dilihat
    var sections = ['beranda', 'statistik', 'panduan', 'peringkat', 'daftar', 'tentang', 'informasi']
        .map(function (id) { return document.getElementById(id); })
        .filter(Boolean);
    if ('IntersectionObserver' in window) {
        var spy = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    links.querySelectorAll('a').forEach(function (a) {
                        a.classList.toggle('is-active', a.getAttribute('href') === '#' + en.target.id);
                    });
                }
            });
        }, { rootMargin: '-45% 0px -50% 0px' });
        sections.forEach(function (s) { spy.observe(s); });
    }

    /* ---------- Tab panduan (Satker / Petugas) ---------- */
    var guideTabs = Array.prototype.slice.call(document.querySelectorAll('.guide__tab'));
    function pilihPanduan(tab, fokus) {
        guideTabs.forEach(function (t) {
            var aktif = t === tab;
            t.classList.toggle('is-active', aktif);
            t.setAttribute('aria-selected', aktif ? 'true' : 'false');
            t.tabIndex = aktif ? 0 : -1;
            var panel = document.getElementById(t.getAttribute('data-guide'));
            if (panel) { panel.hidden = !aktif; }
        });
        if (fokus) { tab.focus(); }
    }
    if (guideTabs.length) {
        pilihPanduan(guideTabs[0], false);
        guideTabs.forEach(function (t, i) {
            t.addEventListener('click', function () { pilihPanduan(t, false); });
            t.addEventListener('keydown', function (e) {
                if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
                    e.preventDefault();
                    var j = (i + (e.key === 'ArrowRight' ? 1 : guideTabs.length - 1)) % guideTabs.length;
                    pilihPanduan(guideTabs[j], true);
                }
            });
        });
    }

    /* ---------- Animasi muncul saat scroll ---------- */
    var reveals = document.querySelectorAll('.reveal');
    if (!('IntersectionObserver' in window)) {
        reveals.forEach(function (el) { el.classList.add('show'); });
    } else {
        var rev = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('show');
                    rev.unobserve(en.target);
                }
            });
        }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });
        reveals.forEach(function (el) { rev.observe(el); });
    }

    /* ---------- Hitung naik angka statistik ---------- */
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function format(n, d) {
        return n.toLocaleString('id-ID', { minimumFractionDigits: d, maximumFractionDigits: d });
    }
    function countUp(el) {
        var target = parseFloat(el.getAttribute('data-count'));
        var d = parseInt(el.getAttribute('data-decimals') || '0', 10);
        if (isNaN(target) || reduce) { return; }
        var start = null, dur = 1200;
        function step(ts) {
            if (start === null) { start = ts; }
            var p = Math.min((ts - start) / dur, 1);
            var eased = 1 - Math.pow(1 - p, 3);
            el.textContent = format(target * eased, d);
            if (p < 1) { requestAnimationFrame(step); } else { el.textContent = format(target, d); }
        }
        requestAnimationFrame(step);
    }
    var counters = document.querySelectorAll('[data-count]');
    if ('IntersectionObserver' in window) {
        var co = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { countUp(en.target); co.unobserve(en.target); }
            });
        }, { threshold: 0.6 });
        counters.forEach(function (el) { co.observe(el); });
    }

    /* ---------- Tabel satker: cari, filter, urut, halaman ---------- */
    var table = document.getElementById('tbl');
    if (table) {
        var PER_HALAMAN = 10;
        var tbody = table.querySelector('tbody');
        var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
        var inputCari = document.getElementById('tblCari');
        var heroCari = document.getElementById('heroCari');
        var heroForm = document.getElementById('heroSearch');
        var selectUrut = document.getElementById('tblUrut');
        var segBtns = document.querySelectorAll('#tblFilter .seg__btn');
        var kosong = document.getElementById('tblKosong');
        var pagerInfo = document.getElementById('pagerInfo');
        var pagerBtns = document.getElementById('pagerBtns');

        var state = { q: (inputCari.value || '').trim().toLowerCase(), filter: 'semua', urut: 'peringkat', hal: 1 };

        function cocok(tr) {
            var okFilter = state.filter === 'semua' || tr.getAttribute('data-status') === state.filter;
            if (!okFilter) { return false; }
            if (!state.q) { return true; }
            return tr.getAttribute('data-nama').indexOf(state.q) !== -1 ||
                   tr.getAttribute('data-kode').toLowerCase().indexOf(state.q) !== -1;
        }

        function urutkan(arr) {
            var by = state.urut;
            return arr.slice().sort(function (a, b) {
                if (by === 'nama') { return a.getAttribute('data-nama').localeCompare(b.getAttribute('data-nama'), 'id'); }
                if (by === 'kode') { return a.getAttribute('data-kode').localeCompare(b.getAttribute('data-kode'), 'id', { numeric: true }); }
                return parseInt(a.getAttribute('data-peringkat'), 10) - parseInt(b.getAttribute('data-peringkat'), 10);
            });
        }

        function tombol(label, hal, opts) {
            var b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = label;
            if (opts && opts.label) { b.setAttribute('aria-label', opts.label); }
            if (opts && opts.aktif) { b.className = 'is-active'; b.setAttribute('aria-current', 'page'); }
            if (opts && opts.mati) { b.disabled = true; }
            b.addEventListener('click', function () { state.hal = hal; render(false); scrollKeTabel(); });
            return b;
        }

        function scrollKeTabel() {
            var top = document.getElementById('daftar').getBoundingClientRect().top + window.scrollY - 90;
            window.scrollTo({ top: top, behavior: reduce ? 'auto' : 'smooth' });
        }

        function render() {
            var hasil = urutkan(rows.filter(cocok));
            var total = hasil.length;
            var jumlahHal = Math.max(1, Math.ceil(total / PER_HALAMAN));
            if (state.hal > jumlahHal) { state.hal = jumlahHal; }
            var awal = (state.hal - 1) * PER_HALAMAN;
            var tampil = hasil.slice(awal, awal + PER_HALAMAN);

            rows.forEach(function (tr) { tr.hidden = true; });
            tampil.forEach(function (tr) { tr.hidden = false; tbody.appendChild(tr); });

            kosong.hidden = total !== 0;
            table.hidden = total === 0;
            pagerInfo.textContent = total === 0
                ? 'Tidak ada data'
                : 'Menampilkan ' + (awal + 1) + '-' + (awal + tampil.length) + ' dari ' + total + ' satker';

            // Tombol halaman (maksimal 7 tombol + titik-titik)
            pagerBtns.innerHTML = '';
            if (jumlahHal > 1) {
                pagerBtns.appendChild(tombol('<i class="bi bi-chevron-left" aria-hidden="true"></i>', state.hal - 1, { mati: state.hal === 1, label: 'Halaman sebelumnya' }));
                var daftar = [];
                for (var i = 1; i <= jumlahHal; i++) {
                    if (i === 1 || i === jumlahHal || Math.abs(i - state.hal) <= 1) { daftar.push(i); }
                    else if (daftar[daftar.length - 1] !== '...') { daftar.push('...'); }
                }
                daftar.forEach(function (n) {
                    if (n === '...') {
                        var s = document.createElement('span');
                        s.textContent = '...';
                        s.style.cssText = 'align-self:center;padding:0 .3rem';
                        pagerBtns.appendChild(s);
                    } else {
                        pagerBtns.appendChild(tombol(String(n), n, { aktif: n === state.hal, label: 'Halaman ' + n }));
                    }
                });
                pagerBtns.appendChild(tombol('<i class="bi bi-chevron-right" aria-hidden="true"></i>', state.hal + 1, { mati: state.hal === jumlahHal, label: 'Halaman berikutnya' }));
            }
        }

        inputCari.addEventListener('input', function () {
            state.q = inputCari.value.trim().toLowerCase();
            state.hal = 1;
            if (heroCari) { heroCari.value = inputCari.value; }
            render();
        });
        selectUrut.addEventListener('change', function () { state.urut = selectUrut.value; state.hal = 1; render(); });
        segBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                segBtns.forEach(function (b) { b.classList.remove('is-active'); });
                btn.classList.add('is-active');
                state.filter = btn.getAttribute('data-filter');
                state.hal = 1;
                render();
            });
        });

        // Kolom cari di bagian atas: langsung isi tabel tanpa memuat ulang halaman
        if (heroForm) {
            heroForm.addEventListener('submit', function (e) {
                e.preventDefault();
                inputCari.value = heroCari.value;
                state.q = heroCari.value.trim().toLowerCase();
                state.hal = 1;
                render();
                var tampilSatu = rows.filter(function (tr) { return cocok(tr); });
                if (state.q && tampilSatu.length === 1) {
                    // hasil tepat satu satker: langsung tampilkan rincian & langkah perbaikan
                    document.dispatchEvent(new CustomEvent('ikpa:rincian', { detail: { kode: tampilSatu[0].getAttribute('data-kode') } }));
                    return;
                }
                var top = document.getElementById('daftar').getBoundingClientRect().top + window.scrollY - 90;
                window.scrollTo({ top: top, behavior: reduce ? 'auto' : 'smooth' });
            });
        }

        render();
    }


    // ---------- Manual book: modal dengan dua versi (video & buku) ----------
    (function () {
        var modal = document.getElementById('modalManual');
        var tombol = document.getElementById('btnManual');
        if (!modal || !tombol) { return; }
        var panel = modal.querySelector('.modal__panel');
        var video = modal.querySelector('video');
        var frame = modal.querySelector('iframe[data-src]');
        var tabs = [document.getElementById('tabManualVideo'), document.getElementById('tabManualBuku')];
        var lastFocus = null;

        function pilih(tab, fokus) {
            tabs.forEach(function (t) {
                var aktif = t === tab;
                t.classList.toggle('is-active', aktif);
                t.setAttribute('aria-selected', aktif ? 'true' : 'false');
                t.tabIndex = aktif ? 0 : -1;
                document.getElementById(t.getAttribute('aria-controls')).hidden = !aktif;
            });
            if (tab.id === 'tabManualBuku') {
                if (video) { video.pause(); }
                // buku baru dimuat saat pertama kali dibuka agar halaman awal tetap ringan
                if (frame && !frame.getAttribute('src')) { frame.setAttribute('src', frame.getAttribute('data-src')); }
            }
            if (fokus) { tab.focus(); }
        }

        function buka() {
            lastFocus = document.activeElement;
            modal.hidden = false;
            document.body.classList.add('no-scroll');
            panel.scrollTop = 0;
            panel.focus();
        }

        function tutup() {
            if (modal.hidden) { return; }
            modal.hidden = true;
            if (video) { video.pause(); }
            document.body.classList.remove('no-scroll');
            if (lastFocus && lastFocus.focus) { lastFocus.focus(); }
        }

        tombol.addEventListener('click', buka);
        modal.addEventListener('click', function (e) {
            if (e.target.closest('[data-tutup-manual]')) { tutup(); }
        });
        tabs.forEach(function (t, i) {
            t.addEventListener('click', function () { pilih(t, false); });
            t.addEventListener('keydown', function (e) {
                if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') { return; }
                e.preventDefault();
                pilih(tabs[(i + 1) % tabs.length], true);
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.hidden) { e.stopImmediatePropagation(); tutup(); }
        });
    })();

})();
