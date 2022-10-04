@extends('main')
@section('title','Cadastro do Dizimista')
@section('content')


<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.7/dist/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.3.1/dist/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.15/jquery.mask.min.js"></script>



<link rel="stylesheet" href="../style/dizimo/perfil-dizimista.css">
<link rel='stylesheet' href='../style/main.css'>
<div id="principal" class="container">


    <div class="row">
            
        
        @foreach ($dizimista as $dizimista)
            <div class="col-6">
                <table id="dados-dizimista" >
                    <tr>
                        <td>
                        <h6> {{$dizimista->id}} - {{$dizimista->nomed}} </h6>
                            
                        </td>
                        
                    </tr>
                    <tr>
                        <td> CPF: </td>
                        <td> {{$dizimista->cpf}}</td>
                    </tr>
                    <tr>
                        <td>Nascimento:</td>
                        <td> {{\Carbon\Carbon::parse($dizimista->nascimento)->format('d/m/Y')}}</td>
                    </tr>
                    <tr>
                        <td>Estado Civil: </td>
                        <td>{{$dizimista->estadoCivil}}</td>
                    </tr>
                    <tr>
                        <td>Tipo de Casamento:</td>
                        <td> {{$dizimista->tipoCasamento}}</td>
                        
                    </tr>
                    <tr>
                        <td>Conjuge:</td>
                        <td> {{$dizimista->conjuge}} </td>
                    
                    </tr>
                    <tr>
                        <td>Data de Nascimento: </td>
                        <td>{{\Carbon\Carbon::parse($dizimista->conjugeNascimento)->format('d/m/Y')}}</td>
                    </tr>
                    <tr>
                        <td> Ativo:</td>
                        <td>{{$dizimista->ativo}}</td>
                            
                    </tr>

                    
                    <div id="conDiv">
                        <tr class="cabec">
                            <td >
                                <hr>
                                <h6>Contato</h6>
                            </td>
                        </tr>
                        <tr>
                            <td> Telefone:</td>
                            <td> {{$dizimista->telefone}}</td>
                        </tr>
                        <tr>
                            <td> Celular: </td>
                            <td> {{$dizimista->celular}}</td>
                        </tr>
                        <tr>
                            <td> Celular:</td>
                            <td> {{$dizimista->email}}</td>
                        </tr>

                    <div id="endDiv">
                        <tr>
                            <td><hr>
                            <h6>Endereço</h6></td>
                             
                        </tr>
                        <tr>
                            <td>Endereço:</td>
                            <td> {{$dizimista->endereco}}</td>
                        </tr>
                        <tr>
                            <td> Número: </td>
                            <td> {{$dizimista->numero}}</td>
                        </tr>
                        <tr>
                            <td> Bairro: </td>
                            <td> {{$dizimista->bairro}}</td>
                        </tr>
                        <tr>
                            <td> Cidade:</td>
                            <td> {{$dizimista->cidade}}</td>
                        </tr>
                    </div>

                        

                </table>
            </div>
            <br>

        <div id="dados-dizimo" class="col-6">

            <button id="search-btn" class="btn btn-dark">Pesquisar</button>

            <div id="pesquisa-div">
                
                <h6>Valor total doado: R${{$valorTotal}} 
                    
                </h6>
                    <form action="{{Route ('cons-data-dizimo', ['id' => $dizimista->id] )}}" method="post">
                    @csrf
                        <div class="d-flex flex-row">
                            <div class="col-55">
                                <input type="hidden" name="id" value="{{$dizimista->id}}">
                                <input type="date" name="pesquisaDate" class="form-control">
                            </div>
                            @endforeach

                            <div class="col-4">
                                <select name="data-opt" id="data-opt" class="form-control">
                                    <option value="antes">Antes</option>
                                    <option value="depois">Depois</option>
                                </select>
                            </div>

                            <div class="col-2">
                                <button  class="btn btn-secondary"> Procurar</button>
                            </div>
                        </div>
                    </form>
            </div>

            
            <table class="table table-dark table-sm" id="tabela-dizimo">
                
                <thead class="thead">
                    <th></th>
                    <th>ID</th>
                    <th>Data</th>
                    <th>Quantia</th>
                    <th></th>
                </thead>
                <tbody>
                @if($dizimos!=[])
                        @foreach ($dizimos as $dizimos)
                            
                            <tr>
                                <td>
                                </td>
                                <td >
                                {{$dizimos->id}}
                                </td>
                                <td>{{\Carbon\Carbon::parse($dizimos->dataRecebimento)->format('d/m/Y')}}</td>
                                <td id="valorDizTd" onclick="esseValor({{$dizimos->id}})">
                                    <h6 id="valorDizTxt">R${{$dizimos->qtdRecebida}}</h6>
                                </td>
                                <td>
                                    <form action="/delete-dizimo" method="post">
                                    @csrf
                                        <input type="hidden" name='id_dizimo' value="{{$dizimos->id}}">
                                        <button id="btn-excluir" class="btn btn-danger"> Excluir</button>
                                    </form>
                                </td>
                                <td class="td-update">
                                    <form action="/update-dizimo" method="post">
                                        @csrf
                                        <input type="hidden" name='id_dizimo' value="{{$dizimos->id}}">
                                        <input type="hidden" name='valor_dizimo' id="valorDizUp">
                                        <button  id="btn-update" class="btn btn-warning" data-toggle="modal"
                                        data-target="#modal-atualiza"> Atualizar</button>
                                    </form>
                                </td>
                                
                            </tr>
                        
                        @endforeach
                    
                @else
                <tr>
                    <td></td>
                    <td></td>
                    <td>Nenhum dizimo registrado</td>
                </tr>
                @endif

                </tbody>
                
            </table>
        
        </div>

    </div>
    
    
    <div class="row" id="opt-btn-div">

        <div class="col-7">
            <a href="/atualiza-dizimista/id={{$dizimista->id}}">
                <button  class="btn btn-warning" > 
                    Atualizar Dizimista
                </button>
            </a>
        </div>
        
        <div class="col-4">
            <button class="btn btn-dark" id="dizimo-btn" data-toggle="modal" data-target="#modal-dizimo" >
                Registrar Dizimo
            </button>
        </div>
        
    </div>
</div>

@yield('content')

<!--Modal de Verifica dizimo-->

    <div class="modal fade" id="modal-dizimo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="dizimosTitulo">Registrar Dizimo</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">

                <form method="post" action="{{route('registrar-dizimos')}}">
                    @csrf
                    <div class="row">
                        <div class="col-1" id="idDiz" >
                            <input type="txt" class="form-control" name="idTxt" value="{{request('id')}}">
                        </div>
                        <div class="col-5">
                            <input type="text" class="form-control" name="valorTxt" 
                            id="valorTxt" placeholder="Valor" required>
                        </div>
                        <div class="col-5">
                            <input type="date" class="form-control" name="data" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                <input type="submit" class="btn btn-dark" id="salvar" ></input>
            
            </form>

            </div>
        </div>
        </div>
    </div>

<!--Fim do modal de cadastro-->

<!-- Modal de Update de Dizimo-->

<!-- Fim do Modal de Update de Dizimo-->

<!--Imports de scripts-->
<script src="../js/dizimo/cad-dizimo.js">
</script>


@endsection