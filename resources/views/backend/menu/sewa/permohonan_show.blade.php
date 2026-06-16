@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">Permohonan <code>{{ $model->nomor_registrasi }}</code></h5>
                    <small class="text-muted">Diajukan {{ $model->tanggal_pengajuan?->format('d-m-Y H:i') }}</small>
                </div>
                <div>
                    @include('backend.menu.sewa.partials._status_badge', ['status' => $model->status])
                </div>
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
                        <h6 class="text-uppercase small text-muted">Sewa</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Alat</td><td>: {{ $model->alat->nama ?? '-' }} ({{ $model->alat->kode_alat ?? '' }})</td></tr>
                            <tr><td>Unit / UPT</td><td>: {{ $model->unit->name ?? '-' }}</td></tr>
                            <tr><td>Lokasi</td><td>: {{ $model->lokasi_pakai }}</td></tr>
                            <tr><td>Periode</td><td>: {{ $model->tanggal_mulai?->format('d-m-Y') }} s/d {{ $model->tanggal_selesai?->format('d-m-Y') }}</td></tr>
                            <tr><td>Jam operasional</td><td>: {{ $model->estimasi_jam_operasional }} jam</td></tr>
                            <tr><td>Mobilisasi</td><td>: {{ $model->jarak_mobilisasi_km }} km</td></tr>
                        </table>
                    </div>
                </div>
                @if ($model->deskripsi_pekerjaan)
                    <div class="alert alert-light">
                        <strong>Deskripsi Pekerjaan</strong><br>{{ $model->deskripsi_pekerjaan }}
                    </div>
                @endif
                @if ($model->catatan_penolakan)
                    <div class="alert alert-danger">
                        <strong>Alasan Penolakan/Pembatalan:</strong> {{ $model->catatan_penolakan }}
                    </div>
                @endif
            </div>
            <div class="card-footer d-flex gap-2 flex-wrap">
                @if ($model->status === 'Diajukan')
                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#modal-survey">
                        <i class="bx bx-search-alt"></i> Form Survey
                    </button>
                @endif
                @if (in_array($model->status, ['Diajukan', 'Disurvey']) && !$model->skrd)
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modal-skrd">
                        <i class="bx bx-file"></i> Terbitkan SKRD
                    </button>
                @endif
                @if ($model->status === 'Dibayar')
                    @php
                        $hasSerah = $model->bast->where('jenis', 'serah')->count() > 0;
                        $hasKembali = $model->bast->where('jenis', 'kembali')->count() > 0;
                    @endphp
                    @if (!$hasSerah)
                        <a href="{{ route('sewa-bast.create', ['permohonan_id' => $model->id]) }}" class="btn btn-success btn-sm">
                            <i class="bx bx-log-out"></i> Terbitkan BAST Penyerahan
                        </a>
                    @elseif (!$hasKembali)
                        <a href="{{ route('sewa-bast.create', ['permohonan_id' => $model->id]) }}" class="btn btn-success btn-sm">
                            <i class="bx bx-log-in"></i> Terbitkan BAST Pengembalian
                        </a>
                    @endif
                @endif
                @if (in_array($model->status, ['Disetujui_PA', 'Dibayar']) && !$model->perjanjian)
                    <a href="{{ route('perjanjian-sewa.create', ['permohonan_id' => $model->id]) }}" class="btn btn-outline-success btn-sm">
                        <i class="bx bx-file"></i> Buat Perjanjian Sewa
                    </a>
                @endif
                @if (in_array($model->status, ['Diajukan', 'Disurvey', 'SKRD_Terbit']))
                    <form action="{{ route('permohonan-sewa.status', $model->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="status" value="Ditolak">
                        <input type="text" name="catatan" class="form-control form-control-sm d-inline-block" style="width:240px" placeholder="Alasan penolakan" required>
                        <button class="btn btn-danger btn-sm"><i class="bx bx-x"></i> Tolak</button>
                    </form>
                @endif
            </div>

            {{-- Modal Survey --}}
            <div class="modal fade" id="modal-survey" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('permohonan-sewa.status', $model->id) }}" method="POST" class="modal-content">
                        @csrf
                        <input type="hidden" name="status" value="Disurvey">
                        <div class="modal-header">
                            <h5 class="modal-title">Form Survey Lapangan & Verifikasi Teknis</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-light small">
                                Input parameter teknis hasil survey lapangan. Parameter ini akan memperbarui data permohonan dan otomatis menjadi dasar Berita Acara Survey (BAS).
                            </div>
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label>Jam Operasional Efektif</label>
                                    <input type="number" step="0.5" min="0" name="jam_operasional_efektif" value="{{ $model->estimasi_jam_operasional }}" class="form-control">
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Jarak Mobilisasi (km)</label>
                                    <input type="number" step="0.1" min="0" name="jarak_mobilisasi_km" value="{{ $model->jarak_mobilisasi_km }}" class="form-control">
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Latitude Lokasi</label>
                                    <input type="text" name="latitude" class="form-control" placeholder="-6.xxxxxxx">
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Longitude Lokasi</label>
                                    <input type="text" name="longitude" class="form-control" placeholder="106.xxxxxxx">
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Kondisi Lokasi</label>
                                    <textarea name="kondisi_lokasi" class="form-control" rows="2" placeholder="Deskripsi akses jalan, medan kerja, kondisi tanah, dsb."></textarea>
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Hasil Survey</label>
                                    <textarea name="hasil_survey" class="form-control" rows="3" placeholder="Ringkasan hasil survey dan kesesuaian dengan permohonan"></textarea>
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Keputusan Survey</label>
                                    <select name="keputusan_survey" class="form-control">
                                        <option value="layak">Layak</option>
                                        <option value="perlu_revisi">Perlu Revisi</option>
                                        <option value="tidak_layak">Tidak Layak</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                            <button type="submit" class="btn btn-info"><i class="bx bx-check"></i> Simpan Survey & Tandai Disurvey</button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Modal Terbitkan SKRD dengan biaya tambahan --}}
            <div class="modal fade" id="modal-skrd" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('permohonan-sewa.skrd.terbit', $model->id) }}" method="POST" class="modal-content">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Terbitkan SKRD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="alert alert-light small">
                                Tarif otomatis dihitung dari <strong>jam operasional × tarif/jam</strong> + <strong>hari × tarif/hari</strong> + <strong>km × tarif mobilisasi</strong>.
                                Tambahkan biaya tambahan manual di bawah jika diperlukan.
                            </div>
                            <h6 class="text-uppercase text-muted small">Biaya Tambahan (Opsional)</h6>
                            <table class="table table-sm table-bordered" id="tbl-biaya">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:35%">Nama Biaya</th>
                                        <th style="width:20%">Jumlah (Rp)</th>
                                        <th style="width:35%">Keterangan</th>
                                        <th style="width:10%"></th>
                                    </tr>
                                </thead>
                                <tbody id="body-biaya"></tbody>
                            </table>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-biaya">
                                <i class="bx bx-plus"></i> Tambah Biaya
                            </button>

                            <template id="tpl-biaya">
                                <tr>
                                    <td><input type="text" name="biaya_tambahan[__I__][nama]" class="form-control form-control-sm" placeholder="mis. Biaya Operator" required></td>
                                    <td><input type="number" min="1" name="biaya_tambahan[__I__][jumlah]" class="form-control form-control-sm" required></td>
                                    <td><input type="text" name="biaya_tambahan[__I__][keterangan]" class="form-control form-control-sm"></td>
                                    <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger btn-del-biaya"><i class="fa fa-trash"></i></button></td>
                                </tr>
                            </template>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary"><i class="bx bx-file"></i> Terbitkan SKRD</button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                (function () {
                    const tpl = document.getElementById('tpl-biaya').innerHTML;
                    const body = document.getElementById('body-biaya');
                    let idx = 0;
                    document.getElementById('btn-add-biaya').addEventListener('click', () => {
                        body.insertAdjacentHTML('beforeend', tpl.replace(/__I__/g, idx++));
                    });
                    body.addEventListener('click', (e) => {
                        const btn = e.target.closest('.btn-del-biaya');
                        if (btn) btn.closest('tr').remove();
                    });
                })();
            </script>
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
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Komponen</th>
                                <th class="text-end">Kuantitas</th>
                                <th class="text-end">Tarif Satuan</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->skrd->rincian_json ?? [] as $row)
                                <tr>
                                    <td>{{ $row['nama'] }}</td>
                                    <td class="text-end">{{ $row['kuantitas'] }}</td>
                                    <td class="text-end">Rp {{ number_format($row['tarif_satuan'], 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">TOTAL</th>
                                <th class="text-end">Rp {{ number_format($model->skrd->total_rupiah, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    @if ($model->skrd->pembayaran->isNotEmpty())
                        <h6 class="mt-4">Riwayat Pembayaran</h6>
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
                            <a href="{{ route('sewa-pembayaran.create', ['skrd_id' => $model->skrd->id]) }}" class="btn btn-success btn-sm">
                                <i class="bx bx-money"></i> Catat Pembayaran
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        @if ($model->perjanjian ?? null)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between">
                    <h6 class="m-0">Perjanjian Sewa <code>{{ $model->perjanjian->nomor_perjanjian }}</code></h6>
                    @php
                        $clsP = match ($model->perjanjian->status) {
                            'ditandatangani' => 'bg-label-success',
                            'dibatalkan' => 'bg-label-danger',
                            default => 'bg-label-secondary',
                        };
                    @endphp
                    <span class="badge {{ $clsP }}">{{ $model->perjanjian->status }}</span>
                </div>
                <div class="card-body">
                    <p class="mb-1"><small class="text-muted">Nilai Kontrak:</small> <strong>Rp {{ number_format($model->perjanjian->nilai_kontrak, 0, ',', '.') }}</strong></p>
                    <p class="mb-0"><small class="text-muted">Tanggal:</small> {{ $model->perjanjian->tanggal_terbit?->format('d-m-Y') }}</p>
                    <div class="mt-2">
                        <a href="{{ route('perjanjian-sewa.show', $model->perjanjian->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i> Detail</a>
                        <a href="{{ route('perjanjian-sewa.cetak', $model->perjanjian->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i> Cetak</a>
                    </div>
                </div>
            </div>
        @endif

        @if ($model->bast->isNotEmpty())
            <div class="card">
                <div class="card-header">Berita Acara Serah Terima</div>
                <div class="card-body">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Nomor BAST</th>
                                <th>Jenis</th>
                                <th>Tanggal</th>
                                <th>Penerima</th>
                                <th>Kondisi</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($model->bast as $b)
                                @php $k = $b->kondisi_serah_json ?? []; @endphp
                                <tr>
                                    <td><code>{{ $b->nomor_bast }}</code></td>
                                    <td>
                                        @if ($b->jenis === 'serah')
                                            <span class="badge bg-label-primary">Penyerahan</span>
                                        @else
                                            <span class="badge bg-label-success">Pengembalian</span>
                                        @endif
                                    </td>
                                    <td>{{ $b->tanggal_serah?->format('d-m-Y H:i') }}</td>
                                    <td>{{ $b->penerima_nama }}</td>
                                    <td><span class="badge bg-label-info">{{ str_replace('_', ' ', $k['kondisi'] ?? '-') }}</span></td>
                                    <td>
                                        <a href="{{ route('sewa-bast.show', $b->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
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
