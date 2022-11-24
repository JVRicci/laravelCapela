<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel='stylesheet'
    href='https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css'
    integrity='sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T'
    crossorigin='anonymous'/>
 
    <link rel='stylesheet' href='style/main.css'>
</head>
<body>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script> 
    
    <header class="nav-list" >
        @auth
        <nav class="navbar navbar-expand-lg fixed-top"   data-aos-duration="1000">
        <ul class="navbar-nav ">
            <li class="nav-item" >
                <a class="navbar-brand" href="/" >SSAP</a> 
            </li>
       

        
            <span id="user-opt">
                <li class="nav-item " >
                    
                    <a class="nav-link" href="/registrar">Registrar Usuários</a>
                </li>

                <li class="nav-item">

                    <a class="nav-link" href="">{{ Auth::user()->name }}</a>
                    
                </li>
                <li id="nav-item">
                                    
                    <form action="/logout" method="post">
                        @csrf
                            <a href="/logout" class="nav-link" onclick="event.preventDefault();
                            this.closest('form').submit();">Sair</a>
                    </form>
                </li>
            </span>
        </ul>

        
        
        </nav>
            
        
        @endauth

    
        
        @guest

        <div class="bg-dark">
            <a href="{{ route('login') }}" id='link_login'>Logar</a>
        </div>
        
        @endguest
        
        
    </header>

    @auth

         <div class="row" id="div-content">
        <!-- area de testes -->
        <div class="col-2 p-3 text-white bg-dark" id="sidebar">
            <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
            <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"></use></svg>
            <span class="fs-4">Inicio</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
            
            <li class="nav-item">
                <a href="/cons-catequese" class="nav-link " aria-current="page">
                <svg class="bi me-2" width="16" height="16"><use xlink:href="#home"></use></svg>
                Catequese
                </a>
            </li>
            <li>
                <a href="/cons-dizimista" class="nav-link text-white">
                <svg class="bi me-2" width="16" height="16"><use xlink:href="#speedometer2"></use></svg>
                Dizimista
                </a>
            </li>
            <li>
                <a href="/doacoes" class="nav-link text-white">
                <svg class="bi me-2" width="16" height="16"><use xlink:href="#table"></use></svg>
                Doações
                </a>
            </li>
            <li>
                <a href="/cons-contas" class="nav-link text-white">
                <svg class="bi me-2" width="16" height="16"><use xlink:href="#grid"></use></svg>
                Contas
                </a>
            </li>
            <li>
                <a href="/cons-eventos" class="nav-link text-white">
                <svg class="bi me-2" width="16" height="16"><use xlink:href="#grid"></use></svg>
                Eventos
                </a>
            </li>
            </ul>
            <hr>
            <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                <!-- <img src="https://github.com/mdo.png" alt="" width="32" height="32" class="rounded-circle me-2"> -->
                <h6 class="ml-2">Usuário: <strong>{{Auth::user()->name }}</strong></h6>
            </a>
            <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
                <li><a class="dropdown-item" href="#">New project...</a></li>
                <li><a class="dropdown-item" href="#">Settings</a></li>
                <li><a class="dropdown-item" href="#">Profile</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="#">Sign out</a></li>
            </ul>
            </div>
        </div>

        <!-- fim da area de testes -->
        <div class="col-10 ">
            <div id="app"></div>
            @yield('content')
            
            @vite('resources/js/app.js')
        </div>
        
        
       
        </div>
    @endauth
    <script href="{{ asset ('js/jquery-2.1.3.min.js') }}" type="text/javascript"></script>
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
     

    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>
    
</body>
</html>