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
            <div class="col-6" id="dados-dizimista">
                <div class="row" id="dados-btns">
                    <div class="col-4">
                        <button class="btn btn-primary" id="dados-btn">Dados</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-secondary" id="contato-btn">Contato</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-secondary" id="endereco-btn">Endereço</button>
                    </div>
                </div>
                <hr>
                <div id="dados-pessoais">
                    <h6> {{$dizimista->nomed}} </h6>
                    <table id="tabela-dados" class="table table-dark table-sm">
                        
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
                    </table>
                </div>

                <div id="dados-contato">
                    <h6>Contato</h6>
                    <table class="table table-dark table-lg " id="tabela-dados">
                        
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
                    </table>
                </div>

                <div id='dados-endereco'>
                    <h6>Endereço</h6>
                    <table class="table table-dark table-lg" id="tabela-dados">
                        <div id="endDiv">
                            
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
            </div>
            <br>

        <div id="dados-dizimo" class="col-6">

            <button id="search-btn" class="btn btn-dark">Pesquisar</button>

            <div id="pesquisa-div">
                
                <h6>Valor total doado: R${{$valorTotal}} 
                    
                </h6>
                    <form action="{{Route ('cons-data-dizimo', ['id' => $dizimista->id] )}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-5">
                                <input type="hidden" name="id" value="{{$dizimista->id}}">
                                <input type="date" name="pesquisaDate" class="form-control form-control-sm">
                            </div>
                            @endforeach

                            <div class="col-3">
                                <select name="data-opt" id="data-opt" class="form-control form-control-sm">
                                    <option value="antes">Antes</option>
                                    <option value="depois">Depois</option>
                                </select>
                            </div>

                            <div class="col-2">
                                <button  class="btn btn-secondary btn-sm"> Procurar</button>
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
                                        <button id="btn-excluir" class="btn btn-danger btn-sm"> Excluir</button>
                                    </form>
                                </td>
                                <td class="td-update">
                                    <form action="/update-dizimo" method="post">
                                        @csrf
                                        <input type="hidden" name='id_dizimo' value="{{$dizimos->id}}">
                                        <input type="hidden" name='valor_dizimo' id="valorDizUp">
                                        <button  id="btn-update" class="btn btn-warning btn-sm" data-toggle="modal"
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
    
    <div class="row" > 

        <div  id="atualiza-btn-div">
            <button  class="btn btn-warning" data-toggle="modal" data-target="#modal-dizimista"
            onclick='setEstadoCivil()'> 
                Atualizar Dizimista
            </button>
        </div>
        
        <div id="registrar-btn-div">
            <button class="btn btn-primary" id="dizimo-btn" data-toggle="modal" data-target="#modal-dizimo" >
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

