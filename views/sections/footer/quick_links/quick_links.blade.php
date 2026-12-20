{{--
    Daftar tautan cepat di footer.
    Pengaturan: title, links (array of ['label', 'url', 'target']). Jika kosong memakai menu utama aplikasi.
--}}
@php
    $quickTitle = $config['title'] ?? 'Tautan Cepat';
    $quickLinks = collect($config['links'] ?? [])
        ->filter(fn ($link) => filled(data_get($link, 'label')))
        ->map(fn ($link) => [
            'label' => data_get($link, 'label'),
            'url' => data_get($link, 'url') ?: '#',
            'target' => data_get($link, 'target') ?: '_self',
        ]);
    if ($quickLinks->isEmpty()) {
        $quickLinks = collect($menus ?? [])->take(6)->map(fn ($menu) => [
            'label' => data_get($menu, 'label') ?? data_get($menu, 'title'),
            'url' => is_object($menu) && method_exists($menu, 'getResolvedUrl') ? $menu->getResolvedUrl() : (data_get($menu, 'url') ?? '#'),
            'target' => data_get($menu, 'target') ?: '_self',
        ])->filter(fn ($link) => filled($link['label']));
    }
    if ($quickLinks->isEmpty()) {
        $quickLinks = collect([
            ['label' => 'Berita', 'url' => route('public.news.index'), 'target' => '_self'],
            ['label' => 'Agenda', 'url' => route('public.agenda.index'), 'target' => '_self'],
            ['label' => 'Dokumen Publik', 'url' => route('public.documents.index'), 'target' => '_self'],
            ['label' => 'Galeri', 'url' => route('public.media.index'), 'target' => '_self'],
            ['label' => 'FAQ', 'url' => route('public.faqs.index'), 'target' => '_self'],
        ]);
    }
@endphp
<div>
    @if(filled($quickTitle))
        <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider {{ ($inFooter ?? false) ? 'text-on-secondary' : 'text-slate-900' }}">{{ $quickTitle }}</h2>
    @endif
    <ul class="space-y-1">
        @foreach($quickLinks as $quickLink)
            <li>
                <a href="{{ $quickLink['url'] }}" target="{{ $quickLink['target'] }}" @if($quickLink['target'] === '_blank') rel="noopener noreferrer" @endif class="inline-flex min-h-10 items-center gap-1.5 transition-colors {{ ($inFooter ?? false) ? 'text-on-secondary hover:underline' : 'text-slate-600 hover:text-primary-ink' }}">
                    @include('themes.dlhk.components.icon', ['name' => 'chevron-right', 'class' => 'size-3.5'])
                    {{ $quickLink['label'] }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
