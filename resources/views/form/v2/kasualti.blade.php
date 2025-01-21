<div class="row !tw-pb-0 tw-mt-2 tw-pr-8 set-relative">
	<div class="col-md-3">
        <div class="form-group">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" placeholder="" name="nama_kasualti[]" value="{{$data->nama ?? ''}}">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label class="form-label">No. K/P</label>
            <input type="text" class="form-control" placeholder="" name="no_kp_kasualti[]" value="{{$data->no_kp ?? ''}}">
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label class="form-label">Bangsa</label>
            <select class="form-control select-control" name="bangsa_kasualti[]">
                <option value="">- Sila Pilih -</option>
                <option value="Melayu" {{ isset($data->bangsa) ? $data->bangsa == 'Melayu' ? 'selected="selected"' : '' : '' }}>Melayu</option>
                <option value="Cina" {{ isset($data->bangsa) ? $data->bangsa == 'Cina' ? 'selected="selected"' : '' : '' }}>Cina</option>
                <option value="India" {{ isset($data->bangsa) ? $data->bangsa == 'India' ? 'selected="selected"' : '' : '' }}">India</option>
                <option value="Orang Asli" {{ isset($data->bangsa) ? $data->bangsa == 'Orang Asli' ? 'selected="selected"' : '' : '' }}>Orang Asli</option>
                <option value="Lain-lain" {{ isset($data->bangsa) ? $data->bangsa == 'Lain-lain' ? 'selected="selected"' : '' : '' }}>Lain-lain</option>
            </select>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label class="form-label">Jantina</label>
            <select class="form-control select-control" name="jantina_kasualti[]">
                <option value="">- Sila Pilih -</option>
                <option value="Lelaki Dewasa" {{ isset($data->jantina) ? $data->jantina == 'Lelaki Dewasa' ? 'selected="selected"' : '' : ''  }}>Lelaki Dewasa</option>
                <option value="Perempuan Dewasa" {{ isset($data->jantina) ? $data->jantina == 'Perempuan Dewasa' ? 'selected="selected"' : '' : ''  }}>Perempuan Dewasa</option>
                <option value="Kanak-kanak Lelaki" {{ isset($data->jantina) ? $data->jantina == 'Kanak-kanak Lelaki' ? 'selected="selected"' : '' : ''  }}>Kanak-kanak Lelaki</option>
                <option value="Kanak-kanak Perempuan" {{ isset($data->jantina) ? $data->jantina == 'Kanak-kanak Perempuan' ? 'selected="selected"' : '' : ''  }}>Kanak-kanak Perempuan</option>
                <option value="Bayi" {{ isset($data->jantina) ? $data->jantina == 'Bayi' ? 'selected="selected"' : '' : ''  }}>Bayi</option>
            </select>
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-group">
            <label class="form-label">Keadaan</label>
            <select class="form-control select-control" name="keadaan_kasualti[]">
                <option value="">- Sila Pilih -</option>
                <option value="Cedera" {{ isset($data->keadaan) ? $data->keadaan == 'Cedera' ? 'selected="selected"' : '' : '' }}>Cedera</option>
                <option value="Parah" {{ isset($data->keadaan) ? $data->keadaan == 'Parah' ? 'selected="selected"' : '' : '' }}>Parah</option>
                <option value="Mati" {{ isset($data->keadaan) ? $data->keadaan == 'Mati' ? 'selected="selected"' : '' : '' }}>Mati</option>
            </select>
        </div>
    </div>
    <div class="col-md-1">
        <div class="form-group">
            <label class="form-label">Berat</label>
            <input type="number" class="form-control" placeholder="(KG)" name="berat_kasualti[]" value="{{ $data->berat ?? '' }}">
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
