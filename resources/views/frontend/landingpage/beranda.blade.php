@extends('template.landing_layouts')

@section('content')

{{-- ===== HERO SLIDER ===== --}}
<section class="hero-slider-section" id="home">
    <div id="heroSlider" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="false">
        {{-- Slides --}}
        <div class="carousel-inner">
            {{-- Slide 1: Infrastruktur --}}
            <div class="carousel-item active">
                <div class="slide-image" style="background-image: url('{{ asset('frontend/assets/img/slider-1.png') }}')"></div>
                <div class="slide-overlay"></div>
                <div class="slide-content">
                    <div class="container">
                        <div class="slide-badge animate-slide-up">
                            <i class="bi bi-patch-check-fill"></i> Dinas Pekerjaan Umum Kabupaten Bogor
                        </div>
                        <h1 class="slide-title animate-slide-up delay-1">
                            Pembangunan Infrastruktur<br>
                            <span class="text-gold">Untuk Kemajuan Daerah</span>
                        </h1>
                        <p class="slide-desc animate-slide-up delay-2">
                            Mendukung pembangunan jalan, jembatan, dan infrastruktur publik
                            Kabupaten Bogor dengan peralatan dan layanan teknis terbaik.
                        </p>
                        <div class="slide-cta animate-slide-up delay-3">
                            <a href="{{ route('login.home') }}" class="btn-slider-primary">
                                Mulai Pengajuan <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#layanan" class="btn-slider-outline">
                                <i class="bi bi-play-circle"></i> Pelajari Layanan
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 2: Laboratorium --}}
            <div class="carousel-item">
                <div class="slide-image" style="background-image: url('{{ asset('frontend/assets/img/slider-2.png') }}')"></div>
                <div class="slide-overlay overlay-blue"></div>
                <div class="slide-content">
                    <div class="container">
                        <div class="slide-badge animate-slide-up">
                            <i class="bi bi-droplet-half"></i> Laboratorium Sipil Terakreditasi
                        </div>
                        <h1 class="slide-title animate-slide-up delay-1">
                            Pengujian Material<br>
                            <span class="text-gold">Berstandar SNI</span>
                        </h1>
                        <p class="slide-desc animate-slide-up delay-2">
                            Jasa pengujian beton, tanah, aspal, dan agregat untuk menjamin
                            kualitas konstruksi sesuai standar nasional Indonesia.
                        </p>
                        <div class="slide-cta animate-slide-up delay-3">
                            <a href="{{ route('login.home') }}" class="btn-slider-primary">
                                Ajukan Pengujian <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#laboratorium" class="btn-slider-outline">
                                <i class="bi bi-info-circle"></i> Lihat Jenis Uji
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slide 3: Alat Berat --}}
            <div class="carousel-item">
                <div class="slide-image" style="background-image: url('{{ asset('frontend/assets/img/slider-3.png') }}')"></div>
                <div class="slide-overlay overlay-dark"></div>
                <div class="slide-content">
                    <div class="container">
                        <div class="slide-badge animate-slide-up">
                            <i class="bi bi-truck-front-fill"></i> Armada Alat Berat Siap Operasi
                        </div>
                        <h1 class="slide-title animate-slide-up delay-1">
                            Sewa Alat Berat<br>
                            <span class="text-gold">Mudah & Transparan</span>
                        </h1>
                        <p class="slide-desc animate-slide-up delay-2">
                            12+ unit excavator, bulldozer, dump truck dan crane tersedia
                            dengan sistem reservasi online dan administrasi retribusi digital.
                        </p>
                        <div class="slide-cta animate-slide-up delay-3">
                            <a href="{{ route('login.home') }}" class="btn-slider-primary">
                                Sewa Sekarang <i class="bi bi-arrow-right"></i>
                            </a>
                            <a href="#alat-berat" class="btn-slider-outline">
                                <i class="bi bi-grid-3x3-gap"></i> Lihat Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigation Arrows --}}
        <button class="carousel-control-prev slider-arrow" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
            <span class="slider-arrow-icon"><i class="bi bi-chevron-left"></i></span>
        </button>
        <button class="carousel-control-next slider-arrow" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
            <span class="slider-arrow-icon"><i class="bi bi-chevron-right"></i></span>
        </button>

        {{-- Custom Indicators --}}
        <div class="slider-indicators">
            <div class="container d-flex align-items-center gap-3">
                <div class="slider-dots">
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="0" class="active" aria-label="Slide 1">
                        <span class="dot-progress"></span>
                    </button>
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="1" aria-label="Slide 2">
                        <span class="dot-progress"></span>
                    </button>
                    <button type="button" data-bs-target="#heroSlider" data-bs-slide-to="2" aria-label="Slide 3">
                        <span class="dot-progress"></span>
                    </button>
                </div>
                <div class="slider-counter">
                    <span class="current-slide">01</span>
                    <span class="separator">/</span>
                    <span class="total-slides">03</span>
                </div>
            </div>
        </div>

        {{-- Floating Stats Panel (bottom-right of slider) --}}
        <div class="slider-stats-float">
            <div class="sf-item">
                <div class="sf-ico green"><i class="bi bi-truck-front-fill"></i></div>
                <div class="sf-num">12+</div>
                <div class="sf-lbl">Unit Alat Berat</div>
            </div>
            <div class="sf-item">
                <div class="sf-ico amber"><i class="bi bi-droplet-half"></i></div>
                <div class="sf-num">7+</div>
                <div class="sf-lbl">Jenis Pengujian</div>
            </div>
            <div class="sf-item">
                <div class="sf-ico blue"><i class="bi bi-file-earmark-check-fill"></i></div>
                <div class="sf-num">Online</div>
                <div class="sf-lbl">Verifikasi Dokumen</div>
            </div>
            <div class="sf-item">
                <div class="sf-ico pink"><i class="bi bi-clock-history"></i></div>
                <div class="sf-num">24/7</div>
                <div class="sf-lbl">Layanan Online</div>
            </div>
        </div>

    </div>
