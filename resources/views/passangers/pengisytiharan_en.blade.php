<html>
<head>
	<title>Sistem e-Udara | Borang Pengisytiharan Penumpang</title>
	<style>
		body {font-family: Arial;}
		table {
		 border-collapse: collapse;
		}
		button {
		  background-color: #555555;
		  border: none;
		  color: white;
		  padding: 15px 32px;
		  text-align: center;
		  text-decoration: none;
		  display: inline-block;
		  font-size: 16px;
		}
	</style>
</head>
<body>
<table width="100%" align="center" cellpadding="16" cellspacing="1">
	<tr><td colspan="2" align="right"><small>BU-BP6</small></td></tr>
	<tr>
		<td><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" alt="" width="75px"></td>
		<td align="center">
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3>PENGISYTIHARAN PENUMPANG</h3>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="90%">
				<tr>
					@php
						$pesawat = '';
                        if(isset($permohonan->penugasan_pesawat->pesawat))
                        {
                            foreach ($permohonan->penugasan_pesawat->pesawat as $element) {
							    $pesawat = $pesawat . $element->pesawat->isy_panggilan . ' ';
						    }
                        } else {
                            $pesawat = '-';
                        }
					@endphp
					<td><h4 align="center">ISYARAT PANGGILAN : {{ $pesawat }}</h4></td>
					<td><h4 align="center">TARIKH : {{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d-m-Y') }}</h4></td>
				</tr>
				<tr>
					@php
						$lokasi = '';
                        if(isset($permohonan->penugasan_pesawat->pesawat))
                        {
                            foreach ($permohonan->penugasan_pesawat->departure_arrival as $key => $value) {
                                $lokasi = $lokasi . ' - ' . $value->departure_lokasi . ' - ' . $value->arrival_lokasi;
                            }
                        } else {
                            $lokasi = '-';
                        }
					@endphp
					<td colspan="2"><h4 align="center">Laluan : {{$lokasi}}</h4>
					</td>
				</tr>
			</table>


		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="90%" align="center" id="passenger" border="1px" cellpadding="5" cellspacing="1">
				<thead>
					<th>BIL.</th>
					<th>NAMA</th>
					<th>NO. KP / PASSPORT / NO. BADAN</th>
					<th>JENIS</th>
					<th>BAGASI (KG)</th>
				</thead>
				<tbody>
					@php
						$numbering = 1;
					@endphp
					@foreach ( $permohonan->penumpang as $index => $element)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $element->nama }}</td>
							<td>{{ $element->no_kp }}</td>
							<td>{{ $element->type }}</td>
							<td>{{ $element->berat }}</td>
						</tr>
						@php
							$numbering = $index + 2;
						@endphp
			        @endforeach
                    @foreach ( $permohonan->kasualti as $index => $element)
						<tr>
							<td>{{ $numbering }}</td>
							<td>{{ $element->nama ?? '-' }}</td>
							<td>{{ $element->no_kp }}</td>
                            <td>{{ $element->type }}</td>
							<td>{{ $element->berat }}</td>
						</tr>
						@php
							$numbering++;
						@endphp
			        @endforeach
			        @for ( $i = 0; $i < 5; $i++ )
						<tr>
							<td>{{ $numbering + $i }}</td>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
						</tr>
			        @endfor
				</tbody>
			</table>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="90%" cellpadding="16">
				<tr>
					<td>Disaksikan oleh </td>
					<td colspan="3">:</td>
				</tr>
				<tr>
					<td width="25%">Nama</td>
					<td width="25%">:</td>
					<td width="25%">Tandatangan</td>
					<td width="25%">:</td>
				</tr>
				<tr>
					<td>Jawatan</td>
					<td>:</td>
					<td>Tarikh</td>
					<td>:</td>
				</tr>
			</table>
		</td>
		<td></td>
	</tr>
</table>
<script>
	window.onload = function() { window.print(); }
</script>
</body>
</html>

