@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">PERMOHONAN PENGUJIAN MATERIAL</h5>
                <a href="{{ route('permohonan-uji.create') }}" class="btn btn-primary btn-sm">
                    <i class="bx bx-plus bx-xs me-1"></i> Permohonan Baru
                </a>
            </div>
            <div class="card-body border-bottom">
                <form method="GET" class="row g-2">
                    <div class="col-md-3">
                        <select name="status" class="form-control select2">
                            <option value="">-- Semua Status --</option>
                            @foreach ($statusList as $key => $label)
                                <option value="{{ $key }}" @selected($statusFilter === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Nomor Reg</th>
                            <th>Tanggal</th>
                            <th>Pemohon</th>
                            <th>Proyek</th>
                            <th>Jenis Uji</th>
                            <th>Total SKRD</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($models as $item)
                            <tr>
                                <td>{{ $loop->iteration + ($models->currentPage() - 1) * $models->perPage() }}</td>
                                <td><code>{{ $item->nomor_registrasi }}</code></td>
                                <td>{{ $item->tanggal_pengajuan?->format('d-m-Y H:i') }}</td>
                                <td>
                                    <strong>{{ $item->pemohon_nama }}</strong><br>
                                    <small class="text-muted">{{ $item->pemohon_kontak }}</small>
                                </td>
                                <td>{{ $item->nama_proyek ?? '-' }}<br>
                                    <small class="text-muted">{{ $item->lokasi_proyek }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-label-secondary">{{ $item->items->count() }} jenis uji</span><br>
                                    <small class="text-muted">{{ $item->items->sum('jumlah_sampel') }} sampel</small>
                                </td>
                                <td class="text-end">
                                    @if ($item->skrd)
                                        Rp {{ number_format($item->skrd->total_rupiah, 0, ',', '.') }}<br>
                                        <small class="text-muted">{{ $item->skrd->nomor_skrd }}</small>
                                    @else
                                        <span class="text-muted">belum ada</span>
                                    @endif
                                </td>
                                <td>
                                    @include('backend.menu.lab.partials._status_badge', ['status' => $item->status])
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('permohonan-uji.show', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @if (in_array($item->status, ['Diajukan', 'Disurvey']))
                                        <a href="{{ route('permohonan-uji.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted">Belum ada permohonan</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $models->links() }}</div>
            </div>
        </div>
    </div>
@endsection
