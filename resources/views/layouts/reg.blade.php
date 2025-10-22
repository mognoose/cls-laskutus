<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Laskutus</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Styles -->
    <link rel='stylesheet' type='text/css' href="{{ URL::to('css/bootstrap.min.css') }}">
    <link rel='stylesheet' type='text/css' href="{{ URL::to('css/style.css') }}">
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>CLS LASKUTUS</h1>
            </div>
        </div>
    </div>

    
<div class="container">
        @yield('content')
</div>

</body>
</html>
