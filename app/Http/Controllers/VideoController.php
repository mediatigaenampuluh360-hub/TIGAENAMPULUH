<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();
        $activeCategory = trim((string) $request->query('kategori', ''));

        $videos = collect();

        // 1. Collect published Posts that have video_file, video_url, or inline <video>/YouTube in content
        $postQuery = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->where(function ($q) {
                $q->where(fn ($w) => $w->whereNotNull('video_file')->where('video_file', '!=', ''))
                  ->orWhere(fn ($w) => $w->whereNotNull('video_url')->where('video_url', '!=', ''))
                  ->orWhere('content', 'like', '%<video%')
                  ->orWhere('content', 'like', '%youtube.com/embed%')
                  ->orWhere('content', 'like', '%youtu.be/%');
            })
            ->orderBy('published_at', 'desc');

        if ($activeCategory !== '') {
            $postQuery->whereHas('category', fn ($q) => $q->where('slug', $activeCategory));
        }

        foreach ($postQuery->get() as $post) {
            $videoUrl = $post->any_video_url;
            if (!$videoUrl) {
                continue;
            }

            $videos->push([
                'id' => 'post-' . $post->id,
                'title' => $post->title,
                'excerpt' => \Illuminate\Support\Str::limit($post->clean_excerpt, 150),
                'category_name' => $post->category->name ?? 'Video Berita',
                'category_slug' => $post->category->slug ?? 'video',
                'author' => $post->display_author,
                'duration' => $post->video_caption ? \Illuminate\Support\Str::limit($post->video_caption, 24) : 'VIDEO 360°',
                'views' => number_format((int) $post->views_count),
                'published_human' => $post->published_at ? $post->published_at->locale('id')->diffForHumans() : $post->created_at->locale('id')->diffForHumans(),
                'thumbnail' => !empty($post->image) ? $post->image_url : null,
                'video_url' => $videoUrl,
                'is_direct_video' => (bool) ($post->uploaded_video_url || $post->direct_video_link),
                'post_url' => '/post/' . $post->slug,
            ]);
        }

        // 2. Also include dedicated Galeri Video items when showing all videos
        if ($activeCategory === '') {
            foreach (Video::orderBy('created_at', 'desc')->get() as $vid) {
                $videos->push([
                    'id' => 'vid-' . $vid->id,
                    'title' => $vid->title,
                    'excerpt' => 'Liputan Galeri 360 Video TIGAENAMPULUH.ONLINE.',
                    'category_name' => 'Galeri Video',
                    'category_slug' => 'galeri-video',
                    'author' => 'Redaksi TIGAENAMPULUH',
                    'duration' => $vid->duration ?: '01:00',
                    'views' => number_format((int) $vid->views_count),
                    'published_human' => $vid->created_at ? $vid->created_at->locale('id')->diffForHumans() : 'Baru saja',
                    'thumbnail' => $vid->thumbnail ? asset('storage/' . $vid->thumbnail) : null,
                    'video_url' => asset('storage/' . $vid->video_file),
                    'is_direct_video' => true,
                    'post_url' => null,
                ]);
            }
        }

        $featuredVideo = $videos->first();

        return view('pages.video', compact('categories', 'videos', 'featuredVideo', 'activeCategory'));
    }
}
