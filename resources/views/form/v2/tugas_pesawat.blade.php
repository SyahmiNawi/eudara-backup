<div class="row !tw-pb-0 tw-pr-8 tw-mt-2 set-relative"> <!-- Pesawat  -->
	<div class="col-md-4">
      <div class="form-group">
        <h4 class="form-label">Pesawat</h4>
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
			<h4 class="form-label">Isyarat Panggilan</h4>
			<h3 id="isy_panggilan_h3">{{ $data->pesawat->isy_panggilan ?? $pesawats[0]->isy_panggilan }}</h3>
		</div>
	</div>
	<div class="col-md-4">
      <div class="form-group">
        <h4 class="form-label">Untuk Perhatian</h4>
        <select class="form-control" id="exampleFormControlSelect1" name="rujukan_pegawai[]">
          	@foreach ($users as $user)
          		<option value="{{ $user->id }}" {{ isset($data->rujukan_pegawai_id) ? $data->rujukan_pegawai_id == $user->id ? 'selected="selected"' : '' : '' }}>{{ $user->nama }}</option>
          	@endforeach
        </select>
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
