@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
            @if ($status == 0)
                <span class="label statuslabel label-danger" style="float: right;">Penugasan Pesawat Baru</span>
            @elseif ($status == 1)
                <span class="label statuslabel label-info" style="float: right;">Penugasan Pesawat Lulus</span>
            @elseif ($status == 2)
                <span class="label statuslabel label-danger" style="float: right;">Penugasan Pesawat Tidak Lulus</span>
            @endif
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $user->message !!}</p>
            @if ($status == 0)
                Status Penugasan Pesawat: Baru 
            @elseif ($status == 1)
                Status Penugasan Pesawat: Lulus 
            @elseif ($status == 2)
                Status Penugasan Pesawat: Tidak Lulus 
            @endif
            <br>
            <br>
            Penugasan Pesawat boleh disemak di bawah:
            <br>
            <br>
            <a href="{{ route('penugasan_pesawat.show', $permohonan->id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Semak Penugasan Pesawat</a>
        </div>
    </div>
@endsection
