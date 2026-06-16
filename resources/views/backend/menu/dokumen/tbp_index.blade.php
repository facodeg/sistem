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
                            <th>Nomor TBP</th>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>SKRD</th>
                            <th>Pemohon</th>
                            <th>Kanal</th>
                            <th class="text-end">Jumlah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($models as $tbp)
                            @php
                                $bayar = $tbp->pembayaran;
                                $isSewa = $tbp->pembayaran_type === \App\Models\Retribusi\SewaPembayaran::class;
                                $layanan = $isSewa ? 'A · Sewa' : 'B · Lab';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $tbp->nomor_tbp }}</code></td>
                                <td>{{ $tbp->tanggal_terbit?->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if ($isSewa)
                                        <span class="badge bg-label-primary">{{ $layanan }}</span>
                                    @else
                                        <span class="badge bg-label-info">{{ $layanan }}</span>
                                    @endif
                                </td>
                                <td>{{ $bayar->skrd->nomor_skrd ?? '-' }}</td>
                                <td>{{ $bayar->skrd->permohonan->pemohon_nama ?? '-' }}</td>
                                <td>{{ $bayar->kanal ?? '-' }}</td>
                                <td class="text-end">Rp {{ number_format($tbp->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('dokumen.tbp.show', $tbp->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                    <a href="{{ route('dokumen.tbp.cetak', $tbp->id) }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-printer"></i></a>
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
