@extends('layouts.app')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-tagsinput/css/bootstrap-tagsinput.css') }}

    <style>
        .jsgrid-edit-button {
            display: none !important;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">

        @include('layouts.section_header', ['title' => 'Mobile API Log'])
        <div class="row">
            <div class="col-12">
                <!-- Column -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Mobile API Log
                            <button id="print_this" class="btn waves-effect waves-light btn-info float-right"><i class="fa fa-print"></i></button>
                        </h4>
                        <h6 class="card-subtitle">Listing</h6>
                        <div id="logTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('report.report_modal')

@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    {{ Html::script('material-pro/js/report.js') }}
    <script>
        $().ready(function () {
            let route = {
                get: "{{ route('system.api.log') }}",
            };

            let field = [{
                name: "indexing",
                title: '#',
                type: "number",
                width: "10px",
                sorting: false,
                filtering: false,
                editing: false,
                inserting: false,
            },{
                name: "device_id",
                title: 'Device',
                type: "text",
                itemTemplate:function (value, item) {
                    return item.device ? item.device.device_id : null;
                }
            },{
                name: "api_url",
                title: 'URL',
                type: "text",
            },{
                name: "api_method",
                title: 'API Method',
                type: "text",
            },{
                name: "ip_address",
                title: 'IP Address',
                type: "text",
            },{
                name: "user_agent",
                title: 'User Agent',
                type: "text",
            },{
                name: "created_at",
                title: "Created At",
                type: "date",
            },{
                type: "control",
                deleteButton: false
            }];

            jsgridTable
                .canInsert(false)
                .setRoute(route)
                .setField(field)
                .canEdit(false)
                .init("#logTable");

            reportFormUrl('#report-modal',  'system', 'system.report.report');
        });
    </script>
@endsection