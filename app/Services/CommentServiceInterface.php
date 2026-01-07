<?php

namespace App\Services;

/**
 * Interface CommentServiceInterface
 * @package App\Services
 */
interface CommentServiceInterface
{
    /**
     * @param array $data
     * @return bool
     */
    public function handleCommentCreation(array $data): bool;

    /**
     * @param int|string $id
     * @return bool
     */
    public function handleCommentDeletion($id): bool;
}
