<div class="row set-relative mt-2 pr-5 set-relative">
    <div class="col-md-4"></div>
    <div class="col-md-4">
        <div class="form-group">
            <label class="title" for="date_estimated">Date Estimated</label>
            <input type="text" name="date_estimate" class="form-control serialize-input"
                id="{{ isset($data->date_estimated) ? 'date_data' : 'date_estimated' }}"
                {{ isset($data->date_estimated) ? 'disabled' : 'required="required"' }}
                value="{{ isset($data->date_estimated) ?
                 \Carbon\Carbon::parse($data->date_estimated)->format('d-m-Y H:m') : '' }}">
        </div>
    </div>
    <div class="col-md-4"></div>
    @if(!isset($data->date_estimated))
    <a class="delete-icon" rel="tooltip" title="Padam">
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
    @endif
</div>
