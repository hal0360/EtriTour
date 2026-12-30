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

        <style>

            #adminHead {
                width: 100%;
                height: 130px;
                line-height: 140px;
                text-align: center;
                background: black;
                color: white;
                font-size: 500%
            }

        </style>

    </head>

    <body>

        <div id="adminHead">
            Admin Panel
        </div>

        <br><br>
        <div class="container" id="scoped-content" align="center">
            @yield('content')
        </div>
        <br><br>

    </body>
</html>


