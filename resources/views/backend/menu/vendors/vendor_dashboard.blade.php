@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')
@section('content')
    <div class="row">
        <div class="col-xxl-8 mb-6 order-0">
            <div class="card mb-6">
                <div class="d-flex align-items-end row">
                    <div class="col-sm-7">
                        <div class="card-body">
                            <h5 class="card-title text-primary">Selamat Datang {{ $users->nama }}! 🎉</h5>
                            <p class="mb-4"><span class="fw-medium">{{ $users->units->name ??''}} (Electronic Office)</span>
                                dan kamu memiliki hak aksess sebagai {{ $users->role->name ??''}}
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-5 text-center text-sm-left">
                        <div class="card-body pb-0 px-0 px-md-4">
                            <img src="{{ asset('backend/assets/img/illustrations/man-with-laptop-light.png') }}"
                                height="140" alt="View Badge User"
                                data-app-dark-img="illustrations/man-with-laptop-dark.png"
                                data-app-light-img="illustrations/man-with-laptop-light.png">
                        </div>
                    </div>
                </div>
            </div>
            <div class="card mb-6">
                <div class="card-header d-flex justify-content-between">
                    <h5 class="card-title m-0 me-2">Persyaratan & Dokumen</h5>
                    <div class="dropdown">
                        <button class="btn text-body-secondary p-0" type="button" id="timelineWapper"
                            data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="icon-base bx bx-dots-vertical-rounded icon-lg"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="timelineWapper">
                            <a class="dropdown-item" href="javascript:void(0);">Refresh</a>
                        </div>
                    </div>
                </div>
                <div class="card-body pt-2">
                    <div class="card-body pt-2">
                        <ul class="timeline mb-0">
                            {{-- @if ($data['spo'])
                                @foreach ($data['spo'] as $item)
                                <li class="timeline-item timeline-item-transparent">
                                    @if ($item->mandatori != 'Y')
                                        <span class="timeline-point timeline-point-success"></span>
                                    @else
                                    <span class="timeline-point @if ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->isEmpty()) timeline-point-danger  @else timeline-point-info @endif"></span>
                                    @endif
                                    <div class="timeline-event">
                                        <div class="timeline-header mb-3">
                                            <h6 class="mb-0">{{ $item->name ?? ''}}</h6>
                                            <small class="text-body-secondary">
                                                @if ($item->mandatori=='Y')
                                                    @if ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->isEmpty())
                                                        <button class="btn btn-xs btn-primary" data-bs-toggle="modal"
                                                            data-bs-target="#modal-upload-files"
                                                            onclick="upload_id({{ $item->id }}, '{{ $item->keterangan }}', '{{ $item->name }}')">
                                                            <i class="bx bx-pencil"></i>
                                                        </button>
                                                    @else
                                                        <button class="btn btn-xs btn-label-success rounded-circle">
                                                            <i class="bx bx-check-shield"></i>
                                                        </button>
                                                    @endif
                                                @else
                                                <span class="badge bg-label-warning">Optional</span>
                                                @endif
                                            </small>
                                        </div>
                                        <p class="mb-2">{{ $item->keterangan ?? '-' }}</p>
                                            <div class="d-flex align-items-sm-start mb-2 justify-content-between">
                                                @if ($item->mandatori=='Y')
                                                    @if ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->isNotEmpty())
                                                        <div class="badge bg-label-success rounded-2">
                                                            <small class="bx bxs-file-pdf bx-sm me-2 text-danger"></small>
                                                            <span class="h6 mb-0 text-black">{{ $data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->filename ?? 'File' }}
                                                                Telah Diupload
                                                            </span>
                                                        </div>
                                                        <span class="text-primary">
                                                            {{ $carbon::parse($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->created_at)->translatedFormat('l, d F Y') }}
                                                        </span>
                                                    @else
                                                        <div class="badge bg-lighter rounded-2">
                                                            <small class="bx bxs-file-pdf bx-sm me-2 text-danger"></small>
                                                            <span class="h6 mb-0 text-body">file Belum Diupload</span>
                                                        </div>
                                                    @endif
                                                    @if ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->isNotEmpty())
                                                        <div class="badge bg-lighter rounded-2 ">
                                                            @if ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->status == 'Y')
                                                                <small class="bx bx-check-circle bx-sm me-2 text-success"></small>
                                                                <span class="text-sm mb-0 text-success">File Dokument Diterima {{ $carbon::parse($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->updated_at)->translatedFormat('l, d F Y') }}</span>
                                                            @elseif ($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->status == 'N')
                                                                <small class="bx bx-x-circle bx-sm me-2 text-danger"></small>
                                                                <span class="text-sm mb-0 text-danger">File Dokument Ditolak {{ $carbon::parse($data['dokument']->where('uploadable_id', $data['event']->id)->where('spo_id', $item->id)->first()->updated_at)->translatedFormat('l, d F Y') }}</span>
                                                            @else
                                                                <small class="bx bx-time-five bx-sm me-2 text-warning"></small>
                                                                <span class="text-sm mb-0 text-warning">Menunggu Verifikasi</span>
                                                            @endif
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="badge bg-lighter rounded-2">
                                                        <span class="text-sm mb-0 text-warning">Alur Prosedur </span>
                                                    </div>
                                                @endif
                                            </div>
                                            @if ($item->file_data != null)
                                                    <a class="btn btn-info btn-sm" target="_blank"
                                                            href="{{ Storage::url("{$item->file_data}") }}"data-bs-toggle="tooltip"
                                                            data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                                            data-bs-original-title="<i class='bx bx-info-circle bx-xs' ></i> <span>Download File Disini..</span>"><i
                                                                class="bx bx-download"></i></a>
                                                @endif
                                    </div>
                                </li>
                            @endforeach()
                            @else
                                <li class="timeline-item timeline-item-transparent">
                                    <span class="timeline-point timeline-point-danger"></span>
                                    <div class="timeline-event">
                                        <div class="timeline-header mb-3">
                                            <h6 class="mb-0">Data Kosong</h6>
                                        </div>
                                        <p class="mb-2">Belum ada data SPO yang ditambahkan oleh admin</p>
                                    </div>
                                </li>
                            @endif --}}

                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-4 col-lg-12 col-md-4 order-1">
            <div class="stick-top course-content-fixed">
                <div class="card card-action mb-6">
                    <div class="card-header align-items-center">
                        <h5 class="card-action-title mb-0">Status Pengajuan</h5>
                        <div class="card-action-element">
                            <div class="dropdown">
                                <button type="button"
                                    class="btn btn-icon btn-text-secondary dropdown-toggle hide-arrow p-0"
                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                        class="icon-base bx bx-dots-vertical-rounded icon-md text-body-secondary"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><a class="dropdown-item" href="javascript:void(0);">Refresh</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-2">
                                            <span class="rounded-circle bg-label-success"> <i
                                                    class="bx bx-user-circle bx-md"></i></span>
                                        </div>
                                        <div class="me-2">
                                            <h6 class="mb-0">{{ $data['event']->category->name ?? '' }}</h6>
                                            <small>{{ $data['event']->title ?? '' }}</small>
                                            <br>
                                            <small>{{ $data['event']->judul ?? '' }}</small>
                                        </div>
                                    </div>
                                    <div class="ms-auto">
                                       {{--  @if ($data['event'])
                                        <a href="javzascript:;"><span class="badge {{ $data['event'] ? ($data['event']->status == 'Ditolak' ? 'bg-label-danger' : ($data['event']->status == 'Pending' ? 'bg-label-warning' : 'bg-label-success')) : '' }}">{{ $data['event']->status }}</span></a>
                                        @endif --}}
                                    </div>
                                </div>
                            </li>
                            <li class="mb-4">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-2">
                                                <span class="rounded-circle bg-label-warning"> <i
                                                        class="bx bx-calendar bx-md"></i></span>
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Tanggal Daftar</h6>
                                                {{-- @if ($data['event'])
                                                <small>{{ $data['event']->created_at->format('d M Y') ?? '' }}</small>
                                                @else
                                                <small>Belum Ditentukan</small>
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                            </li>
                            <li class="mb-4">
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar me-2">
                                                <span class="rounded-circle bg-label-secondary"> <i
                                                        class="bx bx-calendar-check bx-md"></i></span>
                                            </div>
                                            <div class="me-2">
                                                <h6 class="mb-0">Jadwal</h6>
                                                {{-- @if ($data['event'])
                                                    @if ($data['event']->start_date && $data['event']->end_date != null)
                                                        <small>{{ $data['event']->start_date }} sampai
                                                            {{ $data['event']->end_date }}</small>
                                                    @else
                                                        <small>Belum Ditentukan</small>
                                                    @endif
                                                @endif --}}
                                            </div>
                                        </div>
                                    </div>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="accordion accordion-custom-button course-content-fixed" id="courseContent">
                    <div class="accordion-item active mb-0">
                        <div class="accordion-header" id="headingOne">
                            <button type="button" class="accordion-button" data-bs-toggle="collapse"
                                data-bs-target="#chapterOne" aria-expanded="true" aria-controls="chapterOne">
                                <span class="d-flex flex-column">
                                    <span class="h5 mb-0">Surat Balasan</span>
                                    {{-- <span class="text-body fw-normal">{{ $data['dokument']->count() ?? "0" }} file sesuai SPO</span> --}}
                                </span>
                            </button>
                        </div>
                        <div id="chapterOne" class="accordion-collapse collapse show" data-bs-parent="#courseContent">
                            <div class="accordion-body py-4">
                                <ul class="list-group list-group-flush">
                                   {{--  @foreach ($data['dokument'] as $item)
                                        <li class="list-group-item">
                                                <div class="d-flex align-items-start gap-2 justify-content-between">
                                                    <a href="{{ Storage::url("{$item->file_data}") ?? '#' }}" target="_blank" data-bs-toggle="tooltip"
                                                            data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                                            data-bs-original-title="<i class='bx bx-info-circle bx-xs' ></i> <span>Download File Disini..</span>">
                                                        {{ $loop->iteration }}. <i class="icon-base bx bxs-file-pdf"></i>
                                                        {{ $item->filename ?? 'File Kosong' }}
                                                    </a>
                                                </div>
                                        </li>
                                    @endforeach --}}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-upload-files" data-bs-backdrop="static" tabindex="-1" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog">
            <form class="modal-content needs-validation" id="frm-form-upload" method="POST" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title" id="backDropModalTitle">Upload Dokument Persyaratan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="col mb-2">
                        <label for="filename" class="form-label">Nama File :</label>
                        <span class="bg-label-hover-info" id="filename"> </span>
                    </div>
                    <div class="col mb-2">
                        <label for="keterangan" class="form-label">Keterangan :</label>
                        <span class="bg-label-hover-info" id="keterangan"></span>
                    </div>
                    <div class="">
                        <label for="file_type" class="form-label">Type File</label>
                        {!! Form::select('file_type', ['dokumen' => 'Dokument'], null, [
                            'class' => 'form-control',
                            'id' => 'file_type',
                            'required' => 'required',
                        ]) !!}
                    </div>
                    <div class="col mb-3">
                            <label for="file_data" class="form-label">Upload File :</label>
                            <span class="bg-label-hover-info"> Maximal file size 5MB</span>
                            {!! Form::file('file_data', [
                                'class' => 'form-control',
                                'id' => 'file_data',
                                'accept' => '.pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png',
                            ]) !!}
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
    <script type="text/javascript">

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var id = null;

        function upload_id(obj, keterangan, filename, idpeserta) {
            id = obj;
            $('#filename').text(filename);
            $('#keterangan').text(keterangan);
        }
        $(document).ready(function() {

            $.upload_delete = function($id) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Dokument',
                    text: 'Yakin akan menghapus dokument..?',
                    showDenyButton: true,
                    confirmButtonText: 'Hapus',
                    denyButtonText: 'Batal',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            type: 'POST',
                            url: "#",
                            dataType: 'json',
                            data: {
                                id: $id,
                                _token: "{{ csrf_token() }}"
                            },
                            success: function(data) {
                                if (data.error == false) {
                                    Swal.fire('Info', data.message, 'success');
                                    window.location.reload();
                                }
                                if (data.error == true) {
                                    Swal.fire('Info', data.message, 'warning');
                                }
                            }
                        });

                    } else if (result.isDenied) {
                        Swal.fire('Batal', 'Delete file dibatalkan', 'info');
                    }
                });
            }
            $("#frm-form-upload").submit(function(e) {
                    // Make sure that the form isn't actually being sent.
                    e.preventDefault();
                    var formData = new FormData(this);
                    formData.append('id_spo', id);
                    formData.append('filename', $("#filename").text());
                    formData.append('keterangan', $("#keterangan").text());
                    formData.append('_token', "{{ csrf_token() }}");
                    Swal.fire({
                        title: 'Tunggu Sebentar ya..!',
                        timerProgressBar: true,
                        allowEscapeKey: false,
                        allowOutsideClick: true,
                        didOpen: () => {
                            $('#modal-upload-files').modal('hide');
                            swal.showLoading();
                            return new Promise(function(resolve) {
                                    $.ajax({
                                        type: 'POST',
                                        'url': "{{ route('vendor.dashboard.upload.dokument') }}",
                                        dataType: 'json',
                                        data: formData,
                                        success: (data) => {
                                            if(data.error==true){
                                                Swal.fire({
                                                    icon: 'error',
                                                    title: 'Oops...',
                                                    text: data.message,
                                                });
                                                $('#frm-form-upload')[0].reset();
                                                $('#modal-upload-files').modal('show');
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
                                            }
                                        },
                                        cache: false,
                                        contentType: false,
                                        processData: false
                                    }).done(function(data) {
                                        resolve();
                                    });
                            });
                        }
                });
                });

        });
    </script>
@endsection()
