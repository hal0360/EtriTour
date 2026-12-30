@extends('layouts.third')
@section('content')

<style>   
    #placePhoto {
        width:100%;
        height: auto;
        border-radius: 15px;
    }

    .controlBox{
        display: inline-block;
    }

    input[type=checkbox] {
        transform: scale(1.8);
    }

    label{
        margin: 0px 0px 5px 10px;
        font-size: 16px;
    }

    
</style>

<div style="width: 100%" align="left">
    <h1>{{ $coll->name }}</h1>
</div>
<hr style="height:3px;border:none;color:#979797;background-color:#979797;">

<div class="col-md-6" align="left">
    <a href="{{ url('collect') }}"><p style="color:#00a18d; font-size: 200%;">所有收藏</p></a>
    <img src="{{ $coll->img_url }}" id="placePhoto" />
    <br><br>
    <div class="row">
        <div class="col-xs-7" align="left">
            <h3 style="margin-top: 13px; white-space: nowrap; overflow: hidden;text-overflow: ellipsis;">{{ $coll->name }}</h3>   
            <div>
                <h2 style='vertical-align:middle; display:inline;' id="placeRating">4.4</h2>
                <div style='vertical-align:middle; display:inline; margin-left: 10px;' id="ratingBox"></div>             
            </div>
        </div>
        <div class="col-xs-5" align="left">
            <div class="controlBox" align="center">
                <a href="{{ url('collect/remove', $coll->id) }}"><img id="collectImg" src="{{ config('url.storage') . 'public/img/no_add_icon.png'}}" width="70" height="70"></a> 
                <p style="font-size: 130%" id="collectTxt">取消收藏</p>
            </div>
            <div class="controlBox" align="center" style="margin-left:15px;">
                @if(isset($pid))
                <img class="imgButton" onclick="submitColl()" src="{{ config('url.storage') . 'public/img/addto.png'}}" width="70" height="70"> 
                <form id="jsonForm" action="{{ url('collect/add') }}" method="post">
                    {{ csrf_field() }}
                    <input id="jsonInput" type="hidden" name="jsonData">
                </form>
                @else
                    <img class="imgButton" data-toggle="modal" data-target="#popModel" src="{{ config('url.storage') . 'public/img/addto.png'}}" width="70" height="70"> 
                @endif 
                <p style="font-size: 130%">加入行程</p>
            </div>
        </div>
    </div>

    <h3 id="intro"></h3>
    <br>
    <img style='margin-left: 5px;' src="{{ config('url.storage') . 'public/img/location.png' }}" class="labelImg" width="20" height="32"/>
    <h3 id="placeAddress" style='vertical-align:middle; display:inline; margin-left: 15px;'></h3>
    <br>
    <br>
    <img src="{{ config('url.storage') . 'public/img/time.png' }}" class="labelImg" width="30" height="30" />
    <h3 id="placeTime" style='vertical-align:middle; display:inline; margin-left: 10px;' >建議停留時間: 60分鐘</h3>
    <br><br>
</div>
<div class="col-md-6" id="map" style="height:800px;">
</div>

<div class="modal fade" id="popModel" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h2 style="color: black; font-weight: bold;">添加行程</h2>
            </div>
            <div class="modal-body">
                @foreach($plans as $plan)               
                <h3>{{ $plan->name }}</h3>
                @foreach($plan->trips as $trip)  
                <input onclick="searchBox('food')" type="checkbox" name="tripColl">    <label>{{$trip->name}}</label><br>
                @endforeach
                @endforeach
                <br>
                <a href="#" type="button" class="btn btn-warning btn-lg" data-dismiss="modal">取消加入</a><span style="color: white;">adadadadad</span>
                <a href="#" type="button" class="btn btn-success btn-lg" data-dismiss="modal">確定加入</a>
      
            </div>
        </div>
    </div>
</div>

<script>
    var coll = {!! json_encode($coll, JSON_NUMERIC_CHECK) !!};
    @if(isset($pid))
        var plan_id = {!! json_encode($pid, JSON_NUMERIC_CHECK) !!};
        var trip_id = {!! json_encode($tid, JSON_NUMERIC_CHECK) !!};
    @else
        var plan_id = -1;
        var trip_id = -1;
    @endif     

</script> 

<script src="{{ asset('js/collect.js') . '?a=' . rand()  }}"></script> 

@endsection

