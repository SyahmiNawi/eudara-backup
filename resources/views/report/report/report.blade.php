@extends('report.layout.main')

@section('content')
@if(isset($result[0]))
    <div style="width: 100%; text-align: center">
        <span style="font-size: 18px">{{ $filename }}</span><br>
        <small>Generated on {{ \Carbon\Carbon::now()->format('jS \\of F Y h:i:s A') }}</small>
    </div><br>
   <table >
       <thead>
            <tr>
                @foreach($result[0] as $key=>$item)
                <th>{{ $key}}</th>
                @endforeach
            </tr>
       </thead>
       <tbody>
            @foreach($result as $item)
            <tr>
                @foreach($result[0] as $k=>$i)
                    <td>{{ $item[$k] }}</td>
                @endforeach
            </tr>
            @endforeach
       </tbody>
   </table>
 @endif
@endsection
