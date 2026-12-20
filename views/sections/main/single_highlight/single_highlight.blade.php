{{--
    Sorotan satu konten pilihan.
    Pengaturan: content_type (article|news), content_id, custom_title, custom_description, button_text, background_style (white|primary).
--}}
@php
    $highlightPool = collect(($allContents ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $allContents->items() : ($allContents ?? []));
    $highlightItem = (! empty($config['content_id']) ? $highlightPool->firstWhere('id', $config['content_id']) : null) ?? $highlightPool->first();
    $highlightType = data_get($highlightItem, 'type');
    $highlightType = is_object($highlightType) ? ($highlightType->value ?? null) : $highlightType;
    $highlightUrl = data_get($highlightItem, 'slug')
        ? ($highlightType === 'news' ? route('public.news.show', data_get($highlightItem, 'slug')) : route('public.articles.show', data_get($highlightItem, 'slug')))
        : '#';
    $highlightImage = data_get($highlightItem, 'featured_image_url') ?? data_get($highlightItem, 'thumbnail');
    $highlightDescription = $config['custom_description'] ?? data_get($highlightItem, 'summary') ?? data_get($highlightItem, 'excerpt');
    $highlightPrimary = ($config['background_style'] ?? 'white') === 'primary';
    $highlightNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
@endphp
@if($highlightItem)
    <section class="section {{ $highlightPrimary ? 'bg-primary text-on-primary' : 'section-muted' }}" data-section-type="single_highlight">
        <div class="container-page">
            <div class="card grid overflow-hidden {{ $highlightImage && ! $highlightNarrow ? 'md:grid-cols-2' : '' }}">
                @if($highlightImage)
                    <div class="aspect-video overflow-hidden bg-slate-100 {{ $highlightNarrow ? '' : 'md:aspect-auto md:min-h-72' }}">
                        <img src="{{ $highlightImage }}" alt="" class="size-full object-cover" loading="lazy">
                    </div>
                @endif
                <div class="flex flex-col justify-center p-6 sm:p-10">
                    <span class="badge mb-4 self-start">@include('themes.dlhk.components.icon', ['name' => 'star', 'class' => 'size-3.5']) Sorotan</span>
                    <h2 class="text-2xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">{{ $config['custom_title'] ?? data_get($highlightItem, 'title') }}</h2>
                    @if(filled($highlightDescription))
                        <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600">{{ $highlightDescription }}</p>
                    @endif
                    <a href="{{ $highlightUrl }}" class="btn btn-primary mt-6 self-start">
                        {{ ! empty($config['button_text']) ? $config['button_text'] : 'Lihat Selengkapnya' }}
                        @include('themes.dlhk.components.icon', ['name' => 'arrow-right', 'class' => 'size-4'])
                    </a>
                </div>
            </div>
        </div>
    </section>
@endif
