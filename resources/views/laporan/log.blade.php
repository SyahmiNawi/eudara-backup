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
	<tr>
		<td align="center">
		<img src="http://www.bomba.gov.my/bomba/resources/user_1/Image/Mengenai%20JBPM/Profile/logo_bomba.png" alt="" width="75px">
			<h4>BAHAGIAN UDARA<br>JABATAN BOMBA DAN PENYELAMAT MALAYSIA</h4>
			<h3>LOG BAGI PERMOHONAN {{ $permohonan->no_permohonan }}</h3>
		</td>
	</tr>
	<tr>
		<td colspan="2">
			<table width="90%" align="center" id="passenger" border="1px" cellpadding="5" cellspacing="1">
				<thead>
					<th>BIL.</th>
					<th>REKOD</th>
					<th>TARIKH</th>
				</thead>
				<tbody>
					@foreach ( $logs as $index => $log)
						<tr>
							<td>{{ $index + 1 }}</td>
							<td>{{ $log->message }} {{$log->user->current_role }} {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</td>
							<td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}</td>
						</tr>
			        @endforeach
				</tbody>
			</table>
		</td>
	</tr>
</table>
<script>
	window.onload = function() { window.print(); }
</script>
</body>
</html>

