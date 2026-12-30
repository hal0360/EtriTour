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
        background-color: #1fd6a1;
        line-height: 70px;
        text-align: center;
        width: 100%;
        height: 100%;
        font-size: large;
        color: white;
    }
    
    .greenBall:hover{
        cursor: default;
    }
    
    .greenBallCon{
        position: relative;
        width: 70px;
        height: 70px;
    }
    
    .dayDelCross{
        position: absolute;
        top: 0px;
        right: -5px;
        height: 27px;
        width: 27px;
    }
    
    .dayDelCross:hover{
        cursor: pointer;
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
        top: 15px;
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
    
    .addLabel:hover{
        cursor: pointer;
    }
    
    #placePhoto{
        width: 100%;
        height: auto;
    }
    
    #plcPhotoDiv{
        position: relative;
        width: 100%;
        height: 59vh;
        overflow: hidden;
    }

    #searchCityInput{
        height: 30px;
        width: 80%;
        border-radius: 15px;
        padding-left: 20px;
        border:1px solid grey;
        background: #eeeeee;
    }
    
    .regionBox{
        position: relative;
        display: inline-block;
        height: 55px;
    }

    .regionCross{
        position: absolute;
        top: 3px;
        right: -8px;
        height: 20px;
        width: 20px;
         
    }
    
    .regionCross:hover{
        cursor: pointer;
    }
    
    .regionArrow{
        font-size: 140%;
        font-weight: bold;
    }
    
    .tripTag{
        padding-top: 15px;
        width: 100%;
        height: auto;
        padding-bottom: 15px;
    }
     
    .tripTagHover{
        width: 100%;
    }
    
    .tripTagHover:hover{
        background: #eaeaea;
    }
    
    .addTripBox{
        overflow: auto;
        height: auto;
        width: 90%
    }
    
    .addCiInCon{
        height: 38px;
        width: 86px;
        vertical-align:middle; 
        display: inline-block; 
        margin-bottom: 5px;
    }
    
    .addCiInput{
        border: 1.5px solid #eaeaea;
        background: rgba(255, 255, 255, 0.0);
        height: 100%;
        width: 100%;
        border-radius: 10px;
        padding-left: 5px;
    }
    
    .addCiInput:hover{
        border: 1.5px solid #979797;
    }
    
    .addCiInput:focus{
        outline: none;
    }
    
    .myDropMenu {
        border-radius: 10px;    
         min-width: 60px;
    }
    
    .myDropMenu li a {
        line-height:20px;    
        color: #000 !important; 
        font-weight: normal;
    }
    
    .disabledA:hover{
        cursor: default !important;
    }
    
    #infoButton {
        border: none;
        background-color: white;
        outline: none;
        height: 50px;
        width: auto;
        font-size: 160%;
    }
    #infoButton:focus {
        border: none;
    }
    
</style>

<div id="leftBox" class="col-md-4">
    <br>
    <div class="card" >
        <br>
        <div id="tripBox" style="width: 100%; height: 850px; overflow: auto;"></div><br>
        <div>
            <img class="imgButton" onclick="addDay()" src="{{ config('url.storage') . 'public/img/white_plus.png'}}" width="80" height="80"/>
            <h2 style='vertical-align:middle; display:inline; margin-left: 10px;'>新增一天</h2>
        </div><br>
    </div>
</div>

<br>

