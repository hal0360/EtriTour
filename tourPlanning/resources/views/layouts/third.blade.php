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

            .imgButton:hover {
                cursor: pointer;
            }

            .navbar-default {
                border-color: transparent;}

            .navbar {
                background-color: #fff;
                border-bottom: 1px solid black;
            }

            .navbar-nav li a {
                padding:0 15px;
                line-height:70px;    
                font-weight: bold;
                color: rgba(96, 96, 96, 0.87) !important; 
            }
            .navbar-header a {
                padding:0 15px;
                line-height:70px;    
                font-weight: bold;
                color: rgba(96, 96, 96, 0.87) !important; 
            }
            .navbar-header button {
                margin-top: 12px;

            }
            .dropdown-menu li a {
                line-height:40px;    
                font-weight: bold;
                color: #000 !important; 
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
            #userMenuA:hover{
                text-decoration: none;
            }
            #userMenuA:focus{
                text-decoration: none;
            }
        </style>

    </head>

    <body style="background: #f4f4f4">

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
        
        <div id="userMenu" class="dropdown">
            <a id="userMenuA" href="#" data-toggle="dropdown">
                <img src="{{ config('url.storage') . 'public/img/user.png' }}" style="width: 50px; height: 50px; border-radius: 25px;" />
                <span class="glyphicon glyphicon-menu-down"></span>
            </a>

            <ul class="dropdown-menu dropdown-menu-right">
                <li><a href="#">個人資訊</a></li>
                <li><a href="{{ url('plan') }}">我的行程</a></li>
                <li><a href="#">我的收藏</a></li>
                <li><a href="#">帳號設定</a></li>
               <li><a href="#" onclick="logout()">登出</a></li>
                    @if( Session::get('role') == 2 )
                        <li><a href="{{ url('place/create') }}">Add place</a></li>
                        <li><a href="{{ url('country/1') }}">Add city</a></li>
                        <li><a href="{{ url('admin') }}">Plans to display</a></li>
                    @endif
            </ul>
        </div>

        <div class="container" id="scoped-content" align="center">
            @yield('content')
        </div>

        <br><br>

        <footer class="container-fluid text-center">
            <p>2017-2018 Etriplay all right reserved</p>
        </footer>
        
         <form id="logoutForm" action="https://test.etriplay.com/etriplay/public/logout" method="post"></form>

        <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDAV6ddqNtcXEMKNGy--VfFUxTKc8ynl5A&libraries=places&language=zh-TW&callback=initMap"></script>    
        <script>
            function logout(){
                $('#logoutForm').submit();
            }
        </script>
        
    </body>
</html>
