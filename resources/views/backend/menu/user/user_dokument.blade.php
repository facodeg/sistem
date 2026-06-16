@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
<link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/plyr/plyr.css') }}">
@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">User / Profil /</span> Riwayat Kegiatan
    </h4>
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 ">
                <div class="shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ Storage::url('') }}{{ Auth::user()->foto }}" alt
                            class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" height="110" width="110"
                            onerror="this.onerror=null;this.src='{{ asset('backend/assets/img/avatars/blank.png') }}';" />
                    </div>
                <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
                    <div class="shrink-0 mt-n2 mx-sm-0 mx-auto">
                        <img src="{{ Storage::url($users->foto ?? 'backend/assets/img/avatars/blank.png') }}"
                            alt="foto-profil" class="d-block h-auto ms-0 ms-sm-4 rounded user-profile-img" height="110"
                            width="110" />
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
        <!-- User change dokument -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- User Pills -->
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item"><a class="nav-link " href="{{ route('dashboard.profil') }}"><i
                            class="bx bx-user me-1"></i>Log Profil</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.password') }}"><i
                            class="bx bx-lock-alt me-1"></i>Keamanan</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.employ') }}"><i
                            class="bx bx-detail me-1"></i>Data Pegawai</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.sosial') }}"><i
                            class="bx bx-bell me-1"></i>Data Sosial</a></li>
                <li class="nav-item"><a class="nav-link" href="#"><i
                            class="bx bx-link-alt me-1"></i> Riwayat Dokument</a></li>
            </ul>
            <!--/ User Pills -->
            <div class="card mb-4">
                <h5 class="card-header">Repository</h5>
                @foreach ($ajuan as $item)
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center flex-wrap mb-6 gap-2">
                            <div class="me-1">
                                <h5 class="mb-2">{{ Str::upper($item->pelatihan->name) }}</h5>
                                <p class="mb-0"><span class="fw-medium text-heading">{{ $item->employ->nama }}</span>
                                </p>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-label-danger">{{ $item->pelatihan->category->name }}</span>
                                <i class="icon-base bx bx-share-alt icon-lg mx-4"></i>
                                <i class="icon-base bx bx-bookmarks icon-lg"></i>
                            </div>
                        </div>
                        <div class="card academy-content shadow-none border">
                            <div class="p-2">
                                <div class="cursor-pointer">
                                    <div class="plyr">

                                    </div>
                                </div>
                            </div>
                            <div class="card-body pt-4">
                                <h5>Tentang Kegiatan Diklat</h5>
                                <p></p>
                                <hr class="my-6">
                                <h5>Detail Kegiatan</h5>
                                <div class="d-flex flex-wrap row-gap-2">
                                    <div class="col-12 col-md-12 me-12">
                                        <ul class="list-unstyled mb-4 mt-3">
                                            <li class="d-flex align-items-start mb-0 justify-content-between">
                                                <h6 class="fw-medium mb-0"><i
                                                class="icon-base bx bxs-plane me-2 align-bottom"></i>Tujuan Peserta</h6>
                                                <p>
                                                    {{ $item->peserta->programDiklat->jenisDiklat->name  ?? '-' }}
                                                </p>
                                            </li>
                                            <li class="d-flex align-items-start mb-0 justify-content-between">
                                                <h6 class="fw-medium mb-0"><i
                                                class="icon-base bx bx-file me-2 align-bottom"></i>Program Kegiatan Diklat</h6>
                                                <p>
                                                    {{ $item->peserta->programDiklat->nama_program ?? '-' }}
                                                </p>
                                            </li>
                                            <li class="d-flex align-items-start mb-0 justify-content-between">
                                                <h6 class="fw-medium mb-0"><i
                                                class="icon-base bx bx-history me-2 align-bottom"></i>Riwayat Kegiatan</h6>
                                                <p>
                                                    {{ $item->pelatihan_sebelumnya ?? '-' }}
                                                </p>
                                            </li>
                                            <li class="d-flex align-items-start mb-0 justify-content-between">
                                                <h6 class="fw-medium mb-0"><i
                                                class="icon-base bx bx-plus-circle me-2 align-bottom"></i>Usulan Baru Kegiatan Diklat</h6>
                                                <p>
                                                    {{ $item->pelatihan_usulan ?? '-' }}
                                                </p>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center justify-content-end">
                                        <div class="col-6 col-md-6 col-sm-12">
                                            <p class="text-nowrap mb-2"><i
                                                    class="icon-base bx bx-group me-2 align-top"></i>Jumlah Peserta: {{ $item->where('pelatihan_id')->count() ?? 0 }}</p>
                                            <p class="text-nowrap mb-2"><i
                                                    class="icon-base bx bx-globe me-2 align-bottom"></i>Lokasi: {{ $item->lokasi }}</p>
                                            <p class="text-nowrap mb-0"><i
                                                    class="icon-base bx bx-file me-2 align-bottom"></i>Sumber Anggaran: {{ $item->sumber }}</p>
                                        </div>
                                        <div class="col-6 col-md-6 col-sm-12">
                                            <p class="text-nowrap mb-2"><i
                                                    class="icon-base bx bx-video me-2 align-top ms-50"></i>Jam Pelajaran: {{ $item->peserta->laporanDiklat->jam_pelajaran ?? '0' }}</p>
                                            <p class="text-nowrap mb-2"><i
                                                    class="icon-base bx bx-time-five me-2 align-top"></i>Jumlah SKP: {{ $item->peserta->laporanDiklat->nilai_skp ?? '0' }}
                                            </p>
                                            <p class="text-nowrap mb-0"><i
                                                    class="icon-base bx bxs-certification me-2 align-top">

                                                @if ($item->dokument)
                                                        </i>Sertifikat:<a href="{{ Storage::url($item->document) }}" target="_blank"
                                                            class="btn btn-sm btn-outline-primary"><small class="bx bxs-file-pdf bx-sm me-2 text-danger"></small></a> </i>

                                                    @else
                                                            </i>Sertifikat:
                                                            <span class="text-danger">file Belum Diupload</span></i>
                                                    @endif

                                            </p>
                                        </div>
                                </div>
                                <hr class="my-6">
                                <h5>Deskripsi Kegiatan</h5>
                                <p>{!! $item->deskripsi !!}</p>
                                <h5>Narasumber</h5>
                                <div class="d-flex justify-content-start align-items-center mb-2 mt-2">
                                    <div class="avatar-wrapper">
                                        <div class="avatar me-4"><img src="../../assets/img/avatars/11.png"
                                                alt="Avatar" class="rounded-circle"></div>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <h6 class="mb-1">Devonne Wallbridge</h6>
                                        <small>Web Developer, Designer, and Teacher</small>
                                    </div>
                                </div>
                                <h5>Dokumentasi</h5>
                                <div class="d-flex justify-content-start align-items-center">
                                    <img src="{{ Storage::url($item->peserta->laporanDiklat->foto ?? 'backend/assets/img/illustrations/sitting-girl-with-laptop-dark.png') }}"
                                        alt="img-dokumentasi"
                                        onerror="this.onerror=null;this.src='{{ asset('backend/assets/img/illustrations/sitting-girl-with-laptop-dark.png') }}';"
                                        class="img-fluid rounded my-4 border" style="max-height:15em" width="100%" />
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                <div class="card-footer">
                    {{ $ajuan->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
        <!--/  User change sosial -->
    </div>
    <!--/ Edit User Modal -->
    <script src="{{ asset('backend/assets/vendor/libs/plyr/plyr.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#DataTables_Table_0").DataTable();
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
            CKEDITOR.replace('modalAjuanDeskripsi', {
                height: '300px',
                toolbar: [
                    ['Bold', 'Italic', 'Underline', 'Strike', 'TextColor', '-', 'NumberedList',
                        'BulletedList', '-', 'Link', 'Unlink'
                    ],
                    ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', 'Blockquote',
                        'CreateDiv', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight',
                        'JustifyBlock', '-', 'BidiLtr', 'BidiRtl'
                    ]
                ],
                //extraPlugins: 'imagebrowser',
                // imageBrowser_listUrl:
            });
            $("#btn-konfim-diklat").click(function() {
                if (("{{ $model }}").length === 0) {
                    Swal.fire({
                        icon: "warning",
                        title: "Peringatan",
                        text: "Mohon Lengkapi Data Pegawai..",
                        confirmButtonText: "OK",
                        focusConfirm: true
                    }).then((result) => {
                        if (result.value) {
                            window.location = "{{ route('dashboard.employ') }}";
                        }
                    })
                } else {
                    $("#konfirmDiklatModal").modal('show');
                }

            });
            $('.jenis-baru').hide();
            $('.jenis-lama').hide();
            $('input[name="rdi-jenis"]').on('change', function() {
                var radioanswer = $('input[name=rdi-jenis]:checked').val();
                if (radioanswer == "Baru") {
                    $('.jenis-baru').show();
                    $('.jenis-lama').hide();
                } else if (radioanswer == "Lama") {
                    $('.jenis-lama').show();
                    $('.jenis-baru').hide();
                }
            });
        });
    </script>
@endsection()
