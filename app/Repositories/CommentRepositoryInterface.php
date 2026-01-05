<?php

namespace App\Repositories;

interface CommentRepositoryInterface
{
    public function store(array $data);
    public function delete($id);
}
