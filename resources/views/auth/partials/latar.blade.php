{{-- Latar bersama halaman Login & Register: gelombang, logo, sambutan, foto gedung --}}
    {{-- Dekorasi: gelombang biru di kanan atas --}}
    <svg class="waves" viewBox="0 0 1672 941" preserveAspectRatio="none" aria-hidden="true">
        <defs>
            <linearGradient id="gBright" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#2f8bff"/>
                <stop offset="1" stop-color="#0a55d8"/>
            </linearGradient>
            <linearGradient id="gNavy" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#0a4bc4"/>
                <stop offset="1" stop-color="#012a6e"/>
            </linearGradient>
            <linearGradient id="gPale" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0" stop-color="#e9f2ff"/>
                <stop offset="1" stop-color="#bcd6fb"/>
            </linearGradient>
            <linearGradient id="gHill" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#9ec9ff" stop-opacity=".9"/>
                <stop offset="1" stop-color="#eef5ff" stop-opacity=".95"/>
            </linearGradient>
        </defs>

        {{-- ===== Kanan atas ===== --}}
        <path d="M900 330 C1050 190 1250 100 1420 108 C1540 114 1640 160 1672 190 L1672 400 Z" fill="url(#gHill)"/>
        <path d="M900 235 C1000 175 1100 70 1165 0 L1240 0 C1180 85 1090 170 1015 212 Z" fill="#b4d3ff" opacity=".85"/>
        <path d="M1015 212 C1110 160 1210 70 1285 0 L1545 0 C1430 80 1310 135 1195 172 C1130 192 1070 205 1015 212 Z" fill="url(#gBright)"/>
        <path d="M1105 190 C1260 130 1430 58 1565 0 L1672 0 L1672 200 C1570 128 1430 108 1305 135 C1225 152 1155 172 1105 190 Z" fill="url(#gNavy)"/>
    </svg>

    {{-- Logo Kemenkeu - DJPb - InTrezz --}}
    <div class="brand">
        <img src="{{ asset('assets/img/login/logo-instansi.png') }}" alt="Kementerian Keuangan RI, DJPb, InTrezz">
    </div>

    {{-- Teks sambutan --}}
    <section class="hero">
        <p class="hero__hi">Selamat Datang di</p>
        <h1 class="hero__title">Dashboard <span>IKPA</span></h1>
        <p class="hero__desc">
            Halaman ini untuk petugas yang mengunggah dan mengelola data IKPA.
            Satker cukup melihat nilai di halaman utama, tanpa login.
        </p>
        <a href="{{ route('landing') }}" class="hero__back"><i class="bi bi-arrow-left"></i> Lihat nilai tanpa login</a>
    </section>

    {{-- Foto gedung --}}
    <img class="gedung" src="{{ asset('assets/img/login/gedung-kppn.png') }}" alt="Gedung KPPN">
