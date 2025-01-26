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
        'title' => 'Flying Hours',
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
                        <div class="col-md-3 text-right">
                            <h6>TARIKH PENUGASAN</h6>
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Tarikh mula" id="start_date">
                        </div>
                        <div class="col-md-4">
                            <input type="text" class="form-control" placeholder="Tarikh akhir" id="end_date">
                        </div>
                    </div>
                    <div class="clearfix">&nbsp;</div>
                    <div class="row">
                        <div class="col-md-3 text-right">
                            <h6>NAMA PEGAWAI</h6>
                        </div>
                        <div class="col-md-9">
                            <select class="form-control select-control" name="pegawai" id="pegawai">
                                @foreach ($pegawai as $user)
                                    <option value="{{ $user->id }}"
                                        {{ isset($data->rujukan_pegawai_id) ? ($data->rujukan_pegawai_id == $user->id ? 'selected="selected"' : '') : '' }}>
                                        {{ $user->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-lg btn-primary tw-w-40" id="jana">Jana</button>
                </div>
            </div>
            <div class="card" id="laporan_janaan">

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

        $('#jana').click(function() {
            reset();
            start = $('#start_date').val();
            end = $('#end_date').val();
            id = $('#pegawai option:selected').val();
            axios.get(route.flying + '?start=' + start + '&end=' + end + '&id=' + id)
                .then(function(response) {
                    $('#laporan_janaan').append(response.data);
                });
        });

        function reset() {
            $('#laporan_janaan').html('');
        }

        $(document).ready(function() {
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
