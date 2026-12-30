@extends('layouts.admin')
@section('content')
    
    <h1>Add New Country</h1>
    <hr>
    
     <form action="{{ url('country') }}" method="post" enctype="multipart/form-data">
     {{ csrf_field() }}
      <div class="form-group">
        <label for="title">Name</label>
        <input type="text" class="form-control" name="name">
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

