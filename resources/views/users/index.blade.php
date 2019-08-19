@extends('layouts.app_new')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-select/bootstrap-select.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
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
                    <div class="card-body">
                        <button class="btn btn-primary pull-right" id="add-new-user"> Tambah Pengguna</button>
                        <h4 class="card-title">PENGGUNA</h4>
                        <div class="jawatan-data" data-jawatan="{{ json_encode($jawatans) }}"></div>
                        <div class="kategori-data" data-kategori="{{ json_encode($kategoris) }}"></div>
                        <div class="gred-data" data-gred="{{ json_encode($greds) }}"></div>
                        {{-- <h6 class="card-subtitle">Manage User</h6> --}}
                        <div id="userTable"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('users.create_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-select/bootstrap-select.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/validation.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    <script>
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
            },{
                name: "kategori_id",
                title: 'Kategori',
                type: "select",
                items: $('.kategori-data').data('kategori'),
                valueField: "Id",
                textField: "Name",
            },{
                name: "jawatan_id",
                title: 'Jawatan',
                type: "select",
                items: $('.jawatan-data').data('jawatan'),
                valueField: "Id",
                textField: "Name",
            },{
                name: "email",
                title: 'Email',
                type: "text"
            },{
                name: "gred_id",
                title: 'Gred',
                type: "select",
                items: $('.gred-data').data('gred'),
                valueField: "Id",
                textField: "Name",

            },{
                name: "current_role",
                title: "Peranan",
                type: "text",
                editing: false,
                filtering: false,
            },{
                type: "control"
            }];

            jsgridTable.customEditRow(function (item) {
                sessionForm = 'edit';
                formRevalidateReset();
                loadRoles(sessionForm, item['id']);
                userModal.find('.serialize-input').each(function (index) {
                    if ((this).id === 'password' || (this).id === 'password-confirm') {
                        $(this).val(item.fake_password);
                    } else {
                        $(this).val(item[(this).id]);
                    }
                });

                $('#created_by').html(item.created_by.first_name);

                userModal.find('.modal-title').html('CMS User Edit');
            }).customOnError(function (args) {
                isError = true;
                finishAjaxFormSpinner();
            }).customOnItemInserted(function (args) {
                if (!isError) {
                    finishForm();
                }
            }).customOnItemUpdated(function (args) {
                if (!isError) {
                    finishForm();
                }
            }).canInsert(false).setField(fields).setRoute(route).init("#userTable");

            userModal.find('form').submit(function (event) {
                event.preventDefault();
                isError = false;
                startAjaxFormSpinner();
                insertItem($(this));
                
            });

            $("#editing-modal").on("hidden.bs.modal", function(){
                $(this).removeData();
            });

            $('#add-new-user').on('click', function () {
                sessionForm = 'create';
                formRevalidateReset();
                userModal.find('.serialize-input').each(function (index) {
                    $(this).val('');
                });
                $('.actived').html('');
                active = '<label>Active</label><br><select id="active" name="active" class="selectpicker serialize-input" data-style="form-control btn-secondary"><option value=1 selected>Active</option><option value=2>In Active</option></select>';
                $('.actived').append(active);
                loadRoles(sessionForm, null);
            });

            function finishForm() {
                $('#userTable').jsGrid('loadData');
                finishAjaxFormSpinner();
                userModal.modal('hide');
            }

            function insertItem(array) {
                let item = getDataFromInArray(array);
                console.log(item);
                $('#userTable').jsGrid(sessionForm === 'create' ? 'insertItem' : 'updateItem', item);
            }
            function formRevalidateReset() {
                validationInput.jqBootstrapValidation('destroy');
                validationInput.jqBootstrapValidation();
            }

            function loadRoles(sessionForm, id){
                $('.roles').empty();
                let currentRole = '';
                if(sessionForm === 'edit') {
                    $('.password-sections').show();
                    let url = route.crole;
                    url = url.replace(':id', id);
                    axios.get(url)
                        .then(function(response) {
                            currentRole = response.data.id;
                            console.log(currentRole);
                        });
                } else {
                    $('.password-sections').hide();
                }

                axios.get(route.role)
                    .then(function(response) {
                        let roleList = '<label>Role</label><br><select id="roles" name="roles" class="selectpicker serialize-input" data-style="form-control btn-secondary">';
                        let roles = response.data;
                        $.each(roles, function( key, value ){
                            if(key == currentRole){
                                roleList += '<option value="' + key + '" selected>' + value + '</option>';
                            }else
                            {
                                roleList += '<option value="' + key + '">' + value + '</option>';
                            }
                        });
                        roleList += '</select>';
                        $('.roles').append(roleList);
                        $('.selectpicker').selectpicker('refresh');
                        formTitle();
                        userModal.modal('show');
                    });
            }

            function formTitle(){
                if(sessionForm === 'create') $('.modal-title').text('Tambah Pengguna');
                if(sessionForm === 'edit') $('.modal-title').text('Ubah Pengguna');
            }
        });
    </script>
@endsection