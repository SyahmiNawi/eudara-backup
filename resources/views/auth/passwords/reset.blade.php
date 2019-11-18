@extends('auth.layouts.app')

@section('styles')
    <style>
        .content-login {
            height: 350px !important;
        }
    </style>
@endsection

@section('content')
<div class="content-login">
    <div class="title">Tetapan Semula Kata Laluan</div>
    <div>
        <form method="POST" action="{{ route('password.request') }}" aria-label="{{ __('Reset Password') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ $email ?? old('email') }}" required autofocus placeholder="Email">
            <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required placeholder="Kata laluan baru">
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required placeholder="Sahkan kata laluan baru">
            <button type="submit" class="btn btn-primary" >Tukar Kata Laluan</button>
            <br>
                <a href="{{ route('login')}}">Kembali ke Log Masuk</a>
        </form>
    </div>
</div>
@endsection
