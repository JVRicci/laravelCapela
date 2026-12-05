<?php

namespace App\Repositories;

use App\Models\contato;
use App\Repositories\Contracts\IContatoRepository;
use Illuminate\Database\Eloquent\Model;

class ContatoRepository extends BaseRepository implements IContatoRepository{
    public function __construct(contato $model)
    {
        parent::__construct($model);
    }
}