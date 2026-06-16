@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">PEMBAYARAN SEWA ALAT BERAT</h5>
                <a href="{{ route('sewa-pembayaran.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Catat Pembayaran
                </a>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Tanggal</th>
                            <th>SKRD</th>
                            <th>Pemohon</th>
                            <th>Alat</th>
                            <th>Kanal</th>
                            <th>Referensi</th>
                            <th class="text-end">Jumlah</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td>{{ $item->tanggal_bayar?->format('d-m-Y H:i') }}</td>
                                <td>{{ $item->skrd->nomor_skrd ?? '-' }}</td>
                                <td>{{ $item->skrd->permohonan->pemohon_nama ?? '-' }}</td>
                                <td>{{ $item->skrd->permohonan->alat->nama ?? '-' }}</td>
                                <td>{{ $item->kanal }}</td>
                                <td><code>{{ $item->nomor_referensi }}</code></td>
                                <td class="text-end">Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $cls = match ($item->status) {
                                            'valid' => 'bg-label-success',
                                            'kurang_bayar' => 'bg-label-warning',
                                            'kelebihan_bayar' => 'bg-label-info',
                                            'ditolak' => 'bg-label-danger',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ str_replace('_', ' ', $item->status) }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sewa-pembayaran.show', $item->id) }}" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted">Belum ada pembayaran</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
@endsection
