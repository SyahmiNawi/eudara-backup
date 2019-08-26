<div class="row">
	<div class="col-md-2">
        <div class="form-group">
            <label class="title">Kategori</label>
            <select class="form-control select-control" id="crew_select">
                <option> - Sila Pilih - </option>
        		@foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    {{-- expr --}}
                @endforeach
        	</select>
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
        	<label class="title">Nama</label>
            <select class="form-control select-control nama" id="nama">
        	</select>
        </div>
    </div>
    <input type="hidden" class="crew_id" name="crew_id[]">
    <div class="col-md-2">
        <div class="form-group">
            <label class="title">No Badan</label>
            <input type="text" class="form-control badan" name="" disabled="" value="-">
        </div>
    </div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="title">Catatan</label>
            <input type="text" class="form-control" name="">
        </div>
    </div>
</div>