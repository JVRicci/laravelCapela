{{-- Modal de deletar --}}
<div class="modal fade" id="deletar-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
      <div class="modal-content bg-dark text-light ">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Deletar {{$catequizando->nomec}}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="">
            <div class="modal-body">
                Deseja mesmo deletar esse catequizando e todos os registros relacionados?
            </div>
            <div class="modal-footer">
            <button type="button" class="btn btn-danger">Deletar</button>
            </div>
        </form>
      </div>
    </div>
  </div>
{{-- Fim do Modal de deletar --}}

{{-- Modal de consulta faltas --}}

<div class="modal fade" id="consulta-faltas-modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
      <div class="modal-content bg-dark text-light w-70">
      <div class="accordion " id="accordionExample">
          <div class="card bg-dark">
            <div class="card-header" id="headingOne">
              <h2 class="text-light text-lg">
                Faltas
              </h2>
            </div>
            <h2 class="mb-0">
              <button class="btn btn-link  w-100 btn-lg text-light" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                Faltas totais
              </button>
            </h2>
        
            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
              <div class="card-body">
        
                <table class="table table-dark">
                  <tbody>
                    <tr >
                      <td>Catequese </td>
                      <td >{{$soma->faltaEncontro}}</td>
                    </tr>
                    <tr >
                        <td>Missa  </td>
                        <td >{{$soma->faltaMissa}}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          <div class="card bg-dark">
            <div class="card-header" id="headingTwo">
              <h2 class="mb-0">
                <button class="btn btn-link btn-lg w-100 collapsed text-light " type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                  Descrição das Faltas
                </button>
              </h2>
            </div>
            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
              <div class="card-body">
                <table class="table table-dark">
                  <thead>
                    <tr>
                      <td>
                        Descrição
                      </td>
                      <td>
                        Data do encontro
                      </td>
                    </tr>
                  </thead>
                  <tbody>
        
                    
        
                    @if($faltas)
                      @foreach ($faltas as $f)
                          <tr>
                              <td class="d-inline-block text-truncate">
                                {{$f->descricao}}
                              </td>
                              <td>
                                {{\Carbon\Carbon::parse($f->created_at)->format('d/m/Y')}}
                              </td>
                              
                          </tr>
                      @endforeach
                        
                    @else
                        Nenhuma falta encontrada
                    @endif
                  </tbody>
                </table>  
              </div>
            </div>
          </div>
          
        </div>
      </div>
    </div>
</div>
{{-- Fim do Modal de consulta --}}


{{-- Modal de Altera endereço --}}

<div class="modal fade"  id="altera-endereco" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md" role="document">
      <div class="modal-content bg-dark text-light w-70">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Alterar Endereco</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="{{ route('updateEnderecoCatequizando' , ['id' => $catequizando->idEnd]) }}" method='POST' id="alterEnderecoForm">
          @csrf
              
          <div class="modal-body">

          <div class="row my-2">

            <div class="col-6">
                <label for="enderecoTxt" class="form-label">Logradouro</label>
                <input type="text" name="enderecoTxt" class="form-control" placeholder="Endereço"
                value="{{$catequizando->endereco}}"
                required>
            </div>

            <div class="col-4">
                <label for="cepTxt" class="form-label">CEP</label>
                <input type="text" name="cepTxt" id="cepTxt" class="form-control" placeholder="CEP" 
                value="{{$catequizando->cep}}" required>
            </div>

            <div class="col-2">
                <label for="numeroTxt" class="form-label">Número</label>
                <input type="txt" name="numeroTxt" class="form-control"
                value="{{$catequizando->numero}}" required>
            </div>

        </div>

        <div class="row  my-2">

          <div class="col-6">
              <label for="cidadeTxt" class="form-label">Cidade</label>
              <input type="text" name="cidadeTxt" class="form-control" placeholder="Cidade"
              value="{{$catequizando->cidade}}" required>
          </div>

          <div class="col-4">
              <label for="bairroTxt" class="form-label">Bairro</label>
              <input type="text" name="bairroTxt" class="form-control" placeholder="Bairro"
              value="{{$catequizando->bairro}}" required>
          </div>

          <div class="col-2">
              <label for="ufTxt" class="form-label">UF</label>
              <input type="text" name="ufTxt" class="form-control" placeholder="UF"
              value="{{$catequizando->uf}}" required>
          </div>
          <br>

    
        </div>
      </div>
      <div class="modal-footer">
        <button class="btn btn-warning">Alterar</button>
      </div>
      
    </form>
    </div>
  </div>
  </div>
{{-- Fim do Modal de de alterar endereço --}}


