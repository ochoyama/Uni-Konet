<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(): View
    {
        $stats = [
            'users_count' => User::count(),
            'posts_count' => Post::count(),
        ];

        $posts = Post::latest()->paginate(20);
        $users = User::latest()->paginate(20);

        return view('admin.index', compact('stats', 'posts', 'users'));
    }

    public function destroyPost(Post $post): RedirectResponse
    {
        $post->delete();

        return back()->with('status', 'Post deleted.');
    }
}