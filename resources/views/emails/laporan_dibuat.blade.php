@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
                <span class="label statuslabel label-info" style="float: right;">Laporan Udara</span>
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $user->message !!}</p>
            <br>
            Laporan Udara telah dilengkapkan oleh {{ $created_by->nama }}, laporan boleh disemak dibawah :
            <br>
            <br>
                <a href="{{ route('laporan_udara.show', $id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Laporan Udara</a>
        </div>
    </div>
@endsection
