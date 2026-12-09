{{-- Mahasiswa Dashboard Partial — expects $totalMahasiswa, $totalMahasiswaAktif, $totalMahasiswaNonaktif, $totalMahasiswaCuti, $mahasiswaPerJurusan, $mahasiswaPerFakultas, $tahunAkademik, $semester --}}
@php
    $t = $totalMahasiswa ?? 0; $ta = $totalMahasiswaAktif ?? 0; $tn = $totalMahasiswaNonaktif ?? 0; $tc = $totalMahasiswaCuti ?? 0;
    $taLbl = $tahunAkademik ?? 'Semua Tahun';
    $smLbl = $semester ? 'Semester ' . $semester : 'Semua Semester';
    $filterUrl = url()->current() . '?' . http_build_query(array_filter(['scope' => 'mahasiswa', 'tahun_akademik' => $tahunAkademik ?? null, 'semester' => $semester ?? null]));
@endphp

<div class="dashboard-section" id="mahasiswa-section">
    <header class="dashboard-section-head">
        <div>
            <h2>Mahasiswa</h2>
            <p class="text-muted small">Tahun: {{ $taLbl }} • {{ $smLbl }}</p>
        </div>
        <form method="GET" action="{{ route('dashboard.index') }}" class="row g-2 align-items-end" aria-label="Filter data mahasiswa">
            <input type="hidden" name="scope" value="mahasiswa">
            <div class="col-auto">
                <label for="ta-mhs" class="visually-hidden">Tahun akademik</label>
                <select id="ta-mhs" name="tahun_akademik" class="form-select form-select-sm">
                    <option value="">Semua Tahun</option>
                    @foreach($tahunList ?? [] as $taOpt)
                        <option value="{{ $taOpt }}" {{ ($tahunAkademik ?? '') == $taOpt ? 'selected' : '' }}>{{ $taOpt }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <label for="sm-mhs" class="visually-hidden">Semester</label>
                <select id="sm-mhs" name="semester" class="form-select form-select-sm">
                    <option value="">Semua Semester</option>
                    @for($s=1; $s<=14; $s++)
                        <option value="{{ $s }}" {{ ($semester ?? '') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
            </div>
            <div class="col-auto">
                <a href="{{ route('mahasiswa.index', array_filter(['tahun_akademik' => $tahunAkademik ?? null, 'semester' => $semester ?? null])) }}" class="btn btn-sm btn-outline-secondary">Lihat Data</a>
            </div>
        </form>
    </header>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <x-x-small-box title="Total Mahasiswa" :value="$t" subtitle="Tercatat di sistem" icon="bi-people" variant="primary" :url="$filterUrl" linkText="Lihat detail" />
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <x-x-small-box title="Mahasiswa Aktif" :value="$ta" subtitle="Status aktif" icon="bi-person-check" variant="success" />
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <x-x-small-box title="Mahasiswa Nonaktif" :value="$tn" subtitle="Status tidak aktif" icon="bi-person-x" variant="danger" />
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <x-x-small-box title="Mahasiswa Cuti" :value="$tc" subtitle="Sedang cuti akademik" icon="bi-calendar-minus" variant="warning" />
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-lg-6">
            <div class="card chart-card h-100">
                <div class="card-header border-0"><h3 class="card-title mb-0">Sebaran per Program Studi</h3></div>
                <div class="card-body">
                    <div class="position-relative" style="height: 280px;">
                        <canvas id="jurusanChart" aria-label="Grafik batang jumlah mahasiswa per program studi"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card chart-card h-100">
                <div class="card-header border-0"><h3 class="card-title mb-0">Sebaran per Fakultas</h3></div>
                <div class="card-body">
                    <div class="position-relative" style="height: 280px;">
                        <canvas id="fakultasChart" aria-label="Grafik donat sebaran mahasiswa per fakultas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
