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
					<p class="card-category">-</p>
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
		                    <div class="col-md-3 text-right"><h6>BASE OPERATION</h6></div>
		                    <div class="col-md-9">
		                    	@foreach (	$bases as $base )
			                      	<div class="form-check form-check-inline">
			                        	<label class="form-check-label" id="base">
			                          		<input class="form-check-input base" type="checkbox" name="base[]" value="{{ $base->id }}">{{ $base->nama }}
			                          		<span class="form-check-sign">
			                              			<span class="check"></span>
			                         		</span>
			                        		</label>
			                      	</div>
		                    	@endforeach
		                    </div>
		                </div>
		                <br>	
		                <div class="row">
		                    <div class="col-md-3 text-right"><h6>AIRCRAFT</h6></div>
		                	<div class="col-md-9">
		                    	@foreach (	$pesawats as $pesawat )
			                      	<div class="form-check form-check-inline">
			                        	<label class="form-check-label"  id="pesawat">
			                          		<input class="form-check-input pesawat" type="checkbox" name="pesawat[]" value="{{ $pesawat->id }}">{{ $pesawat->nama_pesawat }}
			                          		<span class="form-check-sign">
			                              			<span class="check"></span>
			                         		</span>
			                        		</label>
			                      	</div>
		                    	@endforeach
		                    </div>
		                </div>
		                <br>	
		                <div class="row">
		                    <div class="col-md-3 text-right"><h6>AGENSI MEMOHON</h6></div>
		                	<div class="col-md-9">
		                    	@foreach (	$agensis as $agensi )
			                      	<div class="form-check form-check-inline">
			                        	<label class="form-check-label" id="agensi">
			                          		<input class="form-check-input agensi" type="checkbox" name="agensi[]" value="{{ $agensi->id }}">{{ $agensi->nama }}
			                          		<span class="form-check-sign">
			                              			<span class="check"></span>
			                         		</span>
			                        		</label>
			                      	</div>
		                    	@endforeach
		                    </div>
		                </div>
		                <br>	
		                <div class="row">
		                    <div class="col-md-3 text-right"><h6>STATE OF OPERATION</h6></div>
		                	<div class="col-md-9">
		                    	@foreach (	$negeris as $negeri )
			                      	<div class="form-check form-check-inline">
			                        	<label class="form-check-label" id="state">
			                          		<input class="form-check-input state" type="checkbox" name="negeri[]" value="{{ $negeri->id }}">{{ $negeri->negeri }}
			                          		<span class="form-check-sign">
			                              			<span class="check"></span>
			                         		</span>
			                        	</label>
			                      	</div>
		                    	@endforeach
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
                jana: "{{ route('ajax.laporan.jana') }}",
            };

	$('#jana').click(function(){
		reset();
        start = $('#start_date').val();
        end = $('#end_date').val();
        var pesawat = [];
        var state = [];
        var base = [];
        var agensi = [];
        $("#pesawat input:checked").each(function () {
        		console.log($(this).val());
                pesawat.push($(this).val());
         });
        $("#state input:checked").each(function () {
        		console.log($(this).val());
                state.push($(this).val());
         });
        $("#base input:checked").each(function () {
        		console.log($(this).val());
                base.push($(this).val());
         });
        $("#agensi input:checked").each(function () {
        		console.log($(this).val());
                agensi.push($(this).val());
         });


        axios.post(route.jana, {
        	start: start,
        	end: end,
        	pesawat: pesawat,
        	base: base,
        	state: state,
        	agensi: agensi
        })
        .then(function(response) {
        	$('#laporan_janaan').append(response.data);
        })
        .catch(function (error) {
		    console.log(error);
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