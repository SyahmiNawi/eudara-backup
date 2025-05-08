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
    </style>
@endsection

@section('page')
    @php
        if (isset($penugasan_pesawat)) {
            $breadcrumbs = [
                [
                    'name' => 'List',
                    'url' => route('penugasan_pesawat.index'),
                    'active' => false,
                ],
                [
                    'name' => 'Detail',
                    'url' => route('penugasan_pesawat.show', $penugasan_pesawat->id),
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
                    'url' => route('penugasan_pesawat.index'),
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
        'title' => 'Permohonan Bantuan Udara Form',
        'description' => 'Permohonan Bantuan Udara Sistem',
        'breadcrumbs' => $breadcrumbs,
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                @if (isset($penugasan_pesawat))
                {!! Form::model($penugasan_pesawat, [
                    'url' => route('penugasan_pesawat.update', $penugasan_pesawat->id),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-penugasan_pesawat',
                ]) !!}
                {{ method_field('PATCH') }}
            @else
                {!! Form::open([
                    'url' => route('penugasan_pesawat.store', $id),
                    'class' => 'form form-need-loading',
                    'enctype' => 'multipart/form-penugasan_pesawat',
                ]) !!}
            @endif
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>Form</div>
                        <div>
                            <button type="submit"
                                class="btn btn-primary pull-right">{{ isset($penugasan_pesawat) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="form-label">1. Jenis Penugasan</h4>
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
                                <h4 class="form-label">2. Pesawat<span class="red">*</span></h4>
                            </div>
                        </div>
                        <div class="col-md-12" id="pesawat_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_pesawat">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Tarikh 2 -->
                        <div class="col-md-12">
                            <h4 class="form-label">3. Departure / Arrival<span class="red">*</span></h4>
                        </div>
                        <div class="col-md-12" id="departure_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_departure">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                    <br>
                    <div class="row"> <!-- Catatan -->
                        <div class="col-md-12">
                            <h4 class="form-label">4. Catatan</h4>
                        </div>
                        <div class="col-md-12">
                            {!! Form::textarea('maklumat', null, ['class' => 'form-control serialize-input','rows' => 3, 'id' => 'maklumat']) !!}
                        </div>
                        <br>
                        <br>
                        <div class="col-md-12" id="catatan_section">

                        </div>
                        <div class="tw-mt-3">
                            <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_catatan">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                </svg>
                                Tambah
                        </div>
                    </div>
                </div>
            </div>
            {{ Form::close() }}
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