<div class="col-md-8" id="rightBox" >
    
    <div id ="detailCard" class="card2" style="display: none; max-height: 102vh; overflow: auto;" >
        
        <img class="imgButton" src="{{ config('url.storage') . 'public/img/cancel_icon.png'}}" id="backToPhoto" width="25" height="25" onclick="showPhoto()" />
        <h2 id="placeName">N/A</h2>
              
        <div style="width: 80%" align="left">
            <img id="introImg" style="width: 100%; height: 45vh;" />
            <h3 id="intro"></h3>
            <br>
            <div><h2 style='vertical-align:middle; display:inline;' id="placeRating"></h2><div style='vertical-align:middle; display:inline; margin-left: 20px;' id="ratingBox"></div></div>
            <br>
            <img src="{{ config('url.storage') . 'public/img/location.png' }}" class="labelImg" width="25" height="40"/>
            <h3 id="placeAddress" style='vertical-align:middle; display:inline; margin-left: 5px;'></h3>
            <br>
            <br>
            <img src="{{ config('url.storage') . 'public/img/time.png' }}" class="labelImg" width="30" height="30" />
            <h3 id="placeTime" style='vertical-align:middle; display:inline;'>sfsfsfsfsfsf</h3>
            <br>
            <hr style="height:3px; width: 100%; border:none;color:#333;background-color:#333;" />
        </div>
        <div id="reviewSection" style="width: 80%" align="left"></div>
        <br>
        <button id="bigJoinButt" type="button" onclick="bigJoin()" style="width: 100%; height: 90px; font-size: 250%; border-radius: 25px; background: #1fd6a1; color: white;" class="btn">加入行程</button>
    </div>
    
    <div id ="photoCard" class="card" align="left" style="display: inline-block;">

        <div class="dropdown" style="margin-left: 20px;">
            <button id="CitySelectButton" class="btn dropdown-toggle" style="font-size: 180%; background-color: transparent; border: transparent; border: none;" type="button" data-toggle="dropdown">
                <span style="background: red;" class="caret"></span>
            </button>
            <ul id="tripCityList" class="dropdown-menu" style="width: 200px !important;">
            </ul>
        </div>
        <br>
        
        <div class="checkboxes" style="margin-left: 35px;">
            <span>
                <input onclick="searchBox('美食')" type="radio" name="type" value="美食">    <label>美食</label>
                <input onclick="searchBox('store')" type="radio" name="type" value="購物">    <label>購物</label>
                <input onclick="searchBox('historical')" type="radio" name="type" value="歷史">    <label>歷史</label>
                <input onclick="searchBox('親子')" type="radio" name="type" value="親子">    <label>親子</label>
                <input onclick="searchBox('景點')" type="radio" name="type" value="景點" checked>   <label>景點</label>
            </span>
        </div>

        <br>

        <div id="plcPhotoDiv">
            <div id="photeSet" style="width: 100%;  height: 100%;">
                <img class="imgButton" src="{{ config('url.storage') . 'public/img/loading.gif' }}" onclick="showDetail()" id="placePhoto">
                <h1 id="plcPhotoTile" style="color: white; text-shadow: 2px 2px 4px #000000; position: absolute; bottom: 78px; left: 30px;"></h1>
                <h2 id="cityPhotoTile" style="color: white; text-shadow: 2px 2px 4px #000000; position: absolute; bottom: 40px; left: 30px;"></h2>
            </div>
             <div id="map" style="position: absolute; width: 100%; height: 100%;"></div>
        </div>

        <br>
        <br>

        <div id="controlPanel" style="width: 100%;" align="center">
            <div class="controlBox">
                <img class="imgButton" onclick="previous()" src="{{ config('url.storage') . 'public/img/previous_icon.png'}}" width="100" height="100"> 
                <h2>上一個</h2>
            </div>
            <div class="controlBox">
                <img class="imgButton" onclick="noJoin()" src="{{ config('url.storage') . 'public/img/no_add_icon.png'}}" width="100" height="100"> 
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

    @if( Session::get('role') == 0 )
    <form id="jsonForm" action="{{ url('plan/demonext') }}" method="post">
    @else
    <form id="jsonForm" action="{{ url('plan/next') }}" method="post">
    @endif
        {{ csrf_field() }}
        <input id="jsonInput" type="hidden" name="jsonData">
        
        <div>
            <h1 style="color: white; vertical-align:middle; display:inline;">下一步</h1>
            <img src="{{ config('url.storage') . 'public/img/next.png'}}" style='vertical-align:middle; display:inline; margin-left: 20px;' onclick="suubmitt()" class="imgButton" width="120" height="120"/>
        </div>
        
    </form>
    
</div>

<script>
    var uRole = {!! json_encode(Session::get('role'), JSON_NUMERIC_CHECK) !!};
    var cityListt = {!! json_encode($cities, JSON_NUMERIC_CHECK) !!};
    var plann = {!! json_encode($plan, JSON_NUMERIC_CHECK) !!};
    var trippy = [];
    var blacky = [];
    @foreach($plan->trips as $trip)
        var trip = {!! json_encode($trip, JSON_NUMERIC_CHECK); !!};
        trip.stops = {!! json_encode($trip->stops, JSON_NUMERIC_CHECK) !!};
        var sdsd = {!! json_encode($trip->regions, JSON_NUMERIC_CHECK) !!};
        trip.regions = sdsd;
        trippy.push(trip);
    @endforeach
    
    @foreach($plan->blacklists as $blacklist)
        var black = {!! json_encode($blacklist, JSON_NUMERIC_CHECK); !!};
        blacky.push(black);
    @endforeach
    
    plann.blacklists = blacky;
    plann.trips = trippy;
 
    var storeUrll = {!! json_encode(config('url.storage')) !!};
    var carImgUrll = {!! json_encode(config('url.storage').'public/img/date.png') !!};
    var cancelImgUrll = {!! json_encode(config('url.storage').'public/img/cancel_icon.png') !!};
    var starImgUrll = {!! json_encode(config('url.storage').'public/img/star.png') !!};
    var crossImgUrll = {!! json_encode(config('url.storage').'public/img/no_add_icon.png') !!};
    
</script>
<script src="{{ asset('js/place.js') . '?a=' . rand() }}"></script> 


@endsection



