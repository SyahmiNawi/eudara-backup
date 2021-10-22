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
	<tr><td colspan="2" align="right"><small>BU-BP5</small></td></tr>
	<tr>
		<td align="center" colspan="2">
			<div style="float:left;margin-left:50px;position:absolute;"><img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" height="85px" alt="sistem-eudara-logo-jbpm"></div>
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<table width="50%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td style="font-weight:bold;">PANGKALAN</td>
					<td>: {{$laporan->permohonan->pengkalan->nama ?? '-' }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">NO. RUJUKAN</td>
					<td>: {{$laporan->permohonan->no_permohonan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">TARIKH</td>
					<td>: {{ \Carbon\Carbon::parse($laporan->created_at)->format('d-m-Y') }}</td>
				</tr>
			</table>
		</td>
	</tr>
	<tr>
		<td align="center" colspan="2"><h3>LAPORAN PASKUB</h3></td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="100%" align="center" cellpadding="12" cellspacing="1">
				<tr>
					<td colspan="2" style="font-weight:bold;">A. PERIHAL PENUGASAN :</td>
				</tr>
				<tr>
					<td style="font-weight:bold;" width="25%">1. Jenis Tugasan</td>
					<td>{{ $laporan->permohonan->penugasan[0]->kategori }} - {{ $laporan->permohonan->penugasan[0]->nama_penugasan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;" width="25%">2. Tarikh &amp; Masa diterima</td>
					<td>{{ \Carbon\Carbon::parse($laporan->permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $laporan->permohonan->masa_penugasan }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">3. Nama Pemohon / Balai / Negeri</td>
					<td>
                        @foreach ($laporan->permohonan->pemohon->roles as $index => $role)
                            {{ ($index > 0? ', ' : '') . $role->display_name }}
                        @endforeach
                        {{ $laporan->permohonan->pemohon->nama }} / {{ $laporan->permohonan->pemohon->negeris->negeri ?? '-' }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">4. Lokasi Kejadian</td>
					<td>{{ $laporan->permohonan->lokasi[0]->lokasi }}</td>
				</tr>
				<tr>
					<td style="font-weight:bold;">5. Keterangan Operasi</td>
					<td>{!! $laporan->keterangan !!}</td>
				</tr>
{{-- 				<tr>
					<td style="font-weight:bold;">6. Tarikh &amp; Masa Operasi Tamat</td>
					<td>{tarikh-masa-tamat}</td>
				</tr> --}}
				<tr>
					<td colspan="2" style="font-weight:bold;">B. BUTIRAN OPERASI :</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">6. Kenderaan / Jentera yang digunakan</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<th>Bil.</th>
								<th>Jenis Kenderaan / Jentera</th>
								<th>Kuantiti</th>
								<th>Catatan</th>
							</thead>
							<tbody>
								@foreach ($laporan->jentera as $index => $data)
                                <tr>
                                    <td width="5%">{{ $index + 1 }}</td>
                                    <td width="35%">{{ $data->jenis }}</td>
                                    <td width="15%">{{ $data->kuantiti }}</td>
                                    <td width="45%">{{ $data->catatan }}</td>
                                </tr>
                                @endforeach
							</tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">7. Penglibatan Pegawai</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<th>Bil.</th>
								<th>Nama &amp; Pangkat</th>
								<th>Tugas</th>
								<th>Catatan</th>
							</thead>
							<tbody>
								@foreach ($laporan->pegawai as $index => $data)
                                <tr>
                                    <td width="5%">{{ $index + 1 }}</td>
                                    <td width="30%">{{ $data->nama }}</td>
                                    <td width="20%">{{ $data->tugas }}</td>
                                    <td width="45%">{{ $data->catatan }}</td>
                                </tr>
                                @endforeach
							</tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">C. BUTIRAN MANGSA (Jika Ada)</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<th>Bil.</th>
								<th>Nama</th>
								<th>Umur</th>
								<th>Jantina</th>
								<th>Catatan</th>
							</thead>
							<tbody>
								@foreach ($laporan->mangsa as $index => $data)
                                <tr>
                                    <td width="5%">{{ $index + 1 }}</td>
                                    <td width="25%">{{ $data->nama }}</td>
                                    <td width="15%">{{ $data->jantina }}</td>
                                    <td width="10%">{{ $data->umur }}</td>
                                    <td width="45%">{{ $data->catatan }}</td>
                                </tr>
                                @endforeach
							</tbody>
                        </table>
					</td>
				</tr>
				<tr>
					<td colspan="2" style="font-weight:bold;">D. PERALATAN YANG DIGUNAKAN</td>
				</tr>
				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" id="table-border">
							<thead>
								<th>Bil.</th>
								<th>Peralatan</th>
								<th>Kuantiti</th>
								<th>Catatan</th>
							</thead>
							<tbody>
								@foreach ($laporan->peralatan as $index => $data)
                                <tr>
                                    <td width="5%">{{ $index + 1 }}</td>
                                    <td width="35%">{{ $data->peralatan }}</td>
                                    <td width="15%">{{ $data->kuantiti }}</td>
                                    <td width="45%">{{ $data->catatan }}</td>
                                </tr>
                                @endforeach
							</tbody>
                        </table>
					</td>
				</tr>
{{-- 				<tr>
					<td colspan="2">
						<table width="100%" align="center" cellpadding="5" cellspacing="1" >
                          	<tbody>
	                            <tr>
									<td><p style="font-weight:bold;">DISEDIAKAN OLEH :</p>
										<p>{nama_penyedia}</p></td>
									<td><p style="font-weight:bold;">DISEMAK OLEH :</p>
										<p>{nama_penyemak}</p></td>
								</tr>
								<tr>
									<td><p style="font-weight:bold;">DISAHKAN OLEH :</p>
										<p>{nama_pengesah}</p></td>
									<td>&nbsp;</td>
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
