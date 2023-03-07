<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8')}}" />
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('img/apple-icon.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('img/logosmall.png') }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>
        Sistem eUdara - Sistem Permohonan Bantuan Pesawat
    </title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no'
        name='viewport' />
    <!--     Fonts and icons     -->
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700|Roboto+Slab:400,700|Material+Icons" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!-- CSS Files -->
    <link href="{{ asset('css/material-dashboard.css?v=2.1.0') }}" rel="stylesheet" />
    <link href="{{ asset('material-pro/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet">

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <!-- Custom CSS -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" />

    @yield('styles')
</head>

<body class="light-edition" data-logout="{{ route('logout') }}" data-login="{{ route('login') }}">
    <div class="wrapper">
        {{-- start sidebar --}}
        @include('layouts.sidebar_aircraft_maintenance')
        {{-- end sidebar --}}
        <div class="main-panel">

            <!-- Navbar -->
            @include('layouts.navbar')
            @include('layouts.aircraft')
            <!-- End Navbar -->
            <!-- start content -->
            <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        @yield('content')
                    </div>
                </div>
            </div>

            <!-- end content -->
            <!-- start footer -->
            @include('layouts.footer')
            <script>
                const x = new Date().getFullYear();
                let date = document.getElementById('date');
                date.innerHTML = '&copy; ' + x + date.innerHTML;
            </script>
        </div> <!-- close class main-panel in navbar -->
    </div> <!-- close class wrapper in header -->
    @include('layouts.destroy_modal')
    <script src="{{ asset('material-pro/js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/core/popper.min.js') }}"></script>
    <script src="{{ asset('js/core/bootstrap-material-design.min.js') }}"></script>
    <script src="https://unpkg.com/default-passive-events"></script>
    <script src="{{ asset('js/plugins/perfect-scrollbar.jquery.min.js') }}"></script>
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <!--  Google Maps Plugin
<script src="https://maps.googleapis.com/maps/api/js?key=YOUR_KEY_HERE"></script>-->
    <!-- Chartist JS -->
    <script src="{{ asset('js/plugins/chartist.min.js') }}"></script>
    <!--  Notifications Plugin    -->
    <script src="{{ asset('js/plugins/bootstrap-notify.js') }}"></script>
    <!-- Control Center for Material Dashboard: parallax effects, scripts for the example pages etc -->
    {{-- <script src="{{ asset('js/material-dashboard.js?v=2.1.0') }}"></script> --}}
    <!-- Material Dashboard DEMO methods, don't include it in your project! -->
    <script src="{{ asset('js/plugins/bootstrap-datepicker.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
    <script src="{{ asset('material-pro/js/axios.min.js') }}"></script>
    <script src="{{ asset('material-pro/js/custom.js') }}"></script>
    <script src="{{ asset('material-pro/plugins/toastr/js/toastr.min.js') }}"></script>
    <script src="{{ asset('material-pro/js/notifyalert.js') }}"></script>
    {{-- <script src="{{asset('js/plugins/bootstrap-timepicker.js')}}"></script> --}}

    @yield('scripts')
    <script>
        $().ready(function() {
            @if (session()->has('message'))
                notifySuccess("{{ session()->get('message') }}");
            @endif

            @if (isset($errors))
                @foreach ($errors->all() as $error)
                    notifyError("{{ $error }}");
                @endforeach
            @endif
        })
    </script>
</body>

</html>
