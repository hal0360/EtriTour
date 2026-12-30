@extends('layouts.master')
@section('content')

<style>
    #mainContain{
        display: none;
    }

</style>

<div style="width: 100%" align="left">
    <h1>個人資料<span style="color: #FFFAF0;">
</div>
<hr style="height:3px;border:none;color:#333;background-color:#333;">
<br>

<div align="left">
<div class="form-group">
  <label for="nam">姓名</label>
  <input type="text" class="form-control" id="nam" value="{{$user->member_firstname . ' ' . $user->member_lastname}}">
</div>
<div class="form-group">
  <label for="pho">電話</label>
  <input type="text" class="form-control" id="pho" value="{{$user->member_phone}}">
</div>
<p>我們不會透露給其他Etriplay用戶</p>
<div class="form-group">
  <label for="eml">信箱</label>
  <input type="text" class="form-control" id="eml" value="{{$user->member_email}}">
</div>
<p>我們不會透露給其他Etriplay用戶</p>
<div class="form-group">
  <label for="bir">生日</label>
  <input type="text" class="form-control" id="bir" value="{{$user->member_birth}}">
</div>
</div>

<script>
    $("#userContain").show();
     var user = {!! json_encode( $user ) !!};
     $("#memberName").html(user.member_firstname + ' ' +  user.member_lastname);

</script>

@endsection



