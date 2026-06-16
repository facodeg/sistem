@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <!-- Summary cards -->
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Jumlah SKRD</small>
                        <h4 class="m-0">{{ number_format($summary['count'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Nilai Total</small>
                        <h4 class="m-0">Rp {{ number_format($summary['total_rupiah'], 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Belum Dibayar</small>
                        <h4 class="m-0 text-warning">{{ $summary['count_terbit'] }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Sudah Dibayar</small>
                        <h4 class="m-0 text-success">{{ $summary['count_dibayar'] }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between border-bottom">
                <h5 class="m-0">DAFTAR SKRD — Verifikasi & Persetujuan</h5>
                <div class="btn-group">
                    <a href="?tab=semua" class="btn btn-sm {{ $tab === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">Semua</a>
                    <a href="?tab=sewa" class="btn btn-sm {{ $tab === 'sewa' ? 'btn-primary' : 'btn-outline-primary' }}">Sewa Alat</a>
                    <a href="?tab=uji" class="btn btn-sm {{ $tab === 'uji' ? 'btn-primary' : 'btn-outline-primary' }}">Lab Sipil</a>
                </div>
            </div>
            <div class="card-body border-bottom">
                <form method="GET" class="row g-2">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="col-md-3">
                        <label class="small">Status SKRD</label>
                        <select name="status" class="form-control form-control-sm select2">
                            <option value="">Semua Status</option>
                            @foreach (['terbit','dibayar','kedaluwarsa','dibatalkan_verifikasi','revisi'] as $s)
                                <option value="{{ $s }}" @selected($statusFilter === $s)>{{ str_replace('_', ' ', $s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="small">Terbit dari</label>
                        <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="small">sampai</label>
                        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-sm btn-outline-primary w-100">Filter</button>
                    </div>
                </form>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Layanan</th>
                            <th>Nomor SKRD</th>
                            <th>Terbit</th>
                            <th>Jatuh Tempo</th>
                            <th>Permohonan</th>
                            <th>Pemohon</th>
                            <th>Unit</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th>Progress Verifikasi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($items as $it)
                            @php
                                $upt = collect($it['verifikasi'])->firstWhere('peran', 'kepala_upt');
                                $ppk = collect($it['verifikasi'])->firstWhere('peran', 'ppk_skpd');
                                $pa  = collect($it['verifikasi'])->firstWhere('peran', 'pa');
                                $routeType = $it['layanan_kode'] === 'A' ? 'sewa' : 'uji';
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($it['layanan_kode'] === 'A')
                                        <span class="badge bg-label-primary">A · Sewa</span>
                                    @else
                                        <span class="badge bg-label-info">B · Lab</span>
                                    @endif
                                </td>
                                <td><code>{{ $it['nomor_skrd'] }}</code></td>
                                <td>{{ $it['tanggal_terbit']?->format('d-m-Y') }}</td>
                                <td>{{ $it['tanggal_jatuh_tempo']?->format('d-m-Y') }}</td>
                                <td>{{ $it['permohonan_nomor'] }}</td>
                                <td>{{ $it['pemohon'] }}</td>
                                <td>{{ $it['unit'] }}</td>
                                <td class="text-end">Rp {{ number_format($it['total'], 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $cls = match ($it['status_skrd']) {
                                            'terbit' => 'bg-label-primary',
                                            'dibayar' => 'bg-label-success',
                                            'kedaluwarsa' => 'bg-label-danger',
                                            'revisi' => 'bg-label-warning',
                                            default => 'bg-label-secondary',
                                        };
                                    @endphp
                                    <span class="badge {{ $cls }}">{{ str_replace('_', ' ', $it['status_skrd']) }}</span>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <span class="badge {{ $upt && $upt->keputusan === 'disetujui' ? 'bg-label-success' : ($upt ? 'bg-label-danger' : 'bg-label-secondary') }}" title="Kepala UPT">UPT</span>
                                        <span class="badge {{ $ppk && $ppk->keputusan === 'disetujui' ? 'bg-label-success' : ($ppk ? 'bg-label-danger' : 'bg-label-secondary') }}" title="PPK-SKPD">PPK</span>
                                        <span class="badge {{ $pa && $pa->keputusan === 'disetujui' ? 'bg-label-success' : ($pa ? 'bg-label-danger' : 'bg-label-secondary') }}" title="PA">PA</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi-skrd.show', [$routeType, $it['id']]) }}" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">Belum ada SKRD pada filter ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
