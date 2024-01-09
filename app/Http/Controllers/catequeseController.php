<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\catequizandos;
use App\Models\catequistas;
use App\Models\turmas;
use App\Models\endereco;
use App\Models\contato;
use App\Models\responsavel;
use App\Models\encontros;
use App\Models\faltas;
use App\Models\anoscatequese;
use PhpParser\Node\Stmt\ElseIf_;

class catequeseController extends Controller
{
    public function index(){

        $catequizandos = DB::table('catequizandos')
        ->join('responsavels', 'responsavels.id','=','catequizandos.idResponsavel')
        ->select('catequizandos.id as id','catequizandos.nome as nome', 'responsavels.responsavel as responsavel')
        ->get();

        $turmas = DB::table('turmas')
        ->join('catequistas', 'catequistas.id','=','turmas.idCatequista')
        ->select('turmas.id as id','turmas.diaEncontro as diaEncontro', 'turmas.formacao as formacao',
        'catequistas.nome as nome')->get();
        
        $catequistas = DB::table('catequistas')->get();

        $anos = anoscatequese::orderBy('id','asc')-> get();
        return view('catequese/cons-catequese', ['catequizandos'=>$catequizandos, 'catequistas'=>$catequistas, 'turmas'=>$turmas, 'anos' =>$anos]);
    }

    //searchs

    //Serve para consultar as turmas de catequze
    public function search_catequizandos(Request $request){
        
        $turmas = DB::table('turmas')
        ->join('catequistas', 'catequistas.id','=','turmas.idCatequista')
        ->select('turmas.id as id','turmas.diaEncontro as diaEncontro','turmas.formacao as formacao',
        'catequistas.nome as nome', 'catequistas.ativo as ativo')
        ->where('formacao','like','%'.$request->anoCatequeseCombo.'%')->get();
        
        
        // dd($request->anoCatequeseCombo);

        return response()->json($turmas);
    
    }
    
    //Consulta de catequizando na barra de pesquisa da view da catequse( tela inicial)
    public function search_cons_catequizando(Request $request){
        $catequizandos = DB::table('catequizandos')
        ->join('responsavels', 'responsavels.id','=','catequizandos.idResponsavel')
        ->select('catequizandos.id as id','catequizandos.nome as nome', 'responsavels.responsavel as responsavel')
        ->where('nome','like','%'.$request->nome."%")->get();
        return response()->json($catequizandos); 
    }
    
    //Consulta de catequizando na barra de pesquisa da view da sala
    public function search_catequizando_turma(Request $req){
        (int)$id = $req->id;
        (string)$nome = $req->catequizandoTxt;

        $query = DB::table('catequizandos')
        ->join('faltas', 'faltas.idcatequizando','=','catequizandos.id')
        ->select('catequizandos.id as id','catequizandos.nome as nome','catequizandos.ativo as ativo')
        ->selectRaw('(select SUM(faltasCatequese) from faltas where faltas.idcatequizando = catequizandos.id) as faltaEncontro')
        ->selectRaw('(select SUM(faltasMissa) from faltas where faltas.idcatequizando = catequizandos.id) as faltaMissa')
        ->where('idTurma','=',$id)
        ->where('nome', 'like', '%'.$nome.'%') //adcionar and clause para like
        ->get()->unique('nome');
        
        $catequizandos = [];

        foreach ($query as $q)
            array_push($catequizandos,$q);

        return response()->json($catequizandos);
        
    }

    //Altera a sala do catequizando. Quando se coloca o catequizando na turma, é chamado essa função
    public function cad_catequizando_turma(Request $req) {
        $semSalaCombo = $req->semSalaCombo;
        
        forEach($semSalaCombo as $id){
            
            catequizandos::where('id',$id)->
            update(['idTurma'=>$req->idTxt,]);

            faltas::where('idCatequizando',$id)->delete();
            
            faltas::create([
                'idCatequizando'=>$id,
                'faltasCatequese'=>0,
                'faltasMissa'=> 0,
                'estado' =>'Ativo'
            ]);
        }


        return 1;
    }

