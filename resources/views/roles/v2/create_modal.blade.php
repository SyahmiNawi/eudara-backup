<div id="editing-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form novalidate id="user-form" action="" data-form="" class="form-need-loading" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">CMS User Create</h4>
                    <button type="button" class="close" data-bs-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="row p-t-20">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Name</label>
                                <div class="controls">
                                    <input type="text" id="name" class="form-control serialize-input" name="name" required data-validation-required-message="Name is Required">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Display Name</label>
                                <div class="controls">
                                    <input type="text" id="display_name" class="form-control serialize-input"  name="display_name" required data-validation-required-message="Display Name is Required">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12 tw-mt-3">
                            <div class="form-group ">
                                <label class="form-label">Description</label>
                                <div class="controls">
                                    <input type="text" id="description" class="form-control serialize-input" name="description" required data-validation-required-message="Description is Required">
                                </div>
                            </div>
                        </div>
                        <input type="hidden" class="serialize-input" name="id" id="id">
                        <div class="col-md-12 permission-sections">
                            <div class="form-group roles-list row">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-bs-dismiss="modal">Close</a>
                    <button type="submit" class="btn btn-success">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>
