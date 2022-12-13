@extends('layouts.app_admin')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-header-info">
                        <h4 class="card-title">Tetapan Gred</h4>
                        <p class="card-category">Tetapan Gred Pengguna Sistem</p>
                    </div>
                    <div class="card-body">
                        <div class="pull-right d-flex">
                            <button id="print_this" class="btn waves-effect waves-light btn-info mr-2"><i class="fa fa-print"></i></button>
                        </div>
                        <br>
                        <div id="gredTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('gred.index') }}",
                post: "{{ route('gred.store') }}",
                update: "{{ route('gred.update', ':id') }}",
                delete: "{{ route('gred.destroy', ':id') }}",
            };

            let field = [{
                name: "kod",
                title: 'Kod',
                type: "text",
                width: '30%'
            }, {
                type: "control",
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .customInsertData(
                    function(insertingClient) {
                        if (insertingClient.kod != '') {
                            return axios.post(route.post, insertingClient)
                                .then(function(response) {
                                    notifySuccess(response.data.message);
                                    return response.data.data;
                                }).catch(function(reason) {
                                    $(jsName).jsGrid('onError', reason);
                                    notifyError(reason.response.data);
                                })
                        } else {
                            notifyError('Field cannot be empty');
                        }
                    })
                .init("#gredTable");

            reportFormUrl('#report-modal',  'gred', 'report.report.report')
        });
    </script>
@endsection
