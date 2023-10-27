<?php


namespace App\Http\Repositories;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\dizimista;

class dizimistaRepositorie extends Model{

    protected function get(request $req){
        
            if($req->search) {   
                return dizimista::join('enderecos','enderecos.id','=','dizimistas.idEndereco')
                ->join('contatos', 'contatos.id','=','dizimistas.idContato')
                ->select('dizimistas.id as id', 'dizimistas.nome as nome',
                'enderecos.endereco as endereco',
                'contatos.telefone as telefone',
                'contatos.celular as celular')->where('nome','like','%'.$req->search.'%')->get();
            }
            
            return dizimista::join('enderecos','enderecos.id','=','dizimistas.idEndereco')
            ->join('contatos', 'contatos.id','=','dizimistas.idContato')
            ->select('dizimistas.id as id', 'dizimistas.nome as nome',
            'enderecos.endereco as endereco',
            'contatos.telefone as telefone',
            'contatos.celular as celular')->get();
            
        
    }

}