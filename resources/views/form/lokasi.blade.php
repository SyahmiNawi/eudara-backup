<div class="row pr-5 set-relative">
    <div class="col-md-4">
        <div class="form-group">
            <label>Latitude</label>
            <input type="text" id="lat" name="latitude[]" class="form-control" placeholder="e.g. N 03&deg; 24.668'" value="{{ $data->latitude ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Longitude</label>
            <input type="text" class="form-control" name="longitude[]" placeholder="e.g. E 103&deg; 45.321'"  value="{{ $data->longitude ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label>Tempat Pendaratan</label>
            <input type="text" class="form-control" name="tempat_pendaratan[]" placeholder=""  value="{{ $data->lokasi ?? '' }}">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>