@extends('template.login_layouts')
@section('content')
    <script async src="https://www.google.com/recaptcha/api.js"></script>
    <div class="authentication-wrapper authentication-cover">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="app-brand auth-cover-brand gap-2">
            <span class="app-brand-logo demo">
                <img class="w-100" src="{{ asset('frontend/assets/img/copyright/logo-header.png') }}" alt="logo">
            </span>
        </a>
        <!-- /Logo -->
        <div class="authentication-inner row m-0">
            <!-- Left Text -->
            <div class="d-none d-lg-flex col-lg-4 align-items-center justify-content-end p-5 pe-0">
                <div class="w-px-400">
                    <img src="{{ asset('backend/assets/img/illustrations/create-account-light.png') }}" class="img-fluid"
                        alt="multi-steps" width="600" data-app-dark-img="illustrations/create-account-dark.png"
                        data-app-light-img="illustrations/create-account-light.png" style="visibility: visible;">
                </div>
            </div>
            <!-- /Left Text -->
            <!--  Multi Steps Registration -->
            <div class="d-flex col-lg-8 align-items-center justify-content-center authentication-bg p-5">
                <div class="w-px-700">
                    <div id="multiStepsValidation" class="bs-stepper border-none shadow-none mt-5 linear">
                        <div class="bs-stepper-header border-none pt-12 px-0">
                            <div class="step active" data-target="#accountDetailsValidation">
                                <button type="button" class="step-trigger" aria-selected="true">
                                    <span class="bs-stepper-circle"><i class="icon-base bx bx-home"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Akun</span>
                                        <span class="bs-stepper-subtitle">Data Akun Pribadi</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <i class="icon-base bx bx-chevron-right icon-22px"></i>
                            </div>
                            <div class="step" data-target="#personalInfoValidation">
                                <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
                                    <span class="bs-stepper-circle"><i class="icon-base bx bx-user"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Profil</span>
                                        <span class="bs-stepper-subtitle">Data Profil Pribadi</span>
                                    </span>
                                </button>
                            </div>
                            <div class="line">
                                <i class="icon-base bx bx-chevron-right icon-22px"></i>
                            </div>
                            <div class="step" data-target="#optionStatusValidation">
                                <button type="button" class="step-trigger" aria-selected="false" disabled="disabled">
                                    <span class="bs-stepper-circle"><i class="icon-base bx bx-detail"></i></span>
                                    <span class="bs-stepper-label">
                                        <span class="bs-stepper-title">Program</span>
                                        <span class="bs-stepper-subtitle">Partnership atau Event</span>
                                    </span>
                                </button>
                            </div>
                        </div>
                        <div class="bs-stepper-content px-0">
                            <form id="multiStepsForm" onsubmit="return false" method="POST">
                                @csrf
                                <!-- Account Details -->
                                <div id="accountDetailsValidation"
                                    class="content active dstepper-block fv-plugins-bootstrap5 fv-plugins-framework">
                                    <div class="content-header mb-6">
                                        <h4 class="mb-0">Informasi Akun</h4>
                                        <p class="mb-0">Lengkapi data akun E-Office</p>
                                    </div>
                                    <div class="row g-6">
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="namaAkun">Nama Akun</label>
                                            <input type="text" name="namaAkun" id="namaAkun" class="form-control"
                                                placeholder="superman">
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                            </div>
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="emailAkun">Email</label>
                                            <input type="email" name="emailAkun" id="emailAkun" class="form-control"
                                                value="{{ $email ?? '' }}" placeholder="john.doe@email.com"
                                                aria-label="john.doe" readonly>
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                            </div>
                                        </div>
                                        <div
                                            class="col-sm-6 form-password-toggle form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="password">Password</label>
                                            <div class="input-group input-group-merge has-validation">
                                                <input type="password" id="password" name="password" class="form-control"
                                                    placeholder="············" aria-describedby="password2">
                                                <span class="input-group-text cursor-pointer" id="password2"><i
                                                        toggle="#password" style="z-index: 999"
                                                        class="icon-base bx bx-hide show-hide"></i></span>
                                            </div>
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                            </div>
                                        </div>
                                        <div
                                            class="col-sm-6 form-password-toggle form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="confirmPassword">Ulangi Password</label>
                                            <div class="input-group input-group-merge has-validation">
                                                <input type="password" id="confirmPassword" name="confirmPassword"
                                                    class="form-control" placeholder="············"
                                                    aria-describedby="confirmPassword2">
                                                <span class="input-group-text cursor-pointer" id="confirmPassword2"><i
                                                        toggle="#confirmPassword" style="z-index: 999"
                                                        class="icon-base bx bx-hide show-hide"></i></span>
                                            </div>
                                            <div
                                                class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                            </div>
                                        </div>
                                        <div class="col-12 g-6 d-flex justify-content-between">
                                            <button class="btn btn-label-danger btn-batal pr-2"
                                                onclick="window.location.href='{{ route('vendor.form.email.otp') }}'">
                                                <i class="icon-base bx bx-trash icon-sm ms-sm-n2 me-sm-2"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Batal</span>
                                            </button>
                                            <button class="btn btn-primary btn-next">
                                                <span
                                                    class="align-middle d-sm-inline-block d-none me-sm-2 me-0">Next</span>
                                                <i class="icon-base bx bx-right-arrow-alt icon-sm me-sm-n2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Personal Info -->
                                <div id="personalInfoValidation"
                                    class="content fv-plugins-bootstrap5 fv-plugins-framework">
                                    <!--/ Custom Registrasi -->
                                    <div class="content-header mb-6">
                                        <h4 class="mb-0">Data Profil</h4>
                                        <p class="mb-0">Masukan data profil pribadi anda dengan lengkap</p>
                                    </div>
                                    <div class="row g-12">
                                        <div class="col-sm-6">
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="namaLengkap">Nama Lengkap *(gelar)</label>
                                                <input type="text" id="namaLengkap" name="namaLengkap"
                                                    class="form-control multi-steps-nama-lengkap" placeholder="John">
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label col-12" for="optionKelamin">Jenis Kelamin</label>
                                                <div class="form-check form-check-inline mt-3">
                                                    <input class="form-check-input" type="radio" name="optionKelamin"
                                                        id="optionKelaminLaki" value="Laki-Laki">
                                                    <label class="form-check-label" for="optionKelamin">Laki-Laki</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="optionKelamin"
                                                        id="optionKelaminPerempuan" value="Perempuan">
                                                    <label class="form-check-label" for="optionKelamin">Perempuan</label>
                                                </div>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="tempatLahir">Tempat Lahir</label>
                                                <input type="text" id="tempatLahir" name="tempatLahir"
                                                    class="form-control multi-steps-tempat-lahir" placeholder="Bogor">
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="tanggalLahir">Tanggal Lahir</label>
                                                <input type="date" id="tanggalLahir" name="tanggalLahir"
                                                    class="form-control multi-steps-date" placeholder="20-10-1995">
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation">
                                                <label class="form-label" for="phone">No Kontak</label>
                                                <input type="text" id="phone" name="phone"
                                                    class="form-control multi-steps-phone" placeholder="080810009000"
                                                    patern="^\d{10,18}$"
                                                    title="Masukan no kontak yang valid (10-15 digit angka)">
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="alamat">Alamat</label>
                                                <textarea class="form-control multi-steps-alamat" id="alamat" name="alamat" rows="2" resize="none"
                                                    placeholder="Jl. Merdeka No.123"></textarea>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="provinsi">Provinsi</label>
                                                <div class="position-relative">
                                                    <select id="provinsi" name="provinsi" class="form-select">
                                                        <option value="">-- Pilih Provinsi --</option>
                                                        @foreach ($provinsi as $key => $value)
                                                            <option data-id="{{ $key }}"
                                                                value="{{ $value }}">{{ $value }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="kota">Kota</label>
                                                <select id="kota" name="kota" class="form-select">
                                                </select>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="kecamatan">Kecamatan</label>
                                                <select id="kecamatan" name="kecamatan" class="form-select">
                                                </select>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="form-control-validation mb-5">
                                                <label class="form-label" for="kelurahan">Kelurahan</label>
                                                <select id="kelurahan" name="kelurahan" class="form-select">
                                                </select>
                                                <div
                                                    class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback">
                                                </div>
                                            </div>
                                            <div class="row mb-5">
                                                <div class="col-sm-6 form-control-validation">
                                                    <label class="form-label" for="Rt">Rt</label>
                                                    <input type="text" id="Rt" name="Rt"
                                                        class="form-control multi-steps-rt-rw" placeholder="001">
                                                    <span
                                                        class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></span>
                                                </div>
                                                <div class="col-sm-6 form-control-validation">
                                                    <label class="form-label" for="Rw">Rw</label>
                                                    <input type="text" id="Rw" name="Rw"
                                                        class="form-control multi-steps-rt-rw" placeholder="002">
                                                    <span
                                                        class="fv-plugins-message-container fv-plugins-message-container--enabled invalid-feedback"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 d-flex justify-content-between">
                                            <button class="btn btn-label-secondary btn-prev">
                                                <i class="icon-base bx bx-left-arrow-alt icon-sm ms-sm-n2 me-sm-2"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                            </button>
                                            <button class="btn btn-primary btn-next"><span
                                                    class="align-middle d-sm-inline-block d-none me-sm-2 me-0">Next</span>
                                                <i class="icon-base bx bx-right-arrow-alt icon-sm me-sm-n2"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <!-- Tujuan Pendaftaran -->
                                <div id="optionStatusValidation"
                                    class="content fv-plugins-bootstrap5 fv-plugins-framework">
                                    <div class="content-header mb-6">
                                        <h4 class="mb-0">Tentukan Keperluan anda dengan kami</h4>
                                        <p class="mb-0">Pilih status partnership Saat ini</p>
                                    </div>
                                    <!-- Custom plan options -->
                                    <div class="row gap-md-0 gap-4 mb-12">
                                        <div class="col-md">
                                            <div class="form-check custom-option custom-option-icon optionMitra">
                                                <label class="form-check-label custom-option-content" for="optionMitra">
                                                    <span class="custom-option-body">
                                                        <span class="d-block mb-2 h5">Mitra</span>
                                                        <span>Sebagai Perwakilan Organisasi / instansi Tertentu</span>
                                                    </span>
                                                    <input name="customRadioIcon" class="form-check-input" type="radio"
                                                        value="Mitra" id="optionMitra">
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-md">
                                            <div class="form-check custom-option custom-option-icon optionVendor">
                                                <label class="form-check-label custom-option-content" for="optionVendor">
                                                    <span class="custom-option-body">
                                                        <span class="d-block mb-2 h5">Vendor</span>
                                                        <span>Sebagai Perwakilan Perusahaan Kerjasama atau Penawaran </span>
                                                    </span>
                                                    <input name="customRadioIcon" class="form-check-input" type="radio"
                                                        value="Vendor" id="optionVendor">
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="mitra" class="row g-6 mb-6" style="display: none;">
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="nikInstansi">NIK</label>
                                            <input type="number" id="nikInstansi" name="nikInstansi" class="form-control" maxlength="16" placeholder="3201012000000000">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="namaInstansi">Nama Instansi</label>
                                            <input type="text" id="namaInstansi" name="namaInstansi"
                                                class="form-control" placeholder="Badan siber nasional">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="picInstansi">Nama Pic</label>
                                            <input type="text" name="picInstansi" id="picInstansi"
                                                class="form-control" placeholder="R.Surya Saputra">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="bidangInstansi">Bidang Instansi</label>
                                            <input type="text" name="bidangInstansi" id="bidangInstansi" class="form-control"
                                                placeholder="Pertahanan teknologi persandian negara">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="jabatanInstansi">Jabatan Organisasi</label>
                                            <input type="text" name="jabatanInstansi" id="jabatanInstansi"
                                                class="form-control" placeholder="Pro Marketing">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="contactInstansi">Contact Instansi</label>
                                            <input type="number" maxlength="16" name="contactInstansi" id="contactInstansi"
                                                class="form-control"
                                                placeholder="021-01200002">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="alamatInstansi">Alamat Instansi</label>
                                            <textarea class="form-control" id="alamatInstansi" name="alamatInstansi" rows="2" resize="none"
                                                placeholder="Jl. Merdeka No.123"></textarea>
                                        </div>
                                    </div>
                                    <div id="vendor" class="row g-6 mb-6" style="display: none;">
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="nikPerusahaan">NIK</label>
                                            <input type="number" id="nikPerusahaan" name="nikPerusahaan" class="form-control" maxlength="16" placeholder="3201012000000000">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="namaPerusahaan">Nama Perusahaan</label>
                                            <input type="text" id="namaPerusahaan" name="namaPerusahaan"
                                                class="form-control" placeholder="PT.Mirkosoft Indonesia Unggul">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="picPerusahaan">Nama Pic</label>
                                            <input type="text" name="picPerusahaan" id="picPerusahaan" class="form-control"
                                                placeholder="Mark Steav Job">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="bidangPerusahaan">Bidang Perusahaan</label>
                                            <input type="text" name="bidangPerusahaan" id="bidangPerusahaan"
                                                class="form-control"
                                                placeholder="Perusahaan produsen alat canggih kedokteran">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="jabatanPerusahaan">Jabatan Organisasi</label>
                                            <input type="text" name="jabatanPerusahaan" id="jabatanPerusahaan"
                                                class="form-control" placeholder="Pro Marketing">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="contactPerusahaan">Contact Perusahaan</label>
                                            <input type="number" maxlength="16" name="contactPerusahaan" id="contactPerusahaan"
                                                class="form-control"
                                                placeholder="021-01200002">
                                        </div>
                                        <div class="col-sm-6 form-control-validation fv-plugins-icon-container">
                                            <label class="form-label" for="alamatPerusahaan">Alamat Perusahaan</label>
                                            <textarea class="form-control" id="alamatPerusahaan" name="alamatPerusahaan" rows="2" resize="none"
                                                placeholder="Jl. Merdeka No.123"></textarea>
                                        </div>
                                    </div>

                                    <!-- Route Details -->
                                    <div class="content-header mb-6">
                                        <h4 class="mb-0">Program Diklat</h4>
                                        <p class="mb-0">Tentukan salah satu Jenis dan Program Diklat</p>
                                    </div>
                                    <!-- Route Details -->
                                    <div class="row g-6">
                                        <div class="col-md-12 form-control-validation">
                                            <label class="form-label w-100" for="selectJenis">Jenis Kegiatan</label>
                                            <div class="form-group mb-4 has-validation">
                                                <select id="selectJenis" name="selectJenis" class="form-control">
                                                    <option value="">-- Pilih --</option>
                                                    @foreach ($jenis_diklat as $key => $value)
                                                        <option data-id="{{ $key }}" value="{{ $key }}">
                                                            {{ $value }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-12 form-control-validation ">
                                            <label class="form-label w-100" for="selectProgram">Program Diklat</label>
                                            <div class="form-group mb-4 has-validation">
                                                <select id="selectProgram" name="selectProgram" class="form-control">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-6 mb-3">
                                            <div class="g-recaptcha mt-4"
                                                data-sitekey={{ config('services.recaptcha.key') }}>
                                            </div>
                                        </div>
                                        <div class="col-12 mb-3">
                                            <p class="mb-0">Pastikan Data yang anda kirim sudah benar, jika berhasil kamu
                                                akan menerima email, setelah berhasil melakukan login kamu akan di arahkan
                                                untuk melengkapi data yang kami butuhkan</p>
                                        </div>
                                        <div class="col-12 d-flex justify-content-between form-control-validation">
                                            <button class="btn btn-label-secondary btn-prev">
                                                <i class="icon-base bx bx-left-arrow-alt icon-sm ms-sm-n2 me-sm-2"></i>
                                                <span class="align-middle d-sm-inline-block d-none">Previous</span>
                                            </button>
                                            <button type="submit"
                                                class="btn btn-success btn-next btn-submit">Submit</button>
                                        </div>
                                    </div>
                                    <!--/ Details -->
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- / Multi Steps Registration -->
        </div>
    </div>
    <script type="text/javascript">
        var radioanswer;
        var kirimData = false;
        var Provinsi, Kota, Kecamatan, Kelurahan;
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $(document).ready(function() {

            $(".show-hide").click(function() {
                $(this).toggleClass("bx-show");
                var input = $($(this).attr("toggle"));
                if (input.attr("type") == "password") {
                    input.attr("type", "text");
                } else {
                    input.attr("type", "password");
                }
                input.focus();
            });

            $('input[type=radio][name=customRadioIcon]').on('change', function() {
                radioanswer = $('input[name=customRadioIcon]:checked').val();
                if (radioanswer === 'Mitra') {
                    $('#mitra').find('input').prop('required', true);
                    $('#mitra').find('textarea').prop('required', true);

                    $('#vendor').find('input').prop('required', false);
                    $('#vendor').find('textarea').prop('required', false);

                    kirimData = true;
                    $('#mitra').show();
                    $('#vendor').hide();

                    $(".optionMitra").addClass('checked');
                    $(".optionVendor").removeClass('checked');
                } else if (radioanswer === 'Vendor') {
                    $('#vendor').find('input').prop('required', true);
                    $('#vendor').find('textarea').prop('required', true);

                    $('#mitra').find('input').prop('required', false);
                    $('#mitra').find('textarea').prop('required', false);
                    kirimData = true;

                    $('#vendor').show();
                    $('#mitra').hide();

                    $(".optionVendor").addClass('checked');
                    $(".optionMitra").removeClass('checked');
                }
            });

            $("#provinsi").change(function() {
                var id = $(this).find(':selected').data('id');
                $.ajax({
                    type: "GET",
                    dataType: 'json',
                    url: "{{ url('admin/wilayah/kota') }}/" + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $("#kota").empty();
                        $("#kecamatan").empty();
                        $("#kelurahan").empty();
                        $("#kota").append('<option value="">-- Pilih --</option>');
                        for (var i = 0; i < data.data.length; i++) {
                            $("#kota").append('<option data-id="' + data.data[i].id +
                                '" value="' + data.data[i].name +
                                '">' + data.data[i].name + '</option>');
                        }
                        if (Kota != false) {
                            $("#kota").val(Kota);
                            $("#kota").change();
                        }
                    }
                });
            });

            $("#kota").change(function() {
                var id = $(this).find(':selected').data('id');
                $.ajax({
                    type: "GET",
                    dataType: 'json',
                    url: "{{ url('admin/wilayah/kecamatan') }}/" + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $("#kecamatan").empty();
                        $("#kelurahan").empty();
                        $("#kecamatan").append('<option value="">-- Pilih --</option>');
                        for (var i = 0; i < data.data.length; i++) {
                            $("#kecamatan").append('<option data-id="' + data.data[i].id +
                                '" value="' + data.data[i].name +
                                '">' + data.data[i].name + '</option>');
                        }
                        if (Kecamatan != false) {
                            $("#kecamatan").val(Kecamatan);
                            $("#kecamatan").change();
                        }
                    }
                });
            });

            $("#kecamatan").change(function() {
                var id = $(this).find(':selected').data('id');
                $.ajax({
                    type: "GET",
                    dataType: 'json',
                    url: "{{ url('admin/wilayah/kelurahan') }}/" + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $("#kelurahan").empty();
                        $("#kelurahan").append('<option value="">-- Pilih --</option>');
                        for (var i = 0; i < data.data.length; i++) {
                            $("#kelurahan").append('<option data-id="' + data.data[i].id +
                                '" value="' + data.data[i].name +
                                '">' + data.data[i].name + '</option>');
                        }
                        if (Kelurahan != false) {
                            $("#kelurahan").val(Kelurahan);
                        }
                    }
                });
            });

            $("#selectJenis").change(function() {
                var id = $(this).find(':selected').data('id');
                $.ajax({
                    type: "GET",
                    dataType: 'json',
                    url: "{{ url('student/get/program/diklat') }}/" + id,
                    data: {
                        "_token": "{{ csrf_token() }}",
                    },
                    success: function(data) {
                        $("#selectProgram").empty();
                        $("#selectProgram").append('<option value="">-- Pilih --</option>');
                        for (var i = 0; i < data.data.length; i++) {
                            $("#selectProgram").append('<option data-id="' + data.data[i].id +
                                '" value="' + data.data[i].id +
                                '">' + data.data[i].nama_program + '</option>');
                        }
                    }
                });
            });

            $("#multiStepsForm").submit(function(e) {
                e.preventDefault();
                var recaptchaResponse = grecaptcha.getResponse();
                if (kirimData == true) {
                    if ($('#multiStepsForm').valid()) {
                        if (recaptchaResponse.length > 0) {
                            var formData = new FormData(this);
                            formData.append('kordinat', '{{ $kordinat }}');
                            formData.append('namaProgram', $('#selectProgram option:selected').text());
                            $(".btn-submit").attr('disabled', 'disabled');
                            $(".btn-submit").text('loading...');
                            $.ajax({
                                type: 'POST',
                                url: "{{ route('vendor.save.registrasi') }}",
                                data: formData,
                                cache: false,
                                contentType: false,
                                processData: false,
                                success: (data) => {
                                    if (data.error == true) {
                                        Swal.fire({
                                            position: 'center',
                                            icon: 'warning',
                                            title: "Galat..",
                                            text: data.message,
                                            confirmButtonText: "Tutup",
                                            focusConfirm: true,
                                        }).then((result) => {
                                            if (result.value) {
                                                swal.close();
                                                $(".btn-submit").removeAttr('disabled');
                                                $(".btn-submit").text('Submit');
                                            }
                                        });
                                        return;
                                    } else {
                                        this.reset();
                                        Swal.fire({
                                            position: 'center',
                                            icon: 'success',
                                            title: 'Berhasil Melakukan Registrasi, Silahkan Login',
                                            showConfirmButton: false,
                                            timer: 1500
                                        });
                                        setTimeout(function() {
                                            window.location.href =
                                                "{{ route('login.home') }}";
                                        }, 1600);
                                    }

                                },
                                error: function(data) {
                                    console.log(data);
                                }
                            });
                        } else {
                            Swal.fire({
                                position: 'center',
                                icon: 'warning',
                                title: "Galat..",
                                text: "Ceklis reCAPTCHA verification...",
                                confirmButtonText: "Tutup",
                                focusConfirm: true,
                            }).then((result) => {
                                if (result.value) {
                                    swal.close();
                                }
                            });
                        }
                    }
                }
            });
        });

        document.addEventListener("DOMContentLoaded", function(e) {
            var m = document.querySelector("#multiStepsValidation");
            if (null !== m) {
                var d = m.querySelector("#multiStepsForm");
                let e = d.querySelector("#accountDetailsValidation");
                var c = d.querySelector("#personalInfoValidation"),
                    p = d.querySelector("#optionStatusValidation"),
                    g = [].slice.call(d.querySelectorAll(".btn-next")),
                    d = [].slice.call(d.querySelectorAll(".btn-prev"));
                let n = document.querySelector(".multi-steps-phone"),
                    s = (
                        n && (n.addEventListener("input", e => {
                            e = e.target.value.replace(/\D/g, "");
                            n.value = formatGeneral(e, {
                                blocks: [4, 4, 4, 4],
                                delimiters: [" ", " "]
                            })
                        }), registerCursorTracker({
                            input: n,
                            delimiter: " "
                        })),

                        new Stepper(m, {
                            linear: !0
                        })),
                    l = FormValidation.formValidation(e, {
                        fields: {
                            namaAkun: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan Nama Akun"
                                    },
                                    stringLength: {
                                        min: 6,
                                        max: 30,
                                        message: "Nama Akun harus terdiri dari 6-30 karakter",
                                    },
                                    regexp: {
                                        regexp: /^[a-zA-Z0-9 ]+$/,
                                        message: "Nama Akun hanya boleh terdiri dari huruf dan angka",
                                    },
                                },
                            },
                            emailAkun: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan alamat email",
                                    },
                                    emailAddress: {
                                        message: "Alamat email sama dengan email mendaftar",
                                    },
                                },
                            },
                            password: {
                                validators: {
                                    notEmpty: {
                                        message: "Buat password"
                                    },
                                    regexp: {
                                        regexp: /^(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{6,12}$/,
                                        message: "Panjang minimal 6 karakter, huruf besar &amp; simbol",
                                    },
                                },
                            },
                            confirmPassword: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan ulang password",
                                    },
                                    identical: {
                                        compare: function() {
                                            return e.querySelector(
                                                '[name="password"]'
                                            ).value;
                                        },
                                        message: "Password yang anda masukan tidak sesuai",
                                    },
                                },
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap5: new FormValidation.plugins.Bootstrap5({
                                eleValidClass: "",
                                rowSelector: ".form-control-validation",
                            }),
                            autoFocus: new FormValidation.plugins.AutoFocus(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                        },
                        init: (e) => {
                            e.on("plugins.message.placed", function(e) {
                                e.element.parentElement.classList.contains(
                                        "input-group"
                                    ) &&
                                    e.element.parentElement.insertAdjacentElement(
                                        "afterend", e.messageElement
                                    );
                            });
                        },
                    }).on("core.form.valid", function() {
                        s.next();
                    }),
                    o = FormValidation.formValidation(c, {
                        fields: {
                            namaLengkap: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan nama lengkap anda",
                                    },
                                    stringLength: {
                                        min: 6,
                                        max: 30,
                                        message: "Nama harus terdiri dari 6-30 karakter",
                                    },
                                    regexp: {
                                        regexp: /^[a-zA-Z0-9 ]+$/,
                                        message: "nama user hanya boleh terdiri dari huruf dan angka",
                                    },
                                },
                            },
                            tempatLahir: {
                                validators: {
                                    notEmpty: {
                                        message: "masukan tempat lahir anda"
                                    },
                                    stringLength: {
                                        max: 30,
                                        message: "Minimal terdiri dari 4-30 karakter",
                                    },
                                },
                            },
                            optionKelamin: {
                                validators: {
                                    notEmpty: {
                                        message: "pilih jenis kelamin anda",
                                    },
                                },
                            },
                            tanggalLahir: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan tanggal lahir anda",
                                    },
                                },
                            },
                            alamat: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan alamat lengkap anda",
                                    },
                                },
                            },
                            provinsi: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih provinsi anda",
                                    },
                                },
                            },
                            kota: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih kota anda",
                                    },
                                },
                            },
                            kecamatan: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih kecamatan anda",
                                    },
                                },
                            },
                            kelurahan: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih kelurahan anda",
                                    },
                                },
                            },
                            Rt: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan No RT anda",
                                    },
                                    stringLength: {
                                        min: 3,
                                        max: 3,
                                        message: "Minimal terdiri dari 3 karakter",
                                    },
                                },
                            },
                            Rw: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan No RW anda"
                                    },
                                    stringLength: {
                                        min: 3,
                                        max: 3,
                                        message: "Minimal terdiri dari 3 karakter"
                                    },
                                },
                            },
                            phone: {
                                validators: {
                                    notEmpty: {
                                        message: "Masukan Nomor kontak akif anda",
                                    },
                                },
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap5: new FormValidation.plugins.Bootstrap5({
                                eleValidClass: "",
                                rowSelector: ".form-control-validation",
                            }),
                            autoFocus: new FormValidation.plugins.AutoFocus(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                        },
                    }).on("core.form.valid", function() {
                        s.next();
                    }),
                    u = FormValidation.formValidation(p, {
                        fields: {
                            selectJenis: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih Jenis Diklat",
                                    },
                                },
                            },
                            selectProgram: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih Program Diklat",
                                    },
                                },
                            },
                            customRadioIcon: {
                                validators: {
                                    notEmpty: {
                                        message: "Pilih Salah satu Kategori Kepesertaan Diklat",
                                    },
                                },
                            },
                        },
                        plugins: {
                            trigger: new FormValidation.plugins.Trigger(),
                            bootstrap5: new FormValidation.plugins.Bootstrap5({
                                eleValidClass: "",
                                owSelector: function(e, t) {
                                    switch (e) {
                                        case "namaLengkap":
                                            return ".form-control-validation";
                                        case "phone":
                                            return ".form-control-validation";
                                        default:
                                            return ".row"
                                    }
                                }
                            }),
                            autoFocus: new FormValidation.plugins.AutoFocus(),
                            submitButton: new FormValidation.plugins.SubmitButton(),
                        },
                        init: (e) => {
                            e.on("plugins.message.placed", function(e) {
                                e.element.parentElement.classList.contains(
                                        "input-group"
                                    ) &&
                                    e.element.parentElement.insertAdjacentElement(
                                        "afterend", e.messageElement
                                    );
                            });
                        },
                    }).on("core.form.valid", function() {
                        //alert("Submitted..!!");
                        kirimData = true;
                    });

                g.forEach((e) => {
                    e.addEventListener("click", (e) => {
                        switch (s._currentIndex) {
                            case 0:
                                l.validate();
                                break;
                            case 1:
                                o.validate();
                                break;
                            case 2:
                                u.validate();
                        }
                    });
                }), d.forEach((e) => {
                    e.addEventListener("click", (e) => {
                        switch (s._currentIndex) {
                            case 2:
                            case 1:
                                s.previous();
                        }
                    });
                });
            }
        });
    </script>
@endsection()
