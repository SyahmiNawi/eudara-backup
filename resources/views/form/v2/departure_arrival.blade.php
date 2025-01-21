<div class="table-responsive tw-pr-8 tw-mt-2 set-relative">
	<table class="table">
        <thead class="text-primary">
            <tr>
            	<th>Tarikh</th>
                <th>Masa</th>
                <th>Lokasi/Route</th>
                <th>Pax</th>
                <th>Freight</th>
        	</tr>
        </thead>
        <tbody>
            <tr>
            	<td class="align-top">
              		<div class="input-group mt-0">
						<input type="text" class="form-control serialize-input tarikh_departure" placeholder="dd-mm-yyy" name="tarikh_departure[]" value="{{ $data->tarikh ?? '' }}">
					</div>
				</td>
            	<td>
                    <div class="form-group">
                        <input class="form-control masa_departure" type="text" placeholder="D/C" name="departure_dc[]" value="{{ $data->departure_dc ?? '' }}">
                    </div>
            		<div class="form-group tw-mt-2">
						<input class="form-control masa_departure" type="text" placeholder="D/O" name="departure_do[]" value="{{ $data->departure_do ?? '' }}">
					</div>
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_lokasi[]" value="{{ $data->departure_lokasi ?? '' }}">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_pax[]" value="{{ $data->departure_pax ?? '' }}">
            	</td>
                <td class="align-top">
            		<input class="form-control" type="text" name="departure_freight[]" value="{{ $data->departure_freight ?? '' }}">
            	</td>
            </tr>
        </tbody>
    </table>
    <a class="delete-icon" rel="tooltip" title="Padam">
        <svg xmlns="http://www.w3.org/2000/svg" fill="#f0300b" class="!tw-w-8"
            viewBox="0 0 24 24">
            <title>delete</title>
            <path
                d="M19,4H15.5L14.5,3H9.5L8.5,4H5V6H19M6,19A2,2 0 0,0 8,21H16A2,2 0 0,0 18,19V7H6V19Z" />
        </svg>
    </a>
</div>
