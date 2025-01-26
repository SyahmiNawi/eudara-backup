<div class="row tw-pr-8 tw-mt-2 set-relative">
    <div class="col-md-3">
        <label>Nama</label>
        <input type="text" class="form-control" name="nama_mangsa[]" value="{{ $data->nama ?? '' }}">
    </div>
    <div class="col-md-3">
        <label>Umur</label>
        <input type="number" class="form-control" name="umur[]" value="{{ $data->umur ?? '' }}">
    </div>
    <div class="col-md-3">
        <label class="title">Jantina</label>
        <select class="form-control select-control" name="jantina[]">
            <option value="">- Sila Pilih -</option>
            <option value="Lelaki Dewasa" {{ isset($data->jantina) ? $data->jantina == 'Lelaki Dewasa' ? 'selected="selected"' : '' : ''  }}>Lelaki Dewasa</option>
            <option value="Perempuan Dewasa" {{ isset($data->jantina) ? $data->jantina == 'Perempuan Dewasa' ? 'selected="selected"' : '' : ''  }}>Perempuan Dewasa</option>
            <option value="Kanak-kanak Lelaki" {{ isset($data->jantina) ? $data->jantina == 'Kanak-kanak Lelaki' ? 'selected="selected"' : '' : ''  }}>Kanak-kanak Lelaki</option>
            <option value="Kanak-kanak Perempuan" {{ isset($data->jantina) ? $data->jantina == 'Kanak-kanak Perempuan' ? 'selected="selected"' : '' : ''  }}>Kanak-kanak Perempuan</option>
            <option value="Bayi" {{ isset($data->jantina) ? $data->jantina == 'Bayi' ? 'selected="selected"' : '' : ''  }}>Bayi</option>
        </select>
    </div>
    <div class="col-md-3">
        <label>Catatan</label>
        <input type="text" class="form-control" name="catatan_mangsa[]" value="{{ $data->catatan ?? '' }}">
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
