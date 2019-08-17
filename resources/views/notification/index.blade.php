@extends('layouts.app')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-select/bootstrap-select.min.css') }}
    <style>
        .jsgrid-edit-button {
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        @include('layouts.section_header', ['title' => 'Notification'])
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <button class="btn waves-effect waves-light btn-info float-right m-r-10 m-l-10" id="new_notification">New Notification</button>
                        <h4 class="card-title">Notification
                        </h4>
                        <h6 class="card-subtitle">Manage</h6>
                        <div id="table-setting"></div>
                    </div>
                </div>
            </div>
        </div>
        @include('notification.notification-modal')
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-select/bootstrap-select.min.js') }}
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    <script>

        $().ready(function () {
            let notificationModal = $('#notification-modal');
            let route = {
                get: "{{ route('notification.index') }}",
                post: "{{ route('notification.store') }}"
            };

            let fields = [{
                name: "title",
                title: 'Title',
                type: "text",
            },{
                name: "body",
                title: 'Description',
                type: "text",
            }, {
                name: "remarks",
                title: 'Remarks',
                type: "text",
            },{
                name: 'created_at',
                type: 'date',
                title: 'Created At'
            },{
                name: "by",
                title: 'Sent By',
                type: "text",
                filtering: false,
                width: '50px'
            },{
                type: "control",
                deleteButton: false,
            }];

            jsgridTable.setField(fields)
                .canInsert(false)
                .canEdit(false)
                .setRoute(route)
                .init("#table-setting");

            $('#new_notification').on('click', function () {
                notificationModal.find('form').removeAttr('data-form');
                notificationModal.find('.serialize-input').val('');
                notificationModal.modal('show');
            });

            notificationModal.find('form').on('submit', function (e) {
                startAjaxFormSpinner();

                let data = {
                    body: $('#body').val(),
                    title: $('#title').val(),
                    remarks: $('#remarks').val()
                };

                let promise;
                promise = axios.post(route.post, data);

                promise.then(function(response) {
                    $('#table-setting').jsGrid('loadData');
                    notifySuccess(response.data.message);
                    finishAjaxFormSpinner();
                    notificationModal.modal('hide');
                }).catch(function (reason) {
                    notifyError(reason.response.data);
                    finishAjaxFormSpinner();
                });

                e.preventDefault();
            });
        });


    </script>
@endsection