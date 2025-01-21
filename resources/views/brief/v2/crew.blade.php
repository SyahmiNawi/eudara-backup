@extends('layouts.v2.content_pesawat')

@section('styles')
    <style type="text/css">
        .select-control {
            height: 36px !important;
        }

        .mt-0 {
            margin-top: 0px !important;
        }

        .red {
            color: red;
        }

        table tr td {
            padding-left: 10px;
            padding-right: 10px;
            padding-top: 5px;
            padding-bottom: 5px;
            border: 1px gray solid
        }

        hr {
    		/* background-color: black !important; */
            margin-bottom: 10px !important;
    	}

        .btn-block {
            margin-bottom: 10px;
            display: block;
            width: 100%;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Mission Brief Crew',
        'description' => 'Mission Brief Crew Sistem',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('penugasan_pesawat.index'),
                'active' => false,
            ],
            [
                'name' => 'Detail',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row flx-form">
        <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-12 col-sm-12">
            <div class="card custom-card">
                {!! Form::model($brief, ['url' => route('mission_brief.crew.update', $brief->id), 'class' => 'form form-need-loading', 'id' => 'form-brief']) !!}
                {{ method_field('PATCH') }}
                <div class="card-header tw-w-full">

                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail ( {{ $brief->tugas_pesawat->pesawat->nama_pesawat }} - {{ $brief->tugas_pesawat->pesawat->isy_panggilan }} )
                        </div>
                        <div>
                            <button type="submit"
                            class="btn btn-primary pull-right">{{ isset($penugasan_pesawat) ? 'Kemaskini' : 'Hantar' }}</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="extra-size">Pesawat</th>
                                            <th class="extra-size">Isyarat Panggilan</th>
                                            <th class="extra-size">Pilot In Charge</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td class="extra-size">{{  $brief->tugas_pesawat->pesawat->nama_pesawat }}</td>
                                            <td class="extra-size">{{  $brief->tugas_pesawat->pesawat->isy_panggilan }}</td>
                                            <td class="extra-size">{{  $brief->tugas_pesawat->pegawai->nama }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <h4 class="form-label">Aircrew</h4>
                            <div class="col-md-12 pl-0 pr-0" id="crew_section">

                            </div>
                            <div class="tw-mt-3">
                                <button type="button" class="btn btn-primary btn-sm tw-flex tw-items-center" id="add_crew">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="white" class="!tw-w-6" viewBox="0 0 24 24"><title>plus</title><path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z" />

                                    </svg>
                                    Tambah
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="id" value="{{$brief->id}}">
                    <input type="hidden" name="permohonan" value="{{$brief->tugas_pesawat->penugasan_pesawat->permohonan->id}}">
                </div>
                {{ Form::close() }}
            </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">No. Rujukan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->no_permohonan }}</h4>
                    <h6 class="card-title">Status</h6>
                    @if ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 0)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 1)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Sokongan 1</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 2)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Peraku</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 3)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Semakan TKP (O)</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 4)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 5)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 6)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 7)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 8)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Selesai</h4>
                    @elseif ($brief->tugas_pesawat->penugasan_pesawat->permohonan->status == 9)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
                    @endif
                    <h6 class="card-title">Pemohon</h6>
                    <h4 class="card-subtitle mb-2 text-muted">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->agensi->nama }} {{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->negeri->negeri  }}</h4>
                    <h6 class="card-title">Pegawai Memohon</h6>
                    <a href="#"><h4 class="card-subtitle mb-2 text-muted">{{ $brief->tugas_pesawat->penugasan_pesawat->permohonan->pemohon->jawatans->kod }} {{$brief->tugas_pesawat->penugasan_pesawat->permohonan->pemohon->nama }}</h4></a> <!-- link to user profile -->
                    <hr>
                    @permission('papar_permohonan')
                    <a href="{{ route('permohonan.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumat Permohonan</button></a>
                    @endpermission
                    @permission('papar_penugasan')
                    <a href="{{ route('penugasan_pesawat.show', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Penugasan Pesawat</button></a>
                    @endpermission
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Logs</h6>
                    <div class="text-center">
                        <button class="btn btn-primary btn-block" id="logs">CETAK</button>
                    </div>
                    <br>
                    @foreach ($logs as $log)
                        <p class="!tw-mb-2">{{  \Carbon\Carbon::parse($log->created_at)->format('Y/m/d H:i') }}<br>
                        <span class="text-muted">{{ $log->message }} {{$log->user->current_role }} {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span></p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
<script>
	$('#logs').click(function(){
        var win = window.open("{{ route('permohonan.logs', $brief->tugas_pesawat->penugasan_pesawat->permohonan->id)}}");
        if (win) {
            //Browser has allowed it to be opened
            win.focus();
        } else {
            //Browser has blocked it
            alert('Please allow popups for this website');
        }
    });

	let route = {
            getUserCat: "{{ route('ajax.app.user_cat') }}",
            addCrew: "{{ route('ajax.app.crew_add') }}"
        };

    let user_list = [];
    let id = {{ $brief->id ?? 0 }};

    $( document ).ready(function() {
    	if(id > 0)
    	{
	    	addCrew(id);
    	}
    });

    $('.container-fluid').on('click', '.delete-icon', function () {
        $(this).closest('.set-relative').remove();
    });

    $('#crew_section').on('change', 'select[id=crew_select]', function () {
		element = $(this).closest(".row").find(".nama");
		element.html('');
		getUserCat(0, $(this).val(), element);
	});

	$('#crew_section').on('change', 'select[id=nama]', function () {
		$(this).closest(".row").find(".badan").val($(this).find('option:selected').data('badan'));
		$(this).closest(".row").find(".crew_id").val($(this).find('option:selected').val());
	});

	$( "#add_crew" ).click(function() {
        addCrew(0);
    });

    function getUserCat(permohonan, kategori, element){
        axios.get(route.getUserCat + '?id=' + permohonan + '&kategori=' + kategori)
            .then(function(response) {
                user_list = response.data;
                option = '<option> - Sila Pilih - </option>';
                jQuery.each(user_list, function(index, item) {
				    option += '<option value="' + item.id + '" data-badan="' + item.no_badan + '">' + item.nama + ' ( ' + item.jawatans.kod + ' )</option>'
				});
				element.append(option)
            });
    }

    function addCrew(permohonan){
        axios.get(route.addCrew + '?id=' + permohonan)
            .then(function(response) {
                $('#crew_section').append(response.data);
            });
    }
</script>
@endsection
