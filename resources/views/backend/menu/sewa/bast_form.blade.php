@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, [
            'route' => $route,
            'method' => $method,
            'files' => true,
            'enctype' => 'multipart/form-data',
        ]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        @if (!$permohonanSelected)
                            <div class="form-group mb-3">
                                <label>Pilih Permohonan (status Dibayar) <span class="text-danger">*</span></label>
                                <select name="permohonan_id" class="form-control select2" required
                                    onchange="this.form.action='{{ url('admin/sewa-bast/create') }}?permohonan_id='+this.value;this.form.method='GET';this.form.submit();">
                                    <option value="">-- pilih permohonan --</option>
                                    @foreach ($permohonanList as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->nomor_registrasi }} — {{ $p->pemohon_nama }} ({{ $p->alat->nama ?? '-' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="permohonan_id" value="{{ $permohonanSelected->id }}">
                            <div class="alert alert-light mb-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">Permohonan</small><br>
                                        <strong>{{ $permohonanSelected->nomor_registrasi }}</strong> — {{ $permohonanSelected->pemohon_nama }}
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Alat</small><br>
                                        <strong>{{ $permohonanSelected->alat->nama ?? '-' }}</strong> ({{ $permohonanSelected->alat->kode_alat ?? '' }})
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <small class="text-muted">Periode sewa</small><br>
                                        {{ $permohonanSelected->tanggal_mulai?->format('d-m-Y') }} s/d {{ $permohonanSelected->tanggal_selesai?->format('d-m-Y') }}
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <small class="text-muted">Lokasi pakai</small><br>
                                        {{ $permohonanSelected->lokasi_pakai }}
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group mb-3 col-md-4">
                                    <label>Jenis BAST <span class="text-danger">*</span></label>
                                    {!! Form::select('jenis', [
                                        'serah' => 'Penyerahan (Alat Keluar)',
                                        'kembali' => 'Pengembalian (Alat Masuk)',
                                    ], $defaultJenis, ['class' => 'form-control select2', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>Tanggal & Jam <span class="text-danger">*</span></label>
                                    {!! Form::datetimeLocal('tanggal_serah', now()->format('Y-m-d\TH:i'), ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>Operator</label>
                                    <select name="operator_user_id" class="form-control select2">
                                        <option value="">-- pilih operator --</option>
                                        @foreach ($operatorList as $op)
                                            <option value="{{ $op->id }}">{{ $op->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Lokasi Serah Terima</label>
                                    {!! Form::text('lokasi_serah', null, ['class' => 'form-control', 'placeholder' => 'mis. gudang UPT / lokasi proyek']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Latitude</label>
                                    {!! Form::text('latitude', null, ['class' => 'form-control', 'placeholder' => '-6.xxxxxxx']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Longitude</label>
                                    {!! Form::text('longitude', null, ['class' => 'form-control', 'placeholder' => '106.xxxxxxx']) !!}
                                </div>
                            </div>

                            <hr>
                            <h6 class="text-uppercase text-muted small">Kondisi Alat Saat Serah Terima</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-4">
                                    <label>Kondisi <span class="text-danger">*</span></label>
                                    {!! Form::select('kondisi', [
                                        'baik' => 'Baik',
                                        'rusak_ringan' => 'Rusak Ringan',
                                        'rusak_berat' => 'Rusak Berat',
                                    ], 'baik', ['class' => 'form-control select2', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>Jam HM (Hour Meter)</label>
                                    {!! Form::number('jam_hm', null, ['class' => 'form-control', 'step' => '0.1', 'min' => '0']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>BBM (%)</label>
                                    {!! Form::number('bbm_persen', null, ['class' => 'form-control', 'min' => '0', 'max' => '100']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Catatan Kondisi</label>
                                    {!! Form::textarea('catatan_kondisi', null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => 'Deskripsi kondisi alat (bocor, goresan, lampu, dsb.)']) !!}
                                </div>
                            </div>

                            <hr>
                            <h6 class="text-uppercase text-muted small">Penerima</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label>Nama Penerima <span class="text-danger">*</span></label>
                                    {!! Form::text('penerima_nama', $permohonanSelected->pemohon_nama, ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Kontak Penerima <span class="text-danger">*</span></label>
                                    {!! Form::text('penerima_kontak', $permohonanSelected->pemohon_kontak, ['class' => 'form-control', 'required']) !!}
                                </div>
                            </div>

                            <hr>
                            <h6 class="text-uppercase text-muted small">Tanda Tangan (opsional)</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label>Tanda Tangan Operator</label>
                                    {!! Form::file('tanda_tangan_operator', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Tanda Tangan Pemohon</label>
                                    {!! Form::file('tanda_tangan_pemohon', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Catatan Umum</label>
                                    {!! Form::textarea('catatan', null, ['class' => 'form-control', 'rows' => 2]) !!}
                                </div>
                            </div>
                        @endif
                    </div>
                    @if ($permohonanSelected)
                        <div class="card-footer text-end">
                            {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                            <a href="{{ route('permohonan-sewa.show', $permohonanSelected->id) }}" class="btn btn-warning">Batal</a>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Alur BAST</div>
                    <div class="card-body small">
                        <ol class="ps-3 mb-0">
                            <li><strong>Penyerahan (serah)</strong> — saat alat keluar ke pemohon. Alat otomatis berubah status jadi <em>disewa</em>.</li>
                            <li>Pemohon menggunakan alat selama periode sewa.</li>
                            <li><strong>Pengembalian (kembali)</strong> — saat alat dikembalikan. Permohonan otomatis jadi <em>Selesai</em>, alat kembali <em>tersedia</em> dengan kondisi yang dicatat.</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
@endsection
