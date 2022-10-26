@extends('layouts.app')
{{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
@section('styles')
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <h4 class="card-title mt-0">Profil Pengguna</h4>
                        <p class="card-category">-</p>
                    </div>
                    <div class="card-body">
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Nama</label><br>
                                {{ $user->nama ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>Nama Panggilan</label><br>
                                {{ $user->nama_panggilan ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>Email</label><br>
                                {{ $user->email ?? '-' }}
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Telefon</label><br>
                                {{ $user->no_phone ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>No. KP</label><br>
                                {{ $user->no_kp ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>No. Badan</label><br>
                                {{ $user->no_badan ?? '-' }}
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Gred</label><br>
                                {{ $user->greds->kod ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>Pangkalan</label><br>
                                {{ $user->pengkalans->nama ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>Negeri</label><br>
                                {{ $user->negeris->negeri ?? '-' }}
                            </div>
                        </div>
                        <br>
                        <div class="row">
                            <div class="col-md-4">
                                <label>Bangsa</label><br>
                                {{ $user->bangsa ?? '-' }}
                            </div>
                            <div class="col-md-4">
                                <label>Jantina</label><br>
                                {{ $user->jantina == 1 ? 'Lelaki' : 'Perempuan' }}
                            </div>
                            <div class="col-md-4">
                                <label>Peranan</label><br>
                                {{ $user->current_role ?? '-' }}
                            </div>
                        </div>
                        <br>
                        <div style="text-align: center;">
                            <a href="{{ route('profil.password') }}">
                                <button class="btn btn-primary">Tukar Kata Laluan</button>
                            </a>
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
    <script></script>
@endsection
