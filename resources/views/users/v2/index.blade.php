@extends('layouts.v2.content_admin')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
    </style>
@endsection

@section('page')
    @include('layouts.v2.page_header', ['title' => 'Pengguna','breadcrumbs' => [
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
                            <button class="btn btn-primary pull-right" id="add-new-user">
                            Tambah Pengguna</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div id="userTable"></div>
                </div>
                <div class="jawatan-data" data-jawatan="{{ json_encode($jawatans) }}"></div>
                <div class="role-data" data-role="{{ json_encode($roles) }}"></div>
                <div class="gred-data" data-gred="{{ json_encode($greds) }}"></div>
                <div class="negeri-data" data-negeri="{{ json_encode($negeris) }}"></div>
                <div class="pengkalan-data" data-pengkalan="{{ json_encode($pengkalans) }}"></div>
            </div>
        </div>
    </div>
    @include('users.v2.create_modal')
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-select/bootstrap-select.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/validation.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script>
        $('.remarks-sections').hide();
        let sessionForm = "create";
        let isError = false;
        let validationInput = $("input[required]").not("[type=submit]");
        let userModal = $('#editing-modal');

        $().ready(function () {

            let route = {
                get: "{{ route('users.index') }}",
                post: "{{ route('users.store') }}",
                update: "{{ route('users.update', ':id') }}",
                delete: "{{ route('users.destroy', ':id') }}",
                role: "{{ route('ajax.app.role') }}",
                crole: "{{ route('ajax.app.crole', ':id') }}"
            };

            let fields = [{
                name: "nama",
                title: 'Nama',
                type: "text",
            }, {
                name: "role",
                title: 'Peranan',
                type: "select",
                items: $('.role-data').data('role'),
                valueField: "Id",
                textField: "Name",
                itemTemplate: function(value, item) {
                    if (item['roles']['length'] > 0) {
                        let temp = '';
                        for (let i = 0; i < item['roles']['length']; i++) {
                            temp += item['roles'][i]['display_name'] + "<br>";
                        }

                        return temp;
                    }

                    return '-';
                },
                sorting: false
            }, {
                name: "jawatan_id",
                title: 'Jawatan',
                type: "select",
                items: $('.jawatan-data').data('jawatan'),
                valueField: "Id",
                textField: "Name",
            }, {
                name: "email",
                title: 'Email',
                type: "text"
            }, {
                name: "gred_id",
                title: 'Gred',
                type: "select",
                items: $('.gred-data').data('gred'),
                valueField: "Id",
                textField: "Name",

            }, {
                name: "no_kp",
                title: "No. KP",
                type: "text",
                editing: false,
            }, {
                type: "control"
            }];

            new CGrid().customEditRow(function(item) {
                sessionForm = 'edit';
                formRevalidateReset();
                loadRoles(sessionForm, item['roles']);
                userModal.find('.serialize-input').each(function(index) {
                    if ((this).id === 'password' || (this).id === 'password-confirm') {
                        $(this).val(item.fake_password);
                    } else {
                        $(this).val(item[(this).id]);
                    }
                });
                userModal.find('.modal-title').html('CMS User Edit');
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
            }).canInsert(false).setField(fields).setRoute(route).init("#userTable");

            userModal.find('form').submit(function(event) {
                event.preventDefault();
                isError = false;
                startAjaxFormSpinner();
                insertItem($(this));

            });

            $("#editing-modal").on("hidden.bs.modal", function() {
                $(this).removeData();
            });

            $('#add-new-user').on('click', function() {
                sessionForm = 'create';
                formRevalidateReset();
                userModal.find('.serialize-input').each(function(index) {
                    $(this).val('');
                });
                loadRoles(sessionForm, null);
            });

            function finishForm() {
                $('#userTable').jsGrid('loadData');
                finishAjaxFormSpinner();
            }

            function insertItem(array) {
                let item = getDataFromInArray(array);
                $('#userTable').jsGrid(sessionForm === 'create' ? 'insertItem' : 'updateItem', item);
                userModal.modal('hide');
            }

            function formRevalidateReset() {
                validationInput.jqBootstrapValidation('destroy');
                validationInput.jqBootstrapValidation();
            }

            function loadRoles(sessionForm, roles) {
                $('.roles-list').empty();
                let currentRole = [];
                if (sessionForm === 'edit') {
                    $('.password-sections').show();

                    for (let i = 0; i < roles.length; i++) {
                        currentRole.push(roles[i]['id'])
                    }
                } else {
                    $('.password-sections').hide();
                }

                axios.get(route.role)
                    .then(function(response) {

                        let roleList = '';
                        let roles = response.data;

                        $.each(roles, function( key, value ){
                            if(currentRole.indexOf(parseInt(key)) > -1)
                            {
                                roleList += '<option value="' + key + '" selected>' + value + '</option>';
                                if(value == 'TKPP')
                                {
                                    $('.remarks-sections').show();
                                } else {
                                    $('.remarks-sections').hide();
                                }
                            }else
                            {
                                roleList += '<option value="' + key + '">' + value + '</option>';
                            }
                        });
                        $('.roles-list').append(roleList);
                        formTitle();
                        userModal.modal('show');
                    });
            }

            function formTitle() {
                if (sessionForm === 'create') $('.modal-title').text('Tambah Pengguna');
                if (sessionForm === 'edit') $('.modal-title').text('Ubah Pengguna');
            }

            reportFormUrl('#report-modal',  'user', 'report.report.report')

            $(document).on('change', '#roles', function () {
                let name = $(this).find('option:selected').text();
                if(name === 'TKPP')
                {
                    $('.remarks-sections').show();
                } else {
                    $('.remarks-sections').hide();
                }
            });
        });
    </script>
@endsection
