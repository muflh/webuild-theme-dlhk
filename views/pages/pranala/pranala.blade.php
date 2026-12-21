{{-- Daftar pranala/tautan (/f/pranala, /f/links). Variabel: $links, $search, $pageSettings, $subtitle. --}}
@extends('themes.dlhk.layouts.public')

@php
    $pranalaPageTitle = $pageSettings['title'] ?? 'Tautan Terkait';
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', ['title' => $pranalaPageTitle, 'subtitle' => $subtitle ?? ($pageSettings['subtitle'] ?? null), 'breadcrumbs' => [['label' => $pranalaPageTitle]]])

    <div class="container-page py-10">
        <form method="GET" class="mb-8 flex gap-2 sm:max-w-md">
            <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari tautan..." class="form-input min-w-0 flex-1" aria-label="Cari tautan">
            <button type="submit" class="btn btn-primary shrink-0">Cari</button>
        </form>
        @if(count($links ?? []) === 0)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Tautan tidak ditemukan.', 'emptyIcon' => 'link'])
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($links as $linkItem)
                    @include('themes.dlhk.components.link-card', ['linkItem' => $linkItem])
                @endforeach
            </div>
            @if(method_exists($links, 'links'))
                {{ $links->links('themes.dlhk.components.pagination') }}
            @endif
        @endif
    </div>
@endsection
