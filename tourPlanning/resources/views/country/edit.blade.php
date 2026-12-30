@extends('layouts.admin')
@section('content')
<h1>Edit {{ $country->name }}</h1>
<hr>

<form action="{{ url('city/update', $country->id) }}" method="post" enctype="multipart/form-data">
    {{ csrf_field() }}
    
    <div class="form-group">
        <label>Name:</label>
        <input value="{{$country->name}}" type="text" class="form-control" name="name">
    </div>

    <div class="form-group">
        <label>Photo url:</label>
        <input value="{{$country->image_url}}" type="text" class="form-control" name="photo_url">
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
