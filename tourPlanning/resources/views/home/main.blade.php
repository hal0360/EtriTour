@extends('layouts.master')
@section('content')

<style>

    #startButton{
        display: block;
    } 
    
    #citySearchBox{
        display: none;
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
    <h1 class="unSelectableTxt">本月精選行程<span style="color: #fff;">bla</span><span style="font-size: 24px;">每月人氣行程推薦，隨時看隨時出發</span></h1>
</div>
<hr style="height:3px;border:none;color:#333;background-color:#333;">
<br>

@foreach($plans as $plan)
<?php $days = count($plan->trips); ?>
<div class="col-md-4">
    <h3>臺灣</h3>
    <a href="{{ url('plan/display', $plan->id) }}">
        <div class="headImg" style="background-image: url('{{ $plan->img_url }}');">
            <h2 style="color: white; text-shadow: 2px 2px 4px #000000; position: absolute; bottom: 65px; left: 15px;">{{ $days }}天{{ $days - 1 }}夜</h2>
            <h3 style="color: white; text-shadow: 2px 2px 4px #000000; position: absolute; bottom: 30px; left: 15px;">{{ $plan->name }}</h3>
        </div>
    </a>
</div>
@endforeach

<br>
<br>
<br>

<script>
  //  $('#startButton').css('opacity', '1.0');
    $('#bannerTitle').html('規劃旅行不再焦慮 現在1分鐘就搞定');
</script>

@endsection


