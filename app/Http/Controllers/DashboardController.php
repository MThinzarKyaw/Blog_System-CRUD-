<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Eloquent with Pagination
        $posts = Post::with(['user', 'comments.user'])->latest()->paginate(3);
        return view('dashboard', compact('posts'));
    }
}
