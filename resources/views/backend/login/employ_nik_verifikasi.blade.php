@extends('template.login_layouts')
@section('content')
    <!-- Content -->

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <div class="authentication-inner">
                <!-- Register -->
                <div class="card">
                    <div class="card-body">
                        <div class="text-center justify-content-center">
                            <span class="app-brand-logo demo mb-2">
                                    <img class="w-px-100 h-auto rounded-circle" src="{{ asset('backend/assets/img/avatars/employ.png') }}" alt="img-logo">
                            </span>
                            <p class="mb-4 mt-4">VERIFIKASI AKUN PEGAWAI</p>
                        </div>
                        @include('flash::message')
                        <form method="POST" action="{{ route('employ.cek.nip') }}" id="form-cek-nip">
                            @csrf
                            <div class="mb-3">
                                <label for="nip" class="form-label">Masukan identitas pegawai NIP/NIPB/NRPTT</label>
                                <input type="number" class="form-control" id="nip" name="nip" maxlength="19"
                                    placeholder="196404031988032007" title="Four digit number" autofocus required />
                                <span class="text-bg-danger">{{ $errors->first('nip') }}</span>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    placeholder="Email sebagai username" required />
                                <span class="text-bg-danger">{{ $errors->first('email') }}</span>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary d-grid w-100" id="btn-cek-nip" type="submit">KIRIM</button>
                            </div>
                        </form>
                        <div class="text-center">
                                <a href="{{ route('admin.login') }}" class="d-flex justify-content-center">
                                    <i class="icon-base bx bx-chevron-left scaleX-n1-rtl me-1"></i>
                                    Back to login
                                </a>
                            </div>
                    </div>
                </div>
                <!-- /Register -->
            </div>
        </div>
    </div>

    <!-- / Content -->
<script type="text/javascript">
        $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).ready(function() {
               /*  $('#form-cek-nip').submit(function(e) {
                    $("#btn-cek-nip").attr('disabled', 'disabled');
                    $("#btn-cek-nip").text('sending...');
                }); */


            });
</script>
@endsection()
