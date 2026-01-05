<?php

namespace App\Repositories;

use App\Models\Post;
use Illuminate\Support\Facades\DB;

class PostRepository implements PostRepositoryInterface
{

    public function getAllWithRelations()
    {
        return Post::with(['user', 'comments.user'])->latest()->paginate(3);
    }

    public function findPostById($id)
    {
        return Post::findOrFail($id);
    }

    public function store(array $data)
    {
        // Create: Eloquent
        return Post::create($data);
    }

    public function update($id, array $data)
    {
        return DB::table('posts')
            ->where('id', $id)
            ->update(array_filter([
                'title' => $data['title'],
                'content' => $data['content'],
                'image' => $data['image'] ?? DB::raw('image'),
                'updated_at' => now()
            ]));
    }

    public function delete($id)
    {
        return Post::where('id', $id)->delete();
    }
}
