@extends('template.app_layouts')

@section('content')
<div class="col-md-10">
    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between">
            <div>
                <h5 class="m-0">
                    {{ $mod['name'] }}
                    @if (!empty($mod['required']))
                        <span class="badge bg-label-warning ms-2">WAJIB</span>
                    @endif
                </h5>
                <small class="text-muted">Slug: <code>{{ $mod['slug'] }}</code> · Kategori: {{ $mod['kategori'] }}</small>
            </div>
            <div>
                <span class="badge bg-label-{{ $mod['is_active'] ? 'success' : 'secondary' }} align-self-center">
                    {{ $mod['is_active'] ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
        </div>
        <div class="card-body">
            <p class="mb-0">{{ $mod['deskripsi'] }}</p>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong><i class="bx bx-data"></i> Tabel Database</strong></div>
                <div class="card-body">
                    @if (empty($mod['tables']))
                        <div class="text-muted">Modul ini tidak memiliki tabel khusus.</div>
                    @else
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr><th>Nama Tabel</th><th class="text-end">Jumlah Baris</th></tr>
                            </thead>
                            <tbody>
                                @foreach ($mod['tables'] as $t)
                                    <tr>
                                        <td><code>{{ $t }}</code></td>
                                        <td class="text-end">
                                            @php $n = $mod['stats'][$t] ?? null; @endphp
                                            @if (is_int($n))
                                                <span class="badge bg-label-primary">{{ number_format($n, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">n/a</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong><i class="bx bx-link"></i> Dependency</strong></div>
                <div class="card-body">
                    @if (empty($mod['dependencies']))
                        <div class="text-muted">Tidak ada dependency.</div>
                    @else
                        <p class="small text-muted mb-2">Modul ini memerlukan:</p>
                        <ul class="list-unstyled mb-3">
                            @foreach ($mod['dependencies'] as $dep)
                                @php $depMod = \App\Support\ModuleRegistry::get($dep); @endphp
                                <li class="mb-1">
                                    <i class="bx bx-right-arrow-alt"></i>
                                    {{ $depMod['name'] ?? $dep }}
                                    @if ($depMod && $depMod['is_active'])
                                        <span class="badge bg-label-success">aktif</span>
                                    @else
                                        <span class="badge bg-label-danger">nonaktif</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <hr>
                    @if (empty($mod['dependents']))
                        <p class="small text-muted mb-0">Tidak ada modul yang bergantung pada modul ini.</p>
                    @else
                        <p class="small text-muted mb-2">Modul yang bergantung pada ini:</p>
                        <ul class="list-unstyled mb-0">
                            @foreach ($mod['dependents'] as $depSlug => $depMod)
                                <li class="mb-1">
                                    <i class="bx bx-left-arrow-alt"></i>
                                    {{ $depMod['name'] }}
                                    @if ($depMod['is_active'])
                                        <span class="badge bg-label-success">aktif</span>
                                    @else
                                        <span class="badge bg-label-secondary">nonaktif</span>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong><i class="bx bx-cube"></i> Model Eloquent</strong></div>
                <div class="card-body">
                    @if (empty($mod['models']))
                        <div class="text-muted">Tidak ada model khusus.</div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($mod['models'] as $m)
                                <li class="mb-1"><code>{{ class_basename($m) }}</code>
                                    <small class="text-muted">{{ $m }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header"><strong><i class="bx bx-code-alt"></i> Controller</strong></div>
                <div class="card-body">
                    @if (empty($mod['controllers']))
                        <div class="text-muted">Tidak ada controller.</div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($mod['controllers'] as $c)
                                <li class="mb-1"><code>{{ class_basename($c) }}</code>
                                    <small class="text-muted">{{ $c }}</small>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header"><strong><i class="bx bx-link-external"></i> Route & Menu</strong></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-uppercase small text-muted">Route Prefixes</h6>
                    @if (empty($mod['route_prefixes']))
                        <div class="text-muted">-</div>
                    @else
                        @foreach ($mod['route_prefixes'] as $p)
                            <code class="me-2">{{ $p }}*</code>
                        @endforeach
                    @endif
                </div>
                <div class="col-md-6">
                    <h6 class="text-uppercase small text-muted">Submenu yang Dikontrol</h6>
                    @if (empty($mod['submenu_routes']))
                        <div class="text-muted">-</div>
                    @else
                        <ul class="list-unstyled mb-0">
                            @foreach ($mod['submenu_routes'] as $r)
                                <li><code class="small">{{ $r }}</code></li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('modul.index') }}" class="btn btn-secondary btn-sm">← Daftar Modul</a>

            @if (empty($mod['required']))
                <form action="{{ route('modul.toggle', $mod['slug']) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Ubah status modul ini?')">
                    @csrf
                    <input type="hidden" name="active" value="{{ $mod['is_active'] ? '0' : '1' }}">
                    @if ($mod['is_active'])
                        <button class="btn btn-outline-danger btn-sm">
                            <i class="bx bx-power-off"></i> Nonaktifkan Modul
                        </button>
                    @else
                        <button class="btn btn-success btn-sm">
                            <i class="bx bx-power-off"></i> Aktifkan Modul
                        </button>
                    @endif
                </form>
            @else
                <button class="btn btn-outline-warning btn-sm" disabled>
                    Modul Wajib · Tidak Dapat Dinonaktifkan
                </button>
            @endif
        </div>
    </div>
</div>
@endsection
