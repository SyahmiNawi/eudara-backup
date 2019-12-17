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
	                  <h4 class="card-title">PENUGASAN PESAWAT (TASK ORDER)</h4>
	                  <p class="card-category">-</p>
	                </div>
	                <div class="card-body">
	                	<div class="row">
		            		<div class="col-md-12">
								<label class="title">1. Jenis Penugasan</label>
								<h3>{{ $penugasan->permohonan->penugasan[0]->kategori }} - {{ $penugasan->permohonan->penugasan[0]->nama_penugasan }}</h3>
								<h4>{{ $penugasan->laporan_darat == 1? 'Laporan Darat Diperlukan' : 'Tiada Laporan Darat' }}</h4>
							</div>
		            	</div>
		            	<hr>
						<div class="row">
							<div class="col-md-12">
								<label class="title">2. Pesawat</label>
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
															<a href="{{ route('mission_brief.show', $pesawat->id )}}"><button style="width: 200px" class="btn btn-info">Papar Mission Brief</button></a>
															@endpermission
														@else 
															@permission('papar_brief')
															<a href="{{ route('mission_brief.create', $pesawat->id )}}"><button style="width: 200px" class="btn btn-success">Cipta Mission Brief</button></a>
															@endpermission
														@endif
														@permission('crew_brief')
														<a href="{{ route('mission_brief.crew', $pesawat->id )}}"><button style="width: 200px" class="btn btn-primary">Urus Crew</button></a>
														@endpermission
													@endif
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
								<label class="title">3. Departure / Arrival</label>
							</div>
							<div class="col-md-12">
								<div class="table-responsive">
									<table class="table">
										<thead>
											<tr>
								            	<th>Tarikh</th>
								                <th>Masa</th>
								                <th>Lokasi/Route</th>
								                <th>Pax/Freight</th>
								        	</tr>
										</thead>
										<tbody>
											@foreach ($penugasan->departure_arrival as $departure_arrival)
											<tr>
												<td rowspan="2" class="align-top">
										      		{{ $departure_arrival->tarikh }}
												</td>
								            	<td>
								            		 <span>Door Open  : {{ $departure_arrival->departure_do }}</span><br>
								            		 <span>Door Close : {{ $departure_arrival->departure_dc }}</span>
								            	</td>
								            	<td>
								            		<span>{{ $departure_arrival->departure_lokasi }}</span>
								            	</td>
								            	<td>
								            		<span>{{ $departure_arrival->departure_pax }}</span>
								            	</td>
											</tr>
											<tr>
								            	<td>
								            		 <span>Door Open  : {{ $departure_arrival->arrival_do }}</span><br>
								            		 <span>Door Close : {{ $departure_arrival->arrival_dc }}</span>
								            	</td>
								            	<td>
								            		<span>{{ $departure_arrival->arrival_lokasi }}</span>
								            	</td>
								            	<td>
								            		<span>{{ $departure_arrival->arrival_pax }}</span>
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
	                    		<label class="title">4. Catatan</label>
	                    	</div>
	                    	@foreach ($penugasan->catatan as $catatan)
							<div class="col-md-12">
								<label class="title">Maklumat</label>
								<h5>{{ $catatan->catatan }}</h5>
							</div>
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
											<tr>
												<td>{{ $catatan->maklumat_kpd }}</td>
												<td>{{ $catatan->penerima }}</td>
												<td>{{ $catatan->kwt }}</td>
												<td>{{ $catatan->diberitahu }}</td>
											</tr>
										</tbody>
									</table>
								</div>
							</div>
							@endforeach
	                    </div>
	                </div>
    			</div>
    		</div>
    		<div class="col-md-3">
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
						    <h4 class="card-subtitle mb-2 text-muted text-primary">Selesai</h4>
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
					    	$user = Auth::user()->roles[0]->name;
					    	$show = false;
					    	if($user == 'ketua_pgou')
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
					    @if($penugasan->permohonan->status == 8 && $penugasan->laporan_darat == 1)
	        			@permission('create_laporan_darat')
					    <a href="{{ route('laporan_darat.show', $penugasan->permohonan->id) }}">
					    	<button type="button" class="btn btn-success btn-block">LAPORAN DARAT</button>
					    </a>
					    @endpermission
					    @endif
					    <a href="{{ route('penugasan_pesawat.print', $penugasan->id) }}" target="_blank">
	        				<button type="button" class="btn btn-info btn-block">CETAK</button>
	        			</a>
					    <hr>
					    @permission('papar_permohonan')
					    <a href="{{ route('permohonan.show', $penugasan->permohonan->id) }}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
					    @endpermission
					    @permission('papar_brief')
					    <a href="{{ route('mission_brief.list', $penugasan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Mission Brief</button></a>
					    @endpermission
					    @permission('papar_passenger')
					    <a href="{{ route('passenger_manifest.index', $penugasan->permohonan->id) }}">
					    	<button type="button" class="btn btn-default btn-block btn-sm">Passenger Manifest</button>
						</a>
						@endpermission
						{{-- <a href="{{ route('casualty_manifest.index', $penugasan->permohonan->id) }}">
					    	<button type="button" class="btn btn-default btn-block btn-sm">Casualty Manifest</button>
						</a> --}}
						@permission('maklumbalas')
					    <a href="{{ route('maklumbalas.list', $penugasan->permohonan->id )}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumbalas</button></a>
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
	        				<span class="text-muted">{{ $log->message }}  {{$log->user->current_role }} {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span></p>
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