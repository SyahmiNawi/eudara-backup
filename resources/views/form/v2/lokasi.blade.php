<div class="row !tw-pb-0 tw-mt-2 tw-pr-8 set-relative">
    <div class="col-md-4">
        <label class="form-label" style="margin-top : 8px">Latitude</label>
        <div class="input-group" style="margin-top: 0px">
            <select class="form-control select-control" name="cardinal_lat[]" required="required">
                <option value="">- Sila Pilih -</option>
                <option value="N" {{ isset($data->cardinal_lat) ? $data->cardinal_lat == 'N' ? 'selected="selected"' : '' : '' }}>N</option>
                <option value="S" {{ isset($data->cardinal_lat) ? $data->cardinal_lat == 'S' ? 'selected="selected"' : '' : '' }}>S</option>
             </select>&nbsp;&nbsp;
            <input type="text" name="degree_lat[]" class="form-control latitude-input" placeholder="degrees" value="{{ $data->degree_lat ?? '' }}" required="required">&deg;&nbsp;&nbsp;
            <input type="text" name="minute_lat[]" class="form-control latitude-input" placeholder="minutes" value="{{ $data->minute_lat ?? '' }}" required="required">'&nbsp;&nbsp;
            <input type="text" name="second_lat[]" class="form-control latitude-input" placeholder="seconds" value="{{ $data->second_lat ?? '' }}" required="required">"&nbsp;&nbsp;
        </div>
    </div>
    <div class="col-md-4">
        <label class="form-label" style="margin-top : 8px">Longitude</label>
        <div class="input-group" style="margin-top: 0px">
            <select class="form-control select-control" name="cardinal_long[]" required="required">
                <option value="">- Sila Pilih -</option>
                <option value="E" {{ isset($data->cardinal_long) ? $data->cardinal_long == 'E' ? 'selected="selected"' : '' : '' }}>E</option>
                <option value="W" {{ isset($data->cardinal_long) ? $data->cardinal_long == 'W' ? 'selected="selected"' : '' : '' }}>W</option>
             </select>&nbsp;&nbsp;
            <input type="text" class="form-control" name="degree_long[]" placeholder="degrees"  value="{{ $data->degree_long ?? '' }}" required="required">&deg;&nbsp;&nbsp;
            <input type="text" name="minute_long[]" class="form-control" placeholder="minutes" value="{{ $data->minute_long ?? '' }}" required="required">'&nbsp;&nbsp;
            <input type="text" name="second_long[]" class="form-control" placeholder="seconds" value="{{ $data->second_long ?? '' }}" required="required">"&nbsp;&nbsp;
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="form-label" style="margin-top : 8px">Tempat Pendaratan</label>
            <input type="text" class="form-control" name="tempat_pendaratan[]" placeholder=""  value="{{ $data->lokasi ?? '' }}">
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
