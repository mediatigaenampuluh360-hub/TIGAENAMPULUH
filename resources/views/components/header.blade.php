<!-- Top Utility Bar -->
<div class="bg-brand-black text-gray-300 text-[11px] py-1.5 border-b border-neutral-800">
    <div class="container mx-auto px-4 flex justify-between items-center">
        <div class="flex items-center space-x-3">
            <span class="flex items-center">
                <i class="far fa-calendar-alt mr-1.5 text-brand-red"></i>
                <span id="current-date">Jumat, 11 Desember 2026</span>
            </span>
            <span class="hidden sm:inline text-neutral-600">|</span>
            <span class="hidden sm:inline-flex items-center text-gray-400">
                <i class="fas fa-compass mr-1.5 text-brand-red"></i>
                Sabang sampai Merauke • Semua Sudut 360°
            </span>
        </div>
        <div class="flex items-center space-x-2.5 sm:space-x-3">
            <a href="#rubrik-360" class="hidden md:inline hover:text-white transition-colors">Rubrik 360°</a>
            <span class="hidden md:inline text-neutral-600">|</span>
            <a href="#" aria-label="Instagram" class="hidden sm:inline hover:text-brand-red transition-colors"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="TikTok" class="hidden sm:inline hover:text-brand-red transition-colors"><i class="fab fa-tiktok"></i></a>
            <a href="#" aria-label="X" class="hidden sm:inline hover:text-brand-red transition-colors"><i class="fab fa-twitter"></i></a>
            <a href="#" aria-label="YouTube" class="hidden sm:inline hover:text-brand-red transition-colors"><i class="fab fa-youtube"></i></a>
            <span class="hidden sm:inline text-neutral-600">|</span>
            <a href="/admin" class="hover:text-white font-semibold transition-colors flex items-center">
                <i class="fas fa-user-shield mr-1 text-brand-red"></i> Redaksi
            </a>
        </div>
    </div>
</div>

