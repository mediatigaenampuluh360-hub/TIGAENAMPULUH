@extends('layouts.app')

@section('title', 'TIGAENAMPULUH Video - Lihat Indonesia dari Semua Sudut - 360°')

@section('content')
<div class="bg-brand-light pb-16">

    <!-- ================= VIDEO HUB HERO BANNER (MATCHING REFERENCE) ================= -->
    <section class="bg-gradient-to-r from-brand-red via-[#B91C1C] to-brand-black text-white">
        <div class="container mx-auto px-4 py-8 md:py-10">
            <!-- Breadcrumb -->
            <nav class="flex items-center text-xs text-white/80 mb-5 space-x-2">
                <a href="/" class="hover:text-white transition-colors flex items-center">
                    <i class="fas fa-home mr-1.5"></i> Beranda
                </a>
                <span>›</span>
                <span class="text-white font-semibold">TIGAENAMPULUH Video</span>
            </nav>

            <!-- Title Block -->
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white/15 border border-white/25 flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-play-circle text-3xl text-white"></i>
                </div>
                <div>
                    <h1 class="font-display text-3xl md:text-4xl font-bold tracking-tight uppercase">
                        TIGAENAMPULUH VIDEO
                    </h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1 max-w-2xl leading-relaxed">
                        Tonton video berita utama, liputan inspiratif daerah, cek fakta, dan laporan khusus 360° dari seluruh Indonesia. Akses kapan saja, di mana saja.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= CATEGORY FILTER PILLS BAR (MATCHING REFERENCE) ================= -->
    <section class="bg-white border-b border-gray-200 shadow-xs">
        <div class="container mx-auto px-4 py-3.5">
            <div class="flex items-center gap-2 sm:gap-2.5 overflow-x-auto whitespace-nowrap no-scrollbar">
                <a href="/video"
                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-bold transition-all flex-shrink-0 {{ $activeCategory === '' ? 'bg-brand-red text-white shadow-sm' : 'bg-gray-100 text-neutral-700 hover:bg-gray-200' }}">
                    <i class="fas fa-play-circle text-xs"></i>
                    <span>Semua Video</span>
                </a>
                @foreach($categories as $cat)
                    <a href="/video?kategori={{ $cat->slug }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-xs font-semibold transition-all flex-shrink-0 {{ $activeCategory === $cat->slug ? 'bg-brand-red text-white shadow-sm font-bold' : 'bg-gray-100 text-neutral-700 hover:bg-gray-200 hover:text-brand-red' }}">
                        <span>{{ $cat->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ================= DARK CINEMA THEATER + SEDANG DIPUTAR PLAYLIST ================= -->
    <section class="bg-[#111521] text-white py-8 md:py-10">
        <div class="container mx-auto px-4">
            @if($featuredVideo)
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    <!-- Left 8 Cols: Main Interactive Video Player -->
                    <div class="lg:col-span-8">
                        <div class="rounded-2xl overflow-hidden bg-black border border-white/10 shadow-2xl">
                            <div class="aspect-video w-full bg-black relative">
                                <video id="hub-main-video"
                                       class="w-full h-full {{ $featuredVideo['is_direct_video'] ? '' : 'hidden' }}"
                                       controls playsinline preload="auto"
                                       poster="{{ $featuredVideo['thumbnail'] ?? '' }}">
                                    <source id="hub-main-source" src="{{ $featuredVideo['is_direct_video'] ? $featuredVideo['video_url'] . '#t=2' : '' }}" type="video/mp4">
                                    Browser Anda tidak mendukung pemutar video HTML5.
                                </video>
                                <iframe id="hub-main-iframe"
                                        class="w-full h-full {{ $featuredVideo['is_direct_video'] ? 'hidden' : '' }}"
                                        src="{{ !$featuredVideo['is_direct_video'] ? $featuredVideo['video_url'] : '' }}"
                                        frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        allowfullscreen></iframe>
                            </div>

                            <!-- Video Info Bar Below Player -->
                            <div class="p-5 md:p-6 bg-[#171C2B] border-t border-white/10">
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                    <div class="flex items-center gap-2.5 text-xs">
                                        <span id="hub-main-cat" class="bg-brand-red text-white font-extrabold uppercase px-2.5 py-0.5 rounded text-[10px] tracking-wider">
                                            {{ strtoupper($featuredVideo['category_name']) }}
                                        </span>
                                        <span class="text-gray-400">
                                            <i class="far fa-clock mr-1"></i>
                                            <span id="hub-main-time">{{ $featuredVideo['published_human'] }}</span>
                                        </span>
                                        <span class="text-gray-400">•</span>
                                        <span class="text-gray-400">
                                            <i class="far fa-eye mr-1"></i>
                                            <span id="hub-main-views">{{ $featuredVideo['views'] }}</span> tayangan
                                        </span>
                                    </div>
                                    <a id="hub-main-postlink"
                                       href="{{ $featuredVideo['post_url'] ?? '#' }}"
                                       class="{{ empty($featuredVideo['post_url']) ? 'hidden' : 'inline-flex' }} items-center text-xs font-bold text-red-400 hover:text-white transition-colors">
                                        Baca Berita Lengkap <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                                    </a>
                                </div>

                                <h2 id="hub-main-title" class="text-lg sm:text-2xl font-extrabold text-white leading-snug">
                                    {{ $featuredVideo['title'] }}
                                </h2>
                                <p id="hub-main-excerpt" class="text-xs sm:text-sm text-gray-300 mt-2 leading-relaxed line-clamp-2">
                                    {{ $featuredVideo['excerpt'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right 4 Cols: "Sedang Diputar" Playlist Card (Matching Reference) -->
                    <div class="lg:col-span-4 bg-white text-brand-black rounded-2xl overflow-hidden shadow-xl border border-gray-200">
                        <!-- Crimson Playlist Header -->
                        <div class="bg-brand-red text-white px-4 py-3.5 flex items-center justify-between">
                            <span class="text-sm font-extrabold flex items-center gap-2">
                                <i class="fas fa-list-ul text-xs"></i> Sedang Diputar
                            </span>
                            <span class="bg-white/20 text-white text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                {{ $videos->count() }} Video
                            </span>
                        </div>

                        <!-- Playlist Items -->
                        <div class="divide-y divide-gray-100 max-h-[360px] lg:max-h-[470px] overflow-y-auto">
                            @foreach($videos as $idx => $v)
                                <button type="button"
                                        data-video-index="{{ $idx }}"
                                        onclick="selectHubVideo({{ $idx }})"
                                        class="hub-playlist-item w-full text-left p-2.5 sm:p-3 flex items-center gap-3 hover:bg-red-50/70 transition-colors {{ $idx === 0 ? 'bg-red-50 border-l-4 border-brand-red' : '' }}">
                                    <div class="relative w-24 sm:w-28 h-[60px] sm:h-[66px] rounded-lg overflow-hidden bg-black flex-shrink-0">
                                        @if(empty($v['thumbnail']) && $v['is_direct_video'])
                                            <video src="{{ $v['video_url'] }}#t=2" class="w-full h-full object-cover" muted playsinline preload="auto"></video>
                                        @else
                                            <img src="{{ $v['thumbnail'] ?: 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=400&auto=format&fit=crop' }}"
                                                 alt="{{ $v['title'] }}"
                                                 class="w-full h-full object-cover">
                                        @endif
                                        <span class="absolute bottom-1 right-1 bg-black/80 text-white text-[9px] font-bold px-1.5 py-0.5 rounded">
                                            {{ $v['duration'] }}
                                        </span>
                                    </div>
                                    <div class="min-w-0 flex-grow">
                                        <span class="block text-[10px] font-extrabold text-brand-red uppercase tracking-wider mb-0.5">
                                            {{ $v['category_name'] }}
                                        </span>
                                        <h3 class="text-xs font-extrabold text-brand-black leading-snug line-clamp-2">
                                            {{ $v['title'] }}
                                        </h3>
                                        <span class="block text-[10px] text-gray-500 mt-1">
                                            <i class="far fa-clock mr-1"></i>{{ $v['published_human'] }}
                                        </span>
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>

                </div>
            @else
                <div class="bg-white/5 border border-white/10 rounded-2xl p-12 text-center">
                    <i class="fas fa-video-slash text-4xl text-brand-red mb-3"></i>
                    <h2 class="text-lg font-bold text-white">Belum ada video di kategori ini</h2>
                    <p class="text-xs text-gray-400 mt-1">Unggah video melalui halaman Admin → Berita atau Galeri Video untuk menampilkannya di sini.</p>
                    <a href="/video" class="inline-block mt-4 bg-brand-red hover:bg-brand-redDark text-white text-xs font-bold px-4 py-2 rounded-lg">
                        Lihat Semua Video
                    </a>
                </div>
            @endif
        </div>
    </section>

    <!-- ================= ALL VIDEOS GRID ================= -->
    @if($videos->count() > 0)
    <section class="container mx-auto px-4 mt-10">
        <div class="flex items-center justify-between border-b-2 border-brand-black pb-2.5 mb-6">
            <h2 class="font-display text-xl md:text-2xl font-bold uppercase tracking-tight text-brand-black flex items-center">
                <span class="w-2 h-6 bg-brand-red mr-2.5"></span>
                SEMUA VIDEO 360°
            </h2>
            <span class="text-xs font-semibold text-gray-500">{{ $videos->count() }} tayangan tersedia</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($videos as $idx => $v)
                <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gray-200/80 transition-all flex flex-col group">
                    <div onclick="selectHubVideo({{ $idx }}, true)" class="relative aspect-video bg-black overflow-hidden cursor-pointer">
                        @if(empty($v['thumbnail']) && $v['is_direct_video'])
                            <video src="{{ $v['video_url'] }}#t=2" class="w-full h-full object-cover" muted playsinline preload="auto"></video>
                        @else
                            <img src="{{ $v['thumbnail'] ?: 'https://images.unsplash.com/photo-1555899434-94d1368aa7af?q=80&w=600&auto=format&fit=crop' }}"
                                 alt="{{ $v['title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                        <div class="absolute inset-0 bg-black/25 group-hover:bg-black/10 transition-colors flex items-center justify-center">
                            <span class="w-11 h-11 rounded-full bg-brand-red/90 group-hover:bg-brand-red text-white flex items-center justify-center shadow-lg transition-transform group-hover:scale-110">
                                <i class="fas fa-play text-sm ml-0.5"></i>
                            </span>
                        </div>
                        <span class="absolute top-2.5 left-2.5 bg-brand-red text-white text-[10px] font-extrabold uppercase px-2 py-0.5 rounded">
                            {{ strtoupper($v['category_name']) }}
                        </span>
                    </div>
                    <div class="p-4 flex-grow flex flex-col justify-between">
                        <div>
                            <h3 onclick="selectHubVideo({{ $idx }}, true)"
                                class="text-sm font-extrabold text-brand-black group-hover:text-brand-red transition-colors leading-snug line-clamp-2 cursor-pointer mb-2">
                                {{ $v['title'] }}
                            </h3>
                            <p class="text-xs text-gray-500 line-clamp-2">{{ $v['excerpt'] }}</p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-gray-100 flex items-center justify-between text-[11px] text-gray-500">
                            <span><i class="far fa-clock mr-1"></i>{{ $v['published_human'] }}</span>
                            @if(!empty($v['post_url']))
                                <a href="{{ $v['post_url'] }}" class="font-bold text-brand-red hover:text-brand-black">Baca Berita →</a>
                            @else
                                <span><i class="far fa-eye mr-1"></i>{{ $v['views'] }}</span>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

</div>

@if($videos->count() > 0)
<script>
    const hubVideos = @json($videos->values());

    function selectHubVideo(index, scrollTop = false) {
        const v = hubVideos[index];
        if (!v) return;

        const videoEl = document.getElementById('hub-main-video');
        const sourceEl = document.getElementById('hub-main-source');
        const iframeEl = document.getElementById('hub-main-iframe');

        if (v.is_direct_video) {
            if (iframeEl) { iframeEl.classList.add('hidden'); iframeEl.src = ''; }
            if (videoEl && sourceEl) {
                videoEl.classList.remove('hidden');
                sourceEl.src = v.video_url;
                videoEl.poster = v.thumbnail || '';
                videoEl.load();
                videoEl.play().catch(() => {});
            }
        } else {
            if (videoEl) { videoEl.pause(); videoEl.classList.add('hidden'); }
            if (iframeEl) {
                iframeEl.classList.remove('hidden');
                iframeEl.src = v.video_url + (v.video_url.includes('?') ? '&' : '?') + 'autoplay=1';
            }
        }

        const catEl = document.getElementById('hub-main-cat');
        const timeEl = document.getElementById('hub-main-time');
        const viewsEl = document.getElementById('hub-main-views');
        const titleEl = document.getElementById('hub-main-title');
        const excerptEl = document.getElementById('hub-main-excerpt');
        const postLinkEl = document.getElementById('hub-main-postlink');

        if (catEl) catEl.textContent = (v.category_name || 'VIDEO').toUpperCase();
        if (timeEl) timeEl.textContent = v.published_human || '';
        if (viewsEl) viewsEl.textContent = v.views || '0';
        if (titleEl) titleEl.textContent = v.title || '';
        if (excerptEl) excerptEl.textContent = v.excerpt || '';
        if (postLinkEl) {
            if (v.post_url) {
                postLinkEl.href = v.post_url;
                postLinkEl.classList.remove('hidden');
                postLinkEl.classList.add('inline-flex');
            } else {
                postLinkEl.classList.add('hidden');
                postLinkEl.classList.remove('inline-flex');
            }
        }

        document.querySelectorAll('.hub-playlist-item').forEach((btn) => {
            const isSelected = Number(btn.dataset.videoIndex) === index;
            btn.classList.toggle('bg-red-50', isSelected);
            btn.classList.toggle('border-l-4', isSelected);
            btn.classList.toggle('border-brand-red', isSelected);
        });

        if (scrollTop) {
            window.scrollTo({ top: 180, behavior: 'smooth' });
        }
    }
</script>
@endif
@endsection
