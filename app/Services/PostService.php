<?php

namespace App\Services;

use App\Repositories\PostRepositoryInterface;

class PostService implements PostServiceInterface
{
    protected $repo;

    public function __construct(PostRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function handlePostCreation($data)
    {
        $data['user_id'] = auth()->id();
        if (isset($data['image'])) {
            $data['image'] = $this->uploadImage($data['image']);
        }
        return $this->repo->store($data);
    }

    public function handlePostUpdate($id, $data)
    {
        $post = $this->repo->findPostById($id);

        if (isset($data['image'])) {
            if ($post->image && file_exists(public_path('uploads/posts/' . $post->image))) {
                unlink(public_path('uploads/posts/' . $post->image));
            }
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repo->update($id, $data);
    }

    private function uploadImage($image)
    {
        $filename = time() . '.' . $image->extension();
        $image->move(public_path('uploads/posts'), $filename);
        return $filename;
    }

    public function getPostById($id)
    {
        return $this->repo->findPostById($id);
    }

    public function deletePost($id)
    {
        return $this->repo->delete($id);
    }
}
