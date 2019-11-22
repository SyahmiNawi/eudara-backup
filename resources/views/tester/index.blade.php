@extends('layouts.app_new')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
{{ Html::style('material-pro/plugins/c3/c3.min.css') }}
{{ Html::style('material-pro/plugins/chartist-js/dist/chartist.min.css') }}
{{ Html::style('material-pro/plugins/chartist-js/dist/chartist-init.css') }}
{{ Html::style('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.css') }}
@section('styles')
    <style type="text/css">
        ul#listing li {
        display: inline;
        }

        .ct-series .ct-line {
          stroke-width: 2px;
        }

        @media print{@page {size: landscape}}

    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title mt-0">Test Submit Email</h4>
                        <p class="card-category"> -</p>
                    </div>
                    <div class="card-body" style="text-align: center;">
                        {!!  Form::open(['url' => route('test.send'), 'class' => 'form form-need-loading', 'id' => 'form-test']) !!}
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <div class="col-md-12">
                                    <input type="text" class="form-control" name="email" placeholder="Email">
                                </div>
                                <br>
                                <div class="col-md-12">
                                    <textarea name="content" class="form-control" placeholder="content" rows="5"></textarea>
                                </div>
                                <br>
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-positive">Send Email</button>
                                </div>
                            </div>
                        </div>
                        {{ Form::close() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
{{ Html::script('material-pro/plugins/chartist-js/dist/chartist.min.js') }}
{{ Html::script('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.min.js') }}
{{ Html::script('material-pro/plugins/d3/d3.min.js') }}
{{ Html::script('material-pro/plugins/c3/c3.min.js') }}
{{ Html::script('material-pro/js/animate-chartist.js') }}
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
@endsection