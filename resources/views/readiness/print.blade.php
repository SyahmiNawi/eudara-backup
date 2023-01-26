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


            .main-table td {
                border: 1px solid;
                padding-top: 2px;
                padding-bottom: 2px;
                padding-left: 15px;
                padding-right: 15px;
            }
		</style>
	</head>
	<body>
        <table width="100%" align="center" cellpadding="16" cellspacing="1">
			<tr>
				<td align="center" colspan="2">
					<img src="{{ asset('img/logosmall.png') }}" height="60px" alt="sistem-eudara-logo-jbpm">
					<h4>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
					<h5>Aircrew Readiness</h5>
				</td>
			</tr>
			<tr>
            @php
                $count = count($data->aircraft);
                if($count > 0){
                    $width = (string)((72 / $count)) . '%';
                } else {
                    $width = '72%';
                }
            @endphp
            <table width="100%" class="w-100 border main-table">
                <tr>
                    <td width="28%">TARIKH</td>
                    <td colspan="{{$count}}">{{ $data->date ?? '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PANGKALAN</td>
                    <td colspan="{{$count}}">{{ $data->pengkalan->nama ?? '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">KESIAPSIAGAAN</td>
                    <td colspan="{{$count}}">{{ $data->kesiapsiagaan ?? '-'}}</td>
                </tr>
                <tr>
                    <td>JENIS PESAWAT</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ $aircraft->pesawat->nama_pesawat }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>LOKASI TERKINI</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ $aircraft->lokasi_terkini ?? '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>KOMANDER</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->komander) ? $aircraft->komander->jawatans->kod . ' ' . $aircraft->komander->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>1ST PILOT/CO PILOT</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->pilot) ? $aircraft->pilot->jawatans->kod . ' ' . $aircraft->pilot->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>FLIGHT ENGINEER</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->engineer) ? $aircraft->engineer->jawatans->kod . ' ' . $aircraft->engineer->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>AQM 1</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->aqm1) ? $aircraft->aqm1->jawatans->kod . ' ' . $aircraft->aqm1->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>AQM 2</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->aqm2) ? $aircraft->aqm2->jawatans->kod . ' ' . $aircraft->aqm2->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>PASKUB (KETUA)</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->ketua_paskub) ? $aircraft->ketua_paskub->jawatans->kod . ' ' . $aircraft->ketua_paskub->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>PASKUB</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->paskub1) ? $aircraft->paskub1->jawatans->kod . ' ' . $aircraft->paskub1->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>PASKUB</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->paskub2) ? $aircraft->paskub2->jawatans->kod . ' ' . $aircraft->paskub2->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>PASKUB</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->paskub3) ? $aircraft->paskub3->jawatans->kod . ' ' . $aircraft->paskub3->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td>PASKUB</td>
                    @foreach ($data->aircraft as $aircraft )
                        <td width="{{$width}}">{{ isset($aircraft->paskub4) ? $aircraft->paskub4->jawatans->kod . ' ' . $aircraft->paskub4->nama : '-' }}</td>
                    @endforeach
                </tr>
                <tr>
                    <td width="28%">PEGAWAI OPERASI</td>
                    <td colspan="{{$count}}">{{ isset($data->pegawai_operasi) ? $data->pegawai_operasi->jawatans->kod . ' ' . $data->pegawai_operasi->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PEGAWAI BERTUGAS / DO</td>
                    <td colspan="{{$count}}">{{ isset($data->pegawai_bertugas) ? $data->pegawai_bertugas->jawatans->kod . ' ' . $data->pegawai_bertugas->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">BOWSER (Aircraft Refueller) </td>
                    <td colspan="{{$count}}">{{ isset($data->bowser) ? $data->bowser->jawatans->kod . ' ' . $data->bowser->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PGOU/OPSROOM</td>
                    <td colspan="{{$count}}">{{ isset($data->opsroom) ? $data->opsroom->jawatans->kod . ' ' . $data->opsroom->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PEMANDU CO</td>
                    <td colspan="{{$count}}">{{ isset($data->pemandu) ? $data->pemandu->jawatans->kod . ' ' . $data->pemandu->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PEMANDU ON-CALL</td>
                    <td colspan="{{$count}}">{{ isset($data->pemandu_oc) ? $data->pemandu_oc->jawatans->kod . ' ' . $data->pemandu_oc->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">PENYELIA BERTUGAS</td>
                    <td colspan="{{$count}}">{{ isset($data->pengelia) ? $data->pengelia->jawatans->kod . ' ' . $data->pengelia->nama : '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">CATATAN / INFORMASI / NOTAM</td>
                    <td colspan="{{$count}}">{{ $data->catatan ?? '-' }}</td>
                </tr>
            </table>
            </tr>
        </table>
	</body>
    <script>
        window.onload = function() { window.print(); }
    </script>
</html>
