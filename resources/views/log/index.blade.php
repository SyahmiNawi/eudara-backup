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
                        <h4 class="card-title">Activity Log</h4>
                        <p class="card-category">Activity Log</p>
                    </div>
                    <div class="card-body">
                        <div id="logTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}

    <script>
        $().ready(function() {
            let route = {
                get: "{{ route('activity_log.index') }}"
            };

            let field = [{
                name: "nama",
                title: 'Nama',
                type: "text",
                itemTemplate: function (value, item) {
                    let jawatan = item?.user?.jawatans?.kod ?? ''
                    let user = item?.user?.nama ?? '-'
                    return jawatan + ' ' + user
                },
            }, {
                name: "cms_module",
                title: 'Module',
                type: "text",
            },
            {
                name: "cms_url",
                title: 'URL',
                type: "text",
            },
            {
                name: "ip_address",
                title: 'Ip Address',
                type: "text",
            },
            {
                name: "http_method",
                title: 'Method',
                type: "text",
            },{
                name: "action",
                title: 'Action',
                type: "text",
            },{
                name: "request_body",
                title: 'Body',
                type: "text",
                sorting: false,
                filtering: false
            },{
                name: "created_at",
                title: 'Date',
                type: "date"
            }];

            new CGrid()
                .setRoute(route)
                .setField(field)
                .canInsert(false)
                .canEdit(false)
                .init("#logTable");
        });
    </script>
@endsection
