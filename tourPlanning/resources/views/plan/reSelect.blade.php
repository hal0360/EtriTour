@extends('layouts.second')
@section('content')

<style>
    .checkboxes {
        text-align:left;
    }

    .checkboxes input{
        margin: 0px 0px 0px 0px;
    }

    .checkboxes label{
        margin: 0px 30px 0px 3px;
        font-size: 20px;
    }

    input[type=radio] {
        transform: scale(2.0);
    }

    .card{
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
    }

    .card2{
        border-radius: 25px;
        background-color: #FFFFFF;
        width: 100%;
    }

    .greenBall{
        border: none;
        outline: none;
        border-radius: 35px;
        background-color: green;
        line-height: 70px;
        text-align: center;
        width: 70px;
        height: 70px;
        font-weight: bold;
        font-size: large;
        color: white;
        display:inline-block;
        margin-right:20px;
    }

    .greenBall:focus { 
        box-shadow:0.5px 0.5px 5px 5px #6495ED;
    }

    @media (max-width: 768px) {
        .checkboxes label{
            margin: 0px 10px 0px 3px;
            font-size: 16px;
        }

        input[type=radio] {
            transform: scale(1.5);
        }

    }

    #backToPhoto{
        position: absolute;
        left: 40px;
        top: 20px;
    }

    .controlBox{
        display: inline-block;
        padding: 15px;
    }

    .labelImg {
        vertical-align: middle;
        margin-right: 10px;
    }

    .addLabel{
        vertical-align:middle;
        display:inline;
        margin-left: 5px;
    }
</style>

<div id="leftBox" class="col-md-4">
    <div class="card">
        <?php $idd = 1; ?>
        <?php $tempDate = $plan->start_date; ?>
        @foreach($plan->trips as $trip)      
        <br><div>
            <button class="greenBall">第{{$idd}}天</button>
        
            <div style="display:inline-block; vertical-align: middle;">
                <h3>{{$trip->name}}</h3>
                <p>{{$tempDate}}</p>
            </div>
            
        </div><br>
        <div id="<?php echo $idd - 1; ?>addBox" align="left" style="width:80%;">

        </div>
        <?php $idd++; ?>
        <?php $tempDate = date('Y-m-d', strtotime($tempDate . ' +1 day')); ?>   
        @endforeach

    </div>
</div>

<div class="col-md-8" id="rightBox" >
    <div id ="detailCard" class="card2" style="display: none;" >
        <img class="imgButton" src="{{ config('url.storage') . 'public/img/cancel_icon.png'}}" id="backToPhoto" width="40" height="40" onclick="showPhoto()" />
        <h2 id="placeName">象山夜景</h2>
        
        <h3 id="intro"></h3>
        
        <br>   
        <div style="width: 90%" align="left">
            <h2 id="placeRating">Rating: 3.3</h2>
            <br>
            <img src="{{ config('url.storage') . 'public/img/location.png' }}" class="labelImg" width="25" height="32"/>
            <h3 id="placeAddress" style='vertical-align:middle; display:inline; margin-left: 5px;'>本質上的不同</h3>
            <br>
            <br>
            <img src="{{ config('url.storage') . 'public/img/time.png' }}" class="labelImg" width="30" height="30" />
            <h3 id="placeTime" style='vertical-align:middle; display:inline;'>sfsfsfsfsfsf</h3>
            <br>
            <hr style="height:3px; width: 100%; border:none;color:#333;background-color:#333;" />
        </div>
        <div id="reviewSection" style="width: 90%" align="left"></div>
        <br>
        <button type="button" onclick="bigJoin()" style="width: 100%; height: 80px; font-size: 250%; border-radius: 25px;" class="btn btn-success">加入行程</button>
    </div>
    <div id ="photoCard" class="card" align="left" style="display: inline-block;">

        <br>
        <div class="dropdown" style="margin-left: 25px;">
            <button id="CitySelectButton" class="btn btn-default dropdown-toggle" style="background: rgba(255, 255, 255, 0.5);" type="button" data-toggle="dropdown">{{ $cities[0]->name }}
                <span class="caret"></span>
            </button>
            <ul class="dropdown-menu">
                <?php $irr = 0; ?>
                @foreach($plan->trips as $trip)              
                <li><a href="#" onclick="selectedCity(<?php echo $irr; ?>)">{{ $trip->name }}</a></li>
                <?php $irr++; ?>
                @endforeach
            </ul>
        </div>
        <br>
        
        <div class="checkboxes" style="margin-left: 31px;">
            <span >
                <input onclick="searchBox('food')" type="radio" name="type" value="美食">    <label>美食</label>
                <input onclick="searchBox('store')" type="radio" name="type" value="購物">    <label>購物</label>
                <input onclick="searchBox('historical')" type="radio" name="type" value="歷史">    <label>歷史</label>
                <input onclick="searchBox('親子')" type="radio" name="type" value="親子">    <label>親子</label>
                <input onclick="searchBox('park')" type="radio" name="type" value="景點" checked>   <label>戶外</label>
            </span>
        </div>

        <br>

        <img class="imgButton" src="{{ config('url.storage') . 'public/img/loading.gif' }}" onclick="showDetail()" id="placePhoto" width="100%" style="height: auto;">

        <br>
        <br>

        <div id="controlPanel" style="width: 100%;" align="center">
            <div class="controlBox">
                <img class="imgButton" onclick="previous()" src="{{ config('url.storage') . 'public/img/previous_icon.png'}}" width="100" height="100"> 
                <h2>上一個</h2>
            </div>
            <div class="controlBox">
                <img class="imgButton" onclick="noJoin()" sr3c="{{ config('url.storage') . 'public/img/no_add_icon.png'}}" width="100" height="100"> 
                <h2>不加入</h2>
            </div>
            <div class="controlBox">
                <img id="collectImg" class="imgButton" onclick="collect()" src="{{ config('url.storage') . 'public/img/collection_icon.png'}}" width="100" height="100"> 
                <h2 id="collectTxt">收藏</h2>
            </div>
            <div class="controlBox">
                <img class="imgButton" onclick="join()" src="{{ config('url.storage') . 'public/img/add_icon.png'}}" width="100" height="100"> 
                <h2>加入</h2>
            </div>
        </div>

    </div>
    <br>
    <br>
    <br>

    <form id="jsonForm" action="{{ url('plan/booby') }}" method="post">
        {{ csrf_field() }}
        <input id="jsonInput" type="hidden" name="jsonData">
        <button id="nextButton" onclick="suubmitt()" type="button" style="width: 130px; height: 130px; font-size: 250%; border-radius: 65px;" class="btn btn-success">下一步</button>
    </form>
</div>

<script>

    var storeUrl = {!! json_encode(config('url.storage')) !!};
    var startDate = {!! json_encode( plan->start_date ) !!};
    var carImgUrl = {!! json_encode(config('url.storage').'public/img/date.png') !!};
    var cancelImgUrl = {!! json_encode(config('url.storage').'public/img/cancel_icon.png') !!};

    var plan = {!! json_encode($plan, JSON_NUMERIC_CHECK ) !!};
    var trippy = [];
    @foreach($plan->trips as $trip)
        var trip = {!! json_encode($trip, JSON_NUMERIC_CHECK); !!};
        trip.stops = {!! json_encode($trip->stops, JSON_NUMERIC_CHECK) !!};
        trippy.push(trip);
    @endforeach
    plan.trips = trippy;
    
</script>
<script src="{{ asset('js/reSelect.js') . '?a=' . rand()  }}"></script> 


@endsection
