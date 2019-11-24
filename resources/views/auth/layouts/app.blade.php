<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{asset('img/apple-icon.png')}}">
    <link rel="icon" type="image/png" href="{{asset('img/logosmall.png')}}">
    <title>
    Sistem eUdara | Sistem Permohonan Bantuan Udara
    </title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,600,700,800" rel="stylesheet" />
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('css/bootstrap.min.css')}}">
    <!-- Custom CSS -->
    <link rel="stylesheet" type="text/css" href="{{asset('css/custom.css')}}">
    <link href="{{ asset('material-pro/plugins/toastr/css/toastr.min.css') }}" rel="stylesheet">
    @yield('styles')

    @include('layouts.support-ie')

    <style type="text/css">
        @import url(https://fonts.googleapis.com/css?family=Dosis:300|Lato:300,400,600,700|Roboto+Condensed:300,700|Open+Sans+Condensed:300,600|Open+Sans:400,300,600,700|Maven+Pro:400,700);
        @import url("https://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css");
        * {
            -moz-box-sizing: border-box;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
        }
        
        body {
            font-family: Poppins,sans-serif;
            color: White;
            font-smoothing: antialiased;
        }

        a {
            color: #BBB;
        }

        html { 
            background: url("{{ asset('img/login_2.jpg') }}") no-repeat center bottom fixed; 
            -webkit-background-size: cover;
            -moz-background-size: cover;
            -o-background-size: cover;
            background-size: cover;
        }
    </style>
</head>

<body class="fix-header fix-sidebar">
@include('layouts.preloader')
<div id="main-wrapper">
    <div class="container">
    @yield('content')
    </div>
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

        @if (session()->has('status'))
        notifySuccess("{{ session()->get('status') }}");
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