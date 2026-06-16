@extends('template.app_layouts')

@section('content')
    <div class="justify-content-center">
        <div class="card mb-4">
            {!! Form::model($model, [
                'route' => $route,
                'method' => $method,
                'files' => true,
                'enctype' => 'multipart/form-data',
            ]) !!}
            <h5 class="card-header">Edit Data Pegawai</h5>
            <!-- Account -->
            <div class="card-body">
                <div class="d-flex align-items-start align-items-sm-center gap-4">
                    @if (!empty($model->foto))
                        <img src="{{ Storage::url($model->foto) }}" alt="{{ $model->nama }}" class="img-fluid rounded my-4"
                            height="110" width="110" id="uploadedAvatar" />
                    @else
                        <img src="{{ asset('backend') }}/assets/img/avatars/1.png" alt="User Avatar"
                            class="img-fluid rounded my-4" height="110" width="110" id="uploadedAvatar" />
                    @endif
                    <div class="button-wrapper">
                        <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                            <span class="d-none d-sm-block">Upload new photo</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            {!! Form::file('image', [
                                'class' => 'account-file-input',
                                'accept' => 'image/png, image/jpeg',
                                'id' => 'upload',
                                'hidden',
                            ]) !!}
                        </label>
                        <button type="button" class="btn btn-label-secondary account-image-reset mb-4">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">Reset</span>
                        </button>

                        <p class="text-muted mb-0">Allowed JPG, GIF or PNG. Max size of 800K</p>
                    </div>
                </div>
            </div>
            <hr class="my-0">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="form-group mb-3">
                            <label for="nip" class="form-label">NIP / NIPB / NRPTT</label>
                            {!! Form::text('nip', $model->nip, [
                                'class' => 'form-control',
                                'autofocus',
                                'maxlength' => '20',
                                'required' => 'required',
                                'placeholder' => '198202162010022150',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nip') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            {!! Form::text('nama', $model->nama, [
                                'class' => 'form-control',
                                'autofocus',
                                'maxlength' => '128',
                                'required' => 'required',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="pendidikan" class="form-label">Tingkat Pendidikan</label>
                            <select type="text" id="pendidikan" name="pendidikan" class="form-control select2" required>
                                <option value="">-- Pilih --</option>
                                <option value="SD">SD</option>
                                <option value="SMP">SMP</option>
                                <option value="SMA">SMA</option>
                                <option value="SMK">SMK</option>
                                <option value="DIPLOMA I">DIPLOMA I</option>
                                <option value="DIPLOMA III">DIPLOMA III</option>
                                <option value="DIPLOMA IV">DIPLOMA IV</option>
                                <option value="S1">S1</option>
                                <option value="S2">S2</option>
                                <option value="S3">S3</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="lulus" class="form-label">Tahun Lulus</label>
                            <select name="lulus" id="lulus" class="form-control select2" required>
                                <option value="">-- Pilih --</option>
                                <?php for ($i = 0; $i <= 50; $i++) {
                                    $year = date('Y', strtotime("last day of -$i year"));
                                    echo "<option value='$year'>$year</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="perguruan" class="form-label">Nama Perguruan</label>
                            {!! Form::text('perguruan', $model->perguruan, [
                                'class' => 'form-control',
                                'id' => 'perguruan',
                                'autofocus',
                                'maxlength' => '200',
                                'required' => 'required',
                                'Placeholder' => 'ex : nama universitas / Sekolah',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('nama') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="profesi" class="form-label">Profesi / Keahlian</label>
                            <select type="text" id="profesi" name="profesi" class="form-control select2" required>
                                <option value="">-- Pilih --</option>
                                <option value="IT">IT</option>
                                <option value="Dokter Umum">Dokter Umum</option>
                                <option value="Dokter Spesialis">Dokter Spesialis</option>
                                <option value="Perawat Anastesi">Perawat Anastesi</option>
                                <option value="Perawat">Perawat</option>
                                <option value="Radiografer">Radiografer</option>
                                <option value="Apoteker">Apoteker</option>
                                <option value="Bidan">Bidan</option>
                                <option value="Kesehatan Lingkungan">Kesehatan Lingkungan</option>
                                <option value="Waiters">Waiters</option>
                                <option value="Kitchen">Kitchen</option>
                                <option value="Bartenter">Bartenter</option>
                                <option value="Dekorasi">Dekorasi</option>
                                <option value="Tata Rias">Tata Rias</option>
                                <option value="Dosen">Dosen</option>
                                <option value="Perencana">Perencana</option>
                                <option value="Analis">Analis</option>
                                <option value="Humas">Humas</option>
                                <option value="Pranata">Pranata</option>
                                <option value="Acounting">Acounting</option>
                                <option value="Administrasi">Administrasi</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Engginering">Engginering</option>
                                <option value="Driver">Driver</option>
                                <option value="Security">Security</option>
                                <option value="Cleaning Services">Cleaning Services</option>
                                <option value="OB">OB</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-group mb-3">
                            <label for="unit" class="form-label">Unit / Bagian</label>
                            <select type="text" id="unit" name="unit" class="form-control select2" required>
                                <option selected="">...Pilih...</option>
                                @foreach ($unit as $values)
                                    <option value="{{ $values->id }}">{{ $values->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="tgl-masuk" class="form-label">Tanggal Masuk Bekerja (TMT)</label>
                            {!! Form::text('tgl-masuk', $model->tmt_dinas ?? null, [
                                'class' => 'form-control datepicker',
                                'id' => 'tgl-masuk',
                                'placeholder' => 'Tanggal Mulai Bekerja contoh : 1989-25-09',
                                'required' => 'required',
                            ]) !!}
                            <span class="text-danger">{{ $errors->first('tgl-masuk') }}</span>
                        </div>
                        <div class="form-group mb-3">
                            <label for="sts_kerja" class="form-label">Status Pegawai</label>
                            <select type="text" id="sts_kerja" name="sts_kerja" class="form-control select2"
                                required>
                                <option value="">-- Pilih --</option>
                                <option value="PNS">PNS</option>
                                <option value="BLUD">BLUD</option>
                                <option value="PTT">PTT</option>
                                <option value="PPPK">PPPK</option>
                                <option value="HONORER">HONORER</option>
                                <option value="OUTSOURSING">OUTSOURSING</option>
                                <option value="TAMU">TAMU</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="status" class="form-label">Status Kerja</label>
                            <select type="text" id="status" name="status" class="form-control select2" required>
                                <option value="">-- Pilih --</option>
                                <option value="Aktif">Aktif</option>
                                <option value="Lain-Lain Tidak Jelas">Lain-Lain Tidak Jelas
                                </option>
                                <option value="Mengundurkan Diri APS">Mengundurkan Diri APS
                                </option>
                                <option
                                    value="Pemberhentian Sementara Dari Jabatan
                                                Negri">
                                    Pemberhentian Sementara Dari Jabatan
                                    Negri</option>
                                <option value="Pemberhentian Sementara">Pemberhentian Sementara
                                </option>
                                <option value="Pensiun">Pensiun</option>
                                <option value="Berhenti">Berhenti</option>
                                <option value="Meninggal Dunia">Meninggal Dunia</option>
                                <option value="Pindah Instansi">Pindah Instansi</option>
                                <option value="Tidak Jelas">Tidak Jelas</option>
                                <option value="Cuti Diluar Tanggungan Negara">Cuti Diluar
                                    Tanggungan Negara</option>
                                <option value="Batal Pengangkatan">Batal Pengangkatan</option>
                                <option value="Pegawai Baru">Pegawai Baru</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="golongan" class="form-label">Golongan</label>
                            <select type="text" id="golongan" name="golongan" class="form-control select2">
                                <option value="">-- Pilih --</option>
                                <option value="Ia">Ia</option>
                                <option value="Ib">Ib</option>
                                <option value="Ic">Ic</option>
                                <option value="Id">Id</option>
                                <option value="IIa">IIa</option>
                                <option value="IIb">IIb</option>
                                <option value="IIc">IIc</option>
                                <option value="IId">IId</option>
                                <option value="IIIa">IIIa</option>
                                <option value="IIIb">IIIb</option>
                                <option value="IIIc">IIIc</option>
                                <option value="IIId">IIId</option>
                                <option value="IVa">IVa</option>
                                <option value="IVb">IVb</option>
                                <option value="IVc">IVc</option>
                                <option value="IVd">IVd</option>
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="jabatan" class="form-label">Posisi Jabatan</label>
                            {!! Form::text('jabatan', $model->jabatan, [
                                'class' => 'form-control',
                                'id' => 'jabatan',
                                'autofocus',
                                'maxlength' => '200',
                                'required' => 'required',
                                'Placeholder' => 'ex : Staff admin',
                            ]) !!}
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-0">
            <div class="card-footer">
                <div class="mt-2">
                    {!! Form::submit($button, ['class' => 'btn btn-primary me-2']) !!}
                    {!! Form::close() !!}
                    <button type="reset"
                        onclick="location.href='{{ route('pegawai.index') }}'"class="btn btn-outline-secondary">Cancel</button>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {
            let e = document.getElementById("uploadedAvatar");
            const l = document.querySelector(".account-file-input"),
                c = document.querySelector(".account-image-reset");
            if (e) {
                const r = e.src;
                l.onchange = () => {
                        l.files[0] && (e.src = window.URL.createObjectURL(l.files[0]))
                    },
                    c.onclick = () => {
                        l.value = "",
                            e.src = r
                    }
            }
            let unit = "{{ $model->unit_id }}";
            let pendidikan = "{{ $model->pendidikan }}";
            let lulus = "{{ $model->thn_lulus }}";
            let status = "{{ $model->status }}";
            let sts_kerja = "{{ $model->sts_kerja }}";
            let profesi = "{{ $model->profesi }}";
            let golongan = "{{ $model->golongan }}";
            if (unit != null) {
                $('#unit').val(unit);
            }
            if (lulus != null) {
                $('#lulus').val(lulus);
            }
            if (pendidikan != null) {
                $('#pendidikan').val(pendidikan);
            }
            if (status != null) {
                $('#status').val(status);
            }
            if (sts_kerja != null) {
                $('#sts_kerja').val(sts_kerja);
            }
            if (profesi != null) {
                $('#profesi').val(profesi);
            }
            if (golongan != null) {
                $('#golongan').val(golongan);
            }
            $('.datepicker').datepicker({
                changeMonth: true,
                changeYear: true,
                showButtonPanel: true,
                /* maxDate: '2018',
                 minDate: -1,*/
                dateFormat: "yy-mm-dd",
                /*onSelect: function(date) {
                    $.get_data_petugas($(this).val());
                }*/
            });
        });
    </script>
@endsection()
