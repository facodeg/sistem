@extends('template.app_layouts')

@section('content')
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="m-0">REKAP PAD — Retribusi Daerah</h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="small">Periode dari</label>
                        <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <label class="small">sampai</label>
                        <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-sm">Tampilkan</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Ringkasan -->
        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Total PAD Periode</small>
                        <h4 class="m-0 text-success">Rp {{ number_format($totalPAD, 0, ',', '.') }}</h4>
                        <small class="text-muted">{{ $jumlahTransaksi }} transaksi valid</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Sewa Alat Berat (A)</small>
                        <h4 class="m-0 text-primary">Rp {{ number_format($totalSewa, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Pengujian Material (B)</small>
                        <h4 class="m-0 text-info">Rp {{ number_format($totalUji, 0, ',', '.') }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <small class="text-muted">Proporsi</small>
                        <div class="progress mt-2" style="height:24px;">
                            @php
                                $pctSewa = $totalPAD > 0 ? round($totalSewa * 100 / $totalPAD, 1) : 0;
                                $pctUji = $totalPAD > 0 ? round($totalUji * 100 / $totalPAD, 1) : 0;
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ $pctSewa }}%">{{ $pctSewa }}% A</div>
                            <div class="progress-bar bg-info" style="width: {{ $pctUji }}%">{{ $pctUji }}% B</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Rekap per Unit / UPT</strong></div>
                    <div class="card-body card-datatable table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Unit / UPT</th>
                                    <th class="text-end">Sewa (A)</th>
                                    <th class="text-end">Lab (B)</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($perUnit as $row)
                                    <tr>
                                        <td>{{ $row['unit'] }}</td>
                                        <td class="text-end">Rp {{ number_format($row['sewa'], 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($row['uji'], 0, ',', '.') }}</td>
                                        <td class="text-end"><strong>Rp {{ number_format($row['total'], 0, ',', '.') }}</strong></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header"><strong>Rekap per Bulan</strong></div>
                    <div class="card-body card-datatable table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Bulan</th>
                                    <th class="text-end">Sewa (A)</th>
                                    <th class="text-end">Lab (B)</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($perBulan as $row)
                                    <tr>
                                        <td>{{ $row['bulan'] }}</td>
                                        <td class="text-end">Rp {{ number_format($row['sewa'], 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($row['uji'], 0, ',', '.') }}</td>
                                        <td class="text-end"><strong>Rp {{ number_format($row['total'], 0, ',', '.') }}</strong></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted">Belum ada data</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header"><strong>Detail Transaksi Valid</strong></div>
            <div class="card-body card-datatable table-responsive">
                <table class="table table-sm table-hover" id="tbl-trx">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Layanan</th>
                            <th>Nomor SKRD</th>
                            <th>Pemohon</th>
                            <th>Unit</th>
                            <th>Kanal</th>
                            <th class="text-end">Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksi as $t)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($t['tanggal'])->format('d-m-Y H:i') }}</td>
                                <td>
                                    @if ($t['layanan'] === 'Sewa Alat Berat')
                                        <span class="badge bg-label-primary">A · Sewa</span>
                                    @else
                                        <span class="badge bg-label-info">B · Lab</span>
                                    @endif
                                </td>
                                <td><code>{{ $t['nomor_skrd'] }}</code></td>
                                <td>{{ $t['pemohon'] }}</td>
                                <td>{{ $t['unit'] }}</td>
                                <td>{{ $t['kanal'] }}</td>
                                <td class="text-end">Rp {{ number_format($t['jumlah'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada transaksi valid pada periode ini</td></tr>
                        @endforelse
                    </tbody>
                    @if ($transaksi->isNotEmpty())
                        <tfoot>
                            <tr>
                                <th colspan="6" class="text-end">TOTAL</th>
                                <th class="text-end">Rp {{ number_format($totalPAD, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function () {
            $('#tbl-trx').DataTable({ pageLength: 25, order: [[0, 'desc']] });
        });
    </script>
@endsection
