<?php

namespace App\Services;

interface PostServiceInterface
{
    public function handlePostCreation($validatedData);
    public function handlePostUpdate($id, $validatedData);
    public function getPostById($id);
    public function deletePost($id);
}
