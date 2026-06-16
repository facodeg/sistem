@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header"><h5 class="m-0">{{ $title }}</h5></div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nomor BAS</th>
                            <th>Tanggal Survey</th>
                            <th>Layanan</th>
                            <th>Permohonan</th>
                            <th>Pemohon</th>
                            <th>Surveyor</th>
                            <th>Keputusan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $bas)
                            @php
                                $permohonan = $bas->permohonan;
                                $isSewa = $bas->permohonan_type === \App\Models\Retribusi\PermohonanSewa::class;
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $bas->nomor_bas }}</code></td>
                                <td>{{ $bas->tanggal_survey?->format('d-m-Y') }}</td>
                                <td>
                                    @if ($isSewa)
                                        <span class="badge bg-label-primary">A · Sewa</span>
                                    @else
                                        <span class="badge bg-label-info">B · Lab</span>
                                    @endif
                                </td>
                                <td>{{ $permohonan->nomor_registrasi ?? '-' }}</td>
                                <td>{{ $permohonan->pemohon_nama ?? '-' }}</td>
                                <td>{{ $bas->surveyor->nama ?? '-' }}</td>
                                <td>
                                    @php
                                        $cls = match ($bas->keputusan) {
                                            'layak' => 'bg-label-success',
                                            'perlu_revisi' => 'bg-label-warning',
                                            'tidak_layak' => 'bg-label-danger',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ str_replace('_', ' ', $bas->keputusan) }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('dokumen.bas.show', $bas->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('dokumen.bas.cetak', $bas->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
    <script>$(document).ready(function(){ $('#tbl').DataTable({pageLength:25, order:[[2,'desc']]}); });</script>
@endsection
