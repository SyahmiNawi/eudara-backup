<div class="row pr-5 set-relative">
	<div class="col-md-2">
        <div class="form-group">
            <label class="title">Kategori</label>
            <select class="form-control select-control" id="crew_select">
                <option> - Sila Pilih - </option>
        		@foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->name }}" 
                        {{ isset($data->user->roles[0]->name) ? $data->user->roles[0]->name == $kategori->name ? 'selected="selected"' : '' : '' }}>
                        {{ $kategori->display_name }}</option>
                    {{-- expr --}}
                @endforeach
        	</select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
        	<label class="title">Nama</label>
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
            <label class="title">No Badan</label>
            <input type="text" class="form-control badan" name="" disabled="" value="{{ $data->user->no_badan ?? '' }}">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="title">Catatan</label>
            <input type="text" class="form-control" name="catatan_crew[]" value="{{ $data->catatan ?? '' }}">
        </div>
    </div>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>