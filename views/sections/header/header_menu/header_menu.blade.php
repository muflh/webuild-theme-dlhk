{{-- Navigasi utama desktop. $navItems disiapkan oleh layouts/header.blade.php dari $menus aplikasi. --}}
@php
    $menuItems = $navItems ?? [];
    $isActiveUrl = function (string $url): bool {
        if ($url === '' || $url === '#' || str_starts_with($url, '#')) {
            return false;
        }

        $path = trim((string) parse_url($url, PHP_URL_PATH), '/');

        return request()->is($path === '' ? '/' : $path, $path === '' ? '/' : $path . '/*');
    };
@endphp
<nav class="hidden items-center gap-1 lg:flex" aria-label="Menu utama">
    @foreach($menuItems as $menuItem)
        @if($menuItem['children'] !== [])
            @php($groupActive = collect($menuItem['children'])->contains(fn ($child) => $isActiveUrl($child['url'])))
            <details class="group relative" data-dropdown>
                <summary class="flex min-h-11 items-center gap-1 rounded-lg px-3 text-sm font-medium {{ $groupActive ? 'bg-on-secondary/10 font-semibold text-on-secondary' : 'text-on-secondary hover:bg-on-secondary/10' }}">
                    {{ $menuItem['label'] }}
                    @include('themes.dlhk.components.icon', ['name' => 'chevron-down', 'class' => 'size-4 transition group-open:rotate-180'])
                </summary>
                <div class="absolute left-0 top-full z-50 mt-2 min-w-56 rounded-xl border border-slate-200 bg-white p-1.5 shadow-lg">
                    @foreach($menuItem['children'] as $child)
                        <a href="{{ $child['url'] }}" target="{{ $child['target'] }}" @if($child['target'] === '_blank') rel="noopener noreferrer" @endif class="flex min-h-10 items-center rounded-lg px-3 text-sm {{ $isActiveUrl($child['url']) ? 'bg-primary/10 font-semibold text-primary-ink' : 'text-slate-700 hover:bg-slate-50 hover:text-primary-ink' }}">{{ $child['label'] }}</a>
                    @endforeach
                </div>
            </details>
        @else
            <a href="{{ $menuItem['url'] }}" target="{{ $menuItem['target'] }}" @if($menuItem['target'] === '_blank') rel="noopener noreferrer" @endif class="flex min-h-11 items-center rounded-lg px-3 text-sm font-medium {{ $isActiveUrl($menuItem['url']) ? 'bg-on-secondary/10 font-semibold text-on-secondary' : 'text-on-secondary hover:bg-on-secondary/10' }}">{{ $menuItem['label'] }}</a>
        @endif
    @endforeach
</nav>
