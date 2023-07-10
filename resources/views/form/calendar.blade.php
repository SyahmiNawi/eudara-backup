@php
    if(isset($data)){
        $list = [];
        foreach ($data->calendar as $key => $value) {
            array_push($list, $value->calendar_maintenance_id);
        }
    }
@endphp
@foreach ($calendars as $dt)
<div class="col-md-3">
    <div class="form-check">
        <label class="form-check-label">
            <input class="form-check-input" type="checkbox" value="{{ $dt->id }}" name="calendar[]" {{ isset($data) ? in_array($dt->id , (array)$list) ? 'checked' : '' : '' }}>
            {{ $dt->name }}
            <span class="form-check-sign">
                <span class="check"></span>
            </span>
        </label>
    </div>
</div>
@endforeach
