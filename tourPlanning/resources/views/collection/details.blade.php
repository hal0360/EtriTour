@extends('layouts.third')
@section('content')

<style>
    .cityImg {
        width:90%;
        height: 200px;
        border-radius: 20px;
    }
    
    .collBlock{
        width:250px;
        display: inline-block;
    }
    
    .titleTxt{
        width:100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
          font-size: 20px;
    }
</style>

<div style="width: 100%" align="left">
    <h1>{{ $city->name }}所有收藏<span style="color: #f4f4f4;">bla</span><span style="font-size: 24px;">快來看看自己收藏了哪些特色景點</span></h1>
</div>

<hr style="height:3px;border:none;color:#333;background-color:#333;">
<br>

@foreach($collections as $coll)
<div class="collBlock"> 
    @if(isset($pid))  
    <a href="{{ url('collect/detailr/' . $coll->id . '/' . $pid . '/' . $tid) }}">
    @else
    <a href="{{ url('collect/detail', $coll->id) }}">      
    @endif 
        <img id="{{ $coll->google_id }}cityImg" class="cityImg" src="{{ $coll->img_url }}" />
    </a>
    <div class="titleTxt">{{ $coll->name }}</div>
    <br>
</div>
@endforeach

<script>
    var colls = {!! json_encode($collections, JSON_NUMERIC_CHECK) !!};
</script>
<script src="{{ asset('js/collects.js') . '?a=' . rand() }}"></script> 

@endsection
