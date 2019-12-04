<div class="table-responsive pr-5 set-relative">
	<table class="table">
        <thead class="text-primary">
            <tr>
            	<th>Actual Date of Departure</th>
                <th>Actual Time of Departure</th>
                <th>Flight Time</th>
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
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>