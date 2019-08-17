@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>Hi, {{ $input['username'] }}</span>
            <span class="label statuslabel label-success" style="float: right;">Welcome</span>
        </div>
        <div id="content-body" class="table-responsive">
            <p>You have been invited to MyPesara CMS, please login using these credentials : </p>
            <br />
            <table class="table">
                <tr>
                    <td style="font-weight: bold">E-Mail</td>
                    <td>:</td>
                    <td>{{ $input['email'] }}</td>
                </tr>
                <tr>
                    <td style="font-weight: bold">Password</td>
                    <td>:</td>
                    <td >{{ $input['password'] }}</td>
                </tr>
            </table>
            <br>
            <a href="{{ route('login') }}" class="btn btn-info" target="_blank" style="text-decoration: none;
color: white;">Login Here</a>
        </div>
    </div>
@endsection