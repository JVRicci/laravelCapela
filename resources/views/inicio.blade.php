@extends('main')
@section('title','Inicio')
@section('content')

<div class="container-fluid mt-2">


    <div class="row pt-5">

        <div class="col-4">
            <a href="/cons-catequese">
                <div class='card bg-dark'>
                    

                    <div class="card-body">
                        <div class="card-title">
                            <h6>
                                <strong>Encontro de catequese mais recente: </strong>
                            </h6>
                        </div>
                        <div class="card-text">
                            
                            {{$encontros->descricao}} da turma

                            @foreach($turma as $t)
                                {{$t->formacao}}
                            @endforeach
                        </div>

                    </div>
                </div>
            </a>
        </div>


        <div class="col-4">

            <a href="/cons-dizimista">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong> Maior quantidade de dizimo doada: </strong></h6>
                        <div class="card-text">
                        R${{$dizimo}} por {{$dizimista}}
                        </div>
                    </div>

                </div>
            </a>

        </div>


        <div class="col-4">

            <a href="/doacoes">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong> Quem mais doou? </strong></h6>
                        <div class="card-text">
                            
                            {{$doador}}
                            com  {{$qtdDoacoes}} doações
                        </div>
                    </div>
                </div>
            </a>
        </div>

    </div>
    <div class="row pt-5">


        <div class="col-4">

            <a href="/cons-eventos">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong> Consultar eventos </strong></h6>
                    </div>


                </div>
            </a>

        </div>


        <div class="col-4">

            <a href="/cons-contas">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong>Verificar contas</strong> </h6>
                    </div>
                </div>
            </a>

        </div>

    </div>


</div>


@endsection