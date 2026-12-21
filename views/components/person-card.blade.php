{{--
    Kartu jabatan/pejabat struktur organisasi.
    Parameter: $orgNode (position_name, slug, is_leader, activeHolders|holders), opsional $orgShowHolder, $orgShowContact
--}}
@php
    $orgHolder = ($orgShowHolder ?? true) ? collect(data_get($orgNode, 'activeHolders') ?? data_get($orgNode, 'holders') ?? [])->first() : null;
    $orgHolderName = trim((string) (data_get($orgHolder, 'name') ?? ''));
    $orgPositionName = trim((string) (data_get($orgNode, 'position_name') ?? ''));
    $orgDetailUrl = data_get($orgNode, 'slug') ? route('public.organization-structures.show', data_get($orgNode, 'slug')) : null;
    $orgPhotoAlt = $orgHolderName !== '' ? 'Foto ' . $orgHolderName : 'Foto ' . $orgPositionName;
@endphp
<article class="card overflow-hidden text-center">
    <div class="aspect-[4/5] bg-slate-100">
        @if(data_get($orgHolder, 'photo_url'))
            <img src="{{ data_get($orgHolder, 'photo_url') }}" alt="{{ $orgPhotoAlt }}" class="size-full object-cover object-top" loading="lazy">
        @else
            <span class="flex size-full items-center justify-center text-slate-400">
                @include('themes.dlhk.components.icon', ['name' => 'user', 'class' => 'size-16'])
            </span>
        @endif
    </div>
    <div class="p-4">
        @if(data_get($orgNode, 'is_leader'))
            <span class="badge mb-2">Pimpinan</span>
        @endif
        <h3 class="break-words text-base font-semibold leading-snug text-slate-900">
            @if($orgDetailUrl)
                <a href="{{ $orgDetailUrl }}" class="hover:text-primary-ink">{{ $orgHolderName !== '' ? $orgHolderName : $orgPositionName }}</a>
            @else
                {{ $orgHolderName !== '' ? $orgHolderName : $orgPositionName }}
            @endif
        </h3>
        @if($orgHolderName !== '' && $orgPositionName !== '')
            <p class="mt-1 break-words text-sm text-slate-600">{{ $orgPositionName }}</p>
        @endif
        @if(($orgShowContact ?? false) && data_get($orgHolder, 'contact'))
            <p class="mt-2 break-words text-xs text-slate-500">{{ data_get($orgHolder, 'contact') }}</p>
        @endif
    </div>
</article>
