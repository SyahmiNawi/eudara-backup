<div class="table-responsive pr-5 set-relative">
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
            		<div class="form-group mt-0">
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
        <i class="material-icons" style="color: #f0300b">delete</i>
    </a>
</div>
