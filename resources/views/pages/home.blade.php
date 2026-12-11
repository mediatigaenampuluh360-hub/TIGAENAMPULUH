@extends('layouts.app')

@section('title', 'TIGAENAMPULUH.ONLINE - Lihat Indonesia dari Semua Sudut - 360°')

@section('content')
<div class="bg-brand-light pb-16">
    <div class="container mx-auto px-4 py-5 md:py-6">

        @if(request()->filled('search'))
            <!-- Search Results Banner -->
            <div class="bg-white rounded-2xl p-5 md:p-6 shadow-sm border border-gray-200 mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-widest text-brand-red">Hasil Pencarian 360°</span>
                    <h1 class="text-xl md:text-2xl font-extrabold text-brand-black mt-0.5">
                        Menampilkan berita untuk: "<span class="text-brand-red">{{ request('search') }}</span>"
                    </h1>
                </div>
                <a href="/" class="text-xs font-bold text-neutral-700 hover:text-brand-red border border-gray-300 px-3.5 py-2 rounded-lg transition-colors">
                    <i class="fas fa-arrow-left mr-1.5"></i> Kembali ke Beranda
                </a>
            </div>
        @endif

        @if(!request()->filled('search'))

        <!-- ================= RUNNING TEXT / BREAKING NEWS TICKER (DYNAMIC FROM POSTS) ================= -->
        @if(isset($tickerPosts) && $tickerPosts->count() > 0)
        <div class="mb-5 bg-brand-black text-white rounded-xl border border-neutral-800 shadow-sm overflow-hidden flex items-center t360-ticker-wrap">
            <div class="bg-brand-red text-white text-[10px] sm:text-xs font-extrabold uppercase tracking-wider px-3 sm:px-4 py-2.5 flex items-center gap-2 flex-shrink-0 z-10 shadow">
                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                <span>BREAKING 360°</span>
            </div>
            <div class="relative overflow-hidden flex-grow py-2">
                <div class="t360-ticker-track text-xs sm:text-[13px] font-medium text-gray-100">
                    @for($repeat = 0; $repeat < 2; $repeat++)
                        @foreach($tickerPosts as $tk)
                            <a href="/post/{{ $tk->slug }}" class="inline-flex items-center hover:text-red-300 transition-colors mx-5">
                                <span class="bg-white/15 text-red-300 text-[10px] font-extrabold uppercase px-2 py-0.5 rounded mr-2">
                                    {{ strtoupper($tk->category->name ?? 'BERITA') }}
                                </span>
                                <strong class="text-white mr-1.5">{{ $tk->title }}</strong>
                                @if(!empty($tk->clean_excerpt))
                                    <span class="text-gray-400">— {{ Str::limit($tk->clean_excerpt, 75) }}</span>
                                @endif
                            </a>
                            <span class="text-brand-red font-bold">•</span>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>
        @endif

        <!-- ================= HERO SECTION (LEFT AUTO-SLIDING CAROUSEL + RIGHT 4 HORIZONTAL CARDS) ================= -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-10 items-stretch">

            <!-- Left Featured Headline Slider (7 cols) -->
            <div class="lg:col-span-7 flex">
                @php
                    $slides = (isset($heroSlides) && $heroSlides->count() > 0) ? $heroSlides : ($headline ? collect([$headline]) : collect());
                @endphp
                @if($slides->count() > 0)
                    <div id="hero-slider" class="relative rounded-2xl overflow-hidden shadow-lg w-full min-h-[340px] sm:min-h-[410px] lg:h-[468px] group bg-brand-black">
                        @foreach($slides as $slideIndex => $slide)
                            @php
                                $slideVideoUrl = $slide->any_video_url;
                            @endphp
                            <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $slideIndex === 0 ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none' }}"
                                 data-slide-index="{{ $slideIndex }}">
                                @if($slide->uploaded_video_url && empty($slide->image))
                                    <video src="{{ $slide->uploaded_video_url }}#t=2"
                                           class="w-full h-full object-cover"
                                           autoplay muted loop playsinline preload="auto"></video>
                                @else
                                    <img src="{{ $slide->image_url }}"
                                         alt="{{ $slide->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out">
                                @endif

                                @if($slideVideoUrl)
                                    <button type="button"
                                            onclick="openVideoModal('{{ $slideVideoUrl }}', '{{ addslashes($slide->title) }}')"
                                            class="absolute top-5 right-5 z-20 inline-flex items-center gap-1.5 bg-brand-red/95 hover:bg-brand-redDark text-white text-[11px] font-extrabold uppercase px-3 py-1.5 rounded-full shadow-lg transition-transform hover:scale-105">
                                        <i class="fas fa-play text-[10px]"></i>
                                        <span>VIDEO BERITA</span>
                                    </button>
                                @endif

                                <div class="absolute inset-0 hero-gradient flex flex-col justify-end p-5 sm:p-7 md:p-8">
                                    <!-- Category Pill + Time -->
                                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 mb-2.5 sm:mb-3">
                                        <span class="bg-brand-red text-white text-[10px] font-extrabold uppercase px-2.5 py-1 rounded tracking-wider shadow">
                                            {{ strtoupper($slide->category->name ?? 'NASIONAL') }}
                                        </span>
                                        <span class="text-gray-200 text-xs font-medium flex items-center">
                                            <i class="far fa-clock mr-1.5"></i>
                                            {{ $slide->published_at ? $slide->published_at->locale('id')->diffForHumans() : $slide->created_at->locale('id')->diffForHumans() }}
                                        </span>
                                    </div>

                                    <!-- Title -->
                                    <h1 class="text-white text-xl sm:text-2xl md:text-3xl font-extrabold leading-snug mb-2.5 sm:mb-3 hover:text-red-100 transition-colors">
                                        <a href="/post/{{ $slide->slug }}">{{ $slide->title }}</a>
                                    </h1>

                                    <!-- Excerpt -->
                                    <p class="text-gray-200 text-xs sm:text-sm line-clamp-2 mb-5 leading-relaxed max-w-2xl">
                                        {{ Str::limit($slide->clean_excerpt, 155) }}
                                    </p>

                                    <!-- Red CTA Button matching Reference -->
                                    <div class="flex flex-wrap items-center justify-between gap-3">
                                        <div class="flex items-center gap-2.5">
                                            <a href="/post/{{ $slide->slug }}"
                                               class="inline-flex items-center bg-brand-red hover:bg-brand-redDark text-white text-xs font-bold px-5 py-2.5 rounded-lg shadow transition-colors">
                                                Baca Selengkapnya <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
                                            </a>
                                            @if($slideVideoUrl)
                                                <button type="button"
                                                        onclick="openVideoModal('{{ $slideVideoUrl }}', '{{ addslashes($slide->title) }}')"
                                                        class="inline-flex items-center bg-black/65 hover:bg-white hover:text-brand-black text-white border border-white/30 text-xs font-bold px-4 py-2.5 rounded-lg transition-colors">
                                                    <i class="fas fa-play mr-1.5 text-[10px]"></i> Putar Video
                                                </button>
                                            @endif
                                        </div>
                                        <span class="hidden sm:inline text-xs text-gray-300 font-medium">
                                            Oleh <strong class="text-white">{{ $slide->display_author }}</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if($slides->count() > 1)
                            <!-- Slide Indicator Dots (Top Left) -->
                            <div class="absolute top-5 left-5 z-20 flex items-center gap-1.5 bg-black/45 backdrop-blur-xs px-2.5 py-1.5 rounded-full">
                                @foreach($slides as $dotIndex => $slide)
                                    <button type="button"
                                            onclick="goToHeroSlide({{ $dotIndex }})"
                                            aria-label="Slide {{ $dotIndex + 1 }}"
                                            class="hero-dot h-2 rounded-full transition-all duration-300 {{ $dotIndex === 0 ? 'w-6 bg-brand-red' : 'w-2 bg-white/55 hover:bg-white' }}">
                                    </button>
                                @endforeach
                            </div>

                            <!-- Prev / Next Arrows -->
                            <button type="button" onclick="prevHeroSlide()" aria-label="Slide sebelumnya"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-brand-red text-white flex items-center justify-center opacity-80 sm:opacity-0 sm:group-hover:opacity-100 transition-all shadow">
                                <i class="fas fa-chevron-left text-xs"></i>
                            </button>
                            <button type="button" onclick="nextHeroSlide()" aria-label="Slide berikutnya"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 z-20 w-9 h-9 rounded-full bg-black/50 hover:bg-brand-red text-white flex items-center justify-center opacity-80 sm:opacity-0 sm:group-hover:opacity-100 transition-all shadow">
                                <i class="fas fa-chevron-right text-xs"></i>
                            </button>
                        @endif
                    </div>
                @else
                    <div class="bg-white rounded-2xl border border-gray-200 w-full min-h-[390px] flex items-center justify-center text-gray-500">
                        Belum ada berita headline yang diterbitkan.
                    </div>
                @endif
            </div>

            <!-- Right Stack of 4 Horizontal Mini-Cards (5 cols; 2x2 grid on tablet, 1 col on phone, vertical stack on desktop) -->
            <div class="lg:col-span-5 grid grid-cols-1 md:grid-cols-2 lg:flex lg:flex-col gap-3.5">
                @if(isset($sideHeadlines) && $sideHeadlines->count() > 0)
                    @foreach($sideHeadlines as $side)
                        <article class="bg-white rounded-xl p-2.5 border border-gray-200/80 shadow-xs hover:shadow-md transition-all duration-300 flex items-center gap-3 sm:gap-3.5 group">
                            <!-- Left Thumbnail with Dark Corner Badge -->
                            <a href="/post/{{ $side->slug }}" class="relative w-28 sm:w-36 h-[82px] sm:h-[92px] rounded-lg overflow-hidden flex-shrink-0 bg-neutral-900">
                                @if($side->uploaded_video_url && empty($side->image))
                                    <video src="{{ $side->uploaded_video_url }}#t=2"
                                           class="w-full h-full object-cover"
                                           muted playsinline preload="auto"></video>
                                @else
                                    <img src="{{ $side->image_url }}"
                                         alt="{{ $side->title }}"
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                @endif
                                @if($side->uploaded_video_url || $side->youtube_embed_url)
                                    <span class="absolute top-1.5 right-1.5 w-6 h-6 rounded-full bg-brand-red/90 text-white flex items-center justify-center text-[9px] shadow">
                                        <i class="fas fa-play ml-0.5"></i>
                                    </span>
                                @endif
                                <span class="absolute bottom-1.5 left-1.5 bg-brand-black/85 text-white text-[9px] font-extrabold uppercase px-2 py-0.5 rounded tracking-wider">
                                    {{ strtoupper($side->category->name ?? 'TERKINI') }}
                                </span>
                            </a>

                            <!-- Right Content -->
                            <div class="flex-grow min-w-0 py-0.5 pr-1">
                                <h2 class="text-brand-black text-[13px] sm:text-sm font-extrabold leading-snug group-hover:text-brand-red transition-colors line-clamp-2 mb-2">
                                    <a href="/post/{{ $side->slug }}">{{ $side->title }}</a>
                                </h2>
                                <div class="flex items-center text-[11px] text-gray-500 space-x-2">
                                    <span class="flex items-center">
                                        <i class="far fa-clock mr-1 text-gray-400"></i>
                                        {{ $side->published_at ? $side->published_at->locale('id')->diffForHumans() : $side->created_at->locale('id')->diffForHumans() }}
                                    </span>
                                    <span>•</span>
                                    <span>{{ number_format($side->views_count) }} pembaca</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </section>

        <!-- ================= BERITA TERBARU (4-COLUMN STRIP RIGHT BELOW HERO LIKE REFERENCE) ================= -->
        @if(isset($latestGrid) && $latestGrid->count() > 0)
        <section class="mb-12">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-xl md:text-2xl font-extrabold text-brand-black flex items-center tracking-tight">
                    <span class="w-1.5 h-6 bg-brand-red rounded-full mr-3"></span>
                    Berita Terbaru
                </h2>
                <a href="#berita-terkini" class="text-xs sm:text-sm font-bold text-brand-red hover:text-brand-redDark transition-colors flex items-center">
                    Lihat Semua <i class="fas fa-arrow-right ml-1.5 text-xs"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($latestGrid as $card)
                    @php
                        $cardReadMin = max(2, (int) ceil(str_word_count(strip_tags($card->content)) / 180));
                    @endphp
                    <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gray-200/80 transition-all duration-300 flex flex-col group">
                        <a href="/post/{{ $card->slug }}" class="relative block aspect-[16/10] overflow-hidden bg-neutral-900">
                            @if($card->uploaded_video_url && empty($card->image))
                                <video src="{{ $card->uploaded_video_url }}#t=2"
                                       class="w-full h-full object-cover"
                                       muted playsinline preload="auto"></video>
                            @else
                                <img src="{{ $card->image_url }}"
                                     alt="{{ $card->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            @endif
                            @if($card->uploaded_video_url || $card->youtube_embed_url)
                                <span class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-brand-red/90 text-white flex items-center justify-center text-[10px] shadow">
                                    <i class="fas fa-play ml-0.5"></i>
                                </span>
                            @endif
                            <span class="absolute top-2.5 left-2.5 bg-brand-red text-white text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded tracking-wider shadow">
                                {{ strtoupper($card->category->name ?? 'BERITA') }}
                            </span>
                        </a>
                        <div class="p-4 flex-grow flex flex-col justify-between">
                            <h3 class="text-brand-black text-[14px] font-extrabold leading-snug group-hover:text-brand-red transition-colors line-clamp-3 mb-3">
                                <a href="/post/{{ $card->slug }}">{{ $card->title }}</a>
                            </h3>
                            <div class="text-[11px] text-gray-500 font-medium flex items-center justify-between pt-2 border-t border-gray-100">
                                <span><i class="far fa-clock mr-1"></i>{{ $card->published_at ? $card->published_at->locale('id')->diffForHumans() : $card->created_at->locale('id')->diffForHumans() }}</span>
                                <span>{{ $cardReadMin }} mnt</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
        @endif

        <!-- ================= RUBRIK KHAS 360° SHOWCASE ================= -->
        <section id="rubrik-360" class="mb-12 bg-brand-black text-white rounded-2xl p-6 md:p-8 shadow-lg border border-neutral-800">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 mb-6 border-b border-neutral-800 pb-4">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-widest text-brand-red">IDENTITAS REDAKSI</span>
                    <h2 class="font-display text-2xl md:text-3xl font-bold uppercase tracking-tight mt-0.5">
                        RUBRIK KHAS <span class="text-brand-red">360°</span>
                    </h2>
                </div>
                <div class="max-w-md flex flex-col items-start md:items-end gap-2">
                    <a href="/keredaksian"
                       class="inline-flex items-center gap-2 bg-neutral-900 hover:bg-brand-red text-white border border-brand-red/70 hover:border-brand-red text-xs font-extrabold uppercase tracking-wider px-4 py-1.5 rounded-lg shadow-sm transition-colors">
                        <i class="fas fa-newspaper text-brand-red group-hover:text-white"></i>
                        <span>Portal Keredaksian</span>
                    </a>
                    <p class="text-xs text-gray-400 md:text-right">
                        Tidak hanya dari Jakarta, tapi dari Sabang sampai Merauke; dari pemerintah sampai rakyat; dari pro sampai kontra.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-3.5 sm:gap-4">
                <a href="/category/nasional" class="bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-brand-red rounded-xl p-4 transition-all group">
                    <span class="inline-block text-[10px] font-extrabold bg-brand-red text-white px-2 py-0.5 rounded mb-2.5">360 NASIONAL</span>
                    <h3 class="text-sm font-bold text-white group-hover:text-red-300">Berita Utama</h3>
                    <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">Laporan utama isu strategis bangsa lintas sudut pandang.</p>
                </a>
                <a href="/category/daerah" class="bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-brand-red rounded-xl p-4 transition-all group">
                    <span class="inline-block text-[10px] font-extrabold bg-brand-red text-white px-2 py-0.5 rounded mb-2.5">360 DAERAH</span>
                    <h3 class="text-sm font-bold text-white group-hover:text-red-300">Cerita Inspiratif</h3>
                    <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">1 kisah inspiratif dari penjuru daerah setiap hari.</p>
                </a>
                <a href="/?search=CEK+FAKTA" class="bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-brand-red rounded-xl p-4 transition-all group">
                    <span class="inline-block text-[10px] font-extrabold bg-brand-red text-white px-2 py-0.5 rounded mb-2.5">360 CEK FAKTA</span>
                    <h3 class="text-sm font-bold text-white group-hover:text-red-300">Lawan Hoaks</h3>
                    <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">Verifikasi klaim viral dan edukasi anti-disinformasi.</p>
                </a>
                <a href="#video-360" class="bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-brand-red rounded-xl p-4 transition-all group">
                    <span class="inline-block text-[10px] font-extrabold bg-brand-red text-white px-2 py-0.5 rounded mb-2.5">360 VIDEO</span>
                    <h3 class="text-sm font-bold text-white group-hover:text-red-300">Berita 60 Detik</h3>
                    <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">Ringkasan visual cepat, padat, dan berimbang dalam semenit.</p>
                </a>
                <a href="/category/opini" class="bg-neutral-900 hover:bg-neutral-800 border border-neutral-800 hover:border-brand-red rounded-xl p-4 transition-all group">
                    <span class="inline-block text-[10px] font-extrabold bg-brand-red text-white px-2 py-0.5 rounded mb-2.5">360 OPINI</span>
                    <h3 class="text-sm font-bold text-white group-hover:text-red-300">2 Sudut Pandang</h3>
                    <p class="text-[11px] text-gray-400 mt-1 leading-relaxed">Pro & kontra atas satu isu besar dalam satu ruang dialog.</p>
                </a>
            </div>
        </section>
        @endif

        <!-- ================= MAIN CONTENT (LEFT: BERITA TERKINI, RIGHT: SIDEBAR) ================= -->
        <section id="berita-terkini" class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Left Column: Latest News -->
            <div class="lg:col-span-8 space-y-6">
                <div class="flex items-center justify-between border-b-2 border-brand-black pb-2.5">
                    <h2 class="font-display text-xl md:text-2xl font-bold uppercase tracking-tight text-brand-black flex items-center">
                        <span class="w-2 h-6 bg-brand-red mr-2.5"></span>
                        {{ request()->filled('search') ? 'HASIL PENCARIAN' : 'LIPUTAN NUSANTARA' }}
                    </h2>
                    <span class="text-xs font-semibold text-gray-500">Semua Sudut • 360°</span>
                </div>

                @if(isset($posts) && $posts->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($posts as $post)
                            @php
                                $postReadMin = max(2, (int) ceil(str_word_count(strip_tags($post->content)) / 180));
                            @endphp
                            <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gray-200/80 transition-all duration-300 flex flex-col group">
                                <a href="/post/{{ $post->slug }}" class="relative block h-48 overflow-hidden bg-neutral-900">
                                    @if($post->uploaded_video_url && empty($post->image))
                                        <video src="{{ $post->uploaded_video_url }}#t=2"
                                               class="w-full h-full object-cover"
                                               muted playsinline preload="auto"></video>
                                    @else
                                        <img src="{{ $post->image_url }}"
                                             alt="{{ $post->title }}"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @endif
                                    @if($post->uploaded_video_url || $post->youtube_embed_url)
                                        <span class="absolute top-3 right-3 w-7 h-7 rounded-full bg-brand-red/90 text-white flex items-center justify-center text-[10px] shadow">
                                            <i class="fas fa-play ml-0.5"></i>
                                        </span>
                                    @endif
                                    <span class="absolute top-3 left-3 bg-brand-red text-white text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded tracking-wider shadow">
                                        {{ $post->category->name ?? 'BERITA' }}
                                    </span>
                                </a>
                                <div class="p-5 flex-grow flex flex-col justify-between">
                                    <div class="space-y-2">
                                        <div class="flex items-center text-[11px] text-gray-500 space-x-2">
                                            <span>{{ $post->user->name ?? 'Redaksi TIGAENAMPULUH' }}</span>
                                            <span>•</span>
                                            <span>{{ $post->published_at ? $post->published_at->locale('id')->diffForHumans() : $post->created_at->locale('id')->diffForHumans() }}</span>
                                        </div>
                                        <h3 class="text-brand-black text-base font-extrabold group-hover:text-brand-red transition-colors leading-snug line-clamp-2">
                                            <a href="/post/{{ $post->slug }}">{{ $post->title }}</a>
                                        </h3>
                                        <p class="text-gray-600 text-xs leading-relaxed line-clamp-3">
                                            {{ Str::limit($post->clean_excerpt, 125) }}
                                        </p>
                                    </div>
                                    <div class="pt-3.5 border-t border-gray-100 mt-4 flex items-center justify-between">
                                        <a href="/post/{{ $post->slug }}" class="text-xs font-bold text-brand-red hover:text-brand-black transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                                        </a>
                                        <span class="text-[11px] text-gray-400">
                                            {{ $postReadMin }} mnt · <i class="far fa-eye ml-1 mr-0.5"></i>{{ $post->views_count }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="bg-white rounded-xl p-10 text-center text-gray-500 border border-gray-200">
                        <i class="far fa-newspaper text-4xl text-gray-300 mb-3"></i>
                        <p class="text-sm font-semibold">Tidak ada berita yang sesuai dengan pencarian Anda.</p>
                    </div>
                @endif
            </div>

            <!-- Right Sidebar -->
            <aside class="lg:col-span-4 space-y-6">

                <!-- 1. Terpopuler 360° -->
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80">
                    <h3 class="font-display text-lg font-bold uppercase tracking-tight text-brand-black border-b-2 border-brand-black pb-2.5 mb-4 flex items-center">
                        <span class="w-2 h-5 bg-brand-red mr-2"></span>TERPOPULER 360°
                    </h3>
                    <div class="space-y-4">
                        @if(isset($popular) && $popular->count() > 0)
                            @foreach($popular as $index => $pop)
                                <div class="flex items-start space-x-3.5 group {{ !$loop->last ? 'pb-3.5 border-b border-gray-100' : '' }}">
                                    <span class="font-display text-2xl font-bold text-gray-200 group-hover:text-brand-red transition-colors w-7 leading-none pt-0.5">
                                        0{{ $index + 1 }}
                                    </span>
                                    <div class="space-y-1">
                                        <span class="text-[10px] font-extrabold text-brand-red uppercase tracking-wider">
                                            {{ $pop->category->name ?? 'BERITA' }}
                                        </span>
                                        <h4 class="text-xs font-bold text-brand-black group-hover:text-brand-red transition-colors leading-snug line-clamp-2">
                                            <a href="/post/{{ $pop->slug }}">{{ $pop->title }}</a>
                                        </h4>
                                        <span class="block text-[10px] text-gray-400">
                                            <i class="far fa-eye mr-1"></i> {{ $pop->views_count }} pembaca
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-xs text-gray-400 text-center py-4">Belum ada berita populer.</p>
                        @endif
                    </div>
                </div>

                <!-- 2. 360° Opini Spotlight -->
                @if(isset($opinionSpotlight) && $opinionSpotlight)
                <div class="bg-brand-black text-white rounded-xl p-5 shadow-md border-t-4 border-brand-red">
                    <div class="flex items-center justify-between mb-3">
                        <span class="bg-brand-red text-white text-[10px] font-extrabold uppercase px-2.5 py-0.5 rounded tracking-wider">
                            360 OPINI • 2 SUDUT PANDANG
                        </span>
                        <span class="text-[10px] text-gray-400 font-bold">PRO vs KONTRA</span>
                    </div>
                    <h4 class="text-base font-extrabold leading-snug mb-2 hover:text-red-300 transition-colors">
                        <a href="/post/{{ $opinionSpotlight->slug }}">{{ $opinionSpotlight->title }}</a>
                    </h4>
                    <p class="text-xs text-gray-400 line-clamp-3 leading-relaxed mb-4">
                        {{ Str::limit(strip_tags($opinionSpotlight->content), 130) }}
                    </p>
                    <a href="/post/{{ $opinionSpotlight->slug }}" class="inline-flex items-center text-xs font-bold text-brand-red hover:text-white transition-colors">
                        Bandingkan Kedua Sudut Pandang <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                    </a>
                </div>
                @endif

                <!-- 3. Newsletter / Langganan 360° -->
                <div id="langganan" class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80 relative overflow-hidden">
                    <div class="flex items-center space-x-3 mb-3">
                        <img src="{{ asset('images/logo-sosmed.jpg') }}?v=online" alt="Logo TIGAENAMPULUH.ONLINE" class="w-11 h-11 rounded-lg border border-gray-200 object-cover">
                        <div>
                            <h4 class="font-display text-base font-bold uppercase text-brand-black leading-none">
                                TIGAENAMPULUH<span class="text-brand-red">.ONLINE</span>
                            </h4>
                            <span class="text-[10px] font-semibold text-gray-500">Ringkasan Berita Pagi 360°</span>
                        </div>
                    </div>
                    <p class="text-xs text-gray-600 leading-relaxed mb-4">
                        Dapatkan rangkuman berita nasional, cerita inspiratif daerah, dan cek fakta pilihan langsung ke inbox Anda setiap pagi.
                    </p>
                    <form id="newsletter-form" onsubmit="submitNewsletter(event)" class="space-y-2.5">
                        @csrf
                        <input id="newsletter-email" name="email" type="email" required placeholder="Masukkan alamat email Anda..."
                               class="w-full px-3.5 py-2 text-xs border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-red">
                        <button id="newsletter-btn" type="submit" class="w-full bg-brand-red hover:bg-brand-redDark text-white text-xs font-bold py-2.5 rounded-lg transition-colors">
                            Langganan Gratis
                        </button>
                        <p id="sub-msg" class="hidden text-[11px] font-semibold text-green-700 bg-green-50 border border-green-200 rounded p-2">
                            Terima kasih! Email Anda terdaftar untuk buletin pagi TIGAENAMPULUH.ONLINE.
                        </p>
                    </form>
                </div>

                <!-- 4. Kotak Ruang Iklan (Terhubung ke Database Admin -> Ruang Iklan & Banner) -->
                <div id="ruang-iklan" class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80 space-y-3">
                    @php
                        $primaryBadge = ($sidebarBanners->first()->badge_label ?? null) ?: 'Advertorial';
                    @endphp
                    <div class="flex items-center justify-between border-b border-gray-100 pb-2.5">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-gray-500 flex items-center gap-1.5">
                            <span class="w-1.5 h-3.5 bg-brand-red rounded-xs inline-block"></span>
                            Ruang Iklan
                        </span>
                        <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400 bg-gray-100 px-2 py-0.5 rounded">
                            {{ $primaryBadge }}
                        </span>
                    </div>

                    @if(isset($sidebarBanners) && $sidebarBanners->count() > 0)
                        <div class="space-y-3">
                            @foreach($sidebarBanners as $banner)
                                @php
                                    $bannerHref = !empty($banner->link_url) ? $banner->link_url : '/keredaksian';
                                    $bannerExternal = str_starts_with($bannerHref, 'http://') || str_starts_with($bannerHref, 'https://');
                                @endphp
                                @if($banner->video_url)
                                    <div class="rounded-lg overflow-hidden border border-gray-200 bg-black">
                                        <video class="w-full h-auto max-h-60 object-cover" controls playsinline preload="metadata" poster="{{ $banner->image_url ?? '' }}">
                                            <source src="{{ $banner->video_url }}" type="video/mp4">
                                        </video>
                                        <a href="{{ $bannerHref }}"
                                           target="{{ $bannerExternal ? '_blank' : '_self' }}"
                                           rel="noopener noreferrer"
                                           class="block bg-gray-50 hover:bg-red-50 px-3 py-2 text-xs font-bold text-brand-black hover:text-brand-red transition-colors">
                                            {{ $banner->title }}
                                        </a>
                                    </div>
                                @elseif($banner->image_url)
                                    <a href="{{ $bannerHref }}"
                                       target="{{ $bannerExternal ? '_blank' : '_self' }}"
                                       rel="noopener noreferrer"
                                       class="block rounded-lg overflow-hidden border border-gray-200 hover:shadow-md transition-shadow group">
                                        <img src="{{ $banner->image_url }}"
                                             alt="{{ $banner->title }}"
                                             class="w-full h-auto object-cover group-hover:scale-[1.02] transition-transform duration-300">
                                        @if(!empty($banner->description))
                                            <div class="p-3 bg-gray-50 border-t border-gray-100">
                                                <p class="text-xs font-bold text-brand-black group-hover:text-brand-red leading-snug">{{ $banner->title }}</p>
                                                <p class="text-[11px] text-gray-500 mt-0.5 line-clamp-2">{{ $banner->description }}</p>
                                            </div>
                                        @endif
                                    </a>
                                @else
                                    <a href="{{ $bannerHref }}"
                                       target="{{ $bannerExternal ? '_blank' : '_self' }}"
                                       rel="noopener noreferrer"
                                       class="block rounded-xl border border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-red-50/40 hover:border-brand-red p-5 text-center transition-all group">
                                        <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-red/10 text-brand-red mb-2.5">
                                            <i class="fas fa-bullhorn text-base"></i>
                                        </span>
                                        <h5 class="text-sm font-extrabold text-brand-black group-hover:text-brand-red transition-colors leading-snug">
                                            {{ $banner->title }}
                                        </h5>
                                        <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                                            {{ $banner->description ?: 'Slot iklan strategis TIGAENAMPULUH.ONLINE — jangkau pembaca dari Sabang sampai Merauke.' }}
                                        </p>
                                        <span class="inline-flex items-center gap-1.5 mt-3 bg-brand-black group-hover:bg-brand-red text-white text-[11px] font-bold px-3.5 py-1.5 rounded-md transition-colors">
                                            {{ $banner->button_text ?: 'Info Pemasangan Iklan' }} <i class="fas fa-arrow-right text-[9px]"></i>
                                        </span>
                                    </a>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <a href="/keredaksian"
                           class="block rounded-xl border border-dashed border-gray-300 bg-gradient-to-br from-gray-50 to-red-50/40 hover:border-brand-red p-5 text-center transition-all group">
                            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-red/10 text-brand-red mb-2.5">
                                <i class="fas fa-bullhorn text-base"></i>
                            </span>
                            <h5 class="text-sm font-extrabold text-brand-black group-hover:text-brand-red transition-colors">
                                Pasang Iklan Anda di Sini
                            </h5>
                            <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                                Promosikan produk, brand, atau acara Anda di portal berita <strong>TIGAENAMPULUH.ONLINE</strong>.
                            </p>
                            <span class="inline-flex items-center gap-1.5 mt-3 bg-brand-black group-hover:bg-brand-red text-white text-[11px] font-bold px-3.5 py-1.5 rounded-md transition-colors">
                                Hubungi Redaksi <i class="fas fa-arrow-right text-[9px]"></i>
                            </span>
                        </a>
                    @endif
                </div>

            </aside>
        </section>

        <!-- ================= 360 VIDEO — BERITA 60 DETIK ================= -->
        <section id="video-360" class="mt-14 bg-brand-black text-white rounded-2xl p-6 md:p-8 shadow-xl border border-neutral-800">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-neutral-800 pb-4 mb-6 gap-3">
                <div>
                    <h3 class="font-display text-2xl md:text-3xl font-bold uppercase tracking-tight flex items-center">
                        <i class="fas fa-play-circle text-brand-red mr-3"></i>
                        360 VIDEO <span class="text-brand-red ml-2">— BERITA 60 DETIK</span>
                    </h3>
                    <p class="text-xs text-gray-400 mt-1">Liputan visual cepat, jernih, dan menyeluruh dari seluruh sudut Indonesia.</p>
                </div>
                <span class="text-[11px] font-bold bg-neutral-900 border border-neutral-700 text-gray-300 px-3 py-1.5 rounded-full">
                    Reels • TikTok • Shorts Ready
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($videos as $video)
                    <div onclick="openVideoModal('{{ $video['video_url'] ?? 'https://www.youtube.com/watch?v=' . ($video['youtube_id'] ?? 'dQw4w9WgXcQ') }}', '{{ addslashes($video['title']) }}')" class="group cursor-pointer block">
                        <div class="relative aspect-video rounded-xl overflow-hidden border border-neutral-800 bg-black">
                            @if(empty($video['thumbnail']) && !empty($video['is_direct_video']) && !empty($video['video_url']))
                                <video src="{{ $video['video_url'] }}#t=2"
                                       class="w-full h-full object-cover opacity-85 group-hover:opacity-100 transition-all duration-500"
                                       muted playsinline preload="auto"></video>
                            @else
                                <img src="{{ $video['thumbnail'] ?: 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=800&auto=format&fit=crop' }}" alt="{{ $video['title'] }}" class="w-full h-full object-cover opacity-85 group-hover:opacity-100 group-hover:scale-105 transition-all duration-500">
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="w-11 h-11 bg-brand-red/90 group-hover:bg-brand-red text-white rounded-full flex items-center justify-center shadow-lg transition-transform duration-300 group-hover:scale-110">
                                    <i class="fas fa-play text-sm ml-0.5"></i>
                                </div>
                            </div>
                            <span class="absolute top-2.5 left-2.5 bg-brand-red text-white text-[9px] font-extrabold px-2 py-0.5 rounded uppercase">
                                360 VIDEO
                            </span>
                            <span class="absolute bottom-2.5 right-2.5 bg-black/80 text-white text-[10px] font-bold px-2 py-0.5 rounded">
                                {{ $video['duration'] }}
                            </span>
                        </div>
                        <div class="mt-3 space-y-1">
                            <h5 class="text-xs font-bold text-white leading-snug group-hover:text-red-300 transition-colors line-clamp-2">
                                {{ $video['title'] }}
                            </h5>
                            <span class="block text-[10px] text-gray-400">
                                <i class="far fa-eye mr-1"></i> {{ $video['views'] }} tayangan
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

    </div>
</div>

<!-- Video Player Modal -->
<div id="video-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/90 backdrop-blur-sm p-4">
    <div class="bg-brand-black border border-neutral-800 rounded-2xl max-w-3xl w-full overflow-hidden shadow-2xl relative">
        <button onclick="closeVideoModal()" class="absolute top-4 right-4 text-white hover:text-brand-red text-lg transition-colors z-10 bg-black/60 w-8 h-8 rounded-full flex items-center justify-center">
            <i class="fas fa-times"></i>
        </button>
        <div class="p-1">
            <div class="aspect-video w-full bg-black rounded-xl overflow-hidden relative">
                <video id="modal-video-player" class="w-full h-full hidden" controls>
                    <source id="modal-video-source" src="" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video HTML5.
                </video>
                <iframe id="modal-youtube-player" class="w-full h-full hidden" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
            <div class="p-4 bg-brand-black">
                <span class="text-[10px] font-extrabold text-brand-red uppercase tracking-wider">360 VIDEO • TIGAENAMPULUH.ONLINE</span>
                <h4 id="modal-video-title" class="text-sm font-bold text-white leading-snug mt-1"></h4>
            </div>
        </div>
    </div>
</div>

<script>
    function openVideoModal(url, title) {
        const modal = document.getElementById('video-modal');
        const player = document.getElementById('modal-video-player');
        const source = document.getElementById('modal-video-source');
        const iframe = document.getElementById('modal-youtube-player');
        const titleEl = document.getElementById('modal-video-title');

        if (modal && titleEl) {
            titleEl.textContent = title;
            let youtubeId = null;
            if (url.includes('youtube.com') || url.includes('youtu.be')) {
                const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
                const match = url.match(regExp);
                if (match && match[2].length === 11) {
                    youtubeId = match[2];
                }
            }

            if (youtubeId) {
                if (player) { player.classList.add('hidden'); player.pause(); }
                if (iframe) { iframe.classList.remove('hidden'); iframe.src = `https://www.youtube.com/embed/${youtubeId}?autoplay=1`; }
            } else {
                if (iframe) { iframe.classList.add('hidden'); iframe.src = ''; }
                if (player && source) {
                    player.classList.remove('hidden');
                    source.src = url;
                    player.load();
                    player.play().catch(() => {});
                }
            }

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
    }

    function closeVideoModal() {
        const modal = document.getElementById('video-modal');
        const player = document.getElementById('modal-video-player');
        const iframe = document.getElementById('modal-youtube-player');
        if (modal) {
            if (player) player.pause();
            if (iframe) iframe.src = '';
            modal.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    document.getElementById('video-modal').addEventListener('click', function(e) {
        if (e.target === this) closeVideoModal();
    });

    async function submitNewsletter(event) {
        event.preventDefault();
        const form = document.getElementById('newsletter-form');
        const emailInput = document.getElementById('newsletter-email');
        const btn = document.getElementById('newsletter-btn');
        const msg = document.getElementById('sub-msg');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || form.querySelector('input[name="_token"]')?.value;

        if (!emailInput || !emailInput.value.trim()) return;

        btn.disabled = true;
        btn.textContent = 'Mendaftarkan...';
        msg.classList.add('hidden');

        try {
            const res = await fetch('/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: emailInput.value.trim() })
            });
            const data = await res.json();

            if (res.ok && data.ok) {
                msg.textContent = data.message || 'Terima kasih! Email Anda terdaftar untuk buletin pagi TIGAENAMPULUH.ONLINE.';
                msg.className = 'text-[11px] font-semibold text-green-700 bg-green-50 border border-green-200 rounded p-2';
                form.reset();
            } else {
                msg.textContent = data.message || 'Mohon masukkan alamat email yang valid.';
                msg.className = 'text-[11px] font-semibold text-red-700 bg-red-50 border border-red-200 rounded p-2';
            }
        } catch (err) {
            msg.textContent = 'Gagal menghubungkan ke server. Silakan coba lagi.';
            msg.className = 'text-[11px] font-semibold text-red-700 bg-red-50 border border-red-200 rounded p-2';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Langganan Gratis';
        }
    }

    // Hero Auto-Slider (5s interval, pause on hover, swipe support on mobile)
    (function initHeroSlider() {
        const slider = document.getElementById('hero-slider');
        if (!slider) return;
        const slides = slider.querySelectorAll('.hero-slide');
        const dots = slider.querySelectorAll('.hero-dot');
        if (slides.length <= 1) return;

        let current = 0;
        let timer = null;
        let touchStartX = 0;

        function showSlide(index) {
            current = (index + slides.length) % slides.length;
            slides.forEach((el, i) => {
                const active = i === current;
                el.classList.toggle('opacity-100', active);
                el.classList.toggle('z-10', active);
                el.classList.toggle('opacity-0', !active);
                el.classList.toggle('z-0', !active);
                el.classList.toggle('pointer-events-none', !active);
            });
            dots.forEach((dot, i) => {
                const active = i === current;
                dot.classList.toggle('w-6', active);
                dot.classList.toggle('bg-brand-red', active);
                dot.classList.toggle('w-2', !active);
                dot.classList.toggle('bg-white/55', !active);
            });
        }

        function startAuto() {
            stopAuto();
            timer = setInterval(() => showSlide(current + 1), 5000);
        }

        function stopAuto() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
        }

        window.goToHeroSlide = function (i) {
            showSlide(i);
            startAuto();
        };
        window.nextHeroSlide = function () {
            showSlide(current + 1);
            startAuto();
        };
        window.prevHeroSlide = function () {
            showSlide(current - 1);
            startAuto();
        };

        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);
        slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const diff = e.changedTouches[0].screenX - touchStartX;
            if (Math.abs(diff) > 40) {
                diff < 0 ? window.nextHeroSlide() : window.prevHeroSlide();
            }
        }, { passive: true });

        startAuto();
    })();
</script>
@endsection
