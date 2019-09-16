@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
            @if ($permohonan->status == 0)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Baru</span>
            @elseif ($permohonan->status == 1)
                <span class="label statuslabel label-warning" style="float: right;">Permohonan Sokong</span>
            @elseif ($permohonan->status == 2)
                <span class="label statuslabel label-info" style="float: right;">Permohonan Peraku</span>
            @elseif ($permohonan->status == 3)
                <span class="label statuslabel label-success" style="float: right;">Permohonan Lulus</span>
            @elseif ($permohonan->status == 4)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Batal</span>
            @elseif ($permohonan->status == 5)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Tidak Disokong</span>
            @endif
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $user->message !!}</p>
            @if ($permohonan->status == 0)
                Status: Baru 
            @elseif ($permohonan->status == 1)
                Status: Sokong 
            @elseif ($permohonan->status == 2)
                Status: Peraku 
            @elseif ($permohonan->status == 3)
                Status: Lulus 
            @elseif ($permohonan->status == 4)
                Status: Batal 
            @elseif ($permohonan->status == 5)
                Status: Tidak Sokong
            @endif
            <br>
            Permohonan boleh disemak di bawah:
            <br>
            <br>
            <a href="{{ route('permohonan.show', $permohonan->id) }}" class="btn btn-success" target="_blank" style="text-decoration: none;
color: white;">Semak Permohonan</a>
        </div>
    </div>
@endsection
