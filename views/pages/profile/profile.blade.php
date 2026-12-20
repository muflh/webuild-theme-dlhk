{{--
    Halaman Profil Website (/profil).
    Variabel: $application, $profile, $address, $profileData (opsional dari webuild-app).
--}}
@extends('themes.dlhk.layouts.public')

@php
    if (! isset($profileData)) {
        $sanitizeUrl = static function (?string $url): ?string {
            $trimmed = trim((string) $url);
            if ($trimmed === '' || filter_var($trimmed, FILTER_VALIDATE_URL) === false) {
                return null;
            }
            $scheme = strtolower((string) parse_url($trimmed, PHP_URL_SCHEME));
            return in_array($scheme, ['http', 'https'], true) ? $trimmed : null;
        };

        $rawMission = trim((string) ($profile?->mission ?? ''));
        $missionLines = $rawMission !== ''
            ? array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $rawMission) ?: []), fn (string $line): bool => $line !== ''))
            : [];
        $missionIsList = count($missionLines) > 1;
        $missionItems = $missionIsList
            ? array_map(function (string $line): string {
                $cleaned = trim((string) preg_replace('/^\s*(?:\d+[\.\)\-:]\s*|[-•*–—]\s*)/u', '', $line));
                return $cleaned !== '' ? $cleaned : $line;
            }, $missionLines)
            : $missionLines;

        $visionText = trim((string) ($profile?->vision ?? ''));
        $visionVal = $visionText !== '' ? $visionText : null;
        $orgNameVal = trim((string) ($profile?->organization_name ?? ''));
        $taglineVal = trim((string) ($profile?->tagline ?? ''));
        $phoneVal = trim((string) ($profile?->phone ?? ''));
        $emailVal = trim((string) ($profile?->email ?? ''));
        $websiteVal = $sanitizeUrl($profile?->website_url ?? null);

        $fullAddr = trim((string) ($address?->full_address ?? $profile?->address ?? ''));
        $rawMapEmbed = trim((string) ($address?->map_embed ?? ''));
        $embedSrc = null;
        if ($rawMapEmbed !== '') {
            if (preg_match('/<iframe[^>]+src=[\'"]([^\'"]+)[\'"]/i', $rawMapEmbed, $m)) {
                $embedSrc = $sanitizeUrl($m[1]);
            } else {
                $cand = $sanitizeUrl($rawMapEmbed);
                if ($cand !== null) {
                    $embedSrc = (str_contains($cand, 'maps/embed') || str_contains($cand, 'output=embed'))
                        ? $cand
                        : 'https://maps.google.com/maps?q=' . urlencode($cand) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
                }
            }
        }
        if ($embedSrc === null && $fullAddr !== '') {
            $embedSrc = 'https://maps.google.com/maps?q=' . urlencode($fullAddr) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
        }
        $externalMapUrl = $fullAddr !== '' ? 'https://www.google.com/maps/search/?api=1&query=' . urlencode($fullAddr) : $embedSrc;

        $socialLinks = [];
        foreach ([
            'instagram' => ['Instagram', $profile?->instagram_url ?? null],
            'facebook' => ['Facebook', $profile?->facebook_url ?? null],
            'twitter' => ['X (Twitter)', $profile?->twitter_url ?? null],
            'youtube' => ['YouTube', $profile?->youtube_url ?? null],
        ] as $platform => [$label, $rawUrl]) {
            if ($safe = $sanitizeUrl($rawUrl)) {
                $socialLinks[] = ['platform' => $platform, 'label' => $label, 'url' => $safe, 'icon' => $platform];
            }
        }

        $digits = $phoneVal !== '' ? preg_replace('/[^0-9]/', '', $phoneVal) : '';
        $profileData = [
            'display_name' => trim((string) ($profile?->website_name ?: ($application?->name ?? 'Portal Resmi'))),
            'organization_name' => $orgNameVal !== '' ? $orgNameVal : null,
            'tagline' => $taglineVal !== '' ? $taglineVal : null,
            'logo_url' => trim((string) ($profile?->logo_url ?? '')) ?: null,
            'vision' => $visionVal,
            'mission' => ['is_list' => $missionIsList, 'items' => $missionItems],
            'full_address' => $fullAddr !== '' ? $fullAddr : null,
            'phone' => $phoneVal !== '' ? $phoneVal : null,
            'whatsapp_url' => $digits !== '' ? "https://wa.me/{$digits}" : null,
            'email' => $emailVal !== '' ? $emailVal : null,
            'website_url' => $websiteVal,
            'map' => ['embed_src' => $embedSrc, 'external_url' => $externalMapUrl],
            'social_links' => $socialLinks,
            'has_vision' => $visionVal !== null,
            'has_mission' => $missionItems !== [],
            'has_vision_or_mission' => $visionVal !== null || $missionItems !== [],
            'has_contact' => $phoneVal !== '' || $emailVal !== '' || $websiteVal !== null,
            'has_address_or_map' => $fullAddr !== '' || $embedSrc !== null,
            'has_social_links' => $socialLinks !== [],
        ];
    }
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => $profileData['display_name'],
        'subtitle' => $profileData['tagline'],
        'breadcrumbs' => [['label' => 'Profil Website']],
    ])

    <div class="container-page py-10 space-y-8">
        {{-- 1. Identity Card --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center gap-6">
                @if(!empty($profileData['logo_url']))
                    <div class="size-20 rounded-xl border border-slate-200 bg-slate-50 p-2.5 flex items-center justify-center shrink-0 overflow-hidden">
                        <img src="{{ $profileData['logo_url'] }}" alt="Logo {{ $profileData['display_name'] }}" class="size-full object-contain">
                    </div>
                @else
                    <div class="size-20 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                        @include('themes.dlhk.components.icon', ['name' => 'building', 'class' => 'size-8'])
                    </div>
                @endif

                <div class="min-w-0 flex-1 space-y-1">
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">{{ $profileData['display_name'] }}</h2>
                    @if(!empty($profileData['organization_name']) && $profileData['organization_name'] !== $profileData['display_name'])
                        <p class="text-base font-semibold text-slate-700">{{ $profileData['organization_name'] }}</p>
                    @endif
                </div>
            </div>
        </section>

        {{-- 2. Vision & Mission --}}
        @if($profileData['has_vision_or_mission'])
            <section class="grid grid-cols-1 {{ $profileData['has_vision'] && $profileData['has_mission'] ? 'lg:grid-cols-2' : '' }} gap-6">
                @if($profileData['has_vision'])
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs space-y-3">
                        <h3 class="text-xl font-bold text-slate-900">Visi</h3>
                        <p class="text-sm sm:text-base text-slate-700 leading-relaxed whitespace-pre-line">{{ $profileData['vision'] }}</p>
                    </article>
                @endif

                @if($profileData['has_mission'])
                    <article class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-xs space-y-3">
                        <h3 class="text-xl font-bold text-slate-900">Misi</h3>
                        @if($profileData['mission']['is_list'])
                            <ol class="space-y-2.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                                @foreach($profileData['mission']['items'] as $idx => $missionItem)
                                    <li class="flex items-start gap-3">
                                        <span class="size-6 rounded-lg bg-primary/10 text-primary text-xs font-bold flex items-center justify-center shrink-0 mt-0.5 tabular-nums">{{ $idx + 1 }}</span>
                                        <span class="flex-1">{{ $missionItem }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="text-sm sm:text-base text-slate-700 leading-relaxed">{{ $profileData['mission']['items'][0] }}</p>
                        @endif
                    </article>
                @endif
            </section>
        @endif

        {{-- 3. Contact, Social Media, Address & Map --}}
        @if($profileData['has_contact'] || $profileData['has_social_links'] || $profileData['has_address_or_map'])
            <section class="grid grid-cols-1 {{ ($profileData['has_contact'] || $profileData['has_social_links']) && $profileData['has_address_or_map'] ? 'lg:grid-cols-12' : '' }} gap-6 items-start">
                @if($profileData['has_contact'] || $profileData['has_social_links'])
                    <div class="{{ $profileData['has_address_or_map'] ? 'lg:col-span-5' : '' }} space-y-6">
                        @if($profileData['has_contact'])
                            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                                <h3 class="text-lg font-bold text-slate-900">Kontak &amp; Informasi</h3>
                                <div class="space-y-3 text-sm text-slate-700">
                                    @if(!empty($profileData['phone']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'phone', 'class' => 'size-4 text-primary mt-0.5'])
                                            <div>
                                                <a href="tel:{{ $profileData['phone'] }}" class="font-semibold text-slate-900 hover:text-primary block">{{ $profileData['phone'] }}</a>
                                                @if(!empty($profileData['whatsapp_url']))
                                                    <a href="{{ $profileData['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-primary hover:underline">Hubungi via WhatsApp</a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    @if(!empty($profileData['email']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'mail', 'class' => 'size-4 text-primary mt-0.5'])
                                            <a href="mailto:{{ $profileData['email'] }}" class="font-semibold text-slate-900 hover:text-primary break-all">{{ $profileData['email'] }}</a>
                                        </div>
                                    @endif
                                    @if(!empty($profileData['website_url']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'globe', 'class' => 'size-4 text-primary mt-0.5'])
                                            <a href="{{ $profileData['website_url'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-primary hover:underline break-all">{{ $profileData['website_url'] }}</a>
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endif

                        @if($profileData['has_social_links'])
                            <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                                <h3 class="text-lg font-bold text-slate-900">Media Sosial Resmi</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach($profileData['social_links'] as $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="flex items-center justify-between gap-2 rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm font-semibold text-slate-800 hover:border-primary hover:text-primary transition-colors">
                                            <span class="flex items-center gap-2 min-w-0">
                                                @include('themes.dlhk.components.icon', ['name' => $social['icon'], 'class' => 'size-4 text-primary'])
                                                <span class="truncate">{{ $social['label'] }}</span>
                                            </span>
                                            @include('themes.dlhk.components.icon', ['name' => 'external-link', 'class' => 'size-3.5 text-slate-400'])
                                        </a>
                                    @endforeach
                                </div>
                            </article>
                        @endif
                    </div>
                @endif

                @if($profileData['has_address_or_map'])
                    <article class="{{ ($profileData['has_contact'] || $profileData['has_social_links']) ? 'lg:col-span-7' : '' }} rounded-2xl border border-slate-200 bg-white p-6 shadow-xs space-y-4">
                        <h3 class="text-lg font-bold text-slate-900">Alamat &amp; Peta</h3>
                        @if(!empty($profileData['full_address']))
                            <div class="flex items-start gap-2.5 text-sm sm:text-base text-slate-700 leading-relaxed">
                                @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'size-5 text-primary mt-0.5'])
                                <span>{{ $profileData['full_address'] }}</span>
                            </div>
                        @endif
                        @if(!empty($profileData['map']['embed_src']))
                            <div class="w-full h-72 sm:h-80 rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                                <iframe src="{{ $profileData['map']['embed_src'] }}" class="size-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi {{ $profileData['display_name'] }}"></iframe>
                            </div>
                        @endif
                        @if(!empty($profileData['map']['external_url']))
                            <div>
                                <a href="{{ $profileData['map']['external_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm">
                                    <span>Buka di Google Maps</span>
                                    @include('themes.dlhk.components.icon', ['name' => 'external-link', 'class' => 'size-4'])
                                </a>
                            </div>
                        @endif
                    </article>
                @endif
            </section>
        @endif
    </div>
@endsection
