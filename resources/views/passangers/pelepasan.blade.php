<html>
<head>
	<title>Sistem e-Udara | Borang Pelepasan Tanggungan</title>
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
	<tr><td colspan="2" align="right"><small>BU-BP7</small></td></tr>
	<tr>
		<td><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" alt="" width="75px"></td>
		<td align="center">
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3>BORANG PELEPASAN TANGGUNGAN</h3>
		</td>
	</tr>
	<tr>
		<td colspan="2">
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
			<h4 align="center">ISYARAT PANGGILAN : {{ $pesawat }}</h4>
			<p align="justify">Adalah saya dengan rela hati sebagai balasan kepada keizinan yang diberikan kepada saya untuk melakukan penerbangan dengan pesawat udara yang dikendalikan oleh atau bagi pihak Jabatan Bomba dan Penyelamat Malaysia, dengan ini mengaku dan sanggup dengan tidak berubah-ubah bagi pihak diri saya, waris saya, wasit saya, pentadbir harta saya atau waris saya yang lain di sisi undang-undang akan melepaskan segala tuntutan, tindakan undang-undang dan guaman dari apa-apa jenis jua pun terhadap Kerajaan Malaysia, pihak kedua-duanya di atas apa-apa kecederaan atau kematian saya di dalam penerbangan yang tersebut yang menyebabkan secara langsung atau tidak langsung bencana, hilang upaya atau apa-apa kecederaan pada tubuh badan saya atau kerosakan ke atas harta benda saya yang mungkin ditanggung oleh saya disebabkan oleh penerbangan yang saya lakukan dengan mana-mana pesawat udara yang dikendalikan seperti tersebut.</p>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="90%" align="center" id="passenger" border="1px" cellpadding="5" cellspacing="1">
				<thead>
					<th>BIL.</th>
					<th>NAMA</th>
					<th>NO. K/P</th>
					<th>JENIS</th>
					<th>TANDATANGAN</th>
					<th>TARIKH</th>
				</thead>
				<tbody>
				@php
					$numbering = 1;
				@endphp
				@foreach ( $permohonan->penumpang as $index => $element)
					<tr>
						<td>{{ $numbering }}</td>
						<td>{{ $element->nama }}</td>
						<td>{{ $element->no_kp }}</td>
						<td>{{ $element->type }}</td>
						<td></td>
						<td></td>
					</tr>
					@php
						$numbering++;
					@endphp
		        @endforeach
		        @foreach ( $permohonan->kasualti as $index => $element)
					<tr>
						<td>{{ $numbering }}</td>
						<td>{{ $element->nama }}</td>
						<td>{{ $element->no_kp }}</td>
						<td>{{ $element->type }}</td>
						<td></td>
						<td></td>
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

