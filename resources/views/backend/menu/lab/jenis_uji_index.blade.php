@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">DATA JENIS UJI LABORATORIUM</h5>
                <a href="{{ route('jenis-uji.create') }}" class="btn btn-outline-info btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Tambah Jenis Uji
                </a>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="table-jenis-uji" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Kode</th>
                            <th>Nama Uji</th>
                            <th>Kategori</th>
                            <th>Metode</th>
                            <th>Satuan</th>
                            <th>Tarif Satuan</th>
                            <th>Unit</th>
                            <th>Aktif</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_uji }}</td>
                                <td>{{ $item->nama_uji }}</td>
                                <td>{{ ucfirst($item->kategori) }}</td>
                                <td>{{ $item->metode_standar }}</td>
                                <td>{{ $item->satuan }}</td>
                                <td class="text-end">Rp {{ number_format($item->tarif_satuan, 0, ',', '.') }}</td>
                                <td>{{ $item->unit->name ?? '-' }}</td>
                                <td>
                                    @if ($item->is_active)
                                        <span class="badge bg-label-success">Aktif</span>
                                    @else
                                        <span class="badge bg-label-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {!! Form::open([
                                        'route' => ['jenis-uji.destroy', $item->id],
                                        'method' => 'DELETE',
                                        'onsubmit' => 'return confirm("Yakin ingin menghapus jenis uji ini?")',
                                    ]) !!}
                                    <div class="btn-group">
                                        <a href="{{ route('jenis-uji.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </div>
                                    {!! Form::close() !!}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {
            $('#table-jenis-uji').DataTable();
        });
    </script>
@endsection
