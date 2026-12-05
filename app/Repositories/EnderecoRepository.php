<?php

namespace App\Repositories;

use App\Models\endereco;
use App\Repositories\Contracts\IEnderecoRepository;

class EnderecoRepository extends BaseRepository implements IEnderecoRepository{
    public function __construct(endereco $model)
    {
        parent::__construct($model);
    }
}