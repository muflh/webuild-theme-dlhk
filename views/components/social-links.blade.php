{{--
    Daftar ikon media sosial dari profil instansi, ditambah tautan kustom.
    Parameter: opsional $socialExtra (array of ['label','url','platform']), $socialDark (bool, untuk latar gelap)
--}}
@php
    $socialPlatforms = ['instagram' => 'Instagram', 'facebook' => 'Facebook', 'twitter' => 'X (Twitter)', 'youtube' => 'YouTube', 'website' => 'Situs Resmi'];
    $socialItems = collect($socialPlatforms)
        ->map(fn ($label, $platform) => ['platform' => $platform, 'label' => $label, 'url' => data_get($profile ?? null, "{$platform}_url")])
        ->merge(collect($socialExtra ?? [])->map(fn ($link) => [
            'platform' => data_get($link, 'platform', 'link'),
            'label' => data_get($link, 'label', 'Tautan'),
            'url' => data_get($link, 'url'),
        ]))
        ->filter(fn ($link) => filled($link['url']))
        ->values();

    $socialGridColumns = max(0, min(6, (int) ($socialColumns ?? 0)));
    $socialGridClass = match ($socialGridColumns) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-2',
        3 => 'grid-cols-3',
        4 => 'grid-cols-4',
        5 => 'grid-cols-5',
        6 => 'grid-cols-6',
        default => '',
    };
@endphp
@if($socialItems->isNotEmpty())
    <div class="{{ $socialGridColumns > 0 ? 'grid gap-2 ' . $socialGridClass : 'flex flex-wrap gap-2' }}">
        @foreach($socialItems as $social)
            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['label'] }}" title="{{ $social['label'] }}"
               class="flex size-10 items-center justify-center rounded-full border transition-colors {{ ($socialDark ?? false) ? 'border-on-secondary/20 bg-on-secondary/5 text-on-secondary hover:border-accent hover:bg-accent hover:text-on-accent' : 'border-slate-200 bg-slate-50 text-slate-600 hover:border-primary hover:bg-primary hover:text-on-primary' }}">
                @include('themes.dlhk.components.icon', ['name' => $social['platform'] === 'website' ? 'globe' : $social['platform'], 'class' => 'size-4'])
            </a>
        @endforeach
    </div>
@endif
