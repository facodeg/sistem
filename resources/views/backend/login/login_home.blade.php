@extends('template.login_layouts')
@section('content')
    <main class="login-choice-page">
        <section class="login-shell">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-6">
                    <div class="login-hero">
                        <a href="{{ route('beranda') }}" class="login-brand">
                            <span class="login-brand-logo"><img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR"></span>
                            <span class="login-brand-text">
                                <strong>SIPENTA</strong>
                                <span>Sistem Retribusi Layanan Teknis</span>
                            </span>
                        </a>

                        <div class="login-hero-badge">
                            <i class="bx bx-check-shield"></i>
                            Portal resmi layanan digital
                        </div>
                        <h1>Pilih akses masuk sesuai kebutuhan layanan.</h1>
                        <p>
                            Satu pintu untuk pengajuan sewa alat berat, layanan laboratorium sipil,
                            pengelolaan dokumen, dan administrasi retribusi secara online.
                        </p>

                        <div class="login-hero-list">
                            <span><i class="bx bx-file"></i> Dokumen pengajuan lebih tertata</span>
                            <span><i class="bx bx-time-five"></i> Status layanan dapat dipantau</span>
                            <span><i class="bx bx-lock-alt"></i> Akses pengguna sesuai peran</span>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="login-panel">
                        <div class="login-panel-logo">
                            <img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR Kabupaten Bogor">
                        </div>

                        <div class="login-panel-title">
                            <h2>Masuk ke Portal</h2>
                            <p>Pilih jenis akun yang akan digunakan.</p>
                        </div>

                        <div class="login-option-list">
                            <a href="{{ route('vendor.login.index') }}" class="login-option">
                                <span class="login-option-icon"><i class="bx bx-buildings"></i></span>
                                <span class="login-option-body">
                                    <strong>Publik &amp; Instansi Lain</strong>
                                    <span>Untuk pemohon layanan sewa alat berat dan laboratorium sipil.</span>
                                </span>
                                <span class="login-option-arrow"><i class="bx bx-right-arrow-alt"></i></span>
                            </a>

                            <a href="{{ route('admin.login') }}" class="login-option">
                                <span class="login-option-icon"><i class="bx bx-user-check"></i></span>
                                <span class="login-option-body">
                                    <strong>Pegawai Dinas PUPR</strong>
                                    <span>Untuk pengelolaan data master, transaksi, laporan, dan verifikasi layanan.</span>
                                </span>
                                <span class="login-option-arrow"><i class="bx bx-right-arrow-alt"></i></span>
                            </a>
                        </div>

                        <div class="login-security-note">
                            <i class="bx bx-shield-quarter"></i>
                            <span>Gunakan akun resmi Anda. Seluruh aktivitas tercatat untuk mendukung transparansi layanan.</span>
                        </div>

                        <div class="text-center">
                            <a href="{{ route('beranda') }}" class="login-home-link">
                                <i class="bx bx-chevron-left"></i>
                                Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

@endsection()
