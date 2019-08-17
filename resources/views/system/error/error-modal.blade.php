<div id="error-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form>
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">View Error Info</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                        <div class="row p-t-20">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label>File Name</label>
                                    <div class="controls">
                                        <input type="text" id="error_file" class="form-control serialize-input" name="error_file"  title="" readonly value="-">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Error Code</label>
                                    <div class="controls">
                                        <input type="number" id="error_code" class="form-control serialize-input" name="error_code"  title="" readonly value="-">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Error Line Number</label>
                                    <div class="controls">
                                        <input type="number" id="error_line" class="form-control serialize-input" name="error_line"  title="" readonly value="-">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <label>Error Message</label>
                                    <div class="controls">
                                        <textarea id="error_message" class="form-control serialize-input" name="error_message"  title="" rows="5" readonly></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group ">
                                    <label>Error Stack Trace</label>
                                    <div class="controls">
                                        <textarea id="error_trace" class="form-control serialize-input" name="error_trace"  title="" rows="15" readonly></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-dismiss="modal">Close</a>
                </div>
            </div>
        </form>
    </div>
</div>