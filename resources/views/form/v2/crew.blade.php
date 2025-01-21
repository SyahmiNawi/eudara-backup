<div class="row !tw-pb-0 tw-pr-8 tw-mt-2 set-relative ml-2">
	<div class="col-md-12">
        <div class="form-group">
            <label for="user_id" class="form-title">Crew</label>
            <select id="user_id" name="user_id[]" class="form-control serialize-input select-control">
                <option value="-"></option>
                @foreach ($pegawais as $pegawai)
                    <option value="{{ $pegawai->id }}"
                        {{ isset($data->user_id) ? ($data->user_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                        {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                    </option>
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
