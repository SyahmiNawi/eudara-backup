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
	<!-- HEADER -->
	<tr><td colspan="2" align="right"><small>Lampiran 4</small></td></tr>
	<tr>
		<td align="center" colspan="2">
			<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3 style="text-decoration:underline;">MISSION BRIEF {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</h3>
		</td>
	</tr>
	<!-- END HEADER -->
	<tr>
		<td colspan="2">
			<table width="100%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td valign="top" width="50%"> <!-- LEFT COLUMN -->
						<p><span style="font-weight:bold;">DATE :</span> {{ \Carbon\Carbon::parse($brief->tugas_pesawat->penugasan_pesawat->permohonan->tarikh_penugasan)->format('d-m-Y') }}</p>
						<p style="padding: 3px 0 0;"><span style="font-weight:bold;">AIM :</span> {{ $brief->aim }}</p>
						<p style="font-weight:bold;padding: 3px 0 0;">METEOROLOGY</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%"w>S/WIND: {{ $brief->s_wind }}</td>
								<td> TEMP: {{ $brief->temp }}</td>
							</tr>
							<tr>
								<td>VIS: {{ $brief->vis }}</td>
								<td> QNH: {{ $brief->qnh }}</td>
							</tr>
							<tr>
								<td>CLOUD: {{ $brief->cloud }}</td>
								<td> RWY: {{ $brief->rwy }}</td>
							</tr>
							<tr>
								<td>WX: {{ $brief->wx }}</td>
								<td>&nbsp;</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">AIRCREW</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td>CALL SIGN</td>
								<td>: {call_sign}</td>
							</tr>
							<tr>
								<td>CREW</td>
								<td>: {crew}</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>: {crew}</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>: {crew}</td>
							</tr>
							<tr>
								<td>&nbsp;</td>
								<td>: {crew}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">AIRCRAFT</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">CALL SIGN</td>
								<td>: {{ $brief->tugas_pesawat->pesawat->isy_panggilan }}</td>
							</tr>
							<tr>
								<td>A/C NO</td>
								<td>: {{ $brief->tugas_pesawat->pesawat->nama_pesawat }}</td>
							</tr>
							<tr>
								<td>FUEL</td>
								<td>: {{ $brief->fuel }}</td>
							</tr>
							<tr>
								<td>N/HOURS</td>
								<td>: {{ $brief->n_hours }}</td>
							</tr>
							<tr>
								<td>ROLE</td>
								<td>: {{ $brief->role }}</td>
							</tr>
							<tr>
								<td>FUEL PUMP</td>
								<td>: {{ $brief->fuel_pump }}</td>
							</tr>
							<tr>
								<td>N/STOP KIT</td>
								<td>: {{ $brief->nstop_kit }}</td>
							</tr>
							<tr>
								<td>TRAVELLER</td>
								<td>: {{ $brief->traveller }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">PREPARATION</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">TASK SHEET</td>
								<td>: {{ $brief->task_sheet }}</td>
							</tr>
							<tr>
								<td>MAPS</td>
								<td>: {{ $brief->maps }}</td>
							</tr>
							<tr>
								<td>LOG CARD</td>
								<td>: {{ $brief->log_cards }}</td>
							</tr>
							<tr>
								<td>F/ PLAN</td>
								<td>: {{ $brief->f_plan }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">RADIO FREQ.</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">GROUND</td>
								<td>: {{ $brief->ground }}</td>
							</tr>
							<tr>
								<td>AIR</td>
								<td>: {{ $brief->air }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">OTHERS</p>
						{!! $brief->others !!}
					</td> <!-- END LEFT COLUMN -->
					<td valign="top"> <!-- RIGHT COLUMN -->
						@php
							$lokasi = '';
							foreach ($brief->tugas_pesawat->penugasan_pesawat->departure_arrival as $key => $value) {
								$lokasi = $lokasi . ' - ' . $value->departure_lokasi . ' - ' . $value->arrival_lokasi;
							}
						@endphp
						<p><span style="font-weight:bold;">EXECUTION</span><br>ROUTE AND TASK</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">DEP</td>
								<td>: {{ 
									 $brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama . $lokasi . ' - ' .  $brief->tugas_pesawat->penugasan_pesawat->permohonan->pengkalan->nama
									}}</td>
							</tr>
							<tr>
								<td>HEIGHT</td>
								<td>: {{ $brief->height }}</td>
							</tr>
							<tr>
								<td>EET</td>
								<td>: {{ $brief->eet }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">MIN FUEL REQ</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">START UP + TAXY</td>
								<td>: {{ $brief->start_up }}}</td>
							</tr>
							<tr>
								<td>MIN FUEL LOG</td>
								<td>: {{ $brief->min_fuel }}</td>
							</tr>
							<tr>
								<td>LEG FUEL</td>
								<td>: {{ $brief->leg_fuel }}</td>
							</tr>
							<tr>
								<td>15% DIVERSION</td>
								<td>: {{ $brief->diversion }}</td>
							</tr>
							<tr>
								<td>TOTAL AVAIL</td>
								<td>: {{ $brief->total_avail }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">A.U.W CALCULATION</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">BASIC WT</td>
								<td>: {{ $brief->basic_wt }}</td>
							</tr>
							<tr>
								<td>CREW WT</td>
								<td>: {{ $brief->crew_wt }}</td>
							</tr>
							<tr>
								<td>EQPT WT</td>
								<td>: {{ $brief->eqpt_wt }}</td>
							</tr>
							<tr>
								<td>OPR WT</td>
								<td>: {{ $brief->opr_wt }}</td>
							</tr>
							<tr>
								<td>FUEL WT</td>
								<td>: {{ $brief->fuel_wt }}</td>
							</tr>
							<tr>
								<td>PAY LOAD</td>
								<td>: {{ $brief->payload }}</td>
							</tr>
							<tr>
								<td>CRT SPEED</td>
								<td>: {{ $brief->crt_speed }}</td>
							</tr>
							<tr>
								<td>PWR MARGIN</td>
								<td>: {{ $brief->pwd_margin }}</td>
							</tr>
						</table>
						<p style="font-weight:bold;padding: 3px 0 0;">SAFETY ALTITUDE</p>
						<table width="100%" align="center" cellpadding="1" cellspacing="1">
							<tr>
								<td width="50%">HIGHEST OBS</td>
								<td>: {{ $brief->highest_obs }}</td>
							</tr>
							<tr>
								<td>+ 10%</td>
								<td>: {{ $brief->ten_percent }}</td>
							</tr>
							<tr>
								<td>+ 1500 FT</td>
								<td>: {{ $brief->fifteen_thousand }}</td>
							</tr>
							<tr>
								<td>= SAFETY ALT</td>
								<td>: {{ $brief->safety_alt }}</td>
							</tr>
						</table>
						<p style="padding: 3px 0 0;"><span style="font-weight:bold;">EMERGENCIES :</span> {!! $brief->emergencies !!}</p>
						<p style="padding: 3px 0 0;"><span style="font-weight:bold;">AIRMANSHIP :</span> {!! $brief->airmanship !!}</p>
						<p style="padding: 3px 0 0;"><span style="font-weight:bold;">NOTAM :</span> {!! $brief->notam !!}</p>
					</td> <!-- END RIGHT COLUMN -->
				</tr>
				
				<tr>
					<td><p style="font-weight:bold;padding: 50px 0 0;">DISEDIAKAN OLEH :</p>
					<p>
						@if (isset($brief->pegawai))
							{{ $brief->pegawai->jawatans->kod ?? '' }} {{ $brief->pegawai->nama }}
						@else
							-
						@endif	
					</p></td>
				</tr>
			</table>
		</td>
	</tr>
</table>
<script>
	window.onload = function() { window.print(); }
</script>
</body>
</html>