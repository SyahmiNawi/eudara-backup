<div class="card-body">
	<div class="table-responsive">
		<table class="table">
			<tbody>
				<tr>
					<td>Nama: {{ $user->nama }}</td>
					<td>IC: {{ $user->no_kp }}</td>
					<td>No. Badan: {{ $user->no_badan ?? '-' }}</td>
					<td>Jawatan: {{ $user->jawatans->kid }}</td>
					<td>Ketegori: {{ $user->roles[0]->display_name }}</td>
				</tr>
			</tbody>
		</table>
		<table class="table">
			<thead>
				<tr>
					<th>Bil.</th>
					<th>No. Rujukan</th>
					<th>Penugasan</th>
					<th>Tarikh</th>
					<th>Pesawat</th>
					<th>Peranan</th>
					<th>Flying Hours</th>
				</tr>
			</thead>
			<tbody>
					@foreach ($records as $index => $record)
				<tr>
					@php $total = 0; @endphp
						<td width="5%">{{ $index + 1 }}</td>
						<td width="15%">{{ $record->laporan_udara->mission_brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</td>
						<td width="25%">{{ $record->laporan_udara->mission_brief->tugas_pesawat->penugasan_pesawat->permohonan->penugasan[0]->nama_penugasan }}</td>
						<td width="15%">{{ \Carbon\Carbon::parse($record->mission_date)->format('d-m-Y') }}</td>
						<td width="15%">{{ $record->laporan_udara->mission_brief->tugas_pesawat->pesawat->nama_pesawat }}</td>
						<td width="15%">{{ $record->type == 1? 'Pilot in Charge' : 'Crew' }}</td>
						<td width="10%">{{ $record->hour}}</td>
						@php
							$total = $total + $record->hour;
						@endphp
				</tr>
					@endforeach
				<tr>
					<td colspan="6" class="text-right">Jumlah Flying Hours</td>
					<td>{{ $total }}</td>
				</tr>
			</tbody>
		</table>
	</div>
</div>