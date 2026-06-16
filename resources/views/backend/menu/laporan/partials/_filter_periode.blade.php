<form method="GET" class="row g-2 align-items-end">
    <div class="col-md-3">
        <label class="small">Periode dari</label>
        <input type="date" name="dari" value="{{ $from }}" class="form-control form-control-sm">
    </div>
    <div class="col-md-3">
        <label class="small">sampai</label>
        <input type="date" name="sampai" value="{{ $to }}" class="form-control form-control-sm">
    </div>
    {{ $slot ?? '' }}
    <div class="col-md-2">
        <button type="submit" class="btn btn-primary btn-sm w-100">Terapkan</button>
    </div>
    <div class="col-md-2">
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="btn btn-success btn-sm w-100">
            <i class="bx bx-download"></i> Export CSV
        </a>
    </div>
</form>
