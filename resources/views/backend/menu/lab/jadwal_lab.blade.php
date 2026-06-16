@extends('template.app_layouts')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

<div class="col-md-12">
    <div class="card mb-3">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="m-0">{{ $title }}</h5>
            <form method="GET" class="d-flex align-items-center gap-2">
                <label class="small text-muted mb-0">Jenis Uji:</label>
                <select name="jenis_uji_id" class="form-control form-control-sm" style="min-width: 280px" onchange="this.form.submit()">
                    <option value="">-- Semua Jenis --</option>
                    @foreach ($jenisList as $j)
                        <option value="{{ $j->id }}" @selected($jenisSelected && $jenisSelected->id == $j->id)>
                            {{ $j->kode_uji }} — {{ $j->nama_uji }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
        <div class="card-body">
            {{-- Widget cek kapasitas --}}
            <div class="border rounded p-3 mb-3 bg-light">
                <div class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label small mb-1">Jenis Uji</label>
                        <select id="ck_jenis" class="form-select form-select-sm">
                            @foreach ($jenisList as $j)
                                <option value="{{ $j->id }}" @selected($jenisSelected && $jenisSelected->id == $j->id)>{{ $j->kode_uji }} — {{ $j->nama_uji }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Tanggal</label>
                        <input type="date" id="ck_tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small mb-1">Jumlah Sampel</label>
                        <input type="number" id="ck_jumlah" class="form-control form-control-sm" min="1" value="1">
                    </div>
                    <div class="col-md-3">
                        <button type="button" id="ck_btn" class="btn btn-sm btn-primary w-100">
                            <i class="bx bx-search me-1"></i> Cek Kapasitas
                        </button>
                    </div>
                </div>
                <div id="ck_hasil" class="mt-2 small"></div>
            </div>

            <div id="calendar"></div>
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
        height: 600,
        headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,listWeek' },
        eventSources: [{
            url: "{{ route('jadwal-lab.events') }}",
            method: 'GET',
            extraParams: function () { return { jenis_uji_id: {{ $jenisSelected->id ?? 'null' }} }; }
        }],
        eventDidMount: function (info) {
            const p = info.event.extendedProps;
            info.el.setAttribute('title', p.jenis + '\nStatus: ' + p.status + '\nPrioritas: ' + p.prioritas);
        }
    });
    calendar.render();

    // Cek kapasitas AJAX
    const csrf = '{{ csrf_token() }}';
    document.getElementById('ck_btn').addEventListener('click', function () {
        const hasil = document.getElementById('ck_hasil');
        hasil.innerHTML = '<span class="text-muted">Memeriksa...</span>';
        fetch("{{ route('jadwal-lab.cek-kapasitas') }}", {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({
                jenis_uji_id: document.getElementById('ck_jenis').value,
                tanggal_uji: document.getElementById('ck_tanggal').value,
                jumlah_sampel: document.getElementById('ck_jumlah').value,
            }),
        })
        .then(r => r.json())
        .then(d => {
            const cls = d.tersedia ? 'text-success' : 'text-danger';
            const ikon = d.tersedia ? 'bx-check-circle' : 'bx-x-circle';
            hasil.innerHTML = '<span class="' + cls + '"><i class="bx ' + ikon + '"></i> ' + d.pesan + '</span>';
        })
        .catch(() => { hasil.innerHTML = '<span class="text-danger">Gagal memeriksa kapasitas.</span>'; });
    });
});
</script>
@endsection
