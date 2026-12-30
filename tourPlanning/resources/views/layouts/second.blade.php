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
        <link href = "{{ asset('css/bootstrap-clockpicker.min.css') }}" rel = "stylesheet">

        <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
        <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

        <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
        <script src="{{ asset('js/google.js') }}"></script> 
        <script src="{{ asset('js/bootstrap-clockpicker.min.js') }}"></script> 
        <script src="{{ asset('js/moment.min.js') }}"></script> 

        <style>

            .unSelectableTxt {
                -webkit-touch-callout: none;
                -webkit-user-select: none;
                -khtml-user-select: none;
                -moz-user-select: none;
                -ms-user-select: none;
                user-select: none;
            }

            body{
                background-size: cover;
                background-repeat: no-repeat;
                font-family: Microsoft YaHei, SimSun !important;
            }

            .imgButton:hover {
                cursor: pointer;
            }

            .dropdown-menu li a {
                line-height:40px;    
                font-weight: bold;
                color: #000 !important; 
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

            #mapMode {
                width: 450px;
                height: 60px;
                border-radius: 30px;
                box-shadow: 1px 1px 2px 2px rgba(116, 116, 116, 0.5);
                background-color: rgba(255, 255, 255, 0.3);        
                font-size: 200%;
                font-weight: bold;
                 overflow: hidden;
 cursor: pointer;
            }

            #leftMapMode{
                width: 50%;
                height: 100%;
                float: left;
                background: #50e3c2;
            }

            #rightMapMode{
                width: 100%;
                height: 100%;
                background: #f7f7f7;
            }

            #homeIcon{
                position: absolute;
                left: 30px;
                top: 2px;

            }

            @media (max-width: 768px) {
                #homeIcon{
                    display: none;
                }

                #mapMode{
                    width: 300px;
                    height: 50px;
                    border-radius: 25px;
                    font-size: 170%;
                    float: left;
                    margin-left: 10px;
                }

            }
            
            .logA{
                 text-decoration: none !important;
                 color: white;
                 font-size: 150%;
                 padding-top: 10px;
            }

            #userMenuA:hover{
                text-decoration: none;
            }
            #userMenuA:focus{
                text-decoration: none;
            }
        </style>

    </head>

    <body background="{{ config('url.storage') . 'public/img/wallpaper.png' }}">

        <br>
        <div class="container" align="center" style="position: relative; width: 100%;">

            <a id="homeIcon" href="{{ url('/') }}">
                <img src="{{ config('url.storage') . 'public/img/Etriplay.png' }}" width="130" height="38">
            </a>

            <div id="mapMode">
                <div id="leftMapMode" onclick="standardMode()" >
                    <div style="padding-top:6px;">
                        <img id="standardIcon" src="{{ config('url.img') . 'standardBlack.png'}}" style='vertical-align:middle; display:inline;' width="35" height="35"/>
                        <h3 id="standardText" style="color: black; vertical-align:middle; display:inline; margin-left: 5px;">點選模式</h3>
                    </div>
                </div>
                <div id="rightMapMode" onclick="mapMode()" >
                    <div style="padding-top:6px;">
                        <img id="mapIcon" src="{{ config('url.img') . 'mapGreen.png'}}" style='vertical-align:middle; display:inline;' width="35" height="35"/>
                        <h3 id="mapText" style="color: #50e3c2; vertical-align:middle; display:inline;margin-left: 5px;">地圖模式</h3>
                    </div>
                </div>
            </div>

            @if( Session::get('role') != 0 )
            <div id="userMenu" class="dropdown" style="position: absolute; right: 30px; top: 2px;">
                <a id="userMenuA" href="#" data-toggle="dropdown">
                    <img src="{{ config('url.storage') . 'public/img/user.png' }}" style="width: 50px; height: 50px; border-radius: 25px;" />
                    <span class="glyphicon glyphicon-menu-down"></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-right">
                    <li><a href="#">個人資訊</a></li>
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
            <a class="logA" id="userMenu" href="https://test.etriplay.com/etriplay/public/login" style="position: absolute; right: 30px; top: 2px;">登入</a>
             @endif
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
