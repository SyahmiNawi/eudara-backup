<div id="editing-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form novalidate id="user-form" action="" data-form="" class="form-need-loading" method="POST">
            <input type="hidden" id="id" class="serialize-input" name="id">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">CMS User Create</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                        <div class="row p-t-20">
                            <div class="col-md-12 mb-3">
                                <div>
                                    <span> Account Created By : <i id="created_by"></i></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>First Name</label>
                                    <div class="controls">
                                        <input type="text" id="first_name" class="form-control serialize-input" name="first_name" required data-validation-required-message="First Name is Required" placeholder="First Name * ">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Last Name</label>
                                    <div class="controls">
                                        <input type="text" id="last_name" class="form-control serialize-input"  name="last_name" required data-validation-required-message="Last Name is Required" placeholder="Last Name * ">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label>User Name</label>
                                    <div class="controls">
                                        <input type="text" id="username" class="form-control serialize-input" name="username" required data-validation-required-message="Username is Required" placeholder="Username *">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group actived">
                                    <label>Active</label><br>
                                    <select id="active" name="active" class="selectpicker serialize-input" data-style="form-control btn-secondary">
                                        <option value=1 selected>Active</option>
                                        <option value=2>In Active</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group ">
                                    <label>Phone Number</label>
                                    <div class="controls">
                                        <input type="text" id="mobile_phone" class="form-control serialize-input" name="mobile_phone" placeholder="Mobile Phone">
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
                                        <input type="email" id="email" class="form-control serialize-input" name="email" required data-validation-required-message="Email is Required" placeholder="Email Address *" autocomplete="off">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6 password-sections">
                                <div class="form-group">
                                    <label>Password</label>
                                    <div class="controls">
                                        <input type="password" id="password" class="form-control serialize-input"  name="password" required data-validation-required-message="Password is Required" placeholder="Password * " autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 password-sections">
                                <div class="form-group">
                                    <label>Password Confirm</label>
                                    <div class="controls">
                                        <input type="password" id="password-confirm" class="form-control serialize-input"  name="password_confirmation" required data-validation-required-message="Confirmation Password is Required" placeholder="Confirm Password * " autocomplete="off">
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-dismiss="modal">Close</a>
                    <button type="submit" class="btn btn-success">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>