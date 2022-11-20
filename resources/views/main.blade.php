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
        <nav class="navbar navbar-expand-lg fixed-top"  data-aos="fade-down" data-aos-duration="1000">
        <ul class="navbar-nav ">
            <li class="nav-item" >
                <a class="nav-link" href="/" >Inicio</a> 
            </li>
       

            <li class="nav-item" >
                <a class="nav-link" href="/cons-catequese">Catequese</a>
            </li>

            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Dizimo
            </a>
                <div class="dropdown-menu text-white">
                        <a class="nav-link" href="/cad-dizimista">Cadastrar</a>
                        <a  class="nav-link" href="/cons-dizimista">Consultar</a>
                </div>
            </li>

            <li class="nav-item" >
                <a class="nav-link" href="/doacoes">Doações</a>
            </li>

            
            <li class="nav-item" >
                <a class="nav-link" href="/cons-contas">Contas</a>
            </li>
            <li class="nav-item" >
                <a class="nav-link"href="/cons-eventos">Eventos</a>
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
    
        
        @yield('content')
    
        <div id="app">
        </div>
        
        
        @vite('resources/js/app.js')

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