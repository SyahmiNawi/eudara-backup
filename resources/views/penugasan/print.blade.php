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
	<tr><td colspan="2" align="right"><small>BU-BP2</small></td></tr>
	<tr>
		<td align="center" colspan="2">
			<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3>BORANG PENUGASAN PESAWAT {{ $penugasan->permohonan->no_permohonan }}<br>(TASK ORDER)</h3>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="100%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td style="font-weight:bold;">ISY. PANGGILAN : 
						@foreach ($penugasan->pesawat as $index => $element)
							{!! ($index > 0 ? ', ' : ' ') .$element->pesawat->isy_panggilan !!}
						@endforeach
					</td>
					<td style="font-weight:bold;">PESAWAT : 
						@foreach ($penugasan->pesawat as $index => $element)
							{!! ($index > 0 ? ', ' : ' ') .$element->pesawat->nama_pesawat !!}
						@endforeach
					</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">JENIS TUGAS</td>
					<td>{{ $penugasan->permohonan->penugasan[0]->kategori }} - {{ $penugasan->permohonan->penugasan[0]->nama_penugasan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">UNTUK PERHATIAN</td>
					<td>
						@foreach ($penugasan->pesawat as $index => $element)
							{!!($index > 0 ? ', ' : ' ') . ($element->pegawai->jawatans->kod ?? '') . ' ' . $element->pegawai->nama!!}
						@endforeach
					</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">TARIKH</td>
					<td>{{ \Carbon\Carbon::parse($penugasan->permohonan->tarikh_penugasan)->format('d-m-Y')}}</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<tr>
									<th>TARIKH</th>
									<th>MASA</th>
									<th>LOKASI/ROUTE</th>
									<th>PAX/FREIGHT</th>
								</tr>
							</thead>
							<tbody>
								@foreach ($penugasan->departure_arrival as $element)
									<tr style="text-align: center;">
										<td>{{ $element->tarikh }}</td>
										<td>D/C : {{ $element->departure_dc }}<br>D/O : {{ $element->departure_do }}<hr>D/C : {{ $element->arrival_dc }}<br>D/O : {{ $element->arrival_do }}</td>
										<td>{{ $penugasan->permohonan->pengkalan->nama . ' - ' . 
										$element->departure_lokasi . ' - ' . 
										$element->arrival_lokasi . ' - ' . 
										$penugasan->permohonan->pengkalan->nama}}</td>
										<td>{{$element->departure_pax }}<hr>{{$element->arrival_pax }}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</td>
				</tr>
				<tr>
					<td style="font-weight:bold;" colspan="2">CATATAN</td>
				</tr>
				@foreach ($penugasan->catatan as $element)
					<tr>
						<td colspan="2">
							{{ $element->catatan }}
						</td>
					</tr>
					<tr>
						<td colspan="2">
							<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
								<thead>
									<tr>
										<th>MAKLUMAT KPD</th>
										<th>NAMA PENERIMA</th>
										<th>KTW</th>
										<th>DIBERITAHU OLEH</th>
									</tr>
								</thead>
								<tbody>
									<tr>
										<td>{{ $element->maklumat_kpd }}</td>
										<td>{{ $element->penerima }}</td>
										<td>{{ $element->kwt }}</td>
										<td>{{ $element->diberitahu }}</td>
									</tr>
								</tbody>
							</table>
						</td>
					</tr>
				@endforeach
				<tr>
					<td><p style="font-weight:bold;">DISEDIAKAN OLEH :</p>
					<p>
						@if (isset($penugasan->cipta_pegawai))
							{{ $penugasan->cipta_pegawai->jawatans->kod ?? '' }} {{ $penugasan->cipta_pegawai->nama }}
						@else
							-
						@endif	
					</p></td>
					<td><p style="font-weight:bold;">DISAHKAN OLEH :</p>
					<p>
						@if (isset($penugasan->sah_pegawai))
							{{ $penugasan->sah_pegawai->jawatans->kod ?? '' }} {{ $penugasan->sah_pegawai->nama }}
						@else
							-
						@endif	
					</p></td>
				</tr>
				<tr>
					<td colspan="2">
						<h3 style="text-align:center;">SENARAI NAMA ANAKAPAL</h3>
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<tr>
									<th>BIL</th>
									<th>NAMA</th>
									<th>NO K/P / NO BADAN</th>
									<th>CATATAN</th>
								</tr>
							</thead>
							<tbody>
								@php
									$numbering = 0;
								@endphp
								@foreach ( $penugasan->pesawat as $pesawat)
									@foreach ($pesawat->brief->crew as $element)
										<tr>
											<td>{{ $numbering++ }}</td>
											<td>{{ ($element->user->jawatans != null ? $element->user->jawatans->kod . ' ' : '').$element->user->nama }}</td>
											<td>{{ $element->user->no_kp . ' / ' . $element->user->no_badan }}</td>
											<td>-</td>
										</tr>
									@endforeach
								@endforeach
							</tbody>
						</table>
					</td>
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