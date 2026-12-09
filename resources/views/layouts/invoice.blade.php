<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title> @yield('title') </title>

    <!-- Fonts -->

    <!-- Styles -->
    <link href="{{ asset('css/pdf.css') }}" rel="stylesheet">
    <link rel="icon" href="/favicon.ico?v=2" sizes="48x48">
    <link rel="icon" type="image/png" sizes="32x32" href="/pwa/favicon-32.png?v=2">
</head>

<body>
    <div class="grid-invoice">

        <div class="header">
            <div style="display: inline-block">
                <h1 style="padding: 0px;margin-bottom: -2px">
                    @yield('title')
                </h1>
            </div>
            <div style="display: inline-block">
                <img src=@yield('image-top') width="70px" height="70px">
            </div>
        </div>



        <div class="main">
            @yield('main')
        </div>
    </div>
</body>

</html>
