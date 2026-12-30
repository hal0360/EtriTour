@extends('layouts.admin')
@section('content')

    <h1>Showing City: {{ $ccity->name }}</h1>
 
    <div class="jumbotron text-center">
        
       <img src="{{ config('url.storage') . $city->image_url }}"  height="160" width="200">
        
    </div>
@endsection
