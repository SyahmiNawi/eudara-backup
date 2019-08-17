@extends('auth.layouts.app')

@section('styles')
    <style>
        .card-error {
            animation: shake 1s cubic-bezier(.36,.07,.19,.97) both;
            transform: translate3d(0, 0, 0);
            backface-visibility: hidden;
            perspective: 1000px;
        }
        @keyframes shake {
            10%, 90% {
                transform: translate3d(-1px, 0, 0);
            }

            20%, 80% {
                transform: translate3d(2px, 0, 0);
            }

            30%, 50%, 70% {
                transform: translate3d(-4px, 0, 0);
            }

            40%, 60% {
                transform: translate3d(4px, 0, 0);
            }
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-6 offset-md-3 col-sm-12">
            <div class="card card-shadow-bottom {{ $errors->has('email') ? 'card-error' : '' }}">
                <div class="card-body">
                    <h4 class="text-center" style="margin-bottom: 20px;">Login</h4>
                    <form class="login-form" role="form" method="POST" action="{{ route('login') }}">
                        {{ csrf_field() }}

                        <div class="form-group" >
                            <input id="email"  placeholder="Email" type="email" class="form-control" name="email" value="{{ old('email') }}" required autofocus>
                        </div>
                        <div class="form-group">
                            <input id="password" placeholder="Password" type="password" class="form-control" name="password" required>
                        </div>

                        <button type="submit" class="btn btn-primary pull-right">Login</button>
                        <div style="margin-top: 10px; padding-top: 10px;" >
                            <a href="{{ route('password.request') }}">Forgot Your Password?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
