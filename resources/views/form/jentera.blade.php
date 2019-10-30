<div class="row pr-5 set-relative">
    <div class="col-md-4">
        <label>Jenis Kenderaan / Jentera</label>
        <input type="text" class="form-control" name="jenis[]" value="{{ $data->jenis ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Kuantiti</label>
        <input type="number" class="form-control" name="kuantiti_jentera[]" value="{{ $data->kuantiti ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan_jentera[]" value="{{ $data->catatan ?? '' }}">
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>