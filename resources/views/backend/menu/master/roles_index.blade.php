@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"> </div>
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">Data Role </h5>
                </div>
            </div>
            <div class="card-body border-bottom">
                <div class="col-xl-6 mb-xl-0 mb-3">
                    <div class="btn-toolbar demo-inline-spacing" role="toolbar" aria-label="Toolbar with button groups">
                        <a href="{{ route('role.create') }}" class="btn btn-outline-info ">
                            <i class="bx bx-calculator bx-xs me-2"></i>Tambah Data</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body card-datatable table-responsive">
                <div class="dataTables_wrapper dt-bootstrap5 no-footer">
                    <table class="table table-sm dataTable no-footer dtr-column table-hover" id="table-roles"
                        style="width: 100%;">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>Nama</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($models as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('role.edit', $item->id) }}"
                                                class="btn btn-warning
                                            btn-sm">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </div>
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
            $("#table-roles").DataTable();
        });
    </script>
@endsection()
