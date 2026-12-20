{{--
    Daftar dokumen terbaru dari $documents.
    Varian (config.layout_variant): grid | list. Pengaturan: title, subtitle, category_id, limit, columns.
--}}
@php
    $docsVariant = $config['layout_variant'] ?? $variant ?? 'grid';
    $docsVariant = in_array($docsVariant, ['grid', 'list'], true) ? $docsVariant : 'grid';
    $docsItems = collect(($documents ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $documents->items() : ($documents ?? []))
        ->when(! empty($config['category_id']), fn ($items) => $items->filter(fn ($doc) => (string) data_get($doc, 'category_id', data_get($doc, 'category.id')) === (string) $config['category_id']))
        ->take((int) ($config['limit'] ?? 6))
        ->values();
    $docsTitle = $config['title'] ?? 'Dokumen Publik';
    $docsSubtitle = $config['subtitle'] ?? 'Regulasi, laporan, dan dokumen resmi yang dapat diunduh.';
    $docsNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $docsGridClass = match ((string) ($config['columns'] ?? '2')) {
        '3' => 'sm:grid-cols-2 lg:grid-cols-3',
        default => 'sm:grid-cols-2',
    };
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($docsTitle))
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $docsTitle }}</h2>
        @endif
        @if($docsItems->isEmpty())
            <p class="text-sm text-on-secondary/80">Belum ada dokumen yang dipublikasikan.</p>
        @else
            <ul class="space-y-1">
                @foreach($docsItems as $docItem)
                    <li>
                        <a href="{{ data_get($docItem, 'slug') ? route('public.documents.show', data_get($docItem, 'slug')) : '#' }}" class="inline-flex min-h-10 items-start gap-2 text-on-secondary hover:underline">
                            @include('themes.dlhk.components.icon', ['name' => 'file', 'class' => 'mt-0.5 size-4 shrink-0'])
                            <span class="line-clamp-2 min-w-0">{{ data_get($docItem, 'title') }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@else
    <section class="section section-muted" data-section-type="documents" id="dokumen">
        <div class="container-page">
            @include('themes.dlhk.components.section-heading', [
                'title' => $docsTitle,
                'subtitle' => $docsSubtitle,
                'headingActionText' => 'Semua dokumen',
                'headingActionUrl' => route('public.documents.index'),
            ])
            @if($docsItems->isEmpty())
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada dokumen yang dipublikasikan.', 'emptyIcon' => 'file'])
            @else
                <div class="grid gap-4 sm:gap-6 {{ $docsVariant === 'list' || $docsNarrow ? '' : $docsGridClass }}">
                    @foreach($docsItems as $docItem)
                        @include('themes.dlhk.components.document-item', ['document' => $docItem, 'docVariant' => $docsVariant])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
