<!DOCTYPE html>
<?php
header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=30");
header('Cache-Control: post-check=0, pre-check=0', FALSE);
header('Pragma: no-cache');
?>
<html lang="{{ app()->getLocale() }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">

        <link href = "https://code.jquery.com/ui/1.12.1/themes/ui-lightness/jquery-ui.css" rel = "stylesheet">
        <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>

        <script src="{{ asset('js/google.js') }}"></script>

        <style>
            
            .unSelectableTxt {
                -webkit-touch-callout: none;
                -webkit-user-select: none;
                -khtml-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
            }
            
            .headImg {
                position: relative;
                background-repeat: no-repeat;
                background-size: cover;
                width:90%;
                padding-top:70%; 
                border-radius: 15px;
            }

            .countryImg {
                width: 100% !important;
                height: auto;
            }

            .navbar-default {
                border-color: transparent;}

            .navbar {

                background-color: rgba(0,0,0,0.0);
            }

            footer {
                background-color: #f2f2f2;
                padding: 25px;
            }

            #banner {
                background-image: url('https://test.etriplay.com/tourPlanning/storage/app/public/img/banner.png');
                background-repeat: no-repeat;
                height: 280px;
                background-size: cover;

            }

            .navbar-nav li a {
                padding:0 15px;
                line-height:70px;    
                font-weight: bold;
                color: #fff !important; 
            }
            
            .navbar-header a {
                padding:0 15px;
                line-height:70px;    
                font-weight: bold;
                color: #fff !important; 
            }
            
            .navbar-header button {
                margin-top: 12px;

            }
            .dropdown-menu li a {
                line-height:40px;    
                font-weight: bold;
                color: #000 !important; 
            }

            #bannerTitle {
                font-size: 45px;
                font-weight: bold;
                color: #fff; 
            }

            #startButton {
                width: 450px;
                height: 60px;
                background: #1fd6a1;
                border-radius: 30px;
                text-align: center;
                color: white;
                font-size: 200%;
                padding-top: 10px;
            }
            
             @media (max-width: 768px) {
                .navbar{
                    background-color: rgba(0,0,0,0.6);
                }
                
                #bannerTitle {
                    font-size: 30px;
                    font-weight: bold;
                    color: #fff; 
                }
                
                #startButton {
                    width: 330px;
                    height: 45px;
                    background: #1fd6a1;
                    border-radius: 22.5px;
                    text-align: center;
                    color: white;
                    font-size: 150%;
                    padding-top: 5px;
                }
            }           
      
            #userMenu{
                position: absolute;
                right: 100px;
                top: 11px;
            }
                                 
            .logA{
                 text-decoration: none !important;
                 color: white;
                 font-size: 150%;
                 padding-top: 10px;
            }
            
            body{
                font-family: Microsoft YaHei, SimSun !important;
            }
            
            ::-webkit-scrollbar {
                width: 14px;
            }
            ::-webkit-scrollbar-track {
                background: white;
                border-radius: 7px;
            }
            ::-webkit-scrollbar-thumb {
                background: grey; 
                border-radius: 7px;
            }
            ::-webkit-scrollbar-thumb:hover {
                background: #b30000; 
            }
            
            .inner-addon { 
                position: relative; 
                width: 400px;
            }

            .inner-addon .glyphicon {
                position: absolute;
                top: 15px;
                right: 15px;
                font-size: 20px;
            }
            
            .glyphicon:hover {
                cursor: pointer;
            }

            .inner-addon input { padding-right: 30px; }
            
            #searchInput{
                width: 100%;
                -webkit-box-shadow: inset 2px 2px 2px 0px #404040;
                -moz-box-shadow: inset 2px 2px 2px 0px #404040;
                box-shadow: inset 2px 2px 2px 0px #404040;
                height: 50px;
               border-radius: 25px;
               font-size: 120%;
               background: white;
               padding-left: 20px;
           }
           
           #userMenuA:hover{
                text-decoration: none;
            }
            #userMenuA:focus{
                text-decoration: none;
            }
    
        </style>

    </head>

    <body style="background: #fff">

        <div id="banner">

            <nav class="navbar navbar-default">
                <div class="container-fluid">
                    <div class="navbar-header">
                        <button style="margin-top: 17px;" type="button" class="navbar-toggle" data-toggle="collapse" data-target="#collaNavbar">
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                            <span class="icon-bar"></span>
                        </button>
                        <a href="{{ url('/') }}">
                            <img src="{{ config('url.storage') . 'public/img/Etriplay.png' }}" width="130" height="38">
                        </a>
                    </div>
                    <div class="collapse navbar-collapse" id="collaNavbar">
                        <ul class="nav navbar-nav">
                            <li><a href="{{ url('/') }}">行程規劃</a></li>          
                            <li><a href="#">App下載</a></li>
                            <li><a href="#">關於我們</a></li>                 
                        </ul>                       
                    </div>
                </div>             
            </nav>

            @if( Session::get('role') != 0 )
            <div id="userMenu" class="dropdown">
                <a id="userMenuA" href="#" data-toggle="dropdown">
                    <img src="{{ config('url.storage') . 'public/img/user.png' }}" style="width: 50px; height: 50px; border-radius: 25px;" />
                    <span class="glyphicon glyphicon-menu-down"></span>
                </a>

                <ul class="dropdown-menu dropdown-menu-right">
                    <li><a href="{{ url('profile') }}">個人資訊</a></li>
                    <li><a href="{{ url('plan') }}">我的行程</a></li>
                    <li><a href="{{ url('collect') }}">我的收藏</a></li>
                    <li><a href="#">帳號設定</a></li>
                    <li><a href="#" onclick="logout()">登出</a></li>
                    @if( Session::get('role') == 2 )
                        <li><a href="{{ url('place/create') }}">Add place</a></li>
                        <li><a href="{{ url('country/1') }}">Add city</a></li>
                        <li><a href="{{ url('admin') }}">Plans to display</a></li>
                    @endif
                </ul>
                
            </div>
            @else
            <a class="logA" id="userMenu" href="https://test.etriplay.com/etriplay/public/login">登入</a>
            @endif
            
            <div id="mainContain" class="container" align="center">
                <p id="bannerTitle">這次想到哪個城市探索？</p>
                <br>
                
                <div id="citySearchBox" class="inner-addon right-addon">
                    <i class="glyphicon glyphicon-search" onclick="searchClicked()"></i>
                    <input autocomplete="off" class="form-control" id="searchInput" type="text" placeholder="輸入一個你想去的城市吧" />
                </div>
                       
                <a href="{{ url('select', 1) }}" id="startButton" class="btn">我想出發</a>
            </div>
            
            <div id="userContain" style="display: none;" class="container" align="center">
                <img src="{{ config('url.storage') . 'public/img/user.png'}}" width="110" height="110"/>
                <h4 id="memberName"></h4>
            </div>

        </div>

        <br>   
            
        <div class="container" id="scoped-content" align="center">
            @yield('content')
        </div>

        <br><br>
        
        <form id="logoutForm" action="https://test.etriplay.com/etriplay/public/logout" method="post"></form>

        <footer class="container-fluid text-center">
            <p>2017-2018 Etriplay all right reserved</p>
        </footer>

        <script>
            $('#collaNavbar').on('hidden.bs.collapse', function () {
                $('#bannerTitle').show();
                $('#startButton').show();
            });
            $('#collaNavbar').on('show.bs.collapse', function () {
                $('#bannerTitle').hide();
                $('#startButton').hide();
            });
            
            function logout(){
                $('#logoutForm').submit();
            }
        </script>

        
        
        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDAV6ddqNtcXEMKNGy--VfFUxTKc8ynl5A&libraries=places&language=zh-TW&callback=initMap"></script>    

    </body>
</html>