    //Ao acessar a turma pela view de pesquisa, é chamada essa função pela rota
    public function cons_turma(){
        $id = request('id');

        $turma = DB::table('turmas')
        ->join('catequistas', 'catequistas.id','=','turmas.idCatequista')
        ->select('turmas.id as id','turmas.diaEncontro as diaEncontro','turmas.formacao as formacao',
        'catequistas.nome as nome', 'catequistas.ativo as ativo')
        ->where('turmas.id','=',$id)->first();

        $catequizandos = DB::table('catequizandos')
        ->join('faltas', 'faltas.idcatequizando','=','catequizandos.id')
        ->select('catequizandos.id as id','catequizandos.nome as nome','catequizandos.ativo as ativo')
        ->selectRaw('(select SUM(faltasCatequese) from faltas where faltas.idcatequizando = catequizandos.id or faltasCatequese is null) as faltaEncontro')
        ->selectRaw('(select SUM(faltasMissa) from faltas where faltas.idcatequizando = catequizandos.id or faltasMissa is null) as faltaMissa')
        ->where('idTurma','=',$id)
        ->get()->unique('nome');


        $encontros = DB::table('encontros')->join('turmas','turmas.id','=','encontros.idTurma')->
        select('encontros.id as id','encontros.descricao as descricao','encontros.created_at as diaEncontro')->
        where('idTurma','=',$id)->get();

        
        $catSemSala = DB::table('catequizandos')->
        select('catequizandos.id as id','catequizandos.nome as nome', 'catequizandos.idTurma as idTurma')->where('idTurma','!=',$id)->get();


        return view('catequese/cons-sala', ['turma'=>$turma, 'catequizandos'=>$catequizandos, 'catSemSala'=>$catSemSala,
        'encontros'=>$encontros, ]);
    }

    //função responsavel pela tela de visualização do catequizando
    public function cons_catequizando(Request $req){
        $id = (int)$req->id;

        $catequizando = DB::table('catequizandos')->
        join('responsavels','responsavels.id','=','catequizandos.idResponsavel')->
        join('enderecos','enderecos.id', '=','catequizandos.idEndereco')->
        join('contatos','contatos.id','=','catequizandos.idContato')->
        join('turmas','turmas.id','=','catequizandos.idTurma')->
        select('catequizandos.id as idC', 'catequizandos.nome as nomec', 'catequizandos.nascimento as nascimentoc',
        'responsavels.id as idResp', 'responsavels.responsavel as nomer', 'responsavels.nascResponsavel as nascimentor', 'responsavels.tipoCasamento as casamento',
        'responsavels.padrinho as padrinho', 'responsavels.madrinha as madrinha','responsavels.estadoCivil as estadoCivilResponsavel',
        'contatos.id as idContato','contatos.telefone as telefone', 'contatos.celular as celular', 'contatos.email as email',
        'enderecos.id as idEnd', 'enderecos.endereco as endereco', 'enderecos.cep as cep', 'enderecos.numero as numero', 'enderecos.cidade as cidade',
        'enderecos.bairro as bairro', 'enderecos.uf as uf',
        'turmas.formacao as turma')->
        where('catequizandos.id',$id)->first();

        // dd(catequizandos::where("id", $id)->first());
        
        $faltas = faltas::
        join('encontros','encontros.id','=','faltas.idEncontro')->
        where('idCatequizando',$id)->get();

        $faltasSoma = DB::table('faltas')
        ->selectRaw('(select SUM(faltasCatequese) from faltas where faltas.idcatequizando = '.$id.' or faltasCatequese is null) as faltaEncontro')
        ->selectRaw('(select SUM(faltasMissa) from faltas where faltas.idcatequizando = '.$id.' or faltasMissa is null) as faltaMissa')
        ->where('idCatequizando',$id)
        ->first();

        $turmas = anoscatequese::get();


        return view('catequese/cons-catequizando',['catequizando'=>$catequizando, 'faltas'=>$faltas, 'soma' => $faltasSoma, "turmas" => $turmas]);
        //return ($catequizando);
    }

    //listar encontros da turma
    public function searchEncontros(Request $request){
        $id = $request->id;

        $encontros = DB::table('encontros')->join('turmas','turmas.id','=','encontros.idTurma')->
        select('encontros.id as id','encontros.descricao as descricao','encontros.created_at as diaEncontro')->
        where('idTurma','=',$id)->get();

        forEach($encontros as $e)
        $e->diaEncontro = \Carbon\Carbon::parse($e->diaEncontro)->format('d/m/Y');

        return response()->json($encontros);
    }

    //Função responsavel por listar as faltas no modal de encontros na view turma
    public function listaFaltasNoEncontro(Request $request){
        $idEncontro = $request->id;

        $faltas = faltas::join('catequizandos', 'catequizandos.id', '=', 'faltas.idCatequizando')->
        select('catequizandos.nome as nome')->
        where('idEncontro','=',$idEncontro)->get();
        
        return response()->json($faltas);
    }

    //alterações
    public function removerCateqTurma(request $request){

        $excluirFaltasCatequizando = faltas::where('idCatequizando', $request->idRemover)
            ->where('faltasCatequese', '!=' , 0)
            ->delete();

        catequizandos::where("id",'=',$request->idRemover)->update([
            'idTurma'=>0,
        ]);

        return back();
    }

    //Exclui encontro e faltas relacionadas
    public function delete_encontro(request $request){
        // faltas::where('idEncontro',$request->idRemoverEncontro)->update(['idEncontro'=>null]);
        faltas::where('idEncontro',$request->idRemoverEncontro)->delete();
        $encontros = encontros::where('id',$request->idRemoverEncontro)->delete();

        return $encontros;
    }

