@extends('main')
@section('title','Doações')
@section('content')
<link rel="stylesheet" href="style/contas/contas.css">

<div class="container mt-4" >

        <div class="pesq-div">

        <div class="row">
        
        <div class="col-2">
            <form action="/cons-contas" method="get">
                    <h6>Situação</h6>
                        <select name="estado" class="form-control" aria-label="Estado da Conta">
                            <option value="">Todas</option>
                            <option value="aberta">Aberta</option>
                            <option value="vencido">Vencido</option>
                            <option value="pago">Pago</option>
                        </select>
                    </div>
                    <div class="col-2">
                    <h6>Categoria</h6>
                        <select name="categoriaOpt" class="form-control" aria-label="Estado da Conta">
                            <option value="">Todas</option>
                            <option value="Unico">Único</option>
                            <option value="Mensal">Mensal</option>
                            <option value="Anual">Anual</option>
                        </select>
                    </div>

                    <div class="col-2">
                    <h6>Vencimento</h6>
                        <input type="date" name="vencimentoDate" id="vencimentoDate" class="form-control">
                    </div>
                    <div class="col-1.6" id="periodo-div">
                    <h6>Periodo</h6>
                        <select name="periodoOpt" class="form-control">
                            <option value=""></option>
                            <option value="antes">Antes</option>
                            <option value="depois">Depois</option>
                        </select>
                    </div>

                    <div class="col-2">
                    <h6>Responsavel</h6>
                        <select name="responsavelOpt" class="form-control">
                            <option value="">Todos</option>

                            @foreach ($responsavel as $r)
                            <option value="{{$r->name}}">{{$r->name}}</option><!--{ {nomeUser} }-->
                            @endforeach

                        </select>
                    </div>
                    
                    <div class="col-1">
                        <br>
                        <button name="listConta" id="listConta" class="btn btn-secondary" id="filtro-btn">Filtrar</button>
                    </div>
            </form>

            <div class="col-1">
                <br>
            <button name="cadastraConta" class="btn btn-info" id="cadastrar-btn" 
            data-toggle="modal" data-target="#cadastroModal">
                Cadastrar
                </button>
            </div>

        </div>
            
        </div>

    <div class="table-div">
        
        <table class='table table-sm table-dark' id="tabela-contas">
        <thead class="thead">
            <th></th>
            <th>ID</th>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Categoria</th>
            <th>Fornecedor</th>
            <th>Vencimento</th>
            <th>Pagamento</th>
            <th>Responsavel</th>
            <th>Estado</th>
            <th>Pagamento</th>
        </thead>
        <tbody class="tbody">
            @foreach ($contas as $contas)
            <tr >
                <td></td>
                <td >{{$contas->id}}</td>
                <td>{{$contas->descricao}}</td>
                <td>{{$contas->valor}}</td>
                <td>{{$contas->categoria}}</td>
                <td>{{$contas->fornecedor}}</td>
                <td>{{\Carbon\Carbon::parse($contas->vencimento)->format('d/m/Y')}}</td>
                <td>{{\Carbon\Carbon::parse($contas->pagamento)->format('d/m/Y')}}</td>
                <td>{{$contas->responsavel}}</td>
                <td>{{$contas->estado}}</td>
                <td>{{$contas->formaPagamento}}</td>
                <td><button class="btn btn-warning" onclick="alterarDados(this)" data-toggle="modal" 
                data-target="#alteraModal" >Alterar</button></td>
            

                <td><button class="btn btn-danger" id="delBtn" onclick="idDeleta({{$contas->id}})"
                data-target="#excluirModal" data-toggle="modal">
                Excluir</button></td>
            </tr>
            @endforeach
        </tbody>
    </table>

    </div>
</div>


<!-- Inicio Modal de cadastro-->
<div class="modal fade" id="cadastroModal" tabindex="-1" role="dialog" aria-labelledby="cadastroModal" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered " role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cadastroModalLabel">Registrar Nova Conta</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      
    <form id="cad-conta" action="{{route('registrar-conta')}}" method="post">
        @csrf
      <div class="modal-body">

            <div class="container">
            <div class="row">
                <div class="col-7">
                    <label for="descricaoTxt">Descrição</label>
                    <input type="text" class="form-control" name="descricaoTxt" placeholder="Descrição" required>
                </div>
                <div class="col-sm">
                    <label for="valorTxt">Valor</label>
                    <input type="text" name="valorTxt" class="form-control" required>
                </div>
                
            </div>


            <div class="row">
                

                

                <div class="col-sm">
                    <label for="categoriaCombo">Categoria</label>
                        <select name="categoriaCombo" id="categoriaCombo" class="form-control" required>
                            <option value=""></option>
                            <option value="Unico">Unico</option>
                            <option value="Mensal">Mensal</option>
                            <option value="Anual">Anual</option>
                        </select>
                    
                </div>

                <div class="col-sm">
                    <label for="vencimentoDate">Vencimento</label>
                    <input type="date" name="vencimentoDate" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <label for="fonecedorText">Fornecedor</label>
                    <input type="text" name="fonecedorTxt" id="fonecedorTxt" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-4">
                    <label for="responsavelCombo">Responsavel: </label>
                    
                    <select name="responsavelCombo" id="responsavelCombo" class="form-control">
                        @foreach ($responsavel as $responsavel)
                            <option value="{{$responsavel->name}}">{{$responsavel->name}}</option><!--{ {nomeUser} }-->
                        @endforeach
                    </select>
                </div>

                <div class="col-4">
                    <label for="pagamentoCombo">Pagamento:</label>
                    <select name="pagamentoCombo" id="pagamentoCombo" class="form-control">
                        <option value="cartao">Cartão</option>
                        <option value="boleto">Boleto</option>
                        <option value="dinheiro">Dinheiro</option>
                    </select>
                </div>

                <div class="col-4">
                    <label for="estadoCombo">Estado</label>
                    <select name="estadoCombo" id="estadoCombo" class="form-control" required>
                        <option value="Aberta">Aberta</option>
                        <option value="Vencida">Vencida</option>
                        <option value="Pago">Pago</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-5" id="pagamento-div">
                    <label for="pagamentoDate">Pagamento</label>
                        <input type="date" name="pagamentoDate" id="pagamentoDate" class="form-control" required>
                </div>
            </div>
        
            </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
        <input type="submit" class="btn btn-success" value="Registrar"></input>
      </div>
       </form>
    </div>
  </div>
