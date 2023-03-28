<!-- Modals -->

<!-- Modal de cad-catequizando-->
<div class="modal fade" id="cad-catequizando-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cad-catequizando" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content bg-dark" >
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
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
      <div class="modal-content bg-dark" >
        <div class="modal-header">
          <h5 class="modal-title" id="encontro-title-modal">Registrar encontro</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{route('registrar-encontro')}}" id="registrarEncontroForm" >
        @csrf
        <div class="modal-body">
                <div id="dados-catequizando-div">
                    <input type="hidden" name="turmaTxt" value="{{request('id')}}">
                    <div class="row">
                        <div class="col-12">
                            <label for="nomeTxt">Descrição</label>
                            <input type="text" class="form-control" name="descricaoTxt" placeholder="Nome" required>
                        </div>
                    </div>
                    <br>
                    <div class="row ">
                        <div class="col-12">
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
                                    </a>
                                </td>
                                <td class='ml-5'>
                                  <input type="checkbox" class="form-check-input form-lg ml-3" 
                                  name="presencaCheck[{{$c->id}}]" value="{{$c->id}}" id="">
                                </td>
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
      <div class="modal-content bg-dark" >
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
            {{-- @foreach($faltas as $c)
                <tr id='faltasRows'>
                    <td>{{$c->nome}}</td>
                    <td>{{$c->faltaEncontro}}</td>
                </tr>
            @endforeach --}}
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
      <div class="modal-content bg-dark" >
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
      <div class="modal-content bg-dark" >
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


<!-- Modal de cad-missa-->
<div class="modal fade" id="cad-missa-modal" tabindex="-1" role="dialog" aria-labelledby="modal-cad-missa" aria-hidden="true">
<div class="modal-dialog modal-sm modal-dialog-centered" role="document">
    <div class="modal-content bg-dark" >
      <div class="modal-header">
        <h5 class="modal-title" id="encontro-title-modal">Registrar Missa</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form action="" id="registrarMissaForm" >
      @csrf
      <div class="modal-body">
              <div id="dados-catequizando-div">
                  <input type="hidden" name="turmaTxt" value="{{request('id')}}">
                  <div class="row">
                      <div class="col-12">
                          <label for="nomeTxt">Nome da Celebração</label>
                          <input type="text" class="form-control" name="descricaoTxt" placeholder="Nome" required>
                      </div>
                  </div>
                  <br>
                  <div class="row ">
                      <div class="col-12">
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
                                  </a>
                              </td>
                              <td class='ml-5'>
                                <input type="checkbox" class="form-check-input form-lg ml-3" 
                                name="presencaCheck[{{$c->id}}]" value="{{$c->id}}" id="">
                              </td>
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
