@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">SERTIFIKAT UJI LABORATORIUM</h5>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nomor Sertifikat</th>
                            <th>Tanggal</th>
                            <th>Permohonan</th>
                            <th>Pemohon</th>
                            <th>Versi</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $item->nomor_sertifikat }}</code></td>
                                <td>{{ $item->tanggal_terbit?->format('d-m-Y') }}</td>
                                <td>{{ $item->permohonan->nomor_registrasi ?? '-' }}</td>
                                <td>{{ $item->permohonan->pemohon_nama ?? '-' }}</td>
                                <td>v{{ $item->versi }}</td>
                                <td>
                                    @if ($item->status === 'aktif')
                                        <span class="badge bg-label-success">Aktif</span>
                                    @else
                                        <span class="badge bg-label-warning">Direvisi</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sertifikat-uji.show', $item->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">Belum ada sertifikat</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
@endsection
