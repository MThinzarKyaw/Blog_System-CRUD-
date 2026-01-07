<?php

namespace App\Services;

use App\Repositories\PostRepositoryInterface;
use Illuminate\Http\UploadedFile;

class PostService implements PostServiceInterface
{
    /**
     * @var PostRepositoryInterface
     */
    protected $repo;

    /**
     * PostService constructor.
     *
     * @param PostRepositoryInterface $repo
     */
    public function __construct(PostRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    /**
     * Get all posts with relations for dashboard.
     *
     * @return mixed
     */
    public function getAllPosts()
    {
        return $this->repo->getAllWithRelations();
    }

    /**
     * Handle business logic for creating a post.
     *
     * @param array $data
     * @return mixed
     */
    public function handlePostCreation(array $data)
    {
        $data['user_id'] = auth()->id();

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repo->store($data);
    }

    /**
     * Handle business logic for updating a post.
     *
     * @param int|string $id
     * @param array $data
     * @return mixed
     */
    public function handlePostUpdate($id, array $data)
    {
        $post = $this->repo->findPostById($id);

        if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
            if ($post->image && file_exists(public_path('uploads/posts/' . $post->image))) {
                unlink(public_path('uploads/posts/' . $post->image));
            }
            $data['image'] = $this->uploadImage($data['image']);
        }

        return $this->repo->update($id, $data);
    }

    /**
     * Helper method to upload images.
     *
     * @param UploadedFile $image
     * @return string
     */
    private function uploadImage(UploadedFile $image): string
    {
        $filename = time() . '.' . $image->extension();
        $image->move(public_path('uploads/posts'), $filename);

        return $filename;
    }

    /**
     * Fetch a single post by ID.
     *
     * @param int|string $id
     * @return mixed
     */
    public function getPostById($id)
    {
        return $this->repo->findPostById($id);
    }

    /**
     * Handle post deletion.
     *
     * @param int|string $id
     * @return bool
     */
    public function deletePost($id): bool
    {
        return $this->repo->delete($id);
    }
}
