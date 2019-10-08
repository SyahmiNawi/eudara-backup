@extends('layouts.app_new')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
@section('styles')
@endsection

@section('content')
    <div class="container-fluid">
		<div class="row">
			<div class="col-md-12">
				<div class="card">
					<div class="card-header card-header-primary">
					<h4 class="card-title mt-0"> JANA LAPORAN</h4>
					<p class="card-category"> Flying hours</p>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-md-3 text-right"><h6>TARIKH PENUGASAN</h6></div>
							<div class="col-md-4">
							<input type="text" class="form-control" placeholder="Tarikh mula" id="start_date">
							</div>
							<div class="col-md-4">
							<input type="text" class="form-control" placeholder="Tarikh akhir" id="end_date">
							</div>
						</div><div class="clearfix">&nbsp;</div>
						<div class="row">
							<div class="col-md-3 text-right"><h6>NAMA PEGAWAI</h6></div>
							<div class="col-md-9">
					            <select class="form-control" name="pegawai" id="pegawai">
						          	@foreach ($pegawai as $user)
						          		<option value="{{ $user->id }}" {{ isset($data->rujukan_pegawai_id) ? $data->rujukan_pegawai_id == $user->id ? 'selected="selected"' : '' : '' }}>{{ $user->nama }}</option>
						          	@endforeach
						        </select>
							</div>
						</div>
						<div class="card-footer">
						<button type="button" class="btn btn-lg btn-info" id="jana">Jana</button>
						</div>
					</div>
				</div>
				<div class="card" id="laporan_janaan">
					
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
                flying: "{{ route('ajax.laporan.flying') }}",
            };

	$('#jana').click(function(){
		reset();
        start = $('#start_date').val();
        end = $('#end_date').val();
        id = $('#pegawai option:selected').val();
        axios.get(route.flying + '?start='+start+'&end='+end+'&id='+id)
            .then(function(response) {
                $('#laporan_janaan').append(response.data);
            });
	});

	function reset() {
		$('#laporan_janaan').html('');
	}

	$( document ).ready(function() {
        $('#start_date').bootstrapMaterialDatePicker({
            format: 'DD-MM-YYYY',
            time: false
        });

        $('#end_date').bootstrapMaterialDatePicker({
            format: 'DD-MM-YYYY',
            time: false
        });
    });
</script>
@endsection