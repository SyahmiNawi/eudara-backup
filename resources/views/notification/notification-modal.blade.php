<div id="notification-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form novalidate id="user-form" action="" data-form="" class="form-need-loading" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">BroadCast Detail</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="row p-t-20">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Title</label>
                                <div class="controls">
                                    <input type="text" id="title" class="form-control serialize-input" name="title" placeholder="Title of Notification">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Description</label>
                                <div class="controls">
                                    <textarea type="text" id="body" class="form-control serialize-input" name="body" placeholder="Description of Notification" rows=3></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Remarks (Optional)</label>
                                <div class="controls">
                                    <textarea type="text" id="remarks" class="form-control serialize-input" name="message" placeholder="Description of Notification" rows=2></textarea>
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