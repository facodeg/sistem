<!DOCTYPE html>

<html lang="en" class="light-style layout-navbar-fixed layout-compact layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="/backend/assets/" data-template="vertical-menu-template">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=0.8, maximum-scale=0.8" />
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title> SIPENTA | Dashboard </title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('backend/assets/img/favicon/favicon.png') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/boxicons.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/font/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/fonts/flag-icons.css') }}" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/css/rtl/theme-bordered.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('backend/assets/css/styles.css') }}" />

    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/typeahead-js/typeahead.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/apex-charts/apex-charts.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/@form-validation/form-validation.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.min.css') }}" />

    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/dropzone/css/dropzone.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/bootstrap-tagsinput/dist/bootstrap-tagsinput.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/bootstrap-datetimepicker/css/bootstrap-datetimepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/spinkit/spinkit.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/clock/dist/jquery-clockpicker.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/jquery/css/jquery-ui.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/select2/css/select2.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('backend/assets/vendor/libs/select2/css/select2-bootstrap-5-theme.min.css') }}" />

    <!-- DataTable CSS -->
    <link href="{{ asset('backend/assets/vendor/libs/DataTables/dataTables.bootstrap5.min.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/vendor/libs/DataTables/buttons.bootstrap5.css') }}" rel="stylesheet">
    <link href="{{ asset('backend/assets/vendor/libs/DataTables/dataTables.jqueryui.min.css') }}" rel="stylesheet">

    <!-- Helpers -->
    <script src="{{ asset('backend/assets/vendor/js/helpers.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/js/template-customizer.js') }}"></script>
    <script src="{{ asset('backend/assets/js/config.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/dropzone/js/dropzone.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/jquery/jquery-3.7.1.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/jquery/js/jquery-ui.js') }}"></script>

</head>

<body>

    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Menu -->
            @include('backend.layouts.sidebar')
            <!-- / Menu -->
            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                @include('backend.layouts.headers')
                <div class="content-wrapper">

                    <div class="container-xxl container-p-y">
                        @include('flash::message')

                        @yield('content')
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                            <div class="mb-2 mb-md-0">
                                ©
                                <script>
                                    document.write(new Date().getFullYear());

                                </script>
                                , DIKLAT RSUD LEUWILIANG KAB.BOGOR
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>


    <script src="{{ asset('backend/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/js/bootstrap.bundle.min.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/hammer/hammer.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/typeahead-js/typeahead.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/js/menu.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/DataTables/dataTables.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/buttons.bootstrap5.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/buttons.colVis.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/buttons.print.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/DataTables/jszip.min.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/bootstrap-tagsinput/dist/bootstrap-tagsinput.min.js') }}">
    </script>
    <script src="{{ asset('backend/assets/vendor/libs/bootstrap-datetimepicker/js/bootstrap-datepicker.js') }}">
    </script>
    <script src="{{ asset('backend/assets/vendor/libs/clock/dist/jquery-clockpicker.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/block-ui/block-ui.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/block-ui/extended-ui-blockui.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/popular.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/bootstrap5.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/@form-validation/auto-focus.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/sweetalert2/sweetalert2.js') }}"></script>

    <script src="{{ asset('backend/assets/vendor/libs/ckeditor/ckeditor.js') }}"></script>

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

    <!-- Vendors JS -->
    <script src="{{ asset('backend/assets/vendor/libs/apex-charts/apexcharts.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/jquery-base64/jquery.base64.min.js') }}"></script>
    <script src="{{ asset('backend/assets/vendor/libs/globalize/globalize.js') }}"></script>

    <!-- Main JS -->
    <script src="{{ asset('backend/assets/js/main.js') }}"></script>
    <script src="{{ asset('backend/assets/js/bs-validation.js') }}"></script>

    <!-- Page JS -->
    <script src="{{ asset('backend/assets/vendor/libs/select2/js/select2.full.min.js') }}"></script>
    <script src="{{ asset('backend//assets/vendor/libs/jquery-validation/jquery.validate.js') }}"></script>
    <script src="{{ asset('backend/assets/js/dashboards-analytics.js') }}"></script>

</body>

</html>
