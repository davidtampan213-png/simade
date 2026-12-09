{{-- Dosen Dashboard Partial — expects legacy $totalDosen, $totalDosenAktif, $totalDosenNonaktif, $totalPenelitian, $totalPembelajaran, $totalSks, $kinerjaPerKategori and chart collections --}}
@php
    $kinerjaMap = ($kinerjaPerKategori ?? collect())->keyBy('kategori');
    $totalKinerja = ($kinerjaPerKategori ?? collect())->sum('total');
    $sangatBaik = $kinerjaMap->get('Sangat Baik')?->total ?? 0;
@endphp

<div class="dashboard-section" id="dosen-section">
    <header class="dashboard-section-head">
        <div>
            <h2>Dosen</h2>
            <p class="text-muted small">Profil, penelitian, pembelajaran, dan kinerja.</p>
        </div>
        @if(Auth::user()?->isAdmin())
            <a href="{{ route('dosen.index') }}" class="btn btn-sm btn-outline-secondary">Lihat Data Dosen</a>
        @endif
    </header>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Total Dosen" :value="$totalDosen ?? 0" subtitle="Dosen terdaftar" icon="bi-briefcase" variant="primary" /></div>
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Dosen Aktif" :value="$totalDosenAktif ?? 0" subtitle="Status aktif bertugas" icon="bi-person-check" variant="success" /></div>
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Dosen Nonaktif" :value="$totalDosenNonaktif ?? 0" subtitle="Status tidak aktif" icon="bi-person-x" variant="danger" /></div>
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Total Penelitian" :value="$totalPenelitian ?? 0" subtitle="Publikasi dan riset tercatat" icon="bi-lightbulb" variant="info" /></div>
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Total Mata Kuliah" :value="$totalPembelajaran ?? 0" :subtitle="($totalSks ?? 0) . ' SKS total'" icon="bi-book" variant="warning" /></div>
        <div class="col-12 col-sm-6 col-lg-4"><x-x-small-box title="Kinerja Sangat Baik" :value="$sangatBaik" :subtitle="'dari ' . $totalKinerja . ' penilaian'" icon="bi-award" variant="success" /></div>
    </div>

    <div class="row g-3">
        @foreach([
            ['dosenJurusanChart', 'Dosen per Jurusan', 'Grafik donat jumlah dosen per jurusan'],
            ['dosenJabatanChart', 'Dosen per Jabatan', 'Grafik batang jumlah dosen per jabatan'],
            ['kinerjaKategoriChart', 'Distribusi Kinerja Dosen', 'Grafik donat distribusi kinerja dosen'],
            ['dosenStatusChart', 'Dosen per Status', 'Grafik batang jumlah dosen per status'],
        ] as [$chartId, $chartTitle, $chartLabel])
            <div class="col-12 col-lg-6">
                <div class="card chart-card h-100">
                    <div class="card-header border-0"><h3 class="card-title mb-0">{{ $chartTitle }}</h3></div>
                    <div class="card-body"><div class="position-relative" style="height: 260px;"><canvas id="{{ $chartId }}" aria-label="{{ $chartLabel }}"></canvas></div></div>
                </div>
            </div>
        @endforeach
    </div>
</div>
