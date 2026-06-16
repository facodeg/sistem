@extends('template.app_layouts')

@section('content')
    @php
        $kondisi = $model->kondisi_serah_json ?? [];
    @endphp
    <div class="col-md-10">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">
                        BAST <code>{{ $model->nomor_bast }}</code>
                        @if ($model->jenis === 'serah')
                            <span class="badge bg-label-primary ms-2">Penyerahan</span>
                        @else
                            <span class="badge bg-label-success ms-2">Pengembalian</span>
                        @endif
                    </h5>
                    <small class="text-muted">{{ $model->tanggal_serah?->format('d-m-Y H:i') }}</small>
                </div>
                <div>
                    {!! Form::open([
                        'route' => ['sewa-bast.destroy', $model->id],
                        'method' => 'DELETE',
                        'class' => 'd-inline',
                        'onsubmit' => 'return confirm("Hapus BAST akan mengembalikan status alat dan permohonan. Lanjutkan?")',
                    ]) !!}
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa fa-trash"></i> Hapus</button>
                    {!! Form::close() !!}
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Permohonan</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Nomor Reg</td><td>: <code>{{ $model->permohonan->nomor_registrasi ?? '-' }}</code></td></tr>
                            <tr><td>Pemohon</td><td>: {{ $model->permohonan->pemohon_nama ?? '-' }}</td></tr>
                            <tr><td>Lokasi pakai</td><td>: {{ $model->permohonan->lokasi_pakai ?? '-' }}</td></tr>
                            <tr><td>Periode sewa</td><td>: {{ $model->permohonan->tanggal_mulai?->format('d-m-Y') }} s/d {{ $model->permohonan->tanggal_selesai?->format('d-m-Y') }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Alat Berat</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Nama</td><td>: {{ $model->alat->nama ?? '-' }}</td></tr>
                            <tr><td>Kode</td><td>: {{ $model->alat->kode_alat ?? '-' }}</td></tr>
                            <tr><td>Jenis</td><td>: {{ $model->alat->jenis ?? '-' }}</td></tr>
                            <tr><td>Nopol</td><td>: {{ $model->alat->nomor_polisi ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>

                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Serah Terima</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Tanggal</td><td>: {{ $model->tanggal_serah?->format('d-m-Y H:i') }}</td></tr>
                            <tr><td>Lokasi</td><td>: {{ $model->lokasi_serah ?? '-' }}</td></tr>
                            <tr><td>Koordinat</td><td>: {{ $model->latitude }}, {{ $model->longitude }}</td></tr>
                            <tr><td>Operator</td><td>: {{ $model->operator->nama ?? '-' }}</td></tr>
                            <tr><td>Penerima</td><td>: {{ $model->penerima_nama }}</td></tr>
                            <tr><td>Kontak</td><td>: {{ $model->penerima_kontak }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Kondisi Alat</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Kondisi</td><td>: <span class="badge bg-label-info">{{ str_replace('_', ' ', $kondisi['kondisi'] ?? '-') }}</span></td></tr>
                            <tr><td>Jam HM</td><td>: {{ $kondisi['jam_hm'] ?? '-' }}</td></tr>
                            <tr><td>BBM</td><td>: {{ isset($kondisi['bbm_persen']) ? $kondisi['bbm_persen'] . '%' : '-' }}</td></tr>
                            <tr><td>Catatan kondisi</td><td>: {{ $kondisi['catatan'] ?? '-' }}</td></tr>
                        </table>
                    </div>
                </div>

                @if ($model->catatan)
                    <div class="alert alert-light mt-3">
                        <strong>Catatan:</strong> {{ $model->catatan }}
                    </div>
                @endif

                @if ($model->tanda_tangan_operator_path || $model->tanda_tangan_pemohon_path)
                    <div class="row mt-3">
                        <div class="col-md-6 text-center">
                            @if ($model->tanda_tangan_operator_path)
                                <img src="{{ asset('storage/' . $model->tanda_tangan_operator_path) }}" style="max-height:120px;">
                                <div><small class="text-muted">Tanda tangan Operator</small></div>
                            @endif
                        </div>
                        <div class="col-md-6 text-center">
                            @if ($model->tanda_tangan_pemohon_path)
                                <img src="{{ asset('storage/' . $model->tanda_tangan_pemohon_path) }}" style="max-height:120px;">
                                <div><small class="text-muted">Tanda tangan Pemohon</small></div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('sewa-bast.index') }}" class="btn btn-secondary btn-sm">Daftar BAST</a>
                <a href="{{ route('permohonan-sewa.show', $model->permohonan_id) }}" class="btn btn-outline-info btn-sm">Detail Permohonan</a>
            </div>
        </div>
    </div>
@endsection
