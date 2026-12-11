@extends('layouts.app')

@section('title', 'Kanal ' . $category->name . ' - TIGAENAMPULUH.ONLINE')

@section('content')
<div class="bg-brand-light pb-16">
    <div class="container mx-auto px-4 py-8">

        <!-- Breadcrumbs -->
        <nav class="flex text-xs text-gray-500 mb-6 space-x-2">
            <a href="/" class="hover:text-brand-red transition-colors">Beranda</a>
            <span>/</span>
            <span class="text-brand-black font-bold">{{ $category->name }}</span>
        </nav>

        <!-- Category Header -->
        <div class="bg-brand-black text-white rounded-2xl p-6 md:p-8 shadow-md border-l-4 border-brand-red mb-8 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <span class="text-[11px] font-extrabold text-brand-red uppercase tracking-widest">KANAL 360°</span>
                <h1 class="font-display text-3xl md:text-4xl font-bold uppercase tracking-tight mt-1">
                    {{ $category->name }}
                </h1>
            </div>
            <div class="bg-neutral-900 border border-neutral-800 rounded-lg px-4 py-2 text-xs font-semibold text-gray-300">
                Total Liputan: <span class="text-brand-red font-extrabold">{{ $posts->total() }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <!-- Category Articles -->
            <div class="lg:col-span-8 space-y-6">
                @if(isset($posts) && $posts->count() > 0)
                    <div class="space-y-5">
                        @foreach($posts as $post)
                            @php
                                $readMin = max(2, (int) ceil(str_word_count(strip_tags($post->content)) / 180));
                            @endphp
                            <article class="bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md border border-gray-200/80 transition-all duration-300 flex flex-col sm:flex-row group">
                                <a href="/post/{{ $post->slug }}" class="relative h-48 sm:h-auto sm:w-52 md:w-60 overflow-hidden flex-shrink-0 bg-neutral-900">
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
                                        <span class="absolute top-2.5 right-2.5 w-7 h-7 rounded-full bg-brand-red/90 text-white flex items-center justify-center text-[10px] shadow">
                                            <i class="fas fa-play ml-0.5"></i>
                                        </span>
                                    @endif
                                </a>

                                <div class="p-5 flex-grow flex flex-col justify-between">
                                    <div class="space-y-2">
                                        <div class="flex items-center text-[11px] text-gray-500 space-x-2">
                                            <span class="font-bold text-brand-red uppercase">{{ $category->name }}</span>
                                            <span>•</span>
                                            <span>{{ $post->published_at ? $post->published_at->locale('id')->diffForHumans() : $post->created_at->locale('id')->diffForHumans() }}</span>
                                            <span>•</span>
                                            <span>{{ $readMin }} Menit Baca</span>
                                        </div>
                                        <h2 class="text-brand-black text-lg font-extrabold group-hover:text-brand-red transition-colors leading-snug">
                                            <a href="/post/{{ $post->slug }}">{{ $post->title }}</a>
                                        </h2>
                                        <p class="text-gray-600 text-xs leading-relaxed line-clamp-2">
                                            {{ Str::limit($post->clean_excerpt, 150) }}
                                        </p>
                                    </div>
                                    <div class="pt-3.5 border-t border-gray-100 mt-4 flex items-center justify-between">
                                        <a href="/post/{{ $post->slug }}" class="text-xs font-bold text-brand-red hover:text-brand-black transition-colors flex items-center">
                                            Baca Selengkapnya <i class="fas fa-arrow-right ml-1.5 text-[10px]"></i>
                                        </a>
                                        <span class="text-[11px] text-gray-400"><i class="far fa-eye mr-1"></i> {{ $post->views_count }} pembaca</span>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div class="pt-6">
                        {{ $posts->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-xl p-12 text-center text-gray-500 shadow-sm border border-gray-200">
                        <i class="far fa-newspaper text-5xl text-gray-300 mb-4"></i>
                        <p class="text-sm font-semibold">Belum ada berita di kanal ini.</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-6">
                <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-200/80">
                    <h4 class="font-display text-lg font-bold text-brand-black uppercase tracking-tight border-b-2 border-brand-black pb-2.5 mb-4 flex items-center">
                        <span class="w-2 h-5 bg-brand-red mr-2"></span>KANAL LAINNYA
                    </h4>
                    <div class="flex flex-col text-xs font-semibold text-neutral-700 divide-y divide-gray-100">
                        @foreach($categories as $cat)
                            <a href="/category/{{ $cat->slug }}" class="py-2.5 hover:text-brand-red flex justify-between items-center transition-colors {{ $cat->id === $category->id ? 'text-brand-red font-bold' : '' }}">
                                <span>{{ $cat->name }}</span>
                                <span class="bg-gray-100 text-neutral-600 font-bold px-2 py-0.5 rounded-full text-[10px]">
                                    {{ $cat->posts()->where('status', 'published')->count() }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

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
@endsection
