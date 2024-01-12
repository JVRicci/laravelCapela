@extends('main')
@section('title','Catequizando')
@section('content')


    <div class="mx-5">

        <div class="row justify-content-center align-center">
            
            <fieldset class='col-4 bg-dark text-light mx-3 p-2 rounded  '>
                
                <legend>Catequizando<img src="/img/alterar.png" alt="" width="25px" height="25px" id="alterarDadosImg"
                    data-toggle="modal" data-target="#altera-dados" 
                    style="cursor:pointer"></legend>
                <table class='table table-dark table-borderless table-sm justify-content-between' id="dadosTable">
                        <tr>
                            <td>Nome:</td>
                            <td><strong title="{{$catequizando->nomec}}">{{$catequizando->nomec}} </strong></td>
                        </tr>

                        <tr >
                            <td>Nascimento </td>
                            <td >
                                <b>{{\Carbon\Carbon::parse($catequizando->nascimentoc)->format('d/m/Y')}}</b>
                            </td>
                        </tr>
                        <tr >
                            
                            <td>Turma atual</td>
                            <td>
                                
                                <b>{{$catequizando->turma}}</b>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <button class="btn btn-warning " data-toggle="modal" data-target="#consulta-faltas-modal">
                                    Faltas
                                </button>
                            </td>
                            <td>
                                <button class="btn btn-danger" data-toggle="modal" data-target="#deletar-modal">
                                    Deletar
                                </button>
                            </td>
                        </tr>
                </table>
            </fieldset>

            <fieldset class="col-4 bg-dark text-light mx-3  p-2 rounded" style="overflow-x: scroll;">
                <legend>Contato 
                    <img src="/img/alterar.png" alt="" width="25px" height="25px"
                    data-toggle="modal" data-target="#altera-contato"></legend>
                    <table class="table table-dark table-borderless table-sm justify-content-between">
                            <tr>
                                <td>Telefone </td>
                                <td><b>{{$catequizando->telefone}}</b></td>
                            </tr>
                            <tr>
                                <td>Celular </td>
                                <td><b>{{$catequizando->celular}}</b></td>
                            </tr>
                            <tr>
                                <td>Email </td>
                                <td><b>{{$catequizando->email}}</b></td>
                            </tr>
                    </table>
            </fieldset>
            
        </div>
        
        <div class="row justify-content-center">
            
            <fieldset class="col-4 bg-dark text-light mx-3 p-2 rounded ">
                <legend>Logradouro
                    <img src="/img/alterar.png" alt="" width="25px" height="25px"
                    id="alterarEnderecoImg" data-toggle="modal" data-target="#altera-endereco" >
                    </legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <form action="" id="enderecoForm" method="POST">
                        <tr>
                            <td>Endereço</td>
                            <td>
                                <b>{{$catequizando->endereco}}</b>
                            </td>
                        </tr>
                        <tr>
                            <td>CEP </td>
                            
                            <td>
                                <b>{{$catequizando->cep}}</b>
                            </td>
                        </tr>
                        <tr>
                            <td>Número </td>
                            
                            <td>
                                <b>{{$catequizando->numero}}</b>
                            </td>
                        </tr>
                        <tr>
                            <td>Cidade: </td>
                            <td>
                                <b>{{$catequizando->cidade}}</b>
                            </td>
                        </tr>
                        <tr>
                            <td>Bairro </td>
                            
                            <td>
                                <b>{{$catequizando->bairro}}</b>
                            </td>
                        </tr>
                        <tr>
                            <td>Estado </td>
                            <td>
                                <b>{{$catequizando->uf}}</b>
                            </td>
                        </tr>
                    </form>
                </table>
            </fieldset>

            <fieldset class="col-4 bg-dark text-light mx-3 p-2 rounded " >
                <legend>Responsável 
                    <img src="/img/alterar.png" alt="" width="25px" height="25px" id="alterarResponsavelImg"
                    data-toggle="modal"  data-target="#altera-responsavel">
                </legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <form action="" id='responsavelForm' method="POST">
                        <tr>
                            <td>Nome </td>
                            <td><b>{{$catequizando->nomer}}</b></td>
                        </tr>
                        <tr>
                            <td>Nascimento </td>
                            <td ><b>{{\Carbon\Carbon::parse($catequizando->nascimentor)->format('d/m/Y')}}</b></td>
                        </tr>
                        <tr>
                            <td>Casamento </td>
                            <td><b>{{$catequizando->casamento}}</b></td>
                        </tr>
                        <tr>
                            <td>Estado Civil </td>
                            <td><b>{{$catequizando->estadoCivilResponsavel}}</b></td>
                        </tr>
                        <tr>
                            <td>Padrinho </td>
                            
                            <td><b>{{$catequizando->padrinho}}</b></td>
                        </tr>
                        <tr>
                            <td>Madrinha </td>
                            <td><b>{{$catequizando->madrinha}}</b></td>
                        </tr>
                    </form>
                </table>
            </fieldset>

        </div>
        
    </div>

    @include('catequese.components.modals-cons-catequizando')
    
@endsection

@push('head')

<link rel='stylesheet' href='../style/main.css'>
<link rel='stylesheet' href='../style/catequese/cons-catequizando.css'>
<script src='/js/catequese/cons-catequizando.js'></script>

@endpush