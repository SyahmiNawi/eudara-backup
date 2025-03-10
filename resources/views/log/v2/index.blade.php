@extends('layouts.v2.content_admin')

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
    @include('layouts.v2.page_header', ['title' => 'Activity Log', 'breadcrumbs' => [
                [
                    'name' => 'List',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">List</div>
                        <div>

                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="logTable"></div>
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
