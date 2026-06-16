@extends('template.app_layouts')

@section('content')
    @php
        $skrd = $model->skrd;
        $pemohon = $skrd->permohonan->pemohon_nama ?? '-';
    @endphp
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">Nota Dinas <code>{{ $model->nomor_nota }}</code></h5>
                    <small class="text-muted">{{ $model->tanggal_terbit?->translatedFormat('d F Y') }}</small>
                </div>
                <div>
                    @php
                        $cls = match ($model->status) {
                            'disetujui' => 'bg-label-success',
                            'ditolak' => 'bg-label-danger',
                            default => 'bg-label-secondary',
                        };
                    @endphp
                    <span class="badge {{ $cls }} text-uppercase align-self-center">{{ $model->status }}</span>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="200">Perihal</td><td>: {{ $model->perihal }}</td></tr>
                    <tr><td>SKRD Terkait</td><td>: <code>{{ $skrd->nomor_skrd ?? '-' }}</code></td></tr>
                    <tr><td>Pemohon</td><td>: {{ $pemohon }}</td></tr>
                    <tr><td>Jumlah Transfer</td><td>: <strong>Rp {{ number_format($model->jumlah_transfer, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Rekening Tujuan</td><td>: {{ $model->rekening_tujuan }} ({{ $model->bank_tujuan }})</td></tr>
                    <tr><td>Atas Nama</td><td>: {{ $model->atas_nama }}</td></tr>
                    <tr><td>Dibuat oleh</td><td>: {{ $model->pembuat->nama ?? '-' }}</td></tr>
                    @if ($model->status !== 'draft')
                        <tr><td>Diputuskan oleh</td><td>: {{ $model->penyetuju->nama ?? '-' }} pada {{ $model->disetujui_pada?->translatedFormat('d F Y H:i') }}</td></tr>
                        @if ($model->catatan_persetujuan)
                            <tr><td>Catatan</td><td>: {{ $model->catatan_persetujuan }}</td></tr>
                        @endif
                    @endif
                </table>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>
                    <a href="{{ route('nota-dinas.index') }}" class="btn btn-secondary btn-sm">← Daftar Nota</a>
                    <a href="{{ route('nota-dinas.cetak', $model->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-printer"></i> Cetak PDF
                    </a>
                </div>
                @if ($model->status === 'draft')
                    <div>
                        <form action="{{ route('nota-dinas.setujui', $model->id) }}" method="POST" class="d-inline">
                            @csrf
                            <input type="text" name="catatan_persetujuan" class="form-control form-control-sm d-inline-block" style="width:200px" placeholder="Catatan (opsional)">
                            <button class="btn btn-success btn-sm"><i class="bx bx-check"></i> Setujui (PPK-SKPD)</button>
                        </form>
                        <form action="{{ route('nota-dinas.tolak', $model->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            <input type="text" name="catatan_persetujuan" class="form-control form-control-sm d-inline-block" style="width:200px" placeholder="Alasan" required>
                            <button class="btn btn-danger btn-sm"><i class="bx bx-x"></i> Tolak</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
