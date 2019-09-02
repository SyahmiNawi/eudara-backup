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
													<td width="20%"><a href="{{ route('mission_brief.create', $pesawat->id )}}"><button class="btn btn-success">Mission Brief</button></a></td>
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
								            	<th>Jenis</th>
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
								            		<span>Departure</span>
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
								            		<span>Arrival</span>
								            	</td>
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
	                    <hr>
	                    <div class="row"> <!-- Lokasi / Destinasi Penugasan -->
							<div class="col-md-12">
								<label class="title">5. Senarai Nama Anak Kapal</label>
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
											@foreach ($penugasan->crew as $index => $crew)
											<tr>
												<td width="5%">{{ $index + 1 }}</td>
												<td width="15%">{{ $crew->user->kategoris->nama }}</td>
												<td width="30%">{{ $crew->user->nama }} ( {{ $crew->user->jawatans->kod }} )</td>
												<td width="15%">{{ $crew->user->email }}</td>
												<td width="35%">{{ $crew->catatan }}</td>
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
    		<div class="col-md-3">
	        	<div class="card">
	        		<div class="card-body">
	        			<h6 class="card-title">No. Rujukan</h6>
					    <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($penugasan->permohonan->tarikh_penugasan)->format('Y/m')}}/{{$penugasan->permohonan->penugasan[0]->kod_penugasan}}/{{ $penugasan->permohonan->id + 1000 }}</h4>
					    <h6 class="card-title">Status</h6>
					    <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
	        			<h6 class="card-title">Pemohon</h6>
					    <h4 class="card-subtitle mb-2 text-muted">{{ $penugasan->permohonan->agensi->nama }} {{ $penugasan->permohonan->negeri->negeri  }}</h4>
					    <h6 class="card-title">Pegawai Memohon</h6>
					    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $penugasan->permohonan->pemohon->jawatans->kod }} {{$penugasan->permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->
					    <hr>
					    <a href="{{ route('penugasan_pesawat.edit', $penugasan->id) }}">
					    	<button type="button" class="btn btn-warning btn-block">KEMASKINI PENUGASAN</button>
					    </a>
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
						        <textarea class="form-control" placeholder="Masukkan sebab batal permohonan" rows="5"></textarea>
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
					    <a href="{{ route('permohonan.show', $penugasan->permohonan->id) }}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Mission Brief</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Passenger Manifest</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Maklumbalas</button></a>
					    <a href="#"><button type="button" class="btn btn-default btn-block btn-sm">Laporan Operasi Udara</button></a>
	        		</div>
	        	</div>
	        	<div class="card">
	        		<div class="card-body">
	        			<h6 class="card-title">Log</h6>
	        			<p>10-04-2019<br>
	        			<span class="text-muted">Permohonan oleh Pemohon</span></p>
	        			<p>11-04-2019<br>
	        			<span class="text-muted">Semakan oleh PGOU ABC</span></p>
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