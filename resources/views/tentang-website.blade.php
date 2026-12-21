<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>document.documentElement.className += " js";</script>
    <title>Tentang Website - Dashboard IKPA</title>
    <meta name="description" content="Proses pembuatan website Dashboard IKPA dan tim pengembangnya.">
    <link rel="icon" type="image/png" href="{{ asset('assets/img/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}?v=9">
    <link rel="stylesheet" href="{{ asset('assets/css/tentang.css') }}?v=8">
</head>
<body class="about-page">
@php
    // Tahapan & tanggal diambil dari To Do List proyek dan Project Charter Kelompok 6.
    // Format: [ikon, judul, tanggal, keterangan, [foto...], 'cover'|'contain']
    $tahapan = [
        ['bi-flag-fill', 'Inisiasi Proyek', '7 &ndash; 16 September 2026',
            'Menentukan gambaran umum dan tujuan proyek bersama dosen pengampu, menetapkan scope awal, menyusun Project Charter, mengidentifikasi stakeholder, serta membagi tugas tim.',
            ['inisiasi-1.jpg', 'inisiasi-2.jpg', 'inisiasi-3.jpg'], 'contain'],
        ['bi-file-earmark-check-fill', 'Persetujuan Mitra KPPN Solok', '17 &ndash; 23 September 2026',
            'Konfirmasi awal dengan KPPN Solok terkait kebutuhan dan arah proyek. KPPN Solok bersedia menyediakan PIC, lalu Project Charter ditandatangani pihak mitra pada 23 September 2026.',
            ['persetujuan-1.jpg', 'persetujuan-2.jpg'], 'contain'],
        ['bi-chat-square-quote-fill', 'Kunjungan & Wawancara KPPN', 'September 2026',
            'Wawancara dengan pimpinan/PIC dan operator KPPN Solok untuk menggali proses monitoring IKPA yang berjalan serta kebutuhan dashboard.',
            ['kunjungan-1.jpg', 'kunjungan-2.jpg', 'kunjungan-3.jpg', 'kunjungan-4.jpg'], 'cover'],
        ['bi-diagram-3-fill', 'Analisis Proses Bisnis', '25 &ndash; 28 September 2026',
            'Memetakan proses bisnis berjalan (As-Is) dan usulan (To-Be) dengan BPMN, mulai dari pengambilan data IKPA di OM SPAN hingga penyajian di dashboard.',
            ['bpmn-asis.jpg', 'bpmn-tobe.jpg'], 'contain'],
        ['bi-database-fill', 'Kebutuhan Sistem & Rancangan Data', 'Oktober 2026',
            'Merumuskan kebutuhan fungsional dan non-fungsional, hak akses pengguna, use case, serta merancang ERD basis data.',
            ['erd.jpg'], 'contain'],
        ['bi-palette-fill', 'Desain Antarmuka (UI/UX)', '7 &ndash; 28 Oktober 2026',
            'Menyusun user flow dan wireframe tiap halaman. Wireframe diusulkan dan disepakati bersama pihak KPPN, lalu dibuat desain dashboard dan halaman unggah Excel.', [], 'cover'],
        ['bi-code-slash', 'Pengembangan Website', 'Oktober &ndash; Desember 2026',
            'Membangun dashboard dengan Laravel dan MySQL: unggah Excel, filter, grafik, rincian nilai, peringatan di bawah target, dan laporan. Rapat progres bersama KPPN dilakukan dua kali.',
            ['website.jpg'], 'cover'],
        ['bi-patch-check-fill', 'Serah Terima Website', '9 Desember 2026',
            'Presentasi dan penyerahan website Dashboard IKPA kepada KPPN Solok.',
            ['serah-1.jpg', 'serah-2.jpg', 'serah-3.jpg', 'serah-4.jpg', 'serah-5.jpg', 'serah-6.jpg'], 'cover'],
    ];

    // Format: [foto, nama, peran, NIM, tautan LinkedIn (null bila belum ada)]
    $timPembuat = [
        ['dev-yunus.png', 'Yus Yunus Rambe', 'Project Manager', '2317020038', 'https://id.linkedin.com/in/yunusrambe'],
        ['dev-ahmad.png', 'Ahmad Mabruri', 'Programmer', '2417020123', 'https://www.linkedin.com/in/ahmad-mabruri'],
        ['dev-mulia.png', 'Mulia Lubis', 'Requirement Analyst', '2417020119', 'https://id.linkedin.com/in/mulia-lubis-242369404'],
        ['dev-febryan.png', 'Febryan Saputra', 'UI/UX Designer', '2417020112', 'https://www.linkedin.com/in/febrian-saputra-60a6893a3'],
    ];
@endphp

{{-- ============================== HEADER ============================== --}}
<header class="about-nav">
    <div class="wrap about-nav__bar">
        <a href="{{ route('tentang-website') }}" class="about-nav__brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="" width="34" height="34">
            <span>Tentang Website</span>
        </a>
        <nav class="about-nav__links" aria-label="Menu halaman">
            <a href="#proses">Proses</a>
            <a href="#developer">Developer</a>
            <a href="{{ route('landing') }}">Halaman Utama</a>
        </nav>
        @auth
            <a href="{{ route('beranda') }}" class="about-nav__login">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="about-nav__login">Login</a>
        @endauth
    </div>
</header>

