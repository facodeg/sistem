@extends('frontend.pemohon.layout')
@section('title', 'Ajukan Pengujian Lab')

@section('content')
<h1 class="page-title">Ajukan Pengujian Laboratorium</h1>
<p class="page-subtitle">Pilih jenis pengujian yang dibutuhkan untuk material proyek Anda.</p>

<form method="POST" action="{{ route('pemohon.uji.store') }}">
    @csrf
    <div class="card-plain mb-4">
        <h5 class="fw-bold mb-3"><i class="bi bi-clipboard-check me-2"></i>Data Proyek</h5>

        <div class="mb-3">
            <label class="form-label">Nama Proyek / Pekerjaan</label>
            <input type="text" name="nama_proyek" class="form-control" value="{{ old('nama_proyek') }}" required placeholder="contoh: Rehabilitasi Jalan Nasional Ciawi - Cisarua">
        </div>
        <div class="mb-3">
            <label class="form-label">Lokasi Proyek</label>
            <input type="text" name="lokasi_proyek" class="form-control" value="{{ old('lokasi_proyek') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Deskripsi Material / Sampel <small class="text-muted">(opsional)</small></label>
            <textarea name="deskripsi_material" class="form-control" rows="2" placeholder="contoh: beton K-350 dari batch-plant XYZ">{{ old('deskripsi_material') }}</textarea>
        </div>
    </div>

    <div class="card-plain mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-check me-2"></i>Item Pengujian</h5>
            <button type="button" class="btn-outline-pupr" id="addItem">
                <i class="bi bi-plus-lg"></i> Tambah Item
            </button>
        </div>

        <div id="itemWrap">
            <div class="row g-2 align-items-end mb-2 uji-item">
                <div class="col-md-5">
                    <label class="form-label">Jenis Uji</label>
                    <select name="items[0][jenis_uji_id]" class="form-select js-jenis" required>
                        <option value="">-- pilih jenis uji --</option>
                        @foreach ($jenis as $j)
                            <option value="{{ $j->id }}" data-tarif="{{ $j->tarif_satuan }}" data-satuan="{{ $j->satuan }}">
                                {{ $j->kode_uji }} — {{ $j->nama_uji }}
                                (Rp {{ number_format($j->tarif_satuan, 0, ',', '.') }} / {{ $j->satuan }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" min="1" name="items[0][jumlah]" class="form-control js-jumlah" value="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="items[0][keterangan]" class="form-control" placeholder="opsional">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">Subtotal</label>
                    <div class="js-subtotal fw-bold">Rp 0</div>
                </div>
            </div>
        </div>

        <div class="mt-3 pt-3" style="border-top: 1px dashed var(--pupr-border);">
            <div class="d-flex justify-content-between">
                <strong>Estimasi Total Biaya</strong>
                <strong id="estTotalUji" style="color: var(--pupr-green-800); font-size: 18px;">Rp 0</strong>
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

<template id="tplItem">
    <div class="row g-2 align-items-end mb-2 uji-item">
        <div class="col-md-5">
            <label class="form-label">Jenis Uji</label>
            <select name="items[__i__][jenis_uji_id]" class="form-select js-jenis" required>
                <option value="">-- pilih jenis uji --</option>
                @foreach ($jenis as $j)
                    <option value="{{ $j->id }}" data-tarif="{{ $j->tarif_satuan }}" data-satuan="{{ $j->satuan }}">
                        {{ $j->kode_uji }} — {{ $j->nama_uji }}
                        (Rp {{ number_format($j->tarif_satuan, 0, ',', '.') }} / {{ $j->satuan }})
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Jumlah</label>
            <input type="number" min="1" name="items[__i__][jumlah]" class="form-control js-jumlah" value="1" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Keterangan</label>
            <input type="text" name="items[__i__][keterangan]" class="form-control" placeholder="opsional">
        </div>
        <div class="col-md-1">
            <label class="form-label small text-muted">Sub</label>
            <div class="js-subtotal fw-bold small">Rp 0</div>
        </div>
        <div class="col-md-1">
            <button type="button" class="btn btn-sm btn-outline-danger w-100 js-hapus"><i class="bi bi-trash"></i></button>
        </div>
    </div>
</template>
@endsection

@section('scripts')
<script>
    let idx = 1;
    const wrap = document.getElementById('itemWrap');
    const tpl = document.getElementById('tplItem').innerHTML;
    const estTotal = document.getElementById('estTotalUji');

    document.getElementById('addItem').addEventListener('click', () => {
        const html = tpl.replace(/__i__/g, idx++);
        wrap.insertAdjacentHTML('beforeend', html);
        rebind();
    });

    function rebind() {
        document.querySelectorAll('.js-hapus').forEach(b => {
            b.onclick = () => { b.closest('.uji-item').remove(); hitung(); };
        });
        document.querySelectorAll('.js-jenis, .js-jumlah').forEach(el => {
            el.onchange = hitung;
            el.oninput = hitung;
        });
    }

    function hitung() {
        let total = 0;
        document.querySelectorAll('.uji-item').forEach(row => {
            const sel = row.querySelector('.js-jenis');
            const jum = row.querySelector('.js-jumlah');
            const sub = row.querySelector('.js-subtotal');
            const opt = sel.options[sel.selectedIndex];
            const tarif = opt && opt.dataset.tarif ? parseInt(opt.dataset.tarif) : 0;
            const q = parseInt(jum.value || 0);
            const s = tarif * q;
            sub.textContent = 'Rp ' + s.toLocaleString('id-ID');
            total += s;
        });
        estTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');

        serverSync();
    }

    // Estimasi otoritatif dari server (tarif berversi/Perda bila ada).
    let syncTimer = null;
    const csrf = document.querySelector('[name=_token]')?.value;
    function serverSync() {
        const items = [];
        document.querySelectorAll('.uji-item').forEach(row => {
            const sel = row.querySelector('.js-jenis');
            const jum = row.querySelector('.js-jumlah');
            if (sel && sel.value) {
                items.push({ jenis_uji_id: sel.value, jumlah: parseInt(jum.value || 1) });
            }
        });
        if (items.length === 0) return;
        clearTimeout(syncTimer);
        syncTimer = setTimeout(() => {
            fetch('{{ route('pemohon.estimasi.uji') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ items }),
            })
            .then(r => r.ok ? r.json() : null)
            .then(d => { if (d && d.ok) estTotal.textContent = d.total_format; })
            .catch(() => {});
        }, 400);
    }

    rebind();
</script>
@endsection
