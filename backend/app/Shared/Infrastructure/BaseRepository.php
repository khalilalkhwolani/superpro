<?php

namespace App\Shared\Infrastructure;

use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    // Common repository methods like find, save, etc.
    public function find($id)
    {
        return $this->model->find($id);
    }

    public function save(Model $model): void
    {
        $model->save();
    }
}