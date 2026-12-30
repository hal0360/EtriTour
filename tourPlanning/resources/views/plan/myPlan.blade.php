@extends('layouts.second')
@section('content')
<style>
    .inner-addon { 
        position: relative; 
        width: 80%;
    }
    
    .inner-addon .glyphicon {
        position: absolute;
        padding: 10px;
        pointer-events: none;
        right: 0px;
    }

    .inner-addon input { padding-right: 30px; }
       
    .card{
        border-radius: 25px;
        background: rgba(255, 255, 255, 0.5);
        width: 100%;
    }

    .locationIcon{
        width: 30px;
        height: 50px;
    }

    .placeTag{
        background-color: white;
        border-radius: 25px;
        border: 1px solid;
        width: 80%;
        height: 50px;
        display:inline-block;
        vertical-align: middle;
        margin-left: 10px;
        font-size: 110%;
    }
    
    .placeTag:hover {
         cursor: -webkit-grab; 
        cursor: grab;
    }

    #placeBlock {
        -webkit-touch-callout: none;
        -webkit-user-select: none;
        -khtml-user-select: none; 
        -moz-user-select: none; 
        -ms-user-select: none; 
        user-select: none; 
        overflow: auto;
        max-height: 700px;
    }

    .editableInput
    {
        background: rgba(0, 0, 0, 0);
        border: 1px solid rgba(0, 0, 0, 0);
    }
    .editableInput:focus { 
        background-color: yellow;
        border: 1px solid;
    }
    
    .editableInput:hover {
        background: yellow;
    }

    .pageBall{
        border-radius: 23px;
        width: 46px;
        height: 46px;
        margin-left: 4px;
        background: #1fd6a1;
        color: white;
        font-size: 130%;
    }
    
    .pageBall:focus {
        outline: none;
    }

    .dropHover {
        background : red;
    }

    #optModel{
        margin-top: 100px;
    }

    .addContent{
        -webkit-box-shadow: none;
        -moz-box-shadow: none;
        -o-box-shadow: none;
        box-shadow: none;
        border: 0px solid rgba(0, 0, 0, 0.2);
    }
    
    #searchInput{
         -webkit-box-shadow: inset 2px 2px 2px 0px #404040;
    -moz-box-shadow: inset 2px 2px 2px 0px #404040;
    box-shadow: inset 2px 2px 2px 0px #404040;
         height: 35px;
        border-radius: 17.5px;
        font-size: 110%;
        background: white;
        padding-left: 20px;
    }
    
    .plcImg {
        background-repeat: no-repeat;
        background-size: cover;
        width:100%;
        padding-top:75%; 
        border-radius: 20px;
    }
    
    .plcBlock{
        width:45%;
        height: auto;
         position: relative;
        display: inline-block;
        padding: 10px;
    }
    
    .plcName{
        width: 100%;
        white-space: nowrap; 
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .tickButton {
        position: absolute;
        top: 20px;
        right: 20px;
        width: 30px;
        height: 30px;
        border-radius: 16px;
        background: #FFF;
    }
    
    #addModal{
        margin-top: 200px;
    }
    
    .modal-backdrop
    {
        opacity:0.7 !important;
    }
    
    #planHeader:hover{
        cursor: pointer;
    }
    
    #mapMode{
        display: none;
    }
    
    #placeBoxx{
        overflow: auto;
        height: 65vh;
    } 
    
    .markerImg{
        position: absolute;
        width: 25px;
        height: 38px;     
    }
    
    .markerImg:hover{
        cursor: pointer;   
    }
    
    .infoBox{
        position: absolute;
        top: -106px;
        left: -60px;
        height: 65px;
        width: 150px;
        padding-left: 10px;
        border-radius: 8px;
        background: white;
        border: 1px solid black;
        display: none;
         white-space: nowrap; 
        overflow: hidden;
text-overflow: ellipsis;
    }
    
    .infoBox:hover{
        cursor: pointer;
    }
    
    .card2{
        border-radius: 25px;
        background-color: #FFFFFF;
        width: 100%;
    }

     #backToPhoto{
        position: absolute;
        left: 40px;
        top: 15px;
    }
</style>

