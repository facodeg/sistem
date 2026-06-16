@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, [
            'route' => $route,
            'method' => $method,
        ]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        <div class="row">
                            <div class="form-group mb-3 col-md-8">
                                <label>Nama Uji <span class="text-danger">*</span></label>
                                {!! Form::text('nama_uji', null, ['class' => 'form-control', 'required', 'autofocus']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label>Kategori <span class="text-danger">*</span></label>
                                {!! Form::select('kategori', $kategoriList, null, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Metode / Standar</label>
                                {!! Form::text('metode_standar', null, ['class' => 'form-control', 'placeholder' => 'mis. SNI 03-1974-1990']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-3">
                                <label>Satuan <span class="text-danger">*</span></label>
                                {!! Form::select('satuan', $satuanList, null, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-3">
                                <label>Tarif / Satuan (Rp) <span class="text-danger">*</span></label>
                                {!! Form::number('tarif_satuan', null, ['class' => 'form-control', 'required', 'min' => 0]) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Unit / UPT</label>
                                {!! Form::select('unit_id', $units, null, ['class' => 'form-control select2', 'placeholder' => '-- pilih unit --']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Status <span class="text-danger">*</span></label>
                                {!! Form::select('is_active', [1 => 'Aktif', 0 => 'Nonaktif'], $model->is_active ?? 1, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-12">
                                <label>Deskripsi</label>
                                {!! Form::textarea('deskripsi', null, ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                        <a href="{{ route('jenis-uji.index') }}" class="btn btn-warning">Batal</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Petunjuk</div>
                    <div class="card-body small">
                        <ul class="ps-3 mb-0">
                            <li>Kode uji dibuat otomatis (format <code>UJI-0001</code>).</li>
                            <li>Tarif dalam rupiah utuh (tanpa desimal).</li>
                            <li>Jenis uji <em>Aktif</em> akan muncul pada form permohonan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
@endsection
