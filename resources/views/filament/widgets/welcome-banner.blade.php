<x-filament-widgets::widget>
    <div style="background: linear-gradient(95deg, #111827 0%, #261219 48%, #8f1419 100%); border-radius: 16px; padding: 28px 32px; color: #ffffff; box-shadow: 0 10px 25px -5px rgba(17, 24, 39, 0.25); position: relative; overflow: hidden;">
        <!-- Top Row: Badge & Date -->
        <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px;">
            <span style="display: inline-block; background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.16); color: #f9fafb; font-size: 11px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 5px 14px; border-radius: 9999px;">
                PORTAL REDAKSI TIGAENAMPULUH.ONLINE
            </span>
            <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 13px; font-weight: 500; color: rgba(255, 255, 255, 0.85);">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            </span>
        </div>

        <!-- Greeting & Subtitle -->
        <h2 style="font-size: 26px; font-weight: 800; line-height: 1.25; margin: 0 0 8px 0; color: #ffffff;">
            Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}!
        </h2>
        <p style="font-size: 14px; line-height: 1.55; color: rgba(255, 255, 255, 0.82); margin: 0 0 22px 0; max-width: 720px;">
            Kelola publikasi berita utama, kurasi rubrik 360°, dan pantau analisis statistik kunjungan portal TIGAENAMPULUH.ONLINE secara real-time.
        </p>

        <!-- Action Button -->
        <div>
            <a href="{{ url('/') }}" target="_blank"
               style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255, 255, 255, 0.14); border: 1px solid rgba(255, 255, 255, 0.24); color: #ffffff; font-size: 13px; font-weight: 600; padding: 9px 18px; border-radius: 8px; text-decoration: none; transition: background 0.2s;"
               onmouseover="this.style.background='rgba(255,255,255,0.24)'"
               onmouseout="this.style.background='rgba(255,255,255,0.14)'">
                <svg style="width: 15px; height: 15px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
                <span>Lihat Web</span>
            </a>
        </div>
    </div>
</x-filament-widgets::widget>
