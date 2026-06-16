@extends('template.app_layouts')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">Master Tarif {{ $type === 'alat' ? 'Alat Berat' : 'Laboratorium' }}</h5>
                <div class="btn-group">
                    <a href="{{ route('tarif.index', 'alat') }}" class="btn btn-sm {{ $type === 'alat' ? 'btn-primary' : 'btn-outline-primary' }}">Alat Berat</a>
                    <a href="{{ route('tarif.index', 'uji') }}" class="btn btn-sm {{ $type === 'uji' ? 'btn-primary' : 'btn-outline-primary' }}">Laboratorium</a>
                </div>
            </div>
            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Tarif Berlaku</th>
                            <th>Dasar Hukum</th>
                            <th>Versi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($objek as $o)
                            <tr>
                                <td><span class="badge bg-label-secondary">{{ $o['kode'] }}</span></td>
                                <td>{{ $o['nama'] }}</td>
                                <td>
                                    @if ($o['berlaku'])
                                        @if ($type === 'alat')
                                            <small>
                                                Jam: <strong>Rp {{ number_format($o['berlaku']->tarif_per_jam, 0, ',', '.') }}</strong><br>
                                                Hari: <strong>Rp {{ number_format($o['berlaku']->tarif_per_hari, 0, ',', '.') }}</strong>
                                            </small>
                                        @else
                                            <strong>Rp {{ number_format($o['berlaku']->tarif_satuan, 0, ',', '.') }}</strong>
                                        @endif
                                    @else
                                        <span class="badge bg-label-warning">Belum ada versi resmi</span>
                                    @endif
                                </td>
                                <td><small>{{ $o['berlaku']->nomor_perda ?? '-' }}</small></td>
                                <td><span class="badge bg-label-info">{{ $o['versi'] }} versi</span></td>
                                <td>
                                    <a href="{{ route('tarif.riwayat', [$type, $o['id']]) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-history me-1"></i> Kelola Versi
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