    //Excluir Turmas
    public function excludeTurma(Request $req){

        $id = $req->id;

        $catequizandosDessaSala = catequizandos::select('id')->where('idTurma', $id)->get();
        
        foreach ($catequizandosDessaSala as  $catequizando) {

            $excluirFaltasCatequizando = faltas::where('idCatequizando', $catequizando->id )
            ->where('faltasCatequese', '!=' , 0)
            ->delete();
            $atualizaSalaCatequizando = catequizandos::where("id", $catequizando->id)->update(['idTurma'=>0]);

        }

        $deleteTurma = turmas::where('id', $id)->delete();
        return $deleteTurma;

    }
    
    //Cadastros
    public function cad_turma(request $request){

        $query = turmas::create([
            'idCatequista'=>$request->catequistaCombo,
            'diaEncontro'=>$request->diaEncontroCombo,
            'formacao'=>$request->formacaoCombo,
        ]);
        return response()->json($query);
    }

    public function cad_catequista(request $request){
        $end = endereco::create([
            'endereco'=>$request->enderecoTxt,
            'cep' => $request->cepTxt,
            'numero'=>$request->numeroTxt,
            'cidade'=>$request->cidadeTxt,
            'bairro'=>$request->bairroTxt,
            'uf' =>$request->ufTxt,
        ]);

        $cont = contato::create([
            'telefone' => $request->telefoneTxt,
            'celular' => $request->celularTxt,
            'email' => $request->emailTxt,
        ]);
        catequistas::create([
            'idContato' => $cont->id,
            'idEndereco' => $end->id,
            'idTurma'=>0,
            'nome'=>$request->nomeTxt,
            'nascimento' => $request->nascimentoTxt,
            'ativo'=> 'Ativo',
            
        ]);

        return back();

    }

    public function cad_catequizando(request $request){
        
        $end = endereco::create([
            'endereco'=>$request->enderecoTxt,
            'cep' => $request->cepTxt,
            'numero'=>$request->numeroTxt,
            'cidade'=>$request->cidadeTxt,
            'bairro'=>$request->bairroTxt,
            'uf' =>$request->ufTxt,
        ]);

        $cont = contato::create([
            'telefone' => $request->telefoneTxt,
            'celular' => $request->celularTxt,
            'email' => $request->emailTxt,
        ]);

        $respons = responsavel::create([
            'responsavel' => $request->responsavelTxt,
            'nascResponsavel'=>$request->nascimentoResponTxt,
            'estadoCivil'=>$request->tipoCasamentoCombo,
            'tipoCasamento'=>$request->tipoCasamentoCombo,
            'padrinho'=>$request->padrinhoTxt, 
            'madrinha'=>$request->madrinhaTxt
        ]);

        //protected $fillable = ['idContato', 'idEndereco', 'idResponsavel', 'idTurma','nome','nascimento',
        //'faltas', 'ativo', 'turma','faltaEncontro', 'faltaMissa'];

        //protected $fillable =['responsavel', 'nascResponsavel', 'estadoCivil', 'tipoCasamento', 'padrinho', 'madrinha'];
        $catequizando = catequizandos::create([
            'idContato' => $cont->id,
            'idEndereco' => $end->id,
            'idResponsavel' => $respons->id,
            'idTurma'=>1,
            'nome'=>$request->nomeTxt,
            'nascimento' => $request->nascimentoTxt,
            'ativo'=> 'Ativo',
            
        ]);

        faltas::create([
            'idCatequizando'=> $catequizando->id,
            'faltasCatequese'=> 0,
            'faltasMissa'=> 0,
            'estado'=>'Ativo'
        ]);

        return response()->json($catequizando);
    }

    //Registra encontro
    public function cad_encontro(request $request){
        
        $presencas = $request->presencaCheck;
        
        $query = encontros::create([
            'idTurma'=>$request->turmaTxt,
            'descricao'=>$request->descricaoTxt
        ]);  

        foreach ($presencas as $p){
            
            faltas::create([
                'idCatequizando'=> $p,
                'faltasCatequese'=> 1,
                'faltasMissa'=> 0,
                'estado'=>'ativo',
                'idEncontro' => $query->id
            ]);
        
        }

        return response()->json($query->id);
    }


    public function altera_falta(request $request){
        $id = $request->idC;
        $faltaC = $request->faltaCTxt;
        $faltaM = $request->faltaMTxt;

        $query = faltas::where('idCatequizando', $id)->update([
            'faltasCatequese'=>$faltaC,
            'faltasMissa'=>$faltaM
        ]);

        if($faltaC >= 5 || $faltaM >= 5){
            faltas::where('idCatequizando', $id)->update([
                'estado'=>'Reprovado',
            ]);
        }
        else{
            faltas::where('idCatequizando', $id)->update([
                'estado'=>'Ativo',
            ]);
        }

        return response()->json($id);

    }
}
