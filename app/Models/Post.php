<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    protected $fillable = [
        'category_id',
        'user_id',
        'author_name',
        'title',
        'slug',
        'content',
        'image',
        'image_caption',
        'video_file',
        'video_url',
        'video_caption',
        'status',
        'access_level',
        'published_at',
        'views_count',
        'broadcast_time',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::saving(function ($post) {
            // Always sanitize slug so spaces, slashes (/), or special chars never cause 404
            $baseSlug = \Illuminate\Support\Str::slug($post->slug ?: $post->title);
            if ($baseSlug === '') {
                $baseSlug = 'berita-' . now()->format('YmdHis');
            }
            $baseSlug = \Illuminate\Support\Str::limit($baseSlug, 240, '');
            $candidate = $baseSlug;
            $counter = 2;
            while (
                static::where('slug', $candidate)
                    ->when($post->exists, fn ($q) => $q->where('id', '!=', $post->id))
                    ->exists()
            ) {
                $candidate = \Illuminate\Support\Str::limit($baseSlug, 230, '') . '-' . $counter;
                $counter++;
            }
            $post->slug = $candidate;

            if ($post->status === 'published' && !$post->published_at) {
                $post->published_at = now();
            }
            if (empty($post->user_id)) {
                $post->user_id = auth()->id() ?? User::value('id') ?? 1;
            }
        });
    }

    public function getDisplayAuthorAttribute(): string
    {
        return $this->author_name ?: ($this->user->name ?? 'Redaksi TIGAENAMPULUH');
    }

    public function getCleanExcerptAttribute(): string
    {
        $plain = html_entity_decode(strip_tags((string) ($this->content ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $plain = str_replace("\xC2\xA0", ' ', $plain);

        return trim(preg_replace('/\s+/u', ' ', $plain) ?? '');
    }

    public function getImageUrlAttribute(): string
    {
        if (!empty($this->image)) {
            if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
                return $this->image;
            }
            if (str_starts_with($this->image, 'images/') || str_starts_with($this->image, '/images/')) {
                return asset(ltrim($this->image, '/'));
            }
            if (Storage::disk('public')->exists($this->image)) {
                return asset('storage/' . $this->image);
            }
        }

        // Fallback to first inline photo or image attachment link inside Content if present
        if (!empty($this->content)) {
            if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $this->content, $m)) {
                return preg_replace('#^https?://[^/]+(/storage/)#i', '$1', $m[1]);
            }
            if (preg_match('/<a\b[^>]*href=["\']([^"\']+\.(?:jpe?g|png|gif|webp|avif)(?:\?[^"\']*)?)["\']/i', $this->content, $m)) {
                return preg_replace('#^https?://[^/]+(/storage/)#i', '$1', $m[1]);
            }
        }

        return 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=1200&auto=format&fit=crop';
    }

    public function getShareImageUrlAttribute(): string
    {
        $url = $this->image_url;

        if (!empty($url) && (str_starts_with($url, 'http://') || str_starts_with($url, 'https://'))) {
            return $url;
        }

        if (!empty($url)) {
            return url('/' . ltrim($url, '/'));
        }

        return url('/images/logo-resmi.jpg');
    }

    public function getUploadedVideoUrlAttribute(): ?string
    {
        if (!empty($this->video_file)) {
            if (str_starts_with($this->video_file, 'http://') || str_starts_with($this->video_file, 'https://')) {
                return $this->video_file;
            }

            return asset('storage/' . ltrim($this->video_file, '/'));
        }

        // Also detect uploaded <video> inserted directly inside Content editor
        if (!empty($this->content)) {
            if (preg_match('/<video[^>]*>.*?<source[^>]+src=["\']([^"\']+)["\']/is', $this->content, $m)) {
                return $m[1];
            }
            if (preg_match('/<video[^>]+src=["\']([^"\']+)["\']/i', $this->content, $m)) {
                return $m[1];
            }
        }

        return null;
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        if (!empty($this->video_url)) {
            if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $this->video_url, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }

        // Also detect YouTube video embedded inside Content editor
        if (!empty($this->content)) {
            if (preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $this->content, $matches)) {
                return 'https://www.youtube.com/embed/' . $matches[1];
            }
        }

        return null;
    }

    public function getDirectVideoLinkAttribute(): ?string
    {
        if (empty($this->video_url)) {
            return null;
        }

        if (preg_match('/\.(mp4|webm|ogg|mov)(\?.*)?$/i', $this->video_url)) {
            return $this->video_url;
        }

        return null;
    }

    public function getAnyVideoUrlAttribute(): ?string
    {
        return $this->uploaded_video_url ?: ($this->direct_video_link ?: $this->youtube_embed_url);
    }

    /**
     * Render article content while automatically embedding video links
     * (YouTube, Shorts, or direct MP4/WebM links) inserted via link tool or plain URL.
     */
    public function getRenderedContentAttribute(): string
    {
        $html = (string) ($this->content ?? '');
        if ($html === '') {
            return '';
        }

        // 1. Convert <a href="...youtube...">...</a> into responsive YouTube embed
        $html = preg_replace_callback(
            '/<a\b[^>]*href=["\']([^"\']*(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})[^"\']*)["\'][^>]*>.*?<\/a>/is',
            function ($m) {
                $videoId = htmlspecialchars($m[2], ENT_QUOTES, 'UTF-8');
                return '<div class="my-6 rounded-xl overflow-hidden shadow-md bg-black aspect-video"><iframe class="w-full h-full" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>';
            },
            $html
        );

        // 2. Convert <a href="...(.mp4|.webm|.mov|.ogg)">...</a> into responsive HTML5 video player
        $html = preg_replace_callback(
            '/<a\b[^>]*href=["\']([^"\']+\.(?:mp4|webm|ogg|mov)(?:\?[^"\']*)?)["\'][^>]*>.*?<\/a>/is',
            function ($m) {
                $src = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
                return '<div class="my-6 rounded-xl overflow-hidden shadow-md bg-black aspect-video"><video class="w-full h-full" controls preload="metadata"><source src="' . $src . '">Browser Anda tidak mendukung pemutar video HTML5.</video></div>';
            },
            $html
        );

        // 2b. Convert image attachment links <a href="...(.jpg|.jpeg|.png|.webp|.gif|.avif)">...</a> into inline responsive photos
        $html = preg_replace_callback(
            '/(?:<p[^>]*>\s*)?<a\b[^>]*href=["\']([^"\']+\.(?:jpe?g|png|gif|webp|avif)(?:\?[^"\']*)?)["\'][^>]*>(.*?)<\/a>(?:\s*<\/p>)?/is',
            function ($m) {
                $rawSrc = preg_replace('#^https?://[^/]+(/storage/)#i', '$1', $m[1]);
                $src = htmlspecialchars($rawSrc, ENT_QUOTES, 'UTF-8');
                $label = trim(strip_tags($m[2]));
                $alt = htmlspecialchars(preg_replace('/^Lampiran:\s*/i', '', $label) ?: ($this->title ?? 'Foto Berita'), ENT_QUOTES, 'UTF-8');
                return '<figure class="my-6"><img src="' . $src . '" alt="' . $alt . '" class="w-full h-auto rounded-xl shadow-sm block" loading="lazy"></figure>';
            },
            $html
        );

        // 3. Convert plain-text YouTube URLs not already inside src/href into responsive YouTube embed
        $html = preg_replace_callback(
            '/(?<!["\'=>])https?:\/\/(?:www\.)?(?:youtube\.com\/(?:watch\?v=|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})[^\s<"]*/i',
            function ($m) {
                $videoId = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
                return '<div class="my-6 rounded-xl overflow-hidden shadow-md bg-black aspect-video"><iframe class="w-full h-full" src="https://www.youtube.com/embed/' . $videoId . '" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe></div>';
            },
            $html
        );

        // 4. Convert plain-text direct MP4/WebM URLs not already inside src/href into HTML5 video player
        $html = preg_replace_callback(
            '/(?<!["\'=>])(https?:\/\/[^\s<"]+\.(?:mp4|webm|ogg|mov)(?:\?[^\s<"]*)?)/i',
            function ($m) {
                $src = htmlspecialchars($m[1], ENT_QUOTES, 'UTF-8');
                return '<div class="my-6 rounded-xl overflow-hidden shadow-md bg-black aspect-video"><video class="w-full h-full" controls preload="metadata"><source src="' . $src . '">Browser Anda tidak mendukung pemutar video HTML5.</video></div>';
            },
            $html
        );

        // 5. Normalize absolute /storage/ media URLs to root-relative /storage/... so HTTP/HTTPS never breaks images/videos
        $html = preg_replace('#(src=["\'])https?://[^/"\']+(/storage/[^"\']+["\'])#i', '$1$2', $html);

        return $html;
    }

    public static function terpopuler(int $limit = 5)
    {
        $latest = static::with('category')
            ->where('status', 'published')
            ->orderByDesc('published_at')
            ->take(min(3, $limit))
            ->get();

        $mostViewed = static::with('category')
            ->where('status', 'published')
            ->orderByDesc('views_count')
            ->orderByDesc('published_at')
            ->take($limit + 3)
            ->get();

        return $latest->concat($mostViewed)
            ->unique('id')
            ->take($limit)
            ->values();
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
