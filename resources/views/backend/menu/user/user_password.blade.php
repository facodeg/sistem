@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">User / Profil / </span> Keamanan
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

        <!-- User Change Password -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- User Pills -->
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item"><a class="nav-link " href="{{ route('dashboard.profil') }}"><i
                            class="bx bx-user me-1"></i>Log Profil</a></li>
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.password') }}"><i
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
                <h5 class="card-header">Ubah Password</h5>
                <div class="card-body">
                    <form id="formChangePassword" action="{{ route('dashboard.password.change') }}" method="GET"
                        class="needs-validation" novalidate>
                        <div class="alert alert-warning" role="alert">
                            <h6 class="alert-heading mb-1">Pastikan persyaratan ini terpenuhi</h6>
                            <span>Panjang minimal 8 karakter, huruf besar &amp; simbol</span>
                        </div>
                        <div class="row">
                            <div class="mb-3 col-12 col-sm-6 form-password-toggle fv-plugins-icon-container">
                                <label class="form-label" for="newPassword">New Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input class="form-control" type="password" id="newPassword" name="newPassword"
                                        placeholder="············" required>
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                                <div class="valid-feedback"><i class="fas fa-check"></i></div>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="mb-3 col-12 col-sm-6 form-password-toggle fv-plugins-icon-container">
                                <label class="form-label" for="confirmPassword">Confirm New Password</label>
                                <div class="input-group input-group-merge has-validation">
                                    <input class="form-control" type="password" name="confirmPassword"
                                        id="confirmPassword" placeholder="············" required>
                                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                                </div>
                                <div class="valid-feedback"><i class="fas fa-check"></i></div>
                                <div class="invalid-feedback"></div>
                            </div>
                            <div>
                                <button type="submit" class="btn btn-primary me-2">Ubah Password</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <!--/ User Change Password -->
    </div>

    <!-- Modal -->
    <!-- Edit User Modal -->
    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-simple modal-edit-user">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div class="text-center mb-4">
                        <h3>Edit User Information</h3>
                        <p>Updating user account login.</p>
                    </div>
                    <form id="editUserForm" method="GET"
                        class="row g-3 fv-plugins-bootstrap5 fv-plugins-framework needs-validation" onsubmit="return true"
                        action="{{ route('dashboard.profil.change') }}" novalidate>
                        @csrf
                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                            <img src="{{ Storage::url($users->foto) }}" alt="{{ $users->nama }}"
                                onerror="this.onerror=null;this.src='{{ asset('backend') }}/assets/img/avatars/1.png';"
                                class="img-fluid rounded my-4" height="110" width="110" id="modelEditAvatar" />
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
                                <small class="text-muted mb-0 ">Upload foto Formal Dengan Format JPG, GIF or PNG. Max size
                                    of 2Mb</small>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 fv-plugins-icon-container">
                            <label class="form-label" for="modalEditNama">Nama Lengkap</label>
                            <input type="text" id="modalEditNama" name="modalEditNama" value="{{ $users->nama }}"
                                class="form-control" placeholder="Doe" required>
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 col-md-6 fv-plugins-icon-container">
                            <label class="form-label" for="modalEditUsername">Username</label>
                            <input type="text" id="modalEditUsername" name="modalEditUsername"
                                value="{{ $users->username }}" class="form-control" placeholder="Doe"
                                disabled="disabled">
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 col-md-6 fv-plugins-icon-container">
                            <label class="form-label" for="modalEditContact">Contact</label>
                            <input type="text" id="modalEditContact" name="modalEditContact"
                                value="{{ $users->contact }}" class="form-control" placeholder="0858 0002 0001 021"
                                required>
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 text-left">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1">Simpan</button>
                            <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                                aria-label="Close">Cancel</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--/ Edit User Modal -->
    <script type="text/javascript">
        "use strict";

        /* !function() {

         }();*/
        $(document).ready(function() {
            $("#DataTables_Table_0").DataTable();

        });
    </script>
@endsection()
