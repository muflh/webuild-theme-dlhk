{{--
    Detail konten dinamis.
    Variabel: $content (title, thumbnail_url, attribute_values, published_at), $category (name, slug, attributes: key, label, type),
    $relatedContents, $comments.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $dynamicValues = (array) (data_get($content, 'attribute_values') ?? []);
    $dynamicAttributes = collect(data_get($category ?? null, 'attributes') ?? data_get($content, 'category.attributes') ?? [])
        ->filter(fn ($attr) => filled($dynamicValues[data_get($attr, 'key')] ?? null));
    $dynamicImage = data_get($content, 'thumbnail_url');
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => data_get($content, 'title'),
        'subtitle' => null,
        'breadcrumbs' => array_values(array_filter([
            ['label' => 'Katalog', 'url' => route('public.dynamic-content.index')],
            data_get($category ?? null, 'slug') ? ['label' => data_get($category, 'name'), 'url' => route('public.dynamic-category.show', data_get($category, 'slug'))] : null,
        ])),
    ])

    <div class="container-page grid gap-10 py-10 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            @if($dynamicImage)
                <div class="overflow-hidden rounded-xl bg-slate-100">
                    <img src="{{ $dynamicImage }}" alt="{{ data_get($content, 'title') }}" loading="lazy" class="aspect-video w-full object-cover">
                </div>
            @endif
            <dl class="grid gap-4 sm:grid-cols-2">
                @forelse($dynamicAttributes as $attr)
                    @php
                        $attrType = data_get($attr, 'type');
                        $attrType = is_object($attrType) ? ($attrType->value ?? null) : $attrType;
                        $attrValue = $dynamicValues[data_get($attr, 'key')];
                        $attrUrl = in_array($attrType, ['image', 'audio', 'file'], true) && is_object($content) && method_exists($content, $attrType === 'audio' ? 'getAudioUrl' : 'getImageUrl')
                            ? $content->{$attrType === 'audio' ? 'getAudioUrl' : 'getImageUrl'}(data_get($attr, 'key'))
                            : (is_string($attrValue) ? $attrValue : null);
                    @endphp
                    <div class="card min-w-0 p-4 {{ $attrType === 'richtext' ? 'sm:col-span-2' : '' }}">
                        <dt class="text-xs font-medium uppercase tracking-wide text-slate-500">{{ data_get($attr, 'label') }}</dt>
                        <dd class="mt-1 break-words text-slate-900">
                            @if($attrType === 'richtext')
                                <div class="prose-content">{!! $attrValue !!}</div>
                            @elseif($attrType === 'image' && $attrUrl)
                                <img src="{{ $attrUrl }}" alt="{{ data_get($attr, 'label') }}" loading="lazy" class="mt-1 h-auto max-h-48 max-w-full rounded-lg object-contain">
                            @elseif($attrType === 'audio' && $attrUrl)
                                <audio controls src="{{ $attrUrl }}" class="mt-1 w-full"></audio>
                            @elseif(is_array($attrValue))
                                {{ implode(', ', $attrValue) }}
                            @else
                                {{ $attrValue }}
                            @endif
                        </dd>
                    </div>
                @empty
                    <div class="sm:col-span-2">
                        @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Tidak ada rincian tambahan.', 'emptyIcon' => 'layers'])
                    </div>
                @endforelse
            </dl>
            @include('themes.dlhk.components.comments', ['config' => [], 'commentable' => $content, 'commentableType' => 'dynamic-content'])
        </div>

        @if(collect($relatedContents ?? [])->isNotEmpty())
            <aside class="min-w-0 space-y-4">
                <h2 class="text-lg font-semibold text-slate-900">Lainnya</h2>
                @foreach(collect($relatedContents)->take(5) as $relatedItem)
                    @include('themes.dlhk.components.dynamic-card', ['dynamicItem' => $relatedItem])
                @endforeach
            </aside>
        @endif
    </div>
@endsection
