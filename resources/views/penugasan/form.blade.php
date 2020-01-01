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

        .red {
            color: red;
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
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input class="form-check-input" type="checkbox" name="laporan_darat" {{ isset($penugasan_pesawat) ? $penugasan_pesawat->laporan_darat == 1 ? 'checked' : '' : '' }}>
                                        Operasi Darat Diperlukan?
                                        <span class="form-check-sign">
                                            <span class="check"></span>
                                        </span>
                                    </label>
                                </div>
                                <br>
							</div>
							<div class="col-md-12">
                                 <div class="form-group">
                                    <h4 class="title">2. Pesawat<span class="red">*</span></h4>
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
                                <h4>3. Departure / Arrival<span class="red">*</span></h4>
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
                            <div class="col-md-12">
                                {!! Form::textarea('maklumat', null, ['class' => 'form-control serialize-input','rows' => 3, 'id' => 'maklumat']) !!}
                            </div>
                            <br>
                            <br>
							<div class="col-md-12" id="catatan_section">

							</div>
							<div class="col-md-12">
								<button type="button" class="btn btn-primary btn-sm" id="add_catatan"><i class="material-icons">add</i> Tambah</button>
							</div>
						</div>
		            </div>
		            <div class="card-footer">
		            	<div class="row">
	                		<div class="col">
	                			<button type="submit" class="btn btn-success">{{ isset($penugasan_pesawat) ? 'Kemaskini' : 'Hantar' }}</button>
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
                            <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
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
					    <h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->agensi->nama }} {{ $permohonan->negeri->negeri  }}</h4>
					    <h6 class="card-title">Pegawai Memohon</h6>
					    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->pemohon->jawatans->kod }} {{$permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->
					    <hr>
                        @permission('papar_permohonan')
					    <a href="{{ route('permohonan.show', $permohonan->id )}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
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
{{ Html::script('js/tinymce/js/tinymce/tinymce.min.js') }}
{{ Html::script('scripts/tinymce.js') }}
<script>
	let route = {
                addPesawat: "{{ route('ajax.app.pesawat_add') }}",
                addCatatan: "{{ route('ajax.app.catatan_add') }}",
                addDeparture: "{{ route('ajax.app.departure_add') }}",
                getUserCat: "{{ route('ajax.app.user_cat') }}"
            };

    let user_list = [];
    let id = {{ $penugasan_pesawat->id ?? 0 }};
    console.log(id);
    $( document ).ready(function() {
        editor_config.selector = '#maklumat';
        tinymce.init(editor_config);  
    	if(id > 0)
    	{
	    	addPesawat(id);
	    	addDeparture(id);
            addCatatan(id);
    	} else {
            addDeparture(0);
            addPesawat(0);
        }
    });

    function loadDate() {
	  	$('.tarikh_departure').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY',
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
        // tinymce.remove();  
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
                // setTimeout(function(){ 
                //     editor_config.selector = '.catatan';
                //     tinymce.init(editor_config);  
                // }, 3000)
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
