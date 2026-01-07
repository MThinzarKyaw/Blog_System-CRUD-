<?php

namespace App\Repositories;

use App\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CommentRepository implements CommentRepositoryInterface
{
    /**
     * Store comment using Raw SQL Insert.
     *
     * @param array $data
     * return bool
     */
    public function store(array $data): bool
    {
        // Raw SQL Insert
        return DB::insert("INSERT INTO comments (post_id, user_id, comment_text, created_at, updated_at)
                           VALUES (?, ?, ?, ?, ?)", [
            $data['post_id'],
            $data['user_id'],
            $data['comment_text'],
            now(),
            now()
        ]);
    }

    /**
     * Delete comment using Raw SQL Delete.
     *
     * @param int|string $id
     * return bool
     */
    public function delete($id): bool
    {
        // Raw SQL Delete
        return DB::delete("DELETE FROM comments WHERE id = ?", [$id]);
    }
}
