<?php

namespace App\Services;

interface CommentServiceInterface
{
    public function handleCommentCreation(array $data);
    public function handleCommentDeletion($id);
}
