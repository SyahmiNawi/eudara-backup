@extends('layouts.app_landing')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
     integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI="
     crossorigin=""/>
    <style>
        .sidenav {
            height: 100%;
            width: 0;
            position: absolute;
            z-index: 999;
            top: 0;
            left: 0;
            background-color: #fff;
            overflow-x: hidden;
            transition: 0.5s;
            padding-top: 60px;
        }

        .sidenav a {
            padding: 8px 8px 8px 32px;
            text-decoration: none;
            font-size: 25px;
            color: #818181;
            display: block;
            transition: 0.3s;
        }

        .sidenav a:hover {
            color: black;
        }

        .sidenav .closebtn {
            position: absolute;
            top: 0;
            right: 25px;
            font-size: 36px;
            margin-left: 50px;
        }

        @media screen and (max-height: 450px) {
            .sidenav {padding-top: 15px;}
            .sidenav a {font-size: 18px;}
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header card-header-info">
                        <h4 class="card-title">Landing Points</h4>
                        <p class="card-category">Map</p>
                    </div>
                    <div class="card-body">
                        <div class="col-12 mt-2 w-100 set-relative" style="height: 750px;">
                            <div id="mySidenav" class="sidenav">
                                <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                                <div id="information" style="display:none" class="tw-p-3">
                                    <div class="d-block mb-2 mr-3 text-center" id="img">

                                    </div>
                                    <div class="d-block mb-2 " >
                                        <label class="title d-block m-0 font-bold">Nama Landing Point</label>
                                        <span id="nama">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Daerah & Negeri</label>
                                        <span id="negeri">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Latitud & Longitud</label>
                                        <span id="latlong">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Ketinggian</label>
                                        <span id="height">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Saiz</label>
                                        <span id="size">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Condition</label>
                                        <span id="condition">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Category</label>
                                        <span id="category">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Surface Type</label>
                                        <span id="type">adsadasd</span>
                                    </div>
                                    <div class="d-block mb-2">
                                        <label class="title d-block m-0 font-bold">Catatan</label>
                                        <span id="catatan">adsadasd</span>
                                    </div>
                                </div>
                            </div>
                            <div id="map" class="w-100 h-100"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    @include('report.report_modal')
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
     integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM="
     crossorigin=""></script>
    <script>
        let route = {
            gmap:  "{{ route('landing.gmap') }}",
            show: "{{ route('landing.show', ':id') }}",
        };

        $().ready(function() {



            var map = L.map('map', {zoomControl: false}).setView([3.9457, 108.1429], 6);

            L.control.zoom({
                position: 'topright'
            }).addTo(map);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
            }).addTo(map);

            var greenIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-green.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            var redIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-red.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            var yellowIcon = new L.Icon({
                iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [25, 41],
                iconAnchor: [12, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41]
            });

            const queryString = window.location.search;
            const urlParams = new URLSearchParams(queryString);
            const id = urlParams.get("id");

            axios.get(route.gmap)
                .then(function(response) {
                    for (i = 0; i < response.data.length; i++) {
                        let icon = greenIcon
                        if(response.data[i]['condition'] == 0) icon = greenIcon
                        if(response.data[i]['condition'] == 1) icon = yellowIcon
                        if(response.data[i]['condition'] == 2) icon = redIcon

                        let location = route.show.replace(':id', response.data[i]['id']);
                        const landing_id =  response.data[i]['id']

                        let content = '<div class="text-center"><span class="font-weight-bold d-block mt-3" style="font-size: 18px;">' + response.data[i]['nama_lp'] + '</span> \
                                <a href="' + location + '" target="_blank" class="btn btn-primary">Show Landing Point</a></div>'

                        if(response.data[i]['latitud'] !== null ||  response.data[i]['longitud'] !== null) {
                            var marker = L
                                .marker([response.data[i]['latitud'], response.data[i]['longitud']], {icon: icon})
                                .addTo(map)
                                .on('click', function(e) {
                                    sideBar(landing_id)
                            });

                            if(id == response.data[i]['id']) {
                                sideBar(id)
                                marker.bindPopup(content).openPopup();
                                map.setView([response.data[i]['latitud'], response.data[i]['longitud']],15)
                            } else {
                                marker.bindPopup(content);
                            }
                        }
                    }
                });




        });

        function openNav() {
            document.getElementById("mySidenav").style.width = "250px";
            setTimeout(function() {
                document.getElementById("information").style.display = "block";
            }, 350);
        }

        function closeNav() {
            document.getElementById("information").style.display = "none";
            document.getElementById("mySidenav").style.width = "0";

        }

        function sideBar(id) {
            axios.get(route.show.replace(':id', id)).then(function(response) {
                const data = response.data;
                const location = window.location.origin;
                let path = data.default_img
                if(data.url_path) {
                    path = location + data.url_path
                }

                let ketinggian_type = data.ketinggian_type === 0? ' Feet': ' Meter';
                let saiz_type = data.saiz_type === 0? ' Square Feet': ' Square Meter';

                let lat = data.cardinal_lat + ' ' + data.degree_lat + '° '+ data.minute_lat + `'` + data.second_lat + '"';
                let long = data.cardinal_long + ' ' + data.degree_long + '° '+ data.minute_long + `'` + data.second_long + '"';


                $('#img').html('<img src="' + path + '" style="max-height: 150px; max-width: 200px"/>')
                $('#nama').text(data.nama_lp)
                $('#negeri').text((data?.daerahs?.daerah ? data?.daerahs?.daerah  + ' & ' : '') + data.negeri.negeri)
                $('#latlong').text(lat + ' & ' + long)
                $('#height').text(data.ketinggian + ketinggian_type)
                $('#size').text(data.saiz + saiz_type)
                $('#condition').text(
                    data.condition === 0 ? 'Good Condition' :
                    data.condition === 1 ? 'Under Maintenance' :
                    'Bad Condition'
                )
                $('#category').text(
                    data.condition === 0 ? 'Extric' :
                    data.condition === 1 ? 'Open Field' :
                    data.condition === 2 ? 'Confine Area' :
                    'Hill Top'
                )
                $('#type').text(
                    data.condition === 0 ? 'Tanah keras' :
                    data.condition === 1 ? 'Tanah merah' :
                    data.condition === 2 ? 'Berbatu' :
                    'Rumput'
                )
                $('#catatan').text(data.catatan)
                openNav();

            });

        }



    </script>
@endsection