<br><br>
<div class="col-md-4">
    
    <div class="card" id="mainBox">
       
        <h2 id="planHeader" style="padding: 10px;" onclick="renamePlanTitle()">{{$plan->name}}</h2>
        
        <?php $page = 1 ?>
        @foreach($plan->trips as $trip) 
        <button id="{{$page - 1}}pageButton" onclick="pageSelect({{$page - 1}})" type="button" class="btn pageBall">{{$page}}</button>
        <?php $page++ ?>
        @endforeach 
        <br><br>

        <div id="normalBox" style="width: 100%">
            <div>
                <input class="editableInput" style="font-size: 140%; display:inline-block; margin-right: 40px; vertical-align: middle;" name="startDate" type="text" id="startDate" size="10" />
                <div style="display:inline-block; vertical-align: middle;">
                    <img style="display:inline-block; vertical-align: middle;" src="{{ config('url.storage') . 'public/img/time.png'}}" width="20" height="20" />
                    <input class="editableInput" style="font-size: 140%; display:inline-block; vertical-align: middle;" name="startTime" type="text" id="startTimeInput" value="{{$plan->trips[0]->start_time}}" size="4" />
                </div> 
            </div>
            <br>
            <div id="placeBlock" ></div>
            <br>         
            @if( $block == 'no' )
            <div>     
                <img id="addPlcImg" style="display:inline-block; vertical-align: middle;" class="imgButton" data-toggle="modal" data-target="#addModal" src="{{ config('url.storage') . 'public/img/addto.png'}}" width="90" height="90"> 
                <p style="display:inline-block; margin-left: 10px; vertical-align: middle; color: black; font-size: 220%; font-weight: bold;">新增景點</p>     
            </div> 
            <br>
            @endif
            <br>
        </div>
        
        <div id="searchBox" style="width: 100%; display: none;">
            
            <div class="inner-addon right-addon">
                <i class="glyphicon glyphicon-search"></i>
                 <input autocomplete="off" class="form-control" id="searchInput" type="text" placeholder="請輸入景點名稱" />
            </div>

            <br>
            <div id="placeBoxx"></div>
            <br>
            <button type="button" style="background: #1fd6a1; color: white;" class="btn btn-lg" onclick="confirmSearchAdd()">加入行程</button>
            <br><br>
        </div>

    </div>
</div>
<br>
<div class="col-md-8">
      
    <div id ="detailCard" class="card2" style="display: none; max-height: 800px; overflow: auto;" >
             
        <img class="imgButton" src="{{ config('url.storage') . 'public/img/cancel_icon.png'}}" id="backToPhoto" width="25" height="25" onclick="showMap()" />
       <br>
       <h2 id="placeName" style="margin-top: 0px;">象山夜景</h2>
              
        <div style="width: 80%" align="left">
            <img id="introImg" style="width: 100%; height: 45vh;" />
            <h3 id="intro"></h3>
            <br>
            <div><h2 style='vertical-align:middle; display:inline;' id="placeRating"></h2><div style='vertical-align:middle; display:inline; margin-left: 20px;' id="ratingBox"></div></div>
            <br>
            <img src="{{ config('url.storage') . 'public/img/location.png' }}" class="labelImg" width="25" height="40"/>
            <h3 id="placeAddress" style='vertical-align:middle; display:inline; margin-left: 5px;'>本質上的不同</h3>
            <br>
            <br>
            <img src="{{ config('url.storage') . 'public/img/time.png' }}" class="labelImg" width="30" height="30" />
            <h3 id="placeTime" style='vertical-align:middle; display:inline;'>sfsfsfsfsfsf</h3>
            <br>
            <hr id="reviewDivider" style="height:3px; width: 100%; border:none;color:#333;background-color:#333;" />
        </div>
        <div id="reviewSection" style="width: 80%" align="left"></div>

    </div>  
    
    <div class="card" id="map" style="height:800px;"></div>
    <br><br>
    
    @if( $block == 'no' ) 
    <div>
        <div style="display:inline-block;">
            <img class="imgButton" onclick="saveSubmit()" src="{{ config('url.storage') . 'public/img/add_icon.png'}}" width="120" height="120"> 
            <p style="color: white; font-size: 240%;">完成行程</p>  
        </div>
        
        <div style="display:inline-block; margin-left: 60px;">
            <img class="imgButton" onclick="optimise()" src="{{ config('url.storage') . 'public/img/opt.png'}}" width="120" height="120">   
            <p style="color: white; font-size: 240%;">優化行程</p>     
        </div>
    </div>
    
    @if( Session::get('role') != 0 )  
    <form id="jsonForm" action="{{ url('plan/save') }}" method="post">
    @else
    <form id="jsonForm" action="{{ url('plan/demosave') }}" method="post">
    @endif
        {{ csrf_field() }}
        <input id="jsonInput" type="hidden" name="jsonData">
    </form>
    @endif
