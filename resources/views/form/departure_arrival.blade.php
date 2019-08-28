<div class="table-responsive pr-5 set-relative">
	<table class="table">
        <thead class="text-primary">
            <tr>
            	<th>Tarikh</th>
            	<th>Jenis</th>
                <th>Masa</th>
                <th>Lokasi/Route</th>
                <th>Pax/Freight</th>
        	</tr>
        </thead>
        <tbody>
            <tr>
            	<td rowspan="2" class="align-top">
              		<div class="input-group mt-0">
						<input type="text" class="form-control serialize-input tarikh_departure" placeholder="dd-mm-yyy" name="tarikh_departure[]" value="{{ $data->tarikh ?? '' }}">
					</div>
				</td>
				<td>
            		<span>Departure</span>
            	</td>
            	<td>
            		<div class="form-group mt-0">
						<input class="form-control masa_departure" type="text" placeholder="D/O" name="departure_do[]" value="{{ $data->departure_do ?? '' }}">
					</div>
					<div class="form-group">
						<input class="form-control masa_departure" type="text" placeholder="D/C" name="departure_dc[]" value="{{ $data->departure_dc ?? '' }}">
					</div>
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_lokasi[]" value="{{ $data->departure_lokasi ?? '' }}">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_pax[]" value="{{ $data->departure_pax ?? '' }}">
            	</td>
            </tr>
            <tr>
            	<td>
            		<span>Arrival</span>
            	</td>
            	<td>
            		<div class="form-group mt-0">
						<input class="form-control masa_departure" type="text" placeholder="D/O"  name="arrival_do[]" value="{{ $data->arrival_do ?? '' }}">
					</div>
					<div class="form-group mt-0">
						<input class="form-control masa_departure" type="text" placeholder="D/C" name="arrival_dc[]" value="{{ $data->arrival_dc ?? '' }}">
					</div>
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="arrival_lokasi[]" value="{{ $data->arrival_lokasi ?? '' }}">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="arrival_pax[]" value="{{ $data->arrival_pax ?? '' }}">
            	</td>
            </tr>
        </tbody>
    </table>
    <a class="delete-icon" rel="tooltip" title="Padam">   
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>