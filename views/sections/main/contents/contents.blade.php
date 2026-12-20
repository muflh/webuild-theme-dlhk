{{--
    Daftar berita/artikel terbaru dari $allContents.
    Varian (config.layout_variant): grid | list | featured_list.
    Pengaturan: title, subtitle, content_type (all|news|article), category_id, limit, button_text, button_url, sort_by, columns.
--}}
@php
    $contentsVariant = $config['layout_variant'] ?? $variant ?? 'grid';
    $contentsVariant = in_array($contentsVariant, ['grid', 'list', 'featured_list'], true) ? $contentsVariant : 'grid';
    $contentsType = $config['content_type'] ?? 'all';
    $contentsItems = collect(($allContents ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $allContents->items() : ($allContents ?? []))
        ->when($contentsType !== 'all', fn ($items) => $items->filter(function ($item) use ($contentsType) {
            $type = data_get($item, 'type');

            return (is_object($type) ? ($type->value ?? null) : $type) === $contentsType;
        }))
        ->when(! empty($config['category_id']), fn ($items) => $items->filter(fn ($item) => (string) data_get($item, 'category.id', data_get($item, 'category_id')) === (string) $config['category_id']))
        ->when(($config['sort_by'] ?? 'latest') === 'popular', fn ($items) => $items->sortByDesc(fn ($item) => (int) data_get($item, 'views_count', 0)))
        ->take((int) ($config['limit'] ?? 6))
        ->values();
    $contentsAllUrl = $config['button_url'] ?? ($contentsType === 'article' ? route('public.articles.index') : route('public.news.index'));
    $contentsNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $contentsGridClass = match ((string) ($config['columns'] ?? '3')) {
        '2' => 'sm:grid-cols-2',
        '4' => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($config['title'] ?? null))
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $config['title'] }}</h2>
        @endif
        @if($contentsItems->isEmpty())
            <p class="text-sm text-on-secondary/80">Belum ada berita yang diterbitkan.</p>
        @else
            <div class="space-y-3">
                @foreach($contentsItems as $contentItem)
                    @include('themes.dlhk.components.content-card', ['item' => $contentItem, 'cardVariant' => 'compact'])
                @endforeach
            </div>
        @endif
    </div>
@else
    <section class="section" data-section-type="contents" id="berita">
        <div class="container-page">
            @include('themes.dlhk.components.section-heading', [
                'title' => $config['title'] ?? 'Berita & Informasi Terbaru',
                'subtitle' => $config['subtitle'] ?? 'Kabar resmi seputar kegiatan, kebijakan, dan layanan instansi.',
                'headingActionText' => $config['button_text'] ?? 'Lihat semua',
                'headingActionUrl' => $contentsAllUrl,
            ])

            @if($contentsItems->isEmpty())
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada berita yang diterbitkan.', 'emptyIcon' => 'megaphone'])
            @elseif($contentsVariant === 'featured_list')
                @if($contentsItems->count() === 1)
                    <div class="mx-auto max-w-2xl">
                        @include('themes.dlhk.components.content-card', ['item' => $contentsItems->first(), 'cardVariant' => 'grid'])
                    </div>
                @else
                    <div class="grid gap-6 lg:grid-cols-5">
                        <div class="lg:col-span-3">
                            @include('themes.dlhk.components.content-card', ['item' => $contentsItems->first(), 'cardVariant' => 'grid'])
                        </div>
                        <div class="card divide-y divide-slate-100 p-5 lg:col-span-2 sm:p-6">
                            @foreach($contentsItems->skip(1) as $contentItem)
                                <div class="py-4 first:pt-0 last:pb-0">
                                    @include('themes.dlhk.components.content-card', ['item' => $contentItem, 'cardVariant' => 'compact'])
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @elseif($contentsVariant === 'list')
                <div class="space-y-4">
                    @foreach($contentsItems as $contentItem)
                        @include('themes.dlhk.components.content-card', ['item' => $contentItem, 'cardVariant' => 'list'])
                    @endforeach
                </div>
            @else
                <div class="grid gap-6 {{ $contentsNarrow ? '' : $contentsGridClass }}">
                    @foreach($contentsItems as $contentItem)
                        @include('themes.dlhk.components.content-card', ['item' => $contentItem, 'cardVariant' => 'grid'])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
