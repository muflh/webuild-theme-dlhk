{{--
    Indeks berita/artikel (/news, /article, /f/{feature}).
    Variabel: $feature, $contents (paginator), $featuredContents, $availableCategories, $pageSettings, $layoutVariant (grid|list).
--}}
@extends('themes.dlhk.layouts.public')

@php
    $indexTitle = $pageSettings['title'] ?? data_get($feature ?? null, 'name', 'Berita');
    $indexVariant = request('layout', $layoutVariant ?? ($pageSettings['default_variant'] ?? 'grid'));
    $indexVariant = in_array($indexVariant, ['grid', 'list'], true) ? $indexVariant : 'grid';
    $indexHasItems = $contents instanceof \Illuminate\Support\Collection
        ? $contents->isNotEmpty()
        : count($contents ?? []) > 0;
    $indexCategoryFilters = collect($availableCategories ?? []);
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => $indexTitle,
        'subtitle' => $pageSettings['subtitle'] ?? data_get($feature ?? null, 'description'),
        'breadcrumbs' => [['label' => $indexTitle]],
    ])

    <div class="container-page py-10">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <nav aria-label="Filter kategori" class="flex flex-wrap gap-2">
                <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}"
                   class="btn btn-sm min-h-10 {{ request('category') ? 'btn-ghost' : 'btn-secondary' }}"
                   @if(! request('category')) aria-current="page" data-category-pill @endif>Semua</a>
                @foreach($indexCategoryFilters as $indexCategory)
                    @php($indexCategorySlug = data_get($indexCategory, 'slug'))
                    <a href="{{ request()->fullUrlWithQuery(['category' => $indexCategorySlug, 'page' => null]) }}"
                       class="btn btn-sm min-h-10 {{ request('category') === $indexCategorySlug ? 'btn-secondary' : 'btn-ghost' }}"
                       @if(request('category') === $indexCategorySlug) aria-current="page" data-category-pill @endif>{{ data_get($indexCategory, 'name') }}</a>
                @endforeach
            </nav>
            <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-center">
                <form method="GET" class="flex min-w-0 flex-1 gap-2 sm:flex-none">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if(request('layout'))
                        <input type="hidden" name="layout" value="{{ $indexVariant }}">
                    @endif
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari {{ mb_strtolower($indexTitle) }}..." class="form-input min-w-0 sm:w-64" aria-label="Cari {{ $indexTitle }}">
                    <button type="submit" class="btn btn-outline shrink-0" aria-label="Cari">
                        @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
                    </button>
                </form>
                <div class="flex shrink-0 gap-2" role="group" aria-label="Tampilan daftar">
                    <a href="{{ request()->fullUrlWithQuery(['layout' => 'grid', 'page' => null]) }}"
                       class="btn btn-sm min-h-11 min-w-11 justify-center {{ $indexVariant === 'grid' ? 'btn-secondary' : 'btn-ghost' }}"
                       aria-label="Tampilan grid" @if($indexVariant === 'grid') aria-current="true" @endif>
                        @include('themes.dlhk.components.icon', ['name' => 'grid', 'class' => 'size-4'])
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['layout' => 'list', 'page' => null]) }}"
                       class="btn btn-sm min-h-11 min-w-11 justify-center {{ $indexVariant === 'list' ? 'btn-secondary' : 'btn-ghost' }}"
                       aria-label="Tampilan daftar" @if($indexVariant === 'list') aria-current="true" @endif>
                        @include('themes.dlhk.components.icon', ['name' => 'list', 'class' => 'size-4'])
                    </a>
                </div>
            </div>
        </div>

        @if(! $indexHasItems)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada konten yang sesuai.', 'emptyIcon' => 'megaphone'])
        @else
            <div class="{{ $indexVariant === 'list' ? 'space-y-4' : 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3' }}">
                @foreach($contents as $indexItem)
                    @include('themes.dlhk.components.content-card', ['item' => $indexItem, 'cardVariant' => $indexVariant === 'list' ? 'list' : 'grid', 'cardType' => request()->routeIs('public.news.*') ? 'news' : 'article'])
                @endforeach
            </div>
            @if(method_exists($contents, 'links'))
                {{ $contents->links('themes.dlhk.components.pagination') }}
            @endif
        @endif
    </div>
@endsection
