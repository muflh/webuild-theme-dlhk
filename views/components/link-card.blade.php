{{-- Kartu tautan eksternal. Parameter: $linkItem (title, url, logo_url, description) --}}
<a href="{{ data_get($linkItem, 'url') }}" target="_blank" rel="noopener" data-tilt-card class="card card-hover group flex items-start gap-4 p-5">
    @if(data_get($linkItem, 'logo_url'))
        <span class="flex size-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-slate-50">
            <img src="{{ data_get($linkItem, 'logo_url') }}" alt="" class="size-full object-contain p-1" loading="lazy">
        </span>
    @else
        <span class="flex size-12 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary-ink">
            @include('themes.dlhk.components.icon', ['name' => 'link', 'class' => 'size-5'])
        </span>
    @endif
    <div class="min-w-0 flex-1">
        <h3 class="flex items-start gap-1.5 text-base font-semibold leading-snug text-slate-900 group-hover:text-primary-ink">
            <span class="line-clamp-2 min-w-0">{{ data_get($linkItem, 'title') }}</span>
            @include('themes.dlhk.components.icon', ['name' => 'external-link', 'class' => 'mt-0.5 size-4 shrink-0 text-slate-400'])
        </h3>
        @if(data_get($linkItem, 'description'))
            <p class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-slate-600">{{ data_get($linkItem, 'description') }}</p>
        @endif
    </div>
</a>
