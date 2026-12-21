@extends('layouts.app')
@section('title', 'Dashboard - ' . config('ikpa.name'))

@section('content')

    <!-- ==================== JUDUL HALAMAN ==================== -->
    <header class="page-head">
        <h1 class="page-title">Ringkasan nilai IKPA satker</h1>
        <p class="page-lede">Pilih tahun, periode, BA atau satker, lalu tekan Tampilkan.</p>
    </header>

    <!-- ==================== FILTER BAR ==================== -->
    <form method="get" class="filter-card" aria-label="Filter data IKPA">
        <div class="row g-3 align-items-end">
            <div class="col-6 col-md-2">
                <label class="form-label" for="filterTahun">Tahun</label>
                <select name="tahun" id="filterTahun" class="form-select">
                    <option value="">Semua Tahun</option>
                    @foreach ($filterOptions['tahun'] as $opt)
                        <option value="{{ $opt['value'] }}" {{ ($filters['tahun'] == $opt['value']) ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="filterPeriode">Periode</label>
                <select name="periode" id="filterPeriode" class="form-select">
                    <option value="">Semua Periode</option>
                    @foreach ($filterOptions['periode'] as $opt)
                        <option value="{{ $opt['value'] }}" {{ (($filters['periode'] ?? '') === $opt['value']) ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="filterBa">Kode BA</label>
                <select name="ba" id="filterBa" class="form-select">
                    <option value="">Semua BA</option>
                    @foreach ($filterOptions['ba'] as $opt)
                        <option value="{{ $opt['value'] }}" {{ (($filters['ba'] ?? '') === $opt['value']) ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="filterSatker">Kode Satker</label>
                <select name="satker" id="filterSatker" class="form-select">
                    <option value="">Semua Satker</option>
                    @foreach ($filterOptions['satker'] as $opt)
                        <option value="{{ $opt['value'] }}" {{ (($filters['satker'] ?? '') === $opt['value']) ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search" aria-hidden="true"></i> Tampilkan
                </button>
            </div>
        </div>
    </form>

<!-- ==================== INDIKATOR PENGINGAT IKPA ==================== -->

@php
    $kategoriTampilan = [
        'A' => [
            'nama' => 'Sangat Baik',
            'rentang' => '95 - 100',
            'kelas' => 'status-a',
            'keterangan' => 'Kinerja sangat baik',
        ],
        'B' => [
            'nama' => 'Baik',
            'rentang' => '89 - kurang dari 95',
            'kelas' => 'status-b',
            'keterangan' => 'Kinerja baik',
        ],
        'C' => [
            'nama' => 'Cukup',
            'rentang' => '70 - kurang dari 89',
            'kelas' => 'status-c',
            'keterangan' => 'Perlu perhatian',
        ],
        'D' => [
            'nama' => 'Kurang',
            'rentang' => 'Di bawah 70',
            'kelas' => 'status-d',
            'keterangan' => 'Prioritas evaluasi',
        ],
    ];
@endphp

<section aria-labelledby="judulPengingat">

    <div class="section-head d-flex justify-content-between align-items-end gap-3">
        <div>
            <h2 class="section-title" id="judulPengingat">Indikator Pengingat IKPA</h2>
            <p class="section-note">
                Jumlah satker per kategori nilai akhir. Pilih kategori untuk melihat daftar satker dan rincian evaluasinya.
            </p>
        </div>

        <span class="status-chip neutral text-nowrap">
            <span class="num">{{ $kategoriPengingat['total'] }}</span>&nbsp;satker
        </span>
    </div>

    @if ($kategoriPengingat['total'] > 0)

        <!-- PEMILIH KATEGORI -->
        <div class="kategori-grid">
            @foreach ($kategoriTampilan as $kode => $meta)
                <button
                    type="button"
                    class="kategori-tile ikpa-category-button {{ $meta['kelas'] }}"
                    data-kategori-toggle="{{ $kode }}"
                    aria-expanded="false"
                    aria-controls="panelKategori{{ $kode }}"
                >
                    <span class="kategori-tile__head">
                        <span>{{ $kode }} · {{ $meta['nama'] }}</span>
                        <i class="bi bi-chevron-down" aria-hidden="true"></i>
                    </span>
                    <span class="kategori-tile__value">
                        {{ $kategoriPengingat[$kode] }}<small>satker</small>
                    </span>
                    <span class="kategori-tile__range">
                        Nilai {{ $meta['rentang'] }} · {{ $meta['keterangan'] }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- PESAN PENGINGAT -->
        @if ($kategoriPengingat['C'] > 0 || $kategoriPengingat['D'] > 0)
            <div class="notice {{ $kategoriPengingat['D'] > 0 ? 'status-d' : 'status-c' }}" role="status">
                <i class="bi bi-bell-fill" aria-hidden="true"></i>
                <div>
                    <strong>Pengingat IKPA:</strong>
                    Terdapat
                    <strong>
                        {{ $kategoriPengingat['C'] + $kategoriPengingat['D'] }}
                        satker
                    </strong>
                    yang memerlukan perhatian.

                    @if ($kategoriPengingat['D'] > 0)
                        <span class="text-status fw-semibold">
                            {{ $kategoriPengingat['D'] }} satker kategori D
                            menjadi prioritas evaluasi.
                        </span>
                    @endif
                </div>
            </div>
        @else
            <div class="notice status-a" role="status">
                <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
                <div>
                    Tidak terdapat satker kategori C maupun D
                    berdasarkan filter yang dipilih.
                </div>
            </div>
        @endif

        <!-- DAFTAR SATKER BERDASARKAN KATEGORI -->
        @foreach ($kategoriTampilan as $kode => $meta)

            <div
                class="ikpa-category-panel kategori-panel {{ $meta['kelas'] }} d-none"
                data-kategori-panel="{{ $kode }}"
                id="panelKategori{{ $kode }}"
            >
                <div class="kategori-panel__head">
                    <div>
                        <h3 class="kategori-panel__title text-status">
                            Daftar Satker Kategori {{ $kode }} - {{ $meta['nama'] }}
                        </h3>
                        <p class="section-note mb-0">
                            Klik nama satker untuk melihat rincian evaluasi.
                        </p>
                    </div>

                    <span class="status-chip text-nowrap">
                        {{ count($daftarSatkerKategori[$kode]) }}&nbsp;satker
                    </span>
                </div>

                @if (count($daftarSatkerKategori[$kode]) > 0)

                    <div class="table-responsive">
                        <table class="table table-hover align-middle data-table">
                            <thead>
                                <tr>
                                    <th class="col-no">No.</th>
                                    <th>Kode Satker</th>
                                    <th>Nama Satker</th>
                                    <th class="text-end">Nilai Akhir</th>
                                    <th class="text-center">Kategori</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($daftarSatkerKategori[$kode] as $index => $satkerItem)
                                    <tr>
                                        <td class="col-no">{{ $index + 1 }}</td>
                                        <td class="col-kode">{{ $satkerItem['kode_satker'] }}</td>

                                        <td>
                                            <details class="satker-detail">
                                                <summary>
                                                    {{ $satkerItem['nama_satker'] }}
                                                </summary>

                                                <!-- DETAIL EVALUASI SATKER -->
                                                <div class="satker-detail__body">

                                                    <div class="row g-3">
                                                        <div class="col-md-6">
                                                            <span class="satker-detail__label">Nama Satker</span>
                                                            <span class="satker-detail__value">
                                                                {{ $satkerItem['nama_satker'] }}
                                                            </span>
                                                        </div>

                                                        <div class="col-6 col-md-3">
                                                            <span class="satker-detail__label">Kode Satker</span>
                                                            <span class="satker-detail__value num">
                                                                {{ $satkerItem['kode_satker'] }}
                                                            </span>
                                                        </div>

                                                        <div class="col-6 col-md-3">
                                                            <span class="satker-detail__label">Nilai Akhir</span>
                                                            <span class="satker-detail__score text-status">
                                                                {{ number_format($satkerItem['nilai_akhir'], 2, ',', '.') }}
                                                            </span>
                                                        </div>
                                                    </div>

                                                    <!-- TIGA ASPEK -->
                                                    <h4 class="satker-detail__h">
                                                        Ringkasan Tiga Aspek Penilaian
                                                    </h4>
                                                    <p class="panel-sub mb-2">Nilai kontribusi berbobot.</p>

                                                    <div class="aspek-row">
                                                        @foreach ([
                                                            'Perencanaan' => 'Kualitas Perencanaan Anggaran',
                                                            'Pelaksanaan' => 'Kualitas Pelaksanaan Anggaran',
                                                            'Hasil' => 'Kualitas Hasil Pelaksanaan Anggaran',
                                                        ] as $aspekKey => $aspekNama)
                                                            <div>
                                                                <span class="satker-detail__label">{{ $aspekNama }}</span>
                                                                <span class="aspek-row__value">
                                                                    {{ number_format($satkerItem['aspek'][$aspekKey], 2, ',', '.') }}
                                                                </span>
                                                            </div>
                                                        @endforeach
                                                    </div>

                                                    <!-- TUJUH INDIKATOR -->
                                                    <h4 class="satker-detail__h">
                                                        Rincian Tujuh Indikator IKPA
                                                    </h4>

                                                    <div class="table-responsive">
                                                        <table class="table table-sm table-bordered align-middle indikator-table mb-0">
                                                            <thead class="table-light">
                                                                <tr>
                                                                    <th>Aspek</th>
                                                                    <th>Indikator</th>
                                                                    <th class="text-end">Nilai</th>
                                                                    <th class="text-end">Bobot</th>
                                                                    <th class="text-end">Kontribusi</th>
                                                                </tr>
                                                            </thead>

                                                            <tbody>
                                                                @foreach ($satkerItem['indikator'] as $indikator)
                                                                    @php
                                                                        $nilaiTerendah = min(
                                                                            array_column($satkerItem['indikator'], 'nilai')
                                                                        );
                                                                    @endphp

                                                                    <tr class="{{ $indikator['nilai'] == $nilaiTerendah ? 'is-lowest' : '' }}">
                                                                        <td>{{ $indikator['aspek'] }}</td>

                                                                        <td>
                                                                            {{ $indikator['nama'] }}

                                                                            @if ($indikator['nilai'] == $nilaiTerendah)
                                                                                <span class="status-chip status-c ms-1">
                                                                                    Nilai terendah
                                                                                </span>
                                                                            @endif
                                                                        </td>

                                                                        <td class="text-end fw-semibold">
                                                                            {{ number_format($indikator['nilai'], 2, ',', '.') }}
                                                                        </td>

                                                                        <td class="text-end">
                                                                            {{ $indikator['bobot'] }}%
                                                                        </td>

                                                                        <td class="text-end">
                                                                            {{ number_format($indikator['kontribusi'], 2, ',', '.') }}
                                                                        </td>
                                                                    </tr>
                                                                @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>

                                                    <p class="satker-detail__foot">
                                                        <i class="bi bi-info-circle me-1" aria-hidden="true"></i>
                                                        Indikator dengan nilai paling rendah ditandai
                                                        untuk membantu proses evaluasi.
                                                        Penanda ini bukan otomatis berarti indikator
                                                        tidak memenuhi target resmi.
                                                    </p>

                                                </div>
                                            </details>
                                        </td>

                                        <td class="text-end col-nilai">
                                            {{ number_format($satkerItem['nilai_akhir'], 2, ',', '.') }}
                                        </td>

                                        <td class="text-center">
                                            <span class="status-chip">
                                                {{ $kode }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @else
                    <div class="notice-empty">
                        Tidak ada satker dalam kategori {{ $kode }}
                        berdasarkan filter yang dipilih.
                    </div>
                @endif
            </div>

        @endforeach

    @else
        <div class="notice-empty">
            Belum terdapat data IKPA untuk filter yang dipilih.
        </div>
    @endif

</section>

<!-- ==================== AKHIR INDIKATOR PENGINGAT ==================== -->

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tombolKategori = document.querySelectorAll('[data-kategori-toggle]');
    const panelKategori = document.querySelectorAll('[data-kategori-panel]');

    tombolKategori.forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            const kategori = this.dataset.kategoriToggle;
            const panelAktif = document.querySelector(
                '[data-kategori-panel="' + kategori + '"]'
            );

            const sedangTerbuka = !panelAktif.classList.contains('d-none');

            panelKategori.forEach(function (panel) {
                panel.classList.add('d-none');
            });

            tombolKategori.forEach(function (item) {
                item.setAttribute('aria-expanded', 'false');
            });

            if (!sedangTerbuka) {
                panelAktif.classList.remove('d-none');
                this.setAttribute('aria-expanded', 'true');

                panelAktif.scrollIntoView({
                    behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
                    block: 'nearest'
                });
            }
        });
    });
});
</script>
@endpush


    <!-- ==================== GRAFIK: TREN & KOMPOSISI ==================== -->
    <section aria-labelledby="judulTren">
        <div class="section-head">
            <h2 class="section-title" id="judulTren">Tren dan komposisi nilai</h2>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <div>
                            <h3 class="panel-title mb-0">Perkembangan Nilai IKPA per Bulan</h3>
                            <p class="panel-sub">Skala 0–100</p>
                        </div>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartPerkembangan"
                                data-filename="perkembangan-nilai-ikpa"
                                aria-label="Unduh grafik perkembangan nilai sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap chart">
                        <canvas id="chartPerkembangan" role="img" aria-label="Grafik garis perkembangan nilai IKPA per bulan"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <div>
                            <h3 class="panel-title mb-0">Kontribusi Tiga Aspek</h3>
                            <p class="panel-sub">Nilai akhir tiap aspek, bobot dalam kurung</p>
                        </div>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartKontribusiAspek"
                                data-filename="kontribusi-tiga-aspek"
                                aria-label="Unduh grafik kontribusi tiga aspek sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap donut-wrap">
                        <canvas id="chartKontribusiAspek" role="img" aria-label="Grafik donat kontribusi tiga aspek"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== GRAFIK: SEBARAN ==================== -->
    <section aria-labelledby="judulSebaran">
        <div class="section-head">
            <h2 class="section-title" id="judulSebaran">Indikator dan sebaran nilai</h2>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <div>
                            <h3 class="panel-title mb-0">Rata-rata Tiap Indikator</h3>
                            <p class="panel-sub">Skala 0–100</p>
                        </div>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartRataIndikator"
                                data-filename="rata-rata-indikator"
                                aria-label="Unduh grafik rata-rata indikator sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap">
                        <canvas id="chartRataIndikator" role="img" aria-label="Grafik batang rata-rata tiap indikator"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <div>
                            <h3 class="panel-title mb-0">Distribusi Nilai Satker</h3>
                            <p class="panel-sub">Jumlah satker berdasarkan rentang perolehan Nilai Akhir</p>
                        </div>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartDistribusiNilai"
                                data-filename="distribusi-nilai-satker"
                                aria-label="Unduh grafik distribusi nilai sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap">
                        <canvas id="chartDistribusiNilai" role="img" aria-label="Grafik batang distribusi nilai satker"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== GRAFIK: TOP 10 & BOTTOM 10 ==================== -->
    <section aria-labelledby="judulPeringkat" class="mb-2">
        <div class="section-head">
            <h2 class="section-title" id="judulPeringkat">Peringkat satker</h2>
            <p class="section-note">Warna batang mengikuti kategori nilai A, B, C dan D.</p>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <h3 class="panel-title mb-0">10 Satker Terbaik</h3>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartTop10Terbaik"
                                data-filename="10-satker-terbaik"
                                aria-label="Unduh grafik 10 satker terbaik sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap">
                        <canvas id="chartTop10Terbaik" role="img" aria-label="Grafik 10 satker dengan nilai tertinggi"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <div class="panel-title-row">
                        <h3 class="panel-title mb-0">10 Satker Terbawah</h3>
                        <button type="button"
                                class="btn btn-outline-secondary btn-sm btn-download-chart"
                                data-canvas="chartTop10Terbawah"
                                data-filename="10-satker-terbawah"
                                aria-label="Unduh grafik 10 satker terbawah sebagai PNG"
                                title="Unduh PNG">
                            <i class="bi bi-download" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="chart-canvas-wrap">
                        <canvas id="chartTop10Terbawah" role="img" aria-label="Grafik 10 satker dengan nilai terendah"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

{{-- Data untuk grafik dikirim ke JavaScript melalui variabel global --}}
@push('scripts')
<script>
    const DATA_PERKEMBANGAN = @json($perkembangan);
    const DATA_RATA_INDIKATOR = @json($rataRataInd);
    const DATA_KONTRIBUSI_ASPEK = @json($kontribusiAspek);
    const DATA_DISTRIBUSI_NILAI = @json($distribusiNilai);
    const DATA_TOP10_TERBAIK = @json($top10Terbaik);
    const DATA_TOP10_TERBAWAH = @json($top10Terbawah);
</script>

<script src="{{ asset('assets/js/dashboard.js') }}?v=2"></script>

{{-- Tombol download grafik sebagai PNG (bekerja langsung pada elemen canvas Chart.js) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-download-chart').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const canvasId = btn.getAttribute('data-canvas');
            const filename = btn.getAttribute('data-filename') || 'grafik';
            const canvas = document.getElementById(canvasId);

            if (!canvas) {
                alert('Grafik tidak ditemukan.');
                return;
            }

            // Canvas sementara dengan latar putih supaya area transparan tidak jadi hitam
            const tempCanvas = document.createElement('canvas');
            tempCanvas.width = canvas.width;
            tempCanvas.height = canvas.height;

            const ctx = tempCanvas.getContext('2d');
            ctx.fillStyle = '#ffffff';
            ctx.fillRect(0, 0, tempCanvas.width, tempCanvas.height);
            ctx.drawImage(canvas, 0, 0);

            const link = document.createElement('a');
            link.href = tempCanvas.toDataURL('image/png', 1.0);
            link.download = filename + '.png';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    });
});
</script>
@endpush
