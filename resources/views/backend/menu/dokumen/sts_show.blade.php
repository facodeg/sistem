@extends('template.app_layouts')

@section('content')
    @php
        $skrd = $model->skrd;
        $permohonan = $skrd->permohonan ?? null;
        $isSewa = $model->skrd_type === \App\Models\Retribusi\SewaSkrd::class;
    @endphp
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">STS <code>{{ $model->nomor_sts }}</code></h5>
                <a href="{{ route('dokumen.sts.cetak', $model->id) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-printer"></i> Cetak PDF
                </a>
            </div>
            <div class="card-body">
                <table class="table table-sm table-borderless">
                    <tr><td width="200">Tanggal Terbit</td><td>: {{ $model->tanggal_terbit?->format('d F Y') }}</td></tr>
                    <tr><td>Layanan</td><td>: {{ $isSewa ? 'Sewa Alat Berat' : 'Pengujian Material' }}</td></tr>
                    <tr><td>SKRD Terkait</td><td>: <code>{{ $skrd->nomor_skrd ?? '-' }}</code></td></tr>
                    <tr><td>Pemohon</td><td>: {{ $permohonan->pemohon_nama ?? '-' }}</td></tr>
                    <tr><td>Alamat</td><td>: {{ $permohonan->pemohon_alamat ?? '-' }}</td></tr>
                    <tr><td>Total Setoran</td><td>: <strong>Rp {{ number_format($model->total_rupiah, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Rekening Kas Daerah</td><td>: {{ $model->nomor_rekening_kas }} ({{ $model->bank_kas }})</td></tr>
                    <tr><td>Kode Rekening PAD</td><td>: {{ $model->kode_rekening_pad }}</td></tr>
                </table>
            </div>
            <div class="card-footer"><a href="{{ route('dokumen.sts.index') }}" class="btn btn-secondary btn-sm">← Kembali</a></div>
        </div>
    </div>
@endsection
