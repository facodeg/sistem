@extends('template.app_layouts')

@section('content')
    @php
        $bayar = $model->pembayaran;
        $skrd = $bayar->skrd ?? null;
        $permohonan = $skrd?->permohonan;
        $isSewa = $model->pembayaran_type === \App\Models\Retribusi\SewaPembayaran::class;
    @endphp
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">TBP <code>{{ $model->nomor_tbp }}</code></h5>
                <a href="{{ route('dokumen.tbp.cetak', $model->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-printer"></i> Cetak PDF
                </a>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="200">Tanggal Terbit</td><td>: {{ $model->tanggal_terbit?->format('d F Y H:i') }}</td></tr>
                    <tr><td>Layanan</td><td>: {{ $isSewa ? 'Sewa Alat Berat' : 'Pengujian Material' }}</td></tr>
                    <tr><td>SKRD</td><td>: <code>{{ $skrd->nomor_skrd ?? '-' }}</code></td></tr>
                    <tr><td>Pemohon</td><td>: {{ $permohonan->pemohon_nama ?? '-' }}</td></tr>
                    <tr><td>Kanal Pembayaran</td><td>: {{ $bayar->kanal ?? '-' }}</td></tr>
                    <tr><td>Nomor Referensi</td><td>: <code>{{ $bayar->nomor_referensi ?? '-' }}</code></td></tr>
                    <tr><td>Tanggal Bayar</td><td>: {{ $bayar->tanggal_bayar?->format('d F Y H:i') }}</td></tr>
                    <tr><td>Jumlah Dibayar</td><td>: <strong>Rp {{ number_format($model->jumlah_bayar, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Dicatat oleh</td><td>: {{ $bayar->pencatat->nama ?? '-' }}</td></tr>
                </table>
            </div>
            <div class="card-footer"><a href="{{ route('dokumen.tbp.index') }}" class="btn btn-secondary btn-sm">← Kembali</a></div>
        </div>
    </div>
@endsection
