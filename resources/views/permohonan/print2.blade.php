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
<div style="border:solid 1px;">
<table width="100%" align="center" cellpadding="16" cellspacing="1">
	<tr><td colspan="2" align="right"><small>LAMPIRAN 2<br>BU-BP1</small></td></tr>
	<tr>
		<td align="center" colspan="2">
			<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3>PERMOHONAN BANTUAN UDARA {{ $permohonan->no_permohonan }}</h3>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="100%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td>1.</td>
					<td style="font-weight:bold;" colspan="2">MAKLUMAT PEMOHON</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>Bahagian/Agensi : {{ $permohonan->agensi->nama }}</td>
					<td>Negeri : {{ $permohonan->negeri->negeri }}</td>
				</tr>
				<tr>
					<td>2.</td>
					<td style="font-weight:bold;" colspan="2">JENIS PENUGASAN</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">{{ $permohonan->penugasan[0]->kategori }} - {{ $permohonan->penugasan[0]->nama_penugasan }}</td>
				</tr>
				<tr>
					<td>3.</td>
					<td colspan="2" style="font-weight:bold;">MAKLUMAT PENERBANGAN</td>
				</tr>
				<tr>
					<td colspan="3">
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
						<table width="50%" align="center" cellpadding="6" cellspacing="1" border="1">
							<tr align="center">
								<td colspan="2">BILANGAN</td>
							</tr>
							<tr align="center">
								<td width="50%">PENUMPANG/PENGIRING</td>
								<td width="50%">PESAKIT/MANGSA</td>
							</tr>
							<tr align="center">
								<td>
                                    @foreach ($data2 as $index => $element)
									    @if ($element != 0)
                                            {{ strtoupper($index) }} : {{ $element }} ORANG<br>
                                        @endif
                                    @endforeach
                                </td>
								<td>
                                    @foreach ($data as $index => $element)
                                        @if ($element != 0)
                                            {{ strtoupper($index) }} : {{ $element }} ORANG<br>
                                        @endif
                                    @endforeach
                                </td>
							</tr>
						</table>
						<p style="text-align:center;">ANGGARAN BERAT MUATAN (KHIDMAT KHAS-LOGISTIK) : {{ $barang }} KG</p>
					</td>
				</tr>
				<tr>
					<td>4.</td>
					<td colspan="2" style="font-weight:bold;">KETERANGAN PENUGASAN</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">
						<p>{!! $permohonan->keterangan_penugasan !!}</p>
					</td>
				</tr>
				<tr>
					<td>5.</td>
					<td colspan="2" style="font-weight:bold;">MAKLUMAT LOKASI/DESTINASI PENUGASAN</td>
				</tr>
                @foreach ($permohonan->lokasi as $element)
                <tr>
					<td>&nbsp;</td>
					<td colspan="2">
						<span style="font-weight:bold;">5.1 LOKASI PKB/PKTK/PKOB</span> : {{ $element->lokasi }} <br>
						i. LAT/LONG : {{ $element->cardinal_lat }} {{ $element->degree_lat }}&deg; {{ $element->minute_lat }}' {{ $element->second_lat }}" / {{ $element->cardinal_long }} {{ $element->degree_long }}&deg; {{ $element->minute_long }}' {{ $element->second_long }}"
					</td>
				</tr>
                @endforeach
				<tr>
					<td>6.</td>
					<td colspan="2" style="font-weight:bold;">TARIKH / MASA PENUGASAN</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td>6.1 TARIKH PENUGASAN : {{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d-m-Y')}}</td>
					<td>6.2 MASA PENUGASAN : {{ strtoupper(date("g:i a", strtotime($permohonan->masa_penugasan))) }}</td>
				</tr>
				<tr>
					<td>7.</td>
					<td colspan="2" style="font-weight:bold;">MAKLUMAT TAMBAHAN (JIKA ADA)</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
					<td colspan="2">
						<p>{!! $permohonan->maklumat_lain !!}</p>
					</td>
				</tr>
				<tr>
					<td>8.</td>
					<td colspan="2" style="font-weight:bold;">PEGAWAI DI LOKASI UNTUK DIHUBUNGI</td>
				</tr>
				<tr>
					<td>&nbsp;</td>
                    @foreach ($permohonan->pegawai as $element)
                    <td valign="top" colspan="2">
                        <p>8.1 NAMA : {{ $element->nama }}</p>
                        <p>8.2 JAWATAN : {{ $element->jawatan }}</p>
                        <p>8.3 NO. H/P : {{ $element->no_phone }}</p>
                    </td>
                    @endforeach
				</tr>

				<tr>
					<td>9.</td>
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
					<td>10.</td>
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
					<td>11.</td>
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
	<tr>
		<td colspan="2" align="right"><button type="button" onClick="javascript:window.print()">Cetak</button></td>
	</tr>
</table>
</div>
<script>
    window.onload = function() { window.print(); }
</script>
</body>
</html>
