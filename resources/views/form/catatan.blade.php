<div class="row pr-5">
	<div class="col-md-12">
		<div class="form-group">
			<label for="textar">Maklumat</label><br>
			<textarea class="form-control catatan" rows="5" id="catatan" name="catatan[]">{{ $data->catatan ?? '' }}</textarea>
			<br>
		</div>
	</div>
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
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
<br>
