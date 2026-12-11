@extends('layouts.app')

@section('title', $post->title . ' - TIGAENAMPULUH.ONLINE')
@section('meta_description', Str::limit($post->clean_excerpt, 155))
@section('og_type', 'article')
@section('og_title', $post->title)
@section('og_image', $post->share_image_url)
@section('canonical_url', url('/post/' . $post->slug))

@push('meta')
    @if($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
    @endif
    <meta property="article:section" content="{{ $post->category->name ?? 'Berita' }}">
    <meta property="article:author" content="{{ $post->display_author }}">
    <link rel="image_src" href="{{ $post->share_image_url }}">
@endpush

@section('content')
@php
    $readMinutes = max(2, (int) ceil(str_word_count(strip_tags($post->content)) / 180));
@endphp
<div class="bg-brand-light pb-16">
    <div class="container mx-auto px-4 py-8">

        <!-- Breadcrumbs -->
        <nav class="flex flex-wrap items-center text-xs text-gray-500 mb-5 sm:mb-6 gap-x-2 gap-y-1">
            <a href="/" class="hover:text-brand-red transition-colors">Beranda</a>
            <span>/</span>
            <a href="/category/{{ $post->category->slug }}" class="hover:text-brand-red transition-colors font-bold text-brand-black">
                {{ $post->category->name }}
            </a>
            <span>/</span>
            <span class="text-gray-400 truncate max-w-[220px] sm:max-w-md">{{ $post->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Article Body -->
            <article class="lg:col-span-8 bg-white rounded-2xl p-6 md:p-9 shadow-sm border border-gray-200/80">
                <div class="flex items-center gap-2 mb-4">
                    <span class="inline-block bg-brand-red text-white text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded">
                        {{ strtoupper($post->category->name) }}
                    </span>
                    @if($post->access_level === 'premium')
                        <span class="inline-block bg-amber-500 text-white text-[11px] font-extrabold uppercase tracking-wider px-3 py-1 rounded">
                            <i class="fas fa-crown mr-1"></i> PREMIUM
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl md:text-4xl font-extrabold text-brand-black leading-tight mb-5">
                    {{ $post->title }}
                </h1>

                <!-- Meta Bar -->
                <div class="flex flex-wrap items-center justify-between border-y border-gray-200 py-4 mb-6 text-xs text-gray-500 gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-9 h-9 rounded-full bg-brand-black text-white flex items-center justify-center font-display font-bold text-sm">
                                360°
                            </div>
                            <div>
                                <span class="block text-brand-black font-bold leading-none">Penulis: {{ $post->display_author }}</span>
                                <span class="text-[10px] text-gray-400">TIGAENAMPULUH.ONLINE</span>
                            </div>
                        </div>
                        <span class="text-gray-300">|</span>
                        <span><i class="far fa-calendar-alt mr-1 text-brand-red"></i> {{ $post->published_at ? $post->published_at->locale('id')->isoFormat('dddd, D MMMM Y') : $post->created_at->locale('id')->isoFormat('dddd, D MMMM Y') }}</span>
                        <span class="text-gray-300">|</span>
                        <span><i class="far fa-clock mr-1 text-brand-red"></i> Baca {{ $readMinutes }} Menit</span>
                        <span class="text-gray-300">|</span>
                        <span><i class="far fa-eye mr-1"></i> {{ $post->views_count }} pembaca</span>
                    </div>

                    @php
                        $shareUrl = url('/post/' . $post->slug);
                        $shareTitle = $post->title;
                        $shareSummary = Str::limit($post->clean_excerpt, 120);
                        $waText = "*{$shareTitle}*\n\n{$shareSummary}\n\nBaca selengkapnya di TIGAENAMPULUH.ONLINE:\n{$shareUrl}";
                    @endphp
                    <div class="flex flex-wrap items-center gap-1.5">
                        <span class="text-[10px] font-bold text-gray-400 uppercase mr-1">Bagikan:</span>
                        <a href="https://wa.me/?text={{ urlencode($waText) }}" target="_blank" rel="noopener noreferrer"
                           title="Bagikan ke WhatsApp" aria-label="Bagikan ke WhatsApp"
                           class="w-7 h-7 rounded-full bg-green-600 hover:bg-green-700 text-white flex items-center justify-center transition-colors">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}&quote={{ urlencode($shareTitle) }}" target="_blank" rel="noopener noreferrer"
                           title="Bagikan ke Facebook" aria-label="Bagikan ke Facebook"
                           class="w-7 h-7 rounded-full bg-[#1877F2] hover:bg-blue-700 text-white flex items-center justify-center transition-colors">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitle) }}&url={{ urlencode($shareUrl) }}" target="_blank" rel="noopener noreferrer"
                           title="Bagikan ke X / Twitter" aria-label="Bagikan ke X"
                           class="w-7 h-7 rounded-full bg-brand-black hover:bg-brand-red text-white flex items-center justify-center transition-colors">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://t.me/share/url?url={{ urlencode($shareUrl) }}&text={{ urlencode($shareTitle) }}" target="_blank" rel="noopener noreferrer"
                           title="Bagikan ke Telegram" aria-label="Bagikan ke Telegram"
                           class="w-7 h-7 rounded-full bg-sky-500 hover:bg-sky-600 text-white flex items-center justify-center transition-colors">
                            <i class="fab fa-telegram-plane"></i>
                        </a>
                        <button type="button" onclick="copyShareLink('{{ $shareUrl }}', this)"
                                title="Salin Tautan Berita" aria-label="Salin Tautan"
                                class="w-7 h-7 rounded-full bg-gray-200 hover:bg-brand-red hover:text-white text-neutral-700 flex items-center justify-center transition-colors">
                            <i class="fas fa-link text-[11px]"></i>
                        </button>
                        <button type="button" id="native-share-btn"
                                onclick="nativeShareArticle('{{ addslashes($shareTitle) }}', '{{ addslashes($shareSummary) }}', '{{ $shareUrl }}')"
                                title="Bagikan ke Aplikasi Lain" aria-label="Bagikan Lainnya"
                                class="hidden w-7 h-7 rounded-full bg-brand-red hover:bg-brand-redDark text-white items-center justify-center transition-colors">
                            <i class="fas fa-share-alt text-[11px]"></i>
                        </button>
                        <span id="copy-link-feedback" class="hidden text-[10px] font-bold text-green-700 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                            Tersalin!
                        </span>
                    </div>
                </div>

                <!-- Featured Image -->
                <figure class="mb-6 sm:mb-8">
                    <div class="rounded-xl overflow-hidden shadow-sm bg-neutral-900 max-h-[260px] sm:max-h-[380px] md:max-h-[460px]">
                        <img src="{{ $post->image_url }}"
                             alt="{{ $post->title }}"
                             class="w-full h-full object-cover">
                    </div>
                    @if($post->image_caption)
                        <figcaption class="text-xs text-gray-500 italic mt-2 px-1">
                            {{ $post->image_caption }}
                        </figcaption>
                    @endif
                </figure>

                <!-- Embedded Video Player (Only for dedicated Video Berita fields; inline Content videos render in body) -->
                @if(!empty($post->video_file) || !empty($post->video_url))
                    <div class="mb-8 space-y-5">
                        @if(!empty($post->video_file))
                            <div class="bg-brand-black rounded-xl overflow-hidden shadow-md border border-neutral-800">
                                <div class="px-4 py-2.5 bg-neutral-900 border-b border-neutral-800 flex items-center justify-between">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-white flex items-center">
                                        <i class="fas fa-play-circle text-brand-red mr-2"></i> Video Berita 360°
                                    </span>
                                    <span class="text-[10px] text-gray-400">TIGAENAMPULUH.ONLINE</span>
                                </div>
                                <div class="aspect-video w-full bg-black">
                                    <video class="w-full h-full" controls preload="metadata" poster="{{ !empty($post->image) ? $post->image_url : '' }}">
                                        <source src="{{ $post->uploaded_video_url }}" type="video/mp4">
                                        Browser Anda tidak mendukung pemutar video HTML5.
                                    </video>
                                </div>
                                @if($post->video_caption)
                                    <div class="px-4 py-2.5 text-xs text-gray-300 bg-neutral-900/90">
                                        {{ $post->video_caption }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if(!empty($post->video_url) && $post->youtube_embed_url)
                            <div class="bg-brand-black rounded-xl overflow-hidden shadow-md border border-neutral-800">
                                <div class="px-4 py-2.5 bg-neutral-900 border-b border-neutral-800 flex items-center justify-between">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-white flex items-center">
                                        <i class="fab fa-youtube text-brand-red mr-2"></i> Tautan Video Berita 360°
                                    </span>
                                    <span class="text-[10px] text-gray-400">YouTube</span>
                                </div>
                                <div class="aspect-video w-full bg-black">
                                    <iframe class="w-full h-full" src="{{ $post->youtube_embed_url }}" title="{{ $post->title }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                </div>
                                @if($post->video_caption && empty($post->video_file))
                                    <div class="px-4 py-2.5 text-xs text-gray-300 bg-neutral-900/90">
                                        {{ $post->video_caption }}
                                    </div>
                                @endif
                            </div>
                        @elseif(!empty($post->video_url) && $post->direct_video_link)
                            <div class="bg-brand-black rounded-xl overflow-hidden shadow-md border border-neutral-800">
                                <div class="px-4 py-2.5 bg-neutral-900 border-b border-neutral-800 flex items-center justify-between">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-white flex items-center">
                                        <i class="fas fa-play-circle text-brand-red mr-2"></i> Video Berita 360°
                                    </span>
                                    <span class="text-[10px] text-gray-400">TIGAENAMPULUH.ONLINE</span>
                                </div>
                                <div class="aspect-video w-full bg-black">
                                    <video class="w-full h-full" controls preload="metadata">
                                        <source src="{{ $post->direct_video_link }}">
                                        Browser Anda tidak mendukung pemutar video HTML5.
                                    </video>
                                </div>
                                @if($post->video_caption && empty($post->video_file))
                                    <div class="px-4 py-2.5 text-xs text-gray-300 bg-neutral-900/90">
                                        {{ $post->video_caption }}
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                @endif

                <!-- Content -->
                <div class="article-content">
                    {!! $post->rendered_content !!}
                </div>

                <!-- Tags -->
                <div class="border-t border-gray-200 mt-10 pt-6">
                    <div class="flex flex-wrap items-center gap-2">
                        <i class="fas fa-tags text-brand-red text-xs"></i>
                        <span class="text-xs font-bold text-gray-500 mr-1">TOPIK:</span>
                        <a href="/?search=360" class="bg-gray-100 hover:bg-brand-red hover:text-white text-xs font-semibold text-neutral-700 px-3 py-1 rounded-full transition-colors">#TIGAENAMPULUH</a>
                        <a href="/category/{{ $post->category->slug }}" class="bg-gray-100 hover:bg-brand-red hover:text-white text-xs font-semibold text-neutral-700 px-3 py-1 rounded-full transition-colors">#{{ $post->category->slug }}</a>
                        <a href="/" class="bg-gray-100 hover:bg-brand-red hover:text-white text-xs font-semibold text-neutral-700 px-3 py-1 rounded-full transition-colors">#LihatDariSemuaSudut</a>
                    </div>
                </div>

                <!-- Related News -->
                @if(isset($relatedPosts) && $relatedPosts->count() > 0)
                    <div class="border-t border-gray-200 mt-10 pt-8">
                        <h3 class="font-display text-xl font-bold text-brand-black uppercase tracking-tight mb-5 flex items-center">
                            <span class="w-2 h-5 bg-brand-red mr-2.5"></span>BERITA TERKAIT
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">
                            @foreach($relatedPosts as $rel)
                                <div class="group flex flex-col">
                                    <a href="/post/{{ $rel->slug }}" class="relative block h-32 rounded-lg overflow-hidden shadow-sm mb-3 bg-neutral-900">
                                        <img src="{{ $rel->image_url }}"
                                             alt="{{ $rel->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                    </a>
                                    <h4 class="text-xs font-extrabold text-brand-black group-hover:text-brand-red transition-colors leading-snug line-clamp-2">
                                        <a href="/post/{{ $rel->slug }}">{{ $rel->title }}</a>
                                    </h4>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <!-- Categories -->
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80">
                    <h4 class="font-display text-lg font-bold text-brand-black uppercase tracking-tight border-b-2 border-brand-black pb-2.5 mb-4 flex items-center">
                        <span class="w-2 h-5 bg-brand-red mr-2"></span>KANAL BERITA
                    </h4>
                    <div class="flex flex-col text-xs font-semibold text-neutral-700 divide-y divide-gray-100">
                        @foreach($categories as $cat)
                            <a href="/category/{{ $cat->slug }}" class="py-2.5 hover:text-brand-red flex justify-between items-center transition-colors {{ $cat->id === $post->category_id ? 'text-brand-red font-bold' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="bg-gray-100 text-neutral-600 font-bold px-2 py-0.5 rounded-full text-[10px]">
                                    {{ $cat->posts()->where('status', 'published')->count() }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                <!-- Popular -->
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80">
                    <h4 class="font-display text-lg font-bold text-brand-black uppercase tracking-tight border-b-2 border-brand-black pb-2.5 mb-4 flex items-center">
                        <span class="w-2 h-5 bg-brand-red mr-2"></span>TERPOPULER 360°
                    </h4>
                    <div class="space-y-4">
                        @foreach($popular as $index => $pop)
                            <div class="flex items-start space-x-3.5 group">
                                <span class="font-display text-2xl font-bold text-gray-200 group-hover:text-brand-red transition-colors w-7 leading-none pt-0.5">
                                    0{{ $index + 1 }}
                                </span>
                                <div class="space-y-1">
                                    <span class="text-[10px] font-extrabold text-brand-red uppercase tracking-wider">{{ $pop->category->name }}</span>
                                    <h5 class="text-xs font-bold text-brand-black group-hover:text-brand-red transition-colors leading-snug line-clamp-2">
                                        <a href="/post/{{ $pop->slug }}">{{ $pop->title }}</a>
                                    </h5>
                                    <span class="block text-[10px] text-gray-400"><i class="far fa-eye mr-1"></i> {{ $pop->views_count }} pembaca</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

        </div>
    </div>
</div>

@push('scripts')
<script>
    if (navigator.share) {
        const nativeBtn = document.getElementById('native-share-btn');
        if (nativeBtn) {
            nativeBtn.classList.remove('hidden');
            nativeBtn.classList.add('flex');
        }
    }

    function copyShareLink(url, btn) {
        const feedback = document.getElementById('copy-link-feedback');
        const showFeedback = () => {
            if (feedback) {
                feedback.classList.remove('hidden');
                setTimeout(() => feedback.classList.add('hidden'), 2200);
            }
        };

        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(showFeedback).catch(() => fallbackCopy(url, showFeedback));
        } else {
            fallbackCopy(url, showFeedback);
        }
    }

    function fallbackCopy(text, done) {
        const input = document.createElement('input');
        input.value = text;
        document.body.appendChild(input);
        input.select();
        document.execCommand('copy');
        document.body.removeChild(input);
        done();
    }

    function nativeShareArticle(title, text, url) {
        if (navigator.share) {
            navigator.share({ title: title, text: text, url: url }).catch(() => {});
        }
    }
</script>
@endpush
@endsection
