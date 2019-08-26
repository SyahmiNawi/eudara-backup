<div class="table-responsive">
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
						<input type="text" class="form-control serialize-input tarikh_departure" placeholder="dd-mm-yyy" name="tarikh_departure[]">
					</div>
				</td>
				<td>
            		<span>Departure</span>
            	</td>
            	<td>
            		<div class="form-group mt-0">
						<input class="form-control" type="text" placeholder="D/O" name="departure_do[]">
					</div>
					<div class="form-group">
						<input class="form-control" type="text" placeholder="D/C" name="departure_dc[]">
					</div>
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_lokasi[]">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="departure_pax[]">
            	</td>
            </tr>
            <tr>
            	<td>
            		<span>Arrival</span>
            	</td>
            	<td>
            		<div class="form-group mt-0">
						<input class="form-control" type="text" placeholder="D/O"  name="arrival_do[]">
					</div>
					<div class="form-group mt-0">
						<input class="form-control" type="text" placeholder="D/C" name="arrival_dc[]">
					</div>
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="arrival_lokasi">
            	</td>
            	<td class="align-top">
            		<input class="form-control" type="text" name="arrival_pax">
            	</td>
            </tr>
        </tbody>
    </table>
</div>