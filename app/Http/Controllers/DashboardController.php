<?php

namespace App\Http\Controllers;

use App\Models\Post;

class DashboardController extends Controller
{
    public function index()
    {
        /**
         * Display the dashboard with paginated posts.
         *
         * @return View
         */
        $posts = Post::with(['user', 'comments.user'])->latest()->paginate(3);

        return view('dashboard', compact('posts'));
    }
}
