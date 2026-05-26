<?php

namespace App\Repositories;

use App\Repositories\Contracts\RepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Spatie\QueryBuilder\QueryBuilder;

abstract class BaseRepository implements RepositoryInterface
{
    protected Model $model;

    public function __construct()
    {
        $this->model = app($this->model());
    }

    abstract protected function model(): string;

    public function index(array $filters = [])
    {
        $query = QueryBuilder::for(get_class($this->model))
            ->allowedFilters($this->model->allowedFilters ?? [])
            ->allowedSorts($this->model->allowedSorts ?? [])
            ->allowedIncludes($this->model->allowedIncludes ?? []);

        return $query->paginate(request()->get('per_page', 15));
    }

    public function show(string $id)
    {
        return $this->model->findOrFail($id);
    }

    public function store(array $data)
    {
        return $this->model->create($data);
    }

    public function update(string $id, array $data)
    {
        $record = $this->show($id);
        $record->update($data);

        return $record->fresh();
    }

    public function destroy(string $id): bool
    {
        $record = $this->show($id);

        return $record->delete();
    }
}
