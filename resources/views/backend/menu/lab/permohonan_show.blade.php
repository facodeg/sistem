@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">Permohonan <code>{{ $model->nomor_registrasi }}</code></h5>
                    <small class="text-muted">Diajukan {{ $model->tanggal_pengajuan?->format('d-m-Y H:i') }}</small>
                </div>
                <div>@include('backend.menu.lab.partials._status_badge', ['status' => $model->status])</div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Pemohon</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Nama</td><td>: {{ $model->pemohon_nama }}</td></tr>
                            <tr><td>Identitas</td><td>: {{ $model->pemohon_identitas_tipe }} — {{ $model->pemohon_identitas_nomor }}</td></tr>
                            <tr><td>Kontak</td><td>: {{ $model->pemohon_kontak }} {{ $model->pemohon_email ? ' • ' . $model->pemohon_email : '' }}</td></tr>
                            <tr><td>Alamat</td><td>: {{ $model->pemohon_alamat }}</td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Proyek</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Unit / UPT</td><td>: {{ $model->unit->name ?? '-' }}</td></tr>
                            <tr><td>Nama Proyek</td><td>: {{ $model->nama_proyek ?? '-' }}</td></tr>
                            <tr><td>Lokasi</td><td>: {{ $model->lokasi_proyek ?? '-' }}</td></tr>
                            <tr><td>Penerimaan Sampel</td><td>: {{ optional($model->tanggal_penerimaan_sampel)->format('d-m-Y') ?: '-' }}</td></tr>
                        </table>
                    </div>
                </div>
                @if ($model->deskripsi_material)
                    <div class="alert alert-light">
                        <strong>Deskripsi Material</strong><br>{{ $model->deskripsi_material }}
                    </div>
                @endif

                <h6 class="text-uppercase small text-muted mt-3">Daftar Jenis Uji</h6>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Jenis Uji</th>
                            <th>Metode</th>
                            <th class="text-end">Jumlah Sampel</th>
                            <th class="text-end">Tarif Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($model->items as $it)
                            @php $sub = (int) $it->tarif_satuan_snapshot * (int) $it->jumlah_sampel; @endphp
                            <tr>
                                <td>{{ $it->jenisUji->kode_uji ?? '-' }}</td>
                                <td>{{ $it->jenisUji->nama_uji ?? '-' }}</td>
                                <td>{{ $it->jenisUji->metode_standar ?? '-' }}</td>
                                <td class="text-end">{{ $it->jumlah_sampel }}</td>
                                <td class="text-end">Rp {{ number_format($it->tarif_satuan_snapshot, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($model->catatan_penolakan)
                    <div class="alert alert-danger">
                        <strong>Alasan Penolakan/Pembatalan:</strong> {{ $model->catatan_penolakan }}
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex gap-2 flex-wrap">
                @if ($model->status === 'Diajukan')
                    <form action="{{ route('permohonan-uji.status', $model->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Disurvey">
                        <button class="btn btn-info btn-sm"><i class="bx bx-search-alt"></i> Tandai Disurvey</button>
                    </form>
                @endif
                @if (in_array($model->status, ['Diajukan', 'Disurvey']) && !$model->skrd)
                    <form action="{{ route('permohonan-uji.skrd.terbit', $model->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Terbitkan SKRD sekarang?')">
                        @csrf
                        <button class="btn btn-primary btn-sm"><i class="bx bx-file"></i> Terbitkan SKRD</button>
                    </form>
                @endif
                @if ($model->status === 'Dibayar')
                    <form action="{{ route('permohonan-uji.status', $model->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Pengujian">
                        <button class="btn btn-outline-info btn-sm"><i class="bx bx-microchip"></i> Mulai Pengujian</button>
                    </form>
                @endif
                @if (in_array($model->status, ['Dibayar', 'Pengujian']) && $model->sertifikat->where('status', 'aktif')->isEmpty())
                    <a href="{{ route('sertifikat-uji.create', ['permohonan_id' => $model->id]) }}" class="btn btn-success btn-sm">
                        <i class="bx bx-certification"></i> Terbitkan Sertifikat
                    </a>
                @endif
                @if (in_array($model->status, ['Diajukan', 'Disurvey', 'SKRD_Terbit']))
                    <form action="{{ route('permohonan-uji.status', $model->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Ditolak">
                        <input type="text" name="catatan" class="form-control form-control-sm d-inline-block" style="width:240px" placeholder="Alasan penolakan" required>
                        <button class="btn btn-danger btn-sm"><i class="bx bx-x"></i> Tolak</button>
                    </form>
                @endif
            </div>
        </div>

        @if ($model->skrd)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                    <h6 class="m-0">SKRD <code>{{ $model->skrd->nomor_skrd }}</code></h6>
                    <span class="badge bg-label-primary text-uppercase">{{ $model->skrd->status_skrd }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><small class="text-muted">Tanggal Terbit</small><br>{{ $model->skrd->tanggal_terbit?->format('d-m-Y') }}</div>
                        <div class="col-md-4"><small class="text-muted">Jatuh Tempo</small><br>{{ $model->skrd->tanggal_jatuh_tempo?->format('d-m-Y') }}</div>
                        <div class="col-md-4"><small class="text-muted">Total</small><br><strong>Rp {{ number_format($model->skrd->total_rupiah, 0, ',', '.') }}</strong></div>
                    </div>

                    @if ($model->skrd->pembayaran->isNotEmpty())
                        <h6 class="mt-2">Riwayat Pembayaran</h6>
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kanal</th>
                                    <th>Referensi</th>
                                    <th class="text-end">Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($model->skrd->pembayaran as $bay)
                                    <tr>
                                        <td>{{ $bay->tanggal_bayar?->format('d-m-Y H:i') }}</td>
                                        <td>{{ $bay->kanal }}</td>
                                        <td>{{ $bay->nomor_referensi }}</td>
                                        <td class="text-end">Rp {{ number_format($bay->jumlah_bayar, 0, ',', '.') }}</td>
                                        <td><span class="badge bg-label-info">{{ $bay->status }}</span></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <div class="mt-3">
                        @if ($model->skrd->status_skrd === 'terbit')
                            <a href="{{ route('uji-pembayaran.create', ['skrd_id' => $model->skrd->id]) }}" class="btn btn-success btn-sm">
                                <i class="bx bx-money"></i> Catat Pembayaran
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if ($model->sertifikat->isNotEmpty())
            <div class="card">
                <div class="card-header">Sertifikat Uji</div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Nomor</th>
                                <th>Tanggal</th>
                                <th>Versi</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->sertifikat as $sert)
                                <tr>
                                    <td><code>{{ $sert->nomor_sertifikat }}</code></td>
                                    <td>{{ $sert->tanggal_terbit?->format('d-m-Y') }}</td>
                                    <td>v{{ $sert->versi }}</td>
                                    <td><span class="badge bg-label-info">{{ $sert->status }}</span></td>
                                    <td>
                                        <a href="{{ route('sertifikat-uji.show', $sert->id) }}" class="btn btn-info btn-sm">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
