<div id="destroy-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form id="destroy-form" action="" data-form="" class="form-need-loading" method="POST">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Confirmation</h4>
                </div>
                <div class="modal-body">
                    <strong id="body-text">
                        Are you sure you want to <strong>DELETE</strong> this?
                    </strong>
                </div>
                <div class="modal-footer">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger">Confirm <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>