<main>
{{-- ======================= PROSES PEMBUATAN WEBSITE ======================= --}}
<section class="about-process" id="proses">
    <div class="wrap">
        <div class="about-head reveal">
            <h1>Proses Pembuatan Website</h1>
            <p>Sistem Informasi Dashboard Monitoring IKPA KPPN Solok</p>
        </div>

        <div class="about-intro reveal">
            <p>
                <b>Dashboard IKPA</b> dibangun untuk membantu KPPN Solok memantau perkembangan Indikator Kinerja
                Pelaksanaan Anggaran setiap satuan kerja, yang sebelumnya diolah manual dari beberapa file Excel.
                Website ini dikembangkan oleh <b>Kelompok 6 Program Studi Sistem Informasi, Fakultas Sains dan Teknologi,
                UIN Imam Bonjol Padang</b> dengan metode <b>Agile Scrum</b>, dari September hingga Desember 2026.
            </p>
        </div>

        <ol class="timeline">
            @foreach ($tahapan as $i => [$ikon, $judul, $tanggal, $isi, $fotoList, $fit])
                <li class="timeline__item {{ $i % 2 ? 'timeline__item--right' : 'timeline__item--left' }}">
                    <span class="timeline__dot" aria-hidden="true"><i class="bi {{ $ikon }}"></i></span>
                    <article class="timeline__card reveal">
                        <div class="timeline__media {{ $fit === 'contain' ? 'timeline__media--diagram' : '' }}">
                            @if (count($fotoList))
                                <a href="{{ asset('assets/img/proses/' . $fotoList[0]) }}" target="_blank" rel="noopener" data-main-link>
                                    <img src="{{ asset('assets/img/proses/' . $fotoList[0]) }}" alt="{{ $judul }}" loading="lazy" data-main-img>
                                </a>
                            @else
                                <i class="bi {{ $ikon }}" aria-hidden="true"></i>
                            @endif
                            <span class="timeline__step">Tahap {{ $i + 1 }}</span>
                        </div>
                        @if (count($fotoList) > 1)
                            <div class="timeline__thumbs" role="group" aria-label="Foto {{ $judul }}">
                                @foreach ($fotoList as $n => $f)
                                    <button type="button" class="{{ $n === 0 ? 'is-active' : '' }}" data-src="{{ asset('assets/img/proses/' . $f) }}" aria-label="Tampilkan foto {{ $n + 1 }}" aria-pressed="{{ $n === 0 ? 'true' : 'false' }}">
                                        <img src="{{ asset('assets/img/proses/' . $f) }}" alt="" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                        <span class="timeline__date"><i class="bi bi-calendar-event"></i> {!! $tanggal !!}</span>
                        <h2>{{ $judul }}</h2>
                        <p>{{ $isi }}</p>
                    </article>
                </li>
            @endforeach
        </ol>
    </div>
</section>

{{-- ============================ TIM PENGEMBANG ============================ --}}
<section class="about-team" id="developer">
    <div class="wrap">
        <div class="about-head about-head--dev reveal">
            <h2>Website Developer</h2>
            <p>Tim Pengembang Sistem Informasi Dashboard IKPA KPPN Solok</p>
        </div>

        <article class="mentor reveal">
            <div class="mentor__photo">
                <img src="{{ asset('assets/img/tim/teguh.png') }}" alt="Foto Muhammad Teguh Brillian" width="200" height="188" loading="lazy">
            </div>
            <div class="mentor__text">
                <span class="mentor__label"><i class="bi bi-mortarboard-fill"></i> Dosen Pengampu</span>
                <h3>Muhammad Teguh Brillian, M.T.I</h3>
                <p>Dosen pengampu mata kuliah Proyek Sistem Informasi yang mendampingi pembuatan website Dashboard IKPA.</p>
                <a class="mentor__link" href="https://id.linkedin.com/in/teguh-brillian" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i> LinkedIn</a>
            </div>
        </article>

        <div class="dev-grid reveal">
            @foreach ($timPembuat as [$foto, $nama, $peran, $nim, $linkedin])
                <article class="dev" tabindex="0" aria-label="{{ $nama }}, {{ $peran }}">
                    <img class="dev__photo" src="{{ asset('assets/img/tim/' . $foto) }}" alt="Foto {{ $nama }}" loading="lazy">
                    <div class="dev__info">
                        <h3>{{ $nama }}</h3>
                        <span>{{ $peran }} &middot; NIM {{ $nim }}</span>
                        <div class="dev__social">
                            @if ($linkedin)
                                <a href="{{ $linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn {{ $nama }}"><i class="bi bi-linkedin"></i></a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

    </div>
</section>
</main>

<footer class="about-footer">
    <div class="wrap about-footer__bar">
        <small>&copy; {{ date('Y') }} <b>{{ config('ikpa.name') }}</b>. Seluruh hak cipta dilindungi.</small>
        <a href="{{ route('landing') }}"><i class="bi bi-arrow-left"></i> Kembali ke Halaman Utama</a>
    </div>
</footer>

<script>
    // Galeri kecil di tiap tahap: klik thumbnail untuk mengganti foto utama
    document.querySelectorAll('.timeline__thumbs button').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var card = btn.closest('.timeline__card');
            card.querySelector('[data-main-img]').src = btn.dataset.src;
            card.querySelector('[data-main-link]').href = btn.dataset.src;
            card.querySelectorAll('.timeline__thumbs button').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
                b.setAttribute('aria-pressed', b === btn ? 'true' : 'false');
            });
        });
    });

    (function () {
        var el = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) { el.forEach(function (e) { e.classList.add('show'); }); return; }
        var io = new IntersectionObserver(function (en) {
            en.forEach(function (x) { if (x.isIntersecting) { x.target.classList.add('show'); io.unobserve(x.target); } });
        }, { threshold: 0, rootMargin: '0px 0px -40px 0px' });
        el.forEach(function (e) { io.observe(e); });
    })();
</script>
</body>
</html>
