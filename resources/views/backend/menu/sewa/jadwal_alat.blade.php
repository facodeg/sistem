@extends('template.app_layouts')

@section('content')
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <div class="col-md-12">
        <div class="card mb-3">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="m-0">{{ $title }}</h5>
                <form method="GET" class="d-flex align-items-center gap-2">
                    <label class="small text-muted mb-0">Pilih Alat:</label>
                    <select name="alat_id" class="form-control form-control-sm select2" style="min-width: 300px"
                        onchange="this.form.submit()">
                        <option value="">-- Semua Alat --</option>
                        @foreach ($alatList as $alat)
                            <option value="{{ $alat->id }}" @selected($alatSelected && $alatSelected->id == $alat->id)>
                                {{ $alat->kode_alat }} — {{ $alat->nama }} ({{ $alat->status }})
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="card-body">
                @if ($alatSelected)
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted">Alat</small>
                                <div class="fw-bold">{{ $alatSelected->nama }}</div>
                                <small class="text-muted">{{ $alatSelected->kode_alat }} • {{ $alatSelected->merek }}</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted">Tarif / Jam</small>
                                <div class="fw-bold">Rp {{ number_format($alatSelected->tarif_per_jam, 0, ',', '.') }}</div>
                                <small class="text-muted">/ hari Rp {{ number_format($alatSelected->tarif_per_hari, 0, ',', '.') }}</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted">Kondisi</small>
                                <div class="fw-bold">{{ ucfirst(str_replace('_', ' ', $alatSelected->kondisi)) }}</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100">
                                <small class="text-muted">Status</small>
                                <div><span class="badge bg-label-info">{{ $alatSelected->status }}</span></div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="d-flex gap-2 flex-wrap mb-3 small">
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#6c757d;display:inline-block;border-radius:3px"></span> Diajukan</span>
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#17a2b8;display:inline-block;border-radius:3px"></span> Disurvey</span>
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#0d6efd;display:inline-block;border-radius:3px"></span> SKRD Terbit</span>
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#6f42c1;display:inline-block;border-radius:3px"></span> Diverifikasi</span>
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#fd7e14;display:inline-block;border-radius:3px"></span> Disetujui PA</span>
                    <span class="d-inline-flex align-items-center gap-1"><span style="width:14px;height:14px;background:#198754;display:inline-block;border-radius:3px"></span> Dibayar</span>
                </div>

                <div id="calendar"></div>

                <div class="mt-3 small text-muted">
                    <i class="bx bx-info-circle"></i> Klik pada jadwal untuk membuka detail permohonan. Rentang tanggal mencakup satu hari penuh (inklusif).
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/locales/id.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(el, {
                locale: 'id',
                initialView: 'dayGridMonth',
                height: 640,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                eventSources: [
                    {
                        url: "{{ route('jadwal-alat.events') }}",
                        method: 'GET',
                        extraParams: function () {
                            return { alat_id: {{ $alatSelected->id ?? 'null' }} };
                        }
                    }
                ],
                eventClick: function (info) {
                    info.jsEvent.preventDefault();
                    if (info.event.url) window.open(info.event.url, '_self');
                },
                eventDidMount: function (info) {
                    const p = info.event.extendedProps;
                    info.el.setAttribute('title',
                        p.nomor_registrasi + '\n' +
                        p.alat + '\n' +
                        'Lokasi: ' + (p.lokasi || '-') + '\n' +
                        'Status: ' + p.status
                    );
                }
            });
            calendar.render();
        });
    </script>
@endsection
