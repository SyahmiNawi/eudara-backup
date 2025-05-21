@extends('layouts.v2.content_admin')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
    </style>
@endsection

@section('page')
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12 tw-mt-48">
            <div class="card custom-card">
                                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title mt-0">Test Submit Email</h4>
                        <p class="card-category"></p>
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
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/validation.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
@endsection
