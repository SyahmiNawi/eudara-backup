<div class="row pr-5 set-relative">
	<div class="col-md-9">
        <div class="form-group">
            <label class="title">Jenis Barang</label>
            <input type="text" class="form-control" placeholder="" name="jenis_barang[]" value="{{ $data->jenis ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Berat</label>
            <input type="number" class="form-control" placeholder="(KG)" name="berat_barang[]" value="{{ $data->berat ?? '' }}">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>