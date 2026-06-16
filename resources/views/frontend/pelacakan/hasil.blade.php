@extends('frontend.layouts.main')

@section('content')
<div class="container py-5">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Status Permohonan: {{ $permohonan->nomor_registrasi }}</h5>
            <span class="badge bg-light text-dark">{{ $permohonan->status }}</span>
        </div>
        <div class="card-body">
            {{-- Info permohonan --}}
            <div class="row mb-4">
                <div class="col-md-6">
                    <table class="table table-sm table-borderless">
                        <tr><th class="text-muted" width="150">Pemohon</th><td>{{ $permohonan->pemohon_nama }}</td></tr>
                        <tr><th class="text-muted">Layanan</th><td>{{ $tipe === 'sewa' ? 'Sewa Alat Berat' : 'Pengujian Laboratorium' }}</td></tr>
                        <tr><th class="text-muted">Tanggal Ajuan</th><td>{{ $permohonan->tanggal_pengajuan?->format('d M Y H:i') }}</td></tr>
                        @if($tipe === 'sewa' && $permohonan->alat)
                        <tr><th class="text-muted">Alat</th><td>{{ $permohonan->alat->nama }}</td></tr>
                        @endif
                    </table>
                </div>
                <div class="col-md-6">
                    @if($permohonan->skrd)
                    <table class="table table-sm table-borderless">
                        <tr><th class="text-muted" width="150">Nomor SKRD</th><td>{{ $permohonan->skrd->nomor_skrd }}</td></tr>
                        <tr><th class="text-muted">Total Tagihan</th><td>Rp {{ number_format($permohonan->skrd->total_rupiah, 0, ',', '.') }}</td></tr>
                        <tr><th class="text-muted">Jatuh Tempo</th><td>{{ $permohonan->skrd->tanggal_jatuh_tempo?->format('d M Y') }}</td></tr>
                    </table>
                    @endif
                </div>
            </div>

            {{-- Timeline --}}
            <h6 class="mb-3">Progres Permohonan</h6>
            <div class="d-flex flex-wrap align-items-center mb-4">
                @foreach($timeline as $step)
                <div class="text-center px-3 py-2 {{ $step['done'] ? '' : 'opacity-50' }}">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center
                        {{ $step['current'] ? 'bg-primary text-white' : ($step['done'] ? 'bg-success text-white' : 'bg-light text-muted') }}"
                        style="width: 40px; height: 40px;">
                        <i data-feather="{{ $step['icon'] }}" style="width:18px;height:18px;"></i>
                    </div>
                    <div class="small mt-1 {{ $step['current'] ? 'fw-bold' : '' }}">{{ $step['label'] }}</div>
                </div>
                @if(!$loop->last)
                <div class="flex-grow-0" style="width:30px;border-top:2px {{ $step['done'] ? 'solid #198754' : 'dashed #ccc' }};"></div>
                @endif
                @endforeach
            </div>

            {{-- Dokumen unduh --}}
            @if(count($dokumen) > 0)
            <h6 class="mb-3">Dokumen Tersedia</h6>
            <div class="list-group mb-3">
                @foreach($dokumen as $doc)
                <a href="{{ auth('pemohon')->check() ? route('pemohon.unduh', [$doc['jenis'], $doc['id']]) : '#' }}"
                   class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    {{ $doc['label'] }}
                    @if(auth('pemohon')->check())
                    <span class="badge bg-primary">Unduh</span>
                    @else
                    <span class="badge bg-secondary">Login untuk unduh</span>
                    @endif
                </a>
                @endforeach
            </div>
            @endif
        </div>
    </div>

    <a href="{{ route('lacak.publik.form') }}" class="btn btn-outline-secondary">Lacak Permohonan Lain</a>
</div>
@endsection
