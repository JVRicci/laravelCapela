@extends('main')
@section('title','Consultar Catequese')
@section('content')

<link rel="stylesheet" href="style/catequese/cons-catequese.css">

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js" type="text/javascript"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.13/jquery.mask.min.js"></script>
<script src="/js/catequese/cons-catequese.js"></script>
<script src="/js/cadastro-masks.js"></script>


<!-- barra de pesquisa da pagina-->
<br>

<div class="row justify-content-center">
    <div class="col-10">
        

    </div>
</div>
<!-- fim da barra de pesquisa -->

<!-- Tabelas de turmas e catequisandos -->


        <div class="row mt-5 justify-content-center">
            <div class="col-10">
                <div class="form-group bg-dark py-4" id="turmas-div">
                    <div class="form-group" >

                        <div class="row justify-content-center">
            
                            <div id="pesquisa-opt-div" class="col-4">
                                <form action="">
            
                                    <select id="anoCatequeseCombo"  class="form-control">
                                        <option value="">Todos os anos</option>
                                        <option value="Ano 1">Ano 1</option>
                                        <option value="Ano 2">Ano 2</option>
                                        <option value="Ano 3">Ano 3</option>
                                        <option value="Ano 4">Ano 4</option>
                                        <option value="Ano 5">Ano 5</option>
                                    </select>
            
                            </div>
                            <div class="col-2" id="btn-pesquisa-div">
                                <button class="btn btn-light" id="pesquisa-sala-btn">Pesquisar</button>
                                </form>
                            </div>
            
                            <div id="registros-div" class="col-6">
            
                                <div class="row">
                                    <div class="col-5">
                                        <button class="btn btn-primary" data-toggle="modal" data-target="#cad-catequizando-modal">
                                            Catequizando
                                        </button>
                                    </div>
            
                                    <div class="col-4">
                                        <button class="btn btn-secondary" data-toggle="modal" data-target="#modal-cad-catequista">
                                            Catequista
                                        </button>
                                    </div>
            
                                    <div class="col-2">
                                        <button class="btn btn-success" data-toggle="modal" data-target="#modal-cad-turmas">
                                            Sala
                                        </button>
                                    </div>
            
            
                                </div>
                            </div>
            
                            <div class="mr-5" id="catequizandos-div">
                                <button class="btn btn-primary" id="catequizandos-view-btn" data-toggle="modal" data-target="#modal-catequizandos">Catequizandos</button>
                            </div>
            
                            <div class="ml-5">
                                <button class="btn btn-info" id="cadatros-btn">Cadastrar</button>
                            </div>
            
            
                        </div>
            
                    </div>
                    <table class="table table-dark table-striped-columns mt-3" id="salasTable">
                        <thead class='thead'>
                            <tr>
                                <td>ID</td>
                                <td>Catequista</td>
                                <td>Dia do encontro</td>
                                <td>Formação</td>
                            </tr>
                        </thead>
                        <tbody class="tbody">

                            @foreach($turmas as $t)

                            <tr>
                                <td>{{$t->id}}</td>
                                <td>
                                    <a href="/cons-turma/id={{$t->id}}">{{$t->nome}}
                                    </a>
                                </td>
                                <td>{{$t->diaEncontro}}</td>
                                <td>{{$t->formacao}}</td>

                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    <!-- Fim das Tabelas de turmas e catequisandos -->


        @include('catequese.components.modals-cons-catequese')

@endsection