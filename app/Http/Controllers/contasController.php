<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use App\Models\contas;
use App\Models\User;
use Illuminate\Http\Request;

class contasController extends Controller
{
    
    public function search(Request $request){
        $estado = request("estado");
        $categoria = request("categoriaOpt");
        $vencimento = request("vencimentoDate");
        $periodo = request("periodoOpt");
        $responsavelTxt = request("responsavelOpt");

        $responsavel = User::all();
        
        if($periodo == ""){
            $contas = contas::where("estado","like","%".$estado."%")
            ->where("categoria","like","%".$categoria."%")
            ->where("responsavel","like","%".$responsavelTxt."%")->get();
        
            return view('components/contas/contas', ['contas'=>$contas], ['responsavel'=>$responsavel]);
            
        }
        else if ($periodo == "antes"){
            $contas = contas::where("estado","like","%".$estado."%")
            ->where("categoria","like","%".$categoria."%")
            ->where("vencimento","<=",$vencimento)
            ->where("responsavel","like","%".$responsavelTxt."%")->get();
        
            return view('components/contas/contas', ['contas'=>$contas], ['responsavel'=>$responsavel]);
        }
        if ($periodo == "depois"){

            $contas = contas::where("estado","like","%".$estado."%")
            ->where("categoria","like","%".$categoria."%")
            ->where("vencimento",">=",$vencimento)
            ->where("responsavel","like","%".$responsavelTxt."%")->get();
        
            return view('components/contas/contas', ['contas'=>$contas], ['responsavel'=>$responsavel]);

        }
        else{

            $contas = contas::all();
        }

        return $periodo;
        
    }


    public function store_conta(request $request){
        //['descricao', 'valor','categoria','fornecedor','vencimento','responsavel',
        //'pagamento','formaPagamento','estado'];
        contas::create([
            'descricao'=>$request->descricaoTxt,
            'valor'=>$request->valorTxt,
            'categoria'=>$request->categoriaCombo,
            'fornecedor'=>$request->fonecedorTxt,
            'vencimento'=>$request->vencimentoDate,
            'responsavel'=>$request->responsavelCombo,//$request->responsavelCombo,
            'pagamento'=>$request->pagamentoDate,
            'formaPagamento'=>$request->pagamentoCombo,
            'estado'=>$request->estadoCombo
        ]);
        return back();
    }
}
