@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <h5 class="m-0">{{ $title }}</h5>
                <a href="{{ route('perjanjian-sewa.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Terbitkan Perjanjian
                </a>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>Nomor Perjanjian</th>
                            <th>Tanggal</th>
                            <th>Permohonan</th>
                            <th>Pemohon</th>
                            <th>Alat</th>
                            <th class="text-end">Nilai Kontrak</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $m)
                            <tr>
                                <td><code>{{ $m->nomor_perjanjian }}</code></td>
                                <td>{{ $m->tanggal_terbit?->format('d-m-Y') }}</td>
                                <td>{{ $m->permohonan->nomor_registrasi ?? '-' }}</td>
                                <td>{{ $m->permohonan->pemohon_nama ?? '-' }}</td>
                                <td>{{ $m->permohonan->alat->nama ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($m->nilai_kontrak, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $cls = match ($m->status) {
                                            'ditandatangani' => 'bg-label-success',
                                            'dibatalkan' => 'bg-label-danger',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ $m->status }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('perjanjian-sewa.show', $m->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('perjanjian-sewa.cetak', $m->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i></a>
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
