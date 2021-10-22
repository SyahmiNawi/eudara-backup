<html>
<head>
	<title>Sistem e-Udara | Permohonan Bantuan Pesawat</title>
	<style>
		body {font-family: Arial;}
		table {
		 border-collapse: collapse;
		 font-size: 0.9em;
		}
		button {
		  background-color: #555555;
		  border: none;
		  color: white;
		  padding: 15px 25px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 12px;
		}
		#table-border table, #table-border th, #table-border td {
			border: 1px solid black;
		}
	</style>
</head>
<body>
<table width="100%" align="center" cellpadding="16" cellspacing="1">
	<tr><td colspan="2" align="right"><small>BU-BP4</small></td></tr>
	<tr>
		<td align="center" colspan="2">
			<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<table width="50%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td style="font-weight:bold;">PANGKALAN</td>
					<td>: {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama ?? '-' }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">NO. RUJUKAN</td>
					<td>: {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">TARIKH</td>
					<td>: {{ \Carbon\Carbon::parse($brief->laporan_udara->created_at)->format('d-m-Y') }}</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td align="center" colspan="2"><h3>LAPORAN OPERASI UDARA / AIR OPERATION REPORT</h3></td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="100%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td colspan="2" style="font-weight:bold;">A. MISSION DETAIL :</td>
				</tr>
				<tr>
					<td style="font-weight:bold;" width="25%">1. Nature of Task</td>
					<td>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->kategori }} - {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->nama_penugasan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;" width="25%">2. Date / Time Commenced</td>
					<td>{{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->masa_penugasan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">3. Aircraft Registration</td>
					<td>{{ $brief->tugas_pesawat->pesawat->nama_pesawat }} - {{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">4. Pilot in Command / Pic</td>
					<td>{{ $brief->tugas_pesawat->pegawai->jawatans->kod }} {{ $brief->tugas_pesawat->pegawai->nama }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">5. List of Crews</td>
					<td>
						<table width="100%" align="center" cellpadding="5" cellspacing="1" >
                          <tbody>
                            @foreach ($brief->crew as $crew)
                                <tr>
                                    <td>{{ $crew->user->jawatans->kod }} {{ $crew->user->nama }}</td>
                                    <td>
                                        @foreach ($crew->user->roles as $index => $role)
                                            {{ ($index > 0? ', ' : '') . $role->display_name }}
                                        @endforeach
                                    </td>
                                </tr>
                            @endforeach
                          </tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">6. Location of Task</td>
					<td>{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->lokasi[0]->lokasi }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">7. Pax Detail</td>
					<td>
						<table width="100%" align="center" cellpadding="5" cellspacing="1" >
                          <tbody>
                            <tr>
                              <td style="font-weight:bold;">BOMBA</td>
                              <td>: {{ $brief->laporan_udara->bomba ?? '-' }}</td>
                              <td style="font-weight:bold;">MIL</td>
                              <td>: {{ $brief->laporan_udara->mil ?? '-' }}</td>
                              <td style="font-weight:bold;">POL</td>
                              <td>: {{ $brief->laporan_udara->pol ?? '-' }}</td>
                              <td style="font-weight:bold;">CIV</td>
                              <td>: {{ $brief->laporan_udara->civ ?? '-' }}</td>
                            </tr>
                          </tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">8. Freight Detail</td>
					<td>{{ $brief->laporan_udara->freight ?? '-' }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">9. Total Flying Hours</td>
					<td>{{ $brief->laporan_udara->flying_hour ?? '-' }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">10. Total Sortie</td>
					<td>{{ $brief->laporan_udara->sortie ?? '-' }}</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">B. FLIGHT DETAIL :</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<th>No.</th>
								<th>Actual Time of Departure</th>
								<th>Actual Time of Arrival</th>
								<th>Flight Time</th>
								<th>Route</th>
								<th>No. of Pax/S</th>
								<th>Freight</th>
							</thead>
							<tbody>
								@foreach ($brief->laporan_udara->flight as $key => $element)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $element->actual_date }}</td>
                                        <td>{{ $element->actual_time }}</td>
                                        <td>{{ $element->flight_time }}</td>
                                        <td>{{ $element->route }}</td>
                                        <td>{{ $element->pax }}</td>
                                        <td>{{ $element->freight_detail }}</td>
                                    </tr>
                                @endforeach
							</tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">C. OPERATION DETAIL :</td>
				</tr>
				<tr>
					<td colspan="2">{!! $brief->laporan_udara->operation_detail ?? '' !!}</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">D. SURVIVOR DETAIL (if any) :</td>
				</tr>
				<tr>
					<td colspan="2"><i>Rujuk PASSENGER MANIFEST</i></td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">E. OTHERS :</td>
				</tr>
				<tr>
					<td colspan="2">{!! $brief->laporan_udara->others ?? '' !!}</td>
				</tr>
{{--
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" >
                          	<tbody>
	                            <tr>
									<td><p style="font-weight:bold;">DISEDIAKAN OLEH :</p>
										<p>{nama_penyedia}</p></td>
									<td><p style="font-weight:bold;">DISAHKAN OLEH :</p>
										<p>{nama_pengesah}</p></td></td>
								</tr>
							</tbody>
						</table>
					</td>
				</tr> --}}
			</table>
		</td>
	</tr>
</table>
<script>
	window.onload = function() { window.print(); }
</script>
</body>
</html>
