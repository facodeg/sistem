@extends('frontend.pemohon.layout')
@section('title', 'Dashboard Pemohon')

@section('content')
<h1 class="page-title">Selamat datang, {{ $user->nama }}</h1>
<p class="page-subtitle">Pantau pengajuan sewa alat berat dan pengujian laboratorium Anda di sini.</p>

@if (! $user->profile_lengkap)
    <div class="alert-incomplete">
        <i class="bi bi-exclamation-circle-fill"></i>
        <div>
            <strong>Profil belum lengkap.</strong>
            Untuk mengajukan layanan, silakan lengkapi identitas dan data pemohon
            (<a href="{{ route('pemohon.profile.edit') }}">lengkapi sekarang</a>).
        </div>
    </div>
@endif

<div class="stat-grid">
    <div class="stat-card">
        <div class="icon"><i class="bi bi-truck"></i></div>
        <div class="label">Sewa Alat Berat</div>
        <div class="value">{{ $stat['sewa_total'] }}</div>
        <small class="text-muted">{{ $stat['sewa_aktif'] }} aktif/proses</small>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#ecfeff;color:#0e7490"><i class="bi bi-droplet-half"></i></div>
        <div class="label">Pengujian Lab</div>
        <div class="value">{{ $stat['uji_total'] }}</div>
        <small class="text-muted">{{ $stat['uji_berjalan'] }} berjalan</small>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#fef3c7;color:#92400e"><i class="bi bi-file-earmark-text"></i></div>
        <div class="label">Dokumen Terupload</div>
        <div class="value">{{ count($dokumen) }}</div>
        <small class="text-muted">dari 5 jenis dokumen</small>
    </div>
    <div class="stat-card">
        <div class="icon" style="background:#e0f2fe;color:#1d4ed8"><i class="bi bi-shield-check"></i></div>
        <div class="label">Status Akun</div>
        <div class="value" style="font-size:20px;">{{ $user->profile_lengkap ? 'Terverifikasi' : 'Perlu Lengkapi' }}</div>
        <small class="text-muted">{{ ucfirst($user->jenis_pemohon ?? '-') }}</small>
    </div>
</div>

<div class="quick-cards">
    <a href="{{ route('pemohon.sewa.create') }}" class="quick-card">
        <div class="q-icon"><i class="bi bi-truck-flatbed"></i></div>
        <h4>Ajukan Sewa Alat Berat</h4>
        <p>Sewa excavator, wheel loader, roller, dan alat berat lainnya untuk proyek Anda.</p>
        <div class="q-arrow"><i class="bi bi-arrow-right"></i></div>
    </a>
    <a href="{{ route('pemohon.uji.create') }}" class="quick-card lab">
        <div class="q-icon"><i class="bi bi-flask"></i></div>
        <h4>Ajukan Pengujian Lab</h4>
        <p>Uji beton, tanah, aspal, agregat, dan baja sesuai SNI di laboratorium PUPR.</p>
        <div class="q-arrow"><i class="bi bi-arrow-right"></i></div>
    </a>
</div>

<div class="card-plain mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Riwayat Sewa Alat Berat</h5>
        <a href="{{ route('pemohon.sewa.create') }}" class="btn-primary-pupr">
            <i class="bi bi-plus-lg"></i> Ajukan Baru
        </a>
    </div>
    @if ($permohonanSewa->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size: 40px;"></i>
            <div class="mt-2">Belum ada permohonan sewa. Silakan ajukan melalui tombol di atas.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="tbl-permohonan">
                <thead>
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Alat</th>
                        <th>Periode</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permohonanSewa as $r)
                        <tr>
                            <td><strong>{{ $r->nomor_registrasi }}</strong>
                                <div class="small text-muted">{{ $r->tanggal_pengajuan?->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>{{ $r->alat->nama ?? '-' }}
                                <div class="small text-muted">{{ $r->alat->kode_alat ?? '' }}</div>
                            </td>
                            <td>{{ $r->tanggal_mulai?->format('d/m/Y') }} - {{ $r->tanggal_selesai?->format('d/m/Y') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($r->lokasi_pakai, 40) }}</td>
                            <td><span class="badge-status {{ strtolower(str_replace(' ', '_', $r->status)) }}">{{ $r->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

<div class="card-plain">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Riwayat Pengujian Laboratorium</h5>
        <a href="{{ route('pemohon.uji.create') }}" class="btn-primary-pupr">
            <i class="bi bi-plus-lg"></i> Ajukan Baru
        </a>
    </div>
    @if ($permohonanUji->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-flask" style="font-size: 40px;"></i>
            <div class="mt-2">Belum ada permohonan pengujian.</div>
        </div>
    @else
        <div class="table-responsive">
            <table class="tbl-permohonan">
                <thead>
                    <tr>
                        <th>No. Registrasi</th>
                        <th>Proyek</th>
                        <th>Lokasi</th>
                        <th>Tanggal Pengajuan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($permohonanUji as $r)
                        <tr>
                            <td><strong>{{ $r->nomor_registrasi }}</strong></td>
                            <td>{{ \Illuminate\Support\Str::limit($r->nama_proyek, 40) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($r->lokasi_proyek, 30) }}</td>
                            <td>{{ $r->tanggal_pengajuan?->format('d/m/Y H:i') }}</td>
                            <td><span class="badge-status {{ strtolower(str_replace(' ', '_', $r->status)) }}">{{ $r->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
