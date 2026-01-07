<?php

namespace App\Repositories;

/**
 * Interface CommentRepositoryInterface
 * @package App\Repositories
 */
interface CommentRepositoryInterface
{
    /**
     * @param array $data
     * @return bool
     */
    public function store(array $data): bool;

    /**
     * @param int|string $id
     * @return bool
     */
    public function delete($id): bool;
}
