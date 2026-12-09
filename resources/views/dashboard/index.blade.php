<x-adminlte-layout>
    @php
        $scope = $scope ?? request('scope', 'all');
        $showMahasiswa = $showMahasiswa ?? in_array($scope, ['all', 'mahasiswa'], true);
        $showDosen = $showDosen ?? in_array($scope, ['all', 'dosen'], true);
        $canMahasiswa = Auth::user() && method_exists(Auth::user(), 'hasAccess') ? Auth::user()->hasAccess('mahasiswa') : true;
        $canDosen = Auth::user() && method_exists(Auth::user(), 'hasAccess') ? Auth::user()->hasAccess('dosen') : true;
    @endphp

    <x-slot name="header">
        <div class="dashboard-heading">
            <div>
                <h1>Ringkasan SIMADE</h1>
                <p>Data mahasiswa dan dosen dalam satu ruang kerja.</p>
            </div>
            <div class="dashboard-scope" role="group" aria-label="Cakupan data">
                @if($canMahasiswa && $canDosen)
                    <a href="{{ url()->current() . '?' . http_build_query(array_filter(['scope' => 'all', 'tahun_akademik' => $tahunAkademik ?? null, 'semester' => $semester ?? null])) }}" class="{{ $scope === 'all' ? 'is-active' : '' }}" aria-current="{{ $scope === 'all' ? 'page' : 'false' }}">Semua</a>
                @endif
                @if($canMahasiswa)<a href="{{ url()->current() . '?' . http_build_query(array_filter(['scope' => 'mahasiswa', 'tahun_akademik' => $tahunAkademik ?? null, 'semester' => $semester ?? null])) }}" class="{{ $scope === 'mahasiswa' ? 'is-active' : '' }}" aria-current="{{ $scope === 'mahasiswa' ? 'page' : 'false' }}">Mahasiswa</a>@endif
                @if($canDosen)<a href="{{ url()->current() . '?' . http_build_query(['scope' => 'dosen']) }}" class="{{ $scope === 'dosen' ? 'is-active' : '' }}" aria-current="{{ $scope === 'dosen' ? 'page' : 'false' }}">Dosen</a>@endif
            </div>
        </div>
    </x-slot>

    <div class="unified-dashboard">
        @if($showMahasiswa && $canMahasiswa)
            @include('dashboard.partials.mahasiswa')
        @endif

        @if($showDosen && $canDosen)
            @include('dashboard.partials.dosen')
        @endif

        @if((! $showMahasiswa || ! $canMahasiswa) && (! $showDosen || ! $canDosen))
            <section class="dashboard-empty" aria-labelledby="empty-dashboard-title">
                <h2 id="empty-dashboard-title">Tidak ada data yang dapat ditampilkan</h2>
                <p>Silakan pilih cakupan lain atau hubungi administrator untuk mendapatkan akses.</p>
            </section>
        @endif
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (!window.Chart) return;
                Chart.defaults.font.family = 'Nunito Sans, sans-serif';
                Chart.defaults.color = '#5f6d66';
                const palette = ['#087f5b', '#49a078', '#80c5a2', '#c8e6d5', '#d9b55a', '#7b9387'];
                const baseOptions = { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, padding: 14 } } } };
                const chart = (id, config) => { const el = document.getElementById(id); if (el) new Chart(el, config); };
                const mahasiswaJurusan = @json($mahasiswaPerJurusan ?? []);
                const mahasiswaFakultas = @json($mahasiswaPerFakultas ?? []);
                const dosenJurusan = @json($dosenPerJurusan ?? []);
                const dosenJabatan = @json($dosenPerJabatan ?? []);
                const kinerja = @json($kinerjaPerKategori ?? []);
                const dosenStatus = @json($dosenPerStatus ?? []);
                chart('jurusanChart', { type: 'bar', data: { labels: mahasiswaJurusan.map(x => x.label || x.jurusan || '-'), datasets: [{ data: mahasiswaJurusan.map(x => x.total), backgroundColor: '#087f5b', borderRadius: 3 }] }, options: { ...baseOptions, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } } } });
                chart('fakultasChart', { type: 'doughnut', data: { labels: mahasiswaFakultas.map(x => x.fakultas || '-'), datasets: [{ data: mahasiswaFakultas.map(x => x.total), backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }] }, options: baseOptions });
                chart('dosenJurusanChart', { type: 'doughnut', data: { labels: dosenJurusan.map(x => x.jurusan || '-'), datasets: [{ data: dosenJurusan.map(x => x.total), backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }] }, options: baseOptions });
                chart('dosenJabatanChart', { type: 'bar', data: { labels: dosenJabatan.map(x => x.jabatan || '-'), datasets: [{ data: dosenJabatan.map(x => x.total), backgroundColor: '#087f5b', borderRadius: 3 }] }, options: { ...baseOptions, indexAxis: 'y', plugins: { legend: { display: false } }, scales: { x: { beginAtZero: true, ticks: { precision: 0 } }, y: { grid: { display: false } } } } });
                chart('kinerjaKategoriChart', { type: 'doughnut', data: { labels: kinerja.map(x => x.kategori || '-'), datasets: [{ data: kinerja.map(x => x.total), backgroundColor: palette, borderWidth: 2, borderColor: '#fff' }] }, options: baseOptions });
                chart('dosenStatusChart', { type: 'bar', data: { labels: dosenStatus.map(x => x.status || '-'), datasets: [{ data: dosenStatus.map(x => x.total), backgroundColor: dosenStatus.map(x => x.status === 'Aktif' ? '#087f5b' : '#c8e6d5'), borderRadius: 3 }] }, options: { ...baseOptions, plugins: { legend: { display: false } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0 } } } } });
            });
        </script>
    @endpush
</x-adminlte-layout>
