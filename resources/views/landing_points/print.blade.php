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
					<h5>Landing Point</h5>
				</td>
			</tr>
			<tr>
            <table width="100%" class="w-100 border main-table">
                <tr>
                    <td width="28%">Nama</td>
                    <td>{{ $data->nama_lp ?? '' }}</td>
                </tr>
                <tr>
                    <td width="28%">Negeri</td>
                    <td>{{ $data->negeri->negeri ?? '-'}}</td>
                </tr>
                <tr>
                    <td width="28%">Daerah</td>
                    <td>{{ $data->daerahs->daerah ?? ''}}</td>
                </tr>
                <tr>
                    <td width="28%">Latitud</td>
                    <td>{{ $data->cardinal_lat }} {{ $data->degree_lat }}&deg; {{ $data->minute_lat }}' {{ $data->second_lat }}"</td>
                </tr>
                <tr>
                    <td width="28%">Longitud</td>
                    <td>{{ $data->cardinal_long }} {{ $data->degree_long }}&deg; {{ $data->minute_long }}' {{ $data->second_long }}"</td>
                </tr>
                <tr>
                    <td width="28%">Ketinggian</td>
                    <td>{{ $data->ketinggian ?? '' }} {{ isset($data->ketinggian_type) ? $data->ketinggian_type == 0 ? 'Feet' : 'Meter' : ''}}</td>
                </tr>
                <tr>
                    <td width="28%">Saiz</td>
                    <td>{{ $data->saiz ?? '' }} {{  isset($data->saiz_type) ? $data->saiz_type == 0 ? 'Square Feet' : 'Square Meter' : ''}}</td>
                </tr>
                <tr>
                    <td width="28%">Condition</td>
                    <td>
                        {{ isset($data->condition) ? ($data->condition == 0 ? 'Good Condition' : '') : '' }}
                        {{ isset($data->condition) ? ($data->condition == 1 ? 'Under Maintenance' : '') : '' }}
                        {{ isset($data->condition) ? ($data->condition == 2 ? 'Bad Condition' : '') : '' }}
                    </td>
                </tr>
                <tr>
                    <td width="28%">Category</td>
                    <td>
                        {{ isset($data->category) ? ($data->category == 0 ? 'Extric' : '') : '' }}
                        {{ isset($data->category) ? ($data->category == 1 ? 'Open Field' : '') : '' }}
                        {{ isset($data->category) ? ($data->category == 2 ? 'Confine Area' : '') : '' }}
                        {{ isset($data->category) ? ($data->category == 3 ? 'Hill Top' : '') : '' }}
                    </td>
                </tr>
                <tr>
                    <td width="28%">Surface Type</td>
                    <td>
                        {{ isset($data->surface) ? ($data->surface == 0 ? 'Tanah keras' : '') : '' }}
                        {{ isset($data->surface) ? ($data->surface == 1 ? 'Tanah merah' : '') : '' }}
                        {{ isset($data->surface) ? ($data->surface == 2 ? 'Berbatu' : '') : '' }}
                        {{ isset($data->surface) ? ($data->surface == 3 ? 'Rumput' : '') : '' }}
                    </td>
                </tr>
                <tr>
                    <td width="28%">catatan</td>
                    <td>{{ $data->catatan }}</td>
                </tr>
                <tr>
                    <td width="28%" class="text-center" colspan="2">
                        <img class="image-placeholder"
                        src="{{ isset($data) ? ($data->url_path != '' && $data->url_path != null ? $data->url_path : asset('img/image-placeholder.jpg')) : asset('img/image-placeholder.jpg') }}"
                        style="max-height: 250px" />
                    </td>
                </tr>
            </table>
            </tr>
        </table>
	</body>
    <script>
        window.onload = function() { window.print(); }
    </script>
</html>
