@extends('auth.layouts.app')
@section('content')
    <div class="content-login">
        <div class="title">Sistem Permohonan Bantuan Udara<br>(Sistem eUdara)<br><small>Jabatan Bomba dan Penyelamat Malaysia</small>
        </div>
            <form class="login-form" role="form" method="POST" action="{{ route('login') }}">
            {{ csrf_field() }}
                <input id="email"  placeholder="No. Kad Pengenalan - contoh : 123456789012" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                <input id="password" placeholder="Kata Laluan" type="password" class="form-control" name="password" required>
                <input type="checkbox" id="rememberMe"/>
                <label for="rememberMe"></label><span>Ingat saya</span>
                <button type="submit" class="btn btn-primary">Log Masuk</button>
                <a href="{{ route('password.request') }}">Lupa katalaluan? </a>
            </form>
    </div>
@endsection
