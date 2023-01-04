<?php

namespace App\Http\Controllers;

use App\Models\catequistas;
use App\Models\catequizandos;
use App\Models\contas;
use App\Models\contato;
use App\Models\dizimista;
use App\Models\dizimo;
use App\Models\doacoes;
use App\Models\doadores;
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

        $encontro = encontros::orderBy('created_at','desc')->first();
        $turma = turmas::where('id','=',$encontro->idTurma)->get();


        //==================================================================================================================

        //função para ver dizimistas, por id, e seus valores

        $dizimistas = dizimo::select('idDizimista')->distinct('idDizimista')->get();

        $listaDizimistas = [];
        $dizimosPorDizimista = [];

        foreach ($dizimistas as $dizimos) array_push($listaDizimistas, $dizimos->idDizimista);
        foreach ($listaDizimistas as $dizimista) $dizimosPorDizimista[$dizimista]=dizimo::where('idDizimista', '=', $dizimista)->sum('qtdRecebida');

        //ordena pela qtd maior doada
        arsort($dizimosPorDizimista);
        $idDizimistaMaior = key($dizimosPorDizimista);

        $dizimos = dizimo::select('qtdRecebida')->where('idDizimista','=',$idDizimistaMaior)->get();
        $valorTotalDizimo = 0;

        //formata valor somado de dizimo
        foreach($dizimos as $d){
            $valorAtual = strtr($d->qtdRecebida, ',','.');
            $valorTotalDizimo= $valorTotalDizimo+(floatval($valorAtual));
            $valorTotalDizimo= number_format($valorTotalDizimo, 2);
            // $valorTotalDizimo= strtr($valorTotalDizimo,'.',',');

        }

        $dizimistaSelecionado = dizimista::select('nome')->where('id','=',$idDizimistaMaior)->get();

        //divide o nome em um array com cada palavra
        foreach($dizimistaSelecionado as $d){
            $nomeDizimistaArray = explode(' ', $d->nome);
        }
        //nome resumido, array_shift pega o primeiro nome e o array_pop o ultomo
        $nomeDizimistaResumido = array_shift($nomeDizimistaArray) .' ' . array_pop($nomeDizimistaArray);


        //==================================================================================================================

        // Ver quem doou mais 

        //$doador1 = doacoes::select('idDoador')->distinct('idDoador')->get();
        $doador1 = doacoes::get();

        $listaDoadores = [];

        //Preenche valores do array com o id do banco e valores totais de doações
        foreach($doador1 as $doa1) array_push($listaDoadores, $doa1->idDoador);
        
        $listaDoadorFiltrada = array_count_values($listaDoadores);

        // Ordena valores pela quantidade total doada de cada ID
        arsort($listaDoadorFiltrada);

        //Id de quem  mais doou
        $idDoadorMaior = (key($listaDoadorFiltrada));

        //pega valor maximo de doações
        $maiorQtdDoacoes = max($listaDoadorFiltrada);

        $doador = doadores::where('id','=',$idDoadorMaior)->get();

        
        foreach($doador as $d){
            $nomeDoadorArray = explode(' ', $d->nome);
        }
        $doador = array_shift($nomeDoadorArray) .' ' . array_pop($nomeDoadorArray);

        //$doacoes = doacoes::select('descricao')->where('idDoador','=',$doador)->get();

        return view('/inicio', ['encontros'=>$encontro, 'turma'=>$turma, 
        'dizimo'=>$valorTotalDizimo, 'dizimista'=>$nomeDizimistaResumido,
        'doador'=>$doador, 'qtdDoacoes'=>$maiorQtdDoacoes]);
    }
}
