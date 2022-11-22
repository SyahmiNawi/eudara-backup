<div class="row pr-5 set-relative ml-2">
	<div class="col-md-12">
        <div class="form-group">
            <label for="user_id" class="title">Crew</label>
            <select id="user_id" name="user_id[]" class="form-control serialize-input">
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
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
