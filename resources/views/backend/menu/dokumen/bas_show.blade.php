@extends('template.app_layouts')

@section('content')
    @php
        $permohonan = $model->permohonan;
        $isSewa = $model->permohonan_type === \App\Models\Retribusi\PermohonanSewa::class;
        $param = $model->parameter_teknis_json ?? [];
    @endphp
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">BAS <code>{{ $model->nomor_bas }}</code></h5>
                <a href="{{ route('dokumen.bas.cetak', $model->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-printer"></i> Cetak PDF
                </a>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="200">Tanggal Survey</td><td>: {{ $model->tanggal_survey?->format('d F Y') }}</td></tr>
                    <tr><td>Layanan</td><td>: {{ $isSewa ? 'Sewa Alat Berat' : 'Pengujian Material' }}</td></tr>
                    <tr><td>Permohonan</td><td>: <code>{{ $permohonan->nomor_registrasi ?? '-' }}</code></td></tr>
                    <tr><td>Pemohon</td><td>: {{ $permohonan->pemohon_nama ?? '-' }}</td></tr>
                    <tr><td>Surveyor</td><td>: {{ $model->surveyor->nama ?? '-' }}</td></tr>
                    <tr><td>Lokasi Survey</td><td>: {{ $model->lokasi_survey }}</td></tr>
                    <tr><td>Keputusan</td><td>: <span class="badge bg-label-success">{{ str_replace('_', ' ', $model->keputusan) }}</span></td></tr>
                </table>

                <hr>
                <h6 class="text-uppercase small text-muted">Hasil Survey</h6>
                <div class="alert alert-light">{{ $model->hasil_survey }}</div>

                @if ($model->rekomendasi)
                    <h6 class="text-uppercase small text-muted">Rekomendasi</h6>
                    <div class="alert alert-light">{{ $model->rekomendasi }}</div>
                @endif

                @if ($param)
                    <h6 class="text-uppercase small text-muted">Parameter Teknis</h6>
                    <table class="table table-sm table-bordered">
                        @foreach ($param as $k => $v)
                            <tr>
                                <td style="width:30%">{{ str_replace('_', ' ', ucfirst($k)) }}</td>
                                <td>{{ is_array($v) ? json_encode($v) : $v }}</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div>
            <div class="card-footer"><a href="{{ route('dokumen.bas.index') }}" class="btn btn-secondary btn-sm">← Kembali</a></div>
        </div>
    </div>
@endsection
