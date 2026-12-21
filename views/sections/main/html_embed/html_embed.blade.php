{{--
    Sematan HTML bebas (widget pihak ketiga, iframe, dll.).
    Pengaturan: title, embed_code atau html. Kode dirender apa adanya — hanya admin yang dapat mengisinya.
--}}
@php
    $embedHtml = $config['embed_code'] ?? $config['html'] ?? null;
@endphp
<section class="section" data-section-type="html_embed">
    <div class="container-page">
        @if(filled($config['title'] ?? null))
            <h2 class="mb-6 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ $config['title'] }}</h2>
        @endif
        @if(filled($embedHtml))
            <div class="max-w-full overflow-x-auto rounded-2xl [&_iframe]:block [&_iframe]:h-auto [&_iframe]:w-full [&_iframe]:max-w-full [&_img]:h-auto [&_img]:max-w-full [&_table]:w-full [&_video]:h-auto [&_video]:max-w-full">{!! $embedHtml !!}</div>
        @else
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Tempel kode sematan pada pengaturan komponen.', 'emptyIcon' => 'grid'])
        @endif
    </div>
</section>
