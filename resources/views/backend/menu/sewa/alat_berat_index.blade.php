@extends('template.app_layouts')

@section('content')
    <div class="row justify-content-center"></div>
    <div class="col-md-12">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <div class="card-title mb-0">
                    <h5 class="m-0 me-2">DATA ALAT BERAT</h5>
                </div>
            </div>
            <div class="card-body border-bottom">
                <div class="col-xl-6 mb-xl-0 mb-3">
                    <a href="{{ route('alat-berat.create') }}" class="btn btn-outline-info">
                        <i class="bx bx-plus bx-xs me-2"></i>Tambah Alat Berat
                    </a>
                </div>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="table-alat" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Kode</th>
                            <th>Nama / Merek</th>
                            <th>Jenis</th>
                            <th>Kapasitas</th>
                            <th>Tarif / Jam</th>
                            <th>Tarif / Hari</th>
                            <th>Kondisi</th>
                            <th>Status</th>
                            <th>Unit</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->kode_alat }}</td>
                                <td>
                                    <strong>{{ $item->nama }}</strong>
                                    @if ($item->merek)<br><small class="text-muted">{{ $item->merek }} {{ $item->tahun_buat }}</small>@endif
                                </td>
                                <td>{{ str_replace('_', ' ', ucfirst($item->jenis)) }}</td>
                                <td>{{ $item->kapasitas }}</td>
                                <td class="text-end">Rp {{ number_format($item->tarif_per_jam, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->tarif_per_hari, 0, ',', '.') }}</td>
                                <td>
                                    @if ($item->kondisi === 'baik')
                                        <span class="badge bg-label-success">Baik</span>
                                    @elseif($item->kondisi === 'maintenance')
                                        <span class="badge bg-label-warning">Maintenance</span>
                                    @else
                                        <span class="badge bg-label-danger">{{ str_replace('_', ' ', $item->kondisi) }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->status === 'tersedia')
                                        <span class="badge bg-label-primary">Tersedia</span>
                                    @elseif($item->status === 'disewa')
                                        <span class="badge bg-label-info">Disewa</span>
                                    @elseif($item->status === 'maintenance')
                                        <span class="badge bg-label-warning">Maintenance</span>
                                    @else
                                        <span class="badge bg-label-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td>{{ $item->unit->name ?? '-' }}</td>
                                <td class="text-center">
                                    {!! Form::open([
                                        'route' => ['alat-berat.destroy', $item->id],
                                        'method' => 'DELETE',
                                        'onsubmit' => 'return confirm("Yakin ingin menghapus alat ini?")',
                                    ]) !!}
                                    <div class="btn-group">
                                        <a href="{{ route('alat-berat.edit', $item->id) }}" class="btn btn-warning btn-sm">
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
            $('#table-alat').DataTable();
        });
    </script>
@endsection
