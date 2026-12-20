{{--
    Kartu informasi dengan gambar dan tombol.
    Pengaturan: title, subtitle, description, image_url, button_text, button_url, open_in_new_tab, hide_border, hide_shadow.
--}}
@php
    $infoBorder = ! empty($config['hide_border']) || ! empty($config['no_border']) ? 'border-0' : '';
    $infoShadow = ! empty($config['hide_shadow']) || ! empty($config['no_shadow']) ? 'shadow-none' : '';
    $infoHasImage = ! empty($config['image_url']);
    $infoNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
@endphp
<section class="section" data-section-type="card_info">
    <div class="container-page">
        <div class="card {{ $infoBorder }} {{ $infoShadow }} grid overflow-hidden {{ $infoHasImage && ! $infoNarrow ? 'md:grid-cols-2' : '' }}">
            @if($infoHasImage)
                <div class="aspect-video overflow-hidden bg-slate-100 {{ $infoNarrow ? '' : 'md:aspect-auto' }}">
                    <img src="{{ $config['image_url'] }}" alt="" class="size-full object-cover" loading="lazy">
                </div>
            @endif
            <div class="flex flex-col justify-center p-6 sm:p-8 lg:p-10 {{ $infoHasImage ? '' : 'max-w-3xl' }}">
                @if(filled($config['subtitle'] ?? null))
                    <span class="badge mb-3 self-start">{{ $config['subtitle'] }}</span>
                @endif
                <h2 class="text-2xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">{{ $config['title'] ?? 'Informasi Layanan' }}</h2>
                <p class="mt-3 text-base leading-relaxed text-slate-600">{{ $config['description'] ?? 'Tambahkan deskripsi singkat untuk menjelaskan informasi atau layanan ini.' }}</p>
                @if(! empty($config['button_text']) && ! empty($config['button_url']))
                    <a href="{{ $config['button_url'] }}" @if(! empty($config['open_in_new_tab'])) target="_blank" rel="noopener" @endif class="btn btn-primary mt-6 self-start">
                        {{ $config['button_text'] }}
                        @include('themes.dlhk.components.icon', ['name' => 'arrow-right', 'class' => 'size-4'])
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
