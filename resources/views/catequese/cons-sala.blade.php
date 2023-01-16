@extends('main')
@section('title','Catequizando')
@section('content')

<link rel='stylesheet' href='../style/main.css'>
<link rel='stylesheet' href='../style/catequese/cons-turma.css'>

<div  id="principal">
<!-- Inicio do layout-->

    <div class="row pt-4 m-2" >
        
        <!-- Inicio da tabela de infos da sala-->
        <div class="col-md mr-4" id="dados-turma-div">
            <table id="table-turma-div">

                @foreach($turma as $t)
                <tr>
                    <td>Catequista: </td>
                    <td>{{$t->nome}}</td>
                </tr>

                <tr>
                    <td>Dia de Encontro: </td>
                    <td>{{$t->diaEncontro}}</td>
                </tr>

                <tr>
                    <td>Turma: </td>
                    <td>{{$t->formacao}}</td>
                </tr>
            
                <tr>
                    <td>Turma ativa: </td>
                    <td>{{$t->ativo}}</td>
                </tr>
                @endforeach

           
            </table>
            
        </div>
        <!-- Fim da tabela de infos da sala-->

        
        <!--Inicio da div de pesquisa do catequizando-->
        <div class="col-4 mr-4" id="search-div">

            <div class="row" id="pesquisa-div">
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
            </div>     
        </div>
        <!--Fim da div de pesquisa do catequizando-->


        <!--Inicio da div de botões-->
        <div class="col-4" id="btn-func-div">

            <div class="row">
                <div class="col-sm">
                    <button class="btn btn-primary" data-toggle="modal" data-target="#cad-encontro-modal">
                    Registrar encontro
                    </button>
                        
                </div>

                <div class="col-sm">
                    <button class="btn btn-warning" data-toggle="modal" data-target="#cad-catequizando-modal">
                        Registrar Catequizando
                    </button>
                        
                </div>
            </div>
        </div>
        <!--Fim da div de botões-->


    </div>

    <div class="row pt-3 ">
        <!--Inicio da tabela de catequizandos-->
        
        <div class="col-md ml-2 mr-3" id="turmas-div">
            <div id="turma-table-div">
                <table id="turma-tb" class="table table-dark table-striped-columns table-sm">
                    <thead class='thead'>
                        <tr>
                            <td>ID</td>
                            <td>Nome</td>
                            <td>Faltas por Encontro</td>
                            <td>Faltas por Missa</td>
                            <td>Situação</td>
                        </tr>
                    </thead>
                    <tbody class="tbody">
                        @if($catequizandos != null)
                        @foreach($catequizandos as $c)
                            <tr>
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
                                            <h6 id="qtdEncTd" onClick="qtdFalta({{$c->id}})">{{$c->faltaEncontro}}</h6>

                                        </td>
                                        <td>
                                            <input type="hidden" name="faltaMTxt" id="faltaMTxt" class="form-control form-control-sm">
                                            <h6 id="qtdMisTd" onClick="qtdFalta({{$c->id}})">{{$c->faltaMissa}}</h6>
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
        </div>
        <!--Fim da tabela de catequizandos-->

        <!--Tabela de encontros-->
        <div class="col-4" id="verificar-encontros">
            <div id="encontros-table-div">
                <table class="table table-dark table-sm">
                    <thead>
                        <tr>
                            <td>Descrição</td>
                            <td>Data do Encontro</td>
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
        </div>
        <!--Fim da tabela de encontros-->
    </div>
</div>

<!-- Fim da tela-->



<!-- Modals -->

<!-- Modal de cad-catequizando-->
<div class="modal fade" id="cad-catequizando-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cad-catequizando" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" >
        <div class="modal-header">
          <h5 class="modal-title" id="catequizando-title-modal">Dados do Catequizando</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
            <form action="{{route('registrar-cat-turma')}}" method="POST">
                @csrf
                <div class="modal-body">
                        <div id="dados-catequizando-div">
                                
                            <div class="row">
                                <div class="col-8">
                                    <input type="hidden" name="idTxt" value="{{request('id')}}">
                                    <label for="nomeTxt">Nome</label>
                                    <select class="form-control" name="catequizandoTxt" required>

                                    @foreach ($catSemSala as $cs)
                                        <option value="{{$cs->id}}"> {{$cs->nome}}</option>
                                    @endforeach

                                    </select>
                                </div>
                                
                            </div>
                        </div>
                    
                </div>
                <div class="modal-footer">
                <input type="submit" class="btn btn-secondary" value="Cadastrar" >
                </div>
            </form>
      </div>
    </div>
  </div>

<!-- Fim do Modal de cad-catequizando-->

<!-- Modal de cad-encontro-->
<div class="modal fade" id="cad-encontro-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cad-encontro" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" >
        <div class="modal-header">
          <h5 class="modal-title" id="encontro-title-modal">Registrar encontro</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{route('registrar-encontro')}}" method="POST">
        @csrf
        <div class="modal-body">
                <div id="dados-catequizando-div">
                    <input type="hidden" name="turmaTxt" value="{{request('id')}}">
                    <div class="row">
                        <div class="col-10">
                            <label for="nomeTxt">Descrição</label>
                            <input type="text" class="form-control" name="descricaoTxt" placeholder="Nome" required>
                        </div>
                    </div>
                    <br>
                    <div class="row ">
                        <div class="col-10">
                        <!--Tabela para registro de faltas -->
                        
                    <table class="table table-dark">
                            <thead>
                                <tr>
                                    <td>Nome</td>
                                    <td>Faltas</td>
                                </tr>
                            </thead>
                            @foreach($catequizandos as $c)
                            <tr>
                                <td>
                                    <a href="/cons-catequizando/id={{$c->id}}">{{$c->nome}}
                                    </a></td>
                                <td><input type="checkbox" class="" name="presencaCheck[{{$c->id}}]" value="{{$c->id}}" id=""></td>
                            </tr>
                            @endforeach
                        </table>
                        </div>
                    </div>
                </div>
            
        </div>
        <div class="modal-footer">
          <input type="submit" class="btn btn-secondary" value="Registrar" >
        </div>
    </form>
      </div>
    </div>
  </div>
<!-- Modal de cad-encontro-->

<!-- Modal de cons-encontro-->
<div class="modal fade" id="cons-encontro-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cons-encontro" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" >
        <div class="modal-header">
          <h5 class="modal-title" id="encontro-title-modal">Consulta faltas</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
            
        <table class="table table-dark">
            <thead>
            <tr>
                <td>Catequizando</td>
                <td>Presença</td>
            </tr>
            </thead>
            <tbody>
            @foreach($faltas as $c)
                <tr id='faltasRows'>
                    <td>{{$c->nome}}</td>
                    <td>{{$c->faltaEncontro}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        </div>
      </div>
    </div>
  </div>
<!-- Modal de cons-encontro-->

<!-- Modal remover Catequizandos-->
<div class="modal fade" id="remove-catequizando-modal" tabindex="-1" role="dialog" aria-labelledby="modal-remove-catequizando" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
      <div class="modal-content" >
        <div class="modal-header">
          <h5 class="modal-title" id="encontro-title-modal">Remover Catequizando</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" >
        <form method="post" action="/removerCateqTurma">
            @csrf
                <input type="hidden" id="idRemover" name="idRemover">
                <h6>Deseja mesmo remover o catequizando dessa turma?</h6>

            </div>
            <div class="modal-footer">
                <button class="btn btn-danger">Excluir</button>
        </form>
        </div>
      </div>
    </div>
  </div>

<!-- Fim do Modal remover-->

<!-- Modal remover Encontro-->
<div class="modal fade" id="remove-encontro-modal" tabindex="-1" role="dialog" aria-labelledby="modal-remove-catequizando" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
      <div class="modal-content" >
        <div class="modal-header">
          <h5 class="modal-title" id="encontro-title-modal">Remover Encontro</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body" >
        <form method="post" action="/excluirEncontro">
            @csrf
                <input type="hidden" id="idRemoverEncontro" name="idRemoverEncontro">
                <h6>Deseja mesmo remover esse encontro?</h6>

            </div>
            <div class="modal-footer">
                <button class="btn btn-danger">Excluir</button>
        </form>
        </div>
      </div>
    </div>
  </div>

<!-- Fim do Modal remover-->

<!-- Modal de cons-encontro-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src='/js/catequese/cons-turma.js'></script>

@endsection
