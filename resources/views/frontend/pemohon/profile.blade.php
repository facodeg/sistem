@extends('frontend.pemohon.layout')
@section('title', 'Profil Pemohon')

@section('content')
<h1 class="page-title">Profil Saya</h1>
<p class="page-subtitle">Lengkapi data diri atau data badan hukum/instansi untuk mengajukan layanan retribusi.</p>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-plain">
            <form method="POST" action="{{ route('pemohon.profile.update') }}">
                @csrf
                <h5 class="fw-bold mb-3"><i class="bi bi-person-badge me-2"></i>Identitas Pemohon</h5>

                <div class="mb-3">
                    <label class="form-label">Jenis Pemohon</label>
                    <select name="jenis_pemohon" class="form-select" required>
                        <option value="">-- pilih jenis pemohon --</option>
                        @foreach (['individu' => 'Perseorangan / Individu', 'badan_usaha' => 'Badan Usaha (PT/CV/UD)', 'instansi' => 'Instansi / Lembaga'] as $k => $v)
                            <option value="{{ $k }}" {{ old('jenis_pemohon', $user->jenis_pemohon) == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Lengkap <small class="text-muted">(sesuai KTP/Akta)</small></label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Badan/Instansi <small class="text-muted">(kosongkan kalau individu)</small></label>
                    <input type="text" name="nama_badan" class="form-control" value="{{ old('nama_badan', $user->nama_badan) }}" placeholder="contoh: PT Karya Mandiri, Dinas Perhubungan, ...">
                </div>

                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Tipe Identitas</label>
                        <select name="identitas_tipe" class="form-select" required>
                            @foreach (['NIK','NPWP','NIB'] as $t)
                                <option value="{{ $t }}" {{ old('identitas_tipe', $user->identitas_tipe) == $t ? 'selected' : '' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-7 mb-3">
                        <label class="form-label">Nomor Identitas</label>
                        <input type="text" name="identitas_nomor" class="form-control" value="{{ old('identitas_nomor', $user->identitas_nomor) }}" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telepon / WA</label>
                    <input type="text" name="telepon" class="form-control" value="{{ old('telepon', $user->telepon) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email <small class="text-muted">(dari Google, tidak bisa diubah)</small></label>
                    <input type="email" class="form-control" value="{{ $user->email }}" readonly disabled>
                </div>
                <div class="mb-4">
                    <label class="form-label">Alamat Domisili / Kantor</label>
                    <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $user->alamat) }}</textarea>
                </div>

                <button type="submit" class="btn-primary-pupr">
                    <i class="bi bi-save"></i> Simpan Profil
                </button>
                <a href="{{ route('pemohon.dashboard') }}" class="btn-outline-pupr ms-2">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-plain">
            <h5 class="fw-bold mb-1"><i class="bi bi-paperclip me-2"></i>Dokumen Pendukung</h5>
            <p class="small text-muted">Upload KTP, NPWP, NIB, atau SK Instansi (PDF/JPG/PNG, max 5MB).</p>

            @php
                $jenisList = [
                    'ktp' => 'KTP / Identitas',
                    'npwp' => 'NPWP',
                    'nib' => 'NIB / Akta Badan Usaha',
                    'sk_instansi' => 'SK Instansi',
                    'ttd_spesimen' => 'Spesimen Tanda Tangan',
                ];
            @endphp

            @foreach ($jenisList as $k => $label)
                <div class="mb-3 p-3" style="border:1px solid var(--pupr-border); border-radius:12px;">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <strong>{{ $label }}</strong>
                            @if (isset($dokumen[$k]))
                                <div class="small text-muted">{{ $dokumen[$k]->nama_dokumen }}</div>
                            @endif
                        </div>
                        @if (isset($dokumen[$k]))
                            <span class="badge-status {{ $dokumen[$k]->status }}">{{ $dokumen[$k]->status }}</span>
                        @else
                            <span class="badge-status diajukan">Belum upload</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('pemohon.dokumen.upload') }}" enctype="multipart/form-data" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="jenis_dokumen" value="{{ $k }}">
                        <input type="file" name="file" class="form-control form-control-sm" required>
                        <button type="submit" class="btn-primary-pupr" style="padding:6px 14px; font-size:13px;">
                            <i class="bi bi-upload"></i>
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
