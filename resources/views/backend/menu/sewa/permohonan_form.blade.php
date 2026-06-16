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
                            <h6 class="text-uppercase text-muted small">Data Sewa</h6>
                            <div class="row">
                                <div class="form-group mb-3 col-md-6">
                                    <label>Alat Berat <span class="text-danger">*</span></label>
                                    <select name="alat_berat_id" class="form-control select2" required>
                                        <option value="">-- pilih alat --</option>
                                        @foreach ($alatList as $alat)
                                            <option value="{{ $alat->id }}" @selected($model->alat_berat_id == $alat->id)>
                                                {{ $alat->kode_alat }} — {{ $alat->nama }}
                                                ({{ $alat->kapasitas ?? '-' }}) /
                                                Rp {{ number_format($alat->tarif_per_hari, 0, ',', '.') }}/hari
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group mb-3 col-md-6">
                                    <label>Unit / UPT Pelayanan</label>
                                    {!! Form::select('unit_id', $units, null, ['class' => 'form-control select2', 'placeholder' => '-- pilih unit --']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Lokasi Pemakaian <span class="text-danger">*</span></label>
                                    {!! Form::text('lokasi_pakai', null, ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-3">
                                    <label>Tanggal Mulai <span class="text-danger">*</span></label>
                                    {!! Form::date('tanggal_mulai', optional($model->tanggal_mulai)->format('Y-m-d'), ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-3">
                                    <label>Tanggal Selesai <span class="text-danger">*</span></label>
                                    {!! Form::date('tanggal_selesai', optional($model->tanggal_selesai)->format('Y-m-d'), ['class' => 'form-control', 'required']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-3">
                                    <label>Estimasi Jam Operasional</label>
                                    {!! Form::number('estimasi_jam_operasional', null, ['class' => 'form-control', 'step' => '0.5', 'min' => '0']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-3">
                                    <label>Jarak Mobilisasi (km)</label>
                                    {!! Form::number('jarak_mobilisasi_km', null, ['class' => 'form-control', 'step' => '0.1', 'min' => '0']) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <label>Deskripsi Pekerjaan</label>
                                    {!! Form::textarea('deskripsi_pekerjaan', null, ['class' => 'form-control', 'rows' => 3]) !!}
                                </div>
                                <div class="form-group mb-3 col-md-12">
                                    <div id="cek-bentrok-box"></div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-end">
                            {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                            <a href="{{ route('permohonan-sewa.index') }}" class="btn btn-warning">Batal</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header">Alur Permohonan</div>
                        <div class="card-body small">
                            <ol class="ps-3 mb-0">
                                <li>Diajukan (isi form ini)</li>
                                <li>Disurvey petugas teknis</li>
                                <li>SKRD diterbitkan</li>
                                <li>Diverifikasi Kepala UPT &amp; PPK-SKPD</li>
                                <li>Disetujui PA</li>
                                <li>Dibayar ke kas daerah</li>
                                <li>Serah terima (BAST) dan Selesai</li>
                            </ol>
                        </div>
                    </div>
                    <div class="card mt-3">
                        <div class="card-header">Ketersediaan Alat</div>
                        <div class="card-body small">
                            <p class="mb-2">Pilih alat dan tanggal. Sistem mengecek bentrok jadwal secara otomatis.</p>
                            <a href="{{ route('jadwal-alat.index') }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                <i class="bx bx-calendar"></i> Buka Kalender Jadwal
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            {!! Form::close() !!}
        </div>
    </div>

    <script>
        (function () {
            const url = "{{ route('jadwal-alat.cek-bentrok') }}";
            const excludeId = {{ isset($model) && $model->id ? $model->id : 'null' }};
            const csrf = document.querySelector('meta[name="csrf-token"]').content;
            const box = document.getElementById('cek-bentrok-box');

            const alat = document.querySelector('[name="alat_berat_id"]');
            const mulai = document.querySelector('[name="tanggal_mulai"]');
            const selesai = document.querySelector('[name="tanggal_selesai"]');

            function cek() {
                if (!alat || !mulai || !selesai) return;
                if (!alat.value || !mulai.value || !selesai.value) {
                    box.innerHTML = '';
                    return;
                }
                if (mulai.value > selesai.value) return;

                box.innerHTML = '<div class="alert alert-light mb-0 py-2 small">Memeriksa ketersediaan...</div>';

                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        alat_berat_id: alat.value,
                        tanggal_mulai: mulai.value,
                        tanggal_selesai: selesai.value,
                        exclude_id: excludeId,
                    })
                })
                .then(r => r.json())
                .then(data => {
                    if (!data.bentrok) {
                        box.innerHTML = '<div class="alert alert-success mb-0 py-2 small"><i class="bx bx-check-circle"></i> ' + data.pesan + '</div>';
                        return;
                    }
                    let list = '';
                    (data.konflik || []).forEach(k => {
                        list += '<li>' + k.nomor_registrasi + ' — ' + k.pemohon + ' (' + k.mulai + ' s/d ' + k.selesai + ', ' + k.status + ')</li>';
                    });
                    box.innerHTML = '<div class="alert alert-danger mb-0 py-2 small"><i class="bx bx-error"></i> ' + data.pesan + '<ul class="mb-0 mt-1">' + list + '</ul></div>';
                })
                .catch(() => {
                    box.innerHTML = '';
                });
            }

            [alat, mulai, selesai].forEach(el => {
                if (!el) return;
                el.addEventListener('change', cek);
            });
            // cek awal jika field sudah terisi (edit mode)
            cek();
        })();
    </script>
@endsection
