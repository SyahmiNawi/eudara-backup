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
        'title' => 'Laporan Paskub',
        'description' => 'Laporan Paskub Sistem',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('laporan_darat.index'),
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
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div>
                            Detail
                        </div>
                        <div>

                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label class="title h5">A. PERIHAL TUGAS</label>
                                </div>
                                <div class="form-group tw-mt-5">
                                    <h6 class="form-label">1. Jenis Tugasan :</h6>
                                    <h4>{{ $laporan->permohonan->penugasan[0]->kategori }} - {{ $laporan->permohonan->penugasan[0]->nama_penugasan }}</h4>
                                </div>
                                <div class="form-group tw-mt-5">
                                    <h6 class="form-label">2. Tarikh dan Masa Diterima :</h6>
                                    <h4>{{ \Carbon\Carbon::parse($laporan->permohonan->tarikh_penugasan)->format('d F Y') }} / {{ $laporan->permohonan->masa_penugasan }}</h4>
                                </div>
                                <div class="form-group tw-mt-5">
                                    <h6 class="form-label">3. Nama Pemohon / Balai / Negeri :</h6>
                                    <h4>
                                        @foreach ($laporan->permohonan->pemohon->roles as $index => $role)
                                            {{ ($index > 0? ', ' : '') . $role->display_name }}
                                        @endforeach
                                        {{ $laporan->permohonan->pemohon->nama }} / {{ $laporan->permohonan->pemohon->negeris->negeri ?? '-' }}</h4>
                                </div>
                                <div class="form-group tw-mt-5">
                                    <h6 class="form-label">4. Lokasi Kejadian :</h6>
                                    <h4>{{ $laporan->permohonan->lokasi[0]->lokasi }}</h4>
                                </div>
                                <div class="form-group tw-mt-5"> <!-- 5. Keterangan Operasi -->
                                    <h6 class="form-label">5. Keterangan Operasi :</h6>
                                    <p>{!! $laporan->keterangan !!}</p>
                                </div>
                                <br/>
                                <hr>
                                <div class="form-group tw-mt-5">
                                    <label class="title h5">B. REPORT DETAILS :</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="form-group tw-mt-5"><!-- 7. Kenderaan Jentera Yang Digunakan : -->
                                            <h6 class="form-label">1. Kenderaan Jentera Yang Digunakan :</h6>
                                        </div>
                                        <div class="col-md-12 pl-0 pr-0">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Bil.</th>
                                                            <th>Jenis</th>
                                                            <th>Kuantiti</th>
                                                            <th>Catatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($laporan->jentera as $index => $data)
                                                        <tr>
                                                            <td width="5%">{{ $index + 1 }}</td>
                                                            <td width="30%">{{ $data->jenis }}</td>
                                                            <td width="15%">{{ $data->kuantiti }}</td>
                                                            <td width="55%">{{ $data->catatan }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="form-group tw-mt-5"><!-- 8. Penglibatan Pegawai : -->
                                            <h6 class="form-label">2. Penglibatan Pegawai :</h6>
                                        </div>
                                        <div class="col-md-12 pl-0 pr-0">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Bil.</th>
                                                            <th>Nama</th>
                                                            <th>Tugas</th>
                                                            <th>Catatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($laporan->pegawai as $index => $data)
                                                        <tr>
                                                            <td width="5%">{{ $index + 1 }}</td>
                                                            <td width="35%">{{ $data->nama }}</td>
                                                            <td width="20%">{{ $data->tugas }}</td>
                                                            <td width="40%">{{ $data->catatan }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group tw-mt-5">
                                    <label class="title h5">C. BUTIRAN MANGSA (Jika Ada)</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="col-md-12 pl-0 pr-0">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Bil.</th>
                                                            <th>Nama</th>
                                                            <th>Jantina</th>
                                                            <th>Umur</th>
                                                            <th>Catatan</th>
                                                        </tr>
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="form-group tw-mt-5">
                                    <label class="title h5">D. PERALATAN YANG DIGUNAKAN :</label>
                                </div>
                                <div class="row pb-3">
                                    <div class="col-md-12">
                                        <div class="col-md-12 pl-0 pr-0">
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <thead>
                                                        <tr>
                                                            <th>Bil.</th>
                                                            <th>Peralatan</th>
                                                            <th>Kuantiti</th>
                                                            <th>Catatan</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach ($laporan->peralatan as $index => $data)
                                                        <tr>
                                                            <td width="5%">{{ $index + 1 }}</td>
                                                            <td width="30%">{{ $data->peralatan }}</td>
                                                            <td width="15%">{{ $data->kuantiti }}</td>
                                                            <td width="55%">{{ $data->catatan }}</td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Pangkalan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{$laporan->permohonan->pengkalan->nama ?? '-' }}</h4>
                    <h6 class="card-title">No. Rujukan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{$laporan->permohonan->no_permohonan }}</h4>
                    <h6 class="card-title">Tarikh</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{ \Carbon\Carbon::parse($laporan->permohonan->tarikh_penugasan)->format('d F Y') }}</h4>
                    <hr>
                    @permission('update_laporan_darat')
                    <a href="{{ route('laporan_darat.edit', $laporan->id) }}">
                        <button type="button" class="btn btn-warning btn-block">KEMASKINI LAPORAN PASUKAN KHAS UDARA</button>
                    </a>
                    @endpermission
                    <hr>
                    @permission('papar_permohonan')
                    <a href="{{ route('permohonan.show', $laporan->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Maklumat Permohonan</button></a>
                    @endpermission
                    @permission('papar_penugasan')
                    <a href="{{ route('penugasan_pesawat.show', $laporan->permohonan->id)}}"><button type="button" class="btn btn-primary btn-block btn-sm">Penugasan Pesawat</button></a>
                    @endpermission
                    <hr>
                    <a href="{{ route('laporan_darat.cetak', $laporan->permohonan_id )}}" target="_blank"><button type="button" class="btn btn-info btn-block">CETAK<div class="ripple-container"></div></button></a>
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
                        <p class="!tw-mb-2">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}<br>
                            <span class="text-muted">{{ $log->message }} {{ $log->user->current_role }}
                                {{ $log->user->jawatans->kod }} {{ $log->user->nama }}</span>
                        </p>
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
            var win = window.open("{{ route('permohonan.logs', $laporan->permohonan->id)}}");
            if (win) {
                //Browser has allowed it to be opened
                win.focus();
            } else {
                //Browser has blocked it
                alert('Please allow popups for this website');
            }
        });
</script>
@endsection
