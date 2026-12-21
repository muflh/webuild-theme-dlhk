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

    @php
        $profileOrgDiffers = ! empty($profileData['organization_name']) && $profileData['organization_name'] !== $profileData['display_name'];
        $profileShowIdentity = ! empty($profileData['logo_url']) || $profileOrgDiffers;
        $profileHasLeft = $profileData['has_contact'] || $profileData['has_social_links'];
        $profileHasRight = $profileData['has_address_or_map'];
        $profileTwoColumn = $profileHasLeft && $profileHasRight;
    @endphp

    <div class="container-page space-y-8 py-10">
        {{-- 1. Identitas (logo dan nama instansi) --}}
        @if($profileShowIdentity)
            <section class="card p-6 sm:p-8">
                <div class="flex flex-col gap-6 sm:flex-row sm:items-center">
                    @if(!empty($profileData['logo_url']))
                        <div class="flex size-20 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-slate-50 p-2.5">
                            <img src="{{ $profileData['logo_url'] }}" alt="Logo {{ $profileData['display_name'] }}" class="size-full object-contain">
                        </div>
                    @else
                        <div class="flex size-20 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary-ink">
                            @include('themes.dlhk.components.icon', ['name' => 'building', 'class' => 'size-8'])
                        </div>
                    @endif

                    <div class="min-w-0 flex-1 space-y-1">
                        <h2 class="break-words text-2xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">{{ $profileData['display_name'] }}</h2>
                        @if($profileOrgDiffers)
                            <p class="break-words text-base font-semibold text-slate-700">{{ $profileData['organization_name'] }}</p>
                        @endif
                    </div>
                </div>
            </section>
        @endif

        {{-- 2. Visi & Misi --}}
        @if($profileData['has_vision_or_mission'])
            <section class="grid grid-cols-1 gap-6 {{ $profileData['has_vision'] && $profileData['has_mission'] ? 'lg:grid-cols-2' : '' }}">
                @if($profileData['has_vision'])
                    <article class="card p-6 sm:p-8">
                        <h2 class="text-lg font-semibold text-slate-900">Visi</h2>
                        <p class="mt-3 whitespace-pre-line break-words text-base leading-relaxed text-slate-700">{{ $profileData['vision'] }}</p>
                    </article>
                @endif

                @if($profileData['has_mission'])
                    <article class="card p-6 sm:p-8">
                        <h2 class="text-lg font-semibold text-slate-900">Misi</h2>
                        @if($profileData['mission']['is_list'])
                            <ol class="mt-3 space-y-3 text-base leading-relaxed text-slate-700">
                                @foreach($profileData['mission']['items'] as $idx => $missionItem)
                                    <li class="flex items-start gap-3">
                                        <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-xs font-semibold tabular-nums text-primary-ink">{{ $idx + 1 }}</span>
                                        <span class="min-w-0 flex-1 break-words">{{ $missionItem }}</span>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="mt-3 break-words text-base leading-relaxed text-slate-700">{{ $profileData['mission']['items'][0] }}</p>
                        @endif
                    </article>
                @endif
            </section>
        @endif

        {{-- 3. Kontak, Media Sosial, Alamat & Peta --}}
        @if($profileHasLeft || $profileHasRight)
            <section class="grid grid-cols-1 items-start gap-6 {{ $profileTwoColumn ? 'lg:grid-cols-12' : '' }}">
                @if($profileHasLeft)
                    <div class="{{ $profileTwoColumn ? 'lg:col-span-5' : '' }} min-w-0 space-y-6">
                        @if($profileData['has_contact'])
                            <article class="card p-6">
                                <h2 class="text-lg font-semibold text-slate-900">Kontak &amp; Informasi</h2>
                                <div class="mt-4 space-y-3 text-sm text-slate-700">
                                    @if(!empty($profileData['phone']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'phone', 'class' => 'mt-0.5 size-4 shrink-0 text-primary-ink'])
                                            <div class="min-w-0">
                                                <a href="tel:{{ $profileData['phone'] }}" class="block break-words font-semibold text-slate-900 hover:text-primary-ink">{{ $profileData['phone'] }}</a>
                                                @if(!empty($profileData['whatsapp_url']))
                                                    <a href="{{ $profileData['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-primary-ink hover:underline">Hubungi via WhatsApp</a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                    @if(!empty($profileData['email']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'mail', 'class' => 'mt-0.5 size-4 shrink-0 text-primary-ink'])
                                            <a href="mailto:{{ $profileData['email'] }}" class="min-w-0 break-words font-semibold text-slate-900 hover:text-primary-ink">{{ $profileData['email'] }}</a>
                                        </div>
                                    @endif
                                    @if(!empty($profileData['website_url']))
                                        <div class="flex items-start gap-3">
                                            @include('themes.dlhk.components.icon', ['name' => 'globe', 'class' => 'mt-0.5 size-4 shrink-0 text-primary-ink'])
                                            <a href="{{ $profileData['website_url'] }}" target="_blank" rel="noopener noreferrer" class="min-w-0 break-all font-semibold text-primary-ink hover:underline">{{ $profileData['website_url'] }}</a>
                                        </div>
                                    @endif
                                </div>
                            </article>
                        @endif

                        @if($profileData['has_social_links'])
                            <article class="card p-6">
                                <h2 class="text-lg font-semibold text-slate-900">Media Sosial Resmi</h2>
                                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                    @foreach($profileData['social_links'] as $social)
                                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer"
                                           class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 px-3.5 py-2.5 text-sm font-medium text-slate-800 transition-colors hover:border-primary/40 hover:text-primary-ink">
                                            <span class="flex min-w-0 items-center gap-2">
                                                @include('themes.dlhk.components.icon', ['name' => $social['icon'], 'class' => 'size-4 shrink-0 text-primary-ink'])
                                                <span class="truncate">{{ $social['label'] }}</span>
                                            </span>
                                            @include('themes.dlhk.components.icon', ['name' => 'external-link', 'class' => 'size-3.5 shrink-0 text-slate-400'])
                                        </a>
                                    @endforeach
                                </div>
                            </article>
                        @endif
                    </div>
                @endif

                @if($profileHasRight)
                    <article class="{{ $profileTwoColumn ? 'lg:col-span-7' : '' }} min-w-0 card p-6">
                        <h2 class="text-lg font-semibold text-slate-900">Alamat &amp; Peta</h2>
                        @if(!empty($profileData['full_address']))
                            <div class="mt-4 flex items-start gap-2.5 text-sm leading-relaxed text-slate-700 sm:text-base">
                                @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'mt-0.5 size-5 shrink-0 text-primary-ink'])
                                <span class="min-w-0 break-words">{{ $profileData['full_address'] }}</span>
                            </div>
                        @endif
                        @if(!empty($profileData['map']['embed_src']))
                            <div class="mt-4 h-72 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100 sm:h-80">
                                <iframe src="{{ $profileData['map']['embed_src'] }}" class="size-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Peta Lokasi {{ $profileData['display_name'] }}"></iframe>
                            </div>
                        @endif
                        @if(!empty($profileData['map']['external_url']))
                            <div class="mt-6">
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