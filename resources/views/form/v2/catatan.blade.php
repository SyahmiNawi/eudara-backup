<div class="row !tw-pb-0 tw-pr-8 tw-mt-2 set-relative">
	<div class="col-md-3">
		<div class="form-group">
		    <label for="kpd">Maklumat KPD</label>
		    <input type="text" class="form-control" id="kpd" placeholder="" name="maklumat_kpd[]" value="{{ $data->maklumat_kpd ?? '' }}">
		</div>
    </div>
    <div class="col-md-3">
    	<div class="form-group">
			<label for="inputPassword4">Nama Penerima</label>
			<input type="text" class="form-control" id="penerima" placeholder="" name="penerima[]" value="{{ $data->penerima ?? '' }}">
		</div>
    </div>
    <div class="col-md-3">
    	<div class="form-group">
		    <label for="inputPassword4">KTW</label>
		    <input type="text" class="form-control" id="kwt" placeholder="" name="kwt[]" value="{{ $data->kwt ?? '' }}">
    	</div>
    </div>
    <div class="col-md-3">
    	<div class="form-group">
	    	<label for="inputPassword4">Diberitahu oleh</label>
	    	<input type="text" class="form-control" id="diberitahu" placeholder="" name="diberitahu[]" value="{{ $data->diberitahu ?? '' }}">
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
