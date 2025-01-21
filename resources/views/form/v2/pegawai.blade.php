<div class="row !tw-pb-0 tw-pr-8 tw-mt-2 set-relative">
	<div class="col-md-6">
        <div class="form-group">
            <label class="form-label">Nama Pegawai</label>
            <input type="text" class="form-control" name="nama_pegawai[]" value="{{ $data->nama ?? '' }}">
        </div>
    </div>
    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Jawatan Pegawai</label>
            <input type="text" class="form-control" name="jawatan_pegawai[]" value="{{ $data->jawatan ?? '' }}">
        </div>
    </div>

    <div class="col-md-3">
        <div class="form-group">
            <label class="form-label">No. HP Pegawai</label>
            <input type="text" class="form-control" name="phone_pegawai[]" value="{{ $data->no_phone ?? '' }}">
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
