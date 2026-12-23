<?php $general_setting = DB::table('general_settings')->find(1); ?>
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Zakaria Shoeb">
    <meta name="description" content="">
    <meta name="keywords" content="Zakaria Shoeb, Favicon Info Systems" />
    
    
    <!--
    
    This is for Bismillah Tiles Agency
    
    Made By Zakaria Shoeb
    
    email: shoeb.tnr@gmail.com
    email: shoeb.sssp@yahoo.com

    __________         __                    .__            _________.__                     ___.    
    \____    /_____   |  | _______   _______ |__|_____     /   _____/|  |__    ____    ____  \_ |__  
      /     / \__  \  |  |/ /\__  \  \_  __ \|  |\__  \    \_____  \ |  |  \  /  _ \ _/ __ \  | __ \ 
     /     /_  / __ \_|    <  / __ \_ |  | \/|  | / __ \_  /        \|   Y  \(  <_> )\  ___/  | \_\ \
    /_______ \(____  /|__|_ \(____  / |__|   |__|(____  / /_______  /|___|  / \____/  \___  > |___  /
            \/     \/      \/     \/                  \/          \/      \/              \/      \/ 

    
    -->
    <title>POS with Inventory</title>

    <!-- Scripts -->
    <script src="{{ asset('public/js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('public/css/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo asset('public/css/custom.css') ?>" type="text/css">
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}" style="color: #7c5cc4; font-size: 18px; font-weight: bold;">
                    Home
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Left Side Of Navbar -->
                    <ul class="navbar-nav mr-auto">

                    </ul>

                    <!-- Right Side Of Navbar -->
                    <ul class="navbar-nav ml-auto">
                        <!-- Authentication Links -->
                        @guest
                            <li><a class="nav-link" href="{{ route('login') }}" style="color: #7c5cc4;">{{ __('Login') }}</a></li>
                            <li><a class="nav-link" href="{{ route('register') }}" style="color: #7c5cc4;">{{ __('Register') }}</a></li>
                        @else
                            <li class="nav-item dropdown">
                                <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre style="color: #7c5cc4;">
                                    {{ Auth::user()->name }} <span class="caret"></span>
                                </a>

                                <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                        {{ __('Logout') }}
                                    </a>

                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                        @csrf
                                    </form>
                                </div>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>
</body>
</html>
<script type="text/javascript">
    

</script>
