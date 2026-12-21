{{--
    Pemutar audio (podcast, siaran, lagu daerah).
    Pengaturan: title, subtitle, description, audio_url, cover_url, artist, autoplay, loop, layout_style (card|minimal).
    Saat ditempatkan di footer ($inFooter) tampil ringkas dengan warna on-secondary.
--}}
@php
    $audioUrl = $config['audio_url'] ?? null;
    $audioCover = $config['cover_url'] ?? null;
    $audioTitle = filled($config['title'] ?? null) ? $config['title'] : 'Audio';
    $audioArtist = trim((string) ($config['artist'] ?? ''));
    $audioMinimal = ($config['layout_style'] ?? 'card') === 'minimal';
    $audioCardClass = $audioMinimal
        ? 'mx-auto flex max-w-3xl flex-col gap-5 sm:flex-row sm:items-center'
        : 'card mx-auto flex max-w-3xl flex-col gap-5 p-5 sm:flex-row sm:items-center sm:gap-6 sm:p-6';
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($config['title'] ?? null))
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $config['title'] }}</h2>
        @endif
        <div class="flex items-center gap-3">
            @if($audioCover)
                <img src="{{ $audioCover }}" alt="" class="size-12 shrink-0 rounded-lg bg-on-secondary/10 object-cover" loading="lazy">
            @else
                <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-on-secondary/10 text-on-secondary">
                    @include('themes.dlhk.components.icon', ['name' => 'music', 'class' => 'size-5'])
                </span>
            @endif
            <div class="min-w-0 flex-1">
                @if($audioArtist !== '')
                    <p class="truncate text-sm text-on-secondary">{{ $audioArtist }}</p>
                @endif
                @if($audioUrl)
                    <audio controls preload="none" class="mt-2 min-w-0 w-full max-w-full" aria-label="Pemutar audio {{ $audioTitle }}" @if(! empty($config['autoplay'])) autoplay @endif @if(! empty($config['loop'])) loop @endif>
                        <source src="{{ $audioUrl }}">
                        Peramban Anda tidak mendukung pemutar audio.
                    </audio>
                @else
                    <p class="text-sm text-on-secondary/80">Audio belum tersedia.</p>
                @endif
            </div>
        </div>
    </div>
@else
    <section class="section" data-section-type="audio">
        <div class="container-page">
            @if(! $audioUrl)
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada audio yang dipublikasikan.', 'emptyIcon' => 'music'])
            @else
                <div class="{{ $audioCardClass }}">
                    @if($audioCover)
                        <img src="{{ $audioCover }}" alt="" class="size-24 shrink-0 self-center rounded-xl bg-slate-100 object-cover sm:size-28 sm:self-auto" loading="lazy">
                    @else
                        <span class="flex size-24 shrink-0 items-center justify-center self-center rounded-xl bg-primary/10 text-primary-ink sm:size-28 sm:self-auto">
                            @include('themes.dlhk.components.icon', ['name' => 'music', 'class' => 'size-10'])
                        </span>
                    @endif
                    <div class="min-w-0 flex-1">
                        @if(filled($config['subtitle'] ?? null))
                            <span class="badge mb-2">{{ $config['subtitle'] }}</span>
                        @endif
                        <h2 class="break-words text-xl font-bold leading-tight tracking-tight text-slate-900 sm:text-2xl">{{ $audioTitle }}</h2>
                        @if($audioArtist !== '')
                            <p class="mt-1 text-sm text-slate-500">{{ $audioArtist }}</p>
                        @endif
                        @if(filled($config['description'] ?? null))
                            <p class="mt-2 break-words text-sm leading-relaxed text-slate-600 sm:text-base">{{ $config['description'] }}</p>
                        @endif
                        <audio controls preload="none" class="mt-4 min-w-0 w-full max-w-full" aria-label="Pemutar audio {{ $audioTitle }}" @if(! empty($config['autoplay'])) autoplay @endif @if(! empty($config['loop'])) loop @endif>
                            <source src="{{ $audioUrl }}">
                            Peramban Anda tidak mendukung pemutar audio.
                        </audio>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endif
