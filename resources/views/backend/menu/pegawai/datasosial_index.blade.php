@extends('template.app_layouts')

@section('content')
    <div >
        <div class="col-md-12">
            <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Data Sosial Pegawai</h5>
                </div>
            </div>
            <div class="card-body border-bottom">
                <div class="col-xl-6 mb-xl-0 mb-3">
                    <div class="btn-toolbar demo-inline-spacing" role="toolbar" aria-label="Toolbar with button groups">
                        <div class="btn-group" role="group" aria-label="First group">
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-book-add bx-xs' ></i> <span>Tambah Data</span>"
                                onclick="window.location='#'">
                                <i class="tf-icons bx bx-book-add"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bxs-file-export bx-xs' ></i> <span>Import</span>"
                                onclick="window.location='#'">
                                <i class="tf-icons bx bx-import"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bxs-file-export bx-xs' ></i> <span>Export</span>"
                                onclick="window.location='#'">
                                <i class="tf-icons bx bx-export"></i>
                            </button>
                            <button type="button" class="btn btn-outline-secondary" data-bs-toggle="tooltip"
                                data-bs-offset="0,4" data-bs-placement="top" data-bs-html="true"
                                data-bs-original-title="<i class='bx bx-printer bx-xs' ></i> <span>Print</span>"
                                onclick="window.location='#'">
                                <i class="tf-icons bx bx-printer"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover" id="table-sosial" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>NIK</th>
                                    <th>NPWP</th>
                                    <th>Nama</th>
                                    <th>Alamat</th>
                                    <th>Email</th>
                                    <th>Contact</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($models as $item)
                                <tr>
                                    <td >{{ $loop->iteration }}</td>
                                    <td >{{ $item->nik }}</td>
                                    <td>{{ $item->npwp }}</td>
                                    <td>{{ $item->nama }}</td>
                                    <td>{{ $item->alamat }}</td>
                                    <td>{{ $item->email }}</td>
                                    <td>{{ $item->phone }}</td>
                                    <td class="text-center">
                                        {!! Form::open([
                                            'route'=> ['menu.destroy', $item->id],
                                            'method' => 'DELETE',
                                            'onsubmit' => 'return confirm("Yakin ingin menghapus data ini?")',
                                            ])!!}
                                            <div class="btn-group">
                                            <a href="#" class="btn btn-warning
                                            btn-sm">
                                            <i class="fa fa-edit"></i>
                                            </a>

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                            </div>
                                            {!! Form::close() !!}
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
                                    <td> </td>
                                    <td> </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                        {{--  {!! $models->links() !!}  --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-sosial").DataTable();
        });
    </script>
@endsection()