</div>
<!-- Fim Modal de cadastro-->

<!-- Inicio -->
<div class="modal fade" id="alteraModal" tabindex="-1" role="dialog" aria-labelledby="alteraModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered " role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cadastroModalLabel">Alterar Conta</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        
        <form id="altera-conta" action="{{route('atualizarContas')}}" method="post">
        @csrf

        <div class="modal-body">

                <div class="container">
                <div class="row">
                    
                <input type="hidden" name="idAltera" id="idAltera" >

                    <div class="col-7">
                        <label for="descAlterTxt">Descrição</label>
                        <input type="text" class="form-control" name="descAlterTxt" 
                        id="descAlterTxt" placeholder="Descrição" required>
                        </div>
                    
                    <div class="col-5">
                        <label for="pagAlterDate">Pagamento</label>
                            <input type="date" name="pagAlterDate" id="pagAlterDate"  
                            class="form-control" required>
                        
                    </div>
                </div>


                <div class="row">
                    <div class="col-sm">
                        <label for="valAlterTxt">Valor</label>
                        <input type="text" name="valAlterTxt" id="valAlterTxt"
                         class="form-control" required>
                    </div>

                    <div class="col-sm">
                        <label for="categAlterCombo">Categoria</label>
                            <select name="categAlterCombo" id="categAlterCombo"  class="form-control" required>
                                <option value="Unico">Unico</option>
                                <option value="Mensal">Mensal</option>
                                <option value="Anual">Anual</option>
                            </select>
                        
                    </div>

                    <div class="col-sm">
                        <label for="vencAlterDate">Vencimento</label>
                        <input type="date" name="vencAlterDate"  class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <label for="fonecAlterTxt">Fornecedor</label>
                        <input type="text" name="fonecAlterTxt" id="fonecAlterTxt" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-4">
                        <label for="responsAlterCombo">Responsavel: </label>
                        
                        <select name="responsAlterCombo" id="responsAlterCombo" class="form-control" required>
                        @foreach ($responsavel as $r)
                            <option value="{{$responsavel->name}}">{{$responsavel->name}}</option><!--{ {nomeUser} }-->
                        @endforeach
                        </select>
                    </div>

                    <div class="col-4">
                        <label for="pagFormAltCombo">Pagamento:</label>
                        <select name="pagFormAltCombo" id="pagFormAltCombo" class="form-control" required>

                            <option value="cartao">Cartão</option>
                            <option value="boleto">Boleto</option>
                            <option value="dinheiro">Dinheiro</option>
                        </select>
                    </div>

                    <div class="col-4">
                        <label for="estadoCombo">Estado</label>
                        <select name="estAlterCombo" id="estAlterCombo" class="form-control" required>
                            <option value="Aberta">Aberta</option>
                            <option value="Vencida">Vencida</option>
                            <option value="Pago">Pago</option>
                        </select>
                    </div>
                </div>
        
            
                </div>
                
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
            <input type="submit" class="btn btn-warning" value="Atualizar"></input>
        </div>
       </form>
    </div>
  </div>
</div>

<!--Inicio modal excluir-->
<div class="modal fade" id="excluirModal" tabindex="-1" role="dialog" aria-labelledby="excluirModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="cadastroModalLabel">Excluir Conta</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
        </div>
        
        <div class="modal-body">
            <h6>Deseja mesmo excluir?</h6>
            
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Voltar</button>
            <form action="/delete-conta" method="POST">
                @csrf
                <input type="hidden" name="iddel" id="iddel">
                <input type="submit" class="btn btn-danger" value="Excluir"></input>
            </form>
      </div>
    </div>
  </div>
</div>
<!--Fim modal excluir-->

<script src="../js/contas/contas.js"></script>
<script src="../js/contas/contas-mask.js"></script>

@endsection