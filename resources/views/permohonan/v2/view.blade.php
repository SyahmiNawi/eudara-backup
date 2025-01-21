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
        'title' => 'Permohonan Bantuan Udara',
        'description' => 'Permohonan Bantuan Udara Sistem',
        'breadcrumbs' => [
            [
                'name' => 'List',
                'url' => route('permohonan.index'),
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
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">1. Permohonan Dari Agensi/Bahagian/Negeri</label>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Agensi/Bahagian</label>
                                <h5>{{ $permohonan->agensi->nama }}</h5>
                            </div>
                        </div>
                        <div class="col">
                            <div class="form-group">
                                <label class="form-label">Negeri</label>
                                <h5>{{ $permohonan->negeri->negeri ?? '-' }}</h5>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <div>
                                <label class="form-label">2. Jenis Penugasan</label>
                                @foreach ($permohonan->penugasan as $data)
                                    <h5>{{ $data->kategori }} - {{ $data->nama_penugasan }}</h5>
                                    {{-- expr --}}
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">3. Bilangan Kasualti (Mangsa / Pesakit)</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Nama</th>
                                            <th>No. KP</th>
                                            <th>Bangsa</th>
                                            <th>Jantina</th>
                                            <th>Keadaan</th>
                                            <th>Berat</th>
                                        </tr>
                                    </thead>
                                    @php $berat_kasualti = 0 @endphp
                                    <tbody>
                                        @foreach ($permohonan->kasualti as $index => $data)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="20%">{{ $data->nama }}</td>
                                                <td width="20%">{{ $data->no_kp }}</td>
                                                <td width="15%">{{ $data->bangsa }}</td>
                                                <td width="15%">{{ $data->jantina }}</td>
                                                <td width="15%">{{ $data->keadaan }}</td>
                                                <td width="10%">{{ $data->berat }}</td>
                                                @php $berat_kasualti = $berat_kasualti + $data->berat @endphp
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="6" class="text-right">Jumlah berat</td>
                                            <td>{{ $berat_kasualti }} kg</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">4. Bilangan Penumpang/Pengiring</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Nama</th>
                                            <th>No. KP</th>
                                            <th>Bangsa</th>
                                            <th>Jantina</th>
                                            <th>Berat</th>
                                        </tr>
                                    </thead>
                                    @php $berat_penumpang = 0 @endphp
                                    <tbody>
                                        @foreach ($permohonan->penumpang as $index => $data)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="25%">{{ $data->nama }}</td>
                                                <td width="20%">{{ $data->no_kp }}</td>
                                                <td width="20%">{{ $data->bangsa }}</td>
                                                <td width="20%">{{ $data->jantina }}</td>
                                                <td width="10%">{{ $data->berat }}</td>
                                                @php
                                                    $berat_penumpang = $berat_penumpang + $data->berat;
                                                @endphp
                                            </tr>
                                        @endforeach
                                        <tr>
                                            <td colspan="5" class="text-right">Jumlah berat</td>
                                            <td>{{ $berat_penumpang }} Kg</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-8">
                            <label class="form-label">5. Maklumat Barang</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Barang</th>
                                            <th>Berat</th>
                                        </tr>
                                    </thead>
                                    @php $berat_barang = 0 @endphp
                                    <tbody>
                                        @foreach ($permohonan->barang as $index => $data)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="85%">{{ $data->jenis }}</td>
                                                <td width="10%">{{ $data->berat }}</td>
                                            </tr>
                                            @php $berat_barang = $berat_barang + $data->berat @endphp
                                        @endforeach
                                        <tr>
                                            <td colspan="2" class="text-right" width="80%">Jumlah berat</td>
                                            <td>{{ $berat_barang }} kg</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="form-label">6. Keterangan Penugasan</label>
                            <h5>{!! $permohonan->keterangan_penugasan !!}</h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row"> <!-- Lokasi / Destinasi Penugasan -->
                        <div class="col-md-12">
                            <label class="form-label">7. Lokasi / Destinasi Penugasan:</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Latitude</th>
                                            <th>Longitude</th>
                                            <th>Lokasi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permohonan->lokasi as $index => $data)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="15%">{{ $data->cardinal_lat }} {{ $data->degree_lat }}&deg;
                                                    {{ $data->minute_lat }}' {{ $data->second_lat }}"</td>
                                                <td width="15%">{{ $data->cardinal_long }}
                                                    {{ $data->degree_long }}&deg; {{ $data->minute_long }}'
                                                    {{ $data->second_long }}"</td>
                                                <td width="65%">{{ $data->lokasi }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row"><!-- Tarikh & Masa -->
                        <div class="col-md-12">
                            <label class="form-label">8. Tarikh &amp; Masa</label>
                            <h5>{{ \Carbon\Carbon::parse($permohonan->tarikh_penugasan)->format('d/m/Y') }} -
                                {{ \Carbon\Carbon::parse($permohonan->masa_penugasan)->format('H:i') }}</h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row"> <!-- Maklumat Tambahan -->
                        <div class="col-md-12">
                            <label class="form-label">9. Maklumat Tambahan (Jika ada) :</label>
                        </div>
                        @if (
                            $permohonan->rujukan_surat == null &&
                                $permohonan->tarikh_rujukan == null &&
                                !isset($permohonan->penglibatan->nama) &&
                                $permohonan->file_path == null)
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label class="form-label">-</label>
                                </div>
                            </div>
                        @else
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">No. Rujukan Surat</label>
                                    <h5>{{ $permohonan->rujukan_surat }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Tarikh</label>
                                    <h5>{{ $permohonan->tarikh_rujukan }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Penglibatan Agensi Lain</label>
                                    <h5>{{ $permohonan->penglibatan->nama ?? '-' }}</h5>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label class="form-label">Surat Rujukan</label><br>
                                    <a href="{{ $permohonan->file_path }}">
                                        <button type="button" class="btn btn-sm btn-danger">Lihat</button>
                                    </a>
                                    <label class="form-label">{{ $permohonan->file_rujukan }}</label>
                                </div>
                            </div>
                        @endif
                    </div>
                    <hr>
                    <div class="row"> <!-- Lain-lain Maklumat -->
                        <div class="col-md-12">
                            <label class="form-label">10. Lain-lain Maklumat</label>
                        </div>
                        <div class="col-md-12">
                            <h5>{!! $permohonan->maklumat_lain !!}</h5>
                        </div>
                    </div>
                    <hr>
                    <div class="row"> <!-- Pegawai Di Lokasi / Operasi Untuk Dihubungi -->
                        <div class="col-md-12">
                            <label class="form-label">11. Pegawai Di Lokasi / Operasi Untuk Dihubungi :</label>
                        </div>
                        <div class="col-md-12">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Bil.</th>
                                            <th>Nama Pegawai</th>
                                            <th>Jawatan</th>
                                            <th>No. Telefon</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permohonan->pegawai as $index => $data)
                                            <tr>
                                                <td width="5%">{{ $index + 1 }}</td>
                                                <td width="50%">{{ $data->nama }}</td>
                                                <td width="25%">{{ $data->jawatan }}</td>
                                                <td width="20%">{{ $data->no_phone }}</td>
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
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-12 col-sm-12">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">No. Rujukan</h6>
                    <h4 class="card-subtitle mb-2 text-muted text-success">{{ $permohonan->no_permohonan }}</h4>
                    <h6 class="card-title">Status</h6>
                    @if ($permohonan->status == 0)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Baru</h4>
                    @elseif ($permohonan->status == 1)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Sokongan 1</h4>
                    @elseif ($permohonan->status == 2)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Peraku</h4>
                    @elseif ($permohonan->status == 3)
                        <h4 class="card-subtitle mb-2 text-muted text-warning">Semakan TKP (O)</h4>
                    @elseif ($permohonan->status == 4)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Lulus</h4>
                    @elseif ($permohonan->status == 5)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Disokong</h4>
                    @elseif ($permohonan->status == 6)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Peraku</h4>
                    @elseif ($permohonan->status == 7)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Tidak Lulus</h4>
                    @elseif ($permohonan->status == 8)
                        <h4 class="card-subtitle mb-2 text-muted text-success">Selesai</h4>
                    @elseif ($permohonan->status == 9)
                        <h4 class="card-subtitle mb-2 text-muted text-danger">Batal</h4>
                    @endif
                    @if (isset($permohonan->ulasan))
                        <h6 class="card-title ">Ulasan</h6>
                        @if ($permohonan->status >= 5 && $permohonan->status != 8)
                            <h4 style="color: red">{{ $permohonan->ulasan }}</h4>
                        @else
                            <h4 style="color: green">{{ $permohonan->ulasan }}</h4>
                        @endif
                        <br/>
                    @endif
                    <h6 class="card-title">Pemohon</h6>
                    <h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->agensi->nama }}
                        {{ $permohonan->negeri->negeri }}</h4>
                    <h6 class="card-title">Pegawai Memohon</h6>
                    <a href="#">
                        <h4 class="card-subtitle mb-2 text-muted">{{ $permohonan->pemohon->jawatans->kod }}
                            {{ $permohonan->pemohon->nama }}</h4>
                    </a>
                    <hr>
                    @php

                        $user = [];
                        foreach (Auth::user()->roles as $key => $value) {
                            array_push($user, $value->name);
                        }

                        $pemohon = [];
                        foreach ($permohonan->pemohon->roles as $key => $value) {
                            array_push($pemohon, $value->name);
                        }

                        $show = false;
                        if (in_array('pgou', $pemohon) || in_array('bahagian_udara', $pemohon)) {
                            if (in_array('pujbpm', $user) || in_array('ketua_cawangan', $user)) {
                                $show = true;
                            }
                        } elseif (in_array('ppo', $pemohon)) {
                            if (in_array('ketua_ppo', $user) || in_array('pegawai_ppo', $user)) {
                                $show = true;
                            }
                        } elseif (in_array('pgo', $pemohon)) {
                            if (in_array('timbalan', $user) || in_array('pengarah', $user) || in_array('ppon', $user)) {
                                if ($permohonan->negeri_id == Auth::user()->negeri_id) {
                                    //semak jika timbalan pengarah dan ppon dari negeri permohonan sama
                                    $show = true;
                                }
                            }
                        }
                    @endphp
                    @permission('sokong_permohonan')
                        @if ($permohonan->status < 1)
                            @if ($show)
                                <a href="{{ route('permohonan.sokong', $permohonan->id) }}">
                                    <button type="button" class="btn btn-success btn-block"
                                        data-bs-toggle="modal">SOKONG</button>
                                </a>
                                <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal"
                                    data-bs-target="#tidak_sokong">TIDAK SOKONG</button>
                            @endif
                        @endif
                    @endpermission
                    @permission('peraku_permohonan')
                        @if ($permohonan->status == 1)
                            <button type="button" class="btn btn-success btn-block" data-bs-toggle="modal"
                                data-bs-target="#lulus">PERAKU</button>
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal"
                                data-bs-target="#tidak_peraku">TIDAK PERAKU</button>
                        @endif
                    @endpermission
                    @permission('lulus_permohonan')
                        @if ($permohonan->status == 3 && in_array('tkp', $user))
                            <a href="{{ route('permohonan.lulus', $permohonan->id) }}">
                                <button type="button" class="btn btn-success btn-block">LULUS</button>
                            </a>
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal"
                                data-bs-target="#tidak_lulus">TIDAK LULUS</button>
                        @endif
                        @if ($permohonan->status == 2)
                            <a href="{{ route('permohonan.lulus', $permohonan->id) }}">
                                <button type="button" class="btn btn-success btn-block">LULUS</button>
                            </a>
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal"
                                data-bs-target="#tidak_lulus">TIDAK LULUS</button>
                        @endif
                    @endpermission
                    @permission('selesai_permohonan')
                        @if ($show_selesai && $permohonan->status != 8)
                            <a href="{{ route('permohonan.selesai', $permohonan->id) }}">
                                <button type="button" class="btn btn-success btn-block" data-bs-toggle="modal">SELESAI
                                    PERMOHONAN</button>
                            </a>
                        @endif
                    @endpermission
                    @permission('batal_permohonan')
                        @if ($permohonan->status != 9 && $permohonan->status != 8)
                            <button type="button" class="btn btn-danger btn-block" data-bs-toggle="modal"
                                data-bs-target="#batal">BATAL PERMOHONAN</button>
                        @endif
                    @endpermission
                    @permission('update_permohonan')
                        @if ($permohonan->status != 9 && $permohonan->status != 8)
                        <a href="{{ route('permohonan.edit', $permohonan->id) }}">
                            <button type="button" class="btn btn-warning btn-block">KEMASKINI PERMOHONAN</button>
                        </a>
                        @endif
                    @endpermission
                    <a href="{{ route('permohonan.print', $permohonan->id) }}" target="_blank">
                        <button type="button" class="btn btn-info btn-block">CETAK</button>
                    </a>
                    <div class="modal fade" id="lulus" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {!! Form::open([
                                    'url' => route('permohonan.peraku', $permohonan->id),
                                    'class' => 'form form-need-loading',
                                    'id' => 'form-peraku',
                                ]) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel"> Peraku Permohonan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <label class="form-label">Tindakan PUJBPM : </label>
                                    @foreach ($pengkalan as $el)
                                        <div class="form-check form-check-radio form-check-inline">
                                            {{-- expr --}}
                                            <label class="form-check-label">
                                                <input class="form-check-input" type="radio" name="tindakan_pengkalan"
                                                    value="{{ $el->id }}"> {{ $el->nama }}
                                                <span class="circle">
                                                    <span class="check"></span>
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                    <hr>
                                    <div class="form-group mt-2 tw-mb-2">
                                        <label for="exampleFormControlTextarea1">Ulasan :</label>
                                        <textarea class="form-control" id="exampleFormControlTextarea1" name="ulasan" rows="3"></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    {{-- <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button> --}}
                                    <button type="submit" class="btn btn-success">Peraku</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <!-- END Modal -->
                    <!-- Modal : TIDAK LULUS / BATAL-->
                    <div class="modal fade" id="batal" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {!! Form::open([
                                    'url' => route('permohonan.batal', $permohonan->id),
                                    'class' => 'form form-need-loading',
                                    'id' => 'form-peraku',
                                    'method' => 'post',
                                ]) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Batal Permohonan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control" name="ulasan_batal" placeholder="Masukkan sebab batal permohonan" rows="5"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-danger">Batal Permohonan</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tidak_sokong" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {!! Form::open([
                                    'url' => route('permohonan.tidak_sokong', $permohonan->id),
                                    'class' => 'form form-need-loading',
                                    'id' => 'form-peraku',
                                ]) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tidak Sokong Permohonan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control" name="ulasan_tidaksokong" placeholder="Masukkan sebab tidak sokong permohonan"
                                        rows="5"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-danger">Tidak Sokong</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tidak_peraku" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {!! Form::open([
                                    'url' => route('permohonan.tidak_peraku', $permohonan->id),
                                    'class' => 'form form-need-loading',
                                    'id' => 'form-peraku',
                                ]) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tidak Peraku Permohonan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control" name="ulasan_tidakperaku" placeholder="Masukkan sebab tidak peraku permohonan"
                                        rows="5"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-danger">Tidak Peraku</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <div class="modal fade" id="tidak_lulus" tabindex="-1" role="dialog"
                        aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                {!! Form::open([
                                    'url' => route('permohonan.tidak_lulus', $permohonan->id),
                                    'class' => 'form form-need-loading',
                                    'id' => 'form-peraku',
                                ]) !!}
                                <div class="modal-header">
                                    <h5 class="modal-title" id="exampleModalLabel">Tidak Lulus Permohonan</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <textarea class="form-control" name="ulasan_tidaklulus" placeholder="Masukkan sebab tidak lulus permohonan"
                                        rows="5"></textarea>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                    <button type="submit" class="btn btn-danger">Tidak Lulus</button>
                                </div>
                                {{ Form::close() }}
                            </div>
                        </div>
                    </div>
                    <!-- END Modal -->
                    <hr>
                    @if ($permohonan->status == 4 || $permohonan->status == 8)
                        @permission('papar_penugasan')
                            <a href="{{ route('penugasan_pesawat.show', $permohonan->id) }}">
                                <button type="button" class="btn btn-primary btn-block btn-sm">Penugasan Pesawat (Task
                                    Order)</button>
                            </a>
                        @endpermission
                        @permission('papar_brief')
                            @if (isset($permohonan->penugasan_pesawat->id))
                                <a href="{{ route('mission_brief.list', $permohonan->penugasan_pesawat->id) }}">
                                    <button type="button" class="btn btn-primary btn-block btn-sm">Mission Brief</button>
                                </a>
                            @endif
                        @endpermission
                        @permission('papar_passenger')
                            <a href="{{ route('passenger_manifest.index', $permohonan->id) }}">
                                <button type="button" class="btn btn-primary btn-block btn-sm">Passenger Manifest</button>
                            </a>
                        @endpermission
                        {{-- <a href="{{ route('casualty_manifest.index', $permohonan->id) }}">
                        <button type="button" class="btn btn-primary btn-block btn-sm">Casualty Manifest</button>
                    </a> --}}
                        @permission('maklumbalas')
                            <a href="{{ route('maklumbalas.list', $permohonan->id) }}">
                                <button type="button" class="btn btn-primary btn-block btn-sm">Maklumbalas</button>
                            </a>
                        @endpermission
                    @endif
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
        $('#logs').click(function() {
            var win = window.open("{{ route('permohonan.logs', $permohonan->id) }}");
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
