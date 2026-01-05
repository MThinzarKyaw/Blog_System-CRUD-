<?php

namespace App\Http\Controllers;

use App\Services\PostServiceInterface;
use App\Repositories\PostRepositoryInterface;
use App\Http\Requests\StorePostRequest;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;
    protected $postRepo;

    public function __construct(PostServiceInterface $postService, PostRepositoryInterface $postRepo)
    {
        $this->postService = $postService;
        $this->postRepo = $postRepo;
    }

    public function index()
    {
        $posts = $this->postRepo->getAllWithRelations();
        return view('dashboard', compact('posts'));
    }

    public function store(StorePostRequest $request)
    {
        $this->postService->handlePostCreation($request->validated());
        return back()->with('success', 'Post Created Successfully!');
    }

    public function edit($id)
    {
        $post = $this->postRepo->findPostById($id);

        $this->authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(StorePostRequest $request, $id)
    {
        $post = $this->postRepo->findPostById($id);

        $this->authorize('update', $post);

        $this->postService->handlePostUpdate($id, $request->validated());
        return redirect()->route('dashboard')->with('success', 'Post Updated Successfully!');
    }

    public function destroy($id)
    {
        $post = $this->postService->getPostById($id);

        // Authority Check
        if (auth()->id() !== $post->user_id) {
            return back()->withErrors(['error' => 'Unauthorized action.']);
        }

        $this->postService->deletePost($id);

        return back()->with('success', 'Post deleted successfully!');
    }
}
