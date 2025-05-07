@extends('layouts.v2.content_main')

@section('styles')
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid.min.css') }}
    {{ Html::style('material-pro/plugins/jsgrid/jsgrid-theme2.min.css') }}
    {{ Html::style('material-pro/plugins/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css') }}
    <style type="text/css">
    </style>
@endsection

@section('page')
    @include('layouts.v2.page_header', [
        'title' => 'User Profile',
        'breadcrumbs' => [
            [
                'name' => 'Profile',
                'url' => '#',
                'active' => true,
            ],
        ],
    ])
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header card-header-primary">
                    <h4 class="card-title mt-0">Profil Pengguna</h4>
                </div>
                <div class="card-body">
                    <div class="tw-flex tw-justify-center tw-mb-5">
                        <form action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data" class="tw-flex tw-flex-col tw-items-center tw-gap-4">
                            @csrf
                        <div
                            class="tw-relative tw-w-32 tw-h-32 tw-rounded-full tw-overflow-hidden tw-border tw-border-gray-300">
                            <img id="profilePreview" src="{{ '/storage' . auth()->user()->profile_path ?? asset('default-avatar.png') }}"
                               class="tw-w-full tw-h-full tw-object-cover">
                            <label for="profileImage"
                                class="tw-absolute tw-bottom-0 tw-left-0 tw-right-0 tw-bg-black/50 tw-text-white tw-text-sm tw-text-center tw-py-1 tw-cursor-pointer">
                                Change
                            </label>
                        </div>
                        <input id="profileImage" type="file" name="profile_image" class="tw-hidden" accept="image/*"
                            onchange="previewImage(event)">
                         <button class="btn btn-primary tw-w-40">Simpan</button>
                        </form>
                    </div>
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
                            <button class="btn btn-primary tw-w-40">Tukar Kata Laluan</button>
                        </a>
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
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function () {
                document.getElementById('profilePreview').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
@endsection
