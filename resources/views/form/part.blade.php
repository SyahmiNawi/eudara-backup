<div class="col-md-12 row pr-5 mt-2 set-relative">
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Part In</label>
            <input class="form-control" type="text" name="part_in[]" value="{{ $data->part_in ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Part out</label>
            <input class="form-control" type="text" name="part_out[]" value="{{ $data->part_out ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Serial Number</label>
            <input class="form-control" type="text" name="serial[]" value="{{ $data->serial ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Quantity</label>
            <input class="form-control "type="number" name="quantity[]" value="{{ $data->quantity ?? '' }}">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
