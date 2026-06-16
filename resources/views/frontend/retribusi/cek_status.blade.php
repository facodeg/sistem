@extends('template.landing_layouts')

@section('content')

<section class="page-hero">
    <div class="container">
        <div class="page-breadcrumb">
            <a href="{{ route('beranda') }}"><i class="bi bi-house-door-fill"></i> Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Cek Status Permohonan</span>
        </div>
        <h1>Cek Status Permohonan</h1>
        <p>Pantau status permohonan Anda dan unduh dokumen SKRD, TBP, serta Sertifikat Uji secara online.</p>
    </div>
</section>

<section class="page-body">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                @if (session('not_found'))
                    <div class="alert alert-warning mb-3">{{ session('not_found') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $e)
                                <li>{{ $e }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="cek-card">
                    <div class="cek-head">
                        <i class="bi bi-search"></i>
                        <h5>Masukkan Data Permohonan</h5>
                    </div>
                    <div class="cek-body">
                        <form action="{{ route('portal.pemohon.cek') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Nomor Registrasi</label>
                                <input type="text" name="nomor_registrasi"
                                    value="{{ old('nomor_registrasi') }}"
                                    class="form-control form-control-lg"
                                    placeholder="mis. REG-SAB/20260509/0001"
                                    required>
                                <small class="text-muted">Nomor registrasi tertera pada bukti permohonan Anda.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">4 Digit Terakhir Nomor Kontak</label>
                                <input type="text" name="kontak_4digit"
                                    value="{{ old('kontak_4digit') }}"
                                    class="form-control form-control-lg"
                                    inputmode="numeric" pattern="[0-9]{4}" maxlength="4"
                                    placeholder="contoh: 7890"
                                    required>
                                <small class="text-muted">Empat digit terakhir dari nomor HP/WA yang Anda daftarkan.</small>
                            </div>

                            <button type="submit" class="btn-pupr w-100 btn-lg">
                                <i class="bi bi-arrow-right-circle"></i> Cek Status Sekarang
                            </button>
                        </form>
                    </div>
                </div>

                <div class="info-box mt-4">
                    <strong><i class="bi bi-info-circle"></i> Butuh bantuan?</strong><br>
                    Jika nomor registrasi tidak ditemukan, silakan hubungi Front Office UPT Peralatan atau UPT Laboratorium Bahan Konstruksi Dinas PUPR Kabupaten Bogor.
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('beranda') }}" class="back-link">← Kembali ke Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
