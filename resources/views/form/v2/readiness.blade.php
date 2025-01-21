<div class="col-md-12 tw-mt-2 row set-relative">
    <div class="col-md-12 row pr-5 mt-4 set-relative border-top">
        <div class="col-md-6 mt-4" >
            <div class="form-group">
                <label for="pesawat_id" class="form-label">Aircraft<span class="red">*</span></label>
                <select id="pesawat_id" name="pesawat_id[]" class="form-control serialize-input select-control" required>
                    @foreach ($pesawats as $pesawat)
                        <option value="{{ $pesawat['Id'] }}"
                            {{ isset($data->pesawat_id) ? ($data->pesawat_id == $pesawat['Id'] ? 'selected="selected"' : '') : '' }}>
                            {{ $pesawat['Name'] }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-6 mt-4" >
            <div class="form-group">
                <label for="lokasi_terkini" class="form-label">LOKASI TERKINI</label>
                <input type="text" id="lokasi_terkini" class="form-control" name="lokasi_terkini[]"
                    value="{{ $data->lokasi_terkini ?? '' }}">
            </div>
        </div>
    </div>
    <div class="col-md-12 row pr-5 mt-4 set-relative">
        <div class="col-md-4">
            <div class="form-group">
                <label for="komander_id" class="form-label">KOMANDER</label>
                <select id="komander_id" name="komander_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->komander_id) ? ($data->komander_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="pilot_id" class="form-label">1ST PILOT/CO PILOT</label>
                <select id="pilot_id" name="pilot_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->pilot_id) ? ($data->pilot_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="engineer_id" class="form-label">FLIGHT ENGINEER</label>
                <select id="engineer_id" name="engineer_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->engineer_id) ? ($data->engineer_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-12 row pr-5 mt-4 set-relative">
        <div class="col-md-4">
            <div class="form-group">
                <label for="aqm1_id" class="form-label">AQM 2</label>
                <select id="aqm1_id" name="aqm1_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->aqm1_id) ? ($data->aqm1_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="aqm2_id" class="form-label">AQM 2</label>
                <select id="aqm2_id" name="aqm2_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->aqm2_id) ? ($data->aqm2_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="ketua_paskub_id" class="form-label">PASKUB (KETUA)</label>
                <select id="ketua_paskub_id" name="ketua_paskub_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->ketua_paskub_id) ? ($data->ketua_paskub_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-12 row pr-5 mt-4 set-relative">
        <div class="col-md-4">
            <div class="form-group">
                <label for="paskub1_id" class="form-label">PASKUB</label>
                <select id="paskub1_id" name="paskub1_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->paskub1_id) ? ($data->paskub1_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="paskub2_id" class="form-label">PASKUB</label>
                <select id="paskub2_id" name="paskub2_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->paskub2_id) ? ($data->paskub2_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-4">
            <div class="form-group">
                <label for="paskub3_id" class="form-label">PASKUB</label>
                <select id="paskub3_id" name="paskub3_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->paskub3_id) ? ($data->paskub3_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>
    <div class="col-md-12 row pr-5 mt-4 set-relative border-bottom">
        <div class="col-md-4 mb-3">
            <div class="form-group">
                <label for="paskub4_id" class="form-label">PASKUB</label>
                <select id="paskub4_id" name="paskub4_id[]" class="form-control serialize-input select-control">
                    <option value="-"></option>
                    @foreach ($pegawais as $pegawai)
                        <option value="{{ $pegawai->id }}"
                            {{ isset($data->paskub4_id) ? ($data->paskub4_id == $pegawai->id ? 'selected="selected"' : '') : '' }}>
                            {{ $pegawai->nama . ' (' . (isset($pegawai->jawatans) ? $pegawai->jawatans->kod : '-') . ')' }}
                        </option>
                    @endforeach
                </select>
            </div>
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
