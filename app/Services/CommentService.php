<?php

namespace App\Services;

use App\Repositories\CommentRepositoryInterface;

class CommentService implements CommentServiceInterface
{
    /**
     * @var CommentRepositoryInterface
     */
    protected $repo;

    /**
     * CommentService constructor.
     * * @param CommentRepositoryInterface $repo
     */
    public function __construct(CommentRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Prepare data and handle comment creation.
     *
     * @param array $data
     * @return bool
     */
    public function handleCommentCreation(array $data): bool
    {
        $data['user_id'] = auth()->id();
        $data['comment_text'] = $data['content'];

        return $this->repo->store($data);
    }

    /**
     * Handle comment deletion logic.
     *
     * @param int|string $id
     * @return bool
     */
    public function handleCommentDeletion($id): bool
    {
        return $this->repo->delete($id);
    }
}
