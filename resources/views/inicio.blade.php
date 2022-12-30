@extends('main')
@section('title','Inicio')
@section('content')

<link rel="stylesheet" href="style/menuInicio.css">
<div class="container-fluid mt-2">

    <div class="row pt-5">

        <div class="col-4">
            <a href="/cons-catequese">
                <div class='card bg-dark'>


                    <div class="card-body">
                        <h6><strong>Encontro de catequese mais recente: </strong><br>
                            {{$encontros->descricao}}
                        </h6>
                    </div>
                </div>
            </a>
        </div>


        <div class="col-4">

            <a href="/cons-dizimista">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong> Maior quantidade de dizimo doada: </strong> R${{$dizimo}}</h6>
                    </div>

                </div>
            </a>

        </div>


        <div class="col-4">

            <a href="/doacoes">
                <div class='card bg-dark'>

                    <div class="card-body">
                        <h6 class="card-title"> <strong> Analisar Doações </strong></h6>
                    </div>
                </div>
        </div>
        </a>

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
                        <h6 class="card-title"> <strong>Verificar contas</strong> </p>
                    </div>
                </div>
            </a>

        </div>


    </div>
</div>


@endsection