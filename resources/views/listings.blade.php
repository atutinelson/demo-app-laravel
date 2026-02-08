@extends('layout')

@section('content')
    


<h1>{{$heading}} </h1>
@unless (count($listings)==0)
@foreach ($listings as $listing)
    <a href="/listing/{{$listing['id']}}">{{$listing['title']}}</a>
    <p>{{$listing['description']}}</p>
@endforeach

@else  
<h3>No listings available</h3>

@endunless

@endsection