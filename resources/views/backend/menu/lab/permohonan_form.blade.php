@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, [
            'route' => $route,
            'method' => $method,
        ]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        <h6 class="text-uppercase text-muted small">Data Pemohon</h6>
                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label>Nama Pemohon <span class="text-danger">*</span></label>
                                {!! Form::text('pemohon_nama', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-3">
                                <label>Tipe Identitas <span class="text-danger">*</span></label>
                                {!! Form::select('pemohon_identitas_tipe', [
                                    'NIK' => 'NIK',
                                    'NPWP' => 'NPWP',
                                    'NIB' => 'NIB',
                                ], null, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-3">
                                <label>Nomor Identitas <span class="text-danger">*</span></label>
                                {!! Form::text('pemohon_identitas_nomor', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Kontak (HP/WA) <span class="text-danger">*</span></label>
                                {!! Form::text('pemohon_kontak', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Email</label>
                                {!! Form::email('pemohon_email', null, ['class' => 'form-control']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-12">
                                <label>Alamat <span class="text-danger">*</span></label>
                                {!! Form::textarea('pemohon_alamat', null, ['class' => 'form-control', 'rows' => 2, 'required']) !!}
                            </div>
                        </div>

                        <hr>
                        <h6 class="text-uppercase text-muted small">Data Proyek / Material</h6>
                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label>Unit / UPT Pelayanan</label>
                                {!! Form::select('unit_id', $units, null, ['class' => 'form-control select2', 'placeholder' => '-- pilih unit --']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Tanggal Penerimaan Sampel</label>
                                {!! Form::date('tanggal_penerimaan_sampel', optional($model->tanggal_penerimaan_sampel)->format('Y-m-d'), ['class' => 'form-control']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Nama Proyek</label>
                                {!! Form::text('nama_proyek', null, ['class' => 'form-control']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Lokasi Proyek</label>
                                {!! Form::text('lokasi_proyek', null, ['class' => 'form-control']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-12">
                                <label>Deskripsi Material</label>
                                {!! Form::textarea('deskripsi_material', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>
                        </div>

                        <hr>
                        <h6 class="text-uppercase text-muted small d-flex justify-content-between align-items-center">
                            <span>Daftar Jenis Uji & Jumlah Sampel</span>
                            <button type="button" class="btn btn-outline-primary btn-sm" id="btn-add-item">
                                <i class="bx bx-plus"></i> Tambah Item
                            </button>
                        </h6>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered" id="tbl-items">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:40%">Jenis Uji</th>
                                        <th style="width:15%">Jumlah Sampel</th>
                                        <th style="width:15%">Tarif / Satuan</th>
                                        <th style="width:20%">Keterangan</th>
                                        <th style="width:10%"></th>
                                    </tr>
                                </thead>
                                <tbody id="items-body">
                                    @forelse ($itemsExisting as $idx => $it)
                                        <tr class="row-item">
                                            <td>
                                                <select name="items[{{ $idx }}][jenis_uji_id]" class="form-control jenis-select" required>
                                                    @foreach ($jenisUji as $ju)
                                                        <option value="{{ $ju->id }}" data-tarif="{{ $ju->tarif_satuan }}" data-nama="{{ $ju->nama_uji }}" @selected($ju->id == $it->jenis_uji_id)>
                                                            [{{ $ju->kategori }}] {{ $ju->nama_uji }} — Rp {{ number_format($ju->tarif_satuan, 0, ',', '.') }}/{{ $ju->satuan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="number" min="1" name="items[{{ $idx }}][jumlah_sampel]" value="{{ $it->jumlah_sampel }}" class="form-control qty-input" required></td>
                                            <td class="text-end tarif-cell">Rp {{ number_format($it->tarif_satuan_snapshot, 0, ',', '.') }}</td>
                                            <td><input type="text" name="items[{{ $idx }}][deskripsi_sampel]" value="{{ $it->deskripsi_sampel }}" class="form-control"></td>
                                            <td class="text-center"><button type="button" class="btn btn-danger btn-sm btn-del"><i class="fa fa-trash"></i></button></td>
                                        </tr>
                                    @empty
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-end">Estimasi total:</th>
                                        <th class="text-end" id="total-estimasi">Rp 0</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <template id="tpl-row">
                            <tr class="row-item">
                                <td>
                                    <select name="items[__IDX__][jenis_uji_id]" class="form-control jenis-select" required>
                                        <option value="">-- pilih jenis uji --</option>
                                        @foreach ($jenisUji as $ju)
                                            <option value="{{ $ju->id }}" data-tarif="{{ $ju->tarif_satuan }}" data-nama="{{ $ju->nama_uji }}">
                                                [{{ $ju->kategori }}] {{ $ju->nama_uji }} — Rp {{ number_format($ju->tarif_satuan, 0, ',', '.') }}/{{ $ju->satuan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td><input type="number" min="1" name="items[__IDX__][jumlah_sampel]" value="1" class="form-control qty-input" required></td>
                                <td class="text-end tarif-cell">Rp 0</td>
                                <td><input type="text" name="items[__IDX__][deskripsi_sampel]" class="form-control"></td>
                                <td class="text-center"><button type="button" class="btn btn-danger btn-sm btn-del"><i class="fa fa-trash"></i></button></td>
                            </tr>
                        </template>
                    </div>
                    <div class="card-footer text-end">
                        {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                        <a href="{{ route('permohonan-uji.index') }}" class="btn btn-warning">Batal</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Alur Pengujian</div>
                    <div class="card-body small">
                        <ol class="ps-3 mb-0">
                            <li>Diajukan (isi form ini)</li>
                            <li>Disurvey / verifikasi sampel</li>
                            <li>SKRD diterbitkan</li>
                            <li>Pembayaran ke kas daerah</li>
                            <li>Pengujian di laboratorium</li>
                            <li>Sertifikat hasil uji terbit</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>

    <script>
        (function () {
            const tpl = document.getElementById('tpl-row').innerHTML;
            const body = document.getElementById('items-body');
            let idx = {{ $itemsExisting->count() }};

            function formatRp(n) {
                return 'Rp ' + (n || 0).toLocaleString('id-ID');
            }

            function refreshRow(tr) {
                const sel = tr.querySelector('.jenis-select');
                const qty = parseInt(tr.querySelector('.qty-input').value || 0, 10);
                const opt = sel.options[sel.selectedIndex];
                const tarif = parseInt(opt?.dataset?.tarif || 0, 10);
                tr.querySelector('.tarif-cell').innerText = formatRp(tarif);
                tr.dataset.sub = (tarif * qty).toString();
                refreshTotal();
            }

            function refreshTotal() {
                let total = 0;
                document.querySelectorAll('#items-body tr.row-item').forEach(tr => {
                    total += parseInt(tr.dataset.sub || 0, 10);
                });
                document.getElementById('total-estimasi').innerText = formatRp(total);
            }

            document.getElementById('btn-add-item').addEventListener('click', () => {
                body.insertAdjacentHTML('beforeend', tpl.replace(/__IDX__/g, idx++));
                refreshTotal();
            });

            body.addEventListener('click', (e) => {
                const btn = e.target.closest('.btn-del');
                if (btn) {
                    btn.closest('tr').remove();
                    refreshTotal();
                }
            });

            body.addEventListener('change', (e) => {
                if (e.target.classList.contains('jenis-select') || e.target.classList.contains('qty-input')) {
                    refreshRow(e.target.closest('tr'));
                }
            });
            body.addEventListener('input', (e) => {
                if (e.target.classList.contains('qty-input')) {
                    refreshRow(e.target.closest('tr'));
                }
            });

            // init existing rows
            document.querySelectorAll('#items-body tr.row-item').forEach(refreshRow);
        })();
    </script>
@endsection
