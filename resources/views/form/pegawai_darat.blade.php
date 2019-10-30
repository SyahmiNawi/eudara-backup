<div class="row pr-5 set-relative">
    <div class="col-md-4">
        <label>Nama dan Pangkat</label>
        <input type="text" class="form-control" name="nama_pegawai[]" value="{{ $data->nama ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Tugas</label>
        <input type="text" class="form-control" name="tugas[]" value="{{ $data->tugas ?? '' }}">
    </div>
    <div class="col-md-4">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan_pegawai[]" value="{{ $data->catatan ?? '' }}">
    </div>  
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>