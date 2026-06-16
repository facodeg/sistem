@extends('frontend.layouts.main')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Lacak Status Permohonan</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Masukkan nomor registrasi dan nomor kontak/email yang terdaftar pada permohonan Anda.</p>

                    <form method="POST" action="{{ route('lacak.publik.cari') }}">
                        @csrf
                        <div class="mb-3">
                            <label for="nomor_registrasi" class="form-label">Nomor Registrasi</label>
                            <input type="text" class="form-control" id="nomor_registrasi" name="nomor_registrasi"
                                   value="{{ old('nomor_registrasi') }}" placeholder="SAB-2506-0001" required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Nomor HP / Email</label>
                            <input type="text" class="form-control" id="kontak" name="kontak"
                                   value="{{ old('kontak') }}" placeholder="08xx atau email@..." required>
                            <small class="text-muted">Gunakan nomor HP atau email yang didaftarkan saat pengajuan.</small>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Lacak Permohonan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
