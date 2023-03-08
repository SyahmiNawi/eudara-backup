<div class="col-md-12 row pr-5 mt-2 set-relative">
    <div class="col-md-12  row parent-in">
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part In</label>
                <input class="form-control part-in-input" type="text" name="part_in[]" value="{{ $data->part_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label class="title">Description</label>
                <input class="form-control part-in-desc" type="text" name="description_in[]" value="{{ $data->description_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part Number</label>
                <input class="form-control part-in-number" type="number" name="part_number_in[]" value="{{ $data->part_number_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Serial Number</label>
                <input class="form-control part-in-serial" type="text" name="serial_in[]" value="{{ $data->serial_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Quantity</label>
                <input class="form-control part-in-quantity" type="number" name="quantity_in[]" value="{{ $data->quantity_in ?? '' }}">
            </div>
        </div>
    </div>
    <div class="col-md-12  row parent-out">
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part Out</label>
                <input class="form-control part-out-input" type="text" name="part_out[]" value="{{ $data->part_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label class="title">Description</label>
                <input class="form-control part-out-desc" type="text" name="description_out[]" value="{{ $data->description_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part Number</label>
                <input class="form-control part-out-number" type="number" name="part_number_out[]" value="{{ $data->part_number_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Serial Number</label>
                <input class="form-control part-out-serial" type="text" name="serial_out[]" value="{{ $data->serial_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Quantity</label>
                <input class="form-control part-out-quantity" type="number" name="quantity_out[]" value="{{ $data->quantity_out ?? '' }}">
            </div>
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
