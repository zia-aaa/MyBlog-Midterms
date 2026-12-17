<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    // display yung mga deleted users and blogs
    public function index()
    {
        $users = User::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        $blogs = Blog::onlyTrashed()
            ->with(['user', 'category'])
            ->latest('deleted_at')
            ->get();

        return view('trash.index', compact('users', 'blogs'));
    }

// pang restore ng user if want ibalik
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'User successfully restored!');
    }

    // restore para sa blog naman
    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog successfully restored!');
    }

    // forever delete blog only
    public function forceDeleteBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog permanently deleted!');
    }

    // forever delete sa user w/ blogs
    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($user) {

            $blogs = Blog::withTrashed()
                ->where('user_id', $user->id)
                ->get();

            foreach ($blogs as $blog) {
                $blog->forceDelete();
            }

            $user->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'User and their blogs and comments permanently deleted!');
    }
}
