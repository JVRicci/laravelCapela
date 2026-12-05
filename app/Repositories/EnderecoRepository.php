<?php

namespace App\Repositories;

use App\Models\dizimista;
use App\Repositories\Contracts\IEnderecoRepository;
use Illuminate\Database\Eloquent\Collection;

class EnderecoRepository extends BaseRepository implements IEnderecoRepository{
    public function __construct(dizimista $model)
    {
        parent::__construct($model);
    }
}