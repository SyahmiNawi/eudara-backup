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
    				@if(isset($brief->laporan_udara))
                        {!! Form::model($brief->laporan_udara, ['url' => route('laporan_udara.update', $brief->laporan_udara->id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_udara']) !!}
                        {{ method_field('PATCH') }}
                    @else
                        {!!  Form::open(['url' => route('laporan_udara.store', $id), 'class' => 'form form-need-loading', 'id' => 'form-laporan_udara']) !!}
                    @endif
                    <div class="card-header card-header-primary">
                        <h4 class="card-title">LAPORAN OPERASI UDARA</h4>
                        <p class="card-category">Sila Penuhkan Ruangan Dibawah</p>
                    </div>
                    <input type="hidden" name="mission_brief_id" value="{{ $brief->laporan_udara->mission_brief_id ?? $id }}">
                    <input type="hidden" name="date" value="{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan }}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                        <label class="title h5">A. MISSION DETAIL</label>
                                </div>
                                <div class="form-group">
                                    <h6>1. Nature of Task :</h6>
                                    <h4>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->kategori }} - {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->nama_penugasan }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>2. Date / Time Commenced :</h6>
                                    <h4>{{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->masa_penugasan }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>3. Aircraft Registration :</h6>
                                    <h4>{{ $brief->tugas_pesawat->pesawat->nama_pesawat }} - {{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>4. Pilot in Command / Pic :</h6>
                                    <h4>{{ $brief->tugas_pesawat->pegawai->jawatans->kod }} {{ $brief->tugas_pesawat->pegawai->nama }}</h4>
                                </div>
                                <div class="form-group">
                                    <h6>5. List of Crews :</h6>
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
                                <div class="form-group"><!-- 6. Location of Task : -->
                                    <h6>6. Location of Task :</h6>
                                    <h4>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->lokasi[0]->lokasi }}</h4>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="form-group"><!-- 7. Pax Detail : -->
                                            <h6>7. Pax Detail :</h6>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label>Bomba</label>
                                        <input type="text" class="form-control" name="bomba" value="{{ $brief->laporan_udara->bomba ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>MIL</label>
                                        <input type="text" class="form-control" name="mil" value="{{ $brief->laporan_udara->mil ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>POL</label>
                                        <input type="text" class="form-control" name="pol" value="{{ $brief->laporan_udara->pol ?? '' }}">
                                    </div>
                                    <div class="col-md-3">
                                        <label>CIV</label>
                                        <input type="text" class="form-control" name="civ" value="{{ $brief->laporan_udara->civ ?? '' }}">
                                    </div>
                                </div>
                                <div class="form-group"> <!-- 8. Freight Detail : -->
                                    <h6>8. Freight Detail :</h6>
                                    <input type="text" class="form-control" name="freight" value="{{ $brief->laporan_udara->freight ?? '' }}">
                                </div>
                                <div class="form-group"> <!-- 9. Total Flying Hours : -->
                                    <h6>9. Total Flying Hours :</h6>
                                    <input type="number" step="0.01" class="form-control" required="required" name="flying_hour" value="{{ $brief->laporan_udara->flying_hour ?? '' }}">
                                </div>
                                <div class="form-group"> <!-- 10. Total Sortie -->
                                    <h6>10. Total Sortie :</h6>
                                    <input type="number" class="form-control" name="sortie" value="{{ $brief->laporan_udara->sortie ?? '' }}">
                                </div>
                                <br>
                                <div class="form-group">
                                    <label class="title h5">B. FLIGHT DETAIL</label>
                                    <div class="col-md-12 pl-0 pr-0" id="detail_section">

                                    </div>
                                    <div class="col-md-12 pl-0">
                                        <button type="button" class="btn btn-primary btn-sm" id="add_detail"><i class="material-icons">add</i> Tambah</button>
                                    </div>
                                </div>
                                <br>
                                <div class="form-group">
                                    <label class="title h5">C. OPERATION DETAIL</label>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" rows="5" name="operation_detail" id="operation_detail">{{ $brief->laporan_udara->operation_detail ?? '' }}</textarea>
                                </div>
                                <br>
                                <div class="form-group">
                                    <label class="title h5">D. SURVIVOR DETAIL (if any)</label>
                                </div>
                                <div class="form-group">
                                    <a class="btn btn-positive" style="width: 400px;" href="{{ route('passenger_manifest.index', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}">PASSENGER MANIFEST
                                    </a>
                                </div>
                                <br>
                                <div class="form-group">
                                    <label class="title h5">E. OTHERS</label>
                                </div>
                                <div class="form-group">
                                    <textarea class="form-control" rows="5" name="others" id="others">{{ $brief->laporan_udara->others ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
		            <div class="card-footer">
		            	<div class="row">
	                		<div class="col">
	                			<button type="submit" class="btn btn-success">{{ isset($brief->laporan_udara) ? 'Kemaskini' : 'Hantar' }}</button>
	                		</div>
	                	</div>
		            </div>
		            {{ Form::close() }}
		        </div>
	        </div>
            <div class="col-md-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="card-title">Pangkalan</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{$brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama ?? '-' }}</h4>
                        <h6 class="card-title">No. Rujukan</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{$brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</h4>
                        <h6 class="card-title">Tarikh</h6>
                        <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d F Y') }}</h4>
                        <hr>
                        @permission('papar_permohonan')
                        <a href="{{ route('permohonan.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Maklumat Permohonan</button></a>
                        @endpermission
                        @permission('papar_penugasan')
                        <a href="{{ route('penugasan_pesawat.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Penugasan Pesawat</button></a>
                        @endpermission
                        @permission('papar_brief')
                        <a href="{{ route('mission_brief.show', $brief->id)}}"><button type="button" class="btn btn-default btn-block btn-sm">Mission Brief</button></a>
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
            addFlight: "{{ route('ajax.app.flight_add') }}"
        };

    let id = {{ $brief->laporan_udara->id ?? 0 }};

    $( document ).ready(function() {
        editor_config.selector = '#operation_detail, #others';
        tinymce.init(editor_config);
        if(id > 0)
        {
            addFlight(id);
        }
    });

    $( "#add_detail" ).click(function() {
        addFlight(0);
    });

    function addFlight(permohonan){
        axios.get(route.addFlight + '?id=' + permohonan)
            .then(function(response) {
                $('#detail_section').append(response.data);
                loadDate();
                loadTime();
            });
    }

    $('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    function loadDate() {
        $('.tarikh_departure').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
                time: true
            });
    }

    function loadTime() {
        $('.masa_departure').bootstrapMaterialDatePicker({
                format: 'DD-MM-YYYY HH:mm',
                time: true
            });
    }
</script>
@endsection
