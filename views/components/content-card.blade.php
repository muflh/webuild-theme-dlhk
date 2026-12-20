{{--
    Kartu berita/artikel/halaman.
    Parameter: $item, opsional $cardVariant ('grid'|'list'|'compact'), $cardType ('news'|'article'|'page') bila item tidak membawa type.
--}}
@php
    $itemType = data_get($item, 'type');
    $itemType = is_object($itemType) ? ($itemType->value ?? null) : $itemType;
    $itemType = $itemType ?: ($cardType ?? 'article');
    $itemSlug = data_get($item, 'slug');
    $itemUrl = data_get($item, 'url') ?: ($itemSlug ? match ($itemType) {
        'news' => route('public.news.show', $itemSlug),
        'page' => route('public.pages.show', $itemSlug),
        default => route('public.articles.show', $itemSlug),
    } : '#');
    $itemImage = data_get($item, 'featured_image_url') ?? data_get($item, 'thumbnail_url') ?? data_get($item, 'thumbnail') ?? data_get($item, 'image_url');
    $itemDateRaw = data_get($item, 'published_at') ?? data_get($item, 'created_at');
    $itemDate = $itemDateRaw ? \Illuminate\Support\Carbon::parse($itemDateRaw)->locale('id') : null;
    $itemCategory = data_get($item, 'category.name') ?? data_get(collect(data_get($item, 'categories') ?? [])->first(), 'name');
    $itemExcerpt = data_get($item, 'excerpt') ?? data_get($item, 'summary') ?? \Illuminate\Support\Str::limit(strip_tags((string) data_get($item, 'content')), 140);
    $layout = in_array($cardVariant ?? 'grid', ['grid', 'list', 'compact'], true) ? ($cardVariant ?? 'grid') : 'grid';
    $inFooter = $inFooter ?? false;
@endphp

@if($layout === 'compact')
    <a href="{{ $itemUrl }}" class="group flex items-start gap-3">
        <span class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-lg {{ $inFooter ? 'bg-on-secondary/10 text-on-secondary/60' : 'bg-slate-100 text-slate-400' }}">
            @if($itemImage)
                <img src="{{ $itemImage }}" alt="" loading="lazy" class="size-full object-cover">
            @else
                @include('themes.dlhk.components.icon', ['name' => 'image', 'class' => 'size-6'])
            @endif
        </span>
        <div class="min-w-0 flex-1">
            <h3 class="line-clamp-2 text-sm font-semibold leading-snug {{ $inFooter ? 'text-on-secondary group-hover:underline' : 'text-slate-900 group-hover:text-primary-ink' }}">{{ data_get($item, 'title') }}</h3>
            @if($itemDate)
                <p class="mt-1 text-xs {{ $inFooter ? 'text-on-secondary/75' : 'text-slate-500' }}">{{ $itemDate->translatedFormat('d M Y') }}</p>
            @endif
        </div>
    </a>
@else
    <article data-tilt-card class="card card-hover group flex overflow-hidden {{ $layout === 'list' ? 'flex-col sm:flex-row' : 'flex-col' }}">
        <a href="{{ $itemUrl }}" class="block shrink-0 overflow-hidden bg-slate-100 {{ $layout === 'list' ? 'aspect-video sm:aspect-auto sm:min-h-52 sm:w-64 lg:w-72' : 'aspect-video' }}">
            @if($itemImage)
                <img src="{{ $itemImage }}" alt="{{ data_get($item, 'title') }}" loading="lazy" class="size-full object-cover transition duration-300 group-hover:scale-105">
            @else
                <span class="flex size-full items-center justify-center text-slate-400">
                    @include('themes.dlhk.components.icon', ['name' => 'image', 'class' => 'size-10'])
                </span>
            @endif
        </a>
        <div class="flex min-w-0 flex-1 flex-col p-5 sm:p-6">
            <div class="mb-3 flex flex-wrap items-center gap-x-3 gap-y-2 text-sm text-slate-500">
                @if($itemCategory)
                    <span class="badge">{{ $itemCategory }}</span>
                @endif
                @if($itemDate)
                    <span class="inline-flex items-center gap-1.5">
                        @include('themes.dlhk.components.icon', ['name' => 'calendar', 'class' => 'size-4'])
                        {{ $itemDate->translatedFormat('d M Y') }}
                    </span>
                @endif
            </div>
            <h3 class="line-clamp-2 text-lg font-semibold leading-snug text-slate-900 group-hover:text-primary-ink">
                <a href="{{ $itemUrl }}">{{ data_get($item, 'title') }}</a>
            </h3>
            @if($itemExcerpt)
                <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-slate-600">{{ $itemExcerpt }}</p>
            @endif
            <a href="{{ $itemUrl }}" class="link mt-auto inline-flex items-center gap-1.5 self-start pt-4 text-sm">
                Baca selengkapnya
                @include('themes.dlhk.components.icon', ['name' => 'arrow-right', 'class' => 'size-4'])
            </a>
        </div>
    </article>
@endif
