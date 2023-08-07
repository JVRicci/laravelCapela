<?php

namespace App\Http\Controllers;

use App\Contracts\EnderecoInterface;
use App\Http\Controllers\Controller;
use App\Models\catequistas;
use Illuminate\Http\Request;
use App\Models\catequizandos;
use App\Models\contato;
use App\Models\responsavel;
use App\Models\endereco;
use App\Repositories\Catequizando;

class catequizandoController extends Controller
{
    function updateDados(request $request){

        $id  =$request->id;
        $nome  =$request->nome;
        $nascimento  =$request->nascimentoTxt;

        catequizandos::where('id',$id)->update([
            'nome'=>$nome,
            'nascimento'=>$nascimento
        ]);

        return response()->json($request->id);
    }

    function updateEndereco(Request $req){
        $id = $req->id;     
        
        $query = endereco::whereId($id)->update([
            'endereco' => $req->enderecoTxt,
            'cep' => $req->cepTxt,
            'numero' => $req->numeroTxt,
            'cidade' => $req->cidadeTxt,
            'bairro' => $req->bairroTxt,
            'uf' => $req->ufTxt,
            
        ]);

        return response()->json([$id, $query]);
    }

    function updateResposavel(Request $req){

        $id= $req->id;

        $query = responsavel::whereId($id)->update([
            'responsavel'=> $req->responsavelTxt,
            'nascResponsavel'=>$req->nascimentoResponTxt , 
            'tipoCasamento' =>$req->tipoCasamentoCombo, 
            'estadoCivil'=>$req->estadoCivilCombo,
            'padrinho'=>$req->padrinhoTxt,
            'madrinha'=>$req->madrinhaTxt,
        ]);

        return $query;
    }

    function updateContato(request $req){
        $id = $req->id;

        $query = contato::whereId($id)->update([
            'telefone' => $req->telefone, 
            'celular' => $req->celular, 
            'email' => $req->email, 
        ]);
        
        return $query;
    }
}
