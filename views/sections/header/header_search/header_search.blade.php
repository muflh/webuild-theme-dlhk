{{-- Kotak pencarian di header. Pengaturan: placeholder, button_text --}}
@php
    $searchPlaceholder = trim((string) ($config['placeholder'] ?? '')) ?: 'Cari informasi...';
    $searchButtonText = trim((string) ($config['button_text'] ?? ''));
@endphp
<form action="{{ route('public.search') }}" method="GET" role="search" class="hidden items-center gap-1 md:flex">
    <div class="relative">
        <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-500">
            @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
        </span>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $searchPlaceholder }}" aria-label="{{ $searchPlaceholder }}" class="form-input h-11 w-44 rounded-full py-1.5 pl-9 pr-3 xl:w-56">
    </div>
    <button type="submit" class="btn btn-primary h-11 shrink-0 rounded-full {{ $searchButtonText === '' ? 'w-11 px-0' : 'px-3' }}" aria-label="{{ $searchButtonText !== '' ? $searchButtonText : 'Cari' }}">
        @include('themes.dlhk.components.icon', ['name' => 'search', 'class' => 'size-4'])
        @if($searchButtonText !== '')
            <span class="text-xs">{{ $searchButtonText }}</span>
        @endif
    </button>
</form>
