<div class="row">
	@foreach ($penugasans as $key => $data)
		<div class="col-md-3">
			<div class="col">
				<h6>{{ $data->kod }}. {{$data->penugasan_kategori }}</h6>
				@foreach ($data->penugasan as $dt)
					<div class="form-check">
		                <label class="form-check-label">
		                    <input class="form-check-input" type="checkbox" value="{{ $dt->id }}" name="penugasan[]" {{ isset($dts) ? in_array($dt->id, (array)$dts) ? 'checked' : '' : '' }}>
		                    {{ $dt->nama_penugasan }}
		                    <span class="form-check-sign">
		                        <span class="check"></span>
		                    </span>
		                </label>
		            </div>
				@endforeach
			</div>
		</div>
	@endforeach
</div>