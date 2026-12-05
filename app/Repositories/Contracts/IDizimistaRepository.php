<?php

namespace App\Repositories\Contracts;

use App\Repositories\Contracts\IRepository;
use Illuminate\Database\Eloquent\Collection;

interface IDizimistaRepository extends IRepository
{
    public function searchWithDetails(?string $search = null): Collection;
}