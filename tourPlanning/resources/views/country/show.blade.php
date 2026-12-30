@extends('layouts.admin')
@section('content')

    <h1>Showing Country: {{ $country->name }}</h1>
 
    <div class="jumbotron text-center">
    
       <img src="{{ config('url.storage') . $country->image_url }}"  height="160" width="200">
    
    </div>
    
    <br>
    <br>
    <h2>Cities</h2>
    
    <table class="table">
    <thead class="thead-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Place Name</th>
            <th scope="col">Image</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>

        @foreach($cities as $city)
        <tr>
            <th scope="row">{{$city->id}}</th>
            <td><a href="{{ url('city', $city->id) }}">{{$city->name}}</a></td>
            <td><img src="{{  $city->image_url }}" width="80" height="80" /></td>
            <td>
                <div class="input-group" role="group" aria-label="Basic example">

                    <a href="{{ url('city/edit/' . $city->id) }}" style="display:inline-block;margin-right:10px;">
                        <button type="button" class="btn btn-warning">Ediit</button>
                    </a>
                    <a href="{{ url('city/delete/' . $city->id) }}" style="display:inline-block;margin-right:10px;">
                        <button type="button" class="btn btn-danger">Delete</button>
                    </a>

                </div>
            </td>
        </tr>
        @endforeach
        
    </tbody>
</table>
<br>
    <a href="{{ URL::to('city/new/' . $country->id) }}" style="display:inline-block;margin-right:10px;">
        <button type="button" class="btn btn-warning">Add New City</button>
    </a>


@endsection

