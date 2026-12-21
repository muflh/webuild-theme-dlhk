{{--
    Daftar peta tematik (WebGIS) dari $geoMaps.
    Pengaturan: title, subtitle, badge, limit, show_view_all, button_text, button_url, columns.
--}}
@php
    $geoItems = collect(($geoMaps ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $geoMaps->items() : ($geoMaps ?? []))
        ->when(($config['sort_by'] ?? 'latest') === 'title_asc', fn ($items) => $items->sortBy(fn ($item) => data_get($item, 'title')))
        ->take((int) ($config['limit'] ?? 6))
        ->values();
    $geoTitle = array_key_exists('title', $config) ? $config['title'] : 'Peta & Informasi Geospasial';
    $geoSubtitle = array_key_exists('subtitle', $config) ? $config['subtitle'] : 'Jelajahi peta tematik resmi instansi.';
    $geoNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $geoGridCols = match ((string) ($config['columns'] ?? '3')) {
        '2' => 'sm:grid-cols-2',
        '4' => 'sm:grid-cols-2 lg:grid-cols-4',
        default => 'sm:grid-cols-2 lg:grid-cols-3',
    };
@endphp
<section class="section" data-section-type="geo_map">
    <div class="container-page">
        @include('themes.dlhk.components.section-heading', [
            'title' => $geoTitle,
            'subtitle' => $geoSubtitle,
            'headingBadge' => $config['badge'] ?? null,
            'headingActionText' => ($config['show_view_all'] ?? true) ? ($config['button_text'] ?? 'Semua peta') : null,
            'headingActionUrl' => $config['button_url'] ?? route('public.geo-maps.index'),
        ])
        @if($geoItems->isEmpty())
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada peta yang dipublikasikan.', 'emptyIcon' => 'map'])
        @else
            <div class="grid gap-5 sm:gap-6 {{ $geoNarrow ? '' : $geoGridCols }}">
                @foreach($geoItems as $geoItem)
                    <a href="{{ route('public.geo-maps.show', data_get($geoItem, 'slug')) }}" data-tilt-card class="card card-hover group overflow-hidden">
                        <div class="flex aspect-video items-center justify-center {{ data_get($geoItem, 'thumbnail_url') ? 'bg-slate-100' : 'bg-primary/10 text-primary-ink' }}">
                            @if(data_get($geoItem, 'thumbnail_url'))
                                <img src="{{ data_get($geoItem, 'thumbnail_url') }}" alt="" class="size-full object-cover" loading="lazy">
                            @else
                                @include('themes.dlhk.components.icon', ['name' => 'map', 'class' => 'size-12'])
                            @endif
                        </div>
                        <div class="p-5">
                            <h3 class="line-clamp-2 break-words text-base font-semibold leading-snug text-slate-900 group-hover:text-primary-ink">{{ data_get($geoItem, 'title') }}</h3>
                            @if(filled(data_get($geoItem, 'description')))
                                <p class="mt-1.5 line-clamp-2 break-words text-sm leading-relaxed text-slate-600">{{ data_get($geoItem, 'description') }}</p>
                            @endif
                            <p class="mt-3 flex items-center gap-1.5 text-xs text-slate-500">
                                @include('themes.dlhk.components.icon', ['name' => 'layers', 'class' => 'size-3.5'])
                                {{ collect(data_get($geoItem, 'layers') ?? [])->count() }} layer
                            </p>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
