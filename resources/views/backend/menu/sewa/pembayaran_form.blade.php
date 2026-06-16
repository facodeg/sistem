@extends('template.app_layouts')

@section('content')
    <div class="col-lg-12">
        {!! Form::model($model, [
            'route' => $route,
            'method' => $method,
            'files' => true,
            'enctype' => 'multipart/form-data',
        ]) !!}
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">{{ $title }}</div>
                    <div class="card-body">
                        <div class="form-group mb-3">
                            <label>SKRD <span class="text-danger">*</span></label>
                            <select name="skrd_id" class="form-control select2" required>
                                <option value="">-- pilih SKRD --</option>
                                @foreach ($skrdList as $skrd)
                                    <option value="{{ $skrd->id }}"
                                        data-total="{{ $skrd->total_rupiah }}"
                                        @selected($skrdSelected && $skrdSelected->id == $skrd->id)>
                                        {{ $skrd->nomor_skrd }} — {{ $skrd->permohonan->pemohon_nama ?? '' }}
                                        — Rp {{ number_format($skrd->total_rupiah, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-md-4">
                                <label>Kanal <span class="text-danger">*</span></label>
                                {!! Form::select('kanal', [
                                    'tunai' => 'Tunai',
                                    'bank_transfer' => 'Transfer Bank',
                                    'virtual_account' => 'Virtual Account',
                                    'qris' => 'QRIS',
                                    'edc' => 'EDC',
                                ], null, ['class' => 'form-control select2', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label>Nomor Referensi <span class="text-danger">*</span></label>
                                {!! Form::text('nomor_referensi', null, ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-4">
                                <label>Tanggal Bayar <span class="text-danger">*</span></label>
                                {!! Form::datetimeLocal('tanggal_bayar', now()->format('Y-m-d\TH:i'), ['class' => 'form-control', 'required']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                                {!! Form::number('jumlah_bayar', $skrdSelected?->total_rupiah, ['class' => 'form-control', 'required', 'min' => 1, 'id' => 'jumlah_bayar']) !!}
                                <small class="text-muted">Isi sama persis dengan total SKRD agar langsung valid.</small>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label>Bukti Bayar</label>
                                {!! Form::file('bukti_bayar', ['class' => 'form-control', 'accept' => 'image/*,application/pdf']) !!}
                            </div>
                            <div class="form-group mb-3 col-md-12">
                                <label>Catatan</label>
                                {!! Form::textarea('catatan', null, ['class' => 'form-control', 'rows' => 2]) !!}
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-end">
                        {!! Form::submit($button, ['class' => 'btn btn-primary']) !!}
                        <a href="{{ route('sewa-pembayaran.index') }}" class="btn btn-warning">Batal</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">Validasi</div>
                    <div class="card-body small">
                        <ul class="ps-3 mb-0">
                            <li>Jumlah = total SKRD → status <strong>valid</strong>, SKRD langsung ditandai dibayar.</li>
                            <li>Jumlah &lt; total → <strong>kurang_bayar</strong>, status permohonan tidak berubah.</li>
                            <li>Jumlah &gt; total → <strong>kelebihan_bayar</strong>, perlu verifikasi bendahara.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        {!! Form::close() !!}
    </div>
    <script>
        $(function () {
            $('select[name="skrd_id"]').on('change', function () {
                let total = $('option:selected', this).data('total');
                if (total) $('#jumlah_bayar').val(total);
            });
        });
    </script>
@endsection
