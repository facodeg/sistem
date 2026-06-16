@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">{{ $title }}</h5>
                <a href="{{ route('nota-dinas.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Buat Nota Baru
                </a>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Nomor Nota</th>
                            <th>Tanggal</th>
                            <th>SKRD</th>
                            <th>Pemohon</th>
                            <th>Atas Nama</th>
                            <th class="text-end">Jumlah</th>
                            <th>Status</th>
                            <th>Pembuat</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $m)
                            @php
                                $skrd = $m->skrd;
                                $pemohon = $skrd->permohonan->pemohon_nama ?? '-';
                            @endphp
                            <tr>
                                <td><code>{{ $m->nomor_nota }}</code></td>
                                <td>{{ $m->tanggal_terbit?->format('d-m-Y') }}</td>
                                <td>{{ $skrd->nomor_skrd ?? '-' }}</td>
                                <td>{{ $pemohon }}</td>
                                <td>{{ $m->atas_nama }}</td>
                                <td class="text-end">Rp {{ number_format($m->jumlah_transfer, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $cls = match ($m->status) {
                                            'disetujui' => 'bg-label-success',
                                            'ditolak' => 'bg-label-danger',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ $m->status }}</span>
                                </td>
                                <td>{{ $m->pembuat->nama ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('nota-dinas.show', $m->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('nota-dinas.cetak', $m->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[1,'desc']]}); });</script>
@endsection
