@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
        	margin-top: 0px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
        	<div class="col-md-9">
    			<div class="card">
    				@if(isset($penugasan_pesawat))
                        {!! Form::model($penugasan_pesawat, ['url' => route('penugasan_pesawat.update', $penugasan_pesawat->id), 'class' => 'form form-need-loading', 'id' => 'form-penugasan_pesawat']) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!!  Form::open(['url' => route('penugasan_pesawat.store', $id), 'class' => 'form form-need-loading', 'id' => 'form-penugasan_pesawat']) !!}
                    @endif
    				<div class="card-header card-header-primary">
          				<h4 class="card-title">PENUGASAN PESAWAT (TASK ORDER)</h4>
	                  	<p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
	                </div>
		            <form>
		            <div class="card-body">
		            	<div class="row">
							<div class="col-md-12">
								<h4>1. Jenis Penugasan</h4>
								<h3>{{ $permohonan->penugasan[0]->kategori }} - {{ $permohonan->penugasan[0]->nama_penugasan }}</h3>
							</div>
							<div class="col-md-12">
                                 <div class="form-group">
                                    <h4 class="title">2. Pesawat</h4>
                                </div>
                            </div>
							<div class="col-md-12" id="pesawat_section">

                        	</div>
	                        <div class="col-md-12">
								<button type="button" class="btn btn-primary btn-sm" id="add_pesawat"><i class="material-icons">add</i> Tambah</button>
							</div>
						</div>
						<br>
						<div class="row"> <!-- Tarikh 2 -->
							<div class="col-md-12">
                                <h4>3. Departure / Arrival</h4>
							</div>
							<div class="col-md-12" id="departure_section">

							</div>
							<div class="col-md-12">
								<button type="button" class="btn btn-primary btn-sm" id="add_departure"><i class="material-icons">add</i> Tambah</button>
							</div>
						</div>
						<br>
						<div class="row"> <!-- Catatan -->
							<div class="col-md-12">
								<h4>4. Catatan</h4>
							</div>
							<div class="col-md-12" id="catatan_section">

							</div>
							<div class="col-md-12">
								<button type="button" class="btn btn-primary btn-sm" id="add_catatan"><i class="material-icons">add</i> Tambah</button>
							</div>
						</div>
						<br>
						<div class="row">
							<div class="col-md-12">
                                 <div class="form-group">
                                    <h4 class="title">5. Senarai Nama Anak Kapal</h4>
                                </div>
                            </div>
                            <div class="col-md-12" id="crew_section">

                            </div>
                            <div class="col-md-12">
								<button type="button" class="btn btn-primary btn-sm" id="add_crew"><i class="material-icons">add</i> Tambah</button>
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
					    <h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->agensi->nama }} {{ $permohonan->negeri->negeri  }}</h4>
					    <h6 class="card-title">Pegawai Memohon</h6>
					    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->pemohon->jawatans->kod }} {{$permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->

					    <hr>
					    <button type="button" class="btn btn-danger btn-block" data-toggle="modal" data-target="#sbbBatal">BATAL PERMOHONAN</button>
					    <!-- Modal -->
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
	let route = {
                addPesawat: "{{ route('ajax.app.pesawat_add') }}",
                addCatatan: "{{ route('ajax.app.catatan_add') }}",
                addDeparture: "{{ route('ajax.app.departure_add') }}",
                addCrew: "{{ route('ajax.app.crew_add') }}",
                getUserCat: "{{ route('ajax.app.user_cat') }}"
            };

    let user_list = [];
    let id = {{ $penugasan_pesawat->id ?? 0 }};
    console.log(id);
    $( document ).ready(function() {
    	if(id > 0)
    	{
	    	addPesawat(id);
	    	addDeparture(id);
	    	addCatatan(id);
	    	addCrew(id)
    	}
    });

    function loadDate() {
	  	$('.tarikh_departure').bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false
            });
	}

	function loadTime() {
	  	$('.masa_departure').bootstrapMaterialDatePicker({
                format: 'HH:mm',
                date: false,
                time: true
            });
	}

	$('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    $('#pesawat_section').on('change', 'select[id=pesawat_select]', function () {
    	$(this).closest(".row").find("#isy_panggilan_h3").text($(this).find('option:selected').data('isy'))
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

    $( "#add_pesawat" ).click(function() {
    	console.log('addd')
        addPesawat(0);
    });

    $( "#add_departure" ).click(function() {
        addDeparture(0);
    });

    $( "#add_catatan" ).click(function() {
        addCatatan(0);
    });

    $( "#add_crew" ).click(function() {
        addCrew(0);
    });

    function addPesawat(permohonan){
        axios.get(route.addPesawat + '?id=' + permohonan)
            .then(function(response) {
                $('#pesawat_section').append(response.data);
            });
    }

    function getUserCat(permohonan, kategori, element){
        axios.get(route.getUserCat + '?id=' + permohonan + '&kategori=' + kategori)
            .then(function(response) {
                user_list = response.data;
                option = '<option> - Sila Pilih - </option>';
                jQuery.each(user_list, function(index, item) {
				    option += '<option value="' + item.id + '" data-badan="' + item.email + '">' + item.nama + ' ( ' + item.jawatans.kod + ' )</option>'
				});
				element.append(option)
            });
    }

    function addDeparture(permohonan){
        axios.get(route.addDeparture + '?id=' + permohonan)
            .then(function(response) {
                $('#departure_section').append(response.data);
                loadDate();
                loadTime();
            });
    }

    function addCatatan(permohonan){
        axios.get(route.addCatatan + '?id=' + permohonan)
            .then(function(response) {
                $('#catatan_section').append(response.data);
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