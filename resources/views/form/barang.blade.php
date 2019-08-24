<div class="row">
	<div class="col-md-9">
        <div class="form-group">
            <label class="title">Jenis Barang</label>
            <input type="text" class="form-control" placeholder="" name="jenis_barang[]" value="{{ $data->jenis ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="title">Berat</label>
            <input type="text" class="form-control" placeholder="(KG)" name="berat_barang[]" value="{{ $data->berat ?? '' }}">
        </div>
    </div>
</div>