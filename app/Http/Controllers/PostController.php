<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a single post by slug.
     */
    public function show($slug)
    {
        $decoded = urldecode((string) $slug);
        $normalized = \Illuminate\Support\Str::slug($decoded);

        // 1. Fetch post with category and author/user relationships (supports legacy slugs containing spaces/slashes)
        $post = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->where(function ($q) use ($slug, $decoded, $normalized) {
                $q->where('slug', $slug)
                  ->orWhere('slug', $decoded)
                  ->orWhere('slug', $normalized);
            })
            ->firstOrFail();

        // 2. Increment views count
        $post->increment('views_count');

        // 3. Fetch categories for layout navigation/sidebar
        $categories = Category::all();

        // 4. Fetch related posts (same category, excluding current post)
        $relatedPosts = Post::where('category_id', $post->category_id)
            ->where('id', '!=', $post->id)
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->take(3)
            ->get();

        // 5. Fetch popular posts for sidebar
        $popular = Post::with('category')
            ->where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return view('pages.show', compact('post', 'categories', 'relatedPosts', 'popular'));
    }

    /**
     * Display category posts archive by category slug.
     */
    public function category($slug)
    {
        // 1. Find category by slug
        $category = Category::where('slug', $slug)->firstOrFail();

        // 2. Fetch all categories
        $categories = Category::all();

        // 3. Fetch posts under this category
        $posts = Post::with(['category', 'user'])
            ->where('category_id', $category->id)
            ->where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->paginate(10); // Standard pagination

        // 4. Fetch popular posts for sidebar
        $popular = Post::with('category')
            ->where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        return view('pages.category', compact('category', 'categories', 'posts', 'popular'));
    }
}
