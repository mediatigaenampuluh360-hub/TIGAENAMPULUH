<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Post;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch categories
        $categories = Category::all();

        // 2. Trending pill hashtags (TREN HARI INI)
        $trending = [
            '360Nasional',
            '360Daerah',
            '360CekFakta',
            '360Video',
            '360Opini',
            'Ekonomi',
            'Tekno',
            'GayaHidup',
            'Olahraga',
            'SabangSampaiMerauke',
        ];

        $search = trim((string) $request->query('search', ''));

        // 3. Fetch published posts (with optional search filter)
        $query = Post::with(['category', 'user'])
            ->where('status', 'published')
            ->orderBy('published_at', 'desc');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($catQ) use ($search) {
                      $catQ->where('name', 'like', "%{$search}%");
                  });
            });
            $allPublishedPosts = $query->get();
            $headline = null;
            $heroSlides = collect();
            $tickerPosts = Post::with('category')->where('status', 'published')->orderBy('published_at', 'desc')->take(10)->get();
            $sideHeadlines = collect();
            $latestGrid = collect();
            $posts = $allPublishedPosts;
        } else {
            $allPublishedPosts = $query->get();
            $headline = $allPublishedPosts->first();
            $heroSlides = $allPublishedPosts->take(5)->values();
            $tickerPosts = $allPublishedPosts->take(10)->values();
            $sideHeadlines = $allPublishedPosts->slice(1, 4);
            $latestGrid = $allPublishedPosts->slice(5, 4);
            if ($latestGrid->count() < 4 && $allPublishedPosts->count() > 1) {
                $latestGrid = $allPublishedPosts->slice(0, 4);
            }
            $posts = $allPublishedPosts->slice(4, 6);
            if ($posts->isEmpty() && $allPublishedPosts->count() > 0) {
                $posts = $allPublishedPosts->take(6);
            }
        }

        // 4. Fetch popular posts (top 5 by views_count)
        $popular = Post::with('category')
            ->where('status', 'published')
            ->orderBy('views_count', 'desc')
            ->take(5)
            ->get();

        // 5. Fetch 360 Opini spotlight
        $opinionSpotlight = Post::with('category')
            ->where('status', 'published')
            ->whereHas('category', fn ($q) => $q->where('slug', 'opini'))
            ->orderBy('published_at', 'desc')
            ->first();

        // 6. Fetch 360 Video: combine uploaded Post videos + Galeri Video entries
        $videos = [];

        // 6a. Published Posts that contain an uploaded video, YouTube URL, or inline <video>/YouTube inside Content
        $videoPosts = Post::with('category')
            ->where('status', 'published')
            ->where(function ($q) {
                $q->where(fn ($w) => $w->whereNotNull('video_file')->where('video_file', '!=', ''))
                  ->orWhere(fn ($w) => $w->whereNotNull('video_url')->where('video_url', '!=', ''))
                  ->orWhere('content', 'like', '%<video%')
                  ->orWhere('content', 'like', '%youtube.com/embed%')
                  ->orWhere('content', 'like', '%youtu.be/%');
            })
            ->orderBy('published_at', 'desc')
            ->take(4)
            ->get();

        foreach ($videoPosts as $vp) {
            $resolvedVideoUrl = $vp->any_video_url;
            if (!$resolvedVideoUrl) {
                continue;
            }
            $videos[] = [
                'title' => $vp->title,
                'duration' => $vp->video_caption ? \Illuminate\Support\Str::limit($vp->video_caption, 18) : 'VIDEO BERITA',
                'views' => $vp->views_count >= 1000 ? number_format($vp->views_count / 1000, 1) . 'K' : $vp->views_count,
                'thumbnail' => !empty($vp->image) ? $vp->image_url : null,
                'video_url' => $resolvedVideoUrl,
                'is_direct_video' => (bool) ($vp->uploaded_video_url || $vp->direct_video_link),
                'post_url' => '/post/' . $vp->slug,
            ];
        }

        // 6b. Dedicated Galeri Video entries
        if (count($videos) < 4) {
            $dbVideos = Video::orderBy('created_at', 'desc')->take(4 - count($videos))->get();
            foreach ($dbVideos as $vid) {
                $videos[] = [
                    'title' => $vid->title,
                    'duration' => $vid->duration ?? '01:00',
                    'views' => $vid->views_count >= 1000 ? number_format($vid->views_count / 1000, 1) . 'K' : $vid->views_count,
                    'thumbnail' => $vid->thumbnail ? asset('storage/' . $vid->thumbnail) : null,
                    'video_url' => asset('storage/' . $vid->video_file),
                    'is_direct_video' => true,
                    'post_url' => null,
                ];
            }
        }

        // 6c. Fallback placeholders only if zero real videos exist
        if (count($videos) === 0) {
            $videos = [
                [
                    'title' => '360 Video (60 Detik): Transisi Transportasi Hijau di Kota Besar Indonesia, Sudah Siap?',
                    'duration' => '01:00',
                    'views' => '3.2K',
                    'thumbnail' => 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=800&auto=format&fit=crop',
                    'youtube_id' => 'dQw4w9WgXcQ',
                    'is_direct_video' => false,
                ],
                [
                    'title' => '360 Daerah: Mama-Mama Pesisir Maluku Bawa Ikan Asap Tembus Pasar Nasional',
                    'duration' => '00:58',
                    'views' => '2.7K',
                    'thumbnail' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?q=80&w=800&auto=format&fit=crop',
                    'youtube_id' => 'dQw4w9WgXcQ',
                    'is_direct_video' => false,
                ],
                [
                    'title' => '360 Cek Fakta: Waspada Link Bantuan Tunai Palsu di WhatsApp, Ini Ciri-Cirinya!',
                    'duration' => '00:55',
                    'views' => '4.9K',
                    'thumbnail' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?q=80&w=800&auto=format&fit=crop',
                    'youtube_id' => 'dQw4w9WgXcQ',
                    'is_direct_video' => false,
                ],
                [
                    'title' => '360 Opini: AI di Dunia Kerja Indonesia — Peluang Produktivitas vs Risiko Pekerja',
                    'duration' => '01:00',
                    'views' => '1.9K',
                    'thumbnail' => 'https://images.unsplash.com/photo-1504711434969-e33886168f5c?q=80&w=800&auto=format&fit=crop',
                    'youtube_id' => 'dQw4w9WgXcQ',
                    'is_direct_video' => false,
                ],
            ];
        }

        // 7. Fetch active Sidebar Ad Banners from Admin -> Banner
        $sidebarBanners = Schema::hasTable('banners')
            ? Banner::where('is_active', true)
                ->where('position', 'sidebar')
                ->orderByDesc('updated_at')
                ->get()
            : collect();

        return view('pages.home', compact(
            'categories',
            'trending',
            'headline',
            'heroSlides',
            'tickerPosts',
            'sideHeadlines',
            'latestGrid',
            'posts',
            'popular',
            'opinionSpotlight',
            'videos',
            'sidebarBanners'
        ));
    }
}
