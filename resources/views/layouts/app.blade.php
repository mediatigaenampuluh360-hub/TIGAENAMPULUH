<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TIGAENAMPULUH.ONLINE - Lihat Indonesia dari Semua Sudut - 360°')</title>
    <meta name="description" content="@yield('meta_description', 'TIGAENAMPULUH.ONLINE — Portal berita modern Indonesia. Lihat Indonesia dari Semua Sudut - 360°, dari Sabang sampai Merauke, dari pemerintah sampai rakyat, dari pro sampai kontra.')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <link rel="icon" type="image/jpeg" href="{{ asset('images/logo-sosmed.jpg') }}">

    <!-- Open Graph / WhatsApp / Facebook / Telegram Preview Meta Tags -->
    <meta property="og:site_name" content="TIGAENAMPULUH.ONLINE">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:title" content="@yield('og_title', 'TIGAENAMPULUH.ONLINE - Lihat Indonesia dari Semua Sudut - 360°')">
    <meta property="og:description" content="@yield('meta_description', 'TIGAENAMPULUH.ONLINE — Portal berita modern Indonesia. Lihat Indonesia dari Semua Sudut - 360°.')">
    <meta property="og:image" content="@yield('og_image', url('/images/logo-resmi.jpg'))">
    <meta property="og:image:secure_url" content="@yield('og_image', url('/images/logo-resmi.jpg'))">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_title', 'TIGAENAMPULUH.ONLINE')">

    <!-- Twitter / X Card Preview Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('og_title', 'TIGAENAMPULUH.ONLINE - Lihat Indonesia dari Semua Sudut - 360°')">
    <meta name="twitter:description" content="@yield('meta_description', 'TIGAENAMPULUH.ONLINE — Portal berita modern Indonesia. Lihat Indonesia dari Semua Sudut - 360°.')">
    <meta name="twitter:image" content="@yield('og_image', url('/images/logo-resmi.jpg'))">
    @stack('meta')

    <!-- Fonts & Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Oswald:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tailwind CSS CDN with TIGAENAMPULUH.ONLINE Brand Palette -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                        display: ['Oswald', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            red: '#C41E22',
                            redDark: '#991B1B',
                            black: '#111111',
                            charcoal: '#1C1C1C',
                            light: '#F7F7F8',
                            muted: '#6B7280',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .line-clamp-3 {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .hero-gradient {
            background: linear-gradient(to top, rgba(10,10,10,0.95) 0%, rgba(17,17,17,0.65) 45%, rgba(0,0,0,0.12) 100%);
        }
        .article-content {
            font-family: 'Lora', Georgia, 'Times New Roman', serif;
            font-size: 1rem;
            line-height: 1.85;
            color: #1F2937;
            letter-spacing: 0.005em;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }
        @media (min-width: 640px) {
            .article-content {
                font-size: 1.0625rem;
                line-height: 1.9;
            }
        }
        @media (min-width: 768px) {
            .article-content {
                font-size: 1.125rem;
            }
        }
        .article-content p {
            margin-bottom: 1.35rem;
            line-height: 1.85;
        }
        .article-content > p:first-of-type::first-letter {
            float: left;
            font-family: 'Lora', Georgia, 'Times New Roman', serif;
            font-size: 3rem;
            font-weight: 700;
            line-height: 0.84;
            color: #111827;
            padding-right: 0.45rem;
            padding-top: 0.2rem;
            margin-bottom: -0.05rem;
        }
        @media (min-width: 640px) {
            .article-content > p:first-of-type::first-letter {
                font-size: 3.75rem;
                line-height: 0.82;
                padding-right: 0.55rem;
                padding-top: 0.22rem;
                margin-bottom: -0.1rem;
            }
        }
        .article-content h2,
        .article-content h3,
        .article-content h4 {
            font-weight: 800;
            color: #111111;
            margin-top: 1.75rem;
            margin-bottom: 0.75rem;
        }
        .article-content h3 { font-size: 1.25rem; }
        .article-content h4 { font-size: 1.075rem; }
        .article-content ul, .article-content ol {
            margin: 1rem 0 1.25rem 1.25rem;
        }
        .article-content ul { list-style-type: disc; }
        .article-content ol { list-style-type: decimal; }
        .article-content li { margin-bottom: 0.5rem; line-height: 1.7; }
        .article-content blockquote {
            border-left: 4px solid #C41E22;
            background: #FEF2F2;
            padding: 1rem 1.25rem;
            border-radius: 0 0.5rem 0.5rem 0;
            margin: 1.5rem 0;
            color: #1F2937;
            font-style: italic;
        }
        .article-content table {
            display: block;
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-collapse: collapse;
            margin: 1.5rem 0;
            font-size: 0.875rem;
        }
        .article-content th {
            background: #111111;
            color: #FFFFFF;
            text-align: left;
            padding: 0.75rem;
            font-weight: 700;
        }
        .article-content td {
            border: 1px solid #E5E7EB;
            padding: 0.75rem;
            vertical-align: top;
        }
        .article-content tr:nth-child(even) td {
            background: #F9FAFB;
        }
        .article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 0.75rem;
            margin: 1.25rem 0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
        }
        .article-content figure {
            margin: 1.5rem 0;
        }
        .article-content figcaption {
            font-size: 0.75rem;
            color: #6B7280;
            margin-top: 0.5rem;
            font-style: italic;
        }
        .article-content a {
            color: #C41E22;
            text-decoration: underline;
            word-break: break-word;
        }
        .article-content video,
        .article-content iframe {
            max-width: 100%;
        }
        /* Clean horizontal scroll strips on mobile/tablet */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }
        /* Running Text News Ticker */
        @keyframes t360-marquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .t360-ticker-track {
            display: inline-flex;
            align-items: center;
            white-space: nowrap;
            will-change: transform;
            animation: t360-marquee 70s linear infinite;
        }
        .t360-ticker-wrap:hover .t360-ticker-track {
            animation-play-state: paused;
        }

        /* Smooth Scrollbar style */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #F3F4F6;
        }
        ::-webkit-scrollbar-thumb {
            background: #C41E22;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #991B1B;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-brand-light text-brand-black flex flex-col min-h-screen antialiased overflow-x-hidden">

    <!-- Header Component -->
    <x-header />

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Component -->
    <x-footer />

    <!-- Javascript Stack -->
    @stack('scripts')

    <!-- Silent Real-Time Interaction Tracker (In-page menus, videos & share clicks) -->
    <script>
        (function () {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            function sendClick(path, label) {
                if (!csrf) return;
                fetch('/track-click', {
                    method: 'POST',
                    keepalive: true,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ path: path, label: label })
                }).catch(() => {});
            }

            document.addEventListener('click', function (e) {
                const videoEl = e.target.closest('[onclick*="openVideoModal"]');
                if (videoEl) {
                    const title = videoEl.querySelector('h5')?.textContent?.trim() || '360 Video';
                    sendClick(window.location.pathname + '#video-360', 'Klik 360 Video: ' + title);
                    return;
                }

                const link = e.target.closest('a');
                if (!link) return;
                const href = link.getAttribute('href') || '';
                const text = (link.textContent || link.getAttribute('aria-label') || '').trim();

                if (href.startsWith('#') && href.length > 1) {
                    sendClick(window.location.pathname + href, 'Klik Menu: ' + (text || href));
                } else if (link.getAttribute('target') === '_blank' && href.startsWith('http')) {
                    sendClick(window.location.pathname, 'Klik Bagikan / Tautan: ' + (text || href));
                }
            });
        })();
    </script>
</body>
</html>
