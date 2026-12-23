

<!DOCTYPE html>
<html lang="en">


<!-- Mirrored from themeon.net/nifty/v2.9.1/pages-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 14 Aug 2021 07:09:41 GMT -->
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <meta name="author" content="Zakaria Shoeb">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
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


    <!--STYLESHEET-->
    <!--=================================================-->

    <!--Open Sans Font [ OPTIONAL ]-->
    <link href='https://fonts.googleapis.com/css?family=Open+Sans:400,300,600,700' rel='stylesheet' type='text/css'>


    <!--Bootstrap Stylesheet [ REQUIRED ]-->
    <link href="{{asset('public/css/bootstrap.min.css')}}" rel="stylesheet">


    <!--Nifty Stylesheet [ REQUIRED ]-->
    <link href="{{asset('public/css/nifty.min.css')}}" rel="stylesheet">


    <!--Nifty Premium Icon [ DEMONSTRATION ]-->
    <link href="{{asset('public/css/demo/nifty-demo-icons.min.css')}}" rel="stylesheet">


    <!--=================================================-->



    <!--Pace - Page Load Progress Par [OPTIONAL]-->
    <link href="{{asset('public/plugins/pace/pace.min.css')}}" rel="stylesheet">
    <script src="{{asset('public/plugins/pace/pace.min.js')}}"></script>



    <!--Demo [ DEMONSTRATION ]-->
    <link href="{{asset('public/css/demo/nifty-demo.min.css')}}" rel="stylesheet">


    <!--=================================================

    REQUIRED
    You must include this in your project.


    RECOMMENDED
    This category must be included but you may modify which plugins or components which should be included in your project.


    OPTIONAL
    Optional plugins. You may choose whether to include it in your project or not.


    DEMONSTRATION
    This is to be removed, used for demonstration purposes only. This category must not be included in your project.


    SAMPLE
    Some script samples which explain how to initialize plugins or components. This category should not be included in your project.


    Detailed information and more samples can be found in the document.

    =================================================-->

</head>

<!--TIPS-->
<!--You may remove all ID or Class names which contain "demo-", they are only used for demonstration. -->

<body>
<div id="container" class="cls-container">

    <!-- BACKGROUND IMAGE -->
    <!--===================================================-->
    <div id="bg-overlay"></div>


    <!-- LOGIN FORM -->
    <!--===================================================-->
    <div class="cls-content">
        <div class="cls-content-sm panel">
            <div class="panel-body">
                <div class="mar-ver pad-btm">
                    <h1 class="h3">Account Login</h1>
                    <p>Sign In to your account</p>
                </div>
                <form method="POST" action="{{ route('login') }}" id="login-form">
                    @csrf
                    <div class="form-group">
                        @php
                        $warehouses = \App\Warehouse::where('is_active',1)->get();
                        @endphp

                        <select name="warehouse_id" id="warehouse_id" class="form-control">
                            <option value="">Select branch</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{$warehouse->id}}">{{$warehouse->alias_name}}</option>
                            @endforeach
                        </select>
                        @if ($errors->has('warehouse_id'))
                            <p>
                                <strong>{{ $errors->first('warehouse_id') }}</strong>
                            </p>
                        @endif
                    </div>
                    <div class="form-group">
                        <input id="login-username" type="text" name="email" class="form-control" placeholder="Email" autofocus>
                        @if ($errors->has('email'))
                            <p>
                                <strong>{{ $errors->first('email') }}</strong>
                            </p>
                        @endif
                    </div>
                    <div class="form-group">
                        <input id="login-password" type="password" name="password" class="form-control" placeholder="Password">
                        @if ($errors->has('password'))
                            <p>
                                <strong>{{ $errors->first('password') }}</strong>
                            </p>
                        @endif
                    </div>
                    <div class="checkbox pad-btm text-left">
                        <input id="demo-form-checkbox" class="magic-checkbox" type="checkbox">
                        <label for="demo-form-checkbox">Remember me</label>
                    </div>
                    <button class="btn btn-primary btn-lg btn-block" type="submit">Sign In</button>
                </form>
            </div>

        </div>
    </div>
    <!--===================================================-->
</div>
<!--===================================================-->
<!-- END OF CONTAINER -->



<!--JAVASCRIPT-->
<!--=================================================-->

<!--jQuery [ REQUIRED ]-->
<script src="{{asset('public/js/jquery.min.js')}}"></script>


<!--BootstrapJS [ RECOMMENDED ]-->
<script src="{{asset('public/js/bootstrap.min.js')}}"></script>


<!--NiftyJS [ RECOMMENDED ]-->
<script src="{{asset('public/js/nifty.min.js')}}"></script>




<!--=================================================-->

<!--Background Image [ DEMONSTRATION ]-->
<script src="{{asset('public/js/demo/bg-images.js')}}"></script>

</body>

<!-- Mirrored from themeon.net/nifty/v2.9.1/pages-login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 14 Aug 2021 07:09:44 GMT -->
</html>
