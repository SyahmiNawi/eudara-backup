<div class="card-body">
	<div class="table-responsive">
		<table class="table">
			<thead class=" text-primary">
				<tr>
					<th>Bil.</th>
					<th>Tarikh</th>
					<th>Base</th>
					<th>Aircraft</th>
					<th>Captain</th>
					<th>Co-Pilot</th>
					<th>Penugasan</th>
					<th>Agensi</th>
					<th>State</th>
					<th>Flight Engineer</th>
					<th>AQM</th>
					<th>PASKUB</th>
					<th>Tarikh Mohon</th>
					<th>Diluluskan Oleh</th>
				</tr>
			</thead>
			<tbody>
				@foreach ($permohonan as $index => $mohon)
				<tr>
						<td>{{ $index + 1 }}</td>
						<td>{{ \Carbon\Carbon::parse($mohon->tarikh_penugasan )->format('d/m/Y') }}<br>{{ $mohon->no_permohonan }}</td>
						<td>{{ $mohon->pengkalan->nama ?? '-' }}</td>
						<td>
							@if (isset($mohon->penugasan_pesawat->pesawat))
								@foreach ($mohon->penugasan_pesawat->pesawat as $pesawat)
									{{ $pesawat->pesawat->nama_pesawat ?? '-' }}<br>
								@endforeach
							@endif
						</td>
						<td>
							@if (isset($mohon->penugasan_pesawat->pesawat))
								@foreach ($mohon->penugasan_pesawat->pesawat as $pesawat)
									{{ $pesawat->pegawai->nama ?? '-' }}<br>
								@endforeach
							@endif
						</td>
						<td>
							@if (isset($mohon->penugasan_pesawat->pesawat))
								@foreach ($mohon->penugasan_pesawat->pesawat as $pesawat)
									@foreach (	$pesawat->brief->crew as $crew)
									@if (isset($crew->user->roles[0]))
										@if( $crew->user->roles[0]->name == 'pilot')
											{{ $crew->user->nama ?? '-' }}<br>
										@endif
									@endif
									@endforeach
								@endforeach
							@endif
						</td>
						<td>{{ $mohon->penugasan[0]->kategori ?? '-' }}  - {{ $mohon->penugasan[0]->nama_penugasan ?? '-' }}</td>
						<td>{{ $mohon->agensi->nama ?? '-' }}</td>
						<td>{{ $mohon->negeri->negeri ?? '-' }}</td>
						<td>-</td>
						<td>
							@if (isset($mohon->penugasan_pesawat->pesawat))
							@foreach ($mohon->penugasan_pesawat->pesawat as $pesawat)
								@foreach (	$pesawat->brief->crew as $crew)
									@if (isset($crew->user->roles[0]))
										@if( $crew->user->roles[0]->name == 'aqm')
											{{ $crew->user->nama ?? '-' }}<br>
										@endif
									@endif
								@endforeach
							@endforeach
							@endif
						</td>
						<td>
							@if (isset($mohon->penugasan_pesawat->pesawat))
							@foreach ($mohon->penugasan_pesawat->pesawat as $pesawat)
								@foreach (	$pesawat->brief->crew as $crew)
									@if (isset($crew->user->roles[0]))
										@if( $crew->user->roles[0]->name == 'paskub')
											{{ $crew->user->nama ?? '-' }}<br>
										@endif
									@endif
								@endforeach
							@endforeach
							@endif
						</td>
						<td>{{ \Carbon\Carbon::parse($mohon->created_at)->format('d/m/Y')  }}</td>
						<td>{{ $mohon->peraku->current_role ?? '-' }}</td>
				</tr>
				@endforeach
			</tbody>
		</table>
	</div>
</div>