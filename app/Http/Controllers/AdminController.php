<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\SystemLog;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    public function dashboard()
    {
        // For admin to see all posts + total counts
        $posts = Post::with('user')->latest()->get();
        $totalPosts = Post::count();
        $totalUsers = User::count();

        return view('admin.dashboard', compact('posts', 'totalPosts', 'totalUsers'));
    }

    public function editPost(Post $post)
    {
        return view('admin.edit-post', compact('post'));
    }

    public function updatePost(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $post->update($request->only('title', 'content'));

        return redirect()->route('admin.dashboard')->with('success', 'Post updated successfully.');
    }

    public function deletePost(Post $post)
    {
        $post->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Post deleted successfully.');
    }

    public function users()
    {
        $users = User::all();
        return view('admin.users', compact('users'));
    }

    public function destroyUser(User $user)
    {
        // to prevent deleting other admins
        if ($user->is_admin) {
            return redirect()->route('admin.users')
                ->with('error', 'You cannot delete another admin account.');
        }

        $user->delete();

        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }


    public function logs()
    {
        $logs = SystemLog::with('user')->latest()->paginate(10);
        return view('admin.tabs.logs', compact('logs'));
    }
}
