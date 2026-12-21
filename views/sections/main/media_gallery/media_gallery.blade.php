{{--
    Galeri foto & video dari $mediaItems.
    Varian (config.layout_variant): asymmetric_grid | marquee.
    Pengaturan: title, subtitle, media_type (all|image|video), category_id, limit, show_filter_tabs, layout_direction.
--}}
@php
    $galleryVariant = $config['layout_variant'] ?? $variant ?? 'asymmetric_grid';
    $galleryVariant = in_array($galleryVariant, ['asymmetric_grid', 'marquee'], true) ? $galleryVariant : 'asymmetric_grid';
    $galleryType = $config['media_type'] ?? 'all';
    $galleryItems = collect(($mediaItems ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $mediaItems->items() : ($mediaItems ?? []))
        ->when($galleryType !== 'all', fn ($items) => $items->filter(function ($mediaItem) use ($galleryType) {
            $mediaType = data_get($mediaItem, 'type');

            if ($galleryType === 'photo') {
                return in_array($mediaType, ['image', 'photo'], true);
            }

            return $mediaType === $galleryType;
        }))
        ->when(! empty($config['category_id']), fn ($items) => $items->filter(fn ($m) => (string) data_get($m, 'category_id') === (string) $config['category_id']))
        ->take((int) ($config['limit'] ?? 8))
        ->values();
    $galleryCategories = $galleryItems->map(fn ($m) => data_get($m, 'category'))->filter()->unique(fn ($c) => data_get($c, 'id'))->values();
    $galleryShowTabs = filter_var($config['show_filter_tabs'] ?? true, FILTER_VALIDATE_BOOL) && $galleryCategories->count() > 1 && $galleryVariant !== 'marquee';
    $galleryThumb = fn ($m) => data_get($m, 'thumbnail_url') ?? data_get($m, 'image_url') ?? data_get($m, 'file_url') ?? data_get($m, 'media_url');
    $galleryLink = fn ($m) => data_get($m, 'embed_url') ?? data_get($m, 'external_url') ?? data_get($m, 'media_url') ?? data_get($m, 'file_url') ?? data_get($m, 'image_url') ?? '#';
    $galleryNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $galleryReverse = in_array($config['layout_direction'] ?? 'left', ['right', 'rtl', 'right_to_left'], true);
    $galleryCount = $galleryItems->count();
    $galleryFeatureFirst = $galleryCount === 3 || $galleryCount >= 5;
    $gallerySmallCount = max(0, $galleryCount - 1);
    $galleryMdRemainder = 0;
    if ($galleryFeatureFirst) {
        if ($gallerySmallCount === 3) {
            $galleryMdRemainder = 1;
        } elseif ($gallerySmallCount > 4) {
            $galleryMdRemainder = ($gallerySmallCount - 4) % 4;
        }
    }
    $galleryMobileRemainder = $galleryFeatureFirst ? $gallerySmallCount % 2 : 0;
@endphp
<section class="section" data-section-type="media_gallery" id="galeri">
    <div class="container-page" data-filter-group>
        @include('themes.dlhk.components.section-heading', [
            'title' => $config['title'] ?? 'Galeri Kegiatan',
            'subtitle' => $config['subtitle'] ?? 'Dokumentasi foto dan video kegiatan instansi.',
            'headingActionText' => 'Lihat galeri',
            'headingActionUrl' => route('public.media.index'),
        ])

        @if($galleryShowTabs)
            <div class="filter-tabs relative mb-6 flex flex-wrap gap-2">
                <span class="filter-indicator" data-filter-indicator aria-hidden="true"></span>
                <button type="button" data-filter="all" aria-pressed="true" class="btn btn-sm btn-ghost relative z-10 aria-pressed:bg-transparent aria-pressed:text-on-primary aria-pressed:hover:bg-transparent">Semua</button>
                @foreach($galleryCategories as $galleryCategory)
                    <button type="button" data-filter="{{ data_get($galleryCategory, 'id') }}" aria-pressed="false" class="btn btn-sm btn-ghost relative z-10 aria-pressed:bg-transparent aria-pressed:text-on-primary aria-pressed:hover:bg-transparent">{{ data_get($galleryCategory, 'name') }}</button>
                @endforeach
            </div>
        @endif

        @if($galleryItems->isEmpty())
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada dokumentasi.', 'emptyIcon' => 'image'])
        @elseif($galleryVariant === 'marquee')
            <div class="overflow-hidden">
                <div class="flex w-max animate-marquee gap-4 hover:[animation-play-state:paused] {{ $galleryReverse ? '[animation-direction:reverse]' : '' }}">
                    @foreach([1, 2] as $loopCopy)
                        @foreach($galleryItems as $mediaItem)
                            <a href="{{ $galleryLink($mediaItem) }}" target="_blank" rel="noopener" class="block w-64 shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-72" @if($loopCopy === 2) aria-hidden="true" tabindex="-1" @endif>
                                <img src="{{ $galleryThumb($mediaItem) }}" alt="{{ data_get($mediaItem, 'title') }}" class="aspect-[4/3] w-full object-cover" loading="lazy">
                            </a>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @else
            <div class="grid auto-rows-44 grid-cols-2 gap-3 sm:gap-4 {{ $galleryNarrow ? '' : 'md:grid-cols-4' }}">
                @foreach($galleryItems as $mediaItem)
                    @php
                        $gallerySpanClass = '';
                        if ($galleryCount === 1) {
                            $gallerySpanClass = 'col-span-2 md:col-span-4';
                        } elseif ($galleryCount === 2) {
                            $gallerySpanClass = 'md:col-span-2';
                        } elseif ($galleryFeatureFirst && $loop->first) {
                            $gallerySpanClass = 'col-span-2 row-span-2';
                        } elseif ($galleryFeatureFirst) {
                            $galleryIsLast = $loop->last;
                            $galleryIsSecondLast = $loop->remaining === 1;
                            if ($galleryMdRemainder === 1 && $galleryIsLast) {
                                $gallerySpanClass = 'md:col-span-4';
                            } elseif ($galleryMdRemainder === 2 && ($galleryIsLast || $galleryIsSecondLast)) {
                                $gallerySpanClass = 'md:col-span-2';
                            } elseif ($galleryMdRemainder === 3 && $galleryIsLast) {
                                $gallerySpanClass = 'md:col-span-2';
                            }
                            if ($galleryMobileRemainder === 1 && $galleryIsLast) {
                                $gallerySpanClass .= ' col-span-2';
                            }
                        }
                    @endphp
                    <a href="{{ $galleryLink($mediaItem) }}" target="_blank" rel="noopener" data-filter-item="{{ data_get($mediaItem, 'category.id', data_get($mediaItem, 'category_id')) }}"
                       class="group relative overflow-hidden rounded-xl bg-slate-100 {{ $gallerySpanClass }}">
                        @if($galleryThumb($mediaItem))
                            <img src="{{ $galleryThumb($mediaItem) }}" alt="{{ data_get($mediaItem, 'title') }}" class="size-full object-cover transition duration-300 group-hover:scale-105" loading="lazy">
                        @else
                            <span class="flex size-full items-center justify-center text-slate-400">
                                @include('themes.dlhk.components.icon', ['name' => 'image', 'class' => 'size-8'])
                            </span>
                        @endif
                        <span class="absolute inset-x-0 bottom-0 block bg-slate-900/80 p-3 opacity-0 transition group-hover:opacity-100 group-focus-visible:opacity-100">
                            <span class="line-clamp-2 block text-sm font-medium leading-snug text-white">{{ data_get($mediaItem, 'title') }}</span>
                        </span>
                        @if(data_get($mediaItem, 'type') === 'video')
                            <span class="absolute left-1/2 top-1/2 flex size-12 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full bg-white text-primary-ink">
                                @include('themes.dlhk.components.icon', ['name' => 'play', 'class' => 'size-5'])
                            </span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>
