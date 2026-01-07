<?php

namespace App\Http\Controllers;

use App\Services\PostServiceInterface;
use App\Http\Requests\StorePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    /**
     * @var PostServiceInterface
     */
    protected $postService;

    /**
     * PostController constructor.
     *
     * @param PostServiceInterface $postService
     */
    public function __construct(PostServiceInterface $postService)
    {
        $this->postService = $postService;
    }

    /**
     * Display a listing of posts on the dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        $posts = $this->postService->getAllPosts();

        return view('dashboard', compact('posts'));
    }

    /**
     * Store a newly created post in storage.
     *
     * @param StorePostRequest $request
     * @return RedirectResponse
     */
    public function store(StorePostRequest $request): RedirectResponse
    {
        $this->postService->handlePostCreation($request->all());

        return back()->with('success', 'Post Created Successfully!');
    }

    /**
     * Show the form for editing the specified post.
     *
     * @param Post $post
     * @return View
     */
    public function edit(Post $post): View
    {
        $this->authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified post in storage.
     *
     * @param StorePostRequest $request
     * @param Post $post
     * @return RedirectResponse
     */
    public function update(StorePostRequest $request, Post $post): RedirectResponse
    {
        $this->authorize('update', $post);

        $this->postService->handlePostUpdate($post->id, $request->all());

        return redirect()->route('dashboard')->with('success', 'Post Updated Successfully!');
    }

    /**
     * Remove the specified post from storage.
     *
     * @param int|string $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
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
