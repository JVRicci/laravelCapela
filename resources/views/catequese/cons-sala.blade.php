@extends('main')
@section('title','Catequizando')
@section('content')

<link rel='stylesheet' href='../style/main.css'>
<link rel='stylesheet' href='../style/catequese/cons-turma.css'>

<div  id="principal">
<!-- Inicio do layout-->

    <div class="row pl-2 pt-4  justify-content-between" >
        
        <!-- Inicio da tabela de infos da sala-->
        <fieldset class="col-md mr-4 bg-dark rounded-lg border border-secondary " id="dados-turma-div">
            <legend class="w-auto text-sm" style="font-size:16px">Informações</legend>
            
            <table class="bg-dark">

                @foreach($turma as $t)
                <tr>
                    <td class="px-2">Catequista: </td>
                    <td class="px-2">{{$t->nome}}</td>
                </tr>

                <tr>
                    <td class="px-2">Dia: </td>
                    <td class="px-2">{{$t->diaEncontro}}</td>
                </tr>

                <tr>
                    <td class="px-2">Turma: </td>
                    <td class="px-2">{{$t->formacao}} - ({{$t->ativo}})</td>
                </tr>
            
                @endforeach

           
            </table>
            
        </fieldset>
        <!-- Fim da tabela de infos da sala-->

        
        <!--Inicio da div de pesquisa do catequizando-->
        <div class="col-4 mr-4">

            <fieldset class="row bg-dark rounded-lg border border-secondary  p-3 " >
                <legend class="w-auto text-sm" style="font-size:16px">Pesquisar Catequizando</legend>
                <div class="col-8" >
                    
                    @foreach($turma as $t)
                    <form method="POST" action="{{Route('cons-catequizando-reg',['id'=>$t->id] )}}" >
                        @csrf
                            <input type="hidden" name="id" value="{{$t->id}}" placeholder="Catequizando">
                        
                        <input type="text" name="catequizandoTxt" class="form-control" id="catequizandoTxt"  placeholder="Catequizando">
                    @endforeach 
                </div>
                <div class="col-2">
                <button class="btn btn-dark">Pesquisar</button>
                </form> 
                </div>
            </fieldset>     
        </div>
        <!--Fim da div de pesquisa do catequizando-->


        <!--Inicio da div de botões-->
        <fieldset class="col-4 bg-dark rounded-lg border border-secondary justify-content-around" >
            <legend class="w-auto text-sm" style="font-size:16px">Registrar</legend>

            <div class="row p-3">
                <div class="col-sm">
                    <button class="btn btn-primary " data-toggle="modal" data-target="#cad-encontro-modal">
                    Encontro
                    </button>
                        
                </div>

                <div class="col-sm">
                    <button class="btn btn-warning " data-toggle="modal" data-target="#cad-catequizando-modal">
                       Catequizando
                    </button>
                        
                </div>
            </div>
        </fieldset>
        <!--Fim da div de botões-->


    </div>

    <div class="row pt-3 " style="min-height: 28rem; max-height: 28rem">
        <!--Inicio da tabela de catequizandos-->
        
        <fieldset class="col-lg ml-2 mr-3 rounded-lg border border-secondary" id="turmas-div">
            <legend class="w-auto text-sm" style="font-size:16px">Catequizandos da Sala</legend>
            <div id="turma-table-div">
                <table id="turma-tb" class="table table-dark table-striped-columns table-sm">
                    <thead class='thead'>
                        <tr>
                            <td>ID</td>
                            <td>Nome</td>
                            <td>Faltas por Encontro</td>
                            <td>Faltas por Missa</td>
                            <td>Situação</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </thead>
                    <tbody class="tbody ">
                        @if($catequizandos != null)
                        @foreach($catequizandos as $c)
                            <tr class="border-none">
                                    <form action="/alterar-falta" method="post">
                                    @csrf
                                        <td>
                                            <input type="hidden" name="idC" value="{{$c->id}}">
                                            {{$c->id}}
                                        </td>
                                        <td>
                                            <a href="/cons-catequizando/id={{$c->id}}">{{$c->nome}}
                                            </a></td>
                                        <td >
                                            <input type="hidden" name="faltaCTxt" id="faltaCTxt" class="form-control form-control-sm">
                                            @if($c->faltaEncontro > 0)
                                            <h6 id="qtdEncTd" onClick="qtdFalta({{$c->id}})">{{$c->faltaEncontro}}</h6>
                                            @else
                                            <h6 id="qtdEncTd" onClick="qtdFalta({{$c->id}})">0</h6>
                                            @endif

                                        </td>
                                        <td>
                                            <input type="hidden" name="faltaMTxt" id="faltaMTxt" class="form-control form-control-sm">
                                            @if($c->faltaMissa>0)
                                            <h6 id="qtdMisTd" onClick="qtdFalta({{$c->id}})">{{$c->faltaMissa}}</h6>
                                            @else
                                            <h6 id="qtdMisTd" onClick="qtdFalta({{$c->id}})">0</h6>
                                            @endif
                                        </td>
                                        <td>{{$c->ativo}}</td>
                                        <td id="alter-td">

                                            <button class="btn btn-warning btn-sm" id="alter-cateq-btn" >
                                            Atualizar</button>
                                        
                                    </form>
                                    </td>
                               
                                <td><button class="btn btn-danger btn-sm" id="remov-cateq-btn" onclick="removerCatequizando({{$c->id}})"
                                data-toggle="modal" data-target="#remove-catequizando-modal" >Remover</button></td>
                                
                                
                                
                            </tr>
                        @endforeach
                        @else
                            <td><h6>Nenhum catequizando registrado nessa turma</h6></td>
                        
                        @endif
                    </tbody>
                </table>
            </div>
        </fieldset>
        <!--Fim da tabela de catequizandos-->

        <!--Tabela de encontros-->
        <fieldset class="col-4 bg-dark rounded-lg border border-secondary">
            <legend class="w-auto text-sm" style="font-size:16px">Encontros</legend>
            <div id="encontros-table-div">
                <table class="table table-dark table-sm ">
                    <thead>
                        <tr>
                            <td class='h-1'>Descrição</td>
                            <td class="h-1">Data do Encontro</td>
                        </tr>
                    </thead>
                    <tbody>
                        @if($encontros)
                        @foreach($encontros as $e)
                            <tr id='encontroRow' >
                                <td data-toggle="modal" data-target="#cons-encontro-modal">{{$e->descricao}}</td>
                                <td>{{\Carbon\Carbon::parse($e->diaEncontro)->format('d/m/Y')}}
                                </td>
                                <td><button class="btn btn-danger btn-sm" id="remov-cateq-btn" onclick="removerEncontro({{$e->id}})"
                                data-toggle="modal" data-target="#remove-encontro-modal" >Excluir</button></td>
                            </tr>
                        @endforeach
                        @else
                        <td><h6>Nenhum registro encontrado</h6></td>
                        @endif
                    </tbody>
                </table>
            </div>
        </fieldset>
        <!--Fim da tabela de encontros-->
    </div>
</div>

<!-- Fim da tela-->


@include('catequese.components.modals-cons-sala')


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src='/js/catequese/cons-turma.js'></script>

@endsection
