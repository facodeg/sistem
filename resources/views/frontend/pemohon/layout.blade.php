<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Portal Pemohon') | PUPR Kabupaten Bogor</title>
<link rel="icon" href="{{ asset('backend/assets/img/favicon/favicon.png') }}">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    :root {
        --pupr-green-900: #064b38;
        --pupr-green-800: #086042;
        --pupr-green-700: #0c7a52;
        --pupr-green-500: #16a368;
        --pupr-green-100: #d9f3e6;
        --pupr-green-050: #effbf4;
        --pupr-blue-900: #36477a;
        --pupr-blue-050: #36477a8c;
        --pupr-orange: #f59e0b;
        --pupr-ink: #10231f;
        --pupr-muted: #697b76;
        --pupr-border: #e4ece8;
    }
    * { box-sizing: border-box; }
    html, body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--pupr-ink); background: #f6faf7; min-height: 100vh; margin: 0; }
    a { text-decoration: none; }

    /* Navbar */
    .pemohon-nav {
        background: #fff;
        border-bottom: 1px solid var(--pupr-border);
        padding: 14px 24px;
        display: flex; align-items: center; gap: 16px;
        position: sticky; top: 0; z-index: 10;
    }
    .pemohon-nav .brand { display: flex; align-items: center; gap: 12px; font-weight: 800; color: var(--pupr-ink); }
    .pemohon-nav .brand .logo {
        width: 40px; height: 40px;
        padding: 1.5px;
        background: linear-gradient(135deg, var(--pupr-green-100), var(--pupr-orange));
        border-radius: 10px; display: grid; place-items: center;
        color: #fff; font-size: 18px;
    }
    .pemohon-nav .brand .logo img {
        width: 32px; height: 32px;
        border-radius: 10px;
        object-fit: cover;
    }
    .pemohon-nav .brand small { display: block; font-weight: 500; font-size: 11px; color: var(--pupr-muted); text-transform: uppercase; letter-spacing: .5px; }
    .pemohon-nav .spacer { flex: 1; }
    .pemohon-nav .nav-link {
        color: var(--pupr-muted); font-weight: 600; font-size: 14px;
        padding: 8px 14px; border-radius: 8px;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .pemohon-nav .nav-link:hover { color: var(--pupr-green-800); background: var(--pupr-green-050); }
    .pemohon-nav .nav-link.active { color: var(--pupr-green-800); background: var(--pupr-green-050); }
    .pemohon-nav .user-dd img,
    .pemohon-nav .user-dd .avatar-fallback {
        width: 36px; height: 36px; border-radius: 50%;
        border: 2px solid var(--pupr-green-100); object-fit: cover;
    }
    .pemohon-nav .user-dd .avatar-fallback {
        background: var(--pupr-green-700); color: #fff;
        display: grid; place-items: center; font-weight: 700; font-size: 14px;
    }

    /* Container */
    .pemohon-container {
        max-width: 1200px; margin: 0 auto; padding: 30px 20px;
    }
    .page-title {
        font-weight: 800; font-size: 26px; margin-bottom: 4px;
    }
    .page-subtitle { color: var(--pupr-muted); margin-bottom: 24px; font-size: 14px; }

    /* Cards */
    .card-plain { background: #fff; border: 1px solid var(--pupr-border); border-radius: 16px; padding: 24px; }
    .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .stat-card { background: #fff; border: 1px solid var(--pupr-border); border-radius: 16px; padding: 20px; }
    .stat-card .label { font-size: 12px; color: var(--pupr-muted); text-transform: uppercase; letter-spacing: .5px; font-weight: 700; }
    .stat-card .value { font-size: 28px; font-weight: 800; margin: 6px 0 4px; }
    .stat-card .icon {
        width: 44px; height: 44px; border-radius: 12px;
        display: grid; place-items: center;
        background: var(--pupr-green-050); color: var(--pupr-green-700);
        font-size: 20px; float: right;
    }

    .alert-incomplete {
        background: #fff7ed;
        border: 1px solid #fde68a;
        color: #854d0e;
        padding: 16px 20px;
        border-radius: 14px;
        margin-bottom: 24px;
        display: flex; align-items: center; gap: 12px;
    }
    .alert-incomplete i { font-size: 24px; color: var(--pupr-orange); }
    .alert-incomplete a { color: #854d0e; font-weight: 800; text-decoration: underline; }

    /* Tabel */
    .tbl-permohonan { width: 100%; border-collapse: collapse; }
    .tbl-permohonan th { text-align: left; padding: 12px; font-size: 12px; text-transform: uppercase; letter-spacing: .5px; color: var(--pupr-muted); border-bottom: 1px solid var(--pupr-border); }
    .tbl-permohonan td { padding: 12px; border-bottom: 1px solid var(--pupr-border); font-size: 14px; vertical-align: top; }
    .tbl-permohonan tr:last-child td { border-bottom: 0; }
    .badge-status {
        display: inline-block; padding: 4px 10px; border-radius: 999px;
        font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px;
    }
    .badge-status.diajukan { background: #dbeafe; color: #1e40af; }
    .badge-status.survey, .badge-status.disurvey { background: #fef3c7; color: #854d0e; }
    .badge-status.verifikasi, .badge-status.diverifikasi { background: #e0e7ff; color: #3730a3; }
    .badge-status.setuju, .badge-status.disetujui_pa { background: #dcfce7; color: #166534; }
    .badge-status.skrd_terbit { background: #cffafe; color: #155e75; }
    .badge-status.lunas, .badge-status.dibayar { background: #bbf7d0; color: #14532d; }
    .badge-status.selesai { background: #e5e7eb; color: #374151; }
    .badge-status.ditolak, .badge-status.batal { background: #fee2e2; color: #991b1b; }

    .btn-primary-pupr {
        background: linear-gradient(135deg, var(--pupr-green-800), var(--pupr-green-500));
        color: #fff; border: 0; padding: 10px 18px; border-radius: 10px;
        font-weight: 700; font-size: 14px;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-primary-pupr:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 8px 16px rgba(12,122,82,.25); }

    .btn-outline-pupr {
        background: #fff; color: var(--pupr-green-800); border: 1.5px solid var(--pupr-green-500);
        padding: 10px 18px; border-radius: 10px;
        font-weight: 700; font-size: 14px;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-outline-pupr:hover { background: var(--pupr-green-050); color: var(--pupr-green-900); }

    .form-label { font-weight: 600; font-size: 13px; color: var(--pupr-ink); margin-bottom: 6px; }
    .form-control, .form-select {
        border: 1.5px solid var(--pupr-border);
        border-radius: 10px; padding: 10px 14px; font-size: 14px;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--pupr-green-500);
        box-shadow: 0 0 0 .2rem rgba(22,163,104,.12);
    }

    .quick-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 16px; margin-bottom: 24px; }
    .quick-card {
        background: linear-gradient(135deg, var(--pupr-green-900), var(--pupr-green-700));
        color: #fff; border-radius: 16px; padding: 24px;
        position: relative; overflow: hidden;
    }
    .quick-card:hover { transform: translateY(-2px); box-shadow: 0 14px 28px rgba(12,122,82,.25); color: #fff; }
    .quick-card h4 { font-weight: 800; margin: 10px 0 4px; }
    .quick-card p { color: rgba(255,255,255,.8); font-size: 13px; margin: 0 0 16px; }
    .quick-card .q-icon {
        width: 52px; height: 52px; border-radius: 14px;
        background: rgba(255,255,255,.18);
        display: grid; place-items: center; font-size: 26px;
    }
    .quick-card .q-arrow {
        position: absolute; right: 16px; bottom: 16px;
        width: 34px; height: 34px; border-radius: 50%;
        background: rgba(255,255,255,.2);
        display: grid; place-items: center;
    }
    .quick-card.lab { background: linear-gradient(135deg, #0f766e, #0891b2); }

    .flash-msg { padding: 12px 16px; border-radius: 12px; margin-bottom: 20px; font-size: 14px; border: 1px solid; }
    .flash-msg.success { background: var(--pupr-green-050); color: var(--pupr-green-800); border-color: var(--pupr-green-100); }
    .flash-msg.error { background: #fef2f2; color: #991b1b; border-color: #fca5a5; }
    .flash-msg.warning { background: #fff7ed; color: #854d0e; border-color: #fde68a; }
</style>
@yield('styles')
</head>
<body>

<nav class="pemohon-nav">
    <a href="{{ route('pemohon.dashboard') }}" class="brand">
        <div class="logo">
            <img src="{{ asset('backend/assets/img/favicon/favicon.png') }}" alt="apps-logo">
        </div>
        <div>
            <div>Dinas Pekerjaan Umum Kabupaten Bogor</div>
            <small>Portal Pemohon</small>
        </div>
    </a>
    <div class="spacer"></div>
    <a href="{{ route('pemohon.dashboard') }}" class="nav-link {{ request()->routeIs('pemohon.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="{{ route('pemohon.sewa.create') }}" class="nav-link {{ request()->routeIs('pemohon.sewa.*') ? 'active' : '' }}">
        <i class="bi bi-truck"></i> Sewa Alat
    </a>
    <a href="{{ route('pemohon.uji.create') }}" class="nav-link {{ request()->routeIs('pemohon.uji.*') ? 'active' : '' }}">
        <i class="bi bi-droplet-half"></i> Uji Lab
    </a>
    <a href="{{ route('pemohon.profile.edit') }}" class="nav-link {{ request()->routeIs('pemohon.profile.*') ? 'active' : '' }}">
        <i class="bi bi-person"></i> Profil
    </a>

    @php $u = auth('vendors')->user(); @endphp
    <div class="dropdown user-dd">
        <a href="#" class="d-flex align-items-center gap-2" data-bs-toggle="dropdown">
            @if ($u && $u->avatar_url)
                <img src="{{ $u->avatar_url }}" alt="avatar">
            @else
                <div class="avatar-fallback">{{ strtoupper(substr($u->nama ?? 'P', 0, 1)) }}</div>
            @endif
        </a>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
            <li class="px-3 py-2">
                <strong>{{ $u->nama ?? 'Pemohon' }}</strong>
                <div class="small text-muted">{{ $u->email ?? '' }}</div>
            </li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="{{ route('pemohon.profile.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
            <li><a class="dropdown-item text-danger" href="{{ route('pemohon.logout') }}"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
    </div>
</nav>

<div class="pemohon-container">
    @if (session('message'))
        <div class="flash-msg success">{{ session('message') }}</div>
    @endif
    @if (session('flash_notification'))
        @foreach ((array) session('flash_notification') as $msg)
            <div class="flash-msg {{ ($msg['level'] ?? 'success') === 'danger' ? 'error' : ($msg['level'] ?? 'success') }}">
                {{ $msg['message'] ?? '' }}
            </div>
        @endforeach
    @endif
    @if ($errors->any())
        <div class="flash-msg error">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>
