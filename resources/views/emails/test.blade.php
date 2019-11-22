@extends('emails.layout.main')

@section('content')
    <div class="main-content">
        <div id="content-header">
            <span>Test Email</span>
                <span class="label statuslabel label-success" style="float: right;">Testing</span>
        </div>
        <div id="content-body" class="table-responsive">

            <p>{!! $content !!}</p>
            <br>
            <br>
        </div>
    </div>
@endsection
