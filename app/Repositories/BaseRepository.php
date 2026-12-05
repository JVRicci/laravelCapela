<?php

namespace App\Repositories;

use App\Repositories\Contracts\IRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository implements IRepository {
    public function __construct(protected Model $model){}

    public function findAll(): Collection {
        return $this->model->all();
    }

    public function find(int $id): ?Model {
        return $this->model->find($id);
    }

    public function create(array $attributes): Model {
        return $this->model->create($attributes);
    }

    public function update(int $id, array $attributes): bool{
        return $this->model->where('id', $id)->update($attributes) > 0;
    }

    public function delete(int $id): bool{
        return $this->model->where('id', $id)->delete() > 0;
    }
}