<!-- Main Header (Matching TIGAENAMPULUH.ONLINE Mockup) -->
<header class="bg-white sticky top-0 z-50 border-b-2 border-brand-red shadow-sm relative overflow-hidden">
    <!-- Subtle Diagonal Corner Accents (Red-Black) like Mockup -->
    <div class="hidden xl:block pointer-events-none absolute top-0 left-0 w-10 h-full bg-brand-black -skew-x-12 -translate-x-6"></div>
    <div class="hidden xl:block pointer-events-none absolute top-0 right-0 w-12 h-full bg-brand-red -skew-x-12 translate-x-7"></div>

    <div class="container mx-auto px-3 sm:px-4 py-3 sm:py-3.5 flex items-center justify-between gap-2 sm:gap-4 relative z-10">
        <!-- Brand Logo -->
        <a href="/" class="flex items-center space-x-2 sm:space-x-3 group flex-shrink-0 min-w-0">
            <div class="leading-none">
                <div class="font-display text-xl sm:text-2xl md:text-3xl font-bold tracking-tight uppercase flex items-baseline">
                    <span class="text-brand-black">TIGAENAMPULUH</span><span class="text-brand-red">.ONLINE</span>
                </div>
                <span class="block text-[9.5px] sm:text-[11px] font-bold text-brand-red tracking-wide mt-0.5 truncate">
                    Lihat Indonesia dari Semua Sudut - 360°
                </span>
            </div>
        </a>

        <!-- Desktop Navigation Menu (Inline like Mockup) -->
        <nav class="hidden lg:flex items-center space-x-3 xl:space-x-5 text-xs xl:text-sm font-semibold text-neutral-800">
            <a href="/"
               class="py-1.5 transition-colors whitespace-nowrap {{ request()->is('/') && !request()->has('search') ? 'text-brand-red border-b-2 border-brand-red font-bold' : 'hover:text-brand-red' }}">
                Home
            </a>
            @php
                $navCategories = isset($categories) && count($categories) > 0 ? $categories : collect([
                    (object)['name' => 'Nasional', 'slug' => 'nasional'],
                    (object)['name' => 'Daerah', 'slug' => 'daerah'],
                    (object)['name' => 'Gaya Hidup', 'slug' => 'gaya-hidup'],
                    (object)['name' => 'Tekno', 'slug' => 'tekno'],
                    (object)['name' => 'Ekonomi', 'slug' => 'ekonomi'],
                    (object)['name' => 'Opini', 'slug' => 'opini'],
                    (object)['name' => 'Olahraga', 'slug' => 'olahraga'],
                ]);
            @endphp
            @foreach($navCategories as $category)
                @php
                    $isActive = request()->is('category/' . $category->slug);
                @endphp
                <a href="/category/{{ $category->slug }}"
                   class="py-1.5 transition-colors whitespace-nowrap {{ $isActive ? 'text-brand-red border-b-2 border-brand-red font-bold' : 'hover:text-brand-red' }}">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="/video"
               class="py-1.5 transition-colors whitespace-nowrap inline-flex items-center gap-1.5 {{ request()->is('video') ? 'text-brand-red border-b-2 border-brand-red font-bold' : 'hover:text-brand-red' }}">
                <i class="fas fa-play-circle text-xs text-brand-red"></i> Video
            </a>
        </nav>

        <!-- Right Controls: Search Icon, Account Icon, Langganan CTA, Mobile Menu Toggle -->
        <div class="flex items-center space-x-3 flex-shrink-0">
            <button id="search-toggle-btn" type="button" aria-label="Cari berita"
                    class="w-9 h-9 rounded-full hover:bg-gray-100 text-neutral-800 hover:text-brand-red flex items-center justify-center transition-colors">
                <i class="fas fa-search text-base"></i>
            </button>

            <a href="/admin" aria-label="Masuk Redaksi" title="Portal Admin / Redaksi"
               class="hidden sm:flex w-9 h-9 rounded-full hover:bg-gray-100 text-neutral-800 hover:text-brand-red items-center justify-center transition-colors">
                <i class="far fa-user text-base"></i>
            </a>

            <a href="#langganan"
               class="hidden sm:inline-flex items-center bg-brand-red hover:bg-brand-redDark text-white text-xs font-bold px-4 py-2 rounded-md shadow-sm transition-colors tracking-wide">
                Langganan
            </a>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" type="button" aria-label="Buka menu"
                    class="lg:hidden w-9 h-9 rounded-md border border-gray-200 text-brand-black hover:text-brand-red flex items-center justify-center">
                <i class="fas fa-bars text-lg"></i>
            </button>
        </div>
    </div>

    <!-- Expandable Desktop/Mobile Search Bar -->
    <div id="header-search-bar" class="{{ request()->filled('search') ? '' : 'hidden' }} bg-gray-50 border-t border-gray-200">
        <div class="container mx-auto px-4 py-3">
            <form action="/" method="GET" class="flex items-center max-w-2xl mx-auto gap-2">
                <div class="relative flex-grow">
                    <i class="fas fa-search absolute left-3.5 top-3 text-gray-400 text-sm"></i>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Cari berita nasional, cerita daerah, cek fakta, opini di TIGAENAMPULUH.ONLINE..."
                           class="w-full pl-10 pr-4 py-2 bg-white border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-brand-red focus:border-transparent">
                </div>
                <button type="submit" class="bg-brand-black hover:bg-brand-red text-white text-xs font-bold px-4 py-2.5 rounded-lg transition-colors">
                    Cari
                </button>
                @if(request()->filled('search'))
                    <a href="/" class="text-xs font-semibold text-gray-500 hover:text-brand-red px-2">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-menu" class="hidden lg:hidden bg-brand-black text-white border-t border-neutral-800">
        <div class="px-4 py-4 space-y-2 text-sm font-semibold">
            <a href="/" class="block py-2 border-b border-neutral-800 {{ request()->is('/') ? 'text-brand-red' : 'hover:text-brand-red' }}">Home</a>
            @foreach($navCategories as $category)
                <a href="/category/{{ $category->slug }}"
                   class="block py-2 border-b border-neutral-800 {{ request()->is('category/' . $category->slug) ? 'text-brand-red' : 'hover:text-brand-red' }}">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="/video"
               class="block py-2 border-b border-neutral-800 {{ request()->is('video') ? 'text-brand-red' : 'hover:text-brand-red' }}">
                <i class="fas fa-play-circle mr-1.5 text-brand-red"></i> Video
            </a>
            <div class="pt-3 flex items-center gap-3">
                <a href="#langganan" class="flex-1 text-center bg-brand-red hover:bg-brand-redDark text-white py-2 rounded-md text-xs font-bold">
                    Langganan 360°
                </a>
                <a href="/admin" class="flex-1 text-center bg-neutral-800 hover:bg-neutral-700 text-white py-2 rounded-md text-xs font-bold">
                    Admin Redaksi
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Sub-Bar Rubrik Khas 360° (Matching Reference Sub-Navigation) -->
<div class="bg-white border-b border-gray-200 py-2">
    <div class="container mx-auto px-3 sm:px-4 flex items-center space-x-4 sm:space-x-5 overflow-x-auto whitespace-nowrap text-xs no-scrollbar">
        <span class="font-extrabold text-brand-red flex items-center flex-shrink-0">
            Rubrik 360° <span class="ml-1.5 text-gray-300">—</span>
        </span>
        <a href="/category/nasional" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">360 Nasional</a>
        <a href="/category/daerah" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">360 Daerah</a>
        <a href="/?search=CEK+FAKTA" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">360 Cek Fakta</a>
        <a href="/video" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">360 Video (60 Detik)</a>
        <a href="/category/opini" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">360 Opini (Pro & Kontra)</a>
        <a href="/?search=Nusantara" class="font-semibold text-neutral-700 hover:text-brand-red transition-colors">Sabang–Merauke</a>
    </div>
