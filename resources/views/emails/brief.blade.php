@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
                <span class="label statuslabel label-success" style="float: right;">Mision Brief</span>
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $user->message !!}</p>
            <br>
            <br>
            Mission Brief boleh disemak di bawah:
            <br>
            <br>
            <a href="{{ route('mission_brief.create', $id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Semak Mission Brief</a>
        </div>
    </div>
@endsection
