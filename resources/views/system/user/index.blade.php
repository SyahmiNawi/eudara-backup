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

        @include('layouts.section_header', ['title' => 'User Log'])
        <div class="row">
            <div class="col-12">
                <!-- Column -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">User Log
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
                get: "{{ route('system.log') }}",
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
                name: "subject",
                title: 'Subject',
                type: "text",
            },{
                name: "origin_call",
                title: 'From',
                type: "text",
            },{
                name: "user_id",
                title: 'In Charge',
                type: "text",
                itemTemplate:function (value, item) {
                    return item.user ? item.user.username : null;
                }
            },{
                name: "ip_address",
                title: 'IP Address',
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