@extends('template.app_layouts')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-12">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="m-0">Riwayat Tarif — {{ $namaInduk }}</h5>
            <a href="{{ route('tarif.index', $type) }}" class="btn btn-sm btn-outline-secondary">
                <i class="bx bx-arrow-back me-1"></i> Kembali
            </a>
        </div>

        <div class="row">
            {{-- Form tambah versi --}}
            <div class="col-lg-5 mb-4">
                <div class="card">
                    <div class="card-header border-bottom"><h6 class="m-0">Tambah Versi Tarif</h6></div>
                    <div class="card-body">
                        <form action="{{ route('tarif.store', [$type, $induk->id]) }}" method="POST">
                            @csrf
                            @if ($type === 'alat')
                                <div class="mb-3">
                                    <label class="form-label">Tarif per Jam (Rp)</label>
                                    <input type="number" name="tarif_per_jam" class="form-control" min="0" value="{{ old('tarif_per_jam', 0) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tarif per Hari (Rp)</label>
                                    <input type="number" name="tarif_per_hari" class="form-control" min="0" value="{{ old('tarif_per_hari', 0) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Tarif Mobilisasi per Km (Rp)</label>
                                    <input type="number" name="tarif_mobilisasi_per_km" class="form-control" min="0" value="{{ old('tarif_mobilisasi_per_km', 0) }}" required>
                                </div>
                            @else
                                <div class="mb-3">
                                    <label class="form-label">Tarif per Satuan (Rp)</label>
                                    <input type="number" name="tarif_satuan" class="form-control" min="0" value="{{ old('tarif_satuan', 0) }}" required>
                                </div>
                            @endif
                            <div class="mb-3">
                                <label class="form-label">Berlaku Mulai</label>
                                <input type="date" name="berlaku_mulai" class="form-control" value="{{ old('berlaku_mulai', date('Y-m-d')) }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Berlaku Sampai <small class="text-muted">(kosongkan jika tak terbatas)</small></label>
                                <input type="date" name="berlaku_sampai" class="form-control" value="{{ old('berlaku_sampai') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Perda</label>
                                <input type="text" name="nomor_perda" class="form-control" placeholder="mis. Perda No. 1 Tahun 2025" value="{{ old('nomor_perda') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dasar Hukum / Keterangan</label>
                                <textarea name="dasar_hukum" class="form-control" rows="2">{{ old('dasar_hukum') }}</textarea>
                            </div>
                            <div class="alert alert-warning py-2 small mb-3">
                                <i class="bx bx-info-circle"></i> Menyimpan versi baru akan otomatis menutup masa berlaku versi aktif sebelumnya.
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bx bx-save me-1"></i> Simpan Versi
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Daftar versi --}}
            <div class="col-lg-7 mb-4">
                <div class="card">
                    <div class="card-header border-bottom"><h6 class="m-0">Daftar Versi</h6></div>
                    <div class="table-responsive text-nowrap">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Berlaku</th>
                                    <th>Tarif</th>
                                    <th>Perda</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($versi as $v)
                                    <tr>
                                        <td><small>{{ $v->berlaku_mulai?->format('d/m/Y') }} &rarr; {{ $v->berlaku_sampai?->format('d/m/Y') ?? 'sekarang' }}</small></td>
                                        <td>
                                            @if ($type === 'alat')
                                                <small>
                                                    {{ number_format($v->tarif_per_jam, 0, ',', '.') }}/jam ·
                                                    {{ number_format($v->tarif_per_hari, 0, ',', '.') }}/hari ·
                                                    {{ number_format($v->tarif_mobilisasi_per_km, 0, ',', '.') }}/km
                                                </small>
                                            @else
                                                Rp {{ number_format($v->tarif_satuan, 0, ',', '.') }}
                                            @endif
                                        </td>
                                        <td><small>{{ $v->nomor_perda ?? '-' }}</small></td>
                                        <td>
                                            @if ($v->is_aktif)
                                                <span class="badge bg-label-success">Aktif</span>
                                            @else
                                                <span class="badge bg-label-secondary">Nonaktif</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada versi tarif. Tambahkan versi pertama.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
