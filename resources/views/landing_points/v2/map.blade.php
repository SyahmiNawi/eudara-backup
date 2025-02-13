@extends('layouts.v2.content_landing')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.3/dist/leaflet.css"
    integrity="sha256-kLaT2GOSpHechhsozzB+flnD+zUyjE2LlfWPgU04xyI=" crossorigin="" />

@section('styles')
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
            .sidenav {
                padding-top: 15px;
            }

            .sidenav a {
                font-size: 18px;
            }
        }
    </style>
@endsection

@section('page')
    @include('layouts.v2.aircraft')
    @include('layouts.v2.page_header', [
        'title' => 'Aircraft Map',
        'breadcrumbs' => [
            [
                'name' => 'Map',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row">
        <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 col-sm-12">
            <div class="card custom-card">
                <div class="card-header">
                    <div class="card-title">Map</div>
                </div>
                <div class="card-body set-relative">
                    <div id="mySidenav" class="sidenav">
                        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
                        <div id="information" style="display:none" class="tw-p-4">
                            <div class="d-block tw-mb-2 mr-3 text-center" id="img">

                            </div>
                            <div class="d-block tw-mb-2 ">
                                <label class="title d-block m-0 font-bold tw-text-black">Nama Landing Point</label>
                                <span class="tw-text-black" id="nama"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Daerah & Negeri</label>
                                <span class="tw-text-black" id="negeri"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Latitud & Longitud</label>
                                <span class="tw-text-black" id="latlong"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Ketinggian</label>
                                <span class="tw-text-black" id="height"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Saiz</label>
                                <span class="tw-text-black" id="size"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Condition</label>
                                <span class="tw-text-black" id="condition"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Category</label>
                                <span class="tw-text-black" id="category"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Surface Type</label>
                                <span class="tw-text-black" id="type"></span>
                            </div>
                            <div class="d-block tw-mb-2">
                                <label class="title d-block m-0 font-bold tw-text-black">Catatan</label>
                                <span class="tw-text-black" id="catatan"></span>
                            </div>
                        </div>
                    </div>
                    <div id="map" style="height: 500px"></div>
                </div>
            </div>

        </div>
    </div>
@endsection

@section('scripts')
    {{ Html::script('material-pro/plugins/jsgrid/jsgrid.min.js') }}
    {{ Html::script('material-pro/js/jsgrid-custom.js') }}
    {{ Html::script('js/report.js') }}
    {{ Html::script('material-pro/plugins/moment/moment.js') }}
    {{ Html::script('material-pro/plugins/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js') }}
    <script src="https://unpkg.com/leaflet@1.9.3/dist/leaflet.js"
        integrity="sha256-WBkoXOwTeyKclOHuWtc+i2uENFpDZ9YPdf5Hf+D7ewM=" crossorigin=""></script>
    <script>
        let route = {
            gmap: "{{ route('landing.gmap') }}",
            show: "{{ route('landing.show', ':id') }}",
        };

        var img = "{{ asset('img/pin.png') }}"

        $().ready(function() {



            var map = L.map('map', {
                zoomControl: false
            }).setView([3.9457, 108.1429], 6);

            L.control.zoom({
                position: 'topright'
            }).addTo(map);

            L.tileLayer('https://{s}.tile.openstreetmap.fr/hot/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors, Tiles style by <a href="https://www.hotosm.org/" target="_blank">Humanitarian OpenStreetMap Team</a> hosted by <a href="https://openstreetmap.fr/" target="_blank">OpenStreetMap France</a>'
            }).addTo(map);

            var greenIcon = new L.Icon({
                iconUrl: img,
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [50, 42],
                iconAnchor: [20, 41],
                popupAnchor: [1, -34],
                shadowSize: [41, 41],
                shadowAnchor: [4, 48],
            });

            var redIcon = new L.Icon({
                iconUrl: img,
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [50, 42],
                iconAnchor: [20, 42],
                popupAnchor: [1, -34],
                shadowSize: [41, 41],
                shadowAnchor: [4, 48],
            });

            var yellowIcon = new L.Icon({
                iconUrl: img,
                shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
                iconSize: [50, 42],
                iconAnchor: [20, 42],
                popupAnchor: [1, -34],
                shadowSize: [41, 41],
                shadowAnchor: [4, 48],
            });

            const queryString = window.location.search;
            const urlParams = new URLSearchParams(queryString);
            const id = urlParams.get("id");

            axios.get(route.gmap)
                .then(function(response) {
                    for (i = 0; i < response.data.length; i++) {
                        let icon = greenIcon
                        if (response.data[i]['condition'] == 0) icon = greenIcon
                        if (response.data[i]['condition'] == 1) icon = yellowIcon
                        if (response.data[i]['condition'] == 2) icon = redIcon

                        let location = route.show.replace(':id', response.data[i]['id']);
                        const landing_id = response.data[i]['id']

                        let content =
                            '<div class="text-center"><span class="font-weight-bold d-block mt-3" style="font-size: 18px;">' +
                            response.data[i]['nama_lp'] + '</span> \
                                    <a href="' + location +
                            '" target="_blank" class="btn btn-primary">Show Landing Point</a></div>'

                        if (response.data[i]['latitud'] !== null || response.data[i]['longitud'] !== null) {
                            var marker = L
                                .marker([response.data[i]['latitud'], response.data[i]['longitud']], {
                                    icon: icon
                                })
                                .addTo(map)
                                .on('click', function(e) {
                                    sideBar(landing_id)
                                });

                            if (id == response.data[i]['id']) {
                                sideBar(id)
                                marker.bindPopup(content).openPopup();
                                map.setView([response.data[i]['latitud'], response.data[i]['longitud']], 15)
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
                if (data.url_path) {
                    path = location + data.url_path
                }

                let ketinggian_type = data.ketinggian_type === 0 ? ' Feet' : ' Meter';
                let saiz_type = data.saiz_type === 0 ? ' Square Feet' : ' Square Meter';

                let lat = data.cardinal_lat + ' ' + data.degree_lat + '° ' + data.minute_lat + `'` + data
                    .second_lat + '"';
                let long = data.cardinal_long + ' ' + data.degree_long + '° ' + data.minute_long + `'` + data
                    .second_long + '"';


                $('#img').html('<img src="' + path + '" style="max-height: 150px; max-width: 200px"/>')
                $('#nama').text(data.nama_lp)
                $('#negeri').text((data?.daerahs?.daerah ? data?.daerahs?.daerah + ' & ' : '') + data.negeri.negeri)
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
