<div class="table-responsive tw-pr-8 tw-mt-2 set-relative">
	<table class="table">
        <thead class="text-primary">
            <tr>
            	<th>Actual Date of Departure</th>
                <th>Actual Date of Arrival</th>
                <th>Flight Hour</th>
                <th>Route</th>
                <th>No. of Pax</th>
                <th>Freight</th>
        	</tr>
        </thead>
        <tbody>
            <tr>
            	<td class="align-top">
              		<div class="input-group mt-0">
						<input type="text" class="form-control serialize-input tarikh_departure" name="actual_date[]" value="{{ $data->actual_date ?? '' }}">
					</div>
				</td>
            	<td>
					<input class="form-control masa_departure" type="text" name="actual_time[]" value="{{ $data->actual_time ?? '' }}">
            	</td>
                <td class="align-top">
                    <input class="form-control" type="number" step="0.01" name="flight_time[]" value="{{ $data->flight_time ?? '' }}">
                </td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="route[]" value="{{ $data->route ?? '' }}">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="pax[]" value="{{ $data->pax ?? '' }}">
            	</td>
                <td class="align-top">
                    <input class="form-control" type="text" name="freight_detail[]" value="{{ $data->freight_detail ?? '' }}">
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
