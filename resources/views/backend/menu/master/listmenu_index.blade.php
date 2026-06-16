@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">

                <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                    <div class="card-title mb-0">
                        <h5 class="m-0 me-2">Data Listmenu</h5>
                    </div>
                </div>
                <div class="card-body border-bottom">
                    <div class="col-xl-6 mb-xl-0 mb-3">
                        <div class="btn-toolbar demo-inline-spacing" role="toolbar" aria-label="Toolbar with button groups">
                            <button id="tambah-data-listmenus" class="btn btn-outline-info ">
                                <i class="bx bx-calculator bx-xs me-2"></i>Tambah Data</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body card-datatable table-responsive">
                    <div class="dataTables_wrapper dt-bootstrap5 no-footer">
                        <table class="table table-sm dataTable no-footer dtr-column table-hover" id="table-listmenu"
                            style="width: 100%;">
                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>Nama Menu</th>
                                    <th>Route Controller</th>
                                    <th>status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($models as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->routes }}</td>
                                        <td>
                                            @if ($item->status == null || $item->status == 'N')
                                                <span class="badge bg-label-info"> Belum Aktive </span>
                                            @else
                                                <span class="badge bg-label-success"> Aktive </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {!! Form::open([
                                                'route' => ['listmenu.destroy', $item->id],
                                                'method' => 'DELETE',
                                                'onsubmit' => 'return confirm("Yakin ingin menghapus data ini?")',
                                            ]) !!}
                                            <div class="btn-group">
                                                <a href="{{ route('listmenu.edit', $item->id) }}"
                                                    class="btn btn-warning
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
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-add-listmenus" data-bs-backdrop="static" tabindex="-1" aria-hidden="true"
        style="display: none;">
        <div class="modal-dialog">
            {!! Form::open([
                'route' => ['listmenu.store'],
                'method' => 'POST',
                'id' => 'frm-add-vendor',
                'class' => 'modal-content',
            ]) !!}
            <div class="modal-header">
                <h5 class="modal-title">Tambah List Menu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="form-group mb-3">
                    <label for="name">Nama Menu</label>
                    {!! Form::text('name', null, ['class' => 'form-control', 'autofocus', 'required' => 'required']) !!}
                    <div class="valid-feedback"><i class="fas fa-check"></i> </div>
                    <div class="invalid-feedback"> Ketik Nama Menu Baru. </div>
                </div>
                <div class="form-group mb-3">
                    <label for="routes">Route Controller</label>
                    {!! Form::text('routes', null, ['class' => 'form-control', 'required' => 'required']) !!}
                    <span class="text-danger">{{ $errors->first('routes') }}</span>
                </div>
                <div class="form-group mb-2">
                    <label for="deskripsi">Deskripsi</label>
                    {!! Form::textarea('deskripsi', null, [
                        'class' => 'form-control',
                        'rows' => '5',
                        'cols' => '5',
                        'placeholder' => 'Isi description',
                        'required' => 'required',
                    ]) !!}
                    <div class="valid-feedback"><i class="fas fa-check"></i> </div>
                    <div class="invalid-feedback"> Ketik deskripsi singkat terkait . </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save</button>
            </div>
        </div>
    </div>
    <script type="text/javascript">
        $(document).ready(function() {
            $("#table-listmenu").DataTable();
        });
        $('#tambah-data-listmenus').button().click(function() {
            $('#modal-add-listmenus').modal('show');
        });
    </script>
@endsection()
