@extends('layouts.v2.content_pesawat')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Jana Laporan',
        'breadcrumbs' => [
            [
                'name' => 'Jana Laporan',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">Laporan</div>
                        <div>
                            {{-- <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Laporan Udara</a> --}}
                        </div>
                    </div>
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
                </div>
                <div class="card-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <button type="button" class="btn btn-primary tw-w-40" id="jana">Jana</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <div class="card" id="laporan_janaan">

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
                pesawat.push($(this).val());
         });
        $("#state input:checked").each(function () {
                state.push($(this).val());
         });
        $("#base input:checked").each(function () {
                base.push($(this).val());
         });
        $("#agensi input:checked").each(function () {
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
