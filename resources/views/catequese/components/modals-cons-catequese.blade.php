 <!-- Modals -->

    <!-- Modal de cad-catequizando-->
    <div class="modal fade" id="cad-catequizando-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cad-catequizando" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="catequizando-title-modal">Cadastrar Catequizando</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{route('registrar-catequizando')}}" id="storeCatequizandoForm" >
                        @csrf
                    <div class="modal-body ">
                        <div id="dados-catequizando-div">
                            <h6 class="mb-3">Dados Pessoais</h6>

                            <div class="row  my-2">
                                <div class="col-8">
                                    <label for="nomeTxt">Nome do Catequizando</label>
                                    <input type="text" class="form-control" name="nomeTxt" placeholder="Nome" required>
                                </div>
                                <div class="col-4">
                                    <label for="nacimentoTxt">Nascimento</label>
                                    <input type="date" class="form-control" name="nascimentoTxt" required>
                                </div>
                            </div>

                            <div class="row  my-2">
                                <div class="col-4">
                                    <label for="responsavelTxt">Responsável</label>
                                    <input type="text" class="form-control" name="responsavelTxt" placeholder="Responsável" required>
                                </div>
                                <div class="col-4">
                                    <label for="tipoCasamento" class="form-label">Tipo de casamento</label>
                                    <select name="tipoCasamentoCombo" class="form-control">
                                        <option value="Nenhum">Nenhum</option>
                                        <option value="Igreja">Igreja</option>
                                        <option value="Civil">Civil</option>
                                        <option value="Ambos">Ambos</option>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <label for="nascimentoResponTxt">Nascimento</label>
                                    <input type="date" class="form-control" name="nascimentoResponTxt" required>
                                </div>
                            </div>

                            <div class="row  my-2 ">
                                <div class="col-6">
                                    <label for="padrinhoTxt">Padrinho</label>
                                    <input type="text" class="form-control" name="padrinhoTxt" placeholder="Padrinho" required>
                                </div>
                                <div class="col-6">
                                    <label for="madrinhaTxt">Madrinha</label>
                                    <input type="text" class="form-control" name="madrinhaTxt" placeholder="Madrinha" required>
                                </div>
                            </div>

                            <hr>
                            <h6 class="my-3">Endereço</h6>

                            <div class="row  my-2">

                                <div class="col-6">
                                    <label for="enderecoTxt" class="form-label">Logradouro</label>
                                    <input type="text" name="enderecoTxt" class="form-control" placeholder="Endereço" required>
                                </div>

                                <div class="col-4">
                                    <label for="cepTxt" class="form-label">CEP</label>
                                    <input type="text" name="cepTxt" id="cepTxt" class="form-control" placeholder="CEP" required>
                                </div>

                                <div class="col-2">
                                    <label for="numeroTxt" class="form-label">Número</label>
                                    <input type="txt" name="numeroTxt" class="form-control" required>
                                </div>

                            </div>

                            <div class="row  my-2">

                                <div class="col-6">
                                    <label for="cidadeTxt" class="form-label">Cidade</label>
                                    <input type="text" name="cidadeTxt" class="form-control" placeholder="Cidade" required>
                                </div>

                                <div class="col-4">
                                    <label for="bairroTxt" class="form-label">Bairro</label>
                                    <input type="text" name="bairroTxt" class="form-control" placeholder="Bairro" required>
                                </div>

                                <div class="col-2">
                                    <label for="ufTxt" class="form-label">UF</label>
                                    <input type="text" name="ufTxt" class="form-control" placeholder="UF" required>
                                </div>

                            </div>

                            <hr>
                            <h6 class="my-3">Contato</h6>

                            <div class="row ">

                                <div class="col-6">
                                    <label for="telefoneTxt" class="form-label">Telefone</label>
                                    <input type="text" name="telefoneTxt" id="telefoneTxt" class="form-control" placeholder="Número" required>
                                </div>
                                <div class="col-5">
                                    <label for="celularTxt" class="form-label">Celular</label>
                                    <input type="text" name="celularTxt" id="celularTxt" class="form-control" placeholder="Número" required>
                                </div>
                            </div>

                            <div class="row  ">
                                <div class="col-6">
                                    <label for="emailTxt" class="form-label">Email</label>
                                    <input type="email" name="emailTxt" class="form-control" placeholder="Email" required>
                                </div>
                            </div>


                        </div>

                    </div>
                    <div class="modal-footer">
                        <input type="submit" class="btn btn-primary" value="Cadastrar">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Fim do Modal de cad-catequizando-->

    <!-- Inicio do Modal de cad-catequista-->
    <div class="modal fade" id="modal-cad-catequista" tabindex="-1" role="dialog" aria-labelledby="modal-cad-catequista" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="catequistas-title-modal">Dados do Catequista</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{route('registrar-catequista')}}" id="storeCatequistaForm" >
                    @csrf
                    <div class="modal-body">

                        <div id="dados-catequizando-div">

                            <div class="row">
                                <div class="col-8">
                                    <label for="nomeTxt">Nome</label>
                                    <input type="text" class="form-control" name="nomeTxt" placeholder="Nome" required>
                                </div>
                                <div class="col-4">
                                    <label for="nacimentoTxt">Nascimento</label>
                                    <input type="date" class="form-control" name="nascimentoTxt" required>
                                </div>
                            </div>

                            <hr>

                            <div class="row">

                                <div class="col-6">
                                    <label for="enderecoTxt" class="form-label">Endereço</label>
                                    <input type="text" name="enderecoTxt" class="form-control" placeholder="Endereço" required>
                                </div>

                                <div class="col-4">
                                    <label for="cepTxt" class="form-label">CEP</label>
                                    <input type="text" name="cepTxt" id="cepTxt" class="form-control" placeholder="CEP" required>
                                </div>

                                <div class="col-2">
                                    <label for="numeroTxt" class="form-label">Número</label>
                                    <input type="txt" name="numeroTxt" class="form-control" placeholder="Nº" required>
                                </div>

                            </div>

                            <div class="row">

                                <div class="col-6">
                                    <label for="cidadeTxt" class="form-label">Cidade</label>
                                    <input type="text" name="cidadeTxt" class="form-control" placeholder="Cidade" required>
                                </div>

                                <div class="col-4">
                                    <label for="bairroTxt" class="form-label">Bairro</label>
                                    <input type="text" name="bairroTxt" class="form-control" placeholder="Bairro" required>
                                </div>

                                <div class="col-2">
                                    <label for="ufTxt" class="form-label">UF</label>
                                    <input type="text" name="ufTxt" class="form-control" placeholder="UF" required>
                                </div>

                            </div>

                            <hr>

                            <div class="row">

                                <div class="col-6">
                                    <label for="telefoneTxt" class="form-label">Telefone</label>
                                    <input type="text" name="telefoneTxt" id="telefoneTxt" class="form-control" placeholder="Número" required>
                                </div>
                                <div class="col-5">
                                    <label for="celularTxt" class="form-label">Celular</label>
                                    <input type="text" name="celularTxt" id="celularTxt" class="form-control" placeholder="Número" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <label for="emailTxt" class="form-label">Email</label>
                                    <input type="email" name="emailTxt" class="form-control" placeholder="Email" required>
                                </div>
                            </div>


                        </div>

                    </div>
                    <div class="modal-footer">
                        
                        <input type="submit" class="btn btn-primary" value="Cadastrar">
                    </div>
                </form>
            </div>
        </div>
    </div>



    <!-- Fim do Modal de cad-catequista-->

    <!-- Inicio do modal de turmas-->
    <div class="modal fade" id="modal-cad-turmas" tabindex="-1" role="dialog" aria-labelledby="modal-cad-turmas" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="catequistas-title-modal">Registrar turmas</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form action="{{route('registrar-turma')}}" id="storeTurmaForm">
                    @csrf
                    <div class="modal-body">

                        <div id="dados-catequizando-div">

                            <div class="row">

                                <div class="col-6">
                                    <label for="catequistaCombo">Catequista</label>
                                    <select name="catequistaCombo" class="form-control" required>
                                        <option value="">Selecione</option>
                                        @foreach ($catequistas as $c)
                                        <option value="{{$c->id}}">{{$c->nome}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-6">
                                    <label for="diaEncontroCombo">Dia de Encontro</label>
                                    <select class="form-control" name="diaEncontroCombo" required>
                                        <option value="">Selecione</option>
                                        <option value="Domingo">Domingo</option>
                                        <option value="Segunda-Feira">Segunda-Feira</option>
                                        <option value="Terça-Feira">Terça-Feira</option>
                                        <option value="Quarta-Feira">Quarta-Feira</option>
                                        <option value="Quinta-Feira">Quinta-Feira</option>
                                        <option value="Sexta-Feira">Sexta-Feira</option>
                                        <option value="Sábado">Sábado</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6">
                                    <label for="formacaoCombo">Formação</label>
                                    <select class="form-control" name="formacaoCombo" required>
                                        <option value="">Selecione</option>
                                        @foreach($anos as $a)
                                            <option value="{{$a->ano}}">{{$a->ano}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer">
                        
                        <input type="submit" class="btn btn-primary" value="Cadastrar">
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Fim do modal de turmas-->


    <!-- Inicio do modal de Catequizandos-->
    <div class="modal fade" id="modal-catequizandos" tabindex="-1" role="dialog" aria-labelledby="modal-catequizandos" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content bg-dark">
                <div class="modal-header">
                    <h5 class="modal-title" id="catequistas-title-modal">Lista de Catequizandos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="container bg-dark pt-3" id="turmas-div">
                                <div class="row">
                                    <div class="col-12">
                                        <input type="text" name="catequizandoTxt" id="searchCatequizandoModalTxt" class="form-control" placeholder="Pesquisar">
                                    </div>
                                </div>
                        <br>

                        <div class="row">
                            <table class="table table-dark table-striped-columns" id="searchCatequizandoModalTable">
                                <thead class='thead'>
                                    <tr>
                                        <td></td>
                                        <td>ID</td>
                                        <td>Nome</td>
                                        <td>Responsavel</td>
                                    </tr>
                                </thead>
                                <tbody class="tbody">
                                    @foreach($catequizandos as $c)
                                    <tr>
                                        <td><input type="checkbox" name="{{$c->id}}" id="" class="form-control"></td>
                                        <td>{{$c->id}}</td>
                                        <td>
                                            <a href="/cons-catequizando/id={{$c->id}}">
                                                {{$c->nome}}
                                            </a>
                                        </td>
                                        <td>{{$c->responsavel}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <!-- Fim do modal de Catequizandos-->

    <!-- Modal Excluir -->

   
    
    <!-- Modal deletar sala de Catequese -->
    <div class="modal fade " id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content bg-dark ">
            <div class="modal-header">
            <h5 class="modal-title" id="deleteModalTitle">Deletar Turma</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            </div>
            <div class="modal-body">
                <p>
                    <b>Deseja mesmo excluir</b> 
                </p>
            </div>
            <div class="modal-footer">
                <form action="{{Route("deleteTurma")}}" method="POST" id="deleteTurmaForm">
                    @method('DELETE')
                    @csrf
                    <input type="hidden" id="deleteTurmaText" name="id" value="" />
                    <input type="submit" class="btn btn-danger" value="Excluir" />
                </form>
            </div>
        </div>
        </div>
    </div>

    <!-- Fim Modal Excluir -->
