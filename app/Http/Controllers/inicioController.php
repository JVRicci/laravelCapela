<?php

namespace App\Http\Controllers;

use App\Models\catequistas;
use App\Models\catequizandos;
use App\Models\contas;
use App\Models\contato;
use App\Models\dizimista;
use App\Models\dizimo;
use App\Models\doacoes;
use App\Models\encontros;
use App\Models\eventos;
use App\Models\faltas;
use App\Models\responsavel;
use App\Models\turmas;



use Illuminate\Http\Request;

class inicioController extends Controller
{
    //

    public function index(){

        //consulta encontro mais recente

        $encontro = encontros::orderBy('created_at','asc')->first();


        //função para ver dizimistas, por id, e seus valores

        $dizimistas = dizimo::select('idDizimista')->distinct('idDizimista')->get();

        $listaDizimistas = [];
        $dizimosPorDizimista = [];

        foreach ($dizimistas as $dizimos) array_push($listaDizimistas, $dizimos->idDizimista);
        foreach ($listaDizimistas as $dizimista) $dizimosPorDizimista[$dizimista]=dizimo::where('idDizimista', '=', $dizimista)->sum('qtdRecebida');

        // Ver quem doou mais 
        //$doador1 = doacoes::select('idDoador')->distinct('idDoador')->get();
        $doador1 = doacoes::get();

        $listaDoadores = [];

        foreach($doador1 as $doa1) array_push($listaDoadores, $doa1->idDoador);
        $listaDoadorFiltrada = array_count_values($listaDoadores);
        $maiorQtdDoacoes = max($listaDoadorFiltrada);




        dd($maiorQtdDoacoes);

        $doador = doacoes::distinct('idDoador')->count();
        $doacoes = doacoes::select('descricao')->where('idDoador','=',$doador)->get();

        return view('/inicio', ['encontros'=>$encontro, 'dizimo'=>number_format(max($dizimosPorDizimista),2), 'doacao'=>$doacoes]);
    }
}
