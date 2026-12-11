<?php

namespace App\Http\Middleware;

use App\Models\Category;
use App\Models\Post;
use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackPublicVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        try {
            $userAgent = (string) $request->userAgent();
            $isBot = (bool) preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegrambot|twitterbot|curl|wget|python|headless/i', $userAgent);

            if (
                $request->isMethod('GET')
                && $response->getStatusCode() < 400
                && !$isBot
                && !$request->expectsJson()
                && !str_starts_with($request->path(), 'admin')
                && !str_starts_with($request->path(), 'livewire')
                && Schema::hasTable('visits')
            ) {
                $path = '/' . ltrim($request->path(), '/');
                $pageTitle = 'Beranda — TIGAENAMPULUH.ONLINE';

                if ($path === '/' && $request->filled('search')) {
                    $pageTitle = 'Pencarian: ' . mb_substr((string) $request->query('search'), 0, 100);
                    $path = '/?search=' . urlencode((string) $request->query('search'));
                } elseif ($path === '/video') {
                    $pageTitle = 'Klik Menu: Video 360°';
                } elseif ($path === '/keredaksian') {
                    $pageTitle = 'Klik Menu: Portal Keredaksian';
                } elseif (str_starts_with($path, '/category/')) {
                    $slug = trim(substr($path, strlen('/category/')), '/');
                    $catName = Category::where('slug', $slug)->value('name');
                    $pageTitle = 'Klik Menu Kanal: ' . ($catName ?? ucfirst($slug));
                } elseif (str_starts_with($path, '/post/')) {
                    $slug = trim(substr($path, strlen('/post/')), '/');
                    $postTitle = Post::where('slug', $slug)->value('title');
                    $pageTitle = 'Baca Berita: ' . mb_substr((string) ($postTitle ?? $slug), 0, 120);
                }

                Visit::create([
                    'path' => mb_substr($path, 0, 250),
                    'page_title' => mb_substr($pageTitle, 0, 250),
                    'ip_address' => $request->ip(),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'visited_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            // Never interrupt public page rendering
        }

        return $response;
    }
}
