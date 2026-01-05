<?php

namespace App\Http\Controllers;

use App\Services\CommentServiceInterface;
use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentServiceInterface $commentService)
    {
        $this->commentService = $commentService;
    }

    public function store(StoreCommentRequest $request)
    {
        $this->commentService->handleCommentCreation($request->validated());

        return back()->with('success', 'Comment Added Successfully!');
    }

    public function destroy($id)
    {
        $this->commentService->handleCommentDeletion($id);

        return back()->with('success', 'Comment Deleted Successfully!');
    }
}
