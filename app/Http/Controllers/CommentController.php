<?php

namespace App\Http\Controllers;

use App\Services\CommentServiceInterface;
use App\Http\Requests\StoreCommentRequest;
use Illuminate\Http\RedirectResponse;

class CommentController extends Controller
{
    /**
     * @var CommentServiceInterface
     */
    protected $commentService;

    /**
     * CommentController constructor.
     * * @param CommentServiceInterface $commentService
     */
    public function __construct(CommentServiceInterface $commentService)
    {
        $this->commentService = $commentService;
    }

    /**
     * Store a newly created comment in storage.
     *
     * @param StoreCommentRequest $request
     * @return RedirectResponse
     */
    public function store(StoreCommentRequest $request): RedirectResponse
    {
        $this->commentService->handleCommentCreation($request->all());

        return back()->with('success', 'Comment Added Successfully!');
    }

    /**
     * Remove the specified comment from storage.
     *
     * @param int|string $id
     * @return RedirectResponse
     */
    public function destroy($id): RedirectResponse
    {
        $this->commentService->handleCommentDeletion($id);

        return back()->with('success', 'Comment Deleted Successfully!');
    }
}
