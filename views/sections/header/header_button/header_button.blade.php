{{-- Tombol aksi di header. Pengaturan: button_text, button_url, target, button_variant (primary|secondary|outline), button_size (sm|md), icon (none|arrow-right|external-link|phone|mail|user|sparkles) --}}
@php
    $headerButtonText = trim((string) ($config['button_text'] ?? '')) ?: 'Hubungi Kami';
    $headerButtonUrl = trim((string) ($config['button_url'] ?? '')) ?: route('public.guestbook.index');
    $headerButtonTarget = ($config['target'] ?? '_self') === '_blank' ? '_blank' : '_self';
    $headerButtonSize = ($config['button_size'] ?? 'sm') === 'md' ? 'btn' : 'btn-sm';
    $headerButtonClass = match ($config['button_variant'] ?? 'primary') {
        'secondary' => 'bg-on-secondary text-secondary hover:bg-on-secondary/90',
        'outline' => 'border border-on-secondary/60 bg-transparent text-on-secondary hover:bg-on-secondary/10',
        default => 'btn-primary',
    };
    $headerButtonIcon = match ($config['icon'] ?? 'none') {
        'arrow-right', 'external-link', 'phone', 'mail', 'user', 'sparkles' => $config['icon'],
        default => null,
    };
    $headerIconBefore = in_array($headerButtonIcon, ['phone', 'mail', 'user', 'sparkles'], true);
@endphp
<a href="{{ $headerButtonUrl }}" target="{{ $headerButtonTarget }}" @if($headerButtonTarget === '_blank') rel="noopener noreferrer" @endif class="btn {{ $headerButtonSize }} {{ $headerButtonClass }} hidden min-h-11 sm:inline-flex">
    @if($headerButtonIcon && $headerIconBefore)
        @include('themes.dlhk.components.icon', ['name' => $headerButtonIcon, 'class' => 'size-4'])
    @endif
    <span>{{ $headerButtonText }}</span>
    @if($headerButtonIcon && ! $headerIconBefore)
        @include('themes.dlhk.components.icon', ['name' => $headerButtonIcon, 'class' => 'size-4'])
    @endif
</a>
