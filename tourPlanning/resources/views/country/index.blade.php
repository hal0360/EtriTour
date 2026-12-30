@extends('layouts.admin')
@section('content')

@if (Session::has('message'))
<div class="alert alert-info">{{ Session::get('message') }}</div>
@endif

<table class="table">
    <thead class="thead-dark">
        <tr>
            <th scope="col">#</th>
            <th scope="col">Country Name</th>
            <th scope="col">Created At</th>
            <th scope="col">Action</th>
        </tr>
    </thead>
    <tbody>

        @foreach($countries as $country)

        <tr>
            <th scope="row">{{$country->id}}</th>
            <td><a href="{{ url('country', $country->id) }}">{{$country->name}}</a></td>
            <td>{{$country->created_at->toFormattedDateString()}}</td>
            <td>
                <div class="input-group" role="group" aria-label="Basic example">

                    <a href="{{ URL::to('country/' . $country->id . '/edit') }}" style="display:inline-block;margin-right:10px;">
                        <button type="button" class="btn btn-warning">Edit</button>
                    </a>

                    <form action="{{ url('country', $country->id) }}" method="POST" style="display:inline-block;">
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
@endsection