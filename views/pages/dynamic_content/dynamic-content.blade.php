{{--
    Indeks konten dinamis / katalog (/f/catalog).
    Variabel: $contents (paginator), $categories, $selectedCategory, $search, $pageSettings, $layoutVariant.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $catalogTitle = data_get($selectedCategory ?? null, 'name') ?? ($pageSettings['title'] ?? 'Katalog Informasi');
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => $catalogTitle,
        'subtitle' => data_get($selectedCategory ?? null, 'description') ?? ($pageSettings['subtitle'] ?? null),
        'breadcrumbs' => [['label' => $catalogTitle]],
    ])

    <div class="container-page py-10">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('public.dynamic-content.index') }}" class="btn btn-sm {{ empty($selectedCategory) ? 'btn-primary' : 'btn-ghost' }}">Semua</a>
                @foreach(($categories ?? []) as $catalogCategory)
                    <a href="{{ route('public.dynamic-category.show', data_get($catalogCategory, 'slug')) }}"
                       class="btn btn-sm {{ data_get($selectedCategory ?? null, 'id') == data_get($catalogCategory, 'id') ? 'btn-primary' : 'btn-ghost' }}">{{ data_get($catalogCategory, 'name') }}</a>
                @endforeach
            </div>
            <form method="GET" class="flex min-w-0 gap-2 md:w-64 md:shrink-0">
                <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari..." class="form-input min-w-0 flex-1" aria-label="Cari">
                <button type="submit" class="btn btn-outline shrink-0" aria-label="Cari">
                    @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
                </button>
            </form>
        </div>

        @if(count($contents ?? []) === 0)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada data.', 'emptyIcon' => 'layers'])
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($contents as $catalogItem)
                    @include('themes.dlhk.components.dynamic-card', ['dynamicItem' => $catalogItem])
                @endforeach
            </div>
            @if(method_exists($contents, 'links'))
                {{ $contents->links('themes.dlhk.components.pagination') }}
            @endif
        @endif
    </div>
@endsection
