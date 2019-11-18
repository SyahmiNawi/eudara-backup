@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
                <span class="label statuslabel label-info" style="float: right;">Permohonan Selesai</span>
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $user->message !!}</p>
            Status: Selesai
            <br>
            <br>
            Permohonan telah selesai, anda dikehendaki untum membuat laporan, laporan boleh dibuat dibawah :
            <br>
            <br>
            @if ($type == 1)
                <a href="{{ route('laporan_udara.show', $id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Laporan Udara</a>
                
            @endif
            @if ($type == 2)
                <a href="{{ route('laporan_darat.show', $permohonan->id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
    color: white;">Laporan Darat</a>
            @endif
        </div>
    </div>
@endsection
