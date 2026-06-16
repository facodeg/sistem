@extends('template.app_layouts')

@section('content')
    @php
        $permohonan = $skrd->permohonan;
    @endphp
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex justify-content-between">
                <div>
                    <h5 class="m-0">SKRD <code>{{ $skrd->nomor_skrd }}</code>
                        <span class="badge bg-label-{{ $layanan === 'A' ? 'primary' : 'info' }} ms-2">{{ $layananLabel }}</span>
                    </h5>
                    <small class="text-muted">Terbit {{ $skrd->tanggal_terbit?->format('d-m-Y') }} • Jatuh tempo {{ $skrd->tanggal_jatuh_tempo?->format('d-m-Y') }}</small>
                </div>
                <span class="badge bg-label-primary text-uppercase align-self-center">{{ $skrd->status_skrd }}</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Pemohon</h6>
                        <table class="table table-sm table-borderless">
                            <tr><td width="140">Nama</td><td>: {{ $permohonan->pemohon_nama }}</td></tr>
                            <tr><td>Kontak</td><td>: {{ $permohonan->pemohon_kontak }}</td></tr>
                            <tr><td>Alamat</td><td>: {{ $permohonan->pemohon_alamat }}</td></tr>
                            <tr><td>Permohonan</td><td>: <code>{{ $permohonan->nomor_registrasi }}</code></td></tr>
                            <tr><td>Status Permohonan</td><td>: <span class="badge bg-label-secondary">{{ str_replace('_', ' ', $permohonan->status) }}</span></td></tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h6 class="text-uppercase small text-muted">Layanan</h6>
                        @if ($layanan === 'A')
                            <table class="table table-sm table-borderless">
                                <tr><td width="140">Alat</td><td>: {{ $permohonan->alat->nama ?? '-' }} ({{ $permohonan->alat->kode_alat ?? '' }})</td></tr>
                                <tr><td>Periode</td><td>: {{ $permohonan->tanggal_mulai?->format('d-m-Y') }} s/d {{ $permohonan->tanggal_selesai?->format('d-m-Y') }}</td></tr>
                                <tr><td>Lokasi</td><td>: {{ $permohonan->lokasi_pakai }}</td></tr>
                                <tr><td>Unit</td><td>: {{ $permohonan->unit->name ?? '-' }}</td></tr>
                            </table>
                        @else
                            <table class="table table-sm table-borderless">
                                <tr><td width="140">Proyek</td><td>: {{ $permohonan->nama_proyek ?? '-' }}</td></tr>
                                <tr><td>Lokasi</td><td>: {{ $permohonan->lokasi_proyek ?? '-' }}</td></tr>
                                <tr><td>Unit</td><td>: {{ $permohonan->unit->name ?? '-' }}</td></tr>
                                <tr><td>Jumlah Item</td><td>: {{ $permohonan->items->count() }} jenis uji</td></tr>
                            </table>
                        @endif
                    </div>
                </div>

                <h6 class="text-uppercase small text-muted mt-3">Rincian Tarif</h6>
                <table class="table table-sm table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>Komponen</th>
                            <th class="text-end">Kuantitas</th>
                            <th class="text-end">Tarif Satuan</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($skrd->rincian_json ?? [] as $row)
                            <tr>
                                <td>{{ $row['nama'] }}</td>
                                <td class="text-end">{{ $row['kuantitas'] }}</td>
                                <td class="text-end">Rp {{ number_format($row['tarif_satuan'], 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">TOTAL</th>
                            <th class="text-end">Rp {{ number_format($skrd->total_rupiah, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Kartu Verifikasi -->
        <div class="row g-3 mb-3">
            @php
                $panels = [
                    ['peran' => 'kepala_upt', 'label' => 'Kepala UPT', 'icon' => 'bx bx-user-check', 'verif' => $verifikasiKepalaUpt],
                    ['peran' => 'ppk_skpd', 'label' => 'PPK-SKPD', 'icon' => 'bx bx-shield-quarter', 'verif' => $verifikasiPpkSkpd],
                    ['peran' => 'pa', 'label' => 'PA (Pengguna Anggaran)', 'icon' => 'bx bx-crown', 'verif' => $verifikasiPa],
                ];
            @endphp
            @foreach ($panels as $p)
                @php $verif = $p['verif']; @endphp
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-header d-flex align-items-center justify-content-between">
                            <div>
                                <i class="{{ $p['icon'] }}"></i>
                                <strong class="ms-1">{{ $p['label'] }}</strong>
                            </div>
                            @if ($verif)
                                @if ($verif->keputusan === 'disetujui')
                                    <span class="badge bg-label-success">Disetujui</span>
                                @elseif ($verif->keputusan === 'ditolak')
                                    <span class="badge bg-label-danger">Ditolak</span>
                                @else
                                    <span class="badge bg-label-warning">Dikembalikan</span>
                                @endif
                            @else
                                <span class="badge bg-label-secondary">Menunggu</span>
                            @endif
                        </div>
                        <div class="card-body">
                            @if ($verif)
                                <small class="text-muted">Oleh</small><br>
                                <strong>{{ $verif->user->nama ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $verif->diputuskan_pada?->format('d-m-Y H:i') }}</small>
                                @if ($verif->catatan)
                                    <div class="alert alert-light mt-2 mb-0 small">{{ $verif->catatan }}</div>
                                @endif
                            @else
                                @if ($skrd->status_skrd === 'terbit')
                                    <form action="{{ route('transaksi-skrd.verifikasi', [$type, $skrd->id]) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="peran" value="{{ $p['peran'] }}">
                                        @if ($p['peran'] === 'pa' && (!$verifikasiKepalaUpt || $verifikasiKepalaUpt->keputusan !== 'disetujui' || !$verifikasiPpkSkpd || $verifikasiPpkSkpd->keputusan !== 'disetujui'))
                                            <div class="alert alert-warning small mb-2">
                                                PA hanya bisa menyetujui setelah Kepala UPT dan PPK-SKPD menyetujui.
                                            </div>
                                        @endif
                                        <textarea name="catatan" class="form-control form-control-sm mb-2" rows="2" placeholder="Catatan (opsional)"></textarea>
                                        <div class="d-flex gap-1">
                                            <button name="keputusan" value="disetujui" class="btn btn-success btn-sm flex-fill"
                                                @if ($p['peran'] === 'pa' && (!$verifikasiKepalaUpt || $verifikasiKepalaUpt->keputusan !== 'disetujui' || !$verifikasiPpkSkpd || $verifikasiPpkSkpd->keputusan !== 'disetujui')) disabled @endif>
                                                <i class="bx bx-check"></i> Setujui
                                            </button>
                                            <button name="keputusan" value="dikembalikan" class="btn btn-warning btn-sm">
                                                <i class="bx bx-undo"></i>
                                            </button>
                                            @if ($p['peran'] === 'pa')
                                                <button name="keputusan" value="ditolak" class="btn btn-danger btn-sm">
                                                    <i class="bx bx-x"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                @else
                                    <div class="text-muted small">SKRD pada status "{{ $skrd->status_skrd }}" tidak dapat diverifikasi.</div>
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card">
            <div class="card-body d-flex justify-content-between">
                <a href="{{ route('transaksi-skrd.index') }}" class="btn btn-secondary btn-sm">← Daftar SKRD</a>
                @if ($layanan === 'A')
                    <a href="{{ route('permohonan-sewa.show', $permohonan->id) }}" class="btn btn-outline-info btn-sm">
                        Detail Permohonan Sewa
                    </a>
                @else
                    <a href="{{ route('permohonan-uji.show', $permohonan->id) }}" class="btn btn-outline-info btn-sm">
                        Detail Permohonan Uji
                    </a>
                @endif
            </div>
        </div>
    </div>
@endsection
