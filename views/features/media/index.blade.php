{{--
    Galeri media (/media).
    Variabel: $feature, $contents (paginator media), $availableCategories, $currentCategory, $pageSettings.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $mediaIndexTitle = $pageSettings['title'] ?? data_get($feature ?? null, 'name', 'Galeri');
    $mediaHasItems = $contents instanceof \Illuminate\Support\Collection
        ? $contents->isNotEmpty()
        : count($contents ?? []) > 0;
    $mediaCategories = collect($availableCategories ?? []);
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => data_get($currentCategory ?? null, 'name') ?? $mediaIndexTitle,
        'subtitle' => $pageSettings['subtitle'] ?? data_get($feature ?? null, 'description'),
        'breadcrumbs' => array_values(array_filter([
            ['label' => $mediaIndexTitle, 'url' => isset($currentCategory) && $currentCategory ? route('public.media.index') : null],
            isset($currentCategory) && $currentCategory ? ['label' => data_get($currentCategory, 'name')] : null,
        ])),
    ])

    <div class="container-page py-10">
        @if(($pageSettings['show_category_filter'] ?? true) && $mediaCategories->isNotEmpty())
            <nav aria-label="Filter kategori media" class="mb-8 flex flex-wrap gap-2">
                <a href="{{ route('public.media.index') }}" class="btn btn-sm min-h-10 {{ empty($currentCategory) ? 'btn-secondary' : 'btn-ghost' }}" @if(empty($currentCategory)) aria-current="page" data-category-pill @endif>Semua</a>
                @foreach($mediaCategories as $mediaCategory)
                    <a href="{{ route('public.media.category', data_get($mediaCategory, 'slug') ?? data_get($mediaCategory, 'id')) }}"
                       class="btn btn-sm min-h-10 {{ data_get($currentCategory ?? null, 'id') == data_get($mediaCategory, 'id') ? 'btn-secondary' : 'btn-ghost' }}"
                       @if(data_get($currentCategory ?? null, 'id') == data_get($mediaCategory, 'id')) aria-current="page" data-category-pill @endif>{{ data_get($mediaCategory, 'name') }}</a>
                @endforeach
            </nav>
        @endif

        @if(! $mediaHasItems)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada media.', 'emptyIcon' => 'image'])
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($contents as $mediaItem)
                    @php
                        $mediaCardClass = 'card card-hover group overflow-hidden';
                        $mediaThumb = data_get($mediaItem, 'thumbnail_url') ?? data_get($mediaItem, 'image_url') ?? data_get($mediaItem, 'file_url');
                        $mediaHref = data_get($mediaItem, 'embed_url') ?? data_get($mediaItem, 'external_url') ?? data_get($mediaItem, 'media_url') ?? data_get($mediaItem, 'file_url') ?? $mediaThumb;
                        $mediaTitle = data_get($mediaItem, 'title');
                    @endphp
                    @if($mediaHref)
                        <a href="{{ $mediaHref }}" target="_blank" rel="noopener noreferrer" data-tilt-card class="{{ $mediaCardClass }}">
                    @else
                        <div class="{{ $mediaCardClass }}">
                    @endif
                        <div class="relative aspect-[4/3] bg-slate-100">
                            @if($mediaThumb)
                                <img src="{{ $mediaThumb }}" alt="{{ $mediaTitle }}" class="size-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                            @else
                                <span class="flex size-full items-center justify-center text-slate-400">
                                    @include('themes.dlhk.components.icon', ['name' => data_get($mediaItem, 'type') === 'video' ? 'play' : 'image', 'class' => 'size-8'])
                                </span>
                            @endif
                            @if(data_get($mediaItem, 'type') === 'video')
                                <span class="absolute left-1/2 top-1/2 flex size-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-primary-ink shadow-sm">
                                    @include('themes.dlhk.components.icon', ['name' => 'play', 'class' => 'size-5'])
                                </span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="line-clamp-2 break-words text-sm font-semibold leading-snug text-slate-900 {{ $mediaHref ? 'group-hover:text-primary-ink' : '' }}">{{ $mediaTitle }}</h3>
                            @if(data_get($mediaItem, 'created_at'))
                                <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Carbon::parse(data_get($mediaItem, 'created_at'))->locale('id')->translatedFormat('d M Y') }}</p>
                            @endif
                        </div>
                    @if($mediaHref)
                        </a>
                    @else
                        </div>
                    @endif
                @endforeach
            </div>
            @if(method_exists($contents, 'links'))
                {{ $contents->links('themes.dlhk.components.pagination') }}
            @endif
        @endif
    </div>
@endsection
