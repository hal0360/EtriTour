@extends('layouts.master')
@section('content')
<style>
    #startButton{
        display: none;
    } 
    
    #citySearchBox{
        display: none;
    } 

    #banner {
        background-image: url('https://test.etriplay.com/tourPlanning/storage/app/public/img/wall2.png');
        background-repeat: no-repeat;
        height: 300px;
        background-size: cover;
    }
    
    .df{
        background: white;
        height: 480px;
        border-radius: 20px;
        border: 1px solid #808080;
    }
    .daysTitle{
        position: relative;
        top: -130px;
        background-color: rgba(0,0,0,0.5);
        width: 100%;
        height: 60px;
        color: white;
        font-size: 200%;
        padding-top: 9px;
    }
    .planTitle{
        position: relative;
        top: -60px;
    }
    .labelImg {
        position: relative;
        top: -60px;
        vertical-align: middle;
        margin-right: 5px;
    }
    .startDate{
        position: relative;
        top: -60px;
    }
    .labelImg2 {
        position: relative;
        top: -20px;
        vertical-align: middle;
        margin-right: 5px;
    }
    .deleteButt{
        position: relative;
        top: -20px;
        font-size: 130%;
    }
    
    .modal{
        margin-top: 100px;
    }

</style>

<div class="modal fade" id="startModel" role="dialog">
    <div class="modal-dialog">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 class="modal-title">Choose a country</h3>
            </div>
            <div class="modal-body">

                @foreach($countries as $country)               
                <h4>{{ $country->name }}</h4>
                <a href="{{ url('select', $country->id) }}">
                    <img class="countryImg" src="{{ config('url.storage') . $country->image_url }}" >  
                </a>   
                @endforeach

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
            </div>
        </div>

    </div>
</div>

<div style="width: 100%" align="left">
    <h1 class="unSelectableTxt">我的旅程<span style="color: #fff;">bla</span><span style="font-size: 24px;">原來我已經去了這些地方了！</span></h1>
</div>
<hr style="height:3px;border:none;color:#333;background-color:#333;">

@foreach($plans as $plan)               
<div class="col-md-4 ">
    <br>

    <div class="df">
        <a href="{{ url('plan/route', $plan->id) }}">
            <img style="width: 100%; height: 220px; border-radius: 20px 20px 0 0;" src="{{ $plan->img_url }}"/>
            <div class="daysTitle">{{ $plan->trips->count() }}天</div>
        </a>
        <h3 class="planTitle">{{ $plan->name }}</h3>
        <br>

        <?php $trpN = ''; ?>
        @foreach($plan->trips as $trip)
        <?php $trpN = $trpN . $trip->name . '/' ?>
        @endforeach
        <?php $trpN = substr($trpN, 0, -1); ?>

        <h4 class="planTitle">台灣</h4>
        <br>
        <img src="{{ config('url.img') . 'date.png' }}" class="labelImg" width="27" height="27" />
        <h4 class="startDate" style='vertical-align:middle; display:inline;'>出發日期 : {{ $plan->start_date }}</h4>
        <br>
        <div style='display:inline; margin-right: 50px;'>
            <img src="{{ config('url.storage') . 'public/img/copy.png' }}" class="labelImg2" width="27" height="27" />
            <a href="#" class="deleteButt" style='vertical-align:middle; display:inline;' data-toggle="modal" data-target="#{{$plan->id}}cloneModel">複製行程</a>
        </div>
        <div style='display:inline;'>
            <img src="{{ config('url.storage') . 'public/img/bin.png' }}" class="labelImg2" width="27" height="27" />
            <a href="#" class="deleteButt" style='vertical-align:middle; display:inline;' data-toggle="modal" data-target="#{{$plan->id}}delModel">刪除行程</a>
        </div>
    </div>   
</div>

<div class="modal specMod fade" id="{{$plan->id}}delModel" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 style="color: red;">確定要刪除這個行程嗎？</h3>
            </div>
            <div class="modal-body">
                <a href="#" type="button" class="btn btn-lg btn-warning" data-dismiss="modal">取消刪除</a><span style="color: white;">adadadadad</span>
                <a href="{{ url('plan/delete', $plan->id) }}" type="button" class="btn btn-success btn-lg">確定刪除</a>
            </div>
        </div>
    </div>
</div>

<div class="modal specMod fade" id="{{$plan->id}}cloneModel" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h3 style="color: black;">幫你的旅程取一個厲害的名字吧！</h3>
            </div>  
            <div class="modal-body">
                <form action="{{ url('plan/clone') }}" method="post">
                    {{ csrf_field() }} 
                    <input type="text" class="form-control" name="newName" />
                    <input type="hidden" name="newId" value="{{$plan->id}}" />
                    <br>
                    <a href="#" type="button" class="btn btn-lg btn-warning" data-dismiss="modal">取消</a><span style="color: white;">adadadadad</span>
                    <button type="submit" class="btn btn-success btn-lg">確定</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    $('#startButton').css('opacity', '1.0');
    $('#bannerTitle').html('旅遊冒險家，是時候開啟你的下一趟旅程了');
    $('#bannerTitle').css('color', 'white');
    $('#bannerTitle').css('font-size', '38px');
</script>

@endsection