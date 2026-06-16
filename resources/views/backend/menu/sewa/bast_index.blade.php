@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">BAST — SERAH TERIMA ALAT BERAT</h5>
                <a href="{{ route('sewa-bast.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Terbitkan BAST
                </a>
            </div>
            <div class="card-body border-bottom">
                <form method="GET" class="row g-2">
                    <div class="col-md-3">
                        <select name="jenis" class="form-control form-control-sm select2">
                            <option value="">-- Semua Jenis --</option>
                            <option value="serah" @selected($jenisFilter === 'serah')>Penyerahan</option>
                            <option value="kembali" @selected($jenisFilter === 'kembali')>Pengembalian</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">Filter</button>
                    </div>
                </form>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nomor BAST</th>
                            <th>Jenis</th>
                            <th>Tanggal</th>
                            <th>Permohonan</th>
                            <th>Alat</th>
                            <th>Penerima</th>
                            <th>Operator</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $item->nomor_bast }}</code></td>
                                <td>
                                    @if ($item->jenis === 'serah')
                                        <span class="badge bg-label-primary">Penyerahan</span>
                                    @else
                                        <span class="badge bg-label-success">Pengembalian</span>
                                    @endif
                                </td>
                                <td>{{ $item->tanggal_serah?->format('d-m-Y H:i') }}</td>
                                <td>{{ $item->permohonan->nomor_registrasi ?? '-' }}</td>
                                <td>{{ $item->alat->nama ?? '-' }}<br>
                                    <small class="text-muted">{{ $item->alat->kode_alat ?? '' }}</small>
                                </td>
                                <td>{{ $item->penerima_nama }}</td>
                                <td>{{ $item->operator->nama ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('sewa-bast.show', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="9" class="text-center text-muted">Belum ada BAST</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
@endsection
