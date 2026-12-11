@extends('layouts.app')

@section('title', ($profile->hero_title ?? 'Portal Keredaksian') . ' - TIGAENAMPULUH.ONLINE')

@section('content')
<div class="bg-brand-light py-8 md:py-10">
    <div class="max-w-4xl mx-auto px-4 space-y-6">

        <!-- ================= TOP HERO BANNER CARD (MATCHING REFERENCE) ================= -->
        <section class="rounded-2xl px-6 py-8 md:py-10 text-center text-white shadow-lg"
                 style="background: linear-gradient(95deg, #111827 0%, #261219 48%, #8F1419 100%);">
            <span class="inline-block bg-brand-red text-white text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full mb-3 shadow">
                {{ $profile->badge_label }}
            </span>
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-white">
                {{ $profile->hero_title }}
            </h1>
            <p class="text-xs sm:text-sm font-bold text-amber-300 mt-2">
                {{ $profile->hero_subtitle }}
            </p>
        </section>

        <!-- ================= CARD 1: PROFIL MEDIA (SIAPA KAMI) ================= -->
        <section class="bg-white rounded-2xl border border-gray-300/90 shadow-xs p-6 md:p-8">
            <span class="block text-[10px] font-extrabold uppercase tracking-widest text-brand-red mb-1">
                PROFIL MEDIA
            </span>
            <h2 class="text-xl md:text-2xl font-extrabold text-brand-black mb-4">
                {{ $profile->about_title }}
            </h2>
            <div class="space-y-3.5 text-sm text-neutral-700 leading-relaxed">
                @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $profile->about_content) as $para)
                    @if(trim($para) !== '')
                        <p>{{ trim($para) }}</p>
                    @endif
                @endforeach
            </div>
        </section>

        <!-- ================= CARD 2: KOMITMEN REDAKSI (VISI & MISI) ================= -->
        <section class="bg-white rounded-2xl border border-gray-300/90 shadow-xs p-6 md:p-8">
            <span class="block text-[10px] font-extrabold uppercase tracking-widest text-brand-red mb-1">
                KOMITMEN REDAKSI
            </span>
            <h2 class="text-xl md:text-2xl font-extrabold text-brand-black mb-5">
                Visi &amp; Misi
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Visi Kami -->
                <div class="rounded-xl border border-gray-300/80 bg-white p-5">
                    <h3 class="text-sm font-extrabold text-brand-black mb-2">Visi Kami</h3>
                    <p class="text-xs sm:text-sm text-neutral-600 italic leading-relaxed">
                        {{ $profile->vision }}
                    </p>
                </div>

                <!-- Misi Kami -->
                <div class="rounded-xl border border-gray-300/80 bg-gray-50/70 p-5">
                    <h3 class="text-sm font-extrabold text-brand-black mb-2">Misi Kami</h3>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-neutral-700 leading-relaxed">
                        @foreach($profile->mission_list as $missionItem)
                            <li class="flex items-start gap-2">
                                <span class="text-brand-red font-bold mt-0.5">•</span>
                                <span>{{ $missionItem }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <!-- ================= CARD 3: SUSUNAN REDAKSI ================= -->
        <section class="bg-white rounded-2xl border border-gray-300/90 shadow-xs p-6 md:p-8">
            <span class="block text-[10px] font-extrabold uppercase tracking-widest text-brand-red mb-1">
                SUSUNAN REDAKSI
            </span>
            <h2 class="text-xl md:text-2xl font-extrabold text-brand-black mb-5">
                {{ $profile->editorial_heading }}
            </h2>

            <!-- 3 Main Boxes Matching Reference -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Pemimpin Redaksi -->
                @if(!empty($profile->chief_editor_photo))
                    <div class="rounded-xl bg-gray-100/80 border border-gray-200 overflow-hidden flex flex-col">
                        <div class="w-full h-48 bg-neutral-200 overflow-hidden">
                            <img src="{{ str_starts_with($profile->chief_editor_photo, 'http') ? $profile->chief_editor_photo : asset('storage/' . $profile->chief_editor_photo) }}"
                                 alt="{{ $profile->chief_editor_name }}"
                                 class="w-full h-full object-cover object-top">
                        </div>
                        <div class="p-4 bg-white border-t border-gray-200 flex-grow">
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-brand-red mb-1">
                                {{ $profile->chief_editor_label }}
                            </span>
                            <p class="text-sm font-extrabold text-brand-black leading-snug break-words">
                                {{ $profile->chief_editor_name }}
                            </p>
                        </div>
                    </div>
                @else
                    <div class="rounded-xl bg-gray-100/80 border border-gray-200 p-5">
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                            {{ $profile->chief_editor_label }}
                        </span>
                        <p class="text-sm font-extrabold text-brand-black leading-snug break-words">
                            {{ $profile->chief_editor_name }}
                        </p>
                    </div>
                @endif

                <!-- Tim Redaksi & Koresponden -->
                <div class="rounded-xl bg-gray-100/80 border border-gray-200 p-5">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                        {{ $profile->team_label }}
                    </span>
                    <p class="text-sm font-extrabold text-brand-black leading-snug mb-1">
                        {{ $profile->team_title }}
                    </p>
                    @if($profile->team_regions)
                        <p class="text-xs text-gray-600 leading-relaxed">
                            {{ $profile->team_regions }}
                        </p>
                    @endif
                </div>

                <!-- Sekretariat Redaksi -->
                <div class="rounded-xl bg-gray-100/80 border border-gray-200 p-5">
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-gray-500 mb-2">
                        {{ $profile->office_label }}
                    </span>
                    @if($profile->office_address)
                        <p class="text-xs font-semibold text-neutral-800 leading-relaxed mb-1.5 break-words">
                            {{ $profile->office_address }}
                        </p>
                    @endif
                    @if($profile->office_email)
                        <p class="text-xs font-extrabold text-brand-red break-all">
                            Email: {{ $profile->office_email }}
                        </p>
                    @endif
                    @if($profile->office_phone)
                        <p class="text-xs text-gray-600 mt-1">
                            Telp/WA: {{ $profile->office_phone }}
                        </p>
                    @endif
                </div>
            </div>

            <!-- Additional Staff Members managed from Admin -->
            @if(!empty($profile->staff_members) && is_array($profile->staff_members))
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 mt-4">
                    @foreach($profile->staff_members as $member)
                        @if(!empty($member['name']))
                            @if(!empty($member['photo']))
                                <div class="rounded-xl bg-gray-50 border border-gray-200 overflow-hidden flex flex-col">
                                    <div class="w-full h-48 bg-neutral-200 overflow-hidden">
                                        <img src="{{ str_starts_with($member['photo'], 'http') ? $member['photo'] : asset('storage/' . $member['photo']) }}"
                                             alt="{{ $member['name'] }}"
                                             class="w-full h-full object-cover object-top">
                                    </div>
                                    <div class="p-4 bg-white border-t border-gray-200 flex-grow">
                                        <span class="block text-[10px] font-bold uppercase tracking-wider text-brand-red mb-1">
                                            {{ $member['role'] ?? 'REDAKSI' }}
                                        </span>
                                        <p class="text-sm font-extrabold text-brand-black leading-snug break-words">
                                            {{ $member['name'] }}
                                        </p>
                                        @if(!empty($member['region']))
                                            <p class="text-[11px] text-gray-500 mt-0.5">{{ $member['region'] }}</p>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <div class="rounded-xl bg-gray-50 border border-gray-200 p-4">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-brand-red mb-1">
                                        {{ $member['role'] ?? 'REDAKSI' }}
                                    </span>
                                    <p class="text-sm font-extrabold text-brand-black leading-snug break-words">
                                        {{ $member['name'] }}
                                    </p>
                                    @if(!empty($member['region']))
                                        <p class="text-[11px] text-gray-500 mt-0.5">{{ $member['region'] }}</p>
                                    @endif
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            @endif
        </section>

        <!-- ================= CARD 4: KEPATUHAN JURNALISME ================= -->
        <section class="bg-white rounded-2xl border border-gray-300/90 shadow-xs p-6 md:p-8">
            <span class="block text-[10px] font-extrabold uppercase tracking-widest text-brand-red mb-1">
                KEPATUHAN JURNALISME
            </span>
            <h2 class="text-xl md:text-2xl font-extrabold text-brand-black mb-4">
                {{ $profile->guideline_title }}
            </h2>
            <div class="space-y-3.5 text-sm text-neutral-700 leading-relaxed">
                @foreach(preg_split('/\r\n\r\n|\n\n/', (string) $profile->guideline_content) as $para)
                    @if(trim($para) !== '')
                        <p>{{ trim($para) }}</p>
                    @endif
                @endforeach
            </div>
        </section>

    </div>
</div>
@endsection
