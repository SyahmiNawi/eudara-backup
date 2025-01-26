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
        'title' => 'Laporan Operasi Udara',
        'description' => 'Laporan Operasi Udara Sistem',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('laporan_udara.index'),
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
                        <div class="col">
                            <div class="form-group">
                                    <label class="title h5">A. MISSION DETAIL</label>
                            </div>
                            <div class="form-group  tw-mt-5">
                                <h6 class="form-label">1. Nature of Task :</h6>
                                <h4>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->kategori }} - {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->nama_penugasan }}</h4>
                            </div>
                            <div class="form-group  tw-mt-5">
                                <h6 class="form-label">2. Date / Time Commenced :</h6>
                                <h4>{{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->masa_penugasan }}</h4>
                            </div>
                            <div class="form-group  tw-mt-5">
                                <h6 class="form-label">3. Aircraft Registration :</h6>
                                <h4>{{ $brief->tugas_pesawat->pesawat->nama_pesawat }} - {{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</h4>
                            </div>
                            <div class="form-group  tw-mt-5">
                                <h6 class="form-label">4. Pilot in Command / Pic :</h6>
                                <h4>{{ $brief->tugas_pesawat->pegawai->jawatans->kod }} {{ $brief->tugas_pesawat->pegawai->nama }}</h4>
                            </div>
                            <div class="form-group tw-mt-5">
                                <h6 class="form-label">5. List of Crews :</h6>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <tbody>
                                            @foreach ($brief->crew as $crew)
                                                <tr>
                                                    <td>{{ $crew->user->jawatans->kod }} {{ $crew->user->nama }}</td>
                                                    <td>
                                                        @foreach ($crew->user->roles as $index => $role)
                                                            {{ ($index > 0? ', ' : '') . $role->display_name }}
                                                        @endforeach
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="form-group tw-mt-5"><!-- 6. Location of Task : -->
                                <h6 class="form-label">6. Location of Task :</h6>
                                <h4>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->lokasi[0]->lokasi }}</h4>
                            </div>
                            <div class="row pb-3 tw-mt-5">
                                <div class="col-md-12">
                                    <div class="form-group"><!-- 7. Pax Detail : -->
                                        <h6 class="form-label">7. Pax Detail :</h6>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Bomba</label><br>
                                    {{ $brief->laporan_udara->bomba ?? '-' }}
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">MIL</label><br>
                                    {{ $brief->laporan_udara->mil ?? '-' }}
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">POL</label><br>
                                    {{ $brief->laporan_udara->pol ?? '-' }}
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">CIV</label><br>
                                    {{ $brief->laporan_udara->civ ?? '-' }}
                                </div>
                            </div>
                            <div class="form-group tw-mt-5"> <!-- 8. Freight Detail : -->
                                <h6 class="form-label">8. Freight Detail :</h6>
                                {{ $brief->laporan_udara->freight ?? '-' }}
                            </div>
                            <div class="form-group tw-mt-5"> <!-- 9. Total Flying Hours : -->
                                <h6 class="form-label">9. Total Flying Hours :</h6>
                                {{ $brief->laporan_udara->flying_hour ?? '-' }}
                            </div>
                            <div class="form-group tw-mt-5"> <!-- 10. Total Sortie -->
                                <h6 class="form-label">10. Total Sortie :</h6>
                                {{ $brief->laporan_udara->sortie ?? '-' }}
                            </div>
                            <br>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">B. FLIGHT DETAIL</label>
                                <div class="col-md-12 pl-0 pr-0">
                                    <table class="table">
                                        <thead class="text-primary">
                                            <tr>
                                                <th>Actual Date of Departure</th>
                                                <th>Actual Date of Arrival</th>
                                                <th>Flight Hour</th>
                                                <th>Route</th>
                                                <th>No. of Pax</th>
                                                <th>Freight</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        @foreach ($brief->laporan_udara->flight as $element)
                                            <tr>
                                                <td>{{ $element->actual_date }}</td>
                                                <td>{{ $element->actual_time }}</td>
                                                <td>{{ $element->flight_time }}</td>
                                                <td>{{ $element->route }}</td>
                                                <td>{{ $element->pax }}</td>
                                                <td>{{ $element->freight_detail }}</td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">C. OPERATION DETAIL</label>
                            </div>
                            <div class="form-group">
                                <p>{!! $brief->laporan_udara->operation_detail ?? '' !!}</p>
                            </div>
                            <br>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">D. SURVIVOR DETAIL (if any)</label>
                            </div>
                            <div class="form-group">
                                <a class="btn btn-positive" style="width: 400px;" href="{{ route('passenger_manifest.index', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}">PASSENGER MANIFEST
                                </a>
                            </div>
                            <br>
                            <div class="form-group tw-mt-5">
                                <label class="title h5">E. OTHERS</label>
                            </div>
                            <div class="form-group">
                                <p>{!! $brief->laporan_udara->others ?? '' !!}</p>
                            </div>
                            <br>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Pangkalan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{$brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama ?? '-' }}</h4>
                    <h6 class="card-title">No. Rujukan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{$brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</h4>
                    <h6 class="card-title">Tarikh</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d F Y') }}</h4>
                    <hr>
                    @permission('update_laporan_udara')
                    <a href="{{ route('laporan_udara.edit', $brief->laporan_udara->id) }}">
                        <button type="button" class="btn btn-warning btn-block">KEMASKINI LAPORAN UDARA</button>
                    </a>
                    @endpermission
                    <hr>
                    @permission('papar_permohonan')
                    <a href="{{ route('permohonan.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumat Permohonan</button></a>
                    @endpermission
                    @permission('papar_penugasan')
                    <a href="{{ route('penugasan_pesawat.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Penugasan Pesawat</button></a>
                    @endpermission
                    @permission('papar_brief')
                    <a href="{{ route('mission_brief.show', $brief->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Mission Brief</button></a>
                    @endpermission
                    <hr>
                    <a href="{{ route('laporan_udara.cetak', $brief->id) }}" target="_blank"><button type="button" class="btn btn-info btn-block">CETAK<div class="ripple-container"></div></button></a>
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
                        <p class="!tw-mb-2">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}<br>
                            <span class="text-muted">{{ $log->message }} {{ $log->user->current_role }}
                                {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span>
                        </p>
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
            var win = window.open("{{ route('permohonan.logs', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}");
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
