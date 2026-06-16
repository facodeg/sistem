@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label>Pilih SKRD yang Sudah Disetujui PA <span class="text-danger">*</span></label>
                            <select name="skrd_combined" class="form-control select2" required>
                                <option value="">-- pilih SKRD --</option>
                                @foreach ($eligibleSewa as $s)
                                    <option value="sewa:{{ $s->id }}">
                                        [A · Sewa] {{ $s->nomor_skrd }} — {{ $s->permohonan->pemohon_nama ?? '' }} — Rp {{ number_format($s->total_rupiah, 0, ',', '.') }}
                                    </option>
                                @endforeach
                                @foreach ($eligibleUji as $s)
                                    <option value="uji:{{ $s->id }}">
                                        [B · Lab] {{ $s->nomor_skrd }} — {{ $s->permohonan->pemohon_nama ?? '' }} — Rp {{ number_format($s->total_rupiah, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                            <small class="text-muted">Hanya SKRD yang sudah mendapat persetujuan PA ditampilkan.</small>
                        </div>
                        <div class="form-group mb-3">
                            <label>Tanggal Terbit <span class="text-danger">*</span></label>
                            {!! Form::date('tanggal_terbit', now()->toDateString(), ['class' => 'form-control', 'required']) !!}
                        </div>
                        <div class="form-group mb-3">
                            <label>Perihal <span class="text-danger">*</span></label>
                            {!! Form::textarea('perihal', 'Permohonan Persetujuan Transfer Retribusi ke Kas Daerah', ['class' => 'form-control', 'rows' => 2, 'required']) !!}
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-md-4">
                                <label>Rekening Tujuan <span class="text-danger">*</span></label>
                                {!! Form::text('rekening_tujuan', null, ['class' => 'form-control', 'placeholder' => '1234567890', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label>Bank Tujuan <span class="text-danger">*</span></label>
                                {!! Form::text('bank_tujuan', 'Bank Jabar Banten', ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label>Atas Nama <span class="text-danger">*</span></label>
                                {!! Form::text('atas_nama', 'Kas Daerah Pemkab Bogor', ['class' => 'form-control', 'required']) !!}
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label>Catatan</label>
                            {!! Form::textarea('catatan', null, ['class' => 'form-control', 'rows' => 3]) !!}
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                        <a href="{{ route('nota-dinas.index') }}" class="btn btn-warning">Batal</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Alur Nota Dinas</div>
                    <div class="card-body small">
                        <ol class="ps-3 mb-0">
                            <li>Pembantu Bendahara / Bendahara buat draft nota</li>
                            <li>PPK-SKPD setujui (tidak boleh pembuat sendiri)</li>
                            <li>Nota disetujui → pencairan dapat diproses ke kas daerah</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
@endsection
