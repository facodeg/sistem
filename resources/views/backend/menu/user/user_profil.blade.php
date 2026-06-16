@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
@section('content')
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">User /</span> Profil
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
                        <div class="d-flex align-items-md-end align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-4 flex-md-row flex-column gap-4">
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
                            <a href="javascript:void(0)" class="btn btn-primary text-nowrap" data-bs-target="#modal-edit-user" data-bs-toggle="modal">
                                <i class="bx bx-edit me-1"></i> Edit
                            </a>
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
        <!-- User Content -->
        <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
            <!-- User Pills -->
            <ul class="nav nav-pills flex-column flex-md-row mb-3">
                <li class="nav-item"><a class="nav-link active" href="{{ route('dashboard.profil') }}"><i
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

            <!-- Activity Timeline -->
            <div class="card card-action mb-4">
                <div class="card-header align-items-center">
                    <h5 class="card-action-title mb-0"><i class="bx bx-list-ul me-2"></i>Activity</h5>
                    <div class="card-action-element d-flex align-items-center">
                        <a href="{{ route('dashboard.profil') }}" class="text-body" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" title="Reset Filter"><i class="bx bx-refresh fs-4"></i><span
                                class="badge rounded-pill bg-danger badge-dot badge-notifications d-none"></span></a>
                        <div class="dropdown">
                            <button type="button" class="btn dropdown-toggle hide-arrow p-0" data-bs-toggle="dropdown"
                                aria-expanded="false" data-bs-toggle="tooltip" data-bs-placement="bottom"
                                title="Filter"><i class="bx bx-dots-vertical-rounded"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="p-2">
                                    <div class="form-group">
                                        <label for="thn-diklat" class="form-label">Tahun Diklat</label>
                                        <select name="thn-diklat" id="thn-diklat" class="form-select form-select-sm"
                                            required>
                                            <option value="">-- Pilih --</option>
                                            @for ($i = 0; $i <= 30; $i++)
                                                {{ $year = date(
                                                    'Y',
                                                    strtotime("last day of
                                                                                                                                                                                                                                                                    -$i year"),
                                                ) }}
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-body card-datatable table-responsive">
                    <div class="dt-container dt-bootstrap5 dt-empty-footer">
                        <table class="table border-top table-responsive dataTable dtr-columnr" id="table-activity" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>Tanggal</th>
                                    <th>Aktivity</th>
                                    <th>Ipaddress</th>
                                    <th>Device</th>
                                    <th>Durasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($logaktivitas)
                                    <tr>
                                        <td colspan="6" class="text-center">Data Tidak Tersedia</td>
                                    </tr>
                                @else
                                @foreach ($logaktivitas as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $carbon::parse($item['created_at'])->translatedFormat('l, d F Y H:i:s') }}</td>
                                        <td>{{ $item['action'] }}</td>
                                        <td>{{ $item['ipaddress'] }}</td>
                                        <td>{{ $item['device'] }}</td>
                                        <td>{{ $carbon::parse($item['created_at'])->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                </div>
            </div>
            <!-- /Activity Timeline -->

        </div>
        <!--/ User Content -->
    </div>

    <!-- Modal -->
    <!-- Edit User Modal -->
    <div class="modal fade" data-bs-backdrop="static" tabindex="-1" aria-hidden="true" id="modal-edit-user">
        <div class="modal-dialog modal-simple">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="close"></button>
                    <div class="text-center mb-4">
                        <h3>INFORMASI PENGGUNA</h3>
                        <p>Ubah Data informasi pengguna di bawah ini.</p>
                    </div>

                    <form id="form-edit-user"  method="POST" enctype="multipart/form-data"
                        class="row g-3 needs-validation" novalidate>
                        <div class="d-flex align-items-start align-items-sm-center gap-4">
                            <img src="{{ Storage::url($users->foto) }}" alt="{{ $users->nama }}"
                                onerror="this.onerror=null;this.src='{{ asset('backend/assets/img/avatars/blank.png') }}';"
                                class="img-fluid rounded my-4" height="110" width="110" id="modelEditAvatar" />
                            <div class="row align-items-between gap-2 p-2">
                                <small class="text-muted mb-0 ">Upload foto Formal Dengan Format JPG, GIF or PNG. Max size
                                    of 2Mb</small>
                                <label for="profilImage" class="btn btn-primary me-2" tabindex="0">
                                    <span class="d-none d-sm-block">Upload</span>
                                    <i class="bx bx-upload d-block d-sm-none"></i>
                                    {!! Form::file('profilImage', [
                                        'class' => 'account-file-input',
                                        'accept' => 'image/png, image/jpeg, image/jpg',
                                        'id' => 'profilImage',
                                        'hidden',
                                    ]) !!}
                                </label>
                                <button type="button" class="btn btn-label-secondary account-image-reset mb-2">
                                    <i class="bx bx-reset d-block d-sm-none"></i>
                                    <span class="d-none d-sm-block">Reset</span>
                                </button>

                            </div>
                        </div>
                        <div class="col-12 col-md-12 fv-plugins-icon-container">
                            <label class="form-label" for="profilName">Nama Lengkap</label>
                            <input type="text" id="profilName" name="profilName" value="{{ $users->nama }}"
                                class="form-control" placeholder="Doe" required>
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 col-md-12 fv-plugins-icon-container">
                            <label class="form-label" for="profilUsername">Username</label>
                            <input type="text" id="profilUsername" name="profilUsername"
                                value="{{ $users->username }}" class="form-control" placeholder="Doe"
                                disabled="disabled">
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 col-md-12 fv-plugins-icon-container">
                            <label class="form-label" for="profilContact">Contact</label>
                            <input type="text" id="profilContact" name="profilContact"
                                value="{{ $users->contact }}" class="form-control" placeholder="0858 0002 0001 021"
                                required>
                            <div class="valid-feedback"><i class="fas fa-check"></i></div>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-12 col-md-12 fv-plugins-icon-container">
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
        Dropzone.autoDiscover = false;
        var idAjuan = null;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            /*$("#DataTables_Table_0").DataTable();*/

            let e = document.getElementById("modelEditAvatar"),
                b = document.getElementById("modelDiklatImage");
            const l = document.querySelector(".account-file-input"),
                c = document.querySelector(".account-image-reset"),
                m = document.querySelector(".diklat-image-input"),
                n = document.querySelector(".diklat-image-reset");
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
            if (b) {
                const s = b.src;
                m.onchange = () => {
                        m.files[0] && (b.src = window.URL.createObjectURL(m.files[0]))
                    },
                    n.onclick = () => {
                        m.value = "",
                            b.src = s
                    }
            }

            $("#thn-diklat").change(function() {
                var years = $(this, 'option:selected').val();
                var base = "{!! route('dashboard.profil') !!}";
                var url = base + '?years=' + years;
                window.location.href = url;
            });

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

            $('#table-activity').dataTable({
                "bDestroy": true,
                "ordering": false,
                "lengthChange": false,
                "searching": false,
                "paging": true,
                "info": false
            });

            $("#form-edit-user").submit(function(e) {
                    // Make sure that the form isn't actually being sent.
                    e.preventDefault();
                    var formData = new FormData(this);
                    formData.append('_token', "{{ csrf_token() }}");
                    Swal.fire({
                        title: 'Tunggu Sebentar ya..!',
                        timerProgressBar: true,
                        allowEscapeKey: false,
                        allowOutsideClick: false,
                        didOpen: () => {
                            $('#modal-edit-user').modal('hide');
                            swal.showLoading();
                            return new Promise(function(resolve) {
                                    $.ajax({
                                        type: 'POST',
                                        jsonType: 'json',
                                        url: '{{ route('dashboard.profil.change') }}',
                                        data: formData,
                                        success: (data) => {
                                            if(data.error==true){
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: 'Oops...',
                                                    text: data.message,
                                                });
                                                $('#form-edit-user')[0].reset();
                                                $('#modal-edit-user').modal('show');
                                                return;
                                            }
                                            if(data.error==false){
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: 'Berhasil',
                                                    text: data.message,
                                                }).then((result) => {
                                                    if (result.isConfirmed) {
                                                        location.reload();
                                                    }
                                                });
                                                return;
                                            }
                                        },
                                        cache: false,
                                        contentType: false,
                                        processData: false
                                    }).done(function(data) {
                                        resolve();
                                        swal.close();
                                        location.reload();
                                    });
                            });
                        }
                });
                });
        });

    </script>
@endsection()
