<nav class="app-header navbar navbar-expand bg-white border-bottom shadow-sm" role="banner">
    <div class="container-fluid">
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <button class="nav-link text-secondary" data-widget="pushmenu" aria-label="Buka/tutup navigasi" aria-expanded="false" aria-controls="primary-navigation">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </li>
            <li class="nav-item d-none d-md-block ms-2">
                <span class="fw-semibold text-dark">Sistem Informasi Manajemen Dosen & Mahasiswa</span>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center gap-2">
            <li class="nav-item dropdown">
                <button class="nav-link dropdown-toggle d-flex align-items-center gap-2 text-dark" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu akun">
                    <span class="rounded-circle text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.85rem; background-color: #059669;">{{ strtoupper(substr(Auth::user()?->name ?? 'U', 0, 1)) }}</span>
                    <span class="d-none d-md-inline fw-semibold text-truncate text-dark" style="max-width: 150px;">{{ Auth::user()?->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 py-2" style="min-width: 220px;">
                    <li class="px-3 py-2 border-bottom"><div class="fw-semibold text-dark">{{ Auth::user()?->name }}</div><small class="text-muted text-break">{{ Auth::user()?->email }}</small></li>
                    <li><a class="dropdown-item py-2 d-flex align-items-center gap-2" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear text-secondary"></i> Profil Saya</a></li>
                    <li><hr class="dropdown-divider my-1"></li>
                    <li><form method="POST" action="{{ route('logout') }}" class="m-0"><button type="submit" class="dropdown-item py-2 d-flex align-items-center gap-2 text-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>@csrf</form></li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
