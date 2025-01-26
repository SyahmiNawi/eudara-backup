@extends('layouts.v2.content_main')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
    </style>
@endsection

@section('page')
    @include('layouts.v2.page_header', ['title' => 'User Profile','breadcrumbs' => [
                [
                    'name' => 'Profile',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title mt-0">Tukar Kata Laluan</h4>
                </div>
                <div class="card-body">
                    <br>
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <label class="form-label">Kata Laluan Sekarang</label><br>
                            <input type="password" class="form-control" name="password" required="required">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <label class="form-label">Kata Laluan Baru</label><br>
                            <input type="password" class="form-control" name="new_password" required="required">
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <label class="form-label">Sahkan Kata Laluan Baru</label><br>
                            <input type="password" class="form-control" name="comfirm_password" required="required">
                        </div>
                    </div>
                    <br>
                    <div style="text-align: center;">
                        <a href="{{ route('profil.index') }} " class="btn btn-secondary tw-w-40">
                            Kembali
                        </a>
                        <button type="submit" class="btn btn-success tw-w-40">Tukar Kata Laluan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script></script>
@endsection
