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
		            			<h4><span class="font-weight-bold">DATE</span> : {tarikh}</h4>
		            			<h4><span class="font-weight-bold">AIM</span> :</h4>
		            			<input class="form-control" type="text" name="aim" value="{{ $brief->aim ?? '' }}">
		            		</div>
		            	</div>
		            	@if (isset($id))
		            		<input type="hidden" name="tugas_pesawat_id" value="{{ $id ?? null }}">
		            	@else
		            		<input type="hidden" name="tugas_pesawat_id" value="{{ $brief->id ?? null }}">
		            	@endif
		            	<div class="row">
		            		<div class="col-md-12">
		            			<h4>METEOROLOGY</h4>
		            			<div class="clearfix"> &nbsp;</div>
		            		</div>
		            		<div class="col-md-6">
		            			<div class="form-group">
		                          <label>S/Wind</label>
		                          <select class="form-control" name="s_wind">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->s_wind) ? $brief->s_wind == '1' ? 'selected="selected"' : '' : '' }}>Calm</option>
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
		                          <select class="form-control" name="wx">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->wx) ? $brief->wx == '1' ? 'selected="selected"' : '' : '' }}>Clear</option>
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
		            		<div class="col-md-6">
		            			<h4>AIRCREW</h4>
		            			<div class="clearfix"> &nbsp;</div>
		            			<h6>ISYARAT PANGGILAN</h6>
		            			<h4>BMB 527</h4>
		            			<h6>CREW</h6>
		            			<h4>PgKB 1 FAIZAL IZANI</h4>
		            			<h4>TPgB SHARIZAL</h4>
		            			<h4>PBK II SARAWANAN</h4>
		            		</div>
		            		<div class="col-md-6">
		            			<h4>AIRCRAFT</h4>
		            			<div class="clearfix"> &nbsp;</div>
		            			<h6>ISYARAT PANGGILAN</h6>
		            			<h4>BMB 527</h4>
		            			<h6>A/C NO</h6>
		            			<h4>9M - BOC</h4>
		            			<div class="clearfix"> &nbsp;</div>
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
		                          <select class="form-control" name="role">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->role) ? $brief->role == '1' ? 'selected="selected"' : '' : '' }}>Mercy Flight</option>
		                          </select>
		                        </div>
		                        <div class="form-group">
		                          <label>FUEL PUMP</label>
		                          <input type="text" class="form-control" name="fuel_pump" value="{{ $brief->fuel_pump ?? '' }}">
		                        </div>
		                        <div class="form-group">
		                          <label>N/STOP KIT</label>
		                          <select class="form-control" name="nstop_kit">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->nstop_kit) ? $brief->nstop_kit == '1' ? 'selected="selected"' : '' : '' }}>Prepared</option>
		                          </select>
		                        </div>
		                        <div class="form-group">
		                          <label>TRAVELLER</label>
		                          <select class="form-control" name="traveller">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->traveller) ? $brief->traveller == '1' ? 'selected="selected"' : '' : '' }}>Prepared</option>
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
		                          <select class="form-control" name="task_sheet">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->task_sheet) ? $brief->task_sheet == '1' ? 'selected="selected"' : '' : '' }}>Prepared</option>
		                          </select>
		                        </div>
		                        <div class="form-group">
		                          <label>MAPS</label>
		                          <select class="form-control" name="maps">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->maps) ? $brief->maps == '1' ? 'selected="selected"' : '' : '' }}>Prepared</option>
		                          </select>
		                        </div>
		                        <div class="form-group">
		                          <label>LOG CARD</label>
		                          <select class="form-control" name="log_cards">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->log_cards) ? $brief->log_cards == '1' ? 'selected="selected"' : '' : '' }}>Prepared</option>
		                          </select>
		                        </div>
		                        <div class="form-group">
		                          <label>F/PLAN</label>
		                          <select class="form-control" name="f_plan">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->f_plan) ? $brief->f_plan == '1' ? 'selected="selected"' : '' : '' }}>Summited</option>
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
		                          <select class="form-control" name="air">
		                          	<option selected>- Sila Pilih -</option>
		                          	<option value="1" {{ isset($brief->air) ? $brief->air == '1' ? 'selected="selected"' : '' : '' }}>SVC</option>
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
		                          <h4>BERTAM - PDG POLO // HOSPITAL SERDANG // SUBANG //</h4>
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
	                			<button type="submit" class="btn btn-success">Hantar</button>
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
					    <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('Y/m')}}/{{$permohonan->penugasan[0]->kod_penugasan}}/{{ $permohonan->id + 1000 }}</h4>
	        			<h6 class="card-title">Status</h6>
					    <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
	        			<h6 class="card-title">Pemohon</h6>
					    <h4 class="card-subtitle mb-2 text-muted">JBPM Pulau Pinang</h4>
					    <h6 class="card-title">Jenis Tugasan</h6>
					    <h4 class="card-subtitle mb-2 text-muted">Bencana - SAR</h4>
					    <hr>
					    <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#sbbBatal">BATAL PERMOHONAN</button>
					    <!-- Modal : TIDAK LULUS / BATAL-->
						<div class="modal fade" id="sbbBatal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
						  <div class="modal-dialog" role="document">
						    <div class="modal-content">
						      <div class="modal-header">
						        <h5 class="modal-title" id="exampleModalLabel">Batalkan Permohonan</h5>
						        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
						          <span aria-hidden="true">&times;</span>
						        </button>
						      </div>
						      <div class="modal-body">
						        <textarea class="form-control" placeholder="Masukkan sebab permohonan dibatalkan" rows="5"></textarea>
						      </div>
						      <div class="modal-footer">
						        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
						        <button type="button" class="btn btn-danger">Batal</button>
						      </div>
						    </div>
						  </div>
						</div>
						<!-- END Modal -->	
					    <hr>
					    <a href="pegawai-permohonan.php"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Mission Brief</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Passenger Manifest</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Maklumbalas</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Laporan Operasi Udara</button></a>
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
</script>
@endsection