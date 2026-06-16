@extends('template.app_layouts')

@section('content')
<style>
    .module-card {
        border: 1px solid #e7e7e9;
        border-radius: 12px;
        padding: 16px;
        height: 100%;
        transition: all .15s ease;
        background: #fff;
        position: relative;
    }
    .module-card.inactive {
        background: #f8f8f8;
        opacity: .75;
    }
    .module-card .badge-kat {
        position: absolute; top: 10px; right: 10px;
        font-size: 11px;
    }
    .module-card h6 { margin: 0 0 6px; font-weight: 600; }
    .module-card .desc { color: #697b76; font-size: 13px; min-height: 40px; }
    .module-card .info { display: flex; gap: 12px; margin-top: 12px; font-size: 12px; color: #5d596c; }
    .module-card .info .item strong { display: block; font-size: 16px; color: #10231f; }
    .form-switch .form-check-input { width: 3em; height: 1.5em; }
    .bg-label-violet { background: #eae8fd; color: #696cff; }
    .bg-label-green  { background: #dff7e9; color: #28c76f; }
    .bg-label-amber  { background: #fff1de; color: #ff9f43; }
    .bg-label-sky    { background: #d7f5fa; color: #00cfe8; }
</style>

<div class="col-md-12">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <small class="text-muted">Total Modul</small>
                <h3 class="m-0">{{ $totalAktif + $totalNonaktif }}</h3>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <small class="text-muted">Modul Aktif</small>
                <h3 class="m-0 text-success">{{ $totalAktif }}</h3>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card"><div class="card-body">
                <small class="text-muted">Modul Nonaktif</small>
                <h3 class="m-0 text-muted">{{ $totalNonaktif }}</h3>
            </div></div>
        </div>
    </div>

    <div class="alert alert-light border">
        <i class="bx bx-info-circle"></i>
        <strong>Manajemen Modul</strong> — Aktifkan/nonaktifkan modul sesuai kebutuhan instansi.
        Modul dengan badge <span class="badge bg-label-warning">WAJIB</span> tidak dapat dinonaktifkan.
        Sistem otomatis mengecek dependency antar modul.
    </div>

    @foreach ($grouped as $kat => $modules)
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="m-0">
                    @if ($kat === 'A')<span class="badge bg-label-primary me-2">A</span>@endif
                    @if ($kat === 'B')<span class="badge bg-label-info me-2">B</span>@endif
                    @if ($kat === 'X')<span class="badge bg-label-secondary me-2">X</span>@endif
                    Kategori {{ $kategoriLabel[$kat] ?? $kat }}
                    <small class="text-muted">({{ $modules->count() }} modul)</small>
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach ($modules as $mod)
                        <div class="col-md-6 col-xl-4">
                            <div class="module-card {{ $mod['is_active'] ? '' : 'inactive' }}">
                                @if (!empty($mod['required']))
                                    <span class="badge bg-label-warning badge-kat">WAJIB</span>
                                @endif

                                <h6>{{ $mod['name'] }}</h6>
                                <p class="desc mb-0">{{ $mod['deskripsi'] }}</p>

                                <div class="info">
                                    <div class="item">
                                        <small>Tabel</small>
                                        <strong>{{ count($mod['tables'] ?? []) }}</strong>
                                    </div>
                                    <div class="item">
                                        <small>Menu</small>
                                        <strong>{{ count($mod['submenu_routes'] ?? []) }}</strong>
                                    </div>
                                    <div class="item">
                                        <small>Dependency</small>
                                        <strong>{{ count($mod['dependencies'] ?? []) }}</strong>
                                    </div>
                                </div>

                                <hr class="my-3">

                                <div class="d-flex justify-content-between align-items-center">
                                    <a href="{{ route('modul.show', $mod['slug']) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-info-circle"></i> Detail
                                    </a>
                                    <form action="{{ route('modul.toggle', $mod['slug']) }}" method="POST" class="form-toggle-inline">
                                        @csrf
                                        <input type="hidden" name="active" value="{{ $mod['is_active'] ? '0' : '1' }}">
                                        @if (!empty($mod['required']))
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" checked disabled>
                                                <label class="form-check-label small text-muted">Aktif (wajib)</label>
                                            </div>
                                        @else
                                            <div class="form-check form-switch">
                                                <input class="form-check-input toggle-module" type="checkbox"
                                                    {{ $mod['is_active'] ? 'checked' : '' }}>
                                                <label class="form-check-label small">
                                                    {{ $mod['is_active'] ? 'Aktif' : 'Nonaktif' }}
                                                </label>
                                            </div>
                                        @endif
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endforeach
</div>

<script>
    document.querySelectorAll('.toggle-module').forEach(input => {
        input.addEventListener('change', function () {
            if (confirm('Ubah status modul ini?')) {
                this.closest('form').submit();
            } else {
                this.checked = !this.checked;
            }
        });
    });
</script>
@endsection
