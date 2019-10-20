@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>{{ $user->jawatans->kod }} {{ $user->nama }}</span>
            @if ($permohonan->status == 0)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Baru</span>
            @elseif ($permohonan->status == 1)
                <span class="label statuslabel label-info" style="float: right;">Permohonan Sokong</span>
            @elseif ($permohonan->status == 2)
                <span class="label statuslabel label-info" style="float: right;">Permohonan Peraku</span>
            @elseif ($permohonan->status == 3)
                <span class="label statuslabel label-info" style="float: right;">Permohonan Semakan TKP (O)</span>
            @elseif ($permohonan->status == 4)
                <span class="label statuslabel label-success" style="float: right;">Permohonan Lulus</span>
            @elseif ($permohonan->status == 5)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Tidak Disokong</span>
            @elseif ($permohonan->status == 6)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Tidak Diperaku</span>
            @elseif ($permohonan->status == 7)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Tidak Dilulus</span>
            @elseif ($permohonan->status == 8)
                <span class="label statuslabel label-info" style="float: right;">Permohonan Selesai</span>
            @elseif ($permohonan->status == 9)
                <span class="label statuslabel label-danger" style="float: right;">Permohonan Batal</span>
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
                Status: Semakan TKP (O) 
            @elseif ($permohonan->status == 4)
                Status: Lulus 
            @elseif ($permohonan->status == 5)
                Status: Tidak Sokong
            @elseif ($permohonan->status == 6)
                Status: Tidak Peraku
            @elseif ($permohonan->status == 7)
                Status: Tidak Lulus
            @elseif ($permohonan->status == 8)
                Status: Selesai
            @elseif ($permohonan->status == 9)
                Status: Batal
            @endif
            <br>
            @if ($permohonan->status >= 5 && $permohonan->status != 8)
                {{ $permohonan->ulasan }}
                <br>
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
