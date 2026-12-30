@extends('layouts.admin')
@section('content')

<style>

    input[type=checkbox] {
        transform: scale(2.0);
    }

    label{
        font-size: 200%;
    }

</style>

<h1>Select routines to display on the front page</h1>
<hr>

<form action="{{ url('front') }}" method="post">
    {{ csrf_field() }}
    @foreach($plans as $plan) 
    
        <label>{{ $plan->name }}</label> <label style="color: white;">a</label> 
        @if($plan->show == 0)         
        <input type="checkbox" name="ids[]" value="{{ $plan->id }}"><br>
        @else
        <input type="checkbox" name="ids[]" value="{{ $plan->id }}" checked><br>       
        @endif
    
    @endforeach 
    <br>
     <button type="submit" class="btn btn-primary">Submit</button>
</form>


@endsection