</div>

<!-- TREN HARI INI Pill Strip (Matching Reference Image) -->
<div class="bg-brand-light pt-3 sm:pt-4 pb-1">
    <div class="container mx-auto px-3 sm:px-4">
        <div class="flex items-center space-x-2 sm:space-x-2.5 overflow-x-auto whitespace-nowrap pb-2 no-scrollbar">
            <span class="inline-flex items-center text-brand-red text-xs font-extrabold uppercase tracking-wide mr-1 flex-shrink-0">
                <i class="fas fa-chart-line mr-1.5"></i> TREN HARI INI:
            </span>
            @php
                $focusTags = isset($trending) && count($trending) > 0 ? $trending : [
                    '360Nasional',
                    '360Daerah',
                    '360CekFakta',
                    '360Video',
                    '360Opini',
                    'Ekonomi',
                    'Tekno',
                    'GayaHidup',
                    'Olahraga',
                    'SabangSampaiMerauke'
                ];
            @endphp
            @foreach($focusTags as $tag)
                <a href="/?search={{ urlencode($tag) }}"
                   class="inline-block bg-white hover:bg-brand-red hover:text-white hover:border-brand-red text-neutral-700 border border-gray-200 rounded-full px-3.5 py-1 text-xs font-medium shadow-xs transition-all flex-shrink-0">
                    #{{ $tag }}
                </a>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    const mobileMenuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
            const icon = mobileMenuBtn.querySelector('i');
            icon.className = mobileMenu.classList.contains('hidden') ? 'fas fa-bars text-lg' : 'fas fa-times text-lg';
        });
    }

    const searchToggleBtn = document.getElementById('search-toggle-btn');
    const headerSearchBar = document.getElementById('header-search-bar');
    if (searchToggleBtn && headerSearchBar) {
        searchToggleBtn.addEventListener('click', () => {
            headerSearchBar.classList.toggle('hidden');
            if (!headerSearchBar.classList.contains('hidden')) {
                const input = headerSearchBar.querySelector('input[name="search"]');
                if (input) input.focus();
            }
        });
    }

    function updateDate() {
        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const months = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        const now = new Date();
        const el = document.getElementById('current-date');
        if (el) {
            el.textContent = `${days[now.getDay()]}, ${now.getDate()} ${months[now.getMonth()]} ${now.getFullYear()}`;
        }
    }
    updateDate();
</script>
@endpush
