{{-- Kartu aplikasi terdaftar. Parameter: $appItem (name, description, logo_url, url, activeHostname) --}}
@php
    $appHost = data_get($appItem, 'activeHostname.hostname');
    $appUrl = $appHost ? ((data_get($appItem, 'activeHostname.is_ssl') ? 'https://' : 'http://') . $appHost) : data_get($appItem, 'url');
    $appLogo = data_get($appItem, 'logo_url') ?? data_get($appItem, 'organizationProfile.logo_url');
@endphp
<a href="{{ $appUrl ?: '#' }}" @if($appUrl) target="_blank" rel="noopener" @endif data-tilt-card class="card card-hover group flex flex-col p-5">
    <span class="mb-4 flex size-12 items-center justify-center overflow-hidden rounded-xl bg-primary/10 text-primary-ink">
        @if($appLogo)
            <img src="{{ $appLogo }}" alt="" class="size-full object-contain p-1.5" loading="lazy">
        @else
            @include('themes.dlhk.components.icon', ['name' => 'apps', 'class' => 'size-6'])
        @endif
    </span>
    <h3 class="line-clamp-2 text-base font-semibold leading-snug text-slate-900 group-hover:text-primary-ink">{{ data_get($appItem, 'name') }}</h3>
    @if(data_get($appItem, 'description'))
        <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ data_get($appItem, 'description') }}</p>
    @endif
    @if($appHost)
        <p class="mt-auto truncate pt-3 text-xs text-slate-500" title="{{ $appHost }}">{{ $appHost }}</p>
    @endif
</a>
