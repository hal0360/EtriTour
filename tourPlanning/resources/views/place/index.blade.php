@extends('layouts.admin')
@section('content')

@if (Session::has('message'))
<div class="alert alert-info">{{ Session::get('message') }}</div>
@endif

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

        @foreach($places as $place)

        <tr>
            <th scope="row">{{$place->id}}</th>
            <td><a href="{{ url('place', $place->id) }}">{{$place->name}}</a></td>
            <td><img src="{{  $place->image_url }}" width="80" height="80" /></td>
            <td>
                <div class="input-group" role="group" aria-label="Basic example">

                    <a href="{{ URL::to('place/' . $place->id . '/edit') }}" style="display:inline-block;margin-right:10px;">
                        <button type="button" class="btn btn-warning">Edit</button>
                    </a>

                    <form action="{{ url('place', $place->id) }}" method="POST" style="display:inline-block;">
                        {{ csrf_field() }}
                        <input type="hidden" name="_method" value="DELETE">
                        <input type="submit" class="btn btn-danger" value="Delete"/>
                    </form>

                </div>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
<br>
<a href="{{ URL::to('place/create') }}">
    <button type="button" class="btn btn-success">Add New</button>
</a>
@endsection
