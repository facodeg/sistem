@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        {!! Form::model($model, [
            'route' => $route,
            'method' => $method,
        ]) !!}
        <div class="card mb-3">
            <div class="card-header">{{ $title }}</div>
            <div class="card-body">
                @if (!$permohonanSelected)
                    <div class="form-group mb-3">
                        <label>Pilih Permohonan (Dibayar / Pengujian) <span class="text-danger">*</span></label>
                        <select name="permohonan_id" class="form-control select2" required onchange="this.form.action='{{ url('admin/sertifikat-uji/create') }}?permohonan_id='+this.value;this.form.method='GET';this.form.submit();">
                            <option value="">-- pilih permohonan --</option>
                            @foreach ($permohonanList as $p)
                                <option value="{{ $p->id }}">
                                    {{ $p->nomor_registrasi }} — {{ $p->pemohon_nama }} ({{ $p->status }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="permohonan_id" value="{{ $permohonanSelected->id }}">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <small class="text-muted">Permohonan</small><br>
                            <strong>{{ $permohonanSelected->nomor_registrasi }}</strong> — {{ $permohonanSelected->pemohon_nama }}
                        </div>
                        <div class="col-md-6">
                            <small class="text-muted">Proyek</small><br>
                            {{ $permohonanSelected->nama_proyek ?? '-' }}
                        </div>
                    </div>

                    <h6 class="text-uppercase small text-muted">Hasil Uji per Sampel</h6>
                    @foreach ($permohonanSelected->items as $item)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong>{{ $item->jenisUji->nama_uji ?? '-' }}</strong>
                                    <span class="badge bg-label-secondary ms-2">{{ $item->jenisUji->kategori ?? '' }}</span>
                                    <small class="text-muted d-block">{{ $item->jenisUji->metode_standar ?? '' }} • {{ $item->jumlah_sampel }} sampel</small>
                                </div>
                                <button type="button" class="btn btn-outline-primary btn-sm btn-add-row" data-item="{{ $item->id }}">
                                    <i class="bx bx-plus"></i> Tambah Baris
                                </button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width:15%">Nomor Sampel</th>
                                            <th style="width:30%">Parameter</th>
                                            <th style="width:20%">Nilai</th>
                                            <th style="width:15%">Satuan</th>
                                            <th style="width:15%">Keterangan</th>
                                            <th style="width:5%"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="rows-container" data-item="{{ $item->id }}">
                                        @for ($i = 1; $i <= $item->jumlah_sampel; $i++)
                                            @php $idx = $item->id . '_' . $i; @endphp
                                            <tr>
                                                <td>
                                                    <input type="hidden" name="hasil[{{ $idx }}][item_id]" value="{{ $item->id }}">
                                                    <input type="text" name="hasil[{{ $idx }}][nomor_sampel]" value="S-{{ $item->id }}-{{ $i }}" class="form-control form-control-sm" required>
                                                </td>
                                                <td><input type="text" name="hasil[{{ $idx }}][parameter]" class="form-control form-control-sm" required placeholder="mis. Kuat tekan 28 hari"></td>
                                                <td><input type="text" name="hasil[{{ $idx }}][nilai]" class="form-control form-control-sm" required></td>
                                                <td><input type="text" name="hasil[{{ $idx }}][satuan]" class="form-control form-control-sm" placeholder="MPa / % / kg/m³"></td>
                                                <td><input type="text" name="hasil[{{ $idx }}][keterangan]" class="form-control form-control-sm"></td>
                                                <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-del-row"><i class="fa fa-trash"></i></button></td>
                                            </tr>
                                        @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endforeach

                    <div class="form-group mb-3">
                        <label>Kesimpulan / Catatan Analis</label>
                        {!! Form::textarea('kesimpulan', null, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>
                @endif
            </div>
            @if ($permohonanSelected)
                <div class="card-footer text-end">
                    {!! Form::submit($button, ['class' => 'btn btn-success']) !!}
                    <a href="{{ route('permohonan-uji.show', $permohonanSelected->id) }}" class="btn btn-warning">Batal</a>
                </div>
            @endif
        </div>
        {!! Form::close() !!}
    </div>

    @if ($permohonanSelected)
        <script>
            (function () {
                document.querySelectorAll('.btn-add-row').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const itemId = btn.dataset.item;
                        const tbody = document.querySelector(`.rows-container[data-item="${itemId}"]`);
                        const count = tbody.querySelectorAll('tr').length + 1;
                        const uid = itemId + '_' + Date.now();
                        const tr = document.createElement('tr');
                        tr.innerHTML = `
                            <td>
                                <input type="hidden" name="hasil[${uid}][item_id]" value="${itemId}">
                                <input type="text" name="hasil[${uid}][nomor_sampel]" value="S-${itemId}-${count}" class="form-control form-control-sm" required>
                            </td>
                            <td><input type="text" name="hasil[${uid}][parameter]" class="form-control form-control-sm" required></td>
                            <td><input type="text" name="hasil[${uid}][nilai]" class="form-control form-control-sm" required></td>
                            <td><input type="text" name="hasil[${uid}][satuan]" class="form-control form-control-sm"></td>
                            <td><input type="text" name="hasil[${uid}][keterangan]" class="form-control form-control-sm"></td>
                            <td class="text-center"><button type="button" class="btn btn-outline-danger btn-sm btn-del-row"><i class="fa fa-trash"></i></button></td>
                        `;
                        tbody.appendChild(tr);
                    });
                });
                document.addEventListener('click', (e) => {
                    const btn = e.target.closest('.btn-del-row');
                    if (btn) btn.closest('tr').remove();
                });
            })();
        </script>
    @endif
@endsection
