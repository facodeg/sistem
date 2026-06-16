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
                            <th>Nomor STS</th>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>SKRD</th>
                            <th>Pemohon</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $sts)
                            @php
                                $skrd = $sts->skrd;
                                $layanan = $sts->skrd_type === \App\Models\Retribusi\SewaSkrd::class ? 'A · Sewa' : 'B · Lab';
                                $pemohon = $skrd->permohonan->pemohon_nama ?? '-';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $sts->nomor_sts }}</code></td>
                                <td>{{ $sts->tanggal_terbit?->format('d-m-Y') }}</td>
                                <td>
                                    @if (str_contains($layanan, 'Sewa'))
                                        <span class="badge bg-label-primary">{{ $layanan }}</span>
                                    @else
                                        <span class="badge bg-label-info">{{ $layanan }}</span>
                                    @endif
                                </td>
                                <td>{{ $skrd->nomor_skrd ?? '-' }}</td>
                                <td>{{ $pemohon }}</td>
                                <td class="text-end">Rp {{ number_format($sts->total_rupiah, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('dokumen.sts.show', $sts->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('dokumen.sts.cetak', $sts->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i></a>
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
