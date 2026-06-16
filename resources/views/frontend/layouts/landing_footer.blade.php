<footer class="footer-pupr">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand">
                    <div class="logo-box"><img src="{{ asset('frontend/assets/img/logo-pupr.png') }}" alt="Logo PUPR"></div>
                    <div>
                        Dinas Pekerjaan Umum
                        <small>Kabupaten Bogor</small>
                    </div>
                </div>
                <p class="about">
                    Sistem Informasi Penyewaan Kendaraan dan Alat Berat Dinas Pekerjaan Umum Kabupaten Bogor.
                </p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h6>Layanan</h6>
                <a href="{{ route('katalog.alat') }}">Sewa Alat Berat</a>
                <a href="{{ route('katalog.lab') }}">Laboratorium Sipil</a>
                <a href="{{ route('portal.pemohon.index') }}">Cek Status Permohonan</a>
                <a href="{{ route('login.home') }}">Masuk / Daftar</a>
            </div>
            <div class="col-lg-5 col-md-12">
                <h6>Kontak</h6>
                <div class="contact-line">
                    <i class="bi bi-geo-alt-fill"></i>
                    <span>Jl. Tegar Beriman, Cibinong, Bogor, Jawa Barat 16914</span>
                </div>
                <div class="contact-line">
                    <i class="bi bi-telephone-fill"></i>
                    <span>Telp: (021) 8752000</span>
                </div>
                <div class="contact-line">
                    <i class="bi bi-envelope-fill"></i>
                    <span>Email: pupr@bogorkab.go.id</span>
                </div>
            </div>
        </div>
        <div class="copyright">
            &copy; {{ date('Y') }} Dinas Pekerjaan Umum Kabupaten Bogor. Hak Cipta Dilindungi.
        </div>
    </div>
</footer>
