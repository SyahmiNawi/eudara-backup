@extends('layouts.app_new')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
{{ Html::style('material-pro/plugins/c3/c3.min.css') }}
{{ Html::style('material-pro/plugins/chartist-js/dist/chartist.min.css') }}
{{ Html::style('material-pro/plugins/chartist-js/dist/chartist-init.css') }}
{{ Html::style('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.css') }}
@section('styles')
    <style type="text/css">
        ul#listing li {
        display: inline;
        }

        .ct-series .ct-line {
          stroke-width: 2px;
        }

        @media print{@page {size: landscape}}

    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title mt-0"> Statistik Operasi (Sortie)</h4>
                        <p class="card-category"> -</p>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 offset-md-4  text-right" style="position: relative;top: 15px;"><h6>JENIS LAPORAN</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="jenis_laporan" name="jenis_laporan">
                                <option value="1">Bulanan</option>
                                <option value="2">Tahunan</option>
                            </select>
                        </div>
                    </div><br><br>
                    @php
                        $current = date("Y");
                        // $current = 2021;
                        $years = [];
                        for ($i=2017; $i <= $current ; $i++) { 
                           array_push($years, $i);
                        }
                    @endphp
                    <div class="row" id="bulanan">
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Tahun</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="tahun_bulanan" name="tahun_bulanan">
                                @foreach ( $years as $element)
                                        <option value="{{$element}}">{{$element}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Bulan Mula</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="bulan_mula" name="bulan_mula">
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Mac</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Julai</option>
                                <option value="08">Ogos</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Disember</option>
                            </select>
                        </div>
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Bulan Akhir</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="bulan_akhir" name="bulan_akhir">
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Mac</option>
                                <option value="04">April</option>
                                <option value="05">May</option>
                                <option value="06">Jun</option>
                                <option value="07">Julai</option>
                                <option value="08">Ogos</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Disember</option>
                            </select>
                        </div>
                    </div>
                    <div class="row" id="tahunan">
                        <div class="col-md-2 offset-md-2 text-right" style="position: relative;top: 15px;"><h6>Tahun Mula</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="tahun_mula" name="tahun_mula">
                                @foreach ( $years as $element)
                                        <option value="{{$element}}">{{$element}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Tahun Akhir</h6></div>
                        <div class="col-md-2">
                            <select class="form-control" id="tahun_akhir" name="tahun_akhir">
                                @foreach ( $years as $element)
                                        <option value="{{$element}}">{{$element}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    </div>
                    <div class="card-footer">
                        <div class="row">
                            <div class="col-md-12">
                            <button type="button" class="btn btn-info" id="jana_laporan">Jana</button>
                            <button type="button" class="btn btn-default" id="reset">Semula</button>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row" id="laporan_bulanan">
            <div class="col-8">
                <div class="card">
                    <div class="card-body">
                        <div class="campaign ct-charts m-t-40" id="user-growth" style="height:350px;"> </div>
                        <div class="" style="text-align: center;">
                            <ul class="list-inline" id="listing">
                                <li>
                                    <span style="color:  #d70206"><i style="color:  #d70206" class="fa fa-circle font-10 m-r-10 " ></i><span id="grand_total"></span> Kebombaan</span>&nbsp;&nbsp;
                                </li>
                                <li>
                                    <span style="color: #f05b4f"><i class="fa fa-circle font-10 m-r-10" style="color: #f05b4f"></i><span id="android_total"></span> Penyelamatan</span>&nbsp;&nbsp;
                                </li>
                                <li>
                                    <span style="color:  #f4c63d"><i style="color:  #f4c63d" class="fa fa-circle font-10 m-r-10"></i><span id="ios_total"></span> Khidmat Khas</span>
                                </li>
                                <li>
                                    <span style="color:  #d17905"><i style="color:  #d17905" class="fa fa-circle font-10 m-r-10"></i><span id="ios_total"></span> Latihan Bersama</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div id="bulanan_chart" style="min-width: 310px; height: 385px; max-width: 600px; margin: 0 auto"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                <h3>STATISTIK OPERASI KESELURUHAN BAGI TAHUN <span class="tahun_sortie"></span><br><small>Dari Bulan <span class="bulan_mula"></span> Hingga <span class="bulan_akhir"></span></small></h3>
                <div class="table-responsive">
                    <table class="table table-striped">
                    <thead class=" text-primary">
                        <tr>
                        <th colspan="2"  class="border-right">Penugasan</th>
                        <th>Januari</th>
                        <th>Februari</th>
                        <th>Mac</th>
                        <th>April</th>
                        <th>Mei</th>
                        <th>Jun</th>
                        <th>Julai</th>
                        <th>Ogos</th>
                        <th>September</th>
                        <th>Oktober</th>
                        <th>November</th>
                        <th>Disember</th>
                        <th>Jumlah Besar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                        <td rowspan="4" class="border-right">Kebombaan</td>
                        <td class="border-right">Pemadaman Kebakaran Hutan</td>
                        <td class="data_value a1 data_jan" id="a1_jan">0</td>
                        <td class="data_value a1 data_feb" id="a1_feb">0</td>
                        <td class="data_value a1 data_mac" id="a1_mac">0</td>
                        <td class="data_value a1 data_apr" id="a1_apr">0</td>
                        <td class="data_value a1 data_may" id="a1_may">0</td>
                        <td class="data_value a1 data_jun" id="a1_jun">0</td>
                        <td class="data_value a1 data_jul" id="a1_jul">0</td>
                        <td class="data_value a1 data_aug" id="a1_aug">0</td>
                        <td class="data_value a1 data_sep" id="a1_sep">0</td>
                        <td class="data_value a1 data_oct" id="a1_oct">0</td>
                        <td class="data_value a1 data_nov" id="a1_nov">0</td>
                        <td class="data_value a1 data_dec" id="a1_dec">0</td>
                        <td class="data_value font-weight-bold" id="a1_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Pemadaman Kebakaran Bangunan</td>
                        <td class="data_value a2 data_jan" id="a2_jan">0</td>
                        <td class="data_value a2 data_feb" id="a2_feb">0</td>
                        <td class="data_value a2 data_mac" id="a2_mac">0</td>
                        <td class="data_value a2 data_apr" id="a2_apr">0</td>
                        <td class="data_value a2 data_may" id="a2_may">0</td>
                        <td class="data_value a2 data_jun" id="a2_jun">0</td>
                        <td class="data_value a2 data_jul" id="a2_jul">0</td>
                        <td class="data_value a2 data_aug" id="a2_aug">0</td>
                        <td class="data_value a2 data_sep" id="a2_sep">0</td>
                        <td class="data_value a2 data_oct" id="a2_oct">0</td>
                        <td class="data_value a2 data_nov" id="a2_nov">0</td>
                        <td class="data_value a2 data_dec" id="a2_dec">0</td>
                        <td class="data_value font-weight-bold" id="a2_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Pemadaman Kebakaran Vessel/Kapal</td>
                        <td class="data_value a3 data_jan" id="a3_jan">0</td>
                        <td class="data_value a3 data_feb" id="a3_feb">0</td>
                        <td class="data_value a3 data_mac" id="a3_mac">0</td>
                        <td class="data_value a3 data_apr" id="a3_apr">0</td>
                        <td class="data_value a3 data_may" id="a3_may">0</td>
                        <td class="data_value a3 data_jun" id="a3_jun">0</td>
                        <td class="data_value a3 data_jul" id="a3_jul">0</td>
                        <td class="data_value a3 data_aug" id="a3_aug">0</td>
                        <td class="data_value a3 data_sep" id="a3_sep">0</td>
                        <td class="data_value a3 data_oct" id="a3_oct">0</td>
                        <td class="data_value a3 data_nov" id="a3_nov">0</td>
                        <td class="data_value a3 data_dec" id="a3_dec">0</td>
                        <td class="data_value font-weight-bold" id="a3_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Pemadaman Kebakaran Pelantar</td>
                        <td class="data_value a4 data_jan" id="a4_jan">0</td>
                        <td class="data_value a4 data_feb" id="a4_feb">0</td>
                        <td class="data_value a4 data_mac" id="a4_mac">0</td>
                        <td class="data_value a4 data_apr" id="a4_apr">0</td>
                        <td class="data_value a4 data_may" id="a4_may">0</td>
                        <td class="data_value a4 data_jun" id="a4_jun">0</td>
                        <td class="data_value a4 data_jul" id="a4_jul">0</td>
                        <td class="data_value a4 data_aug" id="a4_aug">0</td>
                        <td class="data_value a4 data_sep" id="a4_sep">0</td>
                        <td class="data_value a4 data_oct" id="a4_oct">0</td>
                        <td class="data_value a4 data_nov" id="a4_nov">0</td>
                        <td class="data_value a4 data_dec" id="a4_dec">0</td>
                        <td class="data_value font-weight-bold" id="a4_total">0</td>
                        </tr>
                        <tr>
                        <td rowspan="4" class="border-right">Penyelamatan</td>
                        <td class="border-right">Mencari dan Menyelamat</td>
                        <td class="data_value b1 data_jan" id="b1_jan">0</td>
                        <td class="data_value b1 data_feb" id="b1_feb">0</td>
                        <td class="data_value b1 data_mac" id="b1_mac">0</td>
                        <td class="data_value b1 data_apr" id="b1_apr">0</td>
                        <td class="data_value b1 data_may" id="b1_may">0</td>
                        <td class="data_value b1 data_jun" id="b1_jun">0</td>
                        <td class="data_value b1 data_jul" id="b1_jul">0</td>
                        <td class="data_value b1 data_aug" id="b1_aug">0</td>
                        <td class="data_value b1 data_sep" id="b1_sep">0</td>
                        <td class="data_value b1 data_oct" id="b1_oct">0</td>
                        <td class="data_value b1 data_nov" id="b1_nov">0</td>
                        <td class="data_value b1 data_dec" id="b1_dec">0</td>
                        <td class="data_value font-weight-bold" id="b1_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Medical Evacuation</td>
                        <td class="data_value b2 data_jan" id="b2_jan">0</td>
                        <td class="data_value b2 data_feb" id="b2_feb">0</td>
                        <td class="data_value b2 data_mac" id="b2_mac">0</td>
                        <td class="data_value b2 data_apr" id="b2_apr">0</td>
                        <td class="data_value b2 data_may" id="b2_may">0</td>
                        <td class="data_value b2 data_jun" id="b2_jun">0</td>
                        <td class="data_value b2 data_jul" id="b2_jul">0</td>
                        <td class="data_value b2 data_aug" id="b2_aug">0</td>
                        <td class="data_value b2 data_sep" id="b2_sep">0</td>
                        <td class="data_value b2 data_oct" id="b2_oct">0</td>
                        <td class="data_value b2 data_nov" id="b2_nov">0</td>
                        <td class="data_value b2 data_dec" id="b2_dec">0</td>
                        <td class="data_value font-weight-bold" id="b2_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Body Evacuation</td>
                        <td class="data_value b3 data_jan" id="b3_jan">0</td>
                        <td class="data_value b3 data_feb" id="b3_feb">0</td>
                        <td class="data_value b3 data_mac" id="b3_mac">0</td>
                        <td class="data_value b3 data_apr" id="b3_apr">0</td>
                        <td class="data_value b3 data_may" id="b3_may">0</td>
                        <td class="data_value b3 data_jun" id="b3_jun">0</td>
                        <td class="data_value b3 data_jul" id="b3_jul">0</td>
                        <td class="data_value b3 data_aug" id="b3_aug">0</td>
                        <td class="data_value b3 data_sep" id="b3_sep">0</td>
                        <td class="data_value b3 data_oct" id="b3_oct">0</td>
                        <td class="data_value b3 data_nov" id="b3_nov">0</td>
                        <td class="data_value b3 data_dec" id="b3_dec">0</td>
                        <td class="data_value font-weight-bold" id="b3_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Aerial Evacuation</td>
                        <td class="data_value b4 data_jan" id="b4_jan">0</td>
                        <td class="data_value b4 data_feb" id="b4_feb">0</td>
                        <td class="data_value b4 data_mac" id="b4_mac">0</td>
                        <td class="data_value b4 data_apr" id="b4_apr">0</td>
                        <td class="data_value b4 data_may" id="b4_may">0</td>
                        <td class="data_value b4 data_jun" id="b4_jun">0</td>
                        <td class="data_value b4 data_jul" id="b4_jul">0</td>
                        <td class="data_value b4 data_aug" id="b4_aug">0</td>
                        <td class="data_value b4 data_sep" id="b4_sep">0</td>
                        <td class="data_value b4 data_oct" id="b4_oct">0</td>
                        <td class="data_value b4 data_nov" id="b4_nov">0</td>
                        <td class="data_value b4 data_dec" id="b4_dec">0</td>
                        <td class="data_value font-weight-bold" id="b4_total">0</td>
                        </tr>
                        <tr>
                        <td rowspan="2" class="border-right">Khidmat Khas</td>
                        <td class="border-right">Penerbangan Ihsan</td>
                        <td class="data_value c1 data_jan" id="c1_jan">0</td>
                        <td class="data_value c1 data_feb" id="c1_feb">0</td>
                        <td class="data_value c1 data_mac" id="c1_mac">0</td>
                        <td class="data_value c1 data_apr" id="c1_apr">0</td>
                        <td class="data_value c1 data_may" id="c1_may">0</td>
                        <td class="data_value c1 data_jun" id="c1_jun">0</td>
                        <td class="data_value c1 data_jul" id="c1_jul">0</td>
                        <td class="data_value c1 data_aug" id="c1_aug">0</td>
                        <td class="data_value c1 data_sep" id="c1_sep">0</td>
                        <td class="data_value c1 data_oct" id="c1_oct">0</td>
                        <td class="data_value c1 data_nov" id="c1_nov">0</td>
                        <td class="data_value c1 data_dec" id="c1_dec">0</td>
                        <td class="data_value font-weight-bold" id="c1_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Tugas-tugas Khas</td>
                        <td class="data_value c2 data_jan" id="c2_jan">0</td>
                        <td class="data_value c2 data_feb" id="c2_feb">0</td>
                        <td class="data_value c2 data_mac" id="c2_mac">0</td>
                        <td class="data_value c2 data_apr" id="c2_apr">0</td>
                        <td class="data_value c2 data_may" id="c2_may">0</td>
                        <td class="data_value c2 data_jun" id="c2_jun">0</td>
                        <td class="data_value c2 data_jul" id="c2_jul">0</td>
                        <td class="data_value c2 data_aug" id="c2_aug">0</td>
                        <td class="data_value c2 data_sep" id="c2_sep">0</td>
                        <td class="data_value c2 data_oct" id="c2_oct">0</td>
                        <td class="data_value c2 data_nov" id="c2_nov">0</td>
                        <td class="data_value c2 data_dec" id="c2_dec">0</td>
                        <td class="data_value font-weight-bold" id="c2_total">0</td>
                        </tr>
                        <tr>
                        <td rowspan="4" class="border-right">Latihan Bersama</td>
                        <td class="border-right">Payung Terjun</td>
                        <td class="data_value d1 data_jan" id="d1_jan">0</td>
                        <td class="data_value d1 data_feb" id="d1_feb">0</td>
                        <td class="data_value d1 data_mac" id="d1_mac">0</td>
                        <td class="data_value d1 data_apr" id="d1_apr">0</td>
                        <td class="data_value d1 data_may" id="d1_may">0</td>
                        <td class="data_value d1 data_jun" id="d1_jun">0</td>
                        <td class="data_value d1 data_jul" id="d1_jul">0</td>
                        <td class="data_value d1 data_aug" id="d1_aug">0</td>
                        <td class="data_value d1 data_sep" id="d1_sep">0</td>
                        <td class="data_value d1 data_oct" id="d1_oct">0</td>
                        <td class="data_value d1 data_nov" id="d1_nov">0</td>
                        <td class="data_value d1 data_dec" id="d1_dec">0</td>
                        <td class="data_value font-weight-bold" id="d1_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Demonstrasi/Pameran Statik</td>
                        <td class="data_value d2 data_jan" id="d2_jan">0</td>
                        <td class="data_value d2 data_feb" id="d2_feb">0</td>
                        <td class="data_value d2 data_mac" id="d2_mac">0</td>
                        <td class="data_value d2 data_apr" id="d2_apr">0</td>
                        <td class="data_value d2 data_may" id="d2_may">0</td>
                        <td class="data_value d2 data_jun" id="d2_jun">0</td>
                        <td class="data_value d2 data_jul" id="d2_jul">0</td>
                        <td class="data_value d2 data_aug" id="d2_aug">0</td>
                        <td class="data_value d2 data_sep" id="d2_sep">0</td>
                        <td class="data_value d2 data_oct" id="d2_oct">0</td>
                        <td class="data_value d2 data_nov" id="d2_nov">0</td>
                        <td class="data_value d2 data_dec" id="d2_dec">0</td>
                        <td class="data_value font-weight-bold" id="d2_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Lintas Hormat (Flypast)</td>
                        <td class="data_value d3 data_jan" id="d3_jan">0</td>
                        <td class="data_value d3 data_feb" id="d3_feb">0</td>
                        <td class="data_value d3 data_mac" id="d3_mac">0</td>
                        <td class="data_value d3 data_apr" id="d3_apr">0</td>
                        <td class="data_value d3 data_may" id="d3_may">0</td>
                        <td class="data_value d3 data_jun" id="d3_jun">0</td>
                        <td class="data_value d3 data_jul" id="d3_jul">0</td>
                        <td class="data_value d3 data_aug" id="d3_aug">0</td>
                        <td class="data_value d3 data_sep" id="d3_sep">0</td>
                        <td class="data_value d3 data_oct" id="d3_oct">0</td>
                        <td class="data_value d3 data_nov" id="d3_nov">0</td>
                        <td class="data_value d3 data_dec" id="d3_dec">0</td>
                        <td class="data_value font-weight-bold" id="d3_total">0</td>
                        </tr>
                        <tr>
                        <td class="border-right">Latihan Bomba</td>
                        <td class="data_value d4 data_jan" id="d4_jan">0</td>
                        <td class="data_value d4 data_feb" id="d4_feb">0</td>
                        <td class="data_value d4 data_mac" id="d4_mac">0</td>
                        <td class="data_value d4 data_apr" id="d4_apr">0</td>
                        <td class="data_value d4 data_may" id="d4_may">0</td>
                        <td class="data_value d4 data_jun" id="d4_jun">0</td>
                        <td class="data_value d4 data_jul" id="d4_jul">0</td>
                        <td class="data_value d4 data_aug" id="d4_aug">0</td>
                        <td class="data_value d4 data_sep" id="d4_sep">0</td>
                        <td class="data_value d4 data_oct" id="d4_oct">0</td>
                        <td class="data_value d4 data_nov" id="d4_nov">0</td>
                        <td class="data_value d4 data_dec" id="d4_dec">0</td>
                        <td class="data_value font-weight-bold" id="d4_total">0</td>
                        </tr>
                        <tr>
                        <td colspan="2" class="border-right font-weight-bold">Jumlah Besar</td>
                        <td class="data_value ttl font-weight-bold" id="jan_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="feb_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="mac_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="apr_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="may_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="jun_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="jul_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="aug_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="sep_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="oct_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="nov_total">0</td>
                        <td class="data_value ttl font-weight-bold" id="dec_total">0</td>
                        <td class="data_value font-weight-bold" id="total">0</td>
                        </tr>
                    </tbody>
                    </table>
                </div>
                </div>
                <div class="card-footer">
{{--                 <div class="row">
                    <div class="col-md-12">
                    <button type="button" class="btn btn-default" id="cetak_bulanan">Cetak</button>
                    </div>
                </div> --}}
                </div>
            </div>
            </div>
        </div>
        <div class="row" id="laporan_tahunan">
            <div class="col-8">
                <div class="card">
                    <div class="card-body">
                        <div class="campaign2 ct-charts m-t-40" id="user-growth" style="height:350px;"> </div>
                        <div class="" style="text-align: center;">
                            <ul class="list-inline" id="listing_year">
                                
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <div id="tahunan_chart" style="min-width: 310px; height: 385px; max-width: 600px; margin: 0 auto"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                    <h3>STATISTIK OPERASI KESELURUHAN TAHUN <span id="year_start"></span> - <span id="year_end"></span></h3>
                    <div class="table-responsive">
                        <table class="table table-striped" id="table_tahunan">
                        <thead class=" text-primary">
                            <tr class="header_data year_data">
                                
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="jan_data year_data">
                                
                            </tr>
                            <tr class="feb_data year_data">
                                
                            </tr>
                            <tr class="mac_data year_data">
                                
                            </tr>
                            <tr class="apr_data year_data">
                                
                            </tr>
                            <tr class="may_data year_data">
                                
                            </tr>
                            <tr class="jun_data year_data">
                                
                            </tr>
                            <tr class="jul_data year_data">
                                
                            </tr>
                            <tr class="aug_data year_data">
                                
                            </tr>
                            <tr class="sep_data year_data">
                                
                            </tr>
                            <tr class="oct_data year_data">
                                
                            </tr>
                            <tr class="nov_data year_data">
                                
                            </tr>
                            <tr class="dec_data year_data">
                            
                            </tr>
                            <tr class="font-weight-bold total_data year_data">
                            
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    </div>
                    <div class="card-footer">
                    {{-- <div class="row">
                        <div class="col-md-12">
                        <button type="button" class="btn btn-default" id="cetak_tahunan">Cetak</button>
                        </div>
                    </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
{{ Html::script('material-pro/plugins/moment/moment.js') }}
{{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
{{ Html::script('material-pro/plugins/chartist-js/dist/chartist.min.js') }}
{{ Html::script('material-pro/plugins/chartist-plugin-tooltip/dist/chartist-plugin-tooltip.min.js') }}
{{ Html::script('material-pro/plugins/d3/d3.min.js') }}
{{ Html::script('material-pro/plugins/c3/c3.min.js') }}
{{ Html::script('material-pro/js/animate-chartist.js') }}
<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script>

    let route = {
                sortie: "{{ route('ajax.laporan.sortie') }}",
            };
    $('#laporan_bulanan').hide();
    $('#laporan_tahunan').hide();

    $('#bulanan').show();
    $('#tahunan').hide();

    $( "#jenis_laporan" ).change(function() {
        if($(this).val() == 1) {
            $('#bulanan').show();
            $('#tahunan').hide();
        } else {
            $('#bulanan').hide();
            $('#tahunan').show();
        }
    });

    $('#jana_laporan').click(function() {
        type = $('#jenis_laporan').val();
        tahun = $('#tahun_bulanan').val();
        bulan_mula = $('#bulan_mula').val();
        bulan_akhir = $('#bulan_akhir').val();
        tahun_mula = $('#tahun_mula').val();
        tahun_akhir = $('#tahun_akhir').val();

        $('#laporan_bulanan').hide();
        $('#laporan_tahunan').hide();

        $('.tahun_sortie').text(tahun);
        $('.bulan_mula').text($('#bulan_mula option:selected').text());
        $('.bulan_akhir').text($('#bulan_akhir option:selected').text());

        if(type == 1)
        {
            bulanan();
        } else {
            tahunan();
        }
    });

    function tahunan() {
        axios.post(route.sortie, {
            type: type,
            tahun: tahun,
            bulan_mula: bulan_mula,
            bulan_akhir: bulan_akhir,
            tahun_mula: tahun_mula,
            tahun_akhir: tahun_akhir
        })
        .then(function(response) {
            $('#laporan_tahunan').show();
            $('.year_data').html('');
            $('#listing_year').html('');
            $('#year_start').text(tahun_mula);
            $('#year_end').text(tahun_akhir);
            let data = [];
            data['header'] = '<th class="border-right" width="20%">Penugasan</th>';
            data['total'] = '<td class="border-right">Jumlah</td>';
            data['jan'] = '<td class="border-right">Januari</td>';
            data['feb'] = '<td class="border-right">Februari</td>';
            data['mac'] = '<td class="border-right">Mac</td>';
            data['apr'] = '<td class="border-right">April</td>';
            data['may'] = '<td class="border-right">Mei</td>';
            data['jun'] = '<td class="border-right">Jun</td>';
            data['jul'] = '<td class="border-right">Julai</td>';
            data['aug'] = '<td class="border-right">Ogos</td>';
            data['sep'] = '<td class="border-right">September</td>';
            data['oct'] = '<td class="border-right">Oktober</td>';
            data['nov'] = '<td class="border-right">November</td>';
            data['dec'] = '<td class="border-right">Disember</td>';

            color = ['#d70206', '#f05b4f', '#f4c63d', '#d17905'];
            legend = '<li>';
            var chart = [];
            var pie = []

            $.each(response.data, function( index, value ) {
                legend = legend + '<span style="color: ' + color[index] + '"><i style="color: ' + color[index] + '" class="fa fa-circle font-10 m-r-10 " ></i><span id="grand_total"></span> '+ value.year +'</span>&nbsp;&nbsp;&nbsp;&nbsp;';

                data['header'] = data['header'] + '<th>' + value.year + '</th>';
                total = 0;
                var temp = [];
                $.each(value.data, function( index2, value ) 
                {
                    data[index2] = data[index2] + '<td>' + value + '</td>';
                    total = total + value;
                    temp.push(value);
                });

                pie[index] = {
                    name: value.year,
                    y: total
                };
                chart[index] = temp;
                data['total'] = data['total'] + '<td>' + total + '</td>';
            });

            legend = legend + '</li>';

            $('.header_data').append(data['header']);
            $('.jan_data').append(data['jan']);
            $('.feb_data').append(data['feb']);
            $('.mac_data').append(data['mac']);
            $('.apr_data').append(data['apr']);
            $('.may_data').append(data['may']);
            $('.jun_data').append(data['jun']);
            $('.jul_data').append(data['jul']);
            $('.aug_data').append(data['aug']);
            $('.sep_data').append(data['sep']);
            $('.oct_data').append(data['oct']);
            $('.nov_data').append(data['nov']);
            $('.dec_data').append(data['dec']);
            $('.total_data').append(data['total']);

            $('#listing_year').append(legend);
            month = ['jan', 'feb', 'mac', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

            tahunan_line(chart, month);
            tahunan_chart(pie);

        })
        .catch(function (error) {
            console.log(error);
        });
    }

    function bulanan() {
        axios.post(route.sortie, {
            type: type,
            tahun: tahun,
            bulan_mula: bulan_mula,
            bulan_akhir: bulan_akhir,
            tahun_mula: tahun_mula,
            tahun_akhir: tahun_akhir
        })
        .then(function(response) {
            $('#laporan_bulanan').show();
            line = [];
            $.each(response.data, function( index, value ) {
                $.each(value.month, function( index2, value2 ) {
                    element = '#'+value['name_small']+'_'+index2;
                    $(element).text(value2);
                });
                sum = 0;
                $('.'+value['name_small']).each(function(){
                    sum += parseFloat(this.innerHTML);
                });
                $('#'+value['name_small']+'_total').text(sum)
            });

            console.log(line);

            $.each(response.data[0].month, function( index, value ) {
                console.log(index);
                sum = 0;
                $('.data_'+index).each(function(){
                    sum += parseFloat(this.innerHTML);
                });
                $('#'+index+'_total').text(sum);
            });

            sum = 0;
            $('.ttl').each(function(){
                sum += parseFloat(this.innerHTML);
            });
            $('#total').text(sum);

            kebombaan = parseFloat($('#a1_total').text()) + parseFloat($('#a2_total').text()) + parseFloat($('#a3_total').text()) +parseFloat($('#a4_total').text());
            penyelamat = parseFloat($('#b1_total').text()) + parseFloat($('#b2_total').text()) + parseFloat($('#b3_total').text()) +parseFloat($('#b4_total').text());
            khas = parseFloat($('#c1_total').text()) + parseFloat($('#c2_total').text());
            latihan = parseFloat($('#d1_total').text()) + parseFloat($('#d2_total').text()) + parseFloat($('#d3_total').text()) +parseFloat($('#d4_total').text());

            chart = [];
            chart[0] = {
                name: 'Kebombaan',
                y: kebombaan
            };
            chart[1] = {
                name: 'Penyelamatan',
                y: penyelamat
            };
            chart[2] = {
                name: 'Khidmat Khas',
                y: khas
            };
            chart[3] = {
                name: 'Latihan Bersama',
                y: latihan
            };

            bulanan_chart(chart);

            a = ['a1', 'a2', 'a3', 'a4'];
            b = ['b1', 'b2', 'b3', 'b4'];
            c = ['c1', 'c2'];
            d = ['d1', 'd2', 'd3', 'd4'];
            month = ['jan', 'feb', 'mac', 'apr', 'may', 'jun', 'jul', 'aug', 'sep', 'oct', 'nov', 'dec'];

            var kebombaan = [];
            $.each(month, function( index, value ) {
                temp = 0
                $.each(a, function( index2, value2 ) {
                    temp = temp + parseFloat($('#'+value2+'_'+value).text())
                });
                kebombaan.push(temp);
            });

            var penyelamatan = [];
            $.each(month, function( index, value ) {
                temp = 0
                $.each(b, function( index2, value2 ) {
                    temp = temp + parseFloat($('#'+value2+'_'+value).text())
                });
                penyelamatan.push(temp);
            });

            var khas = [];
            $.each(month, function( index, value ) {
                temp = 0
                $.each(c, function( index2, value2 ) {
                    temp = temp + parseFloat($('#'+value2+'_'+value).text())
                });
                khas.push(temp);
            });

            var latihan = [];
            $.each(month, function( index, value ) {
                temp = 0
                $.each(d, function( index2, value2 ) {
                    temp = temp + parseFloat($('#'+value2+'_'+value).text())
                });
                latihan.push(temp);
            });

            bulanan_line(kebombaan, penyelamatan, khas, latihan, month) 
        })
        .catch(function (error) {
            console.log(error);
        });
    }

    $("#reset").click(function() { 
        reset();
        $('#laporan_bulanan').hide();
        $('#laporan_tahunan').hide();
    });

    $("#cetak_tahunan").click(function() { 
        var divElements = document.getElementById('table_tahunan').innerHTML;
        //Get the HTML of whole page
        var oldPage = document.body.innerHTML;
        //Reset the page's HTML with div's HTML only
        document.body.innerHTML = 
          "<html><head><title></title></head><body>" + 
          divElements + "</body>";
        //Print Page
        window.print();
        //Restore orignal HTML
        document.body.innerHTML = oldPage;
    });

    function reset(){
        $('.data_value').text(0);
    }

    function tahunan_chart(data){
        Highcharts.chart('tahunan_chart', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'Operasi Keseluruhan'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %<br>total: {point.y}'
                    }
                }
            },
            series: [{
                name: 'Peratus',
                colorByPoint: true,
                data: data
            }]
        });
    }

    function bulanan_chart(data){
        console.log(data);
        Highcharts.chart('bulanan_chart', {
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: null,
                plotShadow: false,
                type: 'pie'
            },
            title: {
                text: 'Jenis Tugasan'
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    allowPointSelect: true,
                    cursor: 'pointer',
                    dataLabels: {
                        enabled: true,
                        format: '<b>{point.name}</b>: {point.percentage:.1f} %<br>total: {point.y}'
                    }
                }
            },
            series: [{
                name: 'Peratus',
                colorByPoint: true,
                data: data
            }]
        });
    }

    function bulanan_line(kebombaan, penyelamatan, khas, latihan, month) {
        let series = [
            kebombaan,
            penyelamatan,
            khas,
            latihan
        ];

        runCounterNumber('.counter-number-later');
        let chart = new Chartist.Line('.campaign', {
            labels: month
            , series: series
        }, {
            low: 0,
            showArea: true,
            fullWidth: true,
            plugins: [
                Chartist.plugins.tooltip(),
            ],
            axisY: {
                onlyInteger: true
            },
        });
        chart.on('draw', function (ctx) {
            if (ctx.type === 'area') {
                ctx.element.attr({
                    x1: ctx.x1 + 0.001
                });
            }
        });
        chart.on('created', function (ctx) {
            let defs = ctx.svg.elem('defs');
            defs.elem('linearGradient', {
                id: 'gradient',
                x1: 0,
                y1: 1,
                x2: 0,
                y2: 0
            }).elem('stop', {
                offset: 0,
                'stop-color': 'rgba(255, 255, 255, 1)'
            }).parent().elem('stop', {
                offset: 1,
                'stop-color': 'rgba(38, 198, 218, 1)'
            });
        });

        runAnimation([chart]);
    }

    function tahunan_line(data, month) {
        let series = data

        console.log(series);

        runCounterNumber('.counter-number-later');
        let chart = new Chartist.Line('.campaign2', {
            labels: month
            , series: series
        }, {
            low: 0,
            showArea: true,
            fullWidth: true,
            plugins: [
                Chartist.plugins.tooltip(),
            ],
            axisY: {
                onlyInteger: true
            },
        });
        chart.on('draw', function (ctx) {
            if (ctx.type === 'area') {
                ctx.element.attr({
                    x1: ctx.x1 + 0.001
                });
            }
        });
        chart.on('created', function (ctx) {
            let defs = ctx.svg.elem('defs');
            defs.elem('linearGradient', {
                id: 'gradient',
                x1: 0,
                y1: 1,
                x2: 0,
                y2: 0
            }).elem('stop', {
                offset: 0,
                'stop-color': 'rgba(255, 255, 255, 1)'
            }).parent().elem('stop', {
                offset: 1,
                'stop-color': 'rgba(38, 198, 218, 1)'
            });
        });

        runAnimation([chart]);
    }
</script>
@endsection