<!-- Modal de Update de Dizimista-->
    <div class="modal fade" id="modal-dizimista" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="dizimosTitulo">Atualizar Dizimista</h4>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <div class="row" id="dados-btns">
                    <div class="col-4">
                        <button class="btn btn-primary" id="dados-up-btn">Dados</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-secondary" id="contato-up-btn">Contato</button>
                    </div>
                    <div class="col-4">
                        <button class="btn btn-secondary" id="endereco-up-btn">Endereço</button>
                    </div>
                </div>


                <form method="post" action="/alterar-dizimista/id={{$dizimista->id}}">
                    @csrf
                                    
                    <input type="hidden" name="idDizTxt" value="{{$dizimista->id}}">
                    <input type="hidden" name="idEndTxt" value="{{$dizimista->idend}}">
                    <input type="hidden" name="idContTxt" value="{{$dizimista->idcont}}">
                        <div id="up-dado-diz">
                            <div class="row">

                                <div class="col-11">
                                    <label for="nome-text" class="form-label">Nome do Dizimista</label>
                                    <input type="txt" name="nomeTxt" placeholder="Nome" class="form-control" value="{{$dizimista->nomed}}" required>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-4">
                                    <label for="nascimentoDate" class="form-label">Nascimento</label>
                                    <input type="date" name="nascimentoDate" placeholder="Data de nascimento" value="{{$dizimista->nascimento}}" class="form-control"required>
                                </div>

                                <div class="col-4">
                                    <label for="cpfTxt" class="form-label">CPF</label>
                                    <input type="txt" name="cpfTxt" id="cpfTxt" value="{{$dizimista->cpf}}"
                                    placeholder="CPF" maxlength="11" class="form-control" required>
                                </div>

                                <div class="col-3">
                                    <label for="estadoCivil" class="form-label">Estado civil</label>
                                    <select id="estadoCivil" name="estadoCivil" class="form-control" required>
                                        <option value="nulo"></option>
                                        <option value="solteiro">Solteiro</option>
                                        <option value="casado">Casado</option>
                                        <option value="divorciado">Divorciado</option>
                                        <option value="amasiado">Amasiado</option>
                                    </select>
                                </div>

                            </div>

                        
                            <div class="div-casamento" >
                                <div class="row" >

                                    <div class="col-11">
                                        <label for="conjugeTxt" class="form-label">Conjuge</label>
                                        <input type="txt" name="conjugeTxt" class="form-control" value="{{$dizimista->conjuge}}" placeholder="Conjuge">
                                    </div>

                                    <div class="col-6">
                                        <label for="tipoCasamento" class="form-label">Tipo de casamento</label>
                                        <select name="tipoCasamento" class="form-control">
                                            <option value="nenhum">Nenhum</option>
                                            <option value="igreja">Igreja</option>
                                            <option value="civil">Civil</option>
                                            <option value="ambos">Ambos</option>
                                        </select>
                                    </div>

                                    <div class="col-5">
                                        <label for="conjuge-date" class="form-label">Data de Nascimento</label>
                                        <input type="date" name="conjugeDate" placeholder="Nascimento" value="{{$dizimista->conjugeNascimento}}" class="form-control">
                                    </div>

                                </div>
                            </div>
                        </div>

                        <div id="up-end-diz">
                            <div class="row">

                                <div class="col-5">
                                    <label for="enderecoTxt" class="form-label">Endereço</label>
                                    <input type="text" name="enderecoTxt" class="form-control" value="{{$dizimista->endereco}}" placeholder="Endereço" required>
                                </div>

                                <div class="col-4">
                                    <label for="cepTxt" class="form-label">CEP</label>
                                    <input type="text" name="cepTxt"  id="cepTxt" value="{{$dizimista->cep}}"
                                    class="form-control" placeholder="CEP" required>
                                </div>

                                <div class="col-2">
                                    <label for="numeroTxt" class="form-label">Número</label>
                                    <input type="txt" name="numeroTxt" class="form-control" value="{{$dizimista->numero}}" required>
                                </div>

                                </div>

                                <div class="row">

                                <div class="col-5">
                                    <label for="cidadeTxt" class="form-label">Cidade</label>
                                    <input type="text" name="cidadeTxt" class="form-control" placeholder="Cidade" value="{{$dizimista->cidade}}" required>
                                </div>        

                                <div class="col-4">
                                    <label for="bairroTxt" class="form-label">Bairro</label>
                                    <input type="text" name="bairroTxt" class="form-control" placeholder="Bairro" value="{{$dizimista->bairro}}"required>
                                </div>

                                <div class="col-2">
                                    <label for="ufTxt" class="form-label">UF</label>
                                    <input type="text" name="ufTxt" class="form-control" placeholder="UF" value="{{$dizimista->uf}}" required>
                                </div>

                            </div>

                        </div>

                        <div id="up-cont-diz">
                        <div class="row">
                            
                            <div class="col-6">
                                <label for="telefoneTxt" class="form-label">Telefone</label>
                                <input type="text" name="telefoneTxt" id="telefoneTxt" value="{{$dizimista->telefone}}"
                                class="form-control" placeholder="Número" required>
                            </div>
                            <div class="col-5">
                                <label for="celularTxt" class="form-label">Celular</label>
                                <input type="text" name="celularTxt"  id="celularTxt" value="{{$dizimista->celular}}"
                                class="form-control" placeholder="Número" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label for="emailTxt" class="form-label">Email</label>
                                <input type="email" name="emailTxt" class="form-control" placeholder="Email" value="{{$dizimista->email}}" required>
                            </div>
                        </div>
                        </div>

            
            </div>
                
            
            <div class="modal-footer">
                <input type="submit" class="btn btn-dark" id="salvar" >
                </form>
            </div>
        </div>
        </div>
    </div>

<!-- Fim do Modal de Update de Dizimista-->

<!--Imports de scripts-->
<script src="../js/dizimo/cad-dizimo.js">
</script>


@endsection