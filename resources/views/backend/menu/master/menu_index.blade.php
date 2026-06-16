@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"> </div>
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Data Menu</h5>
                    </div>
                </div>
                <div class="card-body border-bottom">
                    <div class="col-xl-6 mb-xl-0 mb-3">
                        <div class="btn-toolbar demo-inline-spacing" role="toolbar" aria-label="Toolbar with button groups">
                            <a href="{{ route('menu.create') }}" class="btn btn-outline-info ">
                                <i class="bx bx-calculator bx-xs me-2"></i>Tambah Data</span>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body card-datatable table-responsive">
                    <div class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <table class="table table-sm dataTable no-footer dtr-column table-hover" id="table-menu" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>Nama</th>
                                    <th>Route</th>
                                    <th>Status</th>
                                    <th>Icons</th>
                                    <th>Unit Pengguna</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($models as $item)
                                <tr>
                                    <td >{{ $loop->iteration }}</td>
                                    <td >{{ $item->name }}</td>
                                    <td>{{ $item->route }}</td>
                                    <td>
                                        @if ($item->status == null || $item->status == 'N')
                                                <span class="badge bg-label-info"> Belum Aktive </span>
                                        @else
                                            <span class="badge bg-label-success"> Aktive </span>
                                        @endif
                                    </td>
                                    <td>{{ $item->icons }}</td>
                                    <td>{{ $item->units->name }}</td>
                                    <td class="text-center">
                                        {!! Form::open([
                                            'route'=> ['menu.destroy', $item->id],
                                            'method' => 'DELETE',
                                            'onsubmit' => 'return confirm("Yakin ingin menghapus data ini?")',
                                            ])!!}
                                            <div class="btn-group">
                                            <a href="{{ route('menu.edit', $item->id) }}" class="btn btn-warning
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
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-menu").DataTable();
        });
    </script>
@endsection()
