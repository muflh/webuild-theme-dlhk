{{--
    Halaman statis (/p/{slug}). Variabel: $page (title, excerpt, content, featured_image_url, sections, comments_enabled).
    Juga dipakai core untuk beranda buatan page builder ($is_homepage): tanpa breadcrumb dan judul halaman.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $staticPage = $page ?? $content ?? null;
    $staticHasSections = collect(data_get($staticPage, 'sections') ?? [])->isNotEmpty();
    $staticIsHomepage = (bool) ($is_homepage ?? false) || (bool) data_get($staticPage, 'is_homepage');
    $staticTitle = data_get($staticPage, 'title', 'Halaman');
    $staticImage = data_get($staticPage, 'featured_image_url');
    $staticBody = data_get($staticPage, 'content');
@endphp

@section('content')
    @unless($staticIsHomepage)
        @include('themes.dlhk.components.page-header', [
            'title' => $staticTitle,
            'subtitle' => data_get($staticPage, 'excerpt'),
            'breadcrumbs' => [['label' => $staticTitle]],
        ])
    @endunless

    @if($staticHasSections)
        @include('themes.dlhk.components.page-builder', ['page' => $staticPage, 'is_homepage' => $staticIsHomepage])
    @endif

    @if(! $staticHasSections || data_get($staticPage, 'comments_enabled'))
        <div class="container-page py-12">
            <div class="mx-auto max-w-3xl">
                @if(! $staticHasSections)
                    @if($staticImage)
                        <div class="mb-8 overflow-hidden rounded-xl bg-slate-100">
                            <img src="{{ $staticImage }}" alt="{{ $staticTitle }}" loading="lazy" class="aspect-video w-full object-cover">
                        </div>
                    @endif
                    @if(filled($staticBody))
                        <div class="prose-content break-words">{!! $staticBody !!}</div>
                    @else
                        @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Halaman ini belum memiliki konten.', 'emptyIcon' => 'file'])
                    @endif
                @endif
                @if(data_get($staticPage, 'comments_enabled'))
                    @include('themes.dlhk.components.comments', ['config' => [], 'commentable' => $staticPage, 'commentableType' => 'page'])
                @endif
            </div>
        </div>
    @endif
@endsection
