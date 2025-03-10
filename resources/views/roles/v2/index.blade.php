@extends('layouts.v2.content_admin')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
    </style>
@endsection

@section('page')
    @include('layouts.v2.page_header', ['title' => 'Peranan & Akses','breadcrumbs' => [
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
                            <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <button class="btn btn-primary pull-right" id="add-new-role">
                            Tambah Peranan</button>
                        </div>
                    </div>
                </div>
                <div class="card-body table-wrapper">
                    <div style="min-width: 1000px !important" id="roleTable"></div>
                </div>
            </div>
        </div>
    </div>
    @include('roles.v2.create_modal')
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/validation.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
        let sessionForm = "create";
        let isError = false;
        let validationInput = $("input[required]").not("[type=submit]");
        let roleModal = $('#editing-modal');
        $().ready(function() {
            let route = {
                get: "{{ route('roles.index') }}",
                post: "{{ route('roles.store') }}",
                update: "{{ route('roles.update', ':id') }}",
                delete: "{{ route('roles.destroy', ':id') }}",
                permission: '{{ route('ajax.app.permission') }}',
                supervisor: '{{ route('ajax.app.supervisor') }}',
                cpermission: '{{ route('ajax.app.cpermission', ':id') }}',
            };

            let field = [{
                name: 'display_name',
                title: 'Display Name',
                type: 'text'
            }, {
                name: 'description',
                title: 'Description',
                type: 'text'
            }, {
                type: "control"
            }];

            new CGrid().customEditRow(function(item) {
                sessionForm = 'edit';
                formRevalidateReset();

                roleModal.find('.serialize-input').each(function(index) {
                    $(this).val(item[(this).id]);
                });
                roleModal.find('.modal-title').html('CMS Role Edit');
                loadPermission(sessionForm, item['id'], item['supervisor_id'])
            }).customOnError(function(args) {
                isError = true;
                finishAjaxFormSpinner();
            }).customOnItemInserted(function(args) {
                if (!isError) {
                    finishForm();
                }
            }).customOnItemUpdated(function(args) {
                if (!isError) {
                    finishForm();
                }
            }).canInsert(false).setField(field).setRoute(route).init("#roleTable");

            roleModal.find('form').submit(function(event) {
                event.preventDefault();
                isError = false;
                if (validationInput.jqBootstrapValidation("hasErrors")) {
                    finishAjaxFormSpinner();
                } else {
                    startAjaxFormSpinner();
                    insertItem($(this));
                }
            });

            $("#editing-modal").on("hidden.bs.modal", function() {
                $(this).removeData();
            });

            $('#add-new-role').on('click', function() {
                sessionForm = 'create';
                loadPermission(sessionForm, null, null);
                formRevalidateReset();
                roleModal.find('.serialize-input').each(function(index) {
                    $(this).val('');
                });

                roleModal.find('.modal-title').html('CMS Role Create');
            });

            function finishForm() {
                $('#roleTable').jsGrid('loadData');
                finishAjaxFormSpinner();
                roleModal.modal('hide');
            }

            function insertItem(array) {
                let item = getDataFromInArray(array);
                if (sessionForm === 'create') {
                    delete item['id'];
                    $('#roleTable').jsGrid('insertItem', item);
                } else {
                    $('#roleTable').jsGrid('updateItem', item);
                }
            }

            function formRevalidateReset() {
                validationInput.jqBootstrapValidation('destroy');
                validationInput.jqBootstrapValidation();
            }

            function loadPermission(sessionForm, id, supervisor) {
                $('.roles-list').empty();
                $('#supervisor').empty();
                axios.get(route.permission)
                    .then(function(response) {
                        let rolesList = '';
                        let roles = response.data;
                        var categories = {};
                        $.each(roles, function(key, value) {
                            var item = roles[key];
                            var category = item.category;
                            var subcategory = item.subcategory;

                            if (!categories[category]) {
                                categories[category] = [];
                            }

                            if (!categories[category].includes(subcategory)) {
                                categories[category].push({
                                    subcategory: subcategory,
                                    id: item.id,
                                });
                            }
                        });

                        //loop the categories
                        $.each(categories, function(key, value) {
                            rolesList += '<div class="col-md-12 mt-3" ><h5 style="font-weight: bold" class="tw-mb-1">' + key + '</h5></div><div class="row tw-mb-3">';
                            $.each(value, function(key, value) {
                                rolesList += '<div class="col-md-3"><div class="form-check form-switch">' +
                                    '<input id="role_' + value.id + '" type="checkbox" role="switch" name="role_' + value
                                    .id + '" class="serialize-input mr-1 form-check-input"><label class="form-check-label" for="role_' + value.id +'">' +
                                    value.subcategory +
                                    '</label></div></div>'
                            });
                            rolesList += '</div>';
                            if(key != 'Training Schedule') {rolesList += '<hr/>'}
                        });

                        console.log(categories);

                        $('.roles-list').append(rolesList);

                        if (sessionForm == 'create') {
                            roleModal.modal('show');
                        } else {
                            let url = route.cpermission.replace(':id', id);
                            axios.get(url)
                                .then(function(response) {
                                    $.each(response.data, function(key, value) {
                                        $('#role_' + value.permission_id).attr('checked', true);
                                    });
                                });
                            roleModal.modal('show');
                        }
                    });

                axios.get(route.supervisor)
                    .then(function(response) {
                        let spvr = response.data;
                        append = '<option value="null">Tiada</option>';
                        if (supervisor != null) {
                            $.each(spvr, function(key, value) {
                                if (value.id != id) {
                                    if (supervisor == value.id) {
                                        append += '<option value="' + value.id + '" selected>' + value
                                            .display_name + '</option>'
                                    } else {
                                        append += '<option value="' + value.id + '">' + value
                                            .display_name + '</option>'
                                    }
                                }
                            });
                            $('#supervisor').append(append);
                        } else {
                            $.each(spvr, function(key, value) {
                                if (value.id != id) {
                                    append += '<option value="' + value.id + '" >' + value
                                        .display_name + '</option>'
                                }
                            });

                            $('#supervisor').append(append);
                        }
                    });
            }

            reportFormUrl('#report-modal',  'role', 'report.report.report')
        });
    </script>
@endsection
