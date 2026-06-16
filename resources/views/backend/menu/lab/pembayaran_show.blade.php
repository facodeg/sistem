@extends('template.app_layouts')

@section('content')
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">Detail Pembayaran</h5>
                <span class="badge bg-label-primary">{{ $model->status }}</span>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="180">Tanggal</td><td>: {{ $model->tanggal_bayar?->format('d-m-Y H:i') }}</td></tr>
                    <tr><td>SKRD</td><td>: {{ $model->skrd->nomor_skrd ?? '-' }}</td></tr>
                    <tr><td>Pemohon</td><td>: {{ $model->skrd->permohonan->pemohon_nama ?? '-' }}</td></tr>
                    <tr><td>Proyek</td><td>: {{ $model->skrd->permohonan->nama_proyek ?? '-' }}</td></tr>
                    <tr><td>Kanal</td><td>: {{ $model->kanal }}</td></tr>
                    <tr><td>Nomor Referensi</td><td>: <code>{{ $model->nomor_referensi }}</code></td></tr>
                    <tr><td>Jumlah Bayar</td><td>: <strong>Rp {{ number_format($model->jumlah_bayar, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Total SKRD</td><td>: Rp {{ number_format($model->skrd->total_rupiah ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><td>Dicatat oleh</td><td>: {{ $model->pencatat->nama ?? '-' }}</td></tr>
                    <tr><td>Catatan</td><td>: {{ $model->catatan }}</td></tr>
                </table>
                @if ($model->bukti_bayar_path)
                    <div class="mt-3">
                        <a href="{{ asset('storage/' . $model->bukti_bayar_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                            <i class="bx bx-file"></i> Lihat Bukti Bayar
                        </a>
                    </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('uji-pembayaran.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>
    </div>
@endsection
