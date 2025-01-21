<div class="col-md-12 row !tw-pb-0 pr-5 tw-mt-2 set-relative">
    <div class="col-md-12  row parent-in">
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">Part name</label>
                <input class="form-control part-in-input" type="text" name="part_in[]" value="{{ $data->part_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label class="form-label">Description</label>
                <input class="form-control part-in-desc" type="text" name="description_in[]" value="{{ $data->description_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">Part Number</label>
                <input class="form-control part-in-number" type="number" min="0" name="part_number_in[]" value="{{ $data->part_number_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">Serial Number In</label>
                <input class="form-control part-in-serial" type="text" name="serial_in[]" value="{{ $data->serial_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">Quantity</label>
                <input class="form-control part-in-quantity" type="number" min="0" name="quantity_in[]" value="{{ $data->quantity_in ?? '' }}">
            </div>
        </div>
        <div class="col-md-1">
            <div class="form-group">
                <label class="form-label">Unit</label>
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
                <label class="form-label">Part Out</label>
                <input class="form-control part-out-input" type="text" name="part_out[]" value="{{ $data->part_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-3">
            {{-- <div class="form-group">
                <label class="form-label">Description</label>
                <input class="form-control part-out-desc" type="text" name="description_out[]" value="{{ $data->description_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-2">
            {{-- <div class="form-group">
                <label class="form-label">Part Number</label>
                <input class="form-control part-out-number" type="number" name="part_number_out[]" value="{{ $data->part_number_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-2">
            <div class="form-group">
                <label class="form-label">Serial Number Out</label>
                <input class="form-control part-out-serial" type="text" name="serial_out[]" value="{{ $data->serial_out ?? '' }}">
            </div>
        </div>
        <div class="col-md-2">
            {{-- <div class="form-group">
                <label class="form-label">Quantity</label>
                <input class="form-control part-out-quantity" type="number" name="quantity_out[]" value="{{ $data->quantity_out ?? '' }}">
            </div> --}}
        </div>
        <div class="col-md-1">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
            viewBox="0 0 24 24">
            <title>delete</title>
            <path
                d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
        </svg>
    </a>
</div>
