@extends('template.app_layouts')

@section('content')
    <div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Data Pegawai</h5>
                </div>
            </div>
            <div class="card-body border-bottom">
                <div class="col-xl-6 mb-xl-0 mb-3">
                    <div class="btn-toolbar demo-inline-spacing" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group" role="group" aria-label="First group">
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-book-add bx-xs' ></i> <span>Tambah Data</span>"
                                onclick="window.location='{{ route('pegawai.create') }}'">
                                <i class="tf-icons bx bx-book-add"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bxs-file-export bx-xs' ></i> <span>Import</span>"
                                onclick="window.location='{{ route('pegawai.import.index') }}'">
                                <i class="tf-icons bx bx-import"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bxs-file-export bx-xs' ></i> <span>Export</span>"
                                onclick="window.location='{{ route('pegawai.export.index') }}'">
                                <i class="tf-icons bx bx-export"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-printer bx-xs' ></i> <span>Print</span>"
                                onclick="window.location='{{ route('pegawai.create') }}'">
                                <i class="tf-icons bx bx-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-sm" id="table-pegawai" style="width: 100%;">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Foto</th>
                                <th>NIP / NIPB / NRPTT</th>
                                <th>Nama</th>
                                <th>Unit / Bagian</th>
                                <th>Jabatan</th>
                                <th>Status Pegawai</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($models as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        @if (!empty($item->foto))
                                            <img src="{{ Storage::url($item->foto) }}" alt="{{ $item->nama }}"
                                                class="w-px-40 h-auto rounded-circle" width="45" height="45">
                                        @else
                                            <img src="{{ asset('backend') }}/assets/img/avatars/1.png" alt
                                                class="w-px-40 h-auto rounded-circle">
                                        @endif
                                    </td>
                                    <td>{{ $item->nip }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->unit->name ?? '' }}</td>
                                    <td>{{ $item->jabatan }}</td>
                                    <td>{{ $item->sts_kerja }}</td>
                                    <td>{{ $item->status }}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('pegawai.edit', $item->id) }}"
                                                class="btn btn-warning
                                            btn-sm">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach ()
                            @if (empty($models))
                                <tr>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-pegawai").DataTable();
        });
    </script>
@endsection()
