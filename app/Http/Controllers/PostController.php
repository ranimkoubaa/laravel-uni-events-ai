<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::published();

        if ($request->filled('q')) {
            $q = trim((string) $request->input('q'));
            $query->where(function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                    ->orWhere('excerpt', 'like', "%{$q}%")
                    ->orWhere('content', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $posts = $query->paginate(9)->withQueryString();

        // Évite le conflit ORDER BY / SELECT DISTINCT observé avec MySQL.
        $categories = Post::published()
            ->reorder()
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values()
            ->all();

        $featuredPost = Post::published()->first();

        return view('posts.index', compact('posts', 'categories', 'featuredPost'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_published, 404);

        $post->load(['author', 'event']);

        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->when($post->category, function ($query) use ($post) {
                $query->where('category', $post->category);
            })
            ->limit(3)
            ->get();

        return view('posts.show', compact('post', 'relatedPosts'));
    }
}
