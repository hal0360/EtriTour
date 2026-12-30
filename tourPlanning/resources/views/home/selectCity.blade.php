@extends('layouts.master')
@section('content')

<style>   
    
    #startButton{
        display: none;
    } 
    
    #citySearchBox{
        display: block;
    } 
      
    .cityImg {
        background-repeat: no-repeat;
        background-size: cover;
        width:90%;
        padding-top:70%; 
        border-radius: 25px;
    }

    #banner {  height: 260px; }

    #cityBox{
        height: auto;
        overflow: auto;
    }

    .plus {
        position: absolute;
        left: 50%;
        top: 50%;
        transform: translate(-50%,-50%);
        opacity: 0.0;
    }

    .cityImg:hover .plus {
        opacity: 1.0;
    }

    .cityImg:hover {
        cursor: pointer;
    }

    input[type="text"]{
        height: 40px;
        width: 80%;
        border-radius: 20px;
        padding-left: 20px;
        font-size: 120%;
        vertical-align: middle;
    }

    .inputImg {
        vertical-align: middle;
        margin-right: 10px;
    }

    .inputBlock{
        position: relative;
        display: inline-block;
        z-index: 1;
    }
    
    .inputBlock:hover{
        cursor: -webkit-grab; 
        cursor: grab;
    }
    
    .inBlockBe{
        position: relative;
        display: inline-block;
        height: 170px;
        width: 40px;
        z-index: 2;
    }
    
    .inBlotween{
        position: absolute;
        display: inline-block;
        height: 100%;
        width: 70px;
        left: -15px;
    }

    .xButton {
        position: absolute;
        top: 64px;
        right: 12px;
        width: 35px;
        height: 35px;
        border-radius: 17.5px;
        background: #F0F8FF;
    }

    .xButton:hover {
        cursor: pointer;
    }

    .plusButt {
        display: inline;
        border: none;
        background-color: transparent;
        outline: none;
        vertical-align:middle;
        color: green;
        font-size: 180%;
    }

    .minusButt {
        width: 26px;
        display: inline;
        border: none;
        background-color: transparent;
        outline: none;
        vertical-align:middle;
        color: red;
        font-size: 180%;
    }
    
    .tienTitle{
        width: 55px;
        display: inline;
        vertical-align:middle;
        border: none;
        background-color: transparent;
        outline: none;
        font-size: 120%;
    }

</style>

<div style="width: 100%" align="left">
    <h1 class="unSelectableTxt">城市總覽<span style="color: #fff;">bla</span><span style="font-size: 24px;">整個臺灣的城市都在這裡了，選一個出發吧！</span></h1>
</div>
<hr style="height:3px;border:none;color:#333;background-color:#333;">

<div id="cityBox">

    @foreach($country->cities as $city)
    <div class="col-md-3">
        <h3>{{ $city->name }}</h3>
        <div class="cityImg" style="background-image: url('{{ $city->image_url }}');" onclick="addCity('{{ $city->name }}','{{ $city->id }}','{{ $city->image_url }}')">
            <img class="plus" src="{{ config('url.storage') . 'public/img/white_cross.png' }}" width="70" height="70">
        </div>
        <h4>0%的人會去</h4>
        <br>
    </div>
    @endforeach

</div>
<br>

<div id="selectingSection" style="display: none;">
    <div style="width: 100%" align="left">
        <h1 class="unSelectableTxt">我的旅程<span style="color: #fff;">bla</span><span style="font-size: 24px;">選一個日期，輸入出發和結束的地點！</span></h1>
    </div>
    <hr style="height:3px;border:none;color:#333;background-color:#333;">

    @if( Session::get('role') == 0 )
    <form id="jsonForm" action="{{ url('plan/democreate') }}" method="post">
    @else
    <form id="jsonForm" action="{{ url('plan/create') }}" method="post">
    @endif
        {{ csrf_field() }}
        <div class="col-md-4">
            <img src="{{ config('url.storage') . 'public/img/date.png' }}" class="inputImg" width="30" height="50" style="padding-bottom: 5px; padding-top: 5px;" />
            <input autocomplete="off" class="etriInput" name="startDate" type="text" id="datepicker" data-provide="datepicker" placeholder="選擇出發日期"/>
            <br>
        </div>

        <div class="col-md-4">
            <img src="{{ config('url.storage') . 'public/img/location.png' }}" class="inputImg" width="30" height="50" />
            <input value="" autocomplete="off" id="startPlace" class="etriInput" name="startPlace" type="text" placeholder="輸入出發城市" />
            <br>
        </div>

        <div class="col-md-4">
            <img src="{{ config('url.storage') . 'public/img/location.png' }}" class="inputImg" width="30" height="50" />
            <input autocomplete="off" id="endPlace" class="etriInput" name="endPlace" type="text" placeholder="輸入結束城市" />
            <br>
        </div>

        <input autocomplete="off" id="jsonInput" name="jsonData" type="hidden"  />
        <div id="submitArea"></div>

        <button type="button" onclick="submitPage()" style="border-radius:60px;width:120px;height:120px;font-size:200%;" class="btn btn-success">下一步</button>
    </form>
    
</div>
<script>
    var xImgUrl = {!! json_encode(config('url.storage').'public/img/rounded_cross.png') !!};
    var cityList = {!! json_encode($country->cities, JSON_NUMERIC_CHECK) !!};
</script>
<script src="{{ asset('js/selectCity.js') . '?a=' . rand()  }}"></script> 
@endsection

