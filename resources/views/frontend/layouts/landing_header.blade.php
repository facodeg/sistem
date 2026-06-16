<nav class="navbar navbar-expand-lg pupr-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <div class="brand-logo">
                <img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR">
            </div>
            <div class="brand-text">
                SIPENTA
                <small>Dinas Pekerjaan Umum Kabupaten Bogor</small>
            </div>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#puprNav">
            <i class="bi bi-list fs-3"></i>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="puprNav">
            <ul class="navbar-nav align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}"><i class="bi bi-house-door me-1"></i> Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('katalog.alat') ? 'active' : '' }}" href="{{ route('katalog.alat') }}"><i class="bi bi-truck me-1"></i> Kendaraan &amp; Alat Berat</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('katalog.lab') ? 'active' : '' }}" href="{{ route('katalog.lab') }}"><i class="bi bi-droplet-half me-1"></i> Laboratorium Sipil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('portal.pemohon.*') ? 'active' : '' }}" href="{{ route('portal.pemohon.index') }}"><i class="bi bi-search me-1"></i> Cek Status</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn-login" href="{{ route('login.home') }}">Masuk</a>
                </li>
                <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                    <a class="btn-register" href="{{ route('login.home') }}">Daftar</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
