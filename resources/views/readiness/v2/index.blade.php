@extends('layouts.v2.content_readiness')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }

        tr, td {
            padding: 5px;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Aircrew Readiness','breadcrumbs' => [
                [
                    'name' => 'Aircraft',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">List of Base</div>
                        <div>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="pengkalanTable"></div>
                </div>
            </div>
            <div class="pengkalan-data" data-pengkalan="{{ json_encode($pengkalans) }}"></div>
        </div>
        @if(isset($utara))
            <div class="col-12 mt-1">
                <h3 class="tw-mb-2">{{ $utara->pengkalan->nama }}</h3>
                @php
                    $count = count($utara->aircraft);
                    if($count > 0){
                        $width = (string)((72 / $count)) . '%';
                    } else {
                        $width = '72%';
                    }
                @endphp
                <table class="w-100 border">
                    <tr>
                        <td width="28%">TARIKH</td>
                        <td colspan="{{$count}}">{{ $utara->date ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PANGKALAN</td>
                        <td colspan="{{$count}}">{{ $utara->pengkalan->nama ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">KESIAPSIAGAAN</td>
                        <td colspan="{{$count}}">{{ $utara->kesiapsiagaan ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>JENIS PESAWAT</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->pesawat->nama_pesawat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>LOKASI TERKINI</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->lokasi_terkini ?? '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>KOMANDER</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->komander) ? $aircraft->komander->jawatans->kod . ' ' . $aircraft->komander->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>1ST PILOT/CO PILOT</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->pilot) ? $aircraft->pilot->jawatans->kod . ' ' . $aircraft->pilot->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>FLIGHT ENGINEER</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->engineer) ? $aircraft->engineer->jawatans->kod . ' ' . $aircraft->engineer->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 1</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm1) ? $aircraft->aqm1->jawatans->kod . ' ' . $aircraft->aqm1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 2</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm2) ? $aircraft->aqm2->jawatans->kod . ' ' . $aircraft->aqm2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB (KETUA)</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->ketua_paskub) ? $aircraft->ketua_paskub->jawatans->kod . ' ' . $aircraft->ketua_paskub->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub1) ? $aircraft->paskub1->jawatans->kod . ' ' . $aircraft->paskub1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub2) ? $aircraft->paskub2->jawatans->kod . ' ' . $aircraft->paskub2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub3) ? $aircraft->paskub3->jawatans->kod . ' ' . $aircraft->paskub3->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($utara->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub4) ? $aircraft->paskub4->jawatans->kod . ' ' . $aircraft->paskub4->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI OPERASI</td>
                        <td colspan="{{$count}}">{{ isset($utara->pegawai_operasi) ? $utara->pegawai_operasi->jawatans->kod . ' ' . $utara->pegawai_operasi->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI BERTUGAS / DO</td>
                        <td colspan="{{$count}}">{{ isset($utara->pegawai_bertugas) ? $utara->pegawai_bertugas->jawatans->kod . ' ' . $utara->pegawai_bertugas->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">BOWSER (Aircraft Refueller) </td>
                        <td colspan="{{$count}}">{{ isset($utara->bowser) ? $utara->bowser->jawatans->kod . ' ' . $utara->bowser->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PGOU/OPSROOM</td>
                        <td colspan="{{$count}}">{{ isset($utara->opsroom) ? $utara->opsroom->jawatans->kod . ' ' . $utara->opsroom->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU CO</td>
                        <td colspan="{{$count}}">{{ isset($utara->pemandu) ? $utara->pemandu->jawatans->kod . ' ' . $utara->pemandu->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU ON-CALL</td>
                        <td colspan="{{$count}}">{{ isset($utara->pemandu_oc) ? $utara->pemandu_oc->jawatans->kod . ' ' . $utara->pemandu_oc->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PENYELIA BERTUGAS</td>
                        <td colspan="{{$count}}">{{ isset($utara->pengelia) ? $utara->pengelia->jawatans->kod . ' ' . $utara->pengelia->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">CATATAN / INFORMASI / NOTAM</td>
                        <td colspan="{{$count}}">{{ $utara->catatan ?? '-' }}</td>
                    </tr>
                  </table>
            </div>
            @endif
            @if(isset($serawak))
            <div class="col-12 mt-1">
                <h3 class="tw-mb-2">{{ $serawak->pengkalan->nama }}</h3>
                @php
                    $count = count($serawak->aircraft);
                    if($count > 0){
                        $width = (string)((72 / $count)) . '%';
                    } else {
                        $width = '72%';
                    }
                @endphp
                <table class="w-100 border">
                    <tr>
                        <td width="28%">TARIKH</td>
                        <td colspan="{{$count}}">{{ $serawak->date ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PANGKALAN</td>
                        <td colspan="{{$count}}">{{ $serawak->pengkalan->nama ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">KESIAPSIAGAAN</td>
                        <td colspan="{{$count}}">{{ $serawak->kesiapsiagaan ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>JENIS PESAWAT</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->pesawat->nama_pesawat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>LOKASI TERKINI</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->lokasi_terkini ?? '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>KOMANDER</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->komander) ? $aircraft->komander->jawatans->kod . ' ' . $aircraft->komander->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>1ST PILOT/CO PILOT</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->pilot) ? $aircraft->pilot->jawatans->kod . ' ' . $aircraft->pilot->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>FLIGHT ENGINEER</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->engineer) ? $aircraft->engineer->jawatans->kod . ' ' . $aircraft->engineer->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 1</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm1) ? $aircraft->aqm1->jawatans->kod . ' ' . $aircraft->aqm1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 2</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm2) ? $aircraft->aqm2->jawatans->kod . ' ' . $aircraft->aqm2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB (KETUA)</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->ketua_paskub) ? $aircraft->ketua_paskub->jawatans->kod . ' ' . $aircraft->ketua_paskub->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub1) ? $aircraft->paskub1->jawatans->kod . ' ' . $aircraft->paskub1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub2) ? $aircraft->paskub2->jawatans->kod . ' ' . $aircraft->paskub2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub3) ? $aircraft->paskub3->jawatans->kod . ' ' . $aircraft->paskub3->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($serawak->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub4) ? $aircraft->paskub4->jawatans->kod . ' ' . $aircraft->paskub4->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI OPERASI</td>
                        <td colspan="{{$count}}">{{ isset($serawak->pegawai_operasi) ? $serawak->pegawai_operasi->jawatans->kod . ' ' . $serawak->pegawai_operasi->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI BERTUGAS / DO</td>
                        <td colspan="{{$count}}">{{ isset($serawak->pegawai_bertugas) ? $serawak->pegawai_bertugas->jawatans->kod . ' ' . $serawak->pegawai_bertugas->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">BOWSER (Aircraft Refueller) </td>
                        <td colspan="{{$count}}">{{ isset($serawak->bowser) ? $serawak->bowser->jawatans->kod . ' ' . $serawak->bowser->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PGOU/OPSROOM</td>
                        <td colspan="{{$count}}">{{ isset($serawak->opsroom) ? $serawak->opsroom->jawatans->kod . ' ' . $serawak->opsroom->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU CO</td>
                        <td colspan="{{$count}}">{{ isset($serawak->pemandu) ? $serawak->pemandu->jawatans->kod . ' ' . $serawak->pemandu->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU ON-CALL</td>
                        <td colspan="{{$count}}">{{ isset($serawak->pemandu_oc) ? $serawak->pemandu_oc->jawatans->kod . ' ' . $serawak->pemandu_oc->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PENYELIA BERTUGAS</td>
                        <td colspan="{{$count}}">{{ isset($serawak->pengelia) ? $serawak->pengelia->jawatans->kod . ' ' . $serawak->pengelia->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">CATATAN / INFORMASI / NOTAM</td>
                        <td colspan="{{$count}}">{{ $serawak->catatan ?? '-' }}</td>
                    </tr>
                  </table>
            </div>
            @endif
            @if(isset($tengah))
            <div class="col-12 mt-1">
                <h3 class="tw-mb-2">{{ $tengah->pengkalan->nama }}</h3>
                @php
                    $count = count($tengah->aircraft);
                    if($count > 0){
                        $width = (string)((72 / $count)) . '%';
                    } else {
                        $width = '72%';
                    }
                @endphp
                <table class="w-100 border">
                    <tr>
                        <td width="28%">TARIKH</td>
                        <td colspan="{{$count}}">{{ $tengah->date ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PANGKALAN</td>
                        <td colspan="{{$count}}">{{ $tengah->pengkalan->nama ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">KESIAPSIAGAAN</td>
                        <td colspan="{{$count}}">{{ $tengah->kesiapsiagaan ?? '-'}}</td>
                    </tr>
                    <tr>
                        <td>JENIS PESAWAT</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->pesawat->nama_pesawat }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>LOKASI TERKINI</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ $aircraft->lokasi_terkini ?? '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>KOMANDER</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->komander) ? $aircraft->komander->jawatans->kod . ' ' . $aircraft->komander->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>1ST PILOT/CO PILOT</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->pilot) ? $aircraft->pilot->jawatans->kod . ' ' . $aircraft->pilot->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>FLIGHT ENGINEER</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->engineer) ? $aircraft->engineer->jawatans->kod . ' ' . $aircraft->engineer->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 1</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm1) ? $aircraft->aqm1->jawatans->kod . ' ' . $aircraft->aqm1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>AQM 2</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->aqm2) ? $aircraft->aqm2->jawatans->kod . ' ' . $aircraft->aqm2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB (KETUA)</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->ketua_paskub) ? $aircraft->ketua_paskub->jawatans->kod . ' ' . $aircraft->ketua_paskub->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub1) ? $aircraft->paskub1->jawatans->kod . ' ' . $aircraft->paskub1->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub2) ? $aircraft->paskub2->jawatans->kod . ' ' . $aircraft->paskub2->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub3) ? $aircraft->paskub3->jawatans->kod . ' ' . $aircraft->paskub3->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td>PASKUB</td>
                        @foreach ($tengah->aircraft as $aircraft )
                            <td width="{{$width}}">{{ isset($aircraft->paskub4) ? $aircraft->paskub4->jawatans->kod . ' ' . $aircraft->paskub4->nama : '-' }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI OPERASI</td>
                        <td colspan="{{$count}}">{{ isset($tengah->pegawai_operasi) ? $tengah->pegawai_operasi->jawatans->kod . ' ' . $tengah->pegawai_operasi->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEGAWAI BERTUGAS / DO</td>
                        <td colspan="{{$count}}">{{ isset($tengah->pegawai_bertugas) ? $tengah->pegawai_bertugas->jawatans->kod . ' ' . $tengah->pegawai_bertugas->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">BOWSER (Aircraft Refueller) </td>
                        <td colspan="{{$count}}">{{ isset($tengah->bowser) ? $tengah->bowser->jawatans->kod . ' ' . $tengah->bowser->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PGOU/OPSROOM</td>
                        <td colspan="{{$count}}">{{ isset($tengah->opsroom) ? $tengah->opsroom->jawatans->kod . ' ' . $tengah->opsroom->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU CO</td>
                        <td colspan="{{$count}}">{{ isset($tengah->pemandu) ? $tengah->pemandu->jawatans->kod . ' ' . $tengah->pemandu->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PEMANDU ON-CALL</td>
                        <td colspan="{{$count}}">{{ isset($tengah->pemandu_oc) ? $tengah->pemandu_oc->jawatans->kod . ' ' . $tengah->pemandu_oc->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">PENYELIA BERTUGAS</td>
                        <td colspan="{{$count}}">{{ isset($tengah->pengelia) ? $tengah->pengelia->jawatans->kod . ' ' . $tengah->pengelia->nama : '-'}}</td>
                    </tr>
                    <tr>
                        <td width="28%">CATATAN / INFORMASI / NOTAM</td>
                        <td colspan="{{$count}}">{{ $tengah->catatan ?? '-' }}</td>
                    </tr>
                  </table>
            </div>
            @endif
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('aircrew_readiness.index') }}",
                pengkalan: "{{ route('aircrew_readiness.pengkalan', ':id') }}",
            };

            let field = [{
                name: "id",
                title: 'Pengkalan',
                type: "select",
                items: $('.pengkalan-data').data('pengkalan'),
                valueField: "Id",
                textField: "Name",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .customEditRow(function(args) {
                    window.location = route.pengkalan.replace(':id', args.id);
                })
                .init("#pengkalanTable");
        });
    </script>
@endsection
