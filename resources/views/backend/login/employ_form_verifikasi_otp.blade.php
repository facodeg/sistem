@extends('template.login_layouts')
@section('content')
<div class="authentication-wrapper authentication-cover">
    <a href="{{ route('beranda') }}" class="app-brand auth-cover-brand gap-2">
        <span class="app-brand-logo demo">
            <img class="w-100" src="{{ asset('frontend/assets/img/copyright/logo-header.png') }}" alt="logo">
        </span>
    </a>
    <div class="authentication-inner row m-0">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-7 col-xl-8 align-items-center p-5">
            <div class="w-100 d-flex justify-content-center">
                <img src="{{ asset('backend/assets/img/illustrations/girl-with-laptop-light.png') }}" class="img-fluid scaleX-n1-rtl" alt="Login image" width="700" data-app-dark-img="illustrations/girl-verify-password-dark.png" data-app-light-img="illustrations/girl-verify-password-light.png" style="visibility: visible;">
            </div>
        </div>
        <!-- /Left Text -->

        <!-- Two Steps Verification -->
        <div class="d-flex col-12 col-lg-5 col-xl-4 align-items-center authentication-bg p-sm-12 p-6">
            <div class="w-px-400 mx-auto mt-sm-12 mt-8">
                <h4 class="mb-1">Dua Langkah Verifikasi 💬</h4>
                <p class="text-start mb-6">
                    Kami telah mengirimkan kode verifikasi ke alamat Email Anda. Masukkan kode dari email Anda di kolom di bawah ini..
                    <span class="fw-medium d-block mt-1 text-heading">******@gmail.com</span>
                </p>
                <p class="mb-0">Type your 6 digit security code</p>
                <form id="form-send-verifikasi-otp" method="POST" class="fv-plugins-bootstrap5 fv-plugins-framework">
                    @csrf
                    <div class="mb-6 form-control-validation fv-plugins-icon-container">
                        <div class="auth-input-wrapper d-flex align-items-center justify-content-between numeral-mask-wrapper">
                            <input type="tel" id="otp-1" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" autofocus="" required>
                            <input type="tel" id="otp-2" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" required>
                            <input type="tel" id="otp-3" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" required>
                            <input type="tel" id="otp-4" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" required>
                            <input type="tel" id="otp-5" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" required>
                            <input type="tel" id="otp-6" class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2" maxlength="1" required>
                        </div>
                        <div class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                        </div>
                    </div>
                    <button type="submit" id="btn-send-otp" class="btn btn-primary d-grid w-100 mb-6">Daftar Akun</button>
                    <div class="text-center">
                        Tidak Menerima Kode..?
                        <span id="countdown-timer">120</span> detik
                        <a id="resend-otp-button" href="javascript:void(0);">Kirim Ulang</a>
                    </div>
                    <input type="hidden">
                </form>
                <div class="divider my-6">
                    <div class="divider-text"><i class="bx bx-check-shield"></i></div>
                </div>

                <div class="d-flex justify-content-between">
                    <span>Checking Page: </span>
                    @if($token)
                        <span>valid <i class="bx bx-check-shield text-success"></i> </span>
                    @else
                        <span>no-valid</span>
                    @endif
                </div>
            </div>
        </div>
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
                    $("#location").html(lat + "," + lng);
                    kordinat = lat + "," + lng;
                    },
                    // Error callback function
                    (error) => {
                    // Handle errors, e.g. user denied location sharing permissions
                    console.error("Error getting user location:", error);
                    }
                );
                } else {
                // Geolocation is not supported by the browser
                console.error("Geolocation is not supported by this browser.");
                }
        let countdown = 120; // Initial countdown in seconds
    let timerInterval;

    function startResendTimer() {
        // Disable the button when the timer starts
        $('#resend-otp-button').prop('disabled', true);
        $('#resend-otp-button').hide();
        $('#countdown-timer').text(countdown); // Display initial countdown

        timerInterval = setInterval(function() {
            countdown--;
            $('#countdown-timer').text(countdown);

            if (countdown <= 0) {
                clearInterval(timerInterval); // Stop the timer
                $('#resend-otp-button').show(); // Enable the button
                $('#countdown-timer').hide(); // Ensure it displays 0
                countdown = 120; // Reset countdown for next use
                window.location.href = "{{ route('employ.form.registrasi') }}";
            }
        }, 1000); // Update every 1 second (1000 milliseconds)
    }

    // Call this function when the OTP is sent initially
    startResendTimer();

    // Event listener for the resend button
    $('#resend-otp-button').on('click', function() {
        console.log("Resending OTP...");
        startResendTimer();
    });

        $("#form-send-verifikasi-otp").submit(function(e) {
            e.preventDefault();
            if ($('#form-send-verifikasi-otp').valid()) {
                var formData = new FormData(this);
                $("#btn-send-otp").attr('disabled', 'disabled');
                $("#btn-send-otp").text('sending...');
                formData.append('token', '{{ $token["token"] }}');
                formData.append('kordinat', kordinat);
                formData.append('nip', '{{ $token["nip"] }}');
                formData.append('email', '{{ $token["email"] }}');
                formData.append('passcode', $('#otp-1').val()+$('#otp-2').val()+$('#otp-3').val()+$('#otp-4').val()+$('#otp-5').val()+$('#otp-6').val());
                $.ajax({
                    type: 'POST',
                    url: "{{ route('employ.send.registrasi') }}",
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
                                    $("#btn-send-otp").removeAttr('disabled');
                                    $("#btn-send-otp").text('Kirim');
                                    $('#otp-1').focus();
                                }
                            });
                            return;
                        }else {
                            this.reset();
                            Swal.fire({
                                position: 'center',
                                icon: 'success',
                                title: 'Berhasil Mendaftar Akun Silahkan Cek Email Anda Untuk untuk Login Pertama',
                                showConfirmButton: false,
                                timer: 2500
                            });
                            setTimeout(function() {
                                window.location.href = "{{ route('admin.login') }}";
                            }, 1600);
                        }

                    },
                    error: function(data) {
                        console.log(data);
                    }
                });
            }
        });

            });
</script>
@endsection()
