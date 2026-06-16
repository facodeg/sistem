@extends('template.login_layouts')
@section('content')
<div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
        <!-- Forgot Password -->
        <div class="card px-sm-6 px-0">
            <div class="card-body">
                <!-- Logo -->
                <div class="app-brand justify-content-center">
                    <span class="app-brand-logo demo">
                        <img class="w-px-150 h-px-150" src="{{ asset('backend/assets/img/icons/misc/email-verification.png') }}"
                            alt="logo">
                    </span>
                </div>
                <!-- /Logo -->
                <h4 class="mb-1">VERIFIKASI EMAIL 🔒</h4>
                <p class="mb-6">Masukan alamat email yang aktif</p>
                <form id="form-send-email-otp" class="mb-6 fv-plugins-bootstrap5 fv-plugins-framework" method="POST">
                    @csrf
                    <div class="mb-6 form-control-validation fv-plugins-icon-container">
                        <label for="email" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter your email"
                            autofocus="" required>
                        <div
                            class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                    </div>
                    <button type="submit" id="btn-send-email" class="btn btn-primary d-grid w-100">Kirim</button>
                </form>
                <div class="text-center">
                    <a href="{{ route('vendor.login.index') }}" class="d-flex justify-content-center">
                        <i class="icon-base bx bx-chevron-left scaleX-n1-rtl me-1"></i>
                        Back to login
                    </a>
                </div>
                <div class="divider my-6">
                    <div class="divider-text"><i class="bx bx-check-shield"></i></div>
                </div>

                <div class="d-flex justify-content-between">
                    <span>IP Address: </span>
                    <span >{{ $ip }}</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Kordinat:</span>

                    <span style="font-size:12px;" id="locationStatus"> -- Aktifkan Gps --</span>

                </div>
            </div>
        </div>
        <!-- /Forgot Password -->
    </div>
</div>
<script type="text/javascript">
        $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });
            $(document).ready(function() {
                var kordinat = "";
                cekGpsSetup();
                function cekGpsSetup() {
                    // Check if geolocation is supported by the browser
                    if ("geolocation" in navigator) {
                    // Prompt user for permission to access their location
                        navigator.geolocation.getCurrentPosition(
                            // Success callback function
                            (position) => {
                            // Get the user's latitude and longitude coordinates
                            const lat = position.coords.latitude;
                            const lng = position.coords.longitude;

                            // Do something with the location data, e.g. display on a map
                            console.log(`Latitude: ${lat}, longitude: ${lng}`);
                            $("#locationStatus").html(lat + "," + lng);
                            kordinat = lat + "," + lng;
                            },
                            // Error callback function
                            (error) => {
                            // Handle errors, e.g. user denied location sharing permissions
                            switch(error.code) {
                                case error.PERMISSION_DENIED:
                                    $('#locationStatus').text("User Menolak Permintaan Lokasi.");
                                    break;
                                case error.POSITION_UNAVAILABLE:
                                    $('#locationStatus').text("Lokasi Tidak Tersedia. Mohon Aktifkan GPS.");
                                    break;
                                case error.TIMEOUT:
                                    $('#locationStatus').text("Waktu Permintaan Lokasi Habis.");
                                    break;
                                case error.UNKNOWN_ERROR:
                                    $('#locationStatus').text("Terjadi Kesalahan Tidak Dikenal.");
                                    break;
                            }
                            }
                        );
                    } else {
                    // Geolocation is not supported by the browser
                    console.error("Geolocation is not supported by this browser.");
                    }
                }
        $("#form-send-email-otp").submit(function(e) {
            e.preventDefault();
            if ($('#form-send-email-otp').valid()) {
                var formData = new FormData(this);
                if(kordinat ===""){
                    Swal.fire({
                                position: 'center',
                                icon: 'warning',
                                title: "Galat..",
                                text: "Silahkan Aktifkan GPS Untuk Verifikasi Lokasi Anda",
                                confirmButtonText: "Tutup",
                                focusConfirm: true,
                            }).then((result) => {
                                if (result.value) {
                                    swal.close();
                                }
                            });
                    return;
                }else{
                formData.append('kordinat', kordinat);
                $("#btn-send-email").attr('disabled', 'disabled');
                $("#btn-send-email").text('sending...');
                $.ajax({
                    type: 'POST',
                    url: "{{ route('student.send.email.otp') }}",
                    data: formData,
                    cache: false,
                    contentType: false,
                    processData: false,
                    success: (data) => {
                        if(data.error == true){
                            Swal.fire({
                                position: 'center',
                                icon: 'warning',
                                title: "Galat..",
                                text: data.message,
                                confirmButtonText: "Tutup",
                                focusConfirm: true,
                            }).then((result) => {
                                if (result.value) {
                                    location.reload();
                                }
                            });
                            return;
                        }else {
                            this.reset();
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Berhasil Mengirim Kode OTP',
                                showConfirmButton: false,
                                timer: 1500
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('vendor.form.verifikasi.otp') }}";
                            }, 1600);
                        }

                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
                }
            }
        });

            });
</script>
@endsection()
