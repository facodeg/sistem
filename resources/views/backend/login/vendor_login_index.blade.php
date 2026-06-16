@extends('template.auth_layouts')

@section('title', 'Masuk Publik / Instansi | APPS-DPU Kabupaten Bogor')

@section('panel')
    <span class="eyebrow">Portal Publik & Instansi</span>
    <h1>Ajukan Layanan <span class="accent">Retribusi</span> Secara Online</h1>
    <p>
        Sebagai pemohon publik atau perwakilan instansi, Anda dapat mengajukan permohonan sewa alat berat
        dan pengujian material laboratorium Dinas PUPR Kabupaten Bogor dengan mudah.
    </p>
    <div class="feature-list">
        <div class="item">
            <i class="bi bi-truck"></i>
            <div>
                <h6>Sewa Alat Berat</h6>
                <small>Excavator, Wheel Loader, Roller, Dump Truck, dan lainnya</small>
            </div>
        </div>
        <div class="item">
            <i class="bi bi-droplet-half"></i>
            <div>
                <h6>Pengujian Laboratorium</h6>
                <small>Uji beton, tanah, aspal, agregat, baja sesuai SNI</small>
            </div>
        </div>
        <div class="item">
            <i class="bi bi-graph-up-arrow"></i>
            <div>
                <h6>Dashboard Permohonan</h6>
                <small>Pantau status pengajuan dan riwayat transaksi</small>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <div class="mobile-brand">
        <div class="logo"><img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR"></div>
        <div>
            <strong>PUPR Kabupaten Bogor</strong>
            <small>Sistem Retribusi Daerah</small>
        </div>
    </div>

    <a href="{{ route('beranda') }}" class="back-link">
        <i class="bi bi-arrow-left"></i> Kembali ke Beranda
    </a>

    <h2>Masuk Akun</h2>
    <p class="subtitle">Login sebagai Publik atau Instansi Lain</p>

    @if (session('message') || session('flash_notification'))
        @foreach ((array) session('flash_notification', []) as $msg)
            <div class="flash-msg {{ ($msg['level'] ?? 'success') === 'danger' ? 'error' : 'success' }}">
                {{ $msg['message'] ?? '' }}
            </div>
        @endforeach
        @if (session('message'))
            <div class="flash-msg success">{{ session('message') }}</div>
        @endif
    @endif

    @if ($errors->any())
        <div class="flash-msg error">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <a href="{{ route('auth.google.redirect') }}" class="btn-google">
        <svg viewBox="0 0 48 48" width="20" height="20" aria-hidden="true">
            <path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.8 32.4 29.3 35.5 24 35.5c-6.4 0-11.6-5.2-11.6-11.5S17.6 12.5 24 12.5c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.7 6.1 29.1 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.2-.1-2.4-.4-3.5z"/>
            <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.6 15.1 18.9 12.5 24 12.5c2.9 0 5.6 1.1 7.6 2.9l5.7-5.7C33.7 6.1 29.1 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
            <path fill="#4CAF50" d="M24 44c5 0 9.6-1.9 13-5.1l-6-5.1c-1.9 1.3-4.3 2.1-7 2.1-5.2 0-9.7-3.1-11.3-7.4l-6.5 5C9.6 39.6 16.2 44 24 44z"/>
            <path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.1-2.1 3.9-3.9 5.3l6 5.1c-.4.4 6.6-4.8 6.6-14.4 0-1.2-.1-2.4-.4-3.5z"/>
        </svg>
        <span>Masuk dengan Google</span>
    </a>

    <div class="divider-line">atau</div>

    <form action="{{ route('vendor.auth') }}" method="POST" id="formVendorLogin">
        @csrf

        <div class="mb-3">
            <label class="form-label" for="email-username">Email atau Username</label>
            <div class="input-icon">
                <i class="bi bi-person"></i>
                <input type="text" class="form-control"
                    id="email-username" name="email-username"
                    value="{{ old('email-username') }}"
                    placeholder="nama@email.com"
                    autofocus required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label d-flex justify-content-between align-items-center" for="password">
                <span>Password</span>
                <a href="#" class="small text-decoration-none" style="color: var(--pupr-green-700);">Lupa password?</a>
            </label>
            <div class="input-icon">
                <i class="bi bi-lock"></i>
                <input type="password" class="form-control"
                    id="password" name="password"
                    placeholder="············" required
                    style="padding-right: 44px;">
                <button type="button" class="input-toggle-pass" aria-label="Toggle password">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="remember-me" name="remember">
            <label class="form-check-label" for="remember-me">Ingat saya di perangkat ini</label>
        </div>

        <button type="submit" class="btn btn-submit">
            <i class="bi bi-box-arrow-in-right"></i> Masuk
        </button>
    </form>

    <div class="divider-line">atau</div>

    <div class="auth-alt-link mb-4">
        Belum memiliki akun?
        <a href="{{ route('vendor.form.email.otp') }}">Daftar di sini</a>
    </div>

    <div class="auth-alt-link">
        <a href="{{ route('portal.pemohon.index') }}" style="color: var(--pupr-muted);">
            <i class="bi bi-search"></i> Cek status permohonan tanpa login
        </a>
    </div>
@endsection
