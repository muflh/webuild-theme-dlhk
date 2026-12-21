@php
    // Menu dari aplikasi (model Menu) dinormalisasi menjadi array sederhana untuk header_menu dan menu mobile.
    $normalizeMenu = function ($menu) use (&$normalizeMenu): array {
        $url = is_object($menu) && method_exists($menu, 'getResolvedUrl') ? $menu->getResolvedUrl() : (data_get($menu, 'url') ?? '#');

        return [
            'label' => data_get($menu, 'label') ?? data_get($menu, 'title'),
            'url' => $url,
            'target' => data_get($menu, 'target') ?: '_self',
            'children' => collect(data_get($menu, 'children') ?? [])->map($normalizeMenu)->all(),
        ];
    };
    $navItems = collect($menus ?? [])->map($normalizeMenu)->all();
    if ($navItems === []) {
        $navItems = [
            ['label' => 'Beranda', 'url' => route('home'), 'target' => '_self', 'children' => []],
            ['label' => 'Berita', 'url' => route('public.news.index'), 'target' => '_self', 'children' => []],
            ['label' => 'Agenda', 'url' => route('public.agenda.index'), 'target' => '_self', 'children' => []],
            ['label' => 'Dokumen', 'url' => route('public.documents.index'), 'target' => '_self', 'children' => []],
            ['label' => 'Informasi', 'url' => '#', 'target' => '_self', 'children' => [
                ['label' => 'Galeri', 'url' => route('public.media.index'), 'target' => '_self', 'children' => []],
                ['label' => 'FAQ', 'url' => route('public.faqs.index'), 'target' => '_self', 'children' => []],
                ['label' => 'Buku Tamu', 'url' => route('public.guestbook.index'), 'target' => '_self', 'children' => []],
            ]],
        ];
    }

    $isActiveNav = function (string $url): bool {
        if ($url === '' || $url === '#' || str_starts_with($url, '#')) {
            return false;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return request()->is($path === '' ? '/' : $path, $path === '' ? '/' : $path . '/*');
    };

    $headerColumns = [
        'header_col_1' => 'flex min-w-0 items-center gap-3',
        'header_col_2' => 'hidden flex-1 items-center justify-center gap-3 lg:flex',
        'header_col_3' => 'flex items-center justify-end gap-2',
    ];
    $hasHeaderLayout = isset($layoutSections) && collect(array_keys($headerColumns))->contains(fn ($area) => $layoutSections->has($area));

    // Pengaturan header_search (placeholder, button_text) juga dipakai kotak pencarian menu ponsel.
    $headerSearchSection = isset($layoutSections)
        ? collect(array_keys($headerColumns))->flatMap(fn ($area) => $layoutSections->get($area, collect()))->first(fn ($s) => data_get($s, 'section_type') === 'header_search')
        : null;
    $headerSearchConfig = (array) (data_get($headerSearchSection, 'configuration') ?? []);
    $mobileSearchPlaceholder = trim((string) ($headerSearchConfig['placeholder'] ?? '')) ?: 'Cari informasi...';
    $mobileSearchButtonText = trim((string) ($headerSearchConfig['button_text'] ?? ''));
@endphp

<header class="site-header surface-secondary sticky top-0 z-40 border-b border-on-secondary/10">
    <div class="container-page flex h-16 items-center justify-between gap-4">
        @if($hasHeaderLayout)
            @foreach($headerColumns as $area => $columnClass)
                <div class="{{ $columnClass }}">
                    @foreach($layoutSections->get($area, collect()) as $headerSection)
                        @include('themes.dlhk.components.render-section', ['sectionItem' => $headerSection, 'area' => 'header', 'section' => $headerSection])
                    @endforeach
                </div>
            @endforeach
        @else
            <div class="flex min-w-0 flex-1 items-center">
                @include('themes.dlhk.sections.header.header_logo.header_logo', ['config' => []])
            </div>
            <div class="hidden flex-1 justify-center lg:flex">
                @include('themes.dlhk.sections.header.header_menu.header_menu', ['config' => []])
            </div>
            <div class="flex items-center justify-end gap-2">
                @include('themes.dlhk.sections.header.header_search.header_search', ['config' => []])
                @include('themes.dlhk.sections.header.header_button.header_button', ['config' => []])
            </div>
        @endif

        <button type="button" class="inline-flex size-11 shrink-0 items-center justify-center rounded-lg text-on-secondary transition-colors hover:bg-on-secondary/10 lg:hidden" data-menu-toggle="menu-mobile" aria-controls="menu-mobile" aria-expanded="false" aria-label="Buka menu" data-label-open="Buka menu" data-label-close="Tutup menu">
            <span data-menu-icon="open">
                @include('themes.dlhk.components.icon', ['name' => 'menu', 'class' => 'size-6'])
            </span>
            <span data-menu-icon="close" class="hidden">
                @include('themes.dlhk.components.icon', ['name' => 'x', 'class' => 'size-6'])
            </span>
        </button>
    </div>

    {{-- Menu mobile --}}
    <nav id="menu-mobile" class="hidden border-t border-on-secondary/10 lg:hidden" aria-label="Menu utama">
        <div class="container-page space-y-1 py-4">
            <form action="{{ route('public.search') }}" method="GET" role="search" class="mb-3 flex items-center gap-1.5">
                <label for="mobile-search" class="sr-only">{{ $mobileSearchPlaceholder }}</label>
                <div class="relative min-w-0 flex-1">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500">
                        @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
                    </span>
                    <input id="mobile-search" type="search" name="q" value="{{ request('q') }}" placeholder="{{ $mobileSearchPlaceholder }}" class="form-input h-11 rounded-full py-1.5 pl-9 pr-3" aria-label="{{ $mobileSearchPlaceholder }}">
                </div>
                <button type="submit" class="btn btn-primary h-11 shrink-0 rounded-full {{ $mobileSearchButtonText === '' ? 'w-11 px-0' : 'px-3' }}" aria-label="{{ $mobileSearchButtonText !== '' ? $mobileSearchButtonText : 'Cari' }}">
                    @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
                    @if($mobileSearchButtonText !== '')
                        <span class="text-xs">{{ $mobileSearchButtonText }}</span>
                    @endif
                </button>
            </form>
            @foreach($navItems as $navItem)
                @if($navItem['children'] !== [])
                    @php($mobileGroupActive = collect($navItem['children'])->contains(fn ($child) => $isActiveNav($child['url'])))
                    <details class="group">
                        <summary class="flex min-h-11 items-center justify-between rounded-lg px-3 text-sm font-medium {{ $mobileGroupActive ? 'bg-on-secondary/10 font-semibold text-on-secondary' : 'text-on-secondary hover:bg-on-secondary/10' }}">
                            {{ $navItem['label'] }}
                            @include('themes.dlhk.components.icon', ['name' => 'chevron-down', 'class' => 'size-4 transition group-open:rotate-180'])
                        </summary>
                        <div class="ml-3 space-y-0.5 border-l border-on-secondary/15 py-1 pl-3">
                            @foreach($navItem['children'] as $child)
                                <a href="{{ $child['url'] }}" target="{{ $child['target'] }}" @if($child['target'] === '_blank') rel="noopener noreferrer" @endif class="flex min-h-11 items-center rounded-lg px-3 text-sm {{ $isActiveNav($child['url']) ? 'bg-on-secondary/10 font-semibold text-on-secondary' : 'text-on-secondary hover:bg-on-secondary/10' }}">{{ $child['label'] }}</a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a href="{{ $navItem['url'] }}" target="{{ $navItem['target'] }}" @if($navItem['target'] === '_blank') rel="noopener noreferrer" @endif class="flex min-h-11 items-center rounded-lg px-3 text-sm font-medium {{ $isActiveNav($navItem['url']) ? 'bg-on-secondary/10 font-semibold text-on-secondary' : 'text-on-secondary hover:bg-on-secondary/10' }}">{{ $navItem['label'] }}</a>
                @endif
            @endforeach
        </div>
    </nav>
</header>