</section>

{{-- ===== LAYANAN ===== --}}
<section class="section section-muted" id="layanan">
    <div class="container">
        <div class="section-title">
            <span class="section-eyebrow"><i class="bi bi-grid-1x2-fill"></i> Layanan Digital</span>
            <h2>Layanan Kami</h2>
            <p>Layanan sewa kendaraan, alat berat, dan jasa laboratorium sipil untuk mendukung
               pembangunan infrastruktur Kabupaten Bogor.</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" id="alat-berat">
                <div class="service-card">
                    <div class="ico green"><i class="bi bi-truck-front-fill"></i></div>
                    <h4>Sewa Alat Berat</h4>
                    <p>Penyewaan excavator, bulldozer, dump truck, crane, dan berbagai alat berat lainnya
                       untuk proyek konstruksi Anda.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> Jadwal sewa dan ketersediaan unit</li>
                        <li><i class="bi bi-check-circle-fill"></i> Pengajuan SPK dan retribusi online</li>
                    </ul>
                    <a href="{{ route('login.home') }}" class="more">Ajukan Sekarang <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" id="laboratorium">
                <div class="service-card">
                    <div class="ico amber"><i class="bi bi-droplet-half"></i></div>
                    <h4>Laboratorium Sipil</h4>
                    <p>Jasa pengujian material, uji beton, uji tanah, uji aspal, dan pengujian agregat
                       sesuai standar SNI.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> Pengujian material konstruksi</li>
                        <li><i class="bi bi-check-circle-fill"></i> Dokumen hasil uji lebih tertata</li>
                    </ul>
                    <a href="{{ route('login.home') }}" class="more alt">Ajukan Sekarang <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
            <div class="col-lg-4 col-md-6" id="persyaratan">
                <div class="service-card">
                    <div class="ico blue"><i class="bi bi-file-earmark-text-fill"></i></div>
                    <h4>Persyaratan Dokumen</h4>
                    <p>Upload dan verifikasi dokumen persyaratan sewa secara online, praktis dan
                       transparan.</p>
                    <ul>
                        <li><i class="bi bi-check-circle-fill"></i> Berkas tersimpan pada satu portal</li>
                        <li><i class="bi bi-check-circle-fill"></i> Status verifikasi mudah dipantau</li>
                    </ul>
                    <a href="{{ route('login.home') }}" class="more">Lengkapi Data <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CARA MENYEWA ===== --}}
<section class="section" id="cara">
    <div class="container">
        <div class="section-title">
            <span class="section-eyebrow"><i class="bi bi-diagram-3-fill"></i> Alur Pengajuan</span>
            <h2>Cara Menyewa</h2>
            <p>Proses penyewaan yang mudah dan transparan</p>
        </div>
        <div class="row g-4 process-wrap">
            <div class="col-lg-3 col-md-6">
                <div class="step-item">
                    <div class="step-ico">
                        <i class="bi bi-person-plus-fill"></i>
                        <span class="step-num">1</span>
                    </div>
                    <h5>Registrasi</h5>
                    <p>Buat akun dan lengkapi data diri Anda</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="step-item">
                    <div class="step-ico">
                        <i class="bi bi-cloud-arrow-up-fill"></i>
                        <span class="step-num">2</span>
                    </div>
                    <h5>Upload Dokumen</h5>
                    <p>Unggah dokumen persyaratan yang diperlukan</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="step-item">
                    <div class="step-ico">
                        <i class="bi bi-truck"></i>
                        <span class="step-num">3</span>
                    </div>
                    <h5>Pilih Kendaraan</h5>
                    <p>Pilih alat berat atau jasa lab yang dibutuhkan</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="step-item">
                    <div class="step-ico">
                        <i class="bi bi-check2-circle"></i>
                        <span class="step-num">4</span>
                    </div>
                    <h5>Konfirmasi &amp; Bayar</h5>
                    <p>Konfirmasi pemesanan dan lakukan pembayaran</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== OPERASIONAL ===== --}}
