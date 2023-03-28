@extends('main')
@section('title','Catequizando')
@section('content')

<link rel='stylesheet' href='../style/main.css'>
<link rel='stylesheet' href='../style/catequese/cons-catequizando.css'>


    <div class="row mt-3 pt-4 justify-content-around">
        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded-lg '>
            
            <legend>{{$catequizando->nomec}} <img src="/img/alterar.png" alt="" width="25px" height="25px" id="alterarDadosImg"
                style="cursor:pointer"></legend>
            <table class='table table-dark table-borderless table-sm' id="dadosTable">
                <form action="{{route('updateDados', ['id' => $catequizando->idC ])}}" method='POST' >
                    @csrf
                    <tr >
                        <td>Data de Nascimento </td>
                        <td >
                            <input type="hidden" name="nascimentoTxt" id="nascimentoTxt" value="{{$catequizando->nascimentoc}}" required>
                            <b>{{\Carbon\Carbon::parse($catequizando->nascimentoc)->format('d/m/Y')}}</b>
                        </td>
                    </tr>
                    <tr >
                        
                        <td>Turma atual</td>
                        <td>
                            
                            <b>{{$catequizando->turma}}</b>
                        </td>
                    </tr>
                </form>
            </table>
        </fieldset>

        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded '>
            
            <legend>Faltas <img src="/img/pesquisar.jpg" alt="" width="25px" height="25px" style="cursor:pointer" 
                data-toggle="modal" data-target="#consulta-faltas-modal" > </legend>
            <table class='table table-dark table-borderless table-sm'>
                <tr >
                    <td>Catequese </td>
                    <td >{{$soma->faltaEncontro}}</td>
                </tr>
                <tr >
                    <td>Missa  </td>
                    <td >{{$soma->faltaMissa}}</td>
                </tr>
            </table>
        </fieldset>

        <fieldset class='bg-dark text-light mx-3 w-25 p-2 rounded justify-content-around'>
            
            <legend>Controles </legend>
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
                <legend>Responsável <img src="/img/alterar.png" alt="" width="25px" height="25px" id="alterarResponsavelImg"></legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <form action="" id='responsavelForm'>
                        <tr>
                            <td>Nome </td>
                            <input type="hidden" name="nascimentoResponsavelDate" id="nomeResponsavelTxt" class="form-control" required>
                            <td><b>{{$catequizando->nomer}}</b></td>
                        </tr>
                        <tr>
                            <td>Nascimento </td>
                            <input type="hidden" name="nascimentoResponsavelDate" id=" nascimentoResponsavelDate" class="form-control" required>
                            <td ><b>{{\Carbon\Carbon::parse($catequizando->nascimentor)->format('d/m/Y')}}</b></td>
                        </tr>
                        <tr>
                            <td>Casamento </td>
                            <select  name="casamentoCombo" id=" casamentoCombo" class="form-control" required style="display:none">
                                <option value="Nenhum">Nenhum</option>
                                <option value="Igreja">Igreja</option>
                                <option value="Civil">Civil</option>
                                <option value="Ambos">Ambos</option>
                            </select>
                            <td><b>{{$catequizando->casamento}}</b></td>
                        </tr>
                        </tr>
                        <tr>
                            <td>Padrinho </td>
                            <input type="hidden" name="padrinhoTxt" id=" padrinhoTxt" class="form-control" required>
                            
                            <td><b>{{$catequizando->padrinho}}</b></td>
                        </tr>
                        <tr>
                            <td>Madrinha </td>
                            <input type="hidden" name="madrinhaTxt" id=" madrinhaTxt" class="form-control" required>
                            <td><b>{{$catequizando->madrinha}}</b></td>
                        </tr>
                    </form>
                </table>
            </fieldset>
            
            <fieldset class="bg-dark text-light mx-3 w-25 p-2 rounded ">
                <legend>Logradouro <img src="/img/alterar.png" alt="" width="25px" height="25px"></legend>
                <table class="table table-dark table-borderless table-sm justify-content-between">
                    <tr>
                        <td>Endereço </td>
                        <td><b>{{$catequizando->endereco}}</b></td>
                    </tr>
                    <tr>
                        <td>CEP </td>
                        <td><b>{{$catequizando->cep}}</b></td>
                    </tr>
                    <tr>
                        <td>Número </td>
                        <td><b>{{$catequizando->numero}}</b></td>
                    </tr>
                    <tr>
                        <td>Cidade: </td>
                        <td><b>{{$catequizando->cidade}}</b></td>
                    </tr>
                    <tr>
                        <td>Bairro </td>
                        <td><b>{{$catequizando->bairro}}</b></td>
                    </tr>
                    <tr>
                        <td>Estado </td>
                        <td><b>{{$catequizando->uf}}</b></td>
                    </tr>
                </table>
            </fieldset>
            <fieldset class="bg-dark text-light mx-3 w-25 p-2 rounded ">
                <legend>Contato <img src="/img/alterar.png" alt="" width="25px" height="25px"></legend>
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

@include('catequese.components.modals-cons-catequizando')
<script src='/js/catequese/cons-catequizando.js'></script>
    
@endsection
