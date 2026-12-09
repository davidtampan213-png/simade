@php
    $user = Auth::user();
    $canMahasiswa = $user && method_exists($user, 'hasAccess') ? $user->hasAccess('mahasiswa') : in_array($user?->role, ['admin', 'dosen']);
    $canDosen = $user && method_exists($user, 'hasAccess') ? $user->hasAccess('dosen') : $user?->isAdmin();
    $dashboardUrl = route('dashboard');
@endphp

<aside class="app-sidebar" data-bs-theme="light" aria-label="Navigasi utama" id="primary-navigation">
    <div class="sidebar-brand">
        <span class="brand-mark" aria-hidden="true">S</span>
        <span><strong>SIMADE</strong><small>UNSIQ</small></span>
    </div>
    <div class="sidebar-wrapper">
        <nav>
            <ul class="nav sidebar-menu flex-column px-2" role="list">
                <li class="nav-item"><a href="{{ $dashboardUrl }}" class="nav-link {{ request()->routeIs('dashboard.*') ? 'active' : '' }}"><i class="bi bi-grid-1x2"></i><span>Ringkasan</span></a></li>

                @if($canMahasiswa)
                    <li class="nav-item nav-group">
                        <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('mahasiswa.*') ? 'true' : 'false' }}" aria-controls="nav-mahasiswa"><span><i class="bi bi-mortarboard"></i> Mahasiswa</span><i class="bi bi-chevron-down group-chevron"></i></button>
                        <ul id="nav-mahasiswa" class="nav-group-list {{ request()->routeIs('mahasiswa.*') ? '' : 'is-collapsed' }}" role="list">
                            <li><a href="{{ route('mahasiswa.index') }}" class="nav-link {{ request()->routeIs('mahasiswa.index', 'mahasiswa.create', 'mahasiswa.edit', 'mahasiswa.show') ? 'active' : '' }}">Data Mahasiswa</a></li>
                            <li><a href="{{ route('mahasiswa.laporan') }}" class="nav-link {{ request()->routeIs('mahasiswa.laporan*') ? 'active' : '' }}">Laporan Mahasiswa</a></li>
                        </ul>
                    </li>
                @endif

                @if($canDosen)
                    <li class="nav-item nav-group">
                        <button type="button" class="nav-group-toggle" aria-expanded="{{ request()->routeIs('dosen.*', 'penelitian.*', 'pembelajaran.*', 'kinerja.*') ? 'true' : 'false' }}" aria-controls="nav-dosen"><span><i class="bi bi-person-workspace"></i> Dosen</span><i class="bi bi-chevron-down group-chevron"></i></button>
                        <ul id="nav-dosen" class="nav-group-list {{ request()->routeIs('dosen.*') ? '' : 'is-collapsed' }}" role="list">
                            @if($user?->isAdmin())
                                <li><a href="{{ route('dosen.index') }}" class="nav-link {{ request()->routeIs('dosen.*') ? 'active' : '' }}">Data Dosen</a></li>
                            @else
                                <li><a href="{{ route('dashboard', ['scope' => 'dosen']) }}" class="nav-link {{ request('scope') === 'dosen' ? 'active' : '' }}">Ringkasan Pengajaran</a></li>
                            @endif
                        </ul>
                    </li>
                @endif
            </ul>
        </nav>
    </div>
    <div class="sidebar-account">
        <span class="account-initial">{{ strtoupper(substr($user?->name ?? 'U', 0, 1)) }}</span>
        <span><strong>{{ $user?->name ?? 'Pengguna' }}</strong><small>{{ $user?->email ?? '' }}</small></span>
    </div>
</aside>
<div class="sidebar-overlay" aria-hidden="true"></div>
