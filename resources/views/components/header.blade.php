<aside class="d-block pr-1 position-fixed p-3 text-white bg-dark" style="width: 250px; height:100%">
    {{-- class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark  " --}}

    <ul class=" nav nav-pills" id="sidebar-options">

        <li class="nav-item mt-2 mb-5 ">

            <a class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none
            navbar-brand pr-5" href="/">
                <img src="/img/login.jpg" class="pr-1" id="logo-header" alt="">
                SSAP
            </a>
        </li>

        
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="mb-5">

                <li class="nav-item">
                    <a href="/cons-catequese" class="nav-link " aria-current="page">
                        <img src="/img/ensino.png" class="pr-1" alt="">
                        Catequese
                    </a>
                </li>
                
                <li class="nav-item">

                    <a href="#" class="nav-link bg-dark" id="dropdownDizimo2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="/img/dinheiro.jpg" class="pr-1" alt="">Dizimo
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
                <a href="/cons-eventos" class="nav-link text-white mr-5">
                    <img src="/img/calendario.jpg" class="pr-1" alt="">
                    Eventos
                </a>
            </li>
        </div>
        <li class=>
            <div class="dropdown mt-5 ">
                <a href="#" class="nav-link d-flex flex-reverse align-items-center text-white text-decoration-none dropdown-toggle bg-dark" id="dropdownUser2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <img src="/img/user.jpg" class="pr-1" alt="" width="15px" height="15px">
                    <h6 class="ml-2">Usuário: <strong>{{Auth::user()->name }}</strong></h6>
                </a>
                <div class="dropdown-menu text-small bg-dark" aria-labelledby="dropdownUser2">
                    <a class="dropdown-item text-white bg-dark" href="/registrar">Registrar Usuários</a>
                    <!-- <hr class="dropdown-divider"> -->
                    <form action="/logout" method="post">
                        @csrf
                        <a href="/logout" class="dropdown-item text-white bg-dark" onclick="event.preventDefault();
                            this.closest('form').submit();">Sair</a>
                    </form>
                </div>
            </div>
        </li>
    </ul>
        
</aside>