{{-- Inicio do Modal de de alterar responsável --}}
  
<div class="modal fade" id="altera-responsavel" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-md" role="document">
    <div class="modal-content bg-dark text-light w-70">
      <div class="modal-header">
        <h5 class="modal-title" id="alteraRespTitle">Alterar Responsável</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="{{route ("updateResponsavelCatequizando", ["id"=>$catequizando->idResp])}}" method="post" id="alterResposavelForm">
        @csrf
        <div class="modal-body">

          <div class="row  my-2">
            <div class="col-4">
                <label for="responsavelTxt">Nome</label>
                <input type="text" class="form-control" name="responsavelTxt" placeholder="Responsável"
                value="{{$catequizando->nomer}}" required>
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
                <input type="date" class="form-control" name="nascimentoResponTxt"
                value="{{$catequizando->nascimentor}}" required>
            </div>
          </div>
          <div class="row  my-2 ">
              <div class="col-4">
                <label for="estadoCivilCombo" class="form-label">Estado Civil</label>
                <select name="estadoCivilCombo" class="form-control">
                    <option value="Solteiro">Solteiro</option>
                    <option value="Viúvo(a)">Viúvo(a)</option>
                    <option value="Casado">Casado</option>
                    <option value="Divorciado">Divorciado</option>
                    <option value="Amasiado">Amasiado</option>
                </select>
              </div>
              <div class="col-4">
                  <label for="padrinhoTxt">Padrinho</label>
                  <input type="text" class="form-control" name="padrinhoTxt" placeholder="Padrinho"
                  value="{{$catequizando->padrinho}}" required>
              </div>
              <div class="col-4">
                  <label for="madrinhaTxt">Madrinha</label>
                  <input type="text" class="form-control" name="madrinhaTxt" placeholder="Madrinha"
                  value="{{$catequizando->madrinha}}" required>
              </div>
          </div>
          
      </div>
      <div class="modal-footer">
        <button class="btn btn-warning">Alterar</button>
      </div>
    </form>
    </div>
  </div>
 </div>
{{-- Fim do Modal de de alterar responsavel --}}

{{-- Alterar contato --}}

<div class="modal fade" id="altera-contato" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered modal-md" role="document">
    <div class="modal-content bg-dark text-light w-70">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Alterar contato</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="{{route('updateContatoCatequizando', ['id'=>$catequizando->idContato])}}" method="post" id="alteraContatoForm">
        @csrf
        <div class="modal-body">
          <div class="col-12">
            <label for="telefoneTxt" class="form-label">Telefone</label>
            <input type="text" name="telefone" id="telefoneTxt" class="form-control" placeholder="Número" value="{{$catequizando->telefone}}" required>
          </div>
          <div class="col-12" >
            <label for="celularTxt" class="form-label">Celular</label>
            <input type="text" name="celular" id="celularTxt" class="form-control" placeholder="Número" value="{{$catequizando->celular}}" required>
          </div>
          <div class="col-12">
            <label for="emailTxt" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="Email" value='{{$catequizando->email}}' required>
          </div>
        </div>
        
        <div class="modal-footer">
          <button class="btn btn-warning">Alterar</button>
        </div>
        
      </form>
      </div>
    </div>
  </div>
</div>

{{-- Fim do modal de Alterar contato --}}


{{-- Modal de Altera Dados --}}
<div class="modal fade" id="altera-dados" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm modal-dialog-centered modal-md" role="document">
    <div class="modal-content bg-dark text-light w-70">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Alterar contato</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="{{route('updateDados', ['id' => $catequizando->idC ])}}" method='POST' id="dadosForm">
        @csrf
        <div class="modal-body">
          <input type="text" name="nome" class="form-control my-3" id="nomeTxt" value="{{$catequizando->nomec}}" required>
          
          <input type="date" name="nascimentoTxt" class="form-control my-3" id="nascimentoTxt" value="{{$catequizando->nascimentoc}}" required>
        </div>

        <div class="modal-footer">
          <button class="btn btn-warning">Alterar</button>
        </div>
      </form>

      </div>
    </div>
  </div>

{{-- Fim do modal de Altera dados --}}