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
                        <tbody class="data-body">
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
                            html = html + '<td class="data_'+ x +'">' + y +'</td>'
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
