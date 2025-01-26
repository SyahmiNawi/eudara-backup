<div class="row tw-pr-8 tw-mt-2 set-relative">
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
        <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
            viewBox="0 0 24 24">
            <title>delete</title>
            <path
                d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
        </svg>
    </a>
</div>
