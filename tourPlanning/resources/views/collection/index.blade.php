@extends('layouts.third')
@section('content')

<style>   
    .collImg {
        position: relative;
        background-repeat: no-repeat;
        background-size: cover;
        width:90%;
        padding-top:70%; 
        border-radius: 25px;
    }
    
    .collTitle{
         position: absolute;
         left: 20px;
         bottom: 40px;
         color: white;
         font-weight: bold;
    }
    
    .collCount{
         position: absolute;
         left: 20px;
         bottom: 10px;
         color: white;
         font-weight: bold;
    }
</style>

<div style="width: 100%" align="left">
    <h1 class="unSelectableTxt">我的收藏<span style="color: #f4f4f4;">bla</span><span style="font-size: 24px;">快來看看自己收藏了哪些特色景點</span></h1>
</div>
<hr style="height:3px;border:none;color:#333;background-color:#333;">
<br>

@foreach($collGroup as $coll)

<div class="col-md-4">
    @if(isset($pid))  
    <a href="{{ url('collect/detailsr/' . $coll['city_id']) . '/' . $pid . '/' . $tid }}">
    @else
    <a href="{{ url('collect/details', $coll['city_id']) }}">      
    @endif
        <div class="collImg" style="background-image: url('{{ $coll['img_url'] }}');">
            <h2 class="collTitle">{{ $coll['name'] }}</h2>
            <h3 class="collCount">{{ $coll['count'] }}個景點</h3>
        </div> 
    </a>
    <br>
</div>
@endforeach

@endsection