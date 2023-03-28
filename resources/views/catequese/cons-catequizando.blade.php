@extends('main')
@section('title','Catequizando')
@section('content')

<link rel='stylesheet' href='../style/main.css'>
<link rel='stylesheet' href='../style/catequese/cons-catequizando.css'>


    <div class="row mt-3 pt-4 justify-content-around">
        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded '>
            
            <legend>{{$catequizando->nomec}}</legend>
            <table class='table table-dark table-borderless table-sm'>
                <tr >
                    <td>Data de Nascimento </td>
                    <td >{{$catequizando->nascimentoc}}</td>
                </tr>
                <tr >
                    <td>Turma atual</td>
                    <td>Ano 1</td>
                </tr>
            </table>
        </fieldset>

        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded '>
            
            <legend>Faltas</legend>
            <table class='table table-dark table-borderless table-sm'>
                <tr >
                    <td>Missa </td>
                    <td >{{$soma->faltaEncontro}}</td>
                </tr>
                <tr >
                    <td>Catequese:  </td>
                    <td >{{$soma->faltaMissa}}</td>
                </tr>
            </table>
        </fieldset>

        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded justify-content-around'>
            
            <legend>Controles</legend>
            <div class="row p-3 justify-content-md-around ">
                <button class="btn btn-warning " data-toggle="modal" data-target="#consulta-faltas-modal">
                    Carregar Faltas
                </button>
                <button class="btn btn-danger " data-toggle="modal" data-target="#deletar-modal">
                    Deletar
                </button>
            </div>
        </fieldset>
    </div>
    
    <div class="row mt-3 justify-content-around">
            
            <fieldset class="bg-dark text-light mx-3 w-25 p-2 rounded " >
                <legend>Responsável</legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <tr>
                        <td>Nome </td>
                        <td>{{$catequizando->nomer}}</td>
                    </tr>
                    <tr>
                        <td>Nascimento </td>
                        <td>{{$catequizando->nascimentor}}</td>
                    </tr>
                    <tr>
                        <td>Casamento </td>
                        <td>{{$catequizando->casamento}}</td>
                    </tr>
                    </tr>
                    <tr>
                        <td>Padrinho </td>
                        <td>{{$catequizando->padrinho}}</td>
                    </tr>
                    <tr>
                        <td>Madrinha </td>
                        <td>{{$catequizando->madrinha}}</td>
                    </tr>
                </table>
            </fieldset>
            
            <fieldset class="bg-dark text-light mx-3 w-25 p-2 rounded ">
                <legend>Logradouro</legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <tr>
                        <td>Endereço </td>
                        <td>{{$catequizando->endereco}}</td>
                    </tr>
                    <tr>
                        <td>CEP </td>
                        <td>{{$catequizando->cep}}</td>
                    </tr>
                    <tr>
                        <td>Número </td>
                        <td>{{$catequizando->numero}}</td>
                    </tr>
                    <tr>
                        <td>Cidade: </td>
                        <td>{{$catequizando->cidade}}</td>
                    </tr>
                    <tr>
                        <td>Bairro </td>
                        <td>{{$catequizando->bairro}}</td>
                    </tr>
                    <tr>
                        <td>Estado </td>
                        <td>{{$catequizando->uf}}</td>
                    </tr>
                </table>
            </fieldset>
            <fieldset class="bg-dark text-light mx-3 w-25 p-2 rounded ">
                <legend>Contato</legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <tr>
                        <td>Telefone </td>
                        <td>{{$catequizando->telefone}}</td>
                    </tr>
                    <tr>
                        <td>Celular </td>
                        <td>{{$catequizando->celular}}</td>
                    </tr>
                    <tr>
                        <td>Email </td>
                        <td>{{$catequizando->email}}</td>
                    </tr>
                </table>
            </fieldset>

        
    </div>

@include('catequese.components.modals-cons-catequizando')
    
@endsection
