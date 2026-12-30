@extends('layouts.admin')
@section('content')
<h1>Edit {{ $place->name }}</h1>
<hr>

<form action="{{ url('place', [$place->id]) }}" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    <input name="_method" type="hidden" value="PATCH">
    
    <div class="form-group">
        <label>Name:</label>
        <input value="{{$place->name}}" type="text" class="form-control" name="name">
    </div>

    <div class="form-group">
        <label>Intro:</label>
        <textarea class="form-control" rows="4" name="intro">{{$place->intro}}</textarea>
    </div>

    <div class="form-group">
        <label>Google Id:</label>
        <input value="{{$place->google_id}}" type="text" class="form-control" name="google_id">
    </div>

    <div class="form-group">
        <label>Address:</label>
        <input value="{{$place->address}}" type="text" class="form-control" name="address">
    </div>

    <div class="form-group">
        <label>Keywords (Type):</label>
        <input value="{{$place->type_keywords}}" type="text" class="form-control" name="type_keywords">
    </div>

    <div class="form-group">
        <label>Keywords (Area):</label>
        <input value="{{$place->area_keywords}}" type="text" class="form-control" name="area_keywords">
    </div>

    <div class="form-group">
        <label>Rating:</label>
        <input value="{{ number_format($place->rating, 1) }}" type="number" step="0.1" name="rating">
    </div>

    <div class="form-group">
        <label>Latitude:</label>
        <input value="{{$place->lat}}" type="number" step="0.00000001" name="lat">
    </div>

    <div class="form-group">
        <label>Longitude:</label>
        <input value="{{$place->lng}}" type="number" step="0.00000001" name="lng">
    </div>

    <div class="form-group">
        <label>Recommended time (min):</label>
        <input value="{{$place->rec_time}}" type="number" step="1" name="rec_time">
    </div>
    
    <div class="form-group">
        <label>Photo url:</label>
        <input value="{{$place->image_url}}" type="text" class="form-control" name="photo_url">
    </div>

    <div class="form-group">
        <label class="custom-file">
            <input type="file" name="photo" class="custom-file-input">
            <span class="custom-file-control"></span>
        </label>
    </div>

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    
    <button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection