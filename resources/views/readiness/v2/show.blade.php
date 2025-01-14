@extends('layouts.v2.content_readiness')

@section('styles')
<style type="text/css">
    .main-table tr {
        }

    .main-table td {
        border: 1px solid;
        padding-top: 5px;
        padding-bottom: 5px;
        padding-left: 15px;
        padding-right: 15px;
    }
</style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Aircrew Readiness', 'breadcrumbs' => [
        [
            'name' => 'Pengkalan',
            'url' => route('aircrew_readiness.index'),
            'active' => false,
        ],
        [
            'name' => 'List',
            'url' => route('aircrew_readiness.pengkalan', $data->pengkalan_id),
            'active' => false,
        ],
        [
            'name' => 'Detail',
            'url' => "#",
            'active' => true,
        ]
    ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail
                        </div>
                        <div>
                            <a href="{{ route('aircrew_readiness.edit', $data->id) }}" class="btn btn-primary pull-right" id="add-new-user">
                            Kemaskini
                           Aircrew Readiness</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">

                        <div class="col-12">
                            @php
                                $count = count($data->aircraft);
                                if($count > 0){
                                    $width = (string)((72 / $count)) . '%';
                                } else {
                                    $width = '72%';
                                }
                            @endphp
                            <table class="w-100 border main-table">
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
                                    <td width="28%">BOWSER (Aircraft Refueller) </td>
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
                        <div class="col-12">
                            <br>
                            <div class="card mt-5">
                                <div class="card-header card-header-info">
                                    <h4 class="card-title">Aircrew Readiness History</h4>
                                    <p class="card-category">{{ $data->pesawat->nama_pesawat ?? '' }}</p>
                                </div>
                                <div class="card-body">
                                    <div id="pesawatTable"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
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
            get: "{{ route('aircrew_readiness.show', $id) }}",
            show: "{{ route('aircrew_readiness.history', ':id') }}",
        };

        let field = [{
            name: "indexing",
            title: 'No.',
            type: 'number',
            width: '5%',
            filtering: false,
        },{
            name: "created_at",
            title: 'History Date',
            type: "text",
            filtering:false,
            sorting: false,
        },{
            name: "pegawai",
            title: 'Updated By',
            filtering:false,
            sorting: false,
            type: "text",
            itemTemplate: function(value, item) {
                let pangkat = item?.updated_pegawai?.jawatans?.kod ?? ''
                let name = item?.updated_pegawai?.nama ?? '-'

                return pangkat + ' ' + name
            }
        }];

        new CGrid()
            .setRoute(route)
            .setField(field)
            .canInsert(false)
            .canEdit(false)
            .customEditRow(function(args) {
                window.location = route.show.replace(':id', args.id);
            })
            .init("#pesawatTable");
        });
    </script>
@endsection

