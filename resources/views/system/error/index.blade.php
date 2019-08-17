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

        @include('layouts.section_header', ['title' => 'Error Log'])
        <div class="row">
            <div class="col-12">
                <!-- Column -->
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Error Log
                            <button id="print_this" class="btn waves-effect waves-light btn-info float-right"><i class="fa fa-print"></i></button>
                            <button type="button" class="btn btn-danger waves-effect pull-right mr-1" id="clear-log"><i class="fa fa-trash"></i></button>
                        </h4>
                        <h6 class="card-subtitle">Listing</h6>
                        <div id="logTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('report.report_modal')
    @include('system.error.error-modal')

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
            let destroyModal = $('#destroy-modal');

            setDeleteTextInModal('Are you sure to clear all the log?');

            let route = {
                get: "{{ route('system.error.log') }}",
                refresh: "{{ route('ajax.app.error.cleared') }}"
            };

            $('#clear-log').on('click', function () {
                $(this).find('i').addClass('fa-spin');
                $(this).attr('disabled', true);
                destroyModal.modal('show');
            });

            destroyModal.find('#destroy-form').submit(function (e) {
                e.preventDefault();

                axios.post(route.refresh).then(function (value) {
                    $('#logTable').jsGrid('loadData');
                    $('#clear-log').find('i').removeClass('fa-spin');
                    $('#clear-log').attr('disabled', false);
                    destroyModal.modal('hide');
                    finishAjaxFormSpinner();
                }).catch(function (reason) {
                    notifyError(reason.response.data);
                    $('#clear-log').find('i').removeClass('fa-spin');
                    $('#clear-log').attr('disabled', false);
                    destroyModal.modal('hide');
                    finishAjaxFormSpinner();
                });
            });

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
                name: "error_file",
                title: 'Error File',
                type: "text"
            }, {
                name: 'error_message',
                title: 'Message',
                type: 'textarea'
            },{
                name: 'error_code',
                title: 'Error Code',
                type: 'number'
            },{
                name: 'error_line',
                title: 'Error Line',
                type: 'number'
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
                .customRowClick(function (args) {
                    $('#error-modal').find('.serialize-input').each(function (i, obj) {
                        $(obj).val(args.item[$(obj).attr('id')] == null ? "-" : args.item[$(obj).attr('id')]);
                    });
                    $('#error-modal').modal('show');
                })
                .init("#logTable");

            reportFormUrl('#report-modal',  'system', 'system.report.report');
        });
    </script>
@endsection