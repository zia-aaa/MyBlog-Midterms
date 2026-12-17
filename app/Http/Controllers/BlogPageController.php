<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use HTMLPurifier;
use HTMLPurifier_Config;

class BlogPageController extends Controller
{
    // this will clean the blog's content using HTML Purifier
    private function cleanBlogBody($body)
    {
        $config = HTMLPurifier_Config::createDefault();

        $settings = config('purifier.settings.default', []);

        foreach ($settings as $key => $value) {
            $config->set($key, $value);
        }

        $cachePath = storage_path('app/purifier');

        if (!is_dir($cachePath)) {
            mkdir($cachePath, 0755, true);
        }

        $config->set('Cache.SerializerPath', $cachePath);

        $purifier = new HTMLPurifier($config);

        return $purifier->purify($body);
    }

    // para madisplay lahat ng blogs 
    public function showBlogs(Request $request)
    {
        $blogs = Blog::with(['user', 'category', 'tags'])

            // search blog titles
            ->when($request->q, function ($query, $search) {
                $query->where('title', 'LIKE', '%' . $search . '%');
            })

            // filter by author
            ->when($request->author, function ($query, $authorId) {
                $query->where('user_id', $authorId);
            })

            // filter by category
            ->when($request->category, function ($query, $categoryId) {
                if ($categoryId === 'none') {
                    $query->whereNull('category_id');
                } else {
                    $query->where('category_id', $categoryId);
                }
            })

            ->when($request->tag, function ($query, $tagId) {
                $query->whereHas('tags', function ($tagQuery) use ($tagId) {
                    $tagQuery->where('tags.id', $tagId);
                });
            })

            ->latest()
            ->paginate(9)
            ->withQueryString();

        $selectedTag = null;

        if ($request->tag) {
            $selectedTag = Tag::find($request->tag);
        }

        $authors = User::whereHas('blogs')
            ->orderBy('name')
            ->get();

        $categories = Category::orderBy('name')->get();

        return view('blogs.all-blogs', compact(
            'blogs',
            'selectedTag',
            'authors',
            'categories'
        ));
    }

    // for individual blogs w/ details & comments 
    public function showBlogDetails(Blog $blog)
    {

        $blog->load([
            'user',
            'category',
            'tags',
            'comments.user'
        ]);

        $blog->body = $this->cleanBlogBody($blog->body);

        $users = User::all();

        return view('blogs.blog-details', compact('blog', 'users'));
    }

    // pang save ng comment sa blog
    public function saveComment(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string|max:1000'
        ]);

        Comment::create([
            'blog_id' => $blog->id,
            'user_id' => $request->user_id,
            'body' => $request->body
        ]);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Comment posted successfully!');
    }

    // for deleting a comment
    public function deleteComment(Comment $comment)
    {
        $blogId = $comment->blog_id;

        $comment->delete();

        return redirect()
            ->route('blogs.show', $blogId)
            ->with('success', 'Comment deleted successfully!');
    }

    //to display the form para pang new blog
    public function showBlogForm()
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blogs.write-blog', compact(
            'users',
            'categories',
            'tags'
        ));
    }

    // save a new blog
    public function saveBlog(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $cleanBody = $this->cleanBlogBody($request->body);

        $blog = Blog::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $cleanBody
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect('/blogs')
            ->with('success', 'Blog published successfully!');
    }

    // for editing the blog
    public function editBlog(Blog $blog)
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        $selectedTags = $blog->tags->pluck('id')->toArray();

        return view('blogs.edit-blog', compact(
            'blog',
            'users',
            'categories',
            'tags',
            'selectedTags'
        ));
    }

    // for updating the blog
    public function updateBlog(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $cleanBody = $this->cleanBlogBody($request->body);

        $blog->update([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $cleanBody
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect('/blogs')
            ->with('success', 'Blog updated successfully!');
    }

    // for deleting the blog
    public function deleteBlog(Blog $blog)
    {
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog moved to Trash successfully!');
    }
}
