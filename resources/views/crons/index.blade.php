@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}

    <style>
        .jsgrid-edit-button {
            display: none;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Cron Scheduler</h4>
                        <h6 class="card-subtitle">Manage Cron</h6>
                        <div id="table-setting"></div>
                    </div>
                </div>
            </div>
        </div>
        @include('crons.cron-modal')
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
{{ Html::script('material-pro/js/jsgrid-custom.js') }}
{{ Html::script('js/report.js') }}
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
        $().ready(function() {
            let cronModal = $('#cron-modal');
            let route = {
                get: "{{ route('config.scheduler.index') }}",
                update: "{{ route('config.scheduler.update', ':id') }}",
            };

            let fields = [{
                name: "description",
                title: 'Description',
                type: "text",
            }, {
                name: "command_name",
                title: 'Command',
                type: "text",
                filtering: false,
            }, {
                name: "translator",
                title: 'Time Scheduled',
                type: "text",
                filtering: false,
            }, {
                name: "active",
                type: "select",
                title: "Status",
                filtering: false,
                items: [{
                        Name: "",
                        Id: null
                    },
                    {
                        Name: "In-Active",
                        Id: 0
                    },
                    {
                        Name: "Active",
                        Id: 1
                    }
                ],
                valueField: "Id",
                textField: "Name",
                itemTemplate: function(value, item) {
                    if (value === 1) {
                        return '<span class="label label-success">Active</span>';
                    } else {
                        return '<span class="label label-danger">InActive</span>';
                    }
                }
            }, {
                name: "last_running_time",
                title: "Last Running",
                type: "date",
            }];

            new CGrid().setField(fields)
                .customRowClick(function(args) {
                    let item = args.item;
                    $("#cron_hour").val(item.cron_array.hour);
                    $("#cron_minute").val(item.cron_array.minute);
                    $("#cron_day").val(item.cron_array.day);
                    $("#cron_month").val(item.cron_array.month);
                    $("#cron_dow").val(item.cron_array.dow);

                    cronModal.find('.serialize-input').each(function(i, obj) {
                        if ((this).id === 'active') {
                            $(this).attr('checked', item.active === 1);
                        } else {
                            $(obj).val(item[$(obj).attr('id')] == null ? "-" : item[$(obj).attr('id')]);
                        }
                    });

                    cronModal.attr('data-form', item.hashslug);
                    selector.trigger('change');
                    cronModal.modal('show');
                })
                .canInsert(false)
                .canEdit(false)
                .setRoute(route)
                .primaryKey('hash_slug')
                .init("#table-setting");

            cronModal.find('form').on('submit', function(e) {
                startAjaxFormSpinner();
                axios.patch(route.update.replace(":id", cronModal.data('form')), {
                    description: $('#description').val(),
                    command_name: $('#command_name').val(),
                    active: $('#active').is(':checked'),
                    cron: getFormattedCron().join(" ")
                }).then(function(response) {
                    $('#table-setting').jsGrid('loadData');
                    notifySuccess(response.data.message);
                    finishAjaxFormSpinner();
                    cronModal.modal('hide');
                }).catch(function(reason) {
                    notifyError(reason.response.data);
                    finishAjaxFormSpinner();
                });
                e.preventDefault();
            });

            let selector = $("#cron_hour, #cron_minute, #cron_day, #cron_month, #cron_dow");
            selector.on('change', function(e) {
                if ($(this).find('option:selected').hasClass('only_one')) {
                    $(this).removeAttr("multiple");
                } else {
                    $(this).attr("multiple", "multiple");
                }
                convertCronToString();
            });

            function getFormattedCron() {
                let selectedValue = [];
                let min = $("#cron_minute").val().toString();
                let hour = $("#cron_hour").val().toString();
                let day = $("#cron_day").val().toString();
                let month = $("#cron_month").val().toString();
                let dow = $("#cron_dow").val().toString();
                selectedValue.push(isBlank(min) ? "*" : min);
                selectedValue.push(isBlank(hour) ? "*" : hour);
                selectedValue.push(isBlank(day) ? "*" : day);
                selectedValue.push(isBlank(month) ? "*" : month);
                selectedValue.push(isBlank(dow) ? "*" : dow);

                return selectedValue;
            }

            function convertCronToString() {
                axios.get("{{ route('ajax.app.convert.cron') }}", {
                    params: {
                        "cron": getFormattedCron().join(" ")
                    }
                }).then(function(response) {
                    $('#cron_string').html(response.data.value);
                });
            }

            function isBlank(str) {
                return (!str || /^\s*$/.test(str));
            }
        });
    </script>
@endsection
