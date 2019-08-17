<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset('material-pro/img/favicon.png')}}">
    <title>{{ config('app.name') }}</title>

    <link href="{{asset('css/app4.css')}}" rel="stylesheet">
    <link href="{{ asset('material-pro/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet">
    <link href="{{ asset('material-pro/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('material-pro/css/colors/blue.css') }}" id="theme" rel="stylesheet">
    @yield('styles')

    @include('layouts.support-ie')

    <style>
        #main-wrapper {
            background: #eef5f9;
            height: 100%;
            position: absolute;
            padding-top: 7%;
            background-image: url("/img/bg-login.png");
            background-position: center;
            background-size: cover;
        }

        .card-shadow-bottom {
            -webkit-box-shadow: 0 16px 20px -4px rgba(50, 50, 50, 0.35);
            -moz-box-shadow:    0 16px 20px -4px rgba(50, 50, 50, 0.35);
            box-shadow:         0 16px 20px -4px rgba(50, 50, 50, 0.35);
            border: 0 !important;
            border-radius: 0 !important;
        }

        .form-control {
            min-height: 50px;
            border-radius: 0 !important;
        }

        .footer {
            left: 0;
            color: white;
            border-top: 0;
            background: transparent;
        }

        .btn-primary {
            background: #3A4FC0;
            border: 1px solid #3A4FC0;
        }
    </style>
</head>

<body class="fix-header fix-sidebar">
@include('layouts.preloader')
<div id="main-wrapper">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center">
                <img src="{{ asset('img/logo-shadow.png') }}" width="100%" style="margin-bottom: 30px; width: 280px;">
            </div>
        </div>
    @yield('content')
    </div>

    <footer class="footer">
        <p class="copyright text-center mb-0">
            <label> Powered By </label><br />
            &copy;
            {{ date('Y') }}
            <a target="_blank" href="http://www.kwap.gov.my/en">Digital Hadith</a>,
            <label class="mb-0">Made with <svg class="heart" style="fill: #e53770; width: 15px; height: 10px;" viewBox="0 0 32 29.6">
                    <path d="M23.6,0c-3.4,0-6.3,2.7-7.6,5.6C14.7,2.7,11.8,0,8.4,0C3.8,0,0,3.8,0,8.4c0,9.4,9.5,11.9,16,21.2
	c6.1-9.3,16-12.1,16-21.2C32,3.8,28.2,0,23.6,0z"/>
                </svg>  by <a target="_blank" href="http://www.teratotech.com/">TERATO</a>
            </label>
        </p>
    </footer>
</div>

<script src="{{ asset('material-pro/js/jquery.min.js') }}"></script>
<!-- Bootstrap tether Core JavaScript -->
<script src="{{ asset('material-pro/plugins/bootstrap/js/popper.min.js') }}"></script>
<script src="{{ asset('material-pro/plugins/bootstrap/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('material-pro/js/axios.min.js') }}"></script>

<script src="{{ asset('material-pro/plugins/toastr/js/toastr.min.js') }}"></script>

<!--Wave Effects -->
<script src="{{ asset('material-pro/js/waves.js') }}"></script>
<script src="{{ asset('material-pro/js/validation.js') }}"></script>
<script src="{{ asset('material-pro/js/notifyalert.js') }}"></script>

@yield('scripts')

<script>
    $().ready(function () {
        $('.form-need-loading').submit(function (e) {
            $(this).find('button[type=submit]').addClass('disabled').attr('disabled', true);
            $(this).find('button[type=submit] .fa-spinner').show();
        });

        @if (session()->has('message'))
        notifySuccess("{{ session()->get('message') }}");
        @endif

        @if (isset($errors))
        @foreach ($errors->all() as $error)
        notifyError("{{ $error }}");
        @endforeach
        @endif

        $(".preloader").fadeOut();

    });

    $("input").not("[type=submit]").jqBootstrapValidation();
</script>

</body>
</html>