@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
@section('content')
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">User / Profil /</span> Data Sosial
        </h4>
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">
                    <div class="user-profile-header-banner">
                        <img src="{{ asset('backend') }}/assets/img/pages/profile-banner.png" alt="Banner image"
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
                                @if (!empty($model->sosial))
                                    <div class="badge bg-label-success text-nowrap d-inline-flex position-relative">
                                        Data Lengkap
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle badge badge-dot border p-1 bg-info"></span>
                                    </div>
                                @else
                                    <div class="badge bg-label-warning text-nowrap d-inline-flex position-relative">
                                        Lengkapi Data Sosial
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
            <!-- User change sosial -->
            <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
                <!-- User Pills -->
                <ul class="nav nav-pills flex-column flex-md-row mb-3">
                    <li class="nav-item"><a class="nav-link " href="{{ route('dashboard.profil') }}"><i
                                class="bx bx-user me-1"></i>Log Profil</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.password') }}"><i
                                class="bx bx-lock-alt me-1"></i>Keamanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard.employ') }}"><i
                                class="bx bx-detail me-1"></i>Data Pegawai</a></li>
                    <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.sosial') }}"><i
                                class="bx bx-bell me-1 "></i>Data Sosial</a></li>
                    <li class="nav-item"><a class="nav-link " href="#"><i
                                                class="bx bx-link-alt me-1"></i> Riwayat Dokument</a></li>

                </ul>
                <!--/ User Pills -->
                <div class="card mb-4">
                    <h5 class="card-header">Data Sosial</h5>
                    <div class="card-body">

                    </div>
                </div>
            </div>
            <!--/  User change sosial -->
        </div>

    <script type="text/javascript">
        $(document).ready(function() {
            $("#DataTables_Table_0").DataTable();
        });
    </script>
@endsection()
