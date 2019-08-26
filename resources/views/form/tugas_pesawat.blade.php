<div class="row"> <!-- Pesawat  -->
	<div class="col-md-4">
      <div class="form-group">
        <h4>Pesawat</h4>
        <select class="form-control" name="pesawat[]" id="pesawat_select">
        	@foreach ($pesawats as $pesawat)
        		<option value="{{$pesawat->id}}" data-isy="{{ $pesawat->isy_panggilan }}">{{ $pesawat->nama_pesawat }}</option>
        	@endforeach
        </select>
      </div>
	</div>
	<div class="col-md-4">
		<div class="form-group text-center">
			<h4>Isyarat Panggilan</h4>
			<h3 id="isy_panggilan_h3">{{ $pesawats[0]->isy_panggilan }}</h3>
		</div>
	</div>
	<div class="col-md-4">
      <div class="form-group">
        <h4>Untuk Perhatian</h4>
        <select class="form-control" id="exampleFormControlSelect1" name="rujukan_pegawai[]">
            <option> - Sila Pilih -</option>
          	@foreach ($users as $user)
          		<option value="{{ $user->id }}">{{ $user->nama }}</option>
          	@endforeach
        </select>
      </div>
	</div>
</div>