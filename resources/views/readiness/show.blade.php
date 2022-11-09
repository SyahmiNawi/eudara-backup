@extends('layouts.app_readiness')

@section('styles')
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }

        tr {
            border: 1px solid;
        }

        td {
            border: 1px solid;
            padding-top: 5px;
            padding-bottom: 5px;
            padding-left: 15px;
            padding-right: 15px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between d-block mb-3">
            <a href="{{ route('aircrew_readiness.index') }}" class="btn btn-info pull-right"
                id="add-new-user">
                Kembali</a>
            <a href="{{ route('aircrew_readiness.edit', $data->id) }}" class="btn btn-primary pull-right"
                id="add-new-user">
                Kemaskini
                Aircrew Readiness</a>
        </div>
        <div class="row">

            <div class="col-10">
                @php
                    $count = count($data->aircraft);
                    if($count > 0){
                        $width = (string)((72 / $count)) . '%';
                    } else {
                        $width = '72%';
                    }
                @endphp
                <table class="w-100 border">
                    <tr>
                        <td width="28%">TARIKH</td>
                        <td colspan="{{$count}}">{{ $data->date ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PANGKALAN</td>
                        <td colspan="{{$count}}">{{ $data->pengkalan->nama ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">KESIAPSIAGAAN</td>
                        <td colspan="{{$count}}">{{ $data->kesiapsiagaan ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>JENIS PESAWAT</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->pesawat->nama_pesawat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>LOKASI TERKINI</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->lokasi_terkini ?? '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>KOMANDER</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->komander) ? $aircraft->komander->jawatans->kod . ' ' . $aircraft->komander->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>1ST PILOT/CO PILOT</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->pilot) ? $aircraft->pilot->jawatans->kod . ' ' . $aircraft->pilot->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>FLIGHT ENGINEER</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->engineer) ? $aircraft->engineer->jawatans->kod . ' ' . $aircraft->engineer->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 1</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm1) ? $aircraft->aqm1->jawatans->kod . ' ' . $aircraft->aqm1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 2</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm2) ? $aircraft->aqm2->jawatans->kod . ' ' . $aircraft->aqm2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB (KETUA)</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->ketua_paskub) ? $aircraft->ketua_paskub->jawatans->kod . ' ' . $aircraft->ketua_paskub->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub1) ? $aircraft->paskub1->jawatans->kod . ' ' . $aircraft->paskub1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub2) ? $aircraft->paskub2->jawatans->kod . ' ' . $aircraft->paskub2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub3) ? $aircraft->paskub3->jawatans->kod . ' ' . $aircraft->paskub3->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($data->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub4) ? $aircraft->paskub4->jawatans->kod . ' ' . $aircraft->paskub4->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI OPERASI</td>
                        <td colspan="{{$count}}">{{ isset($data->pegawai_operasi) ? $data->pegawai_operasi->jawatans->kod . ' ' . $data->pegawai_operasi->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI BERTUGAS / DO</td>
                        <td colspan="{{$count}}">{{ isset($data->pegawai_bertugas) ? $data->pegawai_bertugas->jawatans->kod . ' ' . $data->pegawai_bertugas->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">BOWSER</td>
                        <td colspan="{{$count}}">{{ isset($data->bowser) ? $data->bowser->jawatans->kod . ' ' . $data->bowser->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PGOU/OPSROOM</td>
                        <td colspan="{{$count}}">{{ isset($data->opsroom) ? $data->opsroom->jawatans->kod . ' ' . $data->opsroom->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU CO</td>
                        <td colspan="{{$count}}">{{ isset($data->pemandu) ? $data->pemandu->jawatans->kod . ' ' . $data->pemandu->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU ON-CALL</td>
                        <td colspan="{{$count}}">{{ isset($data->pemandu_oc) ? $data->pemandu_oc->jawatans->kod . ' ' . $data->pemandu_oc->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PENYELIA BERTUGAS</td>
                        <td colspan="{{$count}}">{{ isset($data->pengelia) ? $data->pengelia->jawatans->kod . ' ' . $data->pengelia->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">CATATAN / INFORMASI / NOTAM</td>
                        <td colspan="{{$count}}">{{ $data->catatan ?? '-' }}</td>
                    </tr>
                  </table>
            </div>
            <div class="col-2">
                <div class="bg-white shadow-normal p-3 rounded text-center">
                    <h6 class="text-center">Readiness History</h6>
                    @foreach ($history as $dat)
                    <div class="mt-3">
                        <a href="{{  route('aircrew_readiness.history', $dat->id) }}">{{$dat->date}}
                            <small class="d-block">{{ isset($dat->updated_pegawai) ? 'Updated by ' . $dat->updated_pegawai->nama : 'Updated by -'}}</small>
                        </a>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>

    </script>
@endsection
