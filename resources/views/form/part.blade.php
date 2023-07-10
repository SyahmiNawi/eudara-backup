<div class="col-md-12 row pr-5 mt-2 set-relative">
    <div class="col-md-12  row parent-in">
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part name</label>
                <input class="form-control part-in-input" type="text" name="part_in[]" value="{{ $data->part_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="title">Description</label>
                <input class="form-control part-in-desc" type="text" name="description_in[]" value="{{ $data->description_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Part Number</label>
                <input class="form-control part-in-number" type="number" min="0" name="part_number_in[]" value="{{ $data->part_number_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Serial Number In</label>
                <input class="form-control part-in-serial" type="text" name="serial_in[]" value="{{ $data->serial_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Quantity</label>
                <input class="form-control part-in-quantity" type="number" min="0" name="quantity_in[]" value="{{ $data->quantity_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-1">
            <div class="form-group">
                <label class="title">Unit</label>
                <select class="form-control select-control" name="unit[]">
                    <option value="">- Sila Pilih -</option>
                    <option value="MM" {{ isset($data->unit) ? $data->unit == 'MM' ? 'selected="selected"' : '' : '' }}>MM</option>
                    <option value="CM" {{ isset($data->unit) ? $data->unit == 'CM' ? 'selected="selected"' : '' : '' }}>CM</option>
                    <option value="Meter" {{ isset($data->unit) ? $data->unit == 'Meter' ? 'selected="selected"' : '' : '' }}">Meter</option>
                    <option value="Kilometer" {{ isset($data->unit) ? $data->unit == 'Kilometer' ? 'selected="selected"' : '' : '' }}>Kilometer</option>
                    <option value="Inch" {{ isset($data->unit) ? $data->unit == 'Inch' ? 'selected="selected"' : '' : '' }}>Inch</option>
                    <option value="Foot" {{ isset($data->unit) ? $data->unit == 'Foot' ? 'selected="selected"' : '' : '' }}>Foot</option>
                    <option value="Yard" {{ isset($data->unit) ? $data->unit == 'Yard' ? 'selected="selected"' : '' : '' }}>Yard</option>
                    <option value="Miles" {{ isset($data->unit) ? $data->unit == 'Miles' ? 'selected="selected"' : '' : '' }}>Miles</option>
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-12  row parent-out">
        <div class="col-md-2">
            {{-- <div class="form-group">
                <label class="title">Part Out</label>
                <input class="form-control part-out-input" type="text" name="part_out[]" value="{{ $data->part_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-3">
            {{-- <div class="form-group">
                <label class="title">Description</label>
                <input class="form-control part-out-desc" type="text" name="description_out[]" value="{{ $data->description_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-2">
            {{-- <div class="form-group">
                <label class="title">Part Number</label>
                <input class="form-control part-out-number" type="number" name="part_number_out[]" value="{{ $data->part_number_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="title">Serial Number Out</label>
                <input class="form-control part-out-serial" type="text" name="serial_out[]" value="{{ $data->serial_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            {{-- <div class="form-group">
                <label class="title">Quantity</label>
                <input class="form-control part-out-quantity" type="number" name="quantity_out[]" value="{{ $data->quantity_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-1">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
