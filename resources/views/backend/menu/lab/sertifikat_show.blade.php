@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">Sertifikat <code>{{ $model->nomor_sertifikat }}</code></h5>
                    <small class="text-muted">Diterbitkan {{ $model->tanggal_terbit?->format('d-m-Y') }} • v{{ $model->versi }}</small>
                </div>
                <span class="badge bg-label-{{ $model->status === 'aktif' ? 'success' : 'warning' }}">{{ ucfirst($model->status) }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Pemohon</h6>
                        <strong>{{ $model->permohonan->pemohon_nama ?? '-' }}</strong><br>
                        <small class="text-muted">{{ $model->permohonan->pemohon_alamat ?? '' }}</small>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Proyek</h6>
                        <strong>{{ $model->permohonan->nama_proyek ?? '-' }}</strong><br>
                        <small class="text-muted">{{ $model->permohonan->lokasi_proyek ?? '' }}</small>
                    </div>
                </div>

                @foreach ($model->hasil_uji_json ?? [] as $uji)
                    <div class="border rounded p-3 mb-3">
                        <h6 class="m-0">{{ $uji['nama_uji'] ?? '-' }} <small class="text-muted">({{ $uji['kode_uji'] ?? '' }})</small></h6>
                        <small class="text-muted">Metode: {{ $uji['metode_standar'] ?? '-' }} • {{ $uji['jumlah_sampel'] ?? 0 }} sampel</small>
                        <table class="table table-sm table-bordered mt-2 mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>No. Sampel</th>
                                    <th>Parameter</th>
                                    <th>Nilai</th>
                                    <th>Satuan</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($uji['hasil'] ?? [] as $row)
                                    <tr>
                                        <td>{{ $row['nomor_sampel'] ?? '-' }}</td>
                                        <td>{{ $row['parameter'] ?? '-' }}</td>
                                        <td><strong>{{ $row['nilai'] ?? '-' }}</strong></td>
                                        <td>{{ $row['satuan'] ?? '' }}</td>
                                        <td>{{ $row['keterangan'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endforeach

                @if ($model->kesimpulan)
                    <div class="alert alert-light">
                        <strong>Kesimpulan:</strong><br>{{ $model->kesimpulan }}
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <div>
                    <a href="{{ route('sertifikat-uji.index') }}" class="btn btn-secondary btn-sm">Daftar Sertifikat</a>
                    <a href="{{ route('permohonan-uji.show', $model->permohonan_id) }}" class="btn btn-outline-info btn-sm">Detail Permohonan</a>
                </div>
                <small class="text-muted">Diterbitkan oleh: {{ $model->penerbit->nama ?? '-' }}</small>
            </div>
        </div>
    </div>
@endsection
