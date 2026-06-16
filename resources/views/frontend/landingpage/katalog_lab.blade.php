@extends('template.landing_layouts')

@section('content')

<section class="page-hero">
    <div class="container">
        <div class="page-breadcrumb">
            <a href="{{ route('beranda') }}"><i class="bi bi-house-door-fill"></i> Beranda</a>
            <i class="bi bi-chevron-right"></i>
            <span>Laboratorium Sipil</span>
        </div>
        <h1>Jasa Laboratorium Sipil</h1>
        <p>Layanan pengujian material dan laboratorium sipil Dinas PUPR Kabupaten Bogor sesuai standar SNI.</p>
        <div class="hero-chips">
            <span class="hero-chip"><i class="bi bi-patch-check"></i> Sesuai standar SNI</span>
            <span class="hero-chip"><i class="bi bi-file-earmark-text"></i> Sertifikat hasil uji resmi</span>
            <span class="hero-chip"><i class="bi bi-building-check"></i> Petugas bersertifikasi</span>
        </div>
    </div>
</section>

<section class="page-body">
    <div class="container">
        <div class="filter-bar">
            <form method="GET" class="row g-2 align-items-end">
                <div class="col-md-8">
                    <div class="input-icon">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" value="{{ $q }}" class="form-control" placeholder="Cari layanan pengujian...">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="kategori" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoriList as $k)
                            <option value="{{ $k }}" @selected($kategori === $k)>
                                {{ ucfirst($k) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>

        @if ($jasa->isEmpty())
            <div class="empty-state">
                <div class="empty-ico"><i class="bi bi-droplet-half"></i></div>
                <h4>Tidak ada layanan ditemukan</h4>
                <p>Coba ubah filter atau kata kunci pencarian.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($jasa as $j)
                    @php
                        $kat = strtolower($j->kategori);
                        $ico = match ($kat) {
                            'tanah' => 'bi-layers',
                            'aspal' => 'bi-droplet-fill',
                            'beton' => 'bi-box-seam',
                            'agregat' => 'bi-grid-3x3-gap',
                            'semen' => 'bi-bucket',
                            'air' => 'bi-droplet',
                            'baja' => 'bi-tools',
                            default => 'bi-beaker',
                        };
                    @endphp
                    <div class="col-md-6">
                        <div class="uji-card">
                            <div class="uji-ico {{ $kat }}">
                                <i class="bi {{ $ico }}"></i>
                            </div>
                            <div class="uji-body">
                                <span class="kategori-badge">{{ $j->kategori }}</span>
                                <h5>{{ $j->nama_uji }}</h5>
                                <div class="desc">
                                    @if ($j->deskripsi)
                                        {{ $j->deskripsi }}
                                    @elseif ($j->metode_standar)
                                        Pengujian {{ strtolower($j->nama_uji) }} sesuai {{ $j->metode_standar }}
                                    @else
                                        Pengujian {{ strtolower($j->nama_uji) }}
                                    @endif
                                </div>
                                <div class="uji-bottom">
                                    <div class="uji-harga">
                                        Rp {{ number_format($j->tarif_satuan, 0, ',', '.') }}
                                        <small>/ {{ $j->satuan }}</small>
                                    </div>
                                    <a href="{{ route('login.home') }}" class="btn-action gold">
                                        Pesan <i class="bi bi-arrow-right"></i>
                                    </a>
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
