<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laskutus</title>

    <script src="{{ asset('js/app.js') }}" defer></script>

    <link rel='stylesheet' type='text/css' href="{{ URL::to('css/bootstrap.min.css') }}">
    <link rel='stylesheet' type='text/css' href="{{ URL::to('css/style.css') }}">

    <meta name="theme-color" content="#212121" />
</head>
<body onload="referencenumber()">

    @guest

    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>CLS LASKUTUS</h1>
            </div>
        </div>
    </div>

    @else
        @include('layouts.nav')
    @endguest

    
<div class="container">
    @guest
        @include('auth.loginForm')
    @else
        @yield('content')
    @endguest
</div>

</body>
</html>
