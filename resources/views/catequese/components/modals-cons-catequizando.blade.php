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
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Faltas de {{$catequizando->nomec}}</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <form action="">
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
              </tbody>
            </table>
        </form>
      </div>
    </div>
  </div>
  {{-- Fim do Modal de consulta --}}
