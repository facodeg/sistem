@extends('template.landing_layouts')

@section('content')
@php
    $isSewa = $layanan === 'A';
    $skrd = $permohonan->skrd;
    $kontak = preg_replace('/\D/', '', $permohonan->pemohon_kontak ?? '');
    $last4 = substr($kontak, -4);

    // Timeline step
    $steps = [
        'Diajukan' => ['icon' => 'bi-file-earmark-plus', 'label' => 'Permohonan Diajukan'],
        'Disurvey' => ['icon' => 'bi-search', 'label' => 'Survey & Verifikasi Teknis'],
        'SKRD_Terbit' => ['icon' => 'bi-receipt', 'label' => 'SKRD Terbit'],
        'Diverifikasi' => ['icon' => 'bi-patch-check', 'label' => 'Verifikasi Kepala UPT & PPK-SKPD'],
        'Disetujui_PA' => ['icon' => 'bi-award', 'label' => 'Disetujui PA'],
        'Dibayar' => ['icon' => 'bi-wallet2', 'label' => 'Pembayaran Diterima'],
    ];
    if ($isSewa) {
        $steps['Selesai'] = ['icon' => 'bi-truck', 'label' => 'Serah Terima Selesai'];
    } else {
        $steps['Pengujian'] = ['icon' => 'bi-beaker', 'label' => 'Pengujian di Laboratorium'];
        $steps['Selesai'] = ['icon' => 'bi-file-check', 'label' => 'Sertifikat Uji Diterbitkan'];
    }
    $statusOrder = array_keys($steps);
    $currentIdx = array_search($permohonan->status, $statusOrder);
    if ($currentIdx === false) $currentIdx = 0;
    $isTolak = in_array($permohonan->status, ['Ditolak', 'Dibatalkan']);
@endphp

<style>
    .status-hero {
        padding: 40px 0 30px;
        background: linear-gradient(135deg, #d9f3e6 0%, #effbf4 55%, #ffffff 100%);
    }
    .status-card {
        border: 0;
        border-radius: 20px;
        box-shadow: 0 14px 40px rgba(6, 75, 56, .10);
        overflow: hidden;
        margin-bottom: 24px;
    }
    .status-card .card-header {
        background: linear-gradient(135deg, #086042, #0c7a52);
        color: #fff; border: 0; padding: 20px 26px;
    }
    .status-card .card-body { padding: 26px; }

    .status-badge {
        display: inline-block; padding: 6px 14px; border-radius: 100px;
        font-size: 13px; font-weight: 600;
    }
    .badge-selesai { background: #dff7e9; color: #28c76f; }
    .badge-proses { background: #fff1de; color: #d97706; }
    .badge-tolak { background: #fce4e4; color: #c53030; }
    .badge-info { background: #dff1ff; color: #2563eb; }

    .step {
        display: flex; gap: 14px;
        padding: 14px 0;
        border-bottom: 1px dashed #e4ece8;
    }
    .step:last-child { border-bottom: 0; }
    .step-ico {
        width: 44px; height: 44px; flex-shrink: 0;
        border-radius: 50%;
        display: grid; place-items: center;
        font-size: 20px;
        background: #f0f0f2; color: #a5a3ae;
    }
    .step.done .step-ico { background: #dff7e9; color: #28c76f; }
    .step.current .step-ico { background: #fff1de; color: #d97706; animation: pulse 1.5s infinite; }
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(217, 119, 6, .4); }
        50% { box-shadow: 0 0 0 8px rgba(217, 119, 6, 0); }
    }
    .step-body h6 { margin: 0; font-weight: 600; color: #10231f; font-size: 15px; }
    .step-body small { color: #697b76; }

    .info-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed #e4ece8; }
    .info-row:last-child { border: 0; }
    .info-row .lbl { color: #697b76; font-size: 13px; }
    .info-row .val { font-weight: 600; color: #10231f; text-align: right; }

    .doc-btn {
        display: flex; align-items: center; gap: 12px;
        padding: 14px 18px;
        background: #effbf4; border: 1px solid #d9f3e6;
        border-radius: 12px; color: #086042;
        transition: all .15s ease;
    }
    .doc-btn:hover {
        background: #d9f3e6; color: #064b38; transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(6,75,56,.15);
    }
    .doc-btn .ico { font-size: 24px; }
    .doc-btn .ttl { font-weight: 600; }
    .doc-btn small { color: #697b76; }
</style>

<section class="status-hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="text-center mb-3">
                    <h3 class="fw-bold" style="color:#042f25;">Status Permohonan</h3>
                    <span class="status-badge {{ $isTolak ? 'badge-tolak' : ($permohonan->status === 'Selesai' ? 'badge-selesai' : 'badge-proses') }}">
                        {{ str_replace('_', ' ', $permohonan->status) }}
                    </span>
                </div>

                <div class="row g-3">
                    {{-- Kolom kiri: info permohonan --}}
                    <div class="col-lg-5">
                        <div class="card status-card">
                            <div class="card-header">
                                <h5 class="m-0"><i class="bi bi-person-badge"></i> Data Permohonan</h5>
                            </div>
                            <div class="card-body">
                                <div class="info-row">
                                    <span class="lbl">Nomor Registrasi</span>
                                    <span class="val"><code>{{ $permohonan->nomor_registrasi }}</code></span>
                                </div>
                                <div class="info-row">
                                    <span class="lbl">Jenis Layanan</span>
                                    <span class="val">
                                        @if ($isSewa)
                                            <span class="badge-info status-badge">A · Sewa Alat Berat</span>
                                        @else
                                            <span class="badge-info status-badge">B · Pengujian Material</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="info-row">
                                    <span class="lbl">Pemohon</span>
                                    <span class="val">{{ $permohonan->pemohon_nama }}</span>
                                </div>
                                <div class="info-row">
                                    <span class="lbl">Tanggal Pengajuan</span>
                                    <span class="val">{{ $permohonan->tanggal_pengajuan?->translatedFormat('d F Y') }}</span>
                                </div>
                                @if ($isSewa)
                                    <div class="info-row">
                                        <span class="lbl">Alat</span>
                                        <span class="val">{{ $permohonan->alat->nama ?? '-' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="lbl">Lokasi Pemakaian</span>
                                        <span class="val">{{ $permohonan->lokasi_pakai }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="lbl">Periode Sewa</span>
                                        <span class="val">{{ $permohonan->tanggal_mulai?->format('d-m-Y') }} s/d {{ $permohonan->tanggal_selesai?->format('d-m-Y') }}</span>
                                    </div>
                                @else
                                    <div class="info-row">
                                        <span class="lbl">Proyek</span>
                                        <span class="val">{{ $permohonan->nama_proyek ?? '-' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="lbl">Jumlah Jenis Uji</span>
                                        <span class="val">{{ $permohonan->items->count() }} ({{ $permohonan->items->sum('jumlah_sampel') }} sampel)</span>
                                    </div>
                                @endif

                                @if ($skrd)
                                    <div class="info-row">
                                        <span class="lbl">Nomor SKRD</span>
                                        <span class="val"><code>{{ $skrd->nomor_skrd }}</code></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="lbl">Total SKRD</span>
                                        <span class="val" style="color:#086042;">Rp {{ number_format($skrd->total_rupiah, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="lbl">Jatuh Tempo</span>
                                        <span class="val">{{ $skrd->tanggal_jatuh_tempo?->translatedFormat('d F Y') }}</span>
                                    </div>
                                @endif

                                @if ($permohonan->catatan_penolakan)
                                    <div class="alert alert-danger mt-3 mb-0 small">
                                        <strong>Alasan Penolakan:</strong><br>{{ $permohonan->catatan_penolakan }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Dokumen yang bisa diunduh --}}
                        <div class="card status-card">
                            <div class="card-header">
                                <h5 class="m-0"><i class="bi bi-file-earmark-pdf"></i> Dokumen</h5>
                            </div>
                            <div class="card-body">
                                @if ($skrd)
                                    <a href="{{ route('portal.pemohon.unduh-skrd', $permohonan->nomor_registrasi) }}?v={{ $last4 }}" target="_blank" class="doc-btn mb-2">
                                        <i class="bi bi-receipt ico"></i>
                                        <div class="flex-grow-1">
                                            <div class="ttl">Unduh SKRD</div>
                                            <small>{{ $skrd->nomor_skrd }}</small>
                                        </div>
                                        <i class="bi bi-download"></i>
                                    </a>
                                @endif

                                @foreach ($skrd->pembayaran ?? [] as $bay)
                                    @if ($bay->tbp)
                                        <a href="{{ route('portal.pemohon.unduh-tbp', [$permohonan->nomor_registrasi, $bay->tbp->id]) }}?v={{ $last4 }}" target="_blank" class="doc-btn mb-2">
                                            <i class="bi bi-patch-check ico"></i>
                                            <div class="flex-grow-1">
                                                <div class="ttl">TBP · Tanda Bukti Pembayaran</div>
                                                <small>{{ $bay->tbp->nomor_tbp }}</small>
                                            </div>
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endif
                                @endforeach

                                @if (!$isSewa && $permohonan->sertifikat && $permohonan->sertifikat->isNotEmpty())
                                    @foreach ($permohonan->sertifikat as $sert)
                                        <a href="{{ route('portal.pemohon.unduh-sertifikat', [$permohonan->nomor_registrasi, $sert->id]) }}?v={{ $last4 }}" target="_blank" class="doc-btn mb-2">
                                            <i class="bi bi-award ico"></i>
                                            <div class="flex-grow-1">
                                                <div class="ttl">Sertifikat Uji</div>
                                                <small>{{ $sert->nomor_sertifikat }}</small>
                                            </div>
                                            <i class="bi bi-download"></i>
                                        </a>
                                    @endforeach
                                @endif

                                @if (!$skrd)
                                    <div class="text-muted text-center py-3">Dokumen akan tersedia setelah SKRD diterbitkan.</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan: timeline --}}
                    <div class="col-lg-7">
                        <div class="card status-card">
                            <div class="card-header">
                                <h5 class="m-0"><i class="bi bi-list-check"></i> Progress Permohonan</h5>
                            </div>
                            <div class="card-body">
                                @if ($isTolak)
                                    <div class="alert alert-danger">
                                        <strong>Permohonan {{ strtolower(str_replace('_', ' ', $permohonan->status)) }}.</strong><br>
                                        Silakan hubungi petugas UPT untuk informasi lanjutan.
                                    </div>
                                @else
                                    @foreach ($steps as $stKey => $st)
                                        @php
                                            $idx = array_search($stKey, $statusOrder);
                                            $state = $idx < $currentIdx ? 'done' : ($idx === $currentIdx ? 'current' : '');
                                        @endphp
                                        <div class="step {{ $state }}">
                                            <div class="step-ico"><i class="bi {{ $st['icon'] }}"></i></div>
                                            <div class="step-body flex-grow-1">
                                                <h6>{{ $st['label'] }}</h6>
                                                <small>
                                                    @if ($idx < $currentIdx)
                                                        ✓ Sudah dilalui
                                                    @elseif ($idx === $currentIdx)
                                                        Sedang berlangsung
                                                    @else
                                                        Belum diproses
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>

                        @if ($skrd && $skrd->rincian_json)
                            <div class="card status-card">
                                <div class="card-header">
                                    <h5 class="m-0"><i class="bi bi-calculator"></i> Rincian Tarif</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Komponen</th>
                                                    <th class="text-end">Qty</th>
                                                    <th class="text-end">Tarif</th>
                                                    <th class="text-end">Subtotal</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($skrd->rincian_json as $row)
                                                    <tr>
                                                        <td>{{ $row['nama'] ?? '-' }}</td>
                                                        <td class="text-end">{{ $row['kuantitas'] ?? 0 }}</td>
                                                        <td class="text-end">Rp {{ number_format($row['tarif_satuan'] ?? 0, 0, ',', '.') }}</td>
                                                        <td class="text-end">Rp {{ number_format($row['subtotal'] ?? 0, 0, ',', '.') }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                                    <th colspan="3" class="text-end">TOTAL</th>
                                                    <th class="text-end" style="color:#086042;">Rp {{ number_format($skrd->total_rupiah, 0, ',', '.') }}</th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="text-center mt-4 mb-5">
                    <a href="{{ route('portal.pemohon.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Cek Permohonan Lain
                    </a>
                    <a href="{{ route('beranda') }}" class="btn btn-outline-secondary ms-1">Beranda</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
