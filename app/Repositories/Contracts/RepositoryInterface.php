<?php

namespace App\Repositories\Contracts;

interface RepositoryInterface
{
    public function index(array $filters = []);

    public function show(string $id);

    public function store(array $data);

    public function update(string $id, array $data);

    public function destroy(string $id): bool;
}
