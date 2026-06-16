@extends('template.app_layouts')
@inject('carbon', 'Carbon\Carbon')

@section('content')
<style>
    .kpi-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 4px 18px rgba(67, 89, 113, 0.08);
        transition: transform .15s ease, box-shadow .2s ease;
        overflow: hidden;
        position: relative;
    }
    .kpi-card:hover { transform: translateY(-3px); box-shadow: 0 10px 28px rgba(67,89,113,.12); }
    .kpi-card .card-body { padding: 1.25rem 1.35rem; }
    .kpi-ico {
        width: 44px; height: 44px;
        border-radius: 12px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 22px;
    }
    .kpi-trend {
        font-size: 12px; font-weight: 600;
        padding: 3px 10px; border-radius: 100px;
        display: inline-flex; align-items: center; gap: 4px;
    }
    .kpi-trend.up   { background: rgba(40,199,111,.12); color: #28c76f; }
    .kpi-trend.down { background: rgba(234,84,85,.12);  color: #ea5455; }
    .kpi-trend.flat { background: rgba(165,163,174,.15); color: #6c757d; }
    .kpi-card .kpi-num {
        font-size: 1.8rem; font-weight: 700; color: #5d596c;
        line-height: 1.1; margin-top: .5rem;
    }
    .kpi-card .kpi-label { color: #a5a3ae; font-size: 13px; font-weight: 500; margin-bottom: .25rem; }

    .kpi-card.primary-strip::before,
    .kpi-card.success-strip::before,
    .kpi-card.warning-strip::before,
    .kpi-card.info-strip::before {
        content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 4px;
    }
    .kpi-card.primary-strip::before { background: #696cff; }
    .kpi-card.success-strip::before { background: #28c76f; }
    .kpi-card.warning-strip::before { background: #ff9f43; }
    .kpi-card.info-strip::before    { background: #00cfe8; }

    .welcome-banner {
        background: linear-gradient(120deg, #696cff 0%, #5f61e6 55%, #8789ff 100%);
        border: 0; color: #fff; border-radius: 16px;
        box-shadow: 0 10px 30px rgba(105,108,255,.25);
    }
    .welcome-banner .card-title { color: #fff; }
    .welcome-banner .text-muted-light { color: rgba(255,255,255,.85) !important; }
    .welcome-banner .btn-light-soft {
        background: rgba(255,255,255,.18); color: #fff; border: 0;
        font-weight: 500; padding: 7px 16px; border-radius: 8px;
    }
    .welcome-banner .btn-light-soft:hover { background: rgba(255,255,255,.28); color: #fff; }
    .welcome-banner .btn-light {
        background: #fff; color: #5f61e6;
        font-weight: 600; padding: 7px 16px; border-radius: 8px;
    }

    .activity-item { display: flex; gap: 12px; padding: 12px 0; border-bottom: 1px dashed #e7e7e9; }
    .activity-item:last-child { border-bottom: 0; }
    .activity-ico {
        flex: 0 0 38px; width: 38px; height: 38px;
        border-radius: 10px; display: grid; place-items: center;
        font-size: 18px;
    }
    .activity-title { font-weight: 600; color: #5d596c; font-size: 14px; margin: 0; }
    .activity-meta  { color: #a5a3ae; font-size: 12px; margin-top: 2px; }
    .activity-amount { font-weight: 700; color: #5d596c; font-size: 14px; }

    .quick-action {
        display: flex; align-items: center; gap: 12px;
        padding: 14px; border-radius: 12px;
        background: #f7f7fa; border: 1px solid transparent;
        transition: all .15s ease;
        text-decoration: none; color: inherit;
    }
    .quick-action:hover {
        background: #fff; border-color: #e7e7e9;
        box-shadow: 0 6px 18px rgba(67,89,113,.08);
        transform: translateY(-2px);
    }
    .quick-action .qa-ico {
        width: 40px; height: 40px; border-radius: 10px;
        display: grid; place-items: center; font-size: 20px; flex-shrink: 0;
    }
    .quick-action h6 { font-size: 14px; font-weight: 600; color: #5d596c; margin: 0; }
    .quick-action small { color: #a5a3ae; font-size: 12px; }

    .bg-label-violet { background: #eae8fd; color: #696cff; }
    .bg-label-green  { background: #dff7e9; color: #28c76f; }
    .bg-label-amber  { background: #fff1de; color: #ff9f43; }
    .bg-label-sky    { background: #d7f5fa; color: #00cfe8; }
    .bg-label-rose   { background: #fce4e4; color: #ea5455; }

    .svc-rank-item {
        display: flex; align-items: center; gap: 12px;
        padding: 12px 0; border-bottom: 1px dashed #e7e7e9;
    }
    .svc-rank-item:last-child { border-bottom: 0; }
    .svc-rank-item .rnk {
        width: 30px; height: 30px; border-radius: 8px;
        background: #f0f0f2; color: #5d596c; font-weight: 700;
        display: grid; place-items: center; font-size: 13px;
    }
    .svc-rank-item.top .rnk { background: #fff1de; color: #ff9f43; }
    .svc-progress { height: 6px; border-radius: 99px; background: #f0f0f2; overflow: hidden; margin-top: 4px; }
    .svc-progress span { display: block; height: 100%; border-radius: 99px; background: linear-gradient(90deg,#696cff,#8789ff); }
</style>

@php
    $kpi = $retribusi['kpi'] ?? [];
    $trendP = $kpi['trend_permohonan'] ?? ['pct' => 0, 'up' => true];
    $trendPad = $kpi['trend_pad'] ?? ['pct' => 0, 'up' => true];
    $komposisi = $retribusi['komposisi'] ?? ['sewa' => 0, 'uji' => 0, 'total' => 0];
    $pipeline = $retribusi['pipeline'] ?? ['labels' => [], 'data' => []];
    $chartPad = $retribusi['chart_pad'] ?? ['labels' => [], 'sewa' => [], 'uji' => []];
    $layananTop = $retribusi['layanan_terpopuler'] ?? collect();
    $maxPopular = $layananTop->max('count') ?: 1;
    $activity = $retribusi['activity'] ?? collect();
@endphp

{{-- ====== WELCOME BANNER ====== --}}
<div class="row">
    <div class="col-12 mb-4">
        <div class="card welcome-banner">
            <div class="d-flex align-items-center row">
                <div class="col-sm-8">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Selamat Datang, {{ $users->nama }}! 👋</h5>
                        <p class="text-muted-light mb-3">
                            Anda masuk sebagai
                            <span class="fw-semibold">{{ $users->role->name ?? '-' }}</span>
                            pada unit
                            <span class="fw-semibold">{{ $users->units->name ?? '-' }}</span>.
                            Kelola permohonan, SKRD, dan penerimaan retribusi PUPR Kabupaten Bogor dari satu dashboard.
                        </p>
                        <a href="{{ route('dashboard.profil') }}" class="btn btn-light btn-sm">
                            <i class="bx bx-user me-1"></i> Lihat Profil
                        </a>
                        <a href="{{ route('permohonan-sewa.create') }}" class="btn btn-light-soft btn-sm ms-1">
                            <i class="bx bx-file-plus me-1"></i> Ajukan Permohonan
                        </a>
                    </div>
                </div>
                <div class="col-sm-4 text-center text-sm-right">
                    <div class="card-body pb-0 px-0 px-md-4">
                        <img src="{{ asset('backend/assets/img/illustrations/man-with-laptop-light.png') }}"
                             height="150" alt="Welcome">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== KPI CARDS ====== --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card primary-strip">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-ico bg-label-violet"><i class="bx bx-file-plus"></i></div>
                    <span class="kpi-trend {{ $trendP['up'] ? 'up' : 'down' }}">
                        <i class="bx bx-trending-{{ $trendP['up'] ? 'up' : 'down' }}"></i> {{ number_format($trendP['pct'], 1, ',', '.') }}%
                    </span>
                </div>
                <div class="kpi-label mt-3">Permohonan Aktif</div>
                <div class="kpi-num">{{ number_format($kpi['permohonan_aktif'] ?? 0, 0, ',', '.') }}</div>
                <small class="text-muted">Layanan A &amp; B bulan ini</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card success-strip">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-ico bg-label-green"><i class="bx bx-receipt"></i></div>
                    <span class="kpi-trend flat"><i class="bx bx-stats"></i> aktif</span>
                </div>
                <div class="kpi-label mt-3">SKRD Terbit</div>
                <div class="kpi-num">{{ number_format($kpi['skrd_terbit'] ?? 0, 0, ',', '.') }}</div>
                <small class="text-muted">Menunggu verifikasi / bayar</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card warning-strip">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-ico bg-label-amber"><i class="bx bx-wallet"></i></div>
                    <span class="kpi-trend {{ $trendPad['up'] ? 'up' : 'down' }}">
                        <i class="bx bx-trending-{{ $trendPad['up'] ? 'up' : 'down' }}"></i> {{ number_format($trendPad['pct'], 1, ',', '.') }}%
                    </span>
                </div>
                <div class="kpi-label mt-3">PAD Bulan Ini</div>
                <div class="kpi-num">Rp {{ number_format($kpi['pad_bulan_ini'] ?? 0, 0, ',', '.') }}</div>
                <small class="text-muted">Penerimaan retribusi</small>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card kpi-card info-strip">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="kpi-ico bg-label-sky"><i class="bx bx-time"></i></div>
                    <span class="kpi-trend flat"><i class="bx bx-loader"></i> pending</span>
                </div>
                <div class="kpi-label mt-3">Menunggu Persetujuan</div>
                <div class="kpi-num">{{ number_format($kpi['menunggu_persetujuan'] ?? 0, 0, ',', '.') }}</div>
                <small class="text-muted">Kepala UPT, PPK-SKPD, PA</small>
            </div>
        </div>
    </div>
</div>

{{-- ====== CHARTS ROW ====== --}}
<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header d-flex justify-content-between align-items-center pb-0 border-0">
                <div>
                    <h5 class="card-title mb-0">Penerimaan PAD per Bulan</h5>
                    <small class="text-muted">Retribusi Sewa Alat Berat vs Pengujian Material (12 bulan terakhir)</small>
                </div>
                <a href="{{ route('transaksi-rekap.index') }}" class="btn btn-sm btn-outline-primary">Rekap PAD</a>
            </div>
            <div class="card-body">
                <div id="chartPAD"></div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card h-100" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header border-0 pb-0">
                <h5 class="card-title mb-0">Komposisi Layanan</h5>
                <small class="text-muted">Total permohonan 30 hari terakhir</small>
            </div>
            <div class="card-body">
                <div id="chartKomposisi"></div>
                <div class="d-flex justify-content-around mt-3">
                    <div class="text-center">
                        <div class="fw-semibold" style="color:#696cff;">● Alat Berat</div>
                        <div class="text-muted small">{{ $komposisi['sewa'] }} permohonan</div>
                    </div>
                    <div class="text-center">
                        <div class="fw-semibold" style="color:#ff9f43;">● Laboratorium</div>
                        <div class="text-muted small">{{ $komposisi['uji'] }} permohonan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ====== QUICK ACTIONS + ACTIVITY ====== --}}
<div class="row g-3 mb-4">
    <div class="col-xl-5">
        <div class="card h-100" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header border-0 pb-0">
                <h5 class="card-title mb-0">Aksi Cepat</h5>
                <small class="text-muted">Pintasan alur kerja retribusi</small>
            </div>
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-12">
                        <a class="quick-action" href="{{ route('permohonan-sewa.create') }}">
                            <div class="qa-ico bg-label-violet"><i class="bx bx-edit-alt"></i></div>
                            <div class="flex-grow-1">
                                <h6>Input Permohonan Baru</h6>
                                <small>Front Office: catat pengajuan dari pemohon</small>
                            </div>
                            <i class="bx bx-chevron-right text-muted"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <a class="quick-action" href="{{ route('transaksi-skrd.index') }}">
                            <div class="qa-ico bg-label-green"><i class="bx bx-check-shield"></i></div>
                            <div class="flex-grow-1">
                                <h6>Verifikasi SKRD</h6>
                                <small>Kepala UPT &amp; PPK-SKPD &amp; PA</small>
                            </div>
                            <i class="bx bx-chevron-right text-muted"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <a class="quick-action" href="{{ route('sewa-pembayaran.index') }}">
                            <div class="qa-ico bg-label-amber"><i class="bx bx-money"></i></div>
                            <div class="flex-grow-1">
                                <h6>Rekonsiliasi Pembayaran</h6>
                                <small>Bendahara Penerimaan</small>
                            </div>
                            <i class="bx bx-chevron-right text-muted"></i>
                        </a>
                    </div>
                    <div class="col-12">
                        <a class="quick-action" href="{{ route('transaksi-rekap.index') }}">
                            <div class="qa-ico bg-label-sky"><i class="bx bx-bar-chart-alt-2"></i></div>
                            <div class="flex-grow-1">
                                <h6>Rekap PAD</h6>
                                <small>Laporan harian, bulanan, tahunan</small>
                            </div>
                            <i class="bx bx-chevron-right text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-7">
        <div class="card h-100" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header border-0 pb-0 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">Aktivitas Terbaru</h5>
                    <small class="text-muted">Alur permohonan &amp; transaksi</small>
                </div>
                <a href="{{ route('permohonan-sewa.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @forelse ($activity as $a)
                    @php
                        $icoMap = [
                            'permohonan_sewa' => ['bg-label-violet', 'bx bx-file-plus'],
                            'permohonan_uji' => ['bg-label-sky', 'bx bx-test-tube'],
                            'pembayaran_sewa' => ['bg-label-green', 'bx bx-wallet'],
                            'pembayaran_uji' => ['bg-label-amber', 'bx bx-wallet'],
                        ];
                        $ico = $icoMap[$a['kind']] ?? ['bg-label-violet', 'bx bx-circle'];
                    @endphp
                    <div class="activity-item">
                        <div class="activity-ico {{ $ico[0] }}"><i class="{{ $ico[1] }}"></i></div>
                        <div class="flex-grow-1">
                            <p class="activity-title">
                                <a href="{{ $a['url'] ?? '#' }}" class="text-decoration-none text-dark">{{ $a['title'] }}</a>
                            </p>
                            <div class="activity-meta">
                                {{ $a['meta'] }}
                                @if (!empty($a['time']))
                                    · {{ \Carbon\Carbon::parse($a['time'])->diffForHumans() }}
                                @endif
                            </div>
                        </div>
                        <div class="activity-amount {{ isset($a['amount']) ? 'text-success' : 'text-muted' }}">
                            @if (isset($a['amount']))
                                Rp {{ number_format($a['amount'], 0, ',', '.') }}
                            @else
                                <span class="badge bg-label-secondary">{{ str_replace('_', ' ', $a['status']) }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center py-4">Belum ada aktivitas tercatat</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ====== LAYANAN TERLARIS + STATUS PIPELINE ====== --}}
<div class="row g-3 mb-4">
    <div class="col-xl-6">
        <div class="card h-100" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header border-0 pb-0">
                <h5 class="card-title mb-0">Layanan Terpopuler</h5>
                <small class="text-muted">Berdasarkan jumlah permohonan 30 hari terakhir</small>
            </div>
            <div class="card-body">
                @forelse ($layananTop as $i => $svc)
                    <div class="svc-rank-item {{ $i === 0 ? 'top' : '' }}">
                        <div class="rnk">{{ $i + 1 }}</div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between">
                                <span class="fw-semibold" style="color:#5d596c;">
                                    {{ $svc['nama'] }}
                                    <span class="badge bg-label-{{ $svc['jenis'] === 'A' ? 'primary' : 'info' }} ms-1">{{ $svc['jenis'] }}</span>
                                </span>
                                <span class="text-muted small">{{ $svc['count'] }} {{ $svc['satuan'] }}</span>
                            </div>
                            <div class="svc-progress"><span style="width:{{ round($svc['count'] * 100 / $maxPopular) }}%"></span></div>
                        </div>
                    </div>
                @empty
                    <div class="text-muted text-center py-4">Belum ada permohonan pada 30 hari terakhir</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card h-100" style="border:0;border-radius:14px;box-shadow:0 4px 18px rgba(67,89,113,.08);">
            <div class="card-header border-0 pb-0">
                <h5 class="card-title mb-0">Pipeline Status Permohonan</h5>
                <small class="text-muted">Sebaran status end-to-end</small>
            </div>
            <div class="card-body">
                <div id="chartPipeline"></div>
            </div>
        </div>
    </div>
</div>

{{-- ====== CHARTS SCRIPT ====== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof ApexCharts === 'undefined') return;

    // Konversi rupiah ke juta untuk tampilan y-axis
    const toJuta = v => (v / 1_000_000).toFixed(1);

    // ==== Penerimaan PAD per Bulan ====
    const padSewa = @json($chartPad['sewa'] ?? []);
    const padUji = @json($chartPad['uji'] ?? []);
    const padLabels = @json($chartPad['labels'] ?? []);

    var padOptions = {
        series: [
            { name: 'Sewa Alat Berat', data: padSewa.map(v => Number(toJuta(v))) },
            { name: 'Laboratorium',    data: padUji.map(v => Number(toJuta(v))) }
        ],
        chart: { type: 'area', height: 320, toolbar: { show: false }, fontFamily: 'Public Sans, sans-serif' },
        colors: ['#696cff', '#ff9f43'],
        dataLabels: { enabled: false },
        stroke: { curve: 'smooth', width: 2 },
        fill: {
            type: 'gradient',
            gradient: { shadeIntensity: 1, opacityFrom: .4, opacityTo: .05, stops: [0, 100] }
        },
        grid: { borderColor: '#eff0f1', strokeDashArray: 6 },
        xaxis: {
            categories: padLabels,
            labels: { style: { colors: '#a5a3ae' } },
            axisBorder: { show: false }, axisTicks: { show: false }
        },
        yaxis: {
            labels: {
                style: { colors: '#a5a3ae' },
                formatter: function(v){ return 'Rp ' + v + ' jt'; }
            }
        },
        legend: { position: 'top', horizontalAlign: 'right', labels: { colors: '#a5a3ae' } },
        tooltip: { y: { formatter: function(v){ return 'Rp ' + Number(v).toLocaleString('id-ID') + ' juta'; } } }
    };
    new ApexCharts(document.querySelector("#chartPAD"), padOptions).render();

    // ==== Komposisi Layanan (donut) ====
    const kSewa = {{ (int) $komposisi['sewa'] }};
    const kUji = {{ (int) $komposisi['uji'] }};
    const kTotal = kSewa + kUji;

    var kompSeries, kompLabels;
    if (kTotal === 0) {
        kompSeries = [1];
        kompLabels = ['Belum ada data'];
    } else {
        kompSeries = [kSewa, kUji];
        kompLabels = ['Sewa Alat Berat', 'Laboratorium'];
    }

    var kompOptions = {
        series: kompSeries,
        chart: { type: 'donut', height: 280, fontFamily: 'Public Sans, sans-serif' },
        labels: kompLabels,
        colors: kTotal === 0 ? ['#e7e7e9'] : ['#696cff', '#ff9f43'],
        stroke: { width: 0 },
        dataLabels: { enabled: true, formatter: function(v){ return Math.round(v) + '%'; } },
        legend: { show: false },
        plotOptions: {
            pie: {
                donut: {
                    size: '70%',
                    labels: {
                        show: true,
                        name: { fontSize: '13px', color: '#a5a3ae' },
                        value: {
                            fontSize: '22px', fontWeight: 700, color: '#5d596c',
                            formatter: function(v){ return v; }
                        },
                        total: {
                            show: true, label: 'Total', fontSize: '13px', color: '#a5a3ae',
                            formatter: function(){ return kTotal; }
                        }
                    }
                }
            }
        }
    };
    new ApexCharts(document.querySelector("#chartKomposisi"), kompOptions).render();

    // ==== Pipeline status (horizontal bar) ====
    const pipeLabels = @json($pipeline['labels'] ?? []);
    const pipeData = @json($pipeline['data'] ?? []);

    var pipelineOptions = {
        series: [{ name: 'Permohonan', data: pipeData }],
        chart: { type: 'bar', height: 320, toolbar: { show: false }, fontFamily: 'Public Sans, sans-serif' },
        plotOptions: {
            bar: { horizontal: true, borderRadius: 6, barHeight: '62%', distributed: true }
        },
        colors: ['#696cff','#a5a3ae','#ff9f43','#00cfe8','#28c76f','#7367f0','#5d596c','#ea5455'],
        dataLabels: { enabled: true, style: { colors: ['#fff'] } },
        grid: { borderColor: '#eff0f1', strokeDashArray: 6 },
        xaxis: {
            categories: pipeLabels.map(l => l.replace(/_/g, ' ')),
            labels: { style: { colors: '#a5a3ae' } },
            axisBorder: { show: false }, axisTicks: { show: false }
        },
        yaxis: { labels: { style: { colors: '#a5a3ae' } } },
        legend: { show: false },
        tooltip: { y: { formatter: function(v){ return v + ' permohonan'; } } }
    };
    new ApexCharts(document.querySelector("#chartPipeline"), pipelineOptions).render();
});
</script>
@endsection
