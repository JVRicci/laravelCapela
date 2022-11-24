@extends('main')
@section('title','Inicio')
@section('content')

    <link rel="stylesheet" href="style/menuInicio.css">
    <div class="container-fluid">
        <div class="row ">
            <h1>Olá <strong class="font-white">{{Auth::user()->name }}</strong>, o que você deseja fazer hoje?</h1>
        </div>

        <div class="row">

            <div class="col-2">
                <a href="/cons-catequese">
                    <div class='card bg-dark'>
                    
                    <img class="card-img-top bg-light " src="img/icons8-aula-80.png"  alt="">

                    <div class="card-body">

                            <h6 class="card-title">Catequese</h6>
                            <p class="card-text">Pesquisar turmas</p>
                        </div>
                    </div>
                </a>
            </div>

            
            <div class="col-2">

                <a href="/cons-dizimista">
                    <div class='card bg-dark'>
                        
                        <img class="card-img-top bg-light " src="img/icons8-dinheiro-80.png" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Dizimos</h6>
                            <p class="card-text">Ver dizimistas</p>
                        </div>
                        
                    </div>
                </a>

            </div>


            <div class="col-2">

                <a href="/doacoes">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/icons8-bem-estar-96.png" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Doações</h6>
                            <p class="card-text">Analisar Doações</p>
                        </div>
                    </div>
                    </div>
                </a>




            <div class="col-2">

                <a href="/cons-eventos">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/icons8-new-year-calendar-96.png" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Eventos</h6>
                            <p class="card-text">Consultar eventos</p>
                        </div>
                            
                        
                    </div>
                </a>

            </div>

            
            <div class="col-2">

                <a href="/cons-contas">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/contas.png" alt="">
                                
                        <div class="card-body">
                            <h6 class="card-title">Contas</h6>
                            <p class="card-text">Verificar contas</p>
                        </div>
                    </div>
                </a>

            </div>
            <div class="col-4">

            

            </div>


        </div>
    </div>

    
@endsection