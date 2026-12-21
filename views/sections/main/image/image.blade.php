{{--
    Gambar tunggal.
    Pengaturan: title, image_url, alt, caption, link_url, open_in_new_tab, aspect_ratio (auto|16:9|4:3|1:1|21:9),
    alignment (left|center|right), layout_orientation (vertical|horizontal).
--}}
@php
    $imageSrc = $config['image_url'] ?? null;
    $imageAspect = match ($config['aspect_ratio'] ?? 'auto') {
        '16:9' => 'aspect-video object-cover',
        '4:3' => 'aspect-[4/3] object-cover',
        '1:1' => 'aspect-square object-cover',
        '21:9' => 'aspect-[21/9] object-cover',
        default => 'h-auto',
    };
    $imageAlignment = in_array($config['alignment'] ?? 'center', ['left', 'center', 'right'], true) ? ($config['alignment'] ?? 'center') : 'center';
    $imageAlign = match ($imageAlignment) {
        'left' => 'mr-auto',
        'right' => 'ml-auto',
        default => 'mx-auto',
    };
    $imageCaptionAlign = match ($imageAlignment) {
        'left' => 'text-left',
        'right' => 'text-right',
        default => 'text-center',
    };
    $imageHorizontal = ($config['layout_orientation'] ?? 'vertical') === 'horizontal';
    $imageTitle = $config['title'] ?? null;
    $imageCaption = $config['caption'] ?? null;
    $imageAlt = $config['alt'] ?? ($imageCaption ?? '');
    $imageLink = $config['link_url'] ?? null;
@endphp
<section class="section" data-section-type="image">
    <div class="container-page">
        <figure class="{{ $imageAlign }} max-w-5xl">
            @if($imageHorizontal && (filled($imageTitle) || filled($imageCaption)))
                <div class="grid items-center gap-6 md:grid-cols-12">
                    <div class="min-w-0 md:col-span-8">
                        @if($imageSrc)
                            @if($imageLink)<a href="{{ $imageLink }}" @if(! empty($config['open_in_new_tab'])) target="_blank" rel="noopener noreferrer" @endif class="block">@endif
                            <div class="overflow-hidden rounded-xl bg-slate-100">
                                <img src="{{ $imageSrc }}" alt="{{ $imageAlt }}" class="w-full {{ $imageAspect }}" loading="lazy">
                            </div>
                            @if($imageLink)</a>@endif
                        @else
                            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada gambar yang dipublikasikan.', 'emptyIcon' => 'image'])
                        @endif
                    </div>
                    <div class="min-w-0 md:col-span-4">
                        @if(filled($imageTitle))
                            <h2 class="break-words text-xl font-bold leading-tight tracking-tight text-slate-900 sm:text-2xl">{{ $imageTitle }}</h2>
                        @endif
                        @if(filled($imageCaption))
                            <figcaption class="mt-2 break-words text-sm leading-relaxed text-slate-600">{{ $imageCaption }}</figcaption>
                        @endif
                    </div>
                </div>
            @else
                @if(filled($imageTitle))
                    <h2 class="mb-4 break-words text-2xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">{{ $imageTitle }}</h2>
                @endif
                @if($imageSrc)
                    @if($imageLink)<a href="{{ $imageLink }}" @if(! empty($config['open_in_new_tab'])) target="_blank" rel="noopener noreferrer" @endif class="block">@endif
                    <div class="overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ $imageSrc }}" alt="{{ $imageAlt }}" class="w-full {{ $imageAspect }}" loading="lazy">
                    </div>
                    @if($imageLink)</a>@endif
                @else
                    @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada gambar yang dipublikasikan.', 'emptyIcon' => 'image'])
                @endif
                @if(filled($imageCaption))
                    <figcaption class="mt-3 {{ $imageCaptionAlign }} break-words text-sm text-slate-500">{{ $imageCaption }}</figcaption>
                @endif
            @endif
        </figure>
    </div>
</section>
