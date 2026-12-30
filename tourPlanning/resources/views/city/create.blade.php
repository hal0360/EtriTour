@extends('layouts.admin')
@section('content')
   
    <h1>Add New City</h1>
    <h1>{{ $country->name }}</h1>
    
    <hr>
    
     <form action="{{ url('city/make', $country->id) }}" method="post" enctype="multipart/form-data">
     {{ csrf_field() }}
      <div class="form-group">
        <label for="title">Name</label>
        <input type="text" class="form-control" name="name">
      </div>
     
     <div class="form-group">
        <label for="title">Photo url (optional)</label>
        <input type="text" class="form-control" name="photo_url">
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

