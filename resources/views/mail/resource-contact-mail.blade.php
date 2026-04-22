{{-- 
<p>Resource type:{{$content->resource_type}}</p>
@if ($content->asn)
    <p>Asn:{{$content->asn}}</p>
    <h2>Non advertised ip list</h2>
    @foreach (json_decode($content->data) as $item)
        <p>{{$item}}</p>
    @endforeach
@elseif ($content->ipv4)
    <p>Ipv4:{{$content->ipv4}}</p>
    <p>prefix:{{$content->prefix}}</p>
    <h2>This ip isnt advertised</h2>
@else
    <p>Ipv6:{{$content->ipv6}}</p>
    <p>prefix:{{$content->prefix}}</p>
    <h2>This ip isnt advertised</h2>
@endif --}}
{{-- {{var_dump($content['type'])}} --}}
@extends('layouts.email')
@section('title', 'Users')
@section('content')
    <ul>
        @if ($content["type"]=="Asn")
            <p>Asn:{{$content["type"]}}</p>
            <h2>Non advertised ip list</h2>
            @foreach (json_decode($content["data"]) as $item)
                <p>{{$item}}</p>
            @endforeach
        @elseif ($content["type"]=="Ipv4")
            <p>Ipv4:{{$content["type"]}}</p>
            <p>prefix:{{$content["ipv4"]}}</p>
            <h2>This ip isnt advertised</h2>
        @elseif ($content["type"]=="Ipv6")
            <p>Ipv6:{{$content["type"]}}</p>
            <p>prefix:{{$content["ipv6"]}}</p>
            <h2>This ip isnt advertised</h2>
        @endif 
    </ul>
@endsection