<!doctype html>
<html lang="en" class="light-style layout-menu-fixed layout-compact" dir="ltr" data-theme="theme-default" data-assets-path="backend/assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

    <title> MASUK | SIPENTA DPU KAB BOGOR </title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/assets/img/logo-pupr.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/boxicons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/pages/page-auth.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/css/demo.css') }}" />

    <!-- Tema SIPENTA (landing/auth) -->
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/sipenta-style.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/bs-stepper/bs-stepper.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/bootstrap-select/bootstrap-select.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/select2/css/select2.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/@form-validation/form-validation.css') }}" />

    <!-- Helpers -->
    <script src="{{ asset('backend/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('backend/assets/js/config.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/jquery/jquery-3.7.1.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/jquery/js/jquery-ui.js') }}"></script>

    <script async src="https://www.google.com/recaptcha/api.js"></script>
</head>

<body>
    @yield('content')
</body>
<script>
        $(document).ready(function() {
            $('.select2').select2({
                theme: "bootstrap-5"
                , width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style'
                , placeholder: $(this).data('placeholder')
            , });
            $('.modal').on('shown.bs.modal', function(e) {
                $(this).find('.select2').select2({
                    dropdownParent: $(this).find('.modal-content')
                    , theme: "bootstrap-5"
                    , width: $(this).data('width') ? $(this).data('width') : $(this).hasClass(
                        'w-100') ? '100%' : 'style'
                    , placeholder: $(this).data('placeholder')
                , });
            })
        });

</script>
<script src="{{ asset('backend/assets/vendor/libs/popper/popper.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/@algolia/autocomplete-js.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/pickr/pickr.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/hammer/hammer.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/i18n/i18n.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/js/menu.js') }}"></script>

<script src="{{ asset('backend/assets/vendor/libs/cleave-zen/cleave-zen.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/bs-stepper/bs-stepper.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/select2/js/select2.full.min.js') }}"></script>

<script src="{{ asset('backend/assets/vendor/libs/@form-validation/popular.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/jquery-validation/jquery.validate.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/leaflet/leaflet.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/leaflet/leaflet-src.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>
<script src="{{ asset('backend/assets/vendor/libs/leaflet/Control.Geocoder.js') }}"></script>

</html>
