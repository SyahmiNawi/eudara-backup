<div id="import-modal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <form id="import-form" action="" class="form-need-loading" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <input type="hidden" id="import_id" name="import_id">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Import CSV</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                </div>
                <div class="modal-body">
                    <div class="p-t-20">
                        <div class="form-group">
                            <input type="file" name="file_csv" required accept="text/csv" class='file_csv' data-allowed-file-extensions="csv"/>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <a class="btn btn-default" data-dismiss="modal">Close</a>
                    <a class="btn btn-primary" href="{{ route('voucher.serial.sample.download') }}">Download Sample</a>
                    <button type="submit" class="btn btn-success">Import <i class="fa fa-spinner fa-spin" style="display: none"></i></button>
                </div>
            </div>
        </form>
    </div>
</div>