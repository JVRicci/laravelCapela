<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title')</title>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/css/bootstrap.min.css' integrity='sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T' crossorigin='anonymous' />

    <link rel='stylesheet' href='style/main.css'>
</head>

<body>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script>


    @guest

    <div class="bg-dark">
        <a href="{{ route('login') }}" id='link_login'>Logar</a>
    </div>

    @endguest


    @auth

    <div class="container-fluid">

        <div class="row " id="div-content">
            <!-- area de testes -->
            <div class="col-2 p-3 text-white bg-dark" id="sidebar">

                <div class="sticky-top">
                    <ul class="nav nav-pills flex-column mb-auto pr-1" id="sidebar-options">

                        <li class="nav-item">

                            <a class="navbar-brand" href="/">
                                <img src="/img/login.jpg" class="pr-1" id="logo-header" alt="">

                                SSAP</a>
                        </li>

                        <li class="nav-item">
                            <a href="/cons-catequese" class="nav-link " aria-current="page">
                                <img src="/img/aula.jpg" class="pr-1" alt="">
                                Catequese
                            </a>
                        </li>

                        <li class="nav-item">

                            <a href="#" class="nav-link" id="dropdownDizimo2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="/img/dinheiro.jpg" class="pr-1" alt="">Dizimo
                            </a>


                            <div class="dropdown-menu bg-dark text-small" id="dropdown-diz" aria-labelledby="dropdownDizimo2">
                                <a class="dropdown-item bg-dark text-white" href="/cad-dizimista">
                                    Registrar
                                </a>

                                <a href="/cons-dizimista" class="dropdown-item bg-dark text-white">
                                    Consulta
                                </a>
                            </div>
                        </li>
                        <li>
                            <a href="/doacoes" class="nav-link text-white">
                                <img src="/img/doacao.jpg" class="pr-1" alt="">
                                Doações
                            </a>
                        </li>
                        <li>
                            <a href="/cons-contas" class="nav-link text-white">
                                <img src="/img/contas.jpg" class="pr-1" alt="">
                                Contas
                            </a>
                        </li>
                        <li>
                            <a href="/cons-eventos" class="nav-link text-white">
                                <img src="/img/calendario.jpg" class="pr-1" alt="">
                                Eventos
                            </a>
                        </li>
                    </ul>

                    <hr>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <!-- <img src="https://github.com/mdo.jpg" alt="" width="32" height="32" class="rounded-circle me-2"> -->
                            <h6 class="ml-2">Usuário: <strong>{{Auth::user()->name }}</strong></h6>
                        </a>
                        <div class="dropdown-menu text-small" aria-labelledby="dropdownUser2">
                            <a class="dropdown-item text-white" href="/registrar">Registrar Usuários</a>
                            <!-- <hr class="dropdown-divider"> -->
                            <form action="/logout" method="post">
                                @csrf
                                <a href="/logout" class="dropdown-item text-white" onclick="event.preventDefault();
                                    this.closest('form').submit();">Sair</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- fim da area de testes -->
            <div class="col ">
                <div id="app"></div>
                @yield('content')

                @vite('resources/js/app.js')
            </div>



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