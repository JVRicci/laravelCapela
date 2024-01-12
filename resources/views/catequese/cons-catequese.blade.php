@extends('main')
@section('title','Consultar Catequese')
@section('content')

        <div class="row justify-content-center" >
            <div class="col-10">
                <div class="form-group bg-dark rounded-lg py-2 mt-5" id="turmas-div">
                    <div class="form-group" >

                        <div class="row justify-content-between mx-3">
            
                            <fieldset id="pesquisa-opt-div" class="col-4 p-2 border border-secondary rounded">
                                <legend class="w-auto text-sm text-light" style="font-size:16px">Ano da Catequese</legend>
            
                                    <select id="anoCatequeseCombo"  class="form-control input-sm">
                                        <option value="">Todos os anos</option>
                                            @foreach($anos as $a)
                                                <option value="{{$a->id}}">{{$a->ano}}</option>
                                            @endforeach
                                    </select>
            
                            </fieldset>
            
                                <fieldset class="d-flex flex-row p-2 border border-secondary rounded-lg" alt="Pesquisar">
                                    
                                    <legend class="w-auto text-sm text-white" style="font-size:16px">Cadatrar</legend>
                                    <div class="col-5">
                                        <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#cad-catequizando-modal">
                                            Catequizando
                                        </button>
                                    </div>
            
                                    <div class="col-4">
                                        <button class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#modal-cad-catequista">
                                            Catequista
                                        </button>
                                    </div>
            
                                    <div class="col-2">
                                        <button class="btn btn-sm btn-success" data-toggle="modal" data-target="#modal-cad-turmas">
                                            Sala
                                        </button>
                                    </div>
            
            
                                </fieldset>
            
                            <fieldset  id="catequizandos-div" class="p-2 border border-secondary rounded-lg">
                                <legend class="w-auto text-sm text-white" style="font-size:16px">Pesquisar</legend>
                                <button class="btn btn-primary btn-sm" id="catequizandos-view-btn" data-toggle="modal" data-target="#modal-catequizandos">Pesquisar Catequizandos</button>
                            </fieldset>
            
            
                        </div>
            
                    </div>
                    <table class="table table-dark table-striped-columns mt-3" id="salasTable">
                        <thead class='thead'>
                            <tr>
                                <td>ID</td>
                                <td>Formação</td>
                                <td>Dia do encontro</td>
                                <td>Catequista</td>
                            </tr>
                        </thead>
                        <tbody class="tbody">
                        </tbody>
                    </table>
                    <div class='loading'>
                        <p>Carregando...</p>
                    </div>
                    {{-- Div responsável pelo efeito de loading antes de carregar a query --}}
                </div>

            </div>

        </div>
    <!-- Fim das Tabelas de turmas e catequisandos -->


    @include('catequese.components.modals-cons-catequese')

@endsection

@push('head')
    <link rel="stylesheet" href="style/catequese/cons-catequese.css">
    <script src="./js/catequese/cons-catequese.js"></script>
    <script src="./js/cadastro-masks.js"></script>
@endpush