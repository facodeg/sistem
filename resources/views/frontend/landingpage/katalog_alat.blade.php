@extends('template.landing_layouts')

@section('content')

<section class="page-hero">
    <div class="container">
        <div class="page-breadcrumb">
            <a href="{{ route('beranda') }}"><i class="bi bi-house-door-fill"></i> Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Kendaraan &amp; Alat Berat</span>
        </div>
        <h1>Katalog Alat Berat</h1>
        <p>Pilih unit kendaraan dan alat berat resmi Dinas PUPR Kabupaten Bogor sesuai kebutuhan proyek Anda.</p>
        <div class="hero-chips">
            <span class="hero-chip"><i class="bi bi-shield-check"></i> Unit terawat &amp; bersertifikat</span>
            <span class="hero-chip"><i class="bi bi-receipt-cutoff"></i> Tarif retribusi transparan</span>
            <span class="hero-chip"><i class="bi bi-clock-history"></i> Pengajuan online</span>
        </div>
    </div>
</section>

<section class="page-body">
    <div class="container">
        <div class="filter-bar">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-6">
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari alat berat...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="jenis" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($jenisList as $j)
                            <option value="{{ $j }}" @selected($kategori === $j)>
                                {{ ucfirst(str_replace('_', ' ', $j)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="tersedia" @selected($status === 'tersedia')>Tersedia</option>
                        <option value="disewa" @selected($status === 'disewa')>Disewa</option>
                        <option value="maintenance" @selected($status === 'maintenance')>Perawatan</option>
                    </select>
                </div>
            </form>
        </div>

        @if ($alat->isEmpty())
            <div class="empty-state">
                <div class="empty-ico"><i class="bi bi-truck"></i></div>
                <h4>Tidak ada alat berat ditemukan</h4>
                <p>Coba ubah filter atau kata kunci pencarian.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($alat as $a)
                    <div class="col-md-6 col-lg-4">
                        <div class="alat-card">
                            <div class="alat-thumb {{ $a->status }}">
                                @if ($a->foto_path)
                                    <img src="{{ asset('storage/' . $a->foto_path) }}" alt="{{ $a->nama }}">
                                @else
                                    <i class="bi bi-truck"></i>
                                @endif
                                <span class="alat-status {{ $a->status }}">
                                    @if ($a->status === 'maintenance') Perawatan
                                    @else {{ $a->status }}
                                    @endif
                                </span>
                            </div>
                            <div class="alat-body">
                                <span class="tag-pill">{{ str_replace('_', ' ', $a->jenis) }}</span>
                                <h5>{{ $a->nama }}</h5>
                                <div class="spec">
                                    {{ $a->merek ?? '-' }}
                                    @if ($a->tahun_buat) • {{ $a->tahun_buat }}@endif
                                    @if ($a->kode_alat) • {{ $a->kode_alat }}@endif
                                </div>
                                <div class="alat-price">
                                    <div class="harga">
                                        Rp {{ number_format($a->tarif_per_hari, 0, ',', '.') }}
                                        <small>per hari</small>
                                    </div>
                                    @if ($a->status === 'tersedia')
                                        <a href="{{ route('login.home') }}" class="btn-action">
                                            Sewa <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @else
                                        <span class="btn-action disabled">Tidak Tersedia</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
