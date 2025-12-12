<?php

namespace App\Repositories;

interface EventRepositoryInterface
{
    public function all();
    public function getAllPaginated($perPage = 10, $filters = []);
    public function find($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}
