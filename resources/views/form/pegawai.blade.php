<div class="row pr-5 set-relative">
	<div class="col-md-6">
        <div class="form-group">
            <label>Nama Pegawai</label>
            <input type="text" class="form-control" name="nama_pegawai[]" value="{{ $data->nama ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label>Jawatan Pegawai</label>
            <input type="text" class="form-control" name="jawatan_pegawai[]" value="{{ $data->jawatan ?? '' }}">
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="form-group">
            <label>No. HP Pegawai</label>
            <input type="text" class="form-control" name="phone_pegawai[]" value="{{ $data->no_phone ?? '' }}">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>