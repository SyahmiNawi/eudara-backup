@extends('layouts.v2.content_pesawat')

@section('styles')
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }

        table tr td {
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 5px;
            padding-bottom: 5px;
            border: 1px gray solid
        }

        hr {
    		/* background-color: black !important; */
            margin-bottom: 10px !important;
    	}

        .btn-block {
            margin-bottom: 10px;
            display: block;
            width: 100%;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Penugasan Pesawat (Task Order)',
        'description' => 'Penugasan Pesawat (Task Order) Sistem',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('penugasan_pesawat.index'),
                'active' => false,
            ],
            [
                'name' => 'Detail',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row flx-form">
        <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail
                        </div>
                        <div>

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">1. Jenis Penugasan</label>
                            <h3>{{ $penugasan->permohonan->penugasan[0]->kategori }} - {{ $penugasan->permohonan->penugasan[0]->nama_penugasan }}</h3>
                            <h4>{{ $penugasan->laporan_darat == 1? 'Laporan Pasukan Khas Udara Diperlukan' : 'Tiada Laporan Pasukan Khas Udara' }}</h4>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">2. Pesawat</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Pesawat</th>
                                            <th>Isyarat Panggilan</th>
                                            <th>Untuk Pemerhatian</th>
                                            <th>Mission Brief</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($penugasan->pesawat as $index => $pesawat)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="25%">{{ $pesawat->pesawat->nama_pesawat }}</td>
                                                <td width="20%">{{ $pesawat->pesawat->isy_panggilan }}</td>
                                                <td width="20%">{{ $pesawat->pegawai->nama }} </td>
                                                <td width="20%">
                                                @if($penugasan->status == 1)
                                                    @if(isset($pesawat->brief) && $pesawat->brief->new == 1)
                                                        @permission('create_brief')
                                                        <a href="{{ route('mission_brief.show', $pesawat->id )}}"><button style="width: 200px" class="btn btn-info tw-mb-2">Papar Mission Brief</button></a>
                                                        @endpermission
                                                    @else
                                                        @permission('papar_brief')
                                                        <a href="{{ route('mission_brief.create', $pesawat->id )}}"><button style="width: 200px" class="btn btn-success tw-mb-2">Cipta Mission Brief</button></a>
                                                        @endpermission
                                                    @endif
                                                @endif
                                                @permission('crew_brief')
                                                <a href="{{ route('mission_brief.crew', $pesawat->id )}}"><button style="width: 200px" class="btn btn-success">Urus Crew</button></a>
                                                @endpermission
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">3. Departure / Arrival</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Tarikh</th>
                                            <th>Masa</th>
                                            <th>Lokasi/Route</th>
                                            <th>Pax</th>
                                            <th>Freight</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($penugasan->departure_arrival as $departure_arrival)
                                        <tr>
                                            <td class="align-top">
                                                  {{ $departure_arrival->tarikh }}
                                            </td>
                                            <td>
                                                <span>Door Close : {{ $departure_arrival->departure_dc }}</span>
                                                 <span>Door Open  : {{ $departure_arrival->departure_do }}</span><br>
                                            </td>
                                            <td>
                                                <span>{{ $departure_arrival->departure_lokasi }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $departure_arrival->departure_pax }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $departure_arrival->departure_freight }}</span>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-8">
                            <label class="form-label">4. Catatan</label>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">Maklumat</label>
                            <p>{!!$penugasan->maklumat!!}</p>
                        </div>
                        <br>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Maklumat KPD</th>
                                            <th>Nama Penerima</th>
                                            <th>KTW</th>
                                            <th>Diberitahu oleh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($penugasan->catatan as $catatan)
                                        <tr>
                                            <td>{{ $catatan->maklumat_kpd }}</td>
                                            <td>{{ $catatan->penerima }}</td>
                                            <td>{{ $catatan->kwt }}</td>
                                            <td>{{ $catatan->diberitahu }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">No. Rujukan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{ $penugasan->permohonan->no_permohonan }}</h4>
                    <h6 class="card-title">Status</h6>
                    @if ($penugasan->permohonan->status == 0)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
                    @elseif ($penugasan->permohonan->status == 1)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Sokongan 1</h4>
                    @elseif ($penugasan->permohonan->status == 2)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Peraku</h4>
                    @elseif ($penugasan->permohonan->status == 3)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Semakan TKP (O)</h4>
                    @elseif ($penugasan->permohonan->status == 4)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
                    @elseif ($penugasan->permohonan->status == 5)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
                    @elseif ($penugasan->permohonan->status == 6)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
                    @elseif ($penugasan->permohonan->status == 7)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
                    @elseif ($penugasan->permohonan->status == 8)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Selesai</h4>
                    @elseif ($penugasan->permohonan->status == 9)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
                    @endif
                    <h6 class="card-title">Status Penugasan Pesawat</h6>
                    @if ($penugasan->status == 0)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
                    @elseif ($penugasan->status == 1)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
                    @endif
                    <h6 class="card-title">Pemohon</h6>
                    <h4 class="card-subtitle mb-2 text-muted">{{ $penugasan->permohonan->agensi->nama }} {{ $penugasan->permohonan->negeri->negeri  }}</h4>
                    <h6 class="card-title">Pegawai Memohon</h6>
                    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $penugasan->permohonan->pemohon->jawatans->kod }} {{$penugasan->permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->
                    <hr>
                    @php
                        $user = Auth::user();
                        $data = [];
                        foreach ($user->roles as $key => $value) {
                            array_push($data,$value->name);
                        }
                        $show = false;
                        if ((in_array("ketua_pgou", $data)))
                        {
                            $show = true;
                        }
                    @endphp
                    @permission('lulus_penugasan')
                    @if($penugasan->status == 0 && $show)
                    <a href="{{ route('penugasan_pesawat.lulus', $penugasan->id) }}">
                        <button type="button" class="btn btn-success btn-block">PENGESAHAN</button>
                    </a>
                    <a href="{{ route('penugasan_pesawat.tidak_lulus', $penugasan->id) }}">
                        <button type="button" class="btn btn-danger btn-block">TIDAK SAH</button>
                    </a>
                    @endif
                    @endpermission
                    @permission('update_penugasan')
                    <a href="{{ route('penugasan_pesawat.edit', $penugasan->id) }}">
                        <button type="button" class="btn btn-warning btn-block">KEMASKINI PENUGASAN</button>
                    </a>
                    @endpermission
                    @if($penugasan->permohonan->status == 4 && $penugasan->laporan_darat == 1)
                    @permission('create_laporan_darat')
                    <a href="{{ route('laporan_darat.show', $penugasan->permohonan->id) }}">
                        <button type="button" class="btn btn-success btn-block">LAPORAN PASUKAN KHAS UDARA</button>
                    </a>
                    @endpermission
                    @endif
                    <a href="{{ route('penugasan_pesawat.print', $penugasan->id) }}" target="_blank">
                        <button type="button" class="btn btn-info btn-block">CETAK</button>
                    </a>
                    <hr>
                    @permission('papar_permohonan')
                    <a href="{{ route('permohonan.show', $penugasan->permohonan->id) }}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumat Permohonan</button></a>
                    @endpermission
                    @permission('papar_brief')
                    <a href="{{ route('mission_brief.list', $penugasan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Mission Brief</button></a>
                    @endpermission
                    @permission('papar_passenger')
                    <a href="{{ route('passenger_manifest.index', $penugasan->permohonan->id) }}">
                        <button type="button" class="btn btn-primary btn-block btn-sm">Passenger Manifest</button>
                    </a>
                    @endpermission
                    {{-- <a href="{{ route('casualty_manifest.index', $penugasan->permohonan->id) }}">
                        <button type="button" class="btn btn-primary btn-block btn-sm">Casualty Manifest</button>
                    </a> --}}
                    @permission('maklumbalas')
                    <a href="{{ route('maklumbalas.list', $penugasan->permohonan->id )}}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumbalas</button></a>
                    @endpermission
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Logs</h6>
                    <div class="text-center">
                        <button class="btn btn-primary btn-block" id="logs">CETAK</button>
                    </div>
                    <br>
                    @foreach ($logs as $log)
                        <p class="!tw-mb-2">{{  \Carbon\Carbon::parse($log->created_at)->format('Y/m/d H:i') }}<br>
                        <span class="text-muted">{{ $log->message }}  {{$log->user->current_role }} {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span></p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
<script>
	$('#logs').click(function(){
            var win = window.open("{{ route('permohonan.logs', $penugasan->permohonan->id)}}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });
</script>
@endsection
