<?php

namespace App\Services;

/**
 * Interface PostServiceInterface
 * @package App\Services
 */
interface PostServiceInterface
{
    /**
     * @param array $validatedData
     * @return mixed
     */
    public function handlePostCreation(array $validatedData);

    /**
     * @param int|string $id
     * @param array $validatedData
     * @return mixed
     */
    public function handlePostUpdate($id, array $validatedData);

    /**
     * @param int|string $id
     * @return mixed
     */
    public function getPostById($id);

    /**
     * @return mixed
     */
    public function getAllPosts();

    /**
     * @param int|string $id
     * @return bool
     */
    public function deletePost($id): bool;
}
