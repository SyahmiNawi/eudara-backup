<div class="row !tw-pb-0 tw-pr-8 tw-mt-2 set-relative">
	<div class="col-md-2">
        <div class="form-group">
            <label class="form-label">Kategori</label>
            <select class="form-control select-control" id="crew_select">
                <option> - Sila Pilih - </option>
        		@foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->name }}"
                        {{ isset($user_role) ? $user_role == $kategori->name ? 'selected="selected"' : '' : '' }}>
                        {{ $kategori->display_name }}</option>
                    {{-- expr --}}
                @endforeach
        	</select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
        	<label class="form-label">Nama</label>
            <select class="form-control select-control nama" id="nama">
                @if(isset($user_list))
                    @foreach ( $user_list as $user)
                        <option value="{{ $user->id }}" data-badan="{{ $user->email }}"
                        {{ isset($data->crew_id) ? $data->crew_id == $user->id ? 'selected="selected"' : '' : '' }}>
                        {{ $user->nama }} ( {{ $user->jawatans->kod }} )</option>
                    @endforeach
                @endif
        	</select>
        </div>
    </div>
    <input type="hidden" class="crew_id" name="crew_id[]" value="{{ $data->crew_id ?? '' }}">
    <div class="col-md-2">
        <div class="form-group">
            <label class="form-label">No Badan</label>
            <input type="text" class="form-control badan" name="" disabled="" value="{{ $data->user->no_badan ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="form-label">Catatan</label>
            <input type="text" class="form-control" name="catatan_crew[]" value="{{ $data->catatan ?? '' }}">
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
