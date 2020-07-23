@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $name }}</span>
                <span class="label statuslabel label-success" style="float: right;">Kata Laluan</span>
        </div>
        <div id="content-body" class="table-responsive">
            <br>
            Anda telah memohon penetapan semula kata laluan, sila tekan butang dibawah untuk teruskan proses penetapan semula kata laluan.
            <br>
            <br>
            <a href="{{ $reset_url }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Tukar Kata Laluan</a>
        </div>
    </div>
@endsection
