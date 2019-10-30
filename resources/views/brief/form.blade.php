@extends('layouts.app_new')

@section('styles')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
<style type="text/css">
	.select-control {
		height: 36px !important;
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
					<p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
				</div>
				@if(isset($brief))
				{!! Form::model($brief, ['url' => route('mission_brief.update', $brief->id), 'class' => 'form form-need-loading', 'id' => 'form-brief']) !!}
				{{ method_field('PATCH') }}
				@else
				{!!  Form::open(['url' => route('mission_brief.store', $id), 'class' => 'form form-need-loading', 'id' => 'form-brief']) !!}
				@endif
				<div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<h4><span class="font-weight-bold">TARIKH</span> : {{ $permohonan->tarikh_penugasan }}</h4>
							<h4><span class="font-weight-bold">AIM</span> :</h4>
							<input class="form-control" type="text" name="aim" value="{{ $brief->aim ?? '' }}">
						</div>
					</div>
					@if (isset($id))
					<input type="hidden" name="tugas_pesawat_id" value="{{ $id ?? null }}">
					@endif
					<div class="row">
						<div class="col-md-12">
							<h4>METEOROLOGY</h4>
							<div class="clearfix"> &nbsp;</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>S/Wind</label>
								<select class="form-control select-control" name="s_wind">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Calm" {{ isset($brief->s_wind) ? $brief->s_wind == 'Calm' ? 'selected="selected"' : '' : '' }}>Calm</option>
								</select>
							</div>
							<div class="form-group">
								<label>VIS</label>
								<input type="text" class="form-control" name="vis" value="{{ $brief->vis ?? '' }}">
							</div>
							<div class="form-group">
								<label>Cloud</label>
								<input type="text" class="form-control" name="cloud" value="{{ $brief->cloud ?? '' }}">
							</div>
							<div class="form-group">
								<label>WX</label>
								<select class="form-control select-control" name="wx">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Clear" {{ isset($brief->wx) ? $brief->wx == 'Clear' ? 'selected="selected"' : '' : '' }}>Clear</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Temp</label>
								<input type="text" class="form-control" name="temp" value="{{ $brief->temp ?? '' }}">
							</div>
							<div class="form-group">
								<label>QNH</label>
								<input type="text" class="form-control" name="qnh" value="{{ $brief->qnh ?? '' }}">
							</div>
							<div class="form-group">
								<label>RWY</label>
								<input type="text" class="form-control" name="rwy" value="{{ $brief->rwy ?? '' }}">
							</div>
						</div>
					</div>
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
											@foreach ($brief->crew as $index => $crew)
											<tr>
												<td width="5%">{{ $index + 1 }}</td>
												<td width="15%">{{ $crew->user->roles[0]->display_name }}</td>
												<td width="30%">{{ $crew->user->nama }} ( {{ $crew->user->jawatans->kod }} )</td>
												<td width="15%">{{ $crew->user->no_badan }}</td>
												<td width="35%">{{ $crew->catatan }}</td>
											</tr>
											@endforeach
										</tbody>
									</table>
								</div>
							</div>
						</div>
					<div class="row">
						<div class="col-md-12">
							<h4>AIRCRAFT</h4>
							<h6>ISYARAT PANGGILAN</h6>
							<h4>{{ isset($tugas_pesawat) ? $tugas_pesawat->pesawat->isy_panggilan : $brief->tugas_pesawat->pesawat->isy_panggilan }}</h4>
							<h6>NAMA PESAWAT</h6>
							<h4>{{ isset($tugas_pesawat) ? $tugas_pesawat->pesawat->nama_pesawat : $brief->tugas_pesawat->pesawat->nama_pesawat }}</h4>
							<div class="clearfix"> &nbsp;</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>Fuel</label>
								<input type="text" class="form-control" name="fuel" value="{{ $brief->fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label>N/HOURS</label>
								<input type="text" class="form-control" name="n_hours" value="{{ $brief->n_hours ?? '' }}">
							</div>
							<div class="form-group">
								<label>ROLE</label>
								<select class="form-control select-control" name="role">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Mercy Flight" {{ isset($brief->role) ? $brief->role == 'Mercy Flight' ? 'selected="selected"' : '' : '' }}>Mercy Flight</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label>FUEL PUMP</label>
								<input type="text" class="form-control" name="fuel_pump" value="{{ $brief->fuel_pump ?? '' }}">
							</div>
							<div class="form-group">
								<label>N/STOP KIT</label>
								<select class="form-control select-control" name="nstop_kit">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->nstop_kit) ? $brief->nstop_kit == 'Prepared' ? 'selected="selected"' : '' : '' }}>Prepared</option>
								</select>
							</div>
							<div class="form-group">
								<label>TRAVELLER</label>
								<select class="form-control select-control" name="traveller">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->traveller) ? $brief->traveller == 'Prepared' ? 'selected="selected"' : '' : '' }}>Prepared</option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<h4>PREPARATION</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label>TASK SHEET</label>
								<select class="form-control select-control" name="task_sheet">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->task_sheet) ? $brief->task_sheet == 'Prepared' ? 'selected="selected"' : '' : '' }}>Prepared</option>
								</select>
							</div>
							<div class="form-group">
								<label>MAPS</label>
								<select class="form-control select-control" name="maps">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->maps) ? $brief->maps == 'Prepared' ? 'selected="selected"' : '' : '' }}>Prepared</option>
								</select>
							</div>
							<div class="form-group">
								<label>LOG CARD</label>
								<select class="form-control select-control" name="log_cards">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->log_cards) ? $brief->log_cards == 'Prepared' ? 'selected="selected"' : '' : '' }}>Prepared</option>
								</select>
							</div>
							<div class="form-group">
								<label>F/PLAN</label>
								<select class="form-control select-control" name="f_plan">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->f_plan) ? $brief->f_plan == 'Prepared' ? 'selected="selected"' : '' : '' }}>Summited</option>
								</select>
							</div>
						</div>
						<div class="col-md-6">
							<h4>RADIO FREQ</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label>GROUND</label>
								<input type="text" class="form-control" name="ground" value="{{ $brief->ground ?? '' }}">
							</div>
							<div class="form-group">
								<label>AIR</label>
								<select class="form-control select-control" name="air">
									<option value="-" selected>- Sila Pilih -</option>
									<option value="Prepared" {{ isset($brief->air) ? $brief->air == 'Prepared' ? 'selected="selected"' : '' : '' }}>SVC</option>
								</select>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>OTHERS</label>
								<textarea class="form-control" rows="3" name="others">{{ $brief->others ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<h4>EXECUTION <br><small>ROUTE AND TASK</small></h4>

							<div class="form-group">
								<label>DEP</label>
								<h4>{{ isset($tugas_pesawat) ?
								 $tugas_pesawat->penugasan_pesawat->permohonan->pengkalan . ' - ' . $tugas_pesawat->penugasan_pesawat->permohonan->lokasi[0]->lokasi . ' - ' . $tugas_pesawat->penugasan_pesawat->permohonan->pengkalan
								 : 
								 $brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama . ' - ' . $brief->tugas_pesawat->penugasan_pesawat->permohonan->lokasi[0]->lokasi . ' - ' .  $brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama
								}}</h4>
							</div>
							<div class="form-group">
								<label>HEIGHT</label>
								<input type="text" class="form-control" name="height" value="{{ $brief->height ?? '' }}">
							</div>
							<div class="form-group">
								<label>EET</label>
								<input type="text" class="form-control" name="eet" value="{{ $brief->eet ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<h4>MIN FUEL REQ</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label>START UP + TAXY</label>
								<input type="text" class="form-control" name="start_up" value="{{ $brief->start_up ?? '' }}">
							</div>
							<div class="form-group">
								<label>MIN FUEL LDG</label>
								<input type="text" class="form-control" name="min_fuel" value="{{ $brief->min_fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label>LEG FUEL</label>
								<input type="text" class="form-control" name="leg_fuel" value="{{ $brief->leg_fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label>15 % DIVERSION</label>
								<input type="text" class="form-control" name="diversion" value="{{ $brief->diversion ?? '' }}">
							</div>
							<div class="form-group">
								<label>TOTAL AVAIL</label>
								<input type="text" class="form-control" name="total_avail" value="{{ $brief->total_avail ?? '' }}">
							</div>

						</div>
					</div>
					<div class="row">
						<div class="col-md-6">
							<h4>A.U.W CALCULATION</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label>BASIC WT</label>
								<input type="text" class="form-control" name="basic_wt" value="{{ $brief->basic_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label>CREW WT + PAX</label>
								<input type="text" class="form-control" name="crew_wt" value="{{ $brief->crew_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label>EQPT WT</label>
								<input type="text" class="form-control" name="eqpt_wt" value="{{ $brief->eqpt_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label>OPR WT</label>
								<input type="text" class="form-control" name="opr_wt" value="{{ $brief->opr_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label>FUEL WT</label>
								<input type="text" class="form-control" name="fuel_wt" value="{{ $brief->fuel_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label>PAY LOAD</label>
								<input type="text" class="form-control" name="payload" value="{{ $brief->payload ?? '' }}">
							</div>
							<div class="form-group">
								<label>CRT SPEED</label>
								<input type="text" class="form-control" name="crt_speed" value="{{ $brief->crt_speed ?? '' }}">
							</div>
							<div class="form-group">
								<label>PWR MARGIN</label>
								<input type="text" class="form-control" name="pwd_margin" value="{{ $brief->pwd_margin ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<h4>SAFETY ALTITUDE</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label>HIGHEST OBS</label>
								<input type="text" class="form-control" name="highest_obs" value="{{ $brief->highest_obs ?? '' }}">
							</div>
							<div class="form-group">
								<label>+ 10%</label>
								<input type="text" class="form-control" name="ten_percent" value="{{ $brief->ten_percent ?? '' }}">
							</div>
							<div class="form-group">
								<label>+ 1500 FT</label>
								<input type="text" class="form-control" name="fifteen_thousand" value="{{ $brief->fifteen_thousand ?? '' }}">
							</div>
							<div class="form-group">
								<label>= SAFETY ALT</label>
								<input type="text" class="form-control" name="safety_alt" value="{{ $brief->safety_alt ?? '' }}">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>EMERGENCIES</label>
								<textarea class="form-control" rows="3" name="emergencies">{{ $brief->emergencies ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>AIRMANSHIP</label>
								<textarea class="form-control" rows="3" name="airmanship">{{ $brief->airmanship ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label>NOTAM</label>
								<textarea class="form-control" rows="3" name="notam">{{ $brief->notam ?? '' }}</textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="card-footer">
					<div class="row">
						<div class="col">
							<button type="submit" class="btn btn-success">{{ isset($brief) ? 'Kemaskini' : 'Hantar' }}</button>
						</div>
					</div>
				</div>
				{{ Form::close() }}
			</div>
		</div>
		<div class="col-md-3">
			<div class="card">
				<div class="card-body">
					<h6 class="card-title">No. Rujukan</h6>
					<h4 class="card-subtitle mb-2 text-muted text-success">{{ $permohonan->no_permohonan }}</h4>
					<h6 class="card-title">Status</h6>
					@if ($permohonan->status == 0)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
					@elseif ($permohonan->status == 1)
					    <h4 class="card-subtitle mb-2 text-muted text-warning">Sokongan 1</h4>
					@elseif ($permohonan->status == 2)
					    <h4 class="card-subtitle mb-2 text-muted text-warning">Peraku</h4>
					@elseif ($permohonan->status == 3)
					    <h4 class="card-subtitle mb-2 text-muted text-warning">Semakan TKP (O)</h4>
					@elseif ($permohonan->status == 4)
					    <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
					@elseif ($permohonan->status == 5)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Sokongan</h4>
					@elseif ($permohonan->status == 6)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
					@elseif ($permohonan->status == 7)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
					@elseif ($permohonan->status == 8)
					    <h4 class="card-subtitle mb-2 text-muted text-primary">Selesai</h4>
					@elseif ($permohonan->status == 9)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
					@endif
					<h6 class="card-title">Pemohon</h6>
					<h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->agensi->nama }} {{ $permohonan->negeri->negeri }}</h4>
					<h6 class="card-title">Jenis Tugasan</h6>
					<h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->penugasan[0]->nama_penugasan }}</h4>
					<hr>
					@permission('papar_permohonan')
					<a href="{{ route('permohonan.show', $permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
					@endpermission
					@permission('papar_penugasan')
			    	<a href="{{ route('penugasan_pesawat.show', $permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Penugasan Pesawat</button></a>
					@endpermission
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
	let route = {
            getUserCat: "{{ route('ajax.app.user_cat') }}",
            addCrew: "{{ route('ajax.app.crew_add') }}"
        };

    let user_list = [];
    let id = {{ $brief->id ?? 0 }};
    console.log(id);

    $( document ).ready(function() {
    	if(id > 0)
    	{
	    	// addCrew(id);
    	}
    });

    $('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    $('#crew_section').on('change', 'select[id=crew_select]', function () {
		element = $(this).closest(".row").find(".nama");
		element.html('');
		getUserCat(0, $(this).val(), element);
	});

	$('#crew_section').on('change', 'select[id=nama]', function () {
		$(this).closest(".row").find(".badan").val($(this).find('option:selected').data('badan'));
		$(this).closest(".row").find(".crew_id").val($(this).find('option:selected').val());
	});

	$( "#add_crew" ).click(function() {
        addCrew(0);
    });

    function getUserCat(permohonan, kategori, element){
        axios.get(route.getUserCat + '?id=' + permohonan + '&kategori=' + kategori)
            .then(function(response) {
                user_list = response.data;
                option = '<option> - Sila Pilih - </option>';
                jQuery.each(user_list, function(index, item) {
				    option += '<option value="' + item.id + '" data-badan="' + item.no_badan + '">' + item.nama + ' ( ' + item.jawatans.kod + ' )</option>'
				});
				element.append(option)
            });
    }

    function addCrew(permohonan){
        axios.get(route.addCrew + '?id=' + permohonan)
            .then(function(response) {
                $('#crew_section').append(response.data);
            });
    }
</script>
@endsection