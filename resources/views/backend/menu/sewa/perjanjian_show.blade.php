@extends('template.app_layouts')

@section('content')
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">Perjanjian <code>{{ $model->nomor_perjanjian }}</code></h5>
                    <small class="text-muted">{{ $model->tanggal_terbit?->translatedFormat('d F Y') }}</small>
                </div>
                @php
                    $cls = match ($model->status) {
                        'ditandatangani' => 'bg-label-success',
                        'dibatalkan' => 'bg-label-danger',
                        default => 'bg-label-secondary',
                    };
                @endphp
                <span class="badge {{ $cls }} text-uppercase align-self-center">{{ $model->status }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Pihak Pertama</h6>
                        <strong>{{ $model->pihak_pertama_nama }}</strong><br>
                        <small class="text-muted">{{ $model->pihak_pertama_jabatan }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Pihak Kedua</h6>
                        <strong>{{ $model->pihak_kedua_nama }}</strong><br>
                        <small class="text-muted">{{ $model->pihak_kedua_jabatan ?? '-' }}</small>
                    </div>
                </div>

                <table class="table table-sm table-borderless">
                    <tr><td width="200">Permohonan</td><td>: <code>{{ $model->permohonan->nomor_registrasi ?? '-' }}</code></td></tr>
                    <tr><td>Alat</td><td>: {{ $model->permohonan->alat->nama ?? '-' }}</td></tr>
                    <tr><td>Nilai Kontrak</td><td>: <strong>Rp {{ number_format($model->nilai_kontrak, 0, ',', '.') }}</strong></td></tr>
                </table>

                <h6 class="text-uppercase small text-muted mt-3">Objek Perjanjian</h6>
                <div class="alert alert-light">{{ $model->objek_perjanjian }}</div>

                @if ($model->hak_kewajiban_upt)
                    <h6 class="text-uppercase small text-muted">Hak & Kewajiban UPT</h6>
                    <div class="alert alert-light" style="white-space: pre-line">{{ $model->hak_kewajiban_upt }}</div>
                @endif
                @if ($model->hak_kewajiban_pemohon)
                    <h6 class="text-uppercase small text-muted">Hak & Kewajiban Pemohon</h6>
                    <div class="alert alert-light" style="white-space: pre-line">{{ $model->hak_kewajiban_pemohon }}</div>
                @endif
                @if ($model->ketentuan_denda)
                    <h6 class="text-uppercase small text-muted">Ketentuan Denda</h6>
                    <div class="alert alert-light" style="white-space: pre-line">{{ $model->ketentuan_denda }}</div>
                @endif
                @if ($model->ketentuan_lain)
                    <h6 class="text-uppercase small text-muted">Ketentuan Lain</h6>
                    <div class="alert alert-light" style="white-space: pre-line">{{ $model->ketentuan_lain }}</div>
                @endif

                @if ($model->ditandatangani_pada)
                    <div class="alert alert-success">
                        <i class="bx bx-check-circle"></i> Ditandatangani oleh <strong>{{ $model->penandatangan->nama ?? '-' }}</strong>
                        pada {{ $model->ditandatangani_pada->translatedFormat('d F Y H:i') }}.
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>
                    <a href="{{ route('perjanjian-sewa.index') }}" class="btn btn-secondary btn-sm">← Daftar</a>
                    <a href="{{ route('perjanjian-sewa.cetak', $model->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                        <i class="bx bx-printer"></i> Cetak PDF
                    </a>
                </div>
                @if ($model->status === 'draft')
                    <div>
                        <form action="{{ route('perjanjian-sewa.ttd', $model->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tanda tangan perjanjian sekarang?')">
                            @csrf
                            <input type="text" name="catatan" class="form-control form-control-sm d-inline-block" style="width:200px" placeholder="Catatan (opsional)">
                            <button class="btn btn-success btn-sm"><i class="bx bx-edit"></i> Tanda Tangan (Kepala UPT)</button>
                        </form>
                        <form action="{{ route('perjanjian-sewa.batal', $model->id) }}" method="POST" class="d-inline ms-1">
                            @csrf
                            <input type="text" name="catatan" class="form-control form-control-sm d-inline-block" style="width:200px" placeholder="Alasan" required>
                            <button class="btn btn-outline-danger btn-sm"><i class="bx bx-x"></i> Batalkan</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
