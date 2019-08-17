@extends('layouts.app')

@section('styles')
    {{ Html::style('material-pro/plugins/c3/c3.min.css') }}
    {{ Html::style('material-pro/plugins/chartist-js/dist/chartist.min.css') }}
    {{ Html::style('material-pro/plugins/chartist-js/dist/chartist-init.css') }}
    {{ Html::style('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.css') }}
    {{ Html::style('assets/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style>

    </style>
@endsection

@section('content')
    <div class="container-fluid">
        @include('layouts.section_header', ['title' => 'Dashboard'])
        <div class="row el-element-overlay">
            <div class="col-md-6 col-lg-3 el-card-item">
                <div class="card el-card-avatar el-overlay-1">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round round-lg align-self-center round-primary"><i class="mdi mdi-account"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0 font-light text-left" id="total-mobile">-
                                    <i class="fa fa-spinner fa-spin text-primary card-spinner"></i>
                                </h3>
                                <h5 class="text-muted m-b-0">Total Mobile User</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 el-card-item">
                <div class="card el-card-avatar el-overlay-1">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round round-lg align-self-center round-danger"><i class="mdi mdi-file-document-box"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0 font-light text-left" id="total-hadith">-
                                    <i class="fa fa-spinner fa-spin text-primary card-spinner"></i>
                                </h3>
                                <h5 class="text-muted m-b-0">Total Hadith</h5>
                            </div>
                        </div>
                    </div>
                    <div class="el-overlay">
                        <ul class="el-info">
                            <li><a class="btn default btn-outline" href="#">Go to Hadith</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 el-card-item">
                <div class="card el-card-avatar el-overlay-1">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round round-lg align-self-center round-info"><i class="mdi mdi-message-alert"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0 font-light text-left" id="total-feedback">
                                    <i class="fa fa-spinner fa-spin text-primary card-spinner"></i>
                                </h3>
                                <h5 class="text-muted m-b-0">Feedback</h5>
                            </div>
                        </div>
                    </div>
                    <div class="el-overlay">
                        <ul class="el-info">
                            <li><a class="btn default btn-outline" href="#">Go to Feedback</a></li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 el-card-item">
                <div class="card el-card-avatar el-overlay-1">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round round-lg align-self-center round-warning"><i class="mdi mdi-star"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0 font-light text-left" id="total-rating">
                                    ? / 5
                                    <i class="fa fa-spinner fa-spin text-primary card-spinner"></i>
                                </h3>
                                <h5 class="text-muted m-b-0">Application Rating</h5>
                            </div>
                        </div>
                    </div>
                    <div class="el-overlay">
                        <ul class="el-info">
                            <li><a class="btn default btn-outline" href="#">Go to Rating</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Device Chart ( Total : <span id="total-device"></span> )</h3>
                        <h6 class="card-subtitle">Overview of Devices based on Operating System</h6>
                        <div id="visitor" style="height:290px; width:100%;"></div>
                        <i class="fa fa-spinner fa-spin text-primary card-spinner spinner-chart"></i>
                    </div>
                    <div>
                        <hr class="m-t-0 m-b-0">
                    </div>
                    <div class="card-body text-center ">
                        <ul class="list-inline m-b-0">
                            <li>
                                <h6 class="text-muted text-info"><i class="fa fa-circle font-10 m-r-10"></i>iOS</h6>
                            </li>
                            <li>
                                <h6 class="text-muted text-success"><i class="fa fa-circle font-10 m-r-10 "></i>Android</h6>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">Hadith's Status </h3>
                        <h6 class="card-subtitle">Overview of Hadith based on Status</h6>
                        <div id="status" style="height:290px; width:100%;"></div>
                        <i class="fa fa-spinner fa-spin text-primary card-spinner spinner-chart"></i>
                    </div>
                    <div>
                        <hr class="m-t-0 m-b-0">
                    </div>
                    <div class="card-body text-center ">
                        <ul class="list-inline m-b-0">
                            <li>
                                <h6 class="text-muted text-info"><i class="fa fa-circle font-10 m-r-10"></i>Sahih</h6>
                            </li>
                            <li>
                                <h6 class="text-muted text-success"><i class="fa fa-circle font-10 m-r-10 "></i>Hasan</h6>
                            </li>
                            <li>
                                <h6 class="text-muted text-warning"><i class="fa fa-circle font-10 m-r-10"></i>Daif</h6>
                            </li>
                            <li>
                                <h6 class="text-muted text-danger"><i class="fa fa-circle font-10 m-r-10 "></i>Maudhu</h6>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 col-xlg-12 col-md-12">
                <div class="card">
                    <div class="card-body">
                    </div>
                </div>    
            </div>    
        </div>

        <div class="row">
            <div class="col-md-12 col-lg-12">
                <div class="card">
                <div class="row">
                    <div class="col-lg-3 col-xlg-3 col-md-6">
                        <div class="card-body">
                            <h3 class="card-title m-b-30">Reviews</h3>
                        </div>
                    </div>
                    <div class="col-lg-9 col-xlg-9 col-md-6 b-l p-l-0">
                        <ul class="product-review">
                        </ul>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/chartist-js/dist/chartist.min.js') }}
    {{ Html::script('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.min.js') }}
    {{ Html::script('material-pro/plugins/d3/d3.min.js') }}
    {{ Html::script('material-pro/plugins/c3/c3.min.js') }}
    {{ Html::script('material-pro/js/animate-chartist.js') }}
    {{ Html::script('material-pro/js/dashboard1.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}


    <script>
        
    </script>
@endsection