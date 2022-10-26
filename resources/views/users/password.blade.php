@extends('layouts.app')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
@section('styles')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                {!! Form::model(null, [
                    'url' => route('profile.password.update'),
                    'class' => 'form form-need-loading',
                    'id' => 'form-penugasan_pesawat',
                ]) !!}
                {{ method_field('PATCH') }}
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title mt-0">Tukar Kata Laluan</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <br>
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <label>Kata Laluan Sekarang</label><br>
                                <input type="password" class="form-control" name="password" required="required">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <label>Kata Laluan Baru</label><br>
                                <input type="password" class="form-control" name="new_password" required="required">
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-6 offset-md-3">
                                <label>Sahkan Kata Laluan Baru</label><br>
                                <input type="password" class="form-control" name="comfirm_password" required="required">
                            </div>
                        </div>
                        <br>
                        <div style="text-align: center;">
                            <a href="{{ route('profil.index') }} " class="btn btn-positive">
                                Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">Tukar Kata Laluan</button>
                        </div>
                    </div>
                </div>
                {{ Form::close() }}
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script></script>
@endsection
