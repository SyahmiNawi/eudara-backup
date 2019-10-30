<div class="row pr-5 set-relative">
    <div class="col-md-4">
        <label>Peralatan</label>
        <input type="text" class="form-control" name="peralatan[]" value="{{ $data->peralatan ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Kuantiti</label>
        <input type="number" class="form-control" name="kuantiti_peralatan[]" value="{{ $data->kuantiti ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan_peralatan[]" value="{{ $data->catatan ?? '' }}">
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>