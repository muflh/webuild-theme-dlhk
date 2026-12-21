{{-- Daftar kategori konten. Variabel: $categories (name, slug, contents_count). --}}
@extends('themes.dlhk.layouts.public')

@section('content')
    @include('themes.dlhk.components.page-header', ['title' => 'Kategori', 'subtitle' => 'Telusuri konten berdasarkan kategori.', 'breadcrumbs' => [['label' => 'Kategori']]])

    <div class="container-page py-10">
        @if(count($categories ?? []) === 0)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada kategori.', 'emptyIcon' => 'layers'])
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($categories as $categoryItem)
                    <a href="{{ route('public.categories.show', data_get($categoryItem, 'slug')) }}" data-tilt-card class="card card-hover flex items-center justify-between gap-3 p-5">
                        <h2 class="min-w-0 break-words text-base font-semibold leading-snug text-slate-900">{{ data_get($categoryItem, 'name') }}</h2>
                        @if(! is_null(data_get($categoryItem, 'contents_count')))
                            <span class="badge shrink-0">{{ data_get($categoryItem, 'contents_count') }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
@endsection
