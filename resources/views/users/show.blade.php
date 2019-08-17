@extends('layouts.app')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-select/bootstrap-select.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
@endsection

@section('content')
    <div class="container-fluid">
        @include('layouts.section_header', ['title' => 'My Profile'])
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">My Profile</h4>
                        <h6 class="card-subtitle">Manage Profile</h6>
                        <form novalidate id="user-form" action="{{ route('users.update', $user->id) }}" data-form="" class="form-need-loading" method="POST">
                            <div class="row p-t-20">
                                <div class="col-md-12 mb-3">
                                    <div>
                                        <span> Account Created By : <i id="created_by">{{ isset($user->created_by) ? $user->created_by->first_name : '' }}</i></span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>First Name</label>
                                        <div class="controls">
                                            <input type="text" id="first_name" class="form-control serialize-input" value="{{ $user->first_name }}" name="first_name" required data-validation-required-message="First Name is Required" placeholder="First Name * ">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Last Name</label>
                                        <div class="controls">
                                            <input type="text" id="last_name" class="form-control serialize-input" value="{{ $user->last_name }}"  name="last_name" required data-validation-required-message="Last Name is Required" placeholder="Last Name * ">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>User Name</label>
                                        <div class="controls">
                                            <input type="text" id="username" class="form-control serialize-input" value="{{ $user->username }}" name="username" required data-validation-required-message="Username is Required" placeholder="Username *">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>Active</label><br>
                                        <select id="active" name="active" class="selectpicker serialize-input" data-style="form-control btn-secondary">
                                            <option value=1>Active</option>
                                            <option value=2>In Actvie</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group ">
                                        <label>Phone Number</label>
                                        <div class="controls">
                                            <input type="text" id="mobile_phone" class="form-control serialize-input" value="{{ $user->mobile_phone }}" name="mobile_phone" placeholder="Mobile Phone">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group roles">
                                        <label>Role</label><br>
                                        <select class="selectpicker roles" data-style="form-control btn-secondary" title="">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group ">
                                        <label>Email</label>
                                        <div class="controls">
                                            <input type="email" id="email"  value="{{ $user->email }}"class="form-control serialize-input" name="email" required data-validation-required-message="Email is Required" placeholder="Email Address *" autocomplete="off">
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6 password-sections">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <div class="controls">
                                            <input type="password" id="password"  value="{{ $user->fake_password }}"class="form-control serialize-input"  name="password" required data-validation-required-message="Password is Required" placeholder="Password * " autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 password-sections">
                                    <div class="form-group">
                                        <label>Password Confirm</label>
                                        <div class="controls">
                                            <input type="password" id="password-confirm"  value="{{ $user->fake_password }}"class="form-control serialize-input"  name="password_confirmation" required data-validation-required-message="Confirmation Password is Required" placeholder="Confirm Password * " autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-success">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-select/bootstrap-select.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('material-pro/js/validation.js') }}
    {{ Html::script('material-pro/js/form.js') }}
    <script>
        let validationInput = $("input[required]").not("[type=submit]");

        let route = {
            role: "{{ route('ajax.app.role') }}",
            crole: "{{ route('ajax.app.crole', ':id') }}"
        };

        $().ready(function () {
            loadRoles({{ Auth::user()->id }});
        });

        $('#user-form').submit(function (e) {
            e.preventDefault();
            startAjaxFormSpinner();
            if (validationInput.jqBootstrapValidation("hasErrors")) {
                alert('error');
            } else {
                let item = getDataFromInArray($(this));
                axios.patch($(this).attr('action'), item).then(function (response) {
                    notifySuccess(response.data.message);
                    finishAjaxFormSpinner();
                }).catch(function (reason) {
                    notifyError(reason.response.data);
                    finishAjaxFormSpinner();
                });
            }
        });

        function loadRoles(id){
            $('.roles').empty();
            let currentRole = '';
            $('.password-sections').show();
            let url = route.crole;
            url = url.replace(':id', id);
            axios.get(url)
                .then(function(response) {
                    currentRole = response.data.id;
                });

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
                });
        }
    </script>
@endsection