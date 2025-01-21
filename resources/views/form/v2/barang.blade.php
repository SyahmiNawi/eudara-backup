<div class="row !tw-pb-0 tw-mt-2 tw-pr-8 set-relative">
	<div class="col-md-9">
        <div class="form-group">
            <label class="form-label">Jenis Barang</label>
            <input type="text" class="form-control" placeholder="" name="jenis_barang[]" value="{{ $data->jenis ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Berat</label>
            <input type="number" class="form-control" placeholder="(KG)" name="berat_barang[]" value="{{ $data->berat ?? '' }}">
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
