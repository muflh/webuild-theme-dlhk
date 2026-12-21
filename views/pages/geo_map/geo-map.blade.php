{{--
    Peta interaktif (Leaflet). Variabel: $map (title, description, center_lat, center_lng, zoom_level, layers).
    Contoh ini hanya menampilkan peta dasar; tambahkan layer WMS/GeoJSON sesuai $map->layers.
--}}
@extends('themes.dlhk.layouts.public')

@push('head')
    @vite('resources/js/vendor/leaflet.ts')
@endpush

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => data_get($map, 'title', 'Peta'),
        'subtitle' => data_get($map, 'description'),
        'breadcrumbs' => [['label' => 'Peta', 'url' => route('public.geo-maps.index')], ['label' => data_get($map, 'title', 'Peta')]],
    ])

    <div class="container-page grid gap-6 py-10 lg:grid-cols-4">
        <div id="peta" role="region" aria-label="Peta {{ data_get($map, 'title', 'tematik') }}" data-lenis-prevent
             class="isolate h-80 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 sm:h-[60vh] lg:col-span-3 lg:h-[70vh]"
             data-lat="{{ data_get($map, 'center_lat', 0.5435) }}" data-lng="{{ data_get($map, 'center_lng', 123.0568) }}" data-zoom="{{ data_get($map, 'zoom_level', 10) }}"></div>
        <aside class="card h-fit min-w-0 p-5">
            <h2 class="mb-3 text-lg font-semibold text-slate-900">Layer</h2>
            <ul class="space-y-2 text-sm">
                @forelse(data_get($map, 'layers') ?? [] as $mapLayer)
                    <li class="flex items-start gap-2">@include('themes.dlhk.components.icon', ['name' => 'layers', 'class' => 'mt-0.5 size-4 shrink-0 text-primary-ink']) <span class="min-w-0 break-words">{{ data_get($mapLayer, 'name') ?? data_get($mapLayer, 'title') ?? data_get($mapLayer, 'wms_layer_name') }}</span></li>
                @empty
                    <li class="text-slate-500">Tidak ada layer tambahan.</li>
                @endforelse
            </ul>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        window.addEventListener('load', () => {
            const el = document.getElementById('peta');
            if (!el || !window.L) return;
            const map = L.map(el, { scrollWheelZoom: false }).setView([Number(el.dataset.lat), Number(el.dataset.lng)], Number(el.dataset.zoom));
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
        });
    </script>
@endpush
