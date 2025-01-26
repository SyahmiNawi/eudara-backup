@extends('layouts.v2.content_pesawat')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
        select.form-control:not([size]):not([multiple]) {
            height: 36px !important;
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', ['title' => 'Statistik Operasi (Sortie)', 'breadcrumbs' => [
                [
                    'name' => 'Jana Laporan',
                    'url' => '#',
                    'active' => true,
                ],
            ]])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header tw-w-full">
                    <div class="tw-flex tw-w-full tw-justify-between tw-items-center">
                        <div class="card-title">Laporan</div>
                        <div>
                            {{-- <button data-bs-toggle="modal"
                            data-bs-target="#reportModal" class="btn waves-effect waves-light btn-secondary tw-mr-2"><i class="fa fa-print"></i></button>
                            <a href="{{ route('aircraft_status.create') }}" class="btn btn-primary pull-right" id="add-new-user">
                            Tambah
                            Laporan Udara</a> --}}
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 offset-md-4  text-right" style="position: relative;top: 15px;"><h6>JENIS LAPORAN</h6></div>
                        <div class="col-md-2">
                            <select class="form-control select-control" id="jenis_laporan" name="jenis_laporan">
                                <option value="1">Bulanan</option>
                                <option value="2">Tahunan</option>
                            </select>
                        </div>
                    </div>
                    <br><br>
                    @php
                        $current = date("Y");
                        // $current = 2021;
                        $years = [];
                        for ($i=2019; $i <= $current ; $i++) {
                        array_push($years, $i);
                        }
                    @endphp
                    <div class="row" id="bulanan">
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Tahun</h6></div>
                        <div class="col-md-2">
                            <select class="form-control select-control" id="tahun_bulanan" name="tahun_bulanan">
                                @foreach ( $years as $element)
                                        <option value="{{$element}}">{{$element}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 text-right" style="position: relative;top: 15px;"><h6>Bulan Mula</h6></div>
                        <div class="col-md-2">
                            <select class="form-control select-control" id="bulan_mula" name="bulan_mula">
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
                            <select class="form-control select-control" id="bulan_akhir" name="bulan_akhir">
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
                            <button type="button" class="btn btn-primary tw-w-40" id="jana_laporan">Jana</button>
                            <button type="button" class="btn btn-default tw-w-40" id="reset">Semula</button>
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
                        <tbody class="data-body">
                        </tbody>
                        </table>
                    </div>
                    </div>
                    <div class="card-footer">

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
            $('.data-body').html('');
            html = ''
            $.each(response.data, function( i, v ) { //loop kategori
                $.each(v, function( index, value ) { //loop penugasan\
                    html = html + '<tr>';
                    if(index === 0)
                    {
                        html = html + '<td rowspan="' + v.length + '">'+ i +'</td>'
                    }
                    html = html + '<td>'+ value['nama_penugasan'] +'</td>'
                    total = 0;
                    $.each(value['month'], function( x, y ) { //loop bulan penugasan
                        html = html + '<td class="data_'+ x +'" id="'+ value['kod_small'] + '_' + x + '">' + y +'</td>'
                        total = total + y;
                    });

                    html = html + '<td id="'+ value['kod_small'] +'_total">' + total +'</td>'
                    html = html + '</tr>';

                });

            });

            html = html + '<tr class="border-right font-weight-bold"><td colspan="2">Jumlah Besar</td>';
            html = html + '<td class="data_value ttl" id="jan_total">0</td>';
            html = html + '<td class="data_value ttl" id="feb_total">0</td>';
            html = html + '<td class="data_value ttl" id="mac_total">0</td>';
            html = html + '<td class="data_value ttl" id="apr_total">0</td>';
            html = html + '<td class="data_value ttl" id="may_total">0</td>';
            html = html + '<td class="data_value ttl" id="jun_total">0</td>';
            html = html + '<td class="data_value ttl" id="jul_total">0</td>';
            html = html + '<td class="data_value ttl" id="aug_total">0</td>';
            html = html + '<td class="data_value ttl" id="sep_total">0</td>';
            html = html + '<td class="data_value ttl" id="oct_total">0</td>';
            html = html + '<td class="data_value ttl" id="nov_total">0</td>';
            html = html + '<td class="data_value ttl" id="dec_total">0</td>';
            html = html + '<td class="data_value" id="total">0</td></tr>';

            $('.data-body').append(html);

            $.each(response.data[Object.keys(response.data)[0]][0].month, function( index, value ) { //loop berapa banyak 12x
                sum = 0;
                $('.data_'+index).each(function(){     //data_jan
                    sum += parseFloat(this.innerHTML);
                });
                $('#'+index+'_total').text(sum); //#a1_total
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

            var a = [];
            var b = [];
            var c = [];
            var d = [];
            $.each(response.data['KEBOMBAAN'], function( i, v ) {
                a.push(v['kod_small']);
            });

            $.each(response.data['PENYELAMAT'], function( i, v ) {
                b.push(v['kod_small']);
            });

            $.each(response.data['KHIDMAT KHAS'], function( i, v ) {
                c.push(v['kod_small']);
            });

            $.each(response.data['LATIHAN BERSAMA'], function( i, v ) {
                d.push(v['kod_small']);
            });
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
        let chart = new Chartist.Bar('.campaign', {
            labels: month
            , series: series
        }, {
            seriesBarDistance: 10
        });

        runAnimation([chart]);
    }

    function tahunan_line(data, month) {
        let series = data
        runCounterNumber('.counter-number-later');
        let chart = new Chartist.Bar('.campaign2', {
            labels: month
            , series: series
        }, {
            seriesBarDistance: 10
        });
        chart.on('draw', function (ctx) {
            if (ctx.type === 'area') {
                ctx.element.attr({
                    x1: ctx.x1 + 0.001
                });
            }
        });

        runAnimation([chart]);
    }
</script>
@endsection
