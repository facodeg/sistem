<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Masuk | SIPENTA DPU KAB BOGOR' }}</title>
    <link rel="icon" href="{{ asset('frontend/assets/img/logo-pupr.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('frontend/assets/css/sipenta-style.css') }}" rel="stylesheet">


    @yield('styles')
</head>
<body>
    <div class="auth-wrapper">
        {{-- Panel kiri: branding --}}
        <div class="auth-panel">
            <div class="auth-panel-grid"></div>
            <div class="auth-brand">
                <div class="logo"><img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR"></div>
                <div>
                    <h3>PUPR Kabupaten Bogor</h3>
                    <small>Sistem Retribusi Daerah</small>
                </div>
            </div>

            <div class="auth-hero">
                @hasSection('panel')
                    @yield('panel')
                @else
                    <span class="eyebrow">Portal Retribusi</span>
                    <h1>Layanan <span class="accent">Digital</span> yang Terintegrasi</h1>
                    <p>
                        Sewa alat berat dan pengujian material laboratorium dalam satu platform resmi
                        Dinas PUPR Kabupaten Bogor. Cepat, transparan, dan akuntabel.
                    </p>
                    <div class="feature-list">
                        <div class="item">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <div>
                                <h6>Pengajuan Online</h6>
                                <small>Ajukan permohonan kapan saja, pantau status real-time</small>
                            </div>
                        </div>
                        <div class="item">
                            <i class="bi bi-shield-check"></i>
                            <div>
                                <h6>Pembayaran Resmi</h6>
                                <small>SKRD, STS, TBP langsung ke Kas Daerah</small>
                            </div>
                        </div>
                        <div class="item">
                            <i class="bi bi-file-earmark-medical"></i>
                            <div>
                                <h6>Dokumen Lengkap</h6>
                                <small>BAST, Sertifikat Uji, dan Perjanjian tersimpan digital</small>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <div class="auth-panel-footer">
                <span>&copy; {{ date('Y') }} Dinas PUPR Kabupaten Bogor</span>
                <a href="{{ route('beranda') }}">← Kembali ke Beranda</a>
            </div>
        </div>

        {{-- Panel kanan: form --}}
        <div class="auth-form-wrap">
            <div class="auth-form">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.addEventListener('click', function (e) {
            const btn = e.target.closest('.input-toggle-pass');
            if (!btn) return;
            const input = btn.parentElement.querySelector('input');
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye'); icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash'); icon.classList.add('bi-eye');
            }
        });
    </script>
    @yield('scripts')
</body>
</html>
