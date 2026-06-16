@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, ['route' => $route, 'method' => $method]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-3">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        @if (!$permohonanSelected)
                            <div class="form-group mb-3">
                                <label>Pilih Permohonan (Disetujui PA) <span class="text-danger">*</span></label>
                                <select name="permohonan_id" class="form-control select2" required
                                    onchange="this.form.action='{{ url('admin/perjanjian-sewa/create') }}?permohonan_id='+this.value;this.form.method='GET';this.form.submit();">
                                    <option value="">-- pilih permohonan --</option>
                                    @foreach ($permohonanList as $p)
                                        <option value="{{ $p->id }}">
                                            {{ $p->nomor_registrasi }} — {{ $p->pemohon_nama }} — {{ $p->alat->nama ?? '-' }} — Rp {{ number_format($p->skrd->total_rupiah ?? 0, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="permohonan_id" value="{{ $permohonanSelected->id }}">
                            <div class="alert alert-light">
                                <div class="row">
                                    <div class="col-md-6">
                                        <small class="text-muted">Permohonan</small><br>
                                        <strong>{{ $permohonanSelected->nomor_registrasi }}</strong> — {{ $permohonanSelected->pemohon_nama }}
                                    </div>
                                    <div class="col-md-6">
                                        <small class="text-muted">Nilai Kontrak</small><br>
                                        <strong>Rp {{ number_format($permohonanSelected->skrd->total_rupiah ?? 0, 0, ',', '.') }}</strong>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label>Tanggal Terbit <span class="text-danger">*</span></label>
                                    {!! Form::date('tanggal_terbit', now()->toDateString(), ['class' => 'form-control', 'required']) !!}
                                </div>
                            </div>

                            <h6 class="text-uppercase text-muted small mt-3">Pihak Pertama (UPT)</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-8">
                                    <label>Nama <span class="text-danger">*</span></label>
                                    {!! Form::text('pihak_pertama_nama', 'Ir. Hendra Wijaya, M.T.', ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>Jabatan <span class="text-danger">*</span></label>
                                    {!! Form::text('pihak_pertama_jabatan', 'Kepala UPT Peralatan dan Perbengkelan', ['class' => 'form-control', 'required']) !!}
                                </div>
                            </div>

                            <h6 class="text-uppercase text-muted small">Pihak Kedua (Pemohon)</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-8">
                                    <label>Nama / Perwakilan <span class="text-danger">*</span></label>
                                    {!! Form::text('pihak_kedua_nama', $permohonanSelected->pemohon_nama, ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-4">
                                    <label>Jabatan</label>
                                    {!! Form::text('pihak_kedua_jabatan', null, ['class' => 'form-control']) !!}
                                </div>
                            </div>

                            <h6 class="text-uppercase text-muted small">Klausul Perjanjian</h6>
                            <div class="form-group mb-3">
                                <label>Objek Perjanjian <span class="text-danger">*</span></label>
                                @php
                                    $defaultObjek = 'Sewa 1 (satu) unit ' . ($permohonanSelected->alat->nama ?? '-') .
                                        ' (' . ($permohonanSelected->alat->kode_alat ?? '') . ')' .
                                        ' untuk dipergunakan pada ' . $permohonanSelected->lokasi_pakai .
                                        ' periode ' . $permohonanSelected->tanggal_mulai?->format('d-m-Y') .
                                        ' s/d ' . $permohonanSelected->tanggal_selesai?->format('d-m-Y') . '.';
                                @endphp
                                {!! Form::textarea('objek_perjanjian', $defaultObjek, ['class' => 'form-control', 'rows' => 3, 'required']) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label>Hak & Kewajiban Pihak Pertama (UPT)</label>
                                {!! Form::textarea('hak_kewajiban_upt',
                                    "1. Menyediakan alat dalam kondisi baik dan siap operasi.\n" .
                                    "2. Memberikan operator dan petunjuk teknis pengoperasian.\n" .
                                    "3. Menjamin alat memenuhi standar teknis dan keselamatan kerja.",
                                    ['class' => 'form-control', 'rows' => 4]) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label>Hak & Kewajiban Pihak Kedua (Pemohon)</label>
                                {!! Form::textarea('hak_kewajiban_pemohon',
                                    "1. Membayar biaya sewa sesuai SKRD sebelum serah terima alat.\n" .
                                    "2. Menggunakan alat sesuai ketentuan dan spesifikasi teknis.\n" .
                                    "3. Menanggung biaya kerusakan akibat kelalaian selama pemakaian.\n" .
                                    "4. Mengembalikan alat dalam kondisi sesuai serah terima.",
                                    ['class' => 'form-control', 'rows' => 5]) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label>Ketentuan Denda / Keterlambatan</label>
                                {!! Form::textarea('ketentuan_denda',
                                    "Keterlambatan pengembalian dikenakan denda 2‰ (dua per seribu) per hari dari total nilai kontrak.",
                                    ['class' => 'form-control', 'rows' => 3]) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label>Ketentuan Lain</label>
                                {!! Form::textarea('ketentuan_lain', null, ['class' => 'form-control', 'rows' => 3]) !!}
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
                    <div class="card-header">Alur Perjanjian</div>
                    <div class="card-body small">
                        <ol class="ps-3 mb-0">
                            <li>Dibuat oleh Pembantu Bendahara / Admin (status: draft)</li>
                            <li>Kepala UPT tanda tangan (status: ditandatangani)</li>
                            <li>Cetak PDF dan arsipkan</li>
                            <li>Alat dapat diserahterimakan ke pemohon</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
@endsection
