<?php

namespace App\Services;

use App\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Facades\Gate;

class CommentService implements CommentServiceInterface
{
    protected $repo;

    public function __construct(CommentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function handleCommentCreation(array $data)
    {
        $data['user_id'] = auth()->id();
        $data['comment_text'] = $data['content'];

        return $this->repo->store($data);
    }

    public function handleCommentDeletion($id)
    {
        return $this->repo->delete($id);
    }
}
