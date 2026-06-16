@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="m-0">{{ $title }}</h5>
                <button onclick="window.print()" class="btn btn-outline-primary btn-sm">
                    <i class="bx bx-printer"></i> Cetak
                </button>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="small">Tanggal</label>
                        <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary btn-sm">Tampilkan</button>
                    </div>
                    <div class="col-md-2">
                        <a href="?tanggal={{ \Carbon\Carbon::parse($tanggal)->subDay()->toDateString() }}" class="btn btn-outline-secondary btn-sm">← Hari Sebelumnya</a>
                    </div>
                    <div class="col-md-2">
                        <a href="?tanggal={{ \Carbon\Carbon::parse($tanggal)->addDay()->toDateString() }}" class="btn btn-outline-secondary btn-sm">Hari Berikutnya →</a>
                    </div>
                    <div class="col-md-3">
                        <a href="?tanggal={{ now()->toDateString() }}" class="btn btn-outline-success btn-sm">Hari Ini</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Transaksi Valid Hari Ini</small>
                    <h4 class="m-0">{{ $rows->count() }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Sewa Alat Berat</small>
                    <h4 class="m-0 text-primary">Rp {{ number_format($totalSewa, 0, ',', '.') }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Pengujian Material</small>
                    <h4 class="m-0 text-info">Rp {{ number_format($totalUji, 0, ',', '.') }}</h4>
                </div></div>
            </div>
            <div class="col-md-3">
                <div class="card"><div class="card-body">
                    <small class="text-muted">Total Penerimaan</small>
                    <h4 class="m-0 text-success">Rp {{ number_format($totalAll, 0, ',', '.') }}</h4>
                </div></div>
            </div>
        </div>

        @if ($perKanal->isNotEmpty())
            <div class="card mb-3">
                <div class="card-header"><strong>Rincian per Kanal</strong></div>
                <div class="card-body card-datatable table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Kanal</th>
                                <th class="text-center">Jumlah Transaksi</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($perKanal as $k)
                                <tr>
                                    <td>{{ strtoupper(str_replace('_', ' ', $k['kanal'])) }}</td>
                                    <td class="text-center">{{ $k['count'] }}</td>
                                    <td class="text-end">Rp {{ number_format($k['total'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="card">
            <div class="card-header">
                <strong>Detail Transaksi — {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</strong>
            </div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Layanan</th>
                            <th>SKRD</th>
                            <th>TBP</th>
                            <th>Pemohon</th>
                            <th>Unit</th>
                            <th>Kanal</th>
                            <th>Referensi</th>
                            <th class="text-end">Jumlah</th>
                            <th>Pencatat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rows as $r)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($r['waktu'])->format('H:i') }}</td>
                                <td>
                                    @if (str_contains($r['layanan'], 'Sewa'))
                                        <span class="badge bg-label-primary">A</span>
                                    @else
                                        <span class="badge bg-label-info">B</span>
                                    @endif
                                </td>
                                <td><code>{{ $r['nomor_skrd'] }}</code></td>
                                <td><code>{{ $r['nomor_tbp'] }}</code></td>
                                <td>{{ $r['pemohon'] }}</td>
                                <td>{{ $r['unit'] }}</td>
                                <td>{{ $r['kanal'] }}</td>
                                <td><small>{{ $r['referensi'] }}</small></td>
                                <td class="text-end">Rp {{ number_format($r['jumlah'], 0, ',', '.') }}</td>
                                <td>{{ $r['pencatat'] }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="10" class="text-center text-muted">Tidak ada transaksi valid pada tanggal ini</td></tr>
                        @endforelse
                    </tbody>
                    @if ($rows->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="8" class="text-end">TOTAL</th>
                                <th class="text-end">Rp {{ number_format($totalAll, 0, ',', '.') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
            <div class="card-footer text-end small text-muted">
                Dicetak oleh: <strong>{{ auth()->user()->nama ?? '-' }}</strong> pada {{ now()->translatedFormat('l, d F Y H:i') }}
            </div>
        </div>
    </div>
@endsection
