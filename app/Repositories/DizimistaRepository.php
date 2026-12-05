<?php
namespace App\Repositories;

use App\Models\dizimista;
use App\Repositories\Contracts\IDizimistaRepository;
use Illuminate\Database\Eloquent\Collection;

class DizimistaRepository extends BaseRepository implements IDizimistaRepository{
    public function __construct(dizimista $model) {
        parent::__construct($model);
    }

    public function searchWithDetails(?string $search = null): Collection
    {
        $query = $this->model->newQuery()
            ->join('enderecos', 'enderecos.id', '=', 'dizimistas.idEndereco')
            ->join('contatos', 'contatos.id', '=', 'dizimistas.idContato')
            ->select(
                "dizimistas.id",
                "dizimistas.nome",
                "enderecos.endereco",
                "contatos.telefone",
                "contatos.celular"
            );

        if ($search) {
            $query->where("dizimistas.nome", "like", "%{$search}%");
        }

        return $query->get();
    }
}