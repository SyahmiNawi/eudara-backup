@extends('auth.layouts.app')

@section('styles')
    <style>
        .content-login {
            height: 340px !important;
        }
    </style>
@endsection

@section('content')
    <div class="content-login">
        <div class="title">Sistem Permohonan Bantuan Udara<br>(Sistem eUdara)<br><small>Jabatan Bomba dan Penyelamat Malaysia</small></div>
            <form method="POST" action="{{ route('password.email') }}" aria-label="{{ __('Reset Password') }}">
            @csrf
                <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required>
                <button type="submit" class="btn btn-primary">
                    {{ __('Send Password Reset Link') }}
                </button>
                <br>
                <a href="{{ route('login')}}">Kembali ke Log Masuk</a>
            </form>
    </div>
@endsection
