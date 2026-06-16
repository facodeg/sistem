@extends('frontend.pemohon.layout')
@section('title', 'Ajukan Sewa Alat Berat')

@section('content')
<h1 class="page-title">Ajukan Sewa Alat Berat</h1>
<p class="page-subtitle">Isi data berikut untuk mengajukan sewa alat berat milik Dinas PUPR Kabupaten Bogor.</p>

<form method="POST" action="{{ route('pemohon.sewa.store') }}">
    @csrf
    <div class="card-plain mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-truck me-2"></i>Pilih Alat Berat</h5>

        <div class="mb-3">
            <label class="form-label">Alat yang akan disewa</label>
            <select name="alat_berat_id" class="form-select" required id="alatSelect">
                <option value="">-- pilih alat berat --</option>
                @foreach ($alat as $a)
                    <option value="{{ $a->id }}"
                        data-jam="{{ $a->tarif_per_jam }}"
                        data-hari="{{ $a->tarif_per_hari }}"
                        data-mobilisasi="{{ $a->tarif_mobilisasi_per_km }}"
                        {{ old('alat_berat_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->kode_alat }} — {{ $a->nama }}
                        @if($a->kapasitas) ({{ $a->kapasitas }}) @endif
                        — Rp {{ number_format($a->tarif_per_hari, 0, ',', '.') }}/hari
                    </option>
                @endforeach
            </select>
            <div class="mt-2 small text-muted" id="tarifInfo"></div>
        </div>
    </div>

    <div class="card-plain mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-geo-alt me-2"></i>Lokasi & Jadwal Pekerjaan</h5>

        <div class="mb-3">
            <label class="form-label">Lokasi Pemakaian</label>
            <input type="text" name="lokasi_pakai" class="form-control" value="{{ old('lokasi_pakai') }}" placeholder="contoh: Jl. Raya Cibinong KM 5, Kelurahan Pabuaran" required>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai') }}" required min="{{ date('Y-m-d') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai') }}" required>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label">Estimasi Jam Operasional</label>
                <input type="number" step="0.5" min="0" name="estimasi_jam_operasional" class="form-control" value="{{ old('estimasi_jam_operasional', 8) }}" required>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Jarak Mobilisasi (KM)</label>
                <input type="number" step="0.1" min="0" name="jarak_mobilisasi_km" class="form-control" value="{{ old('jarak_mobilisasi_km', 0) }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Deskripsi Pekerjaan <small class="text-muted">(opsional)</small></label>
            <textarea name="deskripsi_pekerjaan" class="form-control" rows="3" placeholder="contoh: galian fondasi gedung SDN Cibinong">{{ old('deskripsi_pekerjaan') }}</textarea>
        </div>
    </div>

    <div class="card-plain mb-4" style="background: var(--pupr-green-050); border-color: var(--pupr-green-100);">
        <h6 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Perkiraan Biaya</h6>
        <div class="row align-items-center" id="estPreview">
            <div class="col-md-8 text-muted small">
                Pilih alat & isi durasi untuk melihat perkiraan biaya. Angka final akan muncul di SKRD.
            </div>
            <div class="col-md-4 text-end">
                <div class="text-muted small">Estimasi Subtotal</div>
                <strong style="font-size: 20px;" id="estTotal">Rp 0</strong>
            </div>
        </div>
    </div>

    <button type="submit" class="btn-primary-pupr">
        <i class="bi bi-send-check"></i> Ajukan Permohonan
    </button>
    <a href="{{ route('pemohon.dashboard') }}" class="btn-outline-pupr ms-2">
        <i class="bi bi-arrow-left"></i> Batal
    </a>
</form>

@endsection

@section('scripts')
<script>
    const sel = document.getElementById('alatSelect');
    const info = document.getElementById('tarifInfo');
    const est = document.getElementById('estTotal');
    const tglMulai = document.querySelector('[name=tanggal_mulai]');
    const tglSelesai = document.querySelector('[name=tanggal_selesai]');
    const jam = document.querySelector('[name=estimasi_jam_operasional]');
    const km = document.querySelector('[name=jarak_mobilisasi_km]');

    function hitung() {
        const opt = sel.options[sel.selectedIndex];
        if (!opt || !opt.value) { info.textContent = ''; est.textContent = 'Rp 0'; return; }
        const tHari = parseInt(opt.dataset.hari || 0);
        const tJam = parseInt(opt.dataset.jam || 0);
        const tKm = parseInt(opt.dataset.mobilisasi || 0);
        info.innerHTML = `Tarif: <strong>Rp ${tHari.toLocaleString('id-ID')}/hari</strong> · Rp ${tJam.toLocaleString('id-ID')}/jam · Mobilisasi Rp ${tKm.toLocaleString('id-ID')}/km`;

        let total = 0;
        if (tglMulai.value && tglSelesai.value) {
            const d1 = new Date(tglMulai.value);
            const d2 = new Date(tglSelesai.value);
            const days = Math.max(1, Math.round((d2 - d1) / 86400000) + 1);
            total += days * tHari;
        }
        total += parseFloat(km.value || 0) * tKm;
        est.textContent = 'Rp ' + Math.round(total).toLocaleString('id-ID');

        serverSync();
    }

    // Estimasi otoritatif dari server (memakai tarif berversi/Perda bila ada).
    let syncTimer = null;
    const csrf = document.querySelector('[name=_token]')?.value;
    function serverSync() {
        if (!sel.value || !tglMulai.value || !tglSelesai.value) return;
        clearTimeout(syncTimer);
        syncTimer = setTimeout(() => {
            fetch('{{ route('pemohon.estimasi.sewa') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({
                    alat_berat_id: sel.value,
                    tanggal_mulai: tglMulai.value,
                    tanggal_selesai: tglSelesai.value,
                    estimasi_jam_operasional: jam.value || 0,
                    jarak_mobilisasi_km: km.value || 0,
                }),
            })
            .then(r => r.ok ? r.json() : null)
            .then(d => { if (d && d.ok) est.textContent = d.total_format; })
            .catch(() => {});
        }, 400);
    }

    [sel, tglMulai, tglSelesai, jam, km].forEach(el => el.addEventListener('change', hitung));
    hitung();
</script>
@endsection
