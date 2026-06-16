@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center">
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
                            <div class="row">
                                <div class="form-group mb-3 col-md-8">
                                    <label for="nama">Nama Alat <span class="text-danger">*</span></label>
                                    {!! Form::text('nama', null, ['class' => 'form-control', 'required', 'autofocus']) !!}
                                    <span class="text-danger">{{ $errors->first('nama') }}</span>
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="jenis">Jenis <span class="text-danger">*</span></label>
                                    {!! Form::select('jenis', $jenisList, null, ['class' => 'form-control select2', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="kapasitas">Kapasitas</label>
                                    {!! Form::text('kapasitas', null, ['class' => 'form-control', 'placeholder' => 'mis. 0.8 m3 / 20 ton']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="merek">Merek</label>
                                    {!! Form::text('merek', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-2">
                                    <label for="tahun_buat">Tahun</label>
                                    {!! Form::number('tahun_buat', null, ['class' => 'form-control', 'min' => 1980, 'max' => 2100]) !!}
                                </div>
                                <div class="form-group mb-3 col-md-2">
                                    <label for="nomor_polisi">Nopol</label>
                                    {!! Form::text('nomor_polisi', null, ['class' => 'form-control']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="unit_id">Unit / UPT Pemilik</label>
                                    {!! Form::select('unit_id', $units, null, ['class' => 'form-control select2', 'placeholder' => '-- pilih unit --']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="kondisi">Kondisi <span class="text-danger">*</span></label>
                                    {!! Form::select('kondisi', [
                                        'baik' => 'Baik',
                                        'rusak_ringan' => 'Rusak Ringan',
                                        'rusak_berat' => 'Rusak Berat',
                                        'maintenance' => 'Maintenance',
                                    ], null, ['class' => 'form-control select2', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    {!! Form::select('status', [
                                        'tersedia' => 'Tersedia',
                                        'disewa' => 'Disewa',
                                        'maintenance' => 'Maintenance',
                                        'nonaktif' => 'Nonaktif',
                                    ], null, ['class' => 'form-control select2', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="tarif_per_jam">Tarif / Jam (Rp) <span class="text-danger">*</span></label>
                                    {!! Form::number('tarif_per_jam', null, ['class' => 'form-control', 'min' => 0, 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="tarif_per_hari">Tarif / Hari (Rp) <span class="text-danger">*</span></label>
                                    {!! Form::number('tarif_per_hari', null, ['class' => 'form-control', 'min' => 0, 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label for="tarif_mobilisasi_per_km">Mobilisasi / km (Rp) <span class="text-danger">*</span></label>
                                    {!! Form::number('tarif_mobilisasi_per_km', null, ['class' => 'form-control', 'min' => 0, 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label for="keterangan">Keterangan</label>
                                    {!! Form::textarea('keterangan', null, ['class' => 'form-control', 'rows' => 3]) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label for="foto">Foto Alat</label>
                                    {!! Form::file('foto', ['class' => 'form-control', 'accept' => 'image/*']) !!}
                                    @if ($model->foto_path)
                                        <div class="mt-2">
                                            <img src="{{ asset('storage/' . $model->foto_path) }}" style="max-width:160px">
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                            <a href="{{ route('alat-berat.index') }}" class="btn btn-warning">Batal</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">Petunjuk</div>
                        <div class="card-body">
                            <ul class="ps-3 mb-0 small">
                                <li>Kode alat dibuat otomatis (format <code>AB-0001</code>).</li>
                                <li>Nominal tarif dalam rupiah utuh (tanpa desimal).</li>
                                <li>Status <em>Tersedia</em> akan muncul di daftar pilihan permohonan sewa.</li>
                                <li>Tahun buat opsional, terima tahun 4 digit.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
