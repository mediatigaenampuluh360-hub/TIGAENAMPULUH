<!-- Footer Section -->
<footer class="bg-brand-black text-gray-300 pt-12 md:pt-14 pb-8 border-t-4 border-brand-red">
    <div class="container mx-auto px-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 md:gap-10">

        <!-- Brand & Filosofi 360° -->
        <div class="space-y-4">
            <a href="/" class="inline-block">
                <div class="font-display text-2xl font-bold tracking-tight uppercase">
                    <span class="text-white">TIGAENAMPULUH</span><span class="text-brand-red">.ONLINE</span>
                </div>
                <span class="block text-[10px] text-brand-red font-bold tracking-wider mt-0.5">
                    Lihat Indonesia dari Semua Sudut - 360°
                </span>
            </a>
            <p class="text-xs leading-relaxed text-gray-400">
                360° berarti semua sudut. Tidak hanya dari Jakarta, tapi dari Sabang sampai Merauke; dari pemerintah sampai rakyat; dari pro sampai kontra.
            </p>
            <div class="flex items-center space-x-3 pt-1">
                <a href="#" aria-label="Instagram" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-brand-red text-white flex items-center justify-center transition-colors text-xs"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="TikTok" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-brand-red text-white flex items-center justify-center transition-colors text-xs"><i class="fab fa-tiktok"></i></a>
                <a href="#" aria-label="X" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-brand-red text-white flex items-center justify-center transition-colors text-xs"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="YouTube" class="w-8 h-8 rounded-full bg-neutral-800 hover:bg-brand-red text-white flex items-center justify-center transition-colors text-xs"><i class="fab fa-youtube"></i></a>
            </div>
        </div>

        <!-- Kanal Utama -->
        <div class="space-y-4">
            <h4 class="text-white font-bold text-sm uppercase border-l-4 border-brand-red pl-3">Kanal Berita</h4>
            <div class="grid grid-cols-2 gap-2 text-xs">
                @if(isset($categories) && count($categories) > 0)
                    @foreach($categories as $category)
                        <a href="/category/{{ $category->slug }}" class="hover:text-white transition-colors py-1 flex items-center">
                            <i class="fas fa-chevron-right text-[8px] text-brand-red mr-2"></i> {{ $category->name }}
                        </a>
                    @endforeach
                @else
                    <a href="/category/nasional" class="hover:text-white py-1">Nasional</a>
                    <a href="/category/daerah" class="hover:text-white py-1">Daerah</a>
                    <a href="/category/gaya-hidup" class="hover:text-white py-1">Gaya Hidup</a>
                    <a href="/category/tekno" class="hover:text-white py-1">Tekno</a>
                    <a href="/category/ekonomi" class="hover:text-white py-1">Ekonomi</a>
                    <a href="/category/opini" class="hover:text-white py-1">Opini</a>
                    <a href="/category/olahraga" class="hover:text-white py-1">Olahraga</a>
                @endif
            </div>
        </div>

        <!-- Rubrik Khas 360° -->
        <div class="space-y-4">
            <h4 class="text-white font-bold text-sm uppercase border-l-4 border-brand-red pl-3">Rubrik Khas 360°</h4>
            <ul class="text-xs space-y-2.5">
                <li><a href="/category/nasional" class="hover:text-white transition-colors flex items-center"><span class="text-brand-red font-bold mr-2">360°</span> 360 Nasional — Berita Utama</a></li>
                <li><a href="/category/daerah" class="hover:text-white transition-colors flex items-center"><span class="text-brand-red font-bold mr-2">360°</span> 360 Daerah — Cerita Inspiratif</a></li>
                <li><a href="/?search=CEK+FAKTA" class="hover:text-white transition-colors flex items-center"><span class="text-brand-red font-bold mr-2">360°</span> 360 Cek Fakta — Lawan Hoaks</a></li>
                <li><a href="#video-360" class="hover:text-white transition-colors flex items-center"><span class="text-brand-red font-bold mr-2">360°</span> 360 Video — Berita 60 Detik</a></li>
                <li><a href="/category/opini" class="hover:text-white transition-colors flex items-center"><span class="text-brand-red font-bold mr-2">360°</span> 360 Opini — 2 Sudut Pandang</a></li>
            </ul>
        </div>

        <!-- Kontak & Redaksi -->
        <div class="space-y-4">
            <h4 class="text-white font-bold text-sm uppercase border-l-4 border-brand-red pl-3">Redaksi & Kontak</h4>
            <div class="text-xs space-y-2.5 text-gray-400">
                <p class="flex items-start">
                    <i class="fas fa-globe-asia text-brand-red mr-3 mt-0.5 text-sm"></i>
                    <span>Jaringan Liputan Nusantara — Sabang sampai Merauke</span>
                </p>
                <p class="flex items-start">
                    <i class="fas fa-map-marker-alt text-brand-red mr-3 mt-0.5 text-sm flex-shrink-0"></i>
                    <span class="break-words">
                        <strong class="text-white block mb-0.5">Alamat Redaksi:</strong>
                        Perumahan Gren Arwiga Permai Blok C7 Nomor 24, RT 002 RW 011, Desa Pangulah Selatan, Kecamatan Kotabaru, Kabupaten KARAWANG
                    </span>
                </p>
                <p class="flex items-center">
                    <i class="fas fa-envelope text-brand-red mr-3 text-sm flex-shrink-0"></i>
                    <span class="break-all">mediatigaenampuluh360@gmail.com</span>
                </p>
                <p class="flex items-center">
                    <i class="fas fa-shield-alt text-brand-red mr-3 text-sm"></i>
                    <span>Pedoman Media Siber & Kode Etik Jurnalistik</span>
                </p>
            </div>
            <div class="pt-2">
                <a href="/admin" class="inline-flex items-center text-xs font-bold text-white bg-neutral-800 hover:bg-brand-red px-3.5 py-2 rounded-md transition-colors">
                    <i class="fas fa-lock mr-2 text-[10px]"></i> Masuk Portal Redaksi
                </a>
            </div>
        </div>
    </div>

    <!-- Sub Footer -->
    <div class="container mx-auto px-4 mt-12 pt-6 border-t border-neutral-800 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
        <p>© {{ date('Y') }} <strong class="text-white">TIGAENAMPULUH.ONLINE</strong> — Lihat Indonesia dari Semua Sudut - 360°. Hak Cipta Dilindungi.</p>
        <div class="flex space-x-4 mt-3 md:mt-0">
            <a href="/keredaksian" class="hover:text-white transition-colors">Tentang Kami</a>
            <span>•</span>
            <a href="/keredaksian" class="hover:text-white transition-colors">Pedoman Media Siber</a>
            <span>•</span>
            <a href="/keredaksian" class="hover:text-white transition-colors">Hak Jawab</a>
        </div>
    </div>
</footer>