<section class="section section-muted" id="operasional">
    <div class="container">
        <div class="ops-panel">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-7">
                    <span class="section-eyebrow"><i class="bi bi-kanban-fill"></i> Kontrol Layanan</span>
                    <h2 class="fw-bold mb-3">Semua proses layanan tersusun dalam satu alur kerja.</h2>
                    <p class="text-muted mb-4">
                        Pengguna dapat mengajukan layanan, mengunggah berkas, dan memantau status.
                        Petugas dapat meninjau dokumen, mengelola transaksi, serta menerbitkan dokumen layanan
                        dengan data yang lebih rapi.
                    </p>
                    <div class="ops-list">
                        <div class="ops-item">
                            <i class="bi bi-person-vcard"></i>
                            <div>
                                <h5>Registrasi dan verifikasi pemohon</h5>
                                <p>Data pemohon dipusatkan agar proses validasi lebih mudah ditelusuri.</p>
                            </div>
                        </div>
                        <div class="ops-item">
                            <i class="bi bi-folder-check"></i>
                            <div>
                                <h5>Manajemen dokumen layanan</h5>
                                <p>Berkas pengajuan, persyaratan, dan dokumen transaksi tersimpan lebih tertib.</p>
                            </div>
                        </div>
                        <div class="ops-item">
                            <i class="bi bi-graph-up-arrow"></i>
                            <div>
                                <h5>Monitoring transaksi dan laporan</h5>
                                <p>Status layanan dapat dipantau untuk mendukung administrasi retribusi.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="ops-summary">
                        <div class="big">1</div>
                        <h3 class="fw-bold mt-2 mb-3">Portal terpadu untuk layanan teknis PUPR.</h3>
                        <p>
                            Dibangun untuk menyederhanakan proses sewa alat berat dan pengujian laboratorium,
                            mulai dari pengajuan hingga administrasi retribusi.
                        </p>
                        <div class="mini-grid">
                            <div class="mini-box">
                                <strong>SPK</strong>
                                <span>Dokumen kerja</span>
                            </div>
                            <div class="mini-box">
                                <strong>STS</strong>
                                <span>Setoran retribusi</span>
                            </div>
                            <div class="mini-box">
                                <strong>SKR</strong>
                                <span>Ketetapan retribusi</span>
                            </div>
                            <div class="mini-box">
                                <strong>Laporan</strong>
                                <span>Rekap layanan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== MENGAPA MEMILIH KAMI ===== --}}
<section class="section">
    <div class="container">
        <div class="section-title">
            <span class="section-eyebrow"><i class="bi bi-stars"></i> Keunggulan</span>
            <h2>Mengapa Memilih Kami?</h2>
            <p>Keunggulan layanan sewa kendaraan dan alat berat PUPR Kabupaten Bogor</p>
        </div>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="ico"><i class="bi bi-shield-check"></i></div>
                    <h5>Resmi &amp; Terpercaya</h5>
                    <p>Dikelola langsung oleh Dinas PUPR Kabupaten Bogor dengan prosedur resmi dan transparan.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="ico"><i class="bi bi-lightning-charge-fill"></i></div>
                    <h5>Proses Cepat</h5>
                    <p>Sistem reservasi online yang terintegrasi untuk proses penyewaan yang lebih cepat dan efisien.</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="feature-card">
                    <div class="ico"><i class="bi bi-patch-check-fill"></i></div>
                    <h5>Kualitas Terjamin</h5>
                    <p>Kendaraan dan alat berat terawat dengan baik, dilengkapi dokumen resmi SPK, STS, SKP, dan SKR.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="cta">
    <div class="container">
        <div class="cta-ico"><i class="bi bi-building-fill-check"></i></div>
        <h2>Siap Memulai Penyewaan?</h2>
        <p>Daftarkan diri Anda sekarang dan nikmati kemudahan sewa alat berat dan jasa<br>
           laboratorium sipil secara online.</p>
        <div class="d-flex gap-2 justify-content-center flex-wrap">
            <a href="{{ route('login.home') }}" class="btn-primary-pupr">
                Masuk atau Daftar <i class="bi bi-arrow-right"></i>
            </a>
            <a href="#layanan" class="btn-ghost-pupr">Lihat Layanan</a>
        </div>
    </div>
</section>

@endsection
