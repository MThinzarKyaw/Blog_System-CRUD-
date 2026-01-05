<?php

namespace App\Repositories;

interface PostRepositoryInterface
{
    public function getAllWithRelations();
    public function findPostById($id);
    public function store(array $data);
    public function update($id, array $data);
    public function delete($id);
}
