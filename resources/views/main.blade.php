<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script> --}}
    
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css' integrity='sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T' crossorigin='anonymous' />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script>

    <link rel='stylesheet' href='../style/main.css'>
    @stack('head')
</head>

<body >


    @guest

    <div class="bg-dark">
        <strong class="text-light">Você não está autenticado</strong>
        <a href="{{ route('login') }}" id='link_login'>Logar</a>
    </div>

    @endguest


    @auth

    <div class="row">
        
        <div class="col-2 ">    
            @include('components.header')
        </div>
        
        <div class="col-9 mx-5 ml-5 mt-5 container justify-content-center pb-lg-5">
            
            @yield('content')
            
            {{-- @vite('resources/js/app.js') --}}
            
        </div>

    </div>

    
    @include('components.scripts')
    
    @endauth

</body>

</html>