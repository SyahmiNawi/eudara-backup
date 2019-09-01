<div class="row pr-5 set-relative"> <!-- Pesawat  -->
	<div class="col-md-4">
      <div class="form-group">
        <h4>Pesawat</h4>
        <select class="form-control" name="pesawat[]" id="pesawat_select">
        	@foreach ($pesawats as $pesawat)
        		<option value="{{$pesawat->id}}" data-isy="{{ $pesawat->isy_panggilan }}" {{ isset($data->pesawat_id) ? $data->pesawat_id == $pesawat->id ? 'selected="selected"' : '' : '' }}>{{ $pesawat->nama_pesawat }}</option>
        	@endforeach
        </select>
        <input type="hidden" name="pesawat_id[]" value="{{ $data->id ?? null }}">
      </div>
	</div>
	<div class="col-md-4">
		<div class="form-group text-center">
			<h4>Isyarat Panggilan</h4>
			<h3 id="isy_panggilan_h3">{{ $data->pesawat->isy_panggilan ?? $pesawats[0]->isy_panggilan }}</h3>
		</div>
	</div>
	<div class="col-md-4">
      <div class="form-group">
        <h4>Untuk Perhatian</h4>
        <select class="form-control" id="exampleFormControlSelect1" name="rujukan_pegawai[]">
            <option> - Sila Pilih -</option>
          	@foreach ($users as $user)
          		<option value="{{ $user->id }}" {{ isset($data->rujukan_pegawai_id) ? $data->rujukan_pegawai_id == $user->id ? 'selected="selected"' : '' : '' }}>{{ $user->nama }}</option>
          	@endforeach
        </select>
      </div>
	</div>
  <a class="delete-icon" rel="tooltip" title="Padam">   
    <i class="material-icons" style="color: #f0300b">delete</i>
</a>
</div>