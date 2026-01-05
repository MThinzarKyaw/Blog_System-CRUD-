<?php

namespace App\Repositories;

use App\Repositories\CommentRepositoryInterface;
use Illuminate\Support\Facades\DB;

class CommentRepository implements CommentRepositoryInterface
{
    public function store(array $data)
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

    public function delete($id)
    {
        // Raw SQL Delete
        return DB::delete("DELETE FROM comments WHERE id = ?", [$id]);
    }
}
