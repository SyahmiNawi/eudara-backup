@extends('layouts.app_new')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
@section('styles')
@endsection

@section('content')
    <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header card-header-primary">
                            <h4 class="card-title mt-0"> Statistik Penugasan</h4>
                            <p class="card-category"> -</p>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3 text-right"><h6>TARIKH PENUGASAN</h6></div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="start_date" placeholder="Tarikh mula">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control" id="end_date" placeholder="Tarikh akhir">
                                    </div>
                            </div>
                            <div class="clearfix">&nbsp;</div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <button type="button" class="btn btn-info" id="jana">Jana</button>
                                    <button type="button" class="btn btn-default" id="reset">Semula</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                <div class="card">
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="table">
                        <thead class=" text-primary">
                            <tr>
                            <th colspan="2">Penugasan</th>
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
                            <td rowspan="4">Kebombaan</td>
                            <td>Pemadaman Kebakaran Hutan</td>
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
                            <td class="data_value" id="a1_total">0</td>
                            </tr>
                            <tr>
                            <td>Pemadaman Kebakaran Bangunan</td>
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
                            <td class="data_value a2 data_nov" id="a2_dec">0</td>
                            <td class="data_value" id="a2_total">0</td>
                            </tr>
                            <tr>
                            <td>Pemadaman Kebakaran Vessel/Kapal</td>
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
                            <td class="data_value a3 data_nov" id="a3_dec">0</td>
                            <td class="data_value" id="a3_total">0</td>
                            </tr>
                            <tr>
                            <td>Pemadaman Kebakaran Pelantar</td>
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
                            <td class="data_value a4 data_nov" id="a4_dec">0</td>
                            <td class="data_value " id="a4_total">0</td>
                            </tr>
                            <tr>
                            <td rowspan="4">Penyelamatan</td>
                            <td>Mencari dan Menyelamat</td>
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
                            <td class="data_value b1 data_nov" id="b1_dec">0</td>
                            <td class="data_value" id="b1_total">0</td>
                            </tr>
                            <tr>
                            <td>Medical Evacuation</td>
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
                            <td class="data_value b2 data_nov" id="b2_dec">0</td>
                            <td class="data_value" id="b2_total">0</td>
                            </tr>
                            <tr>
                            <td>Body Evacuation</td>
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
                            <td class="data_value b3 data_nov" id="b3_dec">0</td>
                            <td class="data_value" id="b3_total">0</td>
                            </tr>
                            <tr>
                            <td>Aerial Evacuation</td>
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
                            <td class="data_value b4 data_nov" id="b4_dec">0</td>
                            <td class="data_value" id="b4_total">0</td>
                            </tr>
                            <tr>
                            <td rowspan="2">Khidmat Khas</td>
                            <td>Penerbangan Ihsan</td>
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
                            <td class="data_value c1 data_nov" id="c1_dec">0</td>
                            <td class="data_value" id="c1_total">0</td>
                            </tr>
                            <tr>
                            <td>Tugas-tugas Khas</td>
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
                            <td class="data_value c2 data_nov" id="c2_dec">0</td>
                            <td class="data_value" id="c2_total">0</td>
                            </tr>
                            <tr>
                            <td rowspan="4">Latihan Bersama</td>
                            <td>Payung Terjun</td>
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
                            <td class="data_value d1 data_nov" id="d1_dec">0</td>
                            <td class="data_value" id="d1_total">0</td>
                            </tr>
                            <tr>
                            <td>Demonstrasi/Pameran Statik</td>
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
                            <td class="data_value d2 data_nov" id="d2_dec">0</td>
                            <td class="data_value" id="d2_total">0</td>
                            </tr>
                            <tr>
                            <td>Lintas Hormat (Flypast)</td>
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
                            <td class="data_value d3 data_nov" id="d3_dec">0</td>
                            <td class="data_value" id="d3_total">0</td>
                            </tr>
                            <tr>
                            <td>Latihan Bomba</td>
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
                            <td class="data_value d4 data_nov" id="d4_dec">0</td>
                            <td class="data_value" id="d4_total">0</td>
                            </tr>
                            <tr>
                            <td colspan="2">Jumlah Besar</td>
                            <td class="data_value ttl" id="jan_total">0</td>
                            <td class="data_value ttl" id="feb_total">0</td>
                            <td class="data_value ttl" id="mac_total">0</td>
                            <td class="data_value ttl" id="apr_total">0</td>
                            <td class="data_value ttl" id="may_total">0</td>
                            <td class="data_value ttl" id="jun_total">0</td>
                            <td class="data_value ttl" id="jul_total">0</td>
                            <td class="data_value ttl" id="aug_total">0</td>
                            <td class="data_value ttl" id="sep_total">0</td>
                            <td class="data_value ttl" id="oct_total">0</td>
                            <td class="data_value ttl" id="nov_total">0</td>
                            <td class="data_value ttl" id="dec_total">0</td>
                            <td class="data_value" id="total">0</td>
                            </tr>
                        </tbody>
                        </table>
                    </div>
                    </div>
                    <div class="card-footer">
                    <div class="row">
                        <div class="col-md-12">
                        <button type="button" class="btn btn-default" id="cetak">Cetak</button>
                        </div>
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
<script>
    let route = {
                statistik: "{{ route('ajax.laporan.statistik') }}",
            };

     $("#jana").click(function() {
        reset();
        $start = $('#start_date').val();
        $end = $('#end_date').val();
        axios.get(route.statistik + '?start='+$start+'&end='+$end)
            .then(function(response) {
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

                $.each(response.data[0].month, function( index, value ) {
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
            });

    }); 

    $( document ).ready(function() {
        $('#start_date').bootstrapMaterialDatePicker({
            format: 'DD-MM-YYYY',
            time: false
        });

        $('#end_date').bootstrapMaterialDatePicker({
            format: 'DD-MM-YYYY',
            time: false
        });
    });

    $("#reset").click(function() { 
        $('#start_date').val('');
        $('#end_date').val('');
        reset();
    });

    $("#cetak").click(function() { 
        
    });

    function reset(){
        $('.data_value').text(0);
    }
</script>
@endsection