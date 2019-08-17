<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Kwap CMS">
    <meta name="generator" content="Content Management System">
    <meta name="author" content="Kwap">
    <meta name="robots" content="index, follow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('material-pro/img/favicon.png') }}">
    <title>{{ config('app.name') }}</title>

    <link href="{{ asset('css/app4.css') }}" rel="stylesheet">
    <link href="{{ asset('material-pro/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet">

    @yield('styles')

    <link href="{{ asset('material-pro/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('material-pro/css/colors/purple-dark.css') }}" id="theme" rel="stylesheet">
    <link href="{{ asset('material-pro/css/custom.css') }}" rel="stylesheet">
    <link href="{{ asset('css/wavebg.css') }}" rel="stylesheet">

    @include('layouts.support-ie')
</head>

<body class="fix-header fix-sidebar card-no-border">
@include('layouts.preloader')
<div id="main-wrapper">
    @include('layouts.header')
    @include('layouts.sidebar')
    <div class="page-wrapper">
        <div>
            @yield('content')
            @include('layouts.right_sidebar')
        </div>
        @include('layouts.footer')
    </div>

    @include('layouts.destroy_modal')

</div>
@include('layouts.session_modal')

<script src="{{ asset('material-pro/js/jquery.min.js') }}"></script>

<!-- Bootstrap tether Core JavaScript -->
<script src="{{ asset('material-pro/plugins/bootstrap/js/popper.min.js') }}"></script>
<script src="{{ asset('material-pro/plugins/bootstrap/js/bootstrap.min.js') }}"></script>

@if( preg_match('~MSIE|Internet Explorer~i', $_SERVER['HTTP_USER_AGENT']) || (strpos($_SERVER['HTTP_USER_AGENT'], 'Trident/7.0; rv:11.0') !== false) || (strpos($_SERVER['HTTP_USER_AGENT'], "Edge") == true) )
    <script src="https://cdn.jsdelivr.net/npm/es6-promise@4/dist/es6-promise.auto.js"></script>
@endif

<script src="{{ asset('material-pro/js/axios.min.js') }}"></script>

<!-- slim scrollbar scrollbar JavaScript -->
<script src="{{ asset('material-pro/js/jquery.slimscroll.js') }}"></script>

<!--Wave Effects -->
<script src="{{ asset('material-pro/js/waves.js') }}"></script>

<!--Menu sidebar -->
<script src="{{ asset('material-pro/js/sidebarmenu.js') }}"></script>
<script src="{{ asset('material-pro/plugins/toastr/js/toastr.min.js') }}"></script>

<!--sticky kit -->
<script src="{{ asset('material-pro/plugins/sticky-kit/sticky-kit.min.js') }}"></script>
<script src="{{ asset('material-pro/plugins/sparkline/jquery.sparkline.min.js') }}"></script>

<!-- Session-timeout-idle -->
<script src="{{ asset('material-pro/plugins/session-timeout/idle/jquery.idletimeout.js') }}"></script>
<script src="{{ asset('material-pro/plugins/session-timeout/idle/jquery.idletimer.js') }}"></script>
<script src="{{ asset('material-pro/plugins/session-timeout/idle/session-timeout-idle-init.js') }}"></script>

<!--Custom JavaScript -->
<script src="{{ asset('material-pro/js/custom.js') }}"></script>
<script src="{{ asset('material-pro/js/notifyalert.js') }}"></script>

@yield('scripts')

<script>
    $().ready(function () {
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