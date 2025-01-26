@extends('layouts.v2.app_public')
@section('content')
<div class="page">
    {{-- @include('layouts.v2.header') --}}
    {{-- @include('layouts.v2.sidebar', ['type' => 'admin']) --}}
    <div class="main-content app-content">
        <div class="container-fluid">
            @yield('page')
        </div>
    </div>
    @include('layouts.v2.footer')
</div>
@endsection
