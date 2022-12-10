@extends('main')
@section('title','Inicio')
@section('content')

    <link rel="stylesheet" href="style/menuInicio.css">
    <div class="container-fluid mt-2">

        <div class="row pt-5">

            <div class="col-2">
                <a href="/cons-catequese">
                    <div class='card bg-dark'>
                    
                    <img class="img-thumbnail card-img-top bg-light" src="img/aula.jpg"  alt="">

                    <div class="card-body">
                            <p"><strong>Encontro de catequese mais recente: </strong>
                                {{$encontros->descricao}}
                            </p>
                        </div>
                    </div>
                </a>
            </div>

            
            <div class="col-2">

                <a href="/cons-dizimista">
                    <div class='card bg-dark'>
                        
                        <img class="card-img-top bg-light " src="img/dinheiro.jpg" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Maior quantidade de dizimo doada: R${{$dizimo}}</h6>
                        </div>
                        
                    </div>
                </a>

            </div>


            <div class="col-2">

                <a href="/doacoes">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/doacao.jpg" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Analisar Doações</p>
                        </div>
                    </div>
                    </div>
                </a>




            <div class="col-2">

                <a href="/cons-eventos">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/calendario.jpg" alt="">
                        
                        <div class="card-body">
                            <h6 class="card-title">Consultar eventos</p>
                        </div>
                            
                        
                    </div>
                </a>

            </div>

            
            <div class="col-2">

                <a href="/cons-contas">
                    <div class='card bg-dark'>
                        <img class="card-img-top bg-light " src="img/contas.jpg" alt="">
                                
                        <div class="card-body">
                            <h6 class="card-title">Verificar contas</p>
                        </div>
                    </div>
                </a>

            </div>


        </div>
    </div>

    
@endsection