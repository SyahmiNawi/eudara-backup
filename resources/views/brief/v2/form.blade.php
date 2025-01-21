@extends('layouts.v2.content_pesawat')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }

        .btn-block {
            margin-bottom: 10px;
            display: block;
            width: 100%;
        }

        .form-group {
            margin-bottom: 12px;
        }
    </style>
@endsection

@section('page')
    @php
        if (isset($permohonan)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('mission_brief.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        } else {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('mission_brief.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Form',
                    'url' => '#',
                    'active' => true,
                ],
            ];
        }
    @endphp
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Mission Brief Form',
        'description' => 'Mission Brief Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($brief))
                {!! Form::model($brief, [
                    'url' => route('mission_brief.update', $brief->id),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-mission_brief',
                ]) !!}
                {{ method_field('PATCH') }}
            @else
                {!! Form::open([
                    'url' => route('mission_brief.store'),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-mission_brief',
                ]) !!}
            @endif
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($brief) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
					<div class="row">
						<div class="col-md-12">
							<h4><span>TARIKH</span> : {{ $permohonan->tarikh_penugasan }}</h4>
                            <br>
							<span class="form-label">AIM</span> :
							<input class="form-control" type="text" name="aim" value="{{ $brief->aim ?? '' }}">
						</div>
					</div>
					@if (isset($id))
					<input type="hidden" name="tugas_pesawat_id" value="{{ $id ?? null }}">
					@endif
					<div class="row">
                        <br>
						<div class="col-md-12 tw-mt-5">
							<h4 class="tw-text-lg">METEOROLOGY</h4>
							<div class="clearfix"> &nbsp;</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">S/Wind</label>
								<input type="text" class="form-control" name="s_wind" value="{{ $brief->s_wind ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">VIS</label>
								<input type="text" class="form-control" name="vis" value="{{ $brief->vis ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">Cloud</label>
								<input type="text" class="form-control" name="cloud" value="{{ $brief->cloud ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">WX</label>
								<input type="text" class="form-control" name="wx" value="{{ $brief->wx ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">Temp</label>
								<input type="text" class="form-control" name="temp" value="{{ $brief->temp ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">QNH</label>
								<input type="text" class="form-control" name="qnh" value="{{ $brief->qnh ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">RWY</label>
								<input type="text" class="form-control" name="rwy" value="{{ $brief->rwy ?? '' }}">
							</div>
						</div>
					</div>
					<div class="row">
							<div class="col-md-12 tw-mt-5">
								<h4 class="tw-text-lg">AIRCREW</h4>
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
					<div class="row">
						<div class="col-md-12 tw-mt-5">
							<h4 class="tw-text-lg">AIRCRAFT</h4><br/>
							<h6 class="form-label">ISYARAT PANGGILAN</h6>
							<h4>{{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</h4>
                            <br/>
							<h6 class="form-label">NAMA PESAWAT</h6>
							<h4 >{{ $brief->tugas_pesawat->pesawat->nama_pesawat }}</h4>
							<div class="clearfix"> &nbsp;</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">Fuel</label>
								<input type="text" class="form-control" name="fuel" value="{{ $brief->fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">N/HOURS</label>
								<input type="text" class="form-control" name="n_hours" value="{{ $brief->n_hours ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">ROLE</label>
								<input type="text" class="form-control" name="role" value="{{ $brief->role ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<div class="form-group">
								<label class="form-label">FUEL PUMP</label>
								<input type="text" class="form-control" name="fuel_pump" value="{{ $brief->fuel_pump ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">N/STOP KIT</label>
								<input type="text" class="form-control" name="nstop_kit" value="{{ $brief->nstop_kit ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">TRAVELLER</label>
								<input type="text" class="form-control" name="traveller" value="{{ $brief->traveller ?? '' }}">
							</div>
						</div>
					</div>
					<div class="row tw-mt-5">
						<div class="col-md-6">
							<h4 class="tw-text-lg">PREPARATION</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label class="form-label">TASK SHEET</label>
								<input type="text" class="form-control" name="task_sheet" value="{{ $brief->task_sheet ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">MAPS</label>
								<input type="text" class="form-control" name="maps" value="{{ $brief->maps ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">LOG CARD</label>
								<input type="text" class="form-control" name="log_cards" value="{{ $brief->log_cards ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">F/PLAN</label>
								<input type="text" class="form-control" name="f_plan" value="{{ $brief->f_plan ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<h4 class="tw-text-lg">RADIO FREQ</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label class="form-label">GROUND</label>
								<input type="text" class="form-control" name="ground" value="{{ $brief->ground ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">AIR</label>
								<input type="text" class="form-control" name="air" value="{{ $brief->air ?? '' }}">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">OTHERS</label><br>
								<textarea class="form-control" rows="3" name="others" id="others">{{ $brief->others ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row tw-mt-5">
						<div class="col-md-6">
							<h4 class="tw-text-lg">EXECUTION <br><small>ROUTE AND TASK</small></h4>
							@php
								$lokasi = '';
								foreach ($brief->tugas_pesawat->penugasan_pesawat->departure_arrival as $key => $value) {
									$lokasi = $lokasi . ($key != 0 ? ' - ' : '') . $value->departure_lokasi;
								}
							@endphp
							<div class="form-group">
								<label class="form-label">DEP</label>
								<h4>{{ $lokasi }}</h4>
							</div>
							<div class="form-group">
								<label class="form-label">HEIGHT</label>
								<input type="text" class="form-control" name="height" value="{{ $brief->height ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">EET</label>
								<input type="text" class="form-control" name="eet" value="{{ $brief->eet ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<h4 class="tw-text-lg">MIN FUEL REQ</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label class="form-label">START UP + TAXY</label>
								<input type="text" class="form-control" name="start_up" value="{{ $brief->start_up ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">MIN FUEL LDG</label>
								<input type="text" class="form-control" name="min_fuel" value="{{ $brief->min_fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">LEG FUEL</label>
								<input type="text" class="form-control" name="leg_fuel" value="{{ $brief->leg_fuel ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">15 % DIVERSION</label>
								<input type="text" class="form-control" name="diversion" value="{{ $brief->diversion ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">TOTAL AVAIL</label>
								<input type="text" class="form-control" name="total_avail" value="{{ $brief->total_avail ?? '' }}">
							</div>

						</div>
					</div>
					<div class="row tw-mt-5">
						<div class="col-md-6">
							<h4 class="tw-text-lg">A.U.W CALCULATION</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label class="form-label">BASIC WT</label>
								<input type="text" class="form-control" name="basic_wt" value="{{ $brief->basic_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">CREW WT + PAX</label>
								<input type="text" class="form-control" name="crew_wt" value="{{ $brief->crew_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">EQPT WT</label>
								<input type="text" class="form-control" name="eqpt_wt" value="{{ $brief->eqpt_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">OPR WT</label>
								<input type="text" class="form-control" name="opr_wt" value="{{ $brief->opr_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">FUEL WT</label>
								<input type="text" class="form-control" name="fuel_wt" value="{{ $brief->fuel_wt ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">PAY LOAD</label>
								<input type="text" class="form-control" name="payload" value="{{ $brief->payload ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">CRT SPEED</label>
								<input type="text" class="form-control" name="crt_speed" value="{{ $brief->crt_speed ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">PWR MARGIN</label>
								<input type="text" class="form-control" name="pwd_margin" value="{{ $brief->pwd_margin ?? '' }}">
							</div>
						</div>
						<div class="col-md-6">
							<h4 class="tw-text-lg">SAFETY ALTITUDE</h4>
							<div class="clearfix"> &nbsp;</div>
							<div class="form-group">
								<label class="form-label">HIGHEST OBS</label>
								<input type="text" class="form-control" name="highest_obs" value="{{ $brief->highest_obs ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">+ 10%</label>
								<input type="text" class="form-control" name="ten_percent" value="{{ $brief->ten_percent ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">+ 1500 FT</label>
								<input type="text" class="form-control" name="fifteen_thousand" value="{{ $brief->fifteen_thousand ?? '' }}">
							</div>
							<div class="form-group">
								<label class="form-label">= SAFETY ALT</label>
								<input type="text" class="form-control" name="safety_alt" value="{{ $brief->safety_alt ?? '' }}">
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">EMERGENCIES</label><br>
								<textarea class="form-control" rows="3" name="emergencies" id="emergencies">{{ $brief->emergencies ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">AIRMANSHIP</label><br>
								<textarea class="form-control" rows="3" name="airmanship" id="airmanship">{{ $brief->airmanship ?? '' }}</textarea>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="form-group">
								<label class="form-label">NOTAM</label><br>
								<textarea class="form-control" rows="3" name="notam" id="notam">{{ $brief->notam ?? '' }}</textarea>
							</div>
						</div>
					</div>
				</div>
            </div>
            {{ Form::close() }}
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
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
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
					@elseif ($permohonan->status == 6)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
					@elseif ($permohonan->status == 7)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
					@elseif ($permohonan->status == 8)
					    <h4 class="card-subtitle mb-2 text-muted text-success">Selesai</h4>
					@elseif ($permohonan->status == 9)
					    <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
					@endif
					<h6 class="card-title">Pemohon</h6>
					<h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->agensi->nama }} {{ $permohonan->negeri->negeri }}</h4>
					<h6 class="card-title">Jenis Tugasan</h6>
					<h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->penugasan[0]->nama_penugasan }}</h4>
					<hr>
					@permission('papar_permohonan')
					<a href="{{ route('permohonan.show', $permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumat Permohonan</button></a>
					@endpermission
					@permission('papar_penugasan')
			    	<a href="{{ route('penugasan_pesawat.show', $permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Penugasan Pesawat</button></a>
					@endpermission
				</div>
			</div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
{{ Html::script('js/tinymce/js/tinymce/tinymce.min.js') }}
{{ Html::script('scripts/tinymce.js') }}
<script>
	let route = {
            getUserCat: "{{ route('ajax.app.user_cat') }}",
            addCrew: "{{ route('ajax.app.crew_add') }}"
        };

    let user_list = [];
    let id = {{ $brief->id ?? 0 }};

    $( document ).ready(function() {
    	editor_config.selector = '#airmanship, #emergencies, #notam, #others';
        tinymce.init(editor_config);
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
