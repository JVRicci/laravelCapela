<header class="d-flex flex-row p-3 text-white bg-dark   justify-content-around">

    <div class="sticky-top">
        <ul class="nav nav-pills mb-auto pr-1" id="sidebar-options">

            <li class="nav-item mr-5">

                <a class="navbar-brand pr-5" href="/">
                    {{-- <img src="/img/login.jpg" class="pr-1" id="logo-header" alt=""> --}}
                    SSAP</a>
            </li>

            <li class="nav-item ml-5">
                <a href="/cons-catequese" class="nav-link " aria-current="page">
                    {{-- <img src="/img/aula.jpg" class="pr-1" alt=""> --}}
                    Catequese
                </a>
            </li>

            <li class="nav-item">

                <a href="#" class="nav-link" id="dropdownDizimo2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    {{-- <img src="/img/dinheiro.jpg" class="pr-1" alt="">Dizimo --}}
                </a>


                <div class="dropdown-menu bg-dark text-small" id="dropdown-diz" aria-labelledby="dropdownDizimo2">
                    <a class="dropdown-item bg-dark text-white text-sm" href="/cad-dizimista">
                        Registrar
                    </a>

                    <a href="/cons-dizimista" class="dropdown-item bg-dark text-white">
                        Consulta
                    </a>
                </div>
            </li>
            <li>
                <a href="/doacoes" class="nav-link text-white">
                    {{-- <img src="/img/doacao.jpg" class="pr-1" alt=""> --}}
                    Doações
                </a>
            </li>
            <li>
                <a href="/cons-contas" class="nav-link text-white">
                    {{-- <img src="/img/contas.jpg" class="pr-1" alt=""> --}}
                    Contas
                </a>
            </li>
            <li>
                <a href="/cons-eventos" class="nav-link text-white mr-5">
                    {{-- <img src="/img/calendario.jpg" class="pr-1" alt=""> --}}
                    Eventos
                </a>
            </li>
            <li class=>
                <div class="dropdown  ml-5">
                    <a href="#" class="nav-link d-flex flex-reverse align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        {{-- <img src="/img/user.jpg" class="pr-1" alt=""> --}}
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
            </li>
        </ul>
        
    </div>
</header>
