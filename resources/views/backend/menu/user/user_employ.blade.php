@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">User / Profil</span> Data Pegawai
    </h4>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4">
                <div class="user-profile-header-banner">
                    <img src="{{ asset('backend/assets/img/pages/profile-banner.png') }}" alt="Banner image"
                        class="rounded-top">
                </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ Storage::url('') }}{{ Auth::user()->foto }}" alt
                            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" height="110" width="110"
                            onerror="this.onerror=null;this.src='{{ asset('backend/assets/img/avatars/blank.png') }}';" />
                    </div>
                    <div class="flex-lg-grow-1 mt-2 mt-sm-4 grow-0 ms-sm-4">
                        <div
                            class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
                            <div class="user-profile-info">
                                <h4 class="mb-2 mt-lg-7">{{ $users->nama }}</h4>
                                <ul
                                    class="list-inline mb-0 d-flex align-items-center flex-wrap justify-content-sm-start justify-content-center gap-2">
                                    <li class="list-inline-item fw-medium">
                                        <i class="bx bx-mail-send"></i> {{ $users->email ?? '' }}
                                    </li>
                                    <li class="list-inline-item fw-medium">
                                        <i class="bx bxs-user-account"></i> {{ $users->role->name ?? '' }}
                                    </li>
                                    <li class="list-inline-item fw-medium">
                                        <i class="bx bx-calendar-alt"></i> Bergabung
                                        {{ $carbon::parse($users->created_at->format('Y-m-d'))->translatedFormat('l, d F Y') }}
                                    </li>
                                </ul>
                            </div>
                            <div class="item-badges">
                                @if (!empty($model->nip))
                                    <div class="badge bg-label-success text-nowrap d-inline-flex position-relative">
                                        Data Lengkap
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge badge-dot border p-1 bg-info"></span>
                                    </div>
                                @else
                                    <div class="badge bg-label-warning text-nowrap d-inline-flex position-relative">
                                        Lengkapi data Pegawai
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge badge-dot border p-1 bg-danger"></span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- User Sidebar -->
        <div class="col-xl-4 col-lg-5 col-md-5">
            <!-- User Card -->
            <div class="card mb-4">
                <div class="card-body">
                    <small class="text-muted text-uppercase">About</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex justify-content-between align-items-center mb-3">
                            <span
                                class="fw-medium"><i class="bx bx-user mx-2"></i>Nama</span> <span>{{ $users->nama }}</span></li>
                        <li class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="fw-medium"><i class="bx bx-user-check mx-2"></i> Username</span>
                                    <span>{{ $users->username }}</span>
                                </li>
                        <li class="d-flex justify-content-between align-items-center mb-3"><span
                                class="fw-medium"><i class="bx bx-shield mx-2"></i>Account Status</span> <span>
                                @if ($users->status == 'Y' ?? null)
                                    <span class="badge bg-label-info">Aktive</span>
                                @else
                                    <span class="badge bg-label-danger">Suspend</span>
                                @endif
                            </span></li>
                        <li class="d-flex justify-content-between align-items-center mb-3"><span
                                class="fw-medium"><i class="bx bx-key mx-2"></i>Hak Aksess:</span> <span>{{ $users->role->name }}</span></li>
                    </ul>
                    <small class="text-muted text-uppercase">Contacts</small>
                    <ul class="list-unstyled mb-4 mt-3">
                        <li class="d-flex justify-content-start align-items-center mb-3"><span
                                class="fw-medium"><i class="bx bx-phone mx-2"></i></span> <span>{{ $users->contact ?? '..' }}</span></li>
                        <li class="d-flex justify-content-start align-items-center mb-3"><span
                                class="fw-medium"><i class="bx bx-envelope mx-2"></i></span> <span>{{ $users->email }}</span></li>
                    </ul>
                    <small class="text-muted text-uppercase">Posisi</small>
                    <ul class="list-unstyled mt-3 mb-0">
                        <li class="d-flex justify-content-between align-items-center mb-3">
                            <span class="fw-medium mx-2">Divisi</span>
                            <span class="fw-medium me-2">{{ $users->units->name }}</span>
                        </li>
                            <li class="d-flex justify-content-between align-items-center mb-3">
                                <span class="fw-medium mx-2">NIP</span>
                                <span class="fw-medium me-2">{{ $users->pegawai->nip ?? '..' }}</span>
                            </li>
                            <li class="d-flex align-items-baseline mb-3">
                                <span class="fw-medium mx-2">{{ $users->pegawai->sosial->alamat ?? '..' }}</span>
                            </li>
                    </ul>

                </div>
            </div>
            <!-- /User Card -->
        </div>
        <!--/ User Sidebar -->
        <!-- User change employ -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- User Pills -->
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item"><a class="nav-link " href="{{ route('dashboard.profil') }}"><i
                            class="bx bx-user me-1"></i>Log Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.password') }}"><i
                            class="bx bx-lock-alt me-1"></i>Keamanan</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.employ') }}"><i
                            class="bx bx-detail me-1"></i>Data Pegawai</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.sosial') }}"><i
                            class="bx bx-bell me-1"></i>Data Sosial</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i
                            class="bx bx-link-alt me-1"></i> Riwayat Dokument</a></li>
            </ul>
            <!--/ User Pills -->
            <div class="card mb-4">
                <h5 class="card-header">Data Pegawai</h5>
                <hr class="my-0">
                <div class="card-body">
                    {!! Form::model($model, [
                        'route' => $route,
                        'method' => $method,
                        'files' => true,
                        'enctype' => 'multipart/form-data',
                    ]) !!}
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="d-flex align-items-start align-items-sm-center gap-4 mb-4">
                                @if (!empty($model->foto))
                                    <img src="{{ Storage::url($model->foto) }}" alt="{{ $model->nama }}"
                                        onerror="this.onerror=null;this.src='{{ asset('backend/assets/img/avatars/1.png') }}';"
                                        class="d-block  rounded" height="140" width="110" id="uploadedAvatar" />
                                @else
                                    <img src="{{ asset('backend/assets/img/avatars/1.png') }}" alt="User Avatar"
                                        class="d-block  rounded" height="140" width="110" id="uploadedAvatar" />
                                @endif
                                <div class="button-wrapper">
                                    <label for="upload" class="btn btn-primary me-2 mb-2" tabindex="0">
                                        <span class="d-none d-sm-block">Upload</span>
                                        <i class="bx bx-upload d-block d-sm-none"></i>
                                        {!! Form::file('image', [
                                            'class' => 'account-file-input',
                                            'accept' => 'image/png, image/jpeg',
                                            'id' => 'upload',
                                            'hidden',
                                        ]) !!}
                                    </label>
                                    <button type="button" class="btn btn-label-secondary account-image-reset mb-2">
                                        <i class="bx bx-reset d-block d-sm-none"></i>
                                        <span class="d-none d-sm-block">Reset</span>
                                    </button>
                                    <small class="text-muted mb-0 ">Upload foto Formal Dengan Format JPG, GIF or PNG.
                                        Max size of 2Mb</small>
                                </div>
                            </div>
                            <div class="form-group mb-3">
                                <label for="nip" class="form-label">NIP / NIPB / NRPTT</label>
                                {!! Form::text('nip', $model->nip ?? '', [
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
                                {!! Form::text('nama', $model->nama ?? '', [
                                    'class' => 'form-control',
                                    'autofocus',
                                    'maxlength' => '128',
                                    'required' => 'required',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('nama') }}</span>
                            </div>
                            <div class="form-group mb-3">
                                <label for="pendidikan" class="form-label">Tingkat Pendidikan</label>
                                {!! Form::select(
                                    'pendidikan',
                                    [
                                        '' => '-- Pilih --',
                                        'SD' => 'SD',
                                        'SMP' => 'SMP',
                                        'SMA' => 'SMA',
                                        'SMK' => 'SMK',
                                        'DI' => 'DIPLOMA 1',
                                        'DII' => 'DIPLOMA 2',
                                        'DIII' => 'DIPLOMA 3',
                                        'S1' => 'S1',
                                        'S2' => 'S2',
                                        'S3' => 'S3',
                                    ],
                                    $model->pendidikan ?? '',
                                    ['class' => 'form-control select2', 'id' => 'pendidikan', 'required' => 'required'],
                                ) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label for="lulus" class="form-label">Tahun Lulus</label>
                                <select name="lulus" id="lulus" class="form-control select2" required>
                                    <option value="">-- Pilih --</option>
                                    @for ($i = 0; $i <= 30; $i++)
                                        {{ $year = date('Y', strtotime("last day of -$i year")) }}
                                        @if ($model->thn_lulus ?? '' === $year)
                                            <option value="{{ $year }}" selected>{{ $year }}</option>
                                        @else
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endif
                                    @endfor
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="perguruan" class="form-label">Nama Perguruan</label>
                                {!! Form::text('perguruan', $model->perguruan ?? '', [
                                    'class' => 'form-control',
                                    'id' => 'perguruan',
                                    'autofocus',
                                    'maxlength' => '200',
                                    'required' => 'required',
                                    'Placeholder' => 'ex : nama universitas / Sekolah',
                                ]) !!}
                                <span class="text-danger">{{ $errors->first('nama') }}</span>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="form-group mb-3">
                                <label for="unit" class="form-label">Unit / Bagian</label>
                                <select type="text" id="unit" name="unit" class="form-control select2"
                                    required>
                                    <option selected="">...Pilih...</option>
                                    @foreach ($unit as $values)
                                        @if (!empty($model->unit_id) == $values->id)
                                            <option value="{{ $values->id }}" selected>{{ $values->name }}</option>
                                        @else
                                            <option value="{{ $values->id }}">{{ $values->name }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-3">
                                <label for="profesi" class="form-label">Profesi / Keahlian</label>
                                {!! Form::select(
                                    'profesi',
                                    [
                                        '' => '-- Pilih --',
                                        'IT' => 'IT',
                                        'K3L' => 'K3L',
                                        'Dosen' => 'Dosen',
                                        'Analis' => 'Analis',
                                        'Administrasi' => 'Administrasi',
                                        'Dokter Umum' => 'Dokter Umum',
                                        'Dokter Spesialis' => 'Dokter Spesialis',
                                        'Perawat' => 'Perawat',
                                        'Bidan' => 'Bidan',
                                        'Engginering' => 'Engginering',
                                        'Security' => 'Security',
                                        'Cleaning Services' => 'Cleaning Services',
                                        'OB' => 'OB',
                                    ],
                                    null,
                                    ['class' => 'form-control select2', 'id' => 'profesi', 'required' => 'required'],
                                ) !!}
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
                                {!! Form::select(
                                    'sts_kerja',
                                    [
                                        '' => '-- Pilih --',
                                        'PNS' => 'PNS',
                                        'BLUD' => 'BLUD',
                                        'PPPK' => 'PPPK',
                                        'PTT' => 'PTT',
                                        'HONORER' => 'HONORER',
                                        'OUTSOURSING' => 'OUTSOURSING',
                                        'TAMU' => 'TAMU',
                                    ],
                                    null,
                                    ['class' => 'form-control select2', 'id' => 'sts_kerja'],
                                ) !!}
                            </div>

                            <div class="form-group mb-3">
                                <label for="golongan" class="form-label">Golongan</label>
                                {!! Form::select(
                                    'golongan',
                                    [
                                        '' => '-- Pilih --',
                                        'Ia' => 'Ia',
                                        'Ib' => 'Ib',
                                        'Ic' => 'Ic',
                                        'Id' => 'Id',
                                        'IIa' => 'IIa',
                                        'IIb' => 'IIb',
                                        'IIc' => 'IIc',
                                        'IId' => 'IId',
                                        'IIIa' => 'IIIa',
                                        'IIIb' => 'IIIb',
                                        'IIIc' => 'IIIc',
                                        'IIId' => 'IIId',
                                        'IVa' => 'IVa',
                                        'IVb' => 'IVb',
                                        'IVc' => 'IVc',
                                        'IVd' => 'IVd',
                                    ],
                                    null,
                                    ['class' => 'form-control select2', 'id' => 'golongan'],
                                ) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label for="jabatan" class="form-label">Posisi Jabatan</label>
                                {!! Form::text('jabatan', $model->jabatan ?? '', [
                                    'class' => 'form-control',
                                    'id' => 'jabatan',
                                    'autofocus',
                                    'maxlength' => '200',
                                    'required' => 'required',
                                    'Placeholder' => 'ex : Staff admin',
                                ]) !!}
                            </div>
                            <div class="form-group mb-3">
                                <label for="status" class="form-label">Status Kerja</label>
                                {!! Form::select(
                                    'status',
                                    [
                                        '' => '-- Pilih --',
                                        'Aktif' => 'Aktif',
                                        'Mengundurkan Diri APS' => 'Mengundurkan Diri APS',
                                        'Pemberhentian Sementara' => 'Pemberhentian Sementara',
                                        'Pensiun' => 'Pensiun',
                                        'Meninggal Dunia' => 'Meninggal Dunia',
                                        'Pindah Instansi' => 'Pindah Instansi',
                                        'Cuti Diluar Tanggungan Negara' => 'Cuti Diluar Tanggungan Negara',
                                        'Batal Pengangkatan' => 'Batal Pengangkatan',
                                        'Pegawai Baru' => 'Pegawai Baru',
                                        'Orientasi' => 'Orientasi',
                                    ],
                                    null,
                                    ['class' => 'form-control select2', 'id' => 'status', 'required' => 'required'],
                                ) !!}
                            </div>
                        </div>
                    </div>
                </div>
                <hr class="my-0">
                <div class="card-footer">
                    <div class="mt-2">
                        {!! Form::submit($button, ['class' => 'btn btn-primary me-2']) !!}
                        <button type="reset" class="btn btn-outline-secondary">Cancel</button>
                    </div>
                </div>
                {!! Form::close() !!}
            </div>
        </div>
        <!--/  User change employ -->
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#DataTables_Table_0").DataTable();

        });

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
    </script>
@endsection()
