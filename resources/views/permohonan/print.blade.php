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
		</style>
	</head>
	<body>
		<table width="100%" align="center" cellpadding="16" cellspacing="1">
			<tr><td colspan="2" align="right"><small>BU-BP1</small></td></tr>
			<tr>
				<td align="center" colspan="2">
					<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
					<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
					<h3>PERMOHONAN BANTUAN PESAWAT {{ $permohonan->no_permohonan }}</h3>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<table width="100%" align="center" cellpadding="12" cellspacing="1">
						<tr>
							<td>1.</td>
							<td style="font-weight:bold;">JENIS PENUGASAN</td>
							<td>{{ $permohonan->penugasan[0]->kategori }} - {{ $permohonan->penugasan[0]->nama_penugasan }}</td>
						</tr>
						<tr>
							<td>2.</td>
							<td colspan="2" style="font-weight:bold;">MAKLUMAT PESAKIT / MANGSA / PENGIRING / BARANG</td>
						</tr>
						<tr>
							@php
								$types = ['Dewasa', 'Kanak-kanak', 'Bayi'];
								$berat = 0;
								$barang = 0;
								foreach ($types as $index => $type) {
									$count = 0;
									foreach ($permohonan->kasualti as $key => $value) {
										if(strpos($value->jantina, $type) !== false){
											$count++;
										}
									}
									$data[$type] = $count;
								}

								foreach ($types as $index => $type) {
									$count = 0;
									foreach ($permohonan->penumpang as $key => $value) {
										if(strpos($value->jantina, $type) !== false){
											$count++;
										}
									}
									$data2[$type] = $count;
								}

								foreach ($permohonan->kasualti as $key => $value) {
									$berat = $berat + $value->berat;
								}

								foreach ($permohonan->penumpang as $key => $value) {
									$berat = $berat + $value->berat;
								}

								foreach ($permohonan->barang as $key => $value) {
									$barang = $barang + $value->berat;
								}

							@endphp
							<td colspan="2" align="right" valign="top">PESAKIT / MANGSA</td>
							<td>
								@foreach ($data as $index => $element)
									@if ($element != 0)
										{{ strtoupper($index) }} : {{ $element }} ORANG<br>
									@endif
								@endforeach
							</td>
						</tr>
						<tr>
							<td colspan="2" align="right" valign="top">PENGIRING</td>
							<td>
								@foreach ($data2 as $index => $element)
									@if ($element != 0)
                                    {{ $index != 0 ? ',': 'x' }}{{ strtoupper($index) }} : {{ $element }} ORANG
									@endif
								@endforeach
							</td>
						</tr>
						<tr>
							<td colspan="2" align="right" valign="top">BERAT PESAKIT / MANGSA / PENGIRING</td>
							<td>{{ $berat }} KG</td>
						</tr>
						<tr>
							<td colspan="2" align="right" valign="top">BERAT BARANG</td>
							<td>{{ $barang }} KG</td>
						</tr>
						<tr>
							<td>3.</td>
							<td colspan="2" style="font-weight:bold;">KETERANGAN PENUGASAN</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td colspan="2">
								<p>{!! $permohonan->keterangan_penugasan !!}</p>
							</td>
						</tr>
						<tr>
							<td>4.</td>
							<td colspan="2" style="font-weight:bold;">LOKASI PENUGASAN</td>
						</tr>
						@foreach ($permohonan->lokasi as $element)
						<tr>
							<td colspan="2" align="right" valign="top">LATITUDE<br>LONGITUDE</td>
							<td>{{ $element->cardinal_lat }} {{ $element->degree_lat }}&deg; {{ $element->minute_lat }}' {{ $element->second_lat }}"<br>{{ $element->cardinal_long }} {{ $element->degree_long }}&deg; {{ $element->minute_long }}' {{ $element->second_long }}"</td>
						</tr>
						@endforeach
						<tr>
							<td>5.</td>
							<td colspan="2" style="font-weight:bold;">TARIKH / MASA PENUGASAN</td>
						</tr>
						<tr>
							<td colspan="2" align="right" valign="top">TARIKH<br>MASA</td>
							<td>{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d-m-Y')}}<br>{{ strtoupper(date("g:i a", strtotime($permohonan->masa_penugasan))) }}</td>
						</tr>
						<tr>
							<td>6.</td>
							<td colspan="2" style="font-weight:bold;">MAKLUMAT TAMBAHAN (JIKA ADA)</td>
						</tr>
						<tr>
							<td>&nbsp;</td>
							<td colspan="2">
								<p>{!! $permohonan->maklumat_lain !!}</p>
							</td>
						</tr>
						<tr>
							<td>7.</td>
							<td colspan="2" style="font-weight:bold;">PEGAWAI DI LOKASI UNTUK DIHUBUNGI</td>
						</tr>
						@foreach ($permohonan->pegawai as $element)
							<tr>
								<td colspan="2" align="right" valign="top">NAMA<br>JAWATAN<br>NO. TELEFON</td>
								<td>{{ $element->nama }}<br>{{ $element->jawatan }}<br>{{ $element->no_phone }}</td>
							</tr>
						@endforeach

						<tr>
							<td>8.</td>
							<td style="font-weight:bold;">PENGESAHAN PERMOHONAN</td>
							<td>
								@if (isset($permohonan->peraku))
									{{ $permohonan->peraku->jawatans->kod ?? '' }} {{ $permohonan->peraku->nama }}
								@else
									-
								@endif
							</td>
						</tr>
						<tr>
							<td>9.</td>
							<td style="font-weight:bold;">SOKONGAN PERMOHONAN</td>
							<td>
								@if (isset($permohonan->penyokong))
									{{ $permohonan->penyokong->jawatans->kod ?? '' }} {{ $permohonan->penyokong->nama }}
								@else
									-
								@endif
							</td>
						</tr>
						<tr>
							<td>10.</td>
							<td style="font-weight:bold;">KELULUSAN PERMOHONAN</td>
							<td>
								@if (isset($permohonan->pelulus))
									{{ $permohonan->pelulus->jawatans->kod ?? '' }} {{ $permohonan->pelulus->nama }}
								@else
									-
								@endif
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
