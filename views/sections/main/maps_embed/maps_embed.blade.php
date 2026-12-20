{{--
    Peta lokasi (Google Maps embed).
    Pengaturan: title, subtitle, embed_url atau map_embed_url (boleh berupa kode <iframe>), layout_orientation (vertical|horizontal).
    Tanpa URL, peta dicari otomatis dari alamat instansi.
--}}
@php
    $mapAddress = data_get($address ?? null, 'full_address') ?: data_get($profile ?? null, 'address');
    $mapRaw = $config['embed_url'] ?? $config['map_embed_url'] ?? '';
    $mapSrc = preg_match('/src=["\']([^"\']+)["\']/', $mapRaw, $mapMatch) ? $mapMatch[1] : $mapRaw;
    if (! $mapSrc && $mapAddress) {
        $mapSrc = 'https://maps.google.com/maps?q=' . urlencode($mapAddress) . '&output=embed';
    }
@endphp
@if(($inFooter ?? false) && $mapSrc)
    <div>
        @if(filled($config['title'] ?? null))
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $config['title'] }}</h2>
        @endif
        <div class="overflow-hidden rounded-xl border border-on-secondary/15 bg-slate-100">
            <iframe src="{{ $mapSrc }}" title="Peta lokasi" class="aspect-video w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
    </div>
@elseif(! ($inFooter ?? false))
    @php($mapHorizontal = ($config['layout_orientation'] ?? 'horizontal') === 'horizontal')
    <section class="section" data-section-type="maps_embed">
        <div class="container-page {{ $mapHorizontal ? 'grid items-center gap-10 lg:grid-cols-3' : '' }}">
            <div>
                @include('themes.dlhk.components.section-heading', [
                    'title' => $config['title'] ?? 'Lokasi Kami',
                    'subtitle' => $config['subtitle'] ?? $mapAddress,
                ])
            </div>
            <div class="{{ $mapHorizontal ? 'lg:col-span-2' : '' }}">
                @if($mapSrc)
                    <iframe src="{{ $mapSrc }}" title="Peta lokasi" class="aspect-video w-full rounded-2xl border border-slate-200" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                @else
                    @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Atur URL peta atau alamat instansi.', 'emptyIcon' => 'map-pin'])
                @endif
            </div>
        </div>
    </section>
@endif