</div>

<div class="modal fade" id="optModel" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h2 class="modal-title">優化結果</h2>
            </div>
            <div class="modal-body">
                <h3>已經幫旅行冒險者你節省了</h3><br>         
                <h2 id="optTime">2公里</h2><br>
                <img src="{{ config('url.img') . 'smile.png' }}" width="100" height="100"/>
                <h3 id="optRoute">象山步道>台北101大樓>美好年代>Za</h3><br>
                <button class="btn btn-warning btn-lg" style="width: 150px;" data-dismiss="modal" onclick="cancelOptimize()">取消</button>              
                <font style="color: white">fsfsa</font>
                <button class="btn btn-success btn-lg" style="background: #1fd6a1; width: 150px;" data-dismiss="modal">確定</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addModal" role="dialog">
    <div style="background: rgba(255, 0, 0, 0.0);" class="modal-dialog">
        <div style="background: rgba(255, 0, 0, 0.0);"  class="modal-content addContent">
            <div class="modal-body">
                <p style="display:inline-block; vertical-align: middle; color: white; font-size: 220%; ">搜尋景點</p>     
                <a href="#">
                    <img style="display:inline-block; margin-left: 10px; vertical-align: middle;" onclick="triggerSearch()" class="imgButton" src="{{ config('url.storage') . 'public/img/search.png'}}" width="90" height="90"> 
                </a><br><br>

                @if( Session::get('role') != 0 )     
                <p style="display:inline-block; vertical-align: middle; color: white; font-size: 220%; ">我的收藏</p>     
                <a href="#" onclick="gotoColl()">
                    <img style="display:inline-block; margin-left: 10px; vertical-align: middle;" class="imgButton" src="{{ config('url.storage') . 'public/img/collect_added.png'}}" width="90" height="90"> 
                </a><br><br>                
                @endif

                <p style="display:inline-block; vertical-align: middle; color: white; font-size: 220%; ">再選一次</p>    
                @if( Session::get('role') != 0 )  
                <a href="{{ url('plan/reselect', $plan->id) }}">
                @else
                <a href="{{ url('plan/demoreselect') }}">
                @endif
                    <img style="display:inline-block; margin-left: 10px; vertical-align: middle;" class="imgButton" src="{{ config('url.storage') . 'public/img/previous_icon.png'}}" width="90" height="90"> 
                </a><br>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="renameModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 style="color: black;">幫你的旅程取一個厲害的名字吧！</h3>
            </div>  
            <div class="modal-body">
                <input type="text" class="form-control" id="newPlanNameInput" />
                <br>
                <a href="#" type="button" class="btn btn-lg btn-warning" data-dismiss="modal">取消</a><span style="color: white;">adadadadad</span>
                <button type="button" onclick="confirmNameChange()" class="btn btn-success btn-lg">確定</button>
            </div>
        </div>
    </div>
</div>

<script>
    var massBlocked = {!! json_encode($block) !!};
    var plann = {!! json_encode($plan, JSON_NUMERIC_CHECK) !!};
    var trippy = [];
    var locImgUrll = {!! json_encode(config('url.storage').'public/img/location_red.png') !!};
    var carImgUrll = {!! json_encode(config('url.storage').'public/img/car.png') !!};
    var addImgUrll = {!! json_encode(config('url.storage').'public/img/add_icon.png') !!};
    var whiteImgUrll = {!! json_encode(config('url.storage').'public/img/White.png') !!};
    var noImgAvailImgUrll = {!! json_encode(config('url.storage').'public/img/notAval.png') !!};

    @foreach($plan->trips as $trip)
        var trip = {!! json_encode($trip, JSON_NUMERIC_CHECK); !!};
        trip.stops = {!! json_encode($trip->stops, JSON_NUMERIC_CHECK) !!};
        var sdsd = {!! json_encode($trip->regions, JSON_NUMERIC_CHECK) !!};
        trip.regions = sdsd;
        trippy.push(trip);
    @endforeach
    plann.trips = trippy;
</script>
<script src="{{ asset('js/plan.js') . '?a=' . rand() }}"></script> 

@endsection

