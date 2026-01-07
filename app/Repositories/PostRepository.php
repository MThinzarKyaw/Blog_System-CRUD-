<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostRepository implements PostRepositoryInterface
{
    /**
     * Get paginated posts with User and Comment relations.
     *
     * @return mixed
     */
    public function getAllWithRelations()
    {
        return Post::with(['user', 'comments.user'])->latest()->paginate(3);
    }

    /**
     * Find a post by its primary key.
     *
     * @param int|string $id
     * @return Post
     */
    public function findPostById($id): Post
    {
        return Post::findOrFail($id);
    }

    /**
     * Store a new post record using Eloquent.
     *
     * @param array $data
     * @return Post
     */
    public function store(array $data): Post
    {
        return Post::create($data);
    }

    /**
     * Update post record using Query Builder.
     *
     * @param int|string $id
     * @param array $data
     * @return int
     */
    public function update($id, array $data): int
    {
        return DB::table('posts')
            ->where('id', $id)
            ->update(array_filter([
                'title' => $data['title'] ?? null,
                'content' => $data['content'] ?? null,
                'image' => $data['image'] ?? DB::raw('image'),
                'updated_at' => now()
            ]));
    }

    /**
     * Delete post record from database.
     *
     * @param int|string $id
     * @return bool|null
     */
    public function delete($id)
    {
        return Post::where('id', $id)->delete();
    }
}
