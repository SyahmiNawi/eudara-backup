@extends('layouts.app_new')

@section('styles')
    <style type="text/css">
    	hr {
    		background-color: black !important;
    	}
    </style>
@endsection

@section('content')
	<div class="container-fluid">
    	<div class="row flx-form">
    		<div class="col-md-9">
    			<div class="card">
    				<div class="card-header card-header-primary">
	                  <h4 class="card-title">MISSION BRIEF</h4>
	                  <p class="card-category">{{ $brief->tugas_pesawat->pesawat->nama_pesawat }} - {{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</p>
	                </div>
	                <div class="card-body">
						<div class="row">
							<div class="col-md-12">
								<h4><span class="font-weight-bold">TARIKH</span> : {{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d-m-Y') }}</h4>
								<h4><span class="font-weight-bold">AIM</span> :</h4>
								<span>{{ $brief->aim }}</span>
							</div>
	                    </div>
	                    <hr>
	                    <div class="row">
							<div class="col-md-12">
								<h4>METEOROLOGY</h4>
								<div class="clearfix"> &nbsp;</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>S/Wind : </label>
									<span>{{ $brief->s_wind }}</span>
								</div>
								<div class="form-group">
									<label>VIS : </label>
									<span>{{ $brief->vis }}</span>
								</div>
								<div class="form-group">
									<label>Cloud : </label>
									<span>{{ $brief->cloud }}</span>
								</div>
								<div class="form-group">
									<label>WX : </label>
									<span>{{ $brief->wx }}</span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Temp : </label>
									<span>{{ $brief->temp }}</span>
								</div>
								<div class="form-group">
									<label>QNH : </label>
									<span>{{ $brief->qnh }}</span>
								</div>
								<div class="form-group">
									<label>RWY : </label>
									<span>{{ $brief->rwy }}</span>
								</div>
							</div>
	                    </div>
	                    <hr>
	                    <div class="row">
							<div class="col-md-12">
								<h4>AIRCREW</h4>
								<div class="clearfix"> &nbsp;</div>
							</div>
							<div class="col-md-12">
								<div class="table-responsive">
									<table class="table">
										<thead>
											<tr>
												<th>Bil.</th>
												<th>Kategori</th>
												<th>Nama</th>
												<th>No. Badan</th>
												<th>Catatan</th>
											</tr>
										</thead>
										<tbody>
											<tr>
												<td width="5%">1</td>
												<td width="20%">PIC</td>
												<td width="30%">{{ $brief->tugas_pesawat->pegawai->nama ?? '-' }} ( {{ $brief->tugas_pesawat->pegawai->jawatans->kod }} )</td>
												<td width="15%">{{ $brief->tugas_pesawat->pegawai->no_badan }}</td>
												<td width="30%">-</td>
											</tr>
											@foreach ($brief->crew as $index => $crew)
											<tr>
												<td width="5%">{{ $index + 2 }}</td>
												<td width="20%">
                                                    @foreach ($crew->user->roles as $index => $role)
                                                        {{ ($index > 0? ', ' : '') . $role->display_name }}
                                                    @endforeach
                                                </td>
												<td width="30%">{{ $crew->user->nama }} ( {{ $crew->user->jawatans->kod }} )</td>
												<td width="15%">{{ $crew->user->no_badan }}</td>
												<td width="30%">{{ $crew->catatan }}</td>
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
								<h4>AIRCRAFT</h4>
								<h6>ISYARAT PANGGILAN</h6>
								<h4>{{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</h4>
								<h6>NAMA PESAWAT</h6>
								<h4>{{ $brief->tugas_pesawat->pesawat->nama_pesawat }}</h4>
								<div class="clearfix"> &nbsp;</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>Fuel : </label>
									<span>{{ $brief->fuel }}</span>
								</div>
								<div class="form-group">
									<label>N/HOURS : </label>
									<span>{{ $brief->n_hours }}</span>
								</div>
								<div class="form-group">
									<label>ROLE : </label>
									<span>{{ $brief->role }}</span>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label>FUEL PUMP : </label>
									<span>{{ $brief->fuel_pump }}</span>
								</div>
								<div class="form-group">
									<label>N/STOP KIT : </label>
									<span>{{ $brief->nstop_kit }}</span>
								</div>
								<div class="form-group">
									<label>TRAVELLER : </label>
									<span>{{ $brief->traveller }}</span>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-md-6">
								<h4>PREPARATION</h4>
								<div class="clearfix"> &nbsp;</div>
								<div class="form-group">
									<label>Task SHEET : </label>
									<span>{{ $brief->task_sheet }}</span>
								</div>
								<div class="form-group">
									<label>MAPS : </label>
									<span>{{ $brief->maps }}</span>
								</div>
								<div class="form-group">
									<label>LOG CARD : </label>
									<span>{{ $brief->log_cards }}</span>
								</div>
								<div class="form-group">
									<label>LOG CARD : </label>
									<span>{{ $brief->f_plan }}</span>
								</div>
							</div>
							<div class="col-md-6">
								<h4>RADIO FREQ</h4>
								<div class="clearfix"> &nbsp;</div>
								<div class="form-group">
									<label>GROUND : </label>
									<span>{{ $brief->ground }}</span>
								</div>
								<div class="form-group">
									<label>AIR : </label>
									<span>{{ $brief->air }}</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>OTHERS : </label>
									<span>{!! $brief->others !!}</span>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-md-6">
								<h4>EXECUTION <br><small>ROUTE AND TASK</small></h4>
								@php
									$lokasi = '';
									foreach ($brief->tugas_pesawat->penugasan_pesawat->departure_arrival as $key => $value) {
										$lokasi = $lokasi . ($key != 0 ? ' - ' : '') . $value->departure_lokasi;
									}
								@endphp
								<div class="form-group">
									<label>DEP : </label>
									<h4>{{ $lokasi }}</h4>
								</div>
								<div class="form-group">
									<label>HEIGHT : </label>
									<span>{{ $brief->height }}</span>
								</div>
								<div class="form-group">
									<label>EET : </label>
									<span>{{ $brief->eet }}</span>
								</div>
							</div>
							<div class="col-md-6">
								<h4>MIN FUEL REQ</h4>
								<div class="clearfix"> &nbsp;</div>
								<div class="form-group">
									<label>START UP + TAXY : </label>
									<span>{{ $brief->start_up }}</span>
								</div>
								<div class="form-group">
									<label>MIN FUEL LDG : </label>
									<span>{{ $brief->min_fuel }}</span>
								</div>
								<div class="form-group">
									<label>LEG FUEL : </label>
									<span>{{ $brief->leg_fuel }}</span>
								</div>
								<div class="form-group">
									<label>15 % DIVERSION : </label>
									<span>{{ $brief->diversion }}</span>
								</div>
								<div class="form-group">
									<label>TOTAL AVAIL : </label>
									<span>{{ $brief->total_avail }}</span>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-md-6">
								<h4>A.U.W CALCULATION</h4>
								<div class="clearfix"> &nbsp;</div>
								<div class="form-group">
									<label>BASIC WT : </label>
									<span>{{ $brief->basic_wt }}</span>
								</div>
								<div class="form-group">
									<label>CREW WT + PAX : </label>
									<span>{{ $brief->crew_wt }}</span>
								</div>
								<div class="form-group">
									<label>EQPT WT : </label>
									<span>{{ $brief->eqpt_wt }}</span>
								</div>
								<div class="form-group">
									<label>OPR WT : </label>
									<span>{{ $brief->opr_wt }}</span>
								</div>
								<div class="form-group">
									<label>FUEL WT : </label>
									<span>{{ $brief->fuel_wt }}</span>
								</div>
								<div class="form-group">
									<label>PAY LOAD : </label>
									<span>{{ $brief->payload }}</span>
								</div>
								<div class="form-group">
									<label>CRT SPEED : </label>
									<span>{{ $brief->crt_speed }}</span>
								</div>
								<div class="form-group">
									<label>PWR MARGIN : </label>
									<span>{{ $brief->pwd_margin }}</span>
								</div>
							</div>
							<div class="col-md-6">
								<h4>SAFETY ALTITUDE</h4>
								<div class="clearfix"> &nbsp;</div>
								<div class="form-group">
									<label>HIGHEST OBS : </label>
									<span>{{ $brief->highest_obs }}</span>
								</div>
								<div class="form-group">
									<label>+ 10% : </label>
									<span>{{ $brief->ten_percent }}</span>
								</div>
								<div class="form-group">
									<label>+ 1500 FT : </label>
									<span>{{ $brief->fifteen_thousand }}</span>
								</div>
								<div class="form-group">
									<label>= SAFETY ALT : </label>
									<span>{{ $brief->safety_alt }}</span>
								</div>
							</div>
						</div>
						<hr>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label>EMERGENCIES : </label>
									<span>{!! $brief->emergencies !!}</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>AIRMANSHIP : </label>
									<span>{!! $brief->airmanship !!}</span>
								</div>
							</div>
							<div class="col-md-12">
								<div class="form-group">
									<label>NOTAM : </label>
									<span>{!! $brief->notam !!}</span>
								</div>
							</div>
						</div>
	                </div>
    			</div>
    		</div>
    		<div class="col-md-3">
	        	<div class="card">
	        		<div class="card-body">
	        			<h6 class="card-title">No. Rujukan</h6>
					    <h4 class="card-subtitle mb-2 text-muted text-success">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</h4>
					    <h6 class="card-title">Status</h6>
						@if ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 0)
						    <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 1)
						    <h4 class="card-subtitle mb-2 text-muted text-warning">Sokongan 1</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 2)
						    <h4 class="card-subtitle mb-2 text-muted text-warning">Peraku</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 3)
						    <h4 class="card-subtitle mb-2 text-muted text-warning">Semakan TKP (O)</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 4)
						    <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 5)
						    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 6)
						    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 7)
						    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 8)
						    <h4 class="card-subtitle mb-2 text-muted text-primary">Selesai</h4>
						@elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 9)
						    <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
						@endif
	        			<h6 class="card-title">Pemohon</h6>
					    <h4 class="card-subtitle mb-2 text-muted">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->agensi->nama }} {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->negeri->negeri  }}</h4>
					    <h6 class="card-title">Pegawai Memohon</h6>
					    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->pemohon->jawatans->kod }} {{$brief->tugas_pesawat->penugasan_pesawat->permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->
					    <hr>
					    @permission('update_brief')
					    <a href="{{ route('mission_brief.edit', $brief->id) }}">
					    	<button type="button" class="btn btn-warning btn-block">KEMASKINI MISSION BRIEF</button>
					    </a>
					    @endpermission
						@permission('create_laporan_udara')
					    <a href="{{ route('laporan_udara.show', $brief->id) }}">
					    	<button type="button" class="btn btn-success btn-block">LAPORAN UDARA {{ $brief->tugas_pesawat->pesawat->nama_pesawat }}</button>
					    </a>
					    @endpermission
					    <a href="{{ route('mission_brief.print', $brief->id) }}" target="_blank">
	        				<button type="button" class="btn btn-info btn-block">CETAK</button>
	        			</a>
					    <hr>
					    @permission('papar_permohonan')
					    <a href="{{ route('permohonan.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
					    @endpermission
					    @permission('papar_penugasan')
					    <a href="{{ route('penugasan_pesawat.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Penugasan Pesawat</button></a>
					    @endpermission
					    @permission('papar_passenger')
					    <a href="{{ route('passenger_manifest.index', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id) }}">
					    	<button type="button" class="btn btn-default btn-block btn-sm">Passenger Manifest</button>
						</a>
						@endpermission
{{-- 						<a href="{{ route('casualty_manifest.index', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id) }}">
					    	<button type="button" class="btn btn-default btn-block btn-sm">Casualty Manifest</button>
						</a> --}}
						@permission('maklumbalas')
					    <a href="{{ route('maklumbalas.list', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id )}}">
					    	<button type="button" class="btn btn-default btn-block btn-sm">Maklumbalas</button>
						</a>
						@endpermission
	        		</div>
	        	</div>
	        	<div class="card">
	        		<div class="card-body">
	        			<h6 class="card-title">Log</h6>
	        			<div class="text-center">
	        				<button class="btn btn-positive" id="logs">CETAK</button>
	        			</div>
	        			<br>
	        			@foreach ($logs as $log)
	        				<p>{{  \Carbon\Carbon::parse($log->created_at)->format('Y/m/d H:i') }}<br>
	        				<span class="text-muted">{{ $log->message }} {{$log->user->current_role }} {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span></p>
	        			@endforeach
	        		</div>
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
