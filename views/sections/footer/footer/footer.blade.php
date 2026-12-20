{{--
    Identitas instansi di footer: logo, nama, alamat, kontak, dan media sosial.
    Pengaturan: copyright_text, privacy_url, terms_url, contact_url (baris hak cipta dirender di layouts/footer).
--}}
@php
    $footerName = data_get($profile ?? null, 'website_name') ?? data_get($application ?? null, 'name') ?? config('app.name', 'Webuild');
    $footerLogo = data_get($profile ?? null, 'logo_url');
    $footerAddress = data_get($address ?? null, 'full_address') ?: (collect([
        data_get($address ?? null, 'street'),
        data_get($address ?? null, 'regency'),
        data_get($address ?? null, 'province'),
    ])->filter()->implode(', ') ?: data_get($profile ?? null, 'address'));
    $footerPhone = data_get($profile ?? null, 'phone');
    $footerEmail = data_get($profile ?? null, 'email');
    $footerContactUrl = $config['contact_url'] ?? null;
@endphp
<div class="space-y-5">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
        @if($footerLogo)
            <img src="{{ $footerLogo }}" alt="Logo {{ $footerName }}" class="size-11 shrink-0 rounded-lg bg-white p-1 object-contain">
        @endif
        <span class="font-display text-lg font-bold text-on-secondary">{{ $footerName }}</span>
    </a>
    @if(data_get($profile ?? null, 'description'))
        <p class="max-w-md leading-relaxed">{{ \Illuminate\Support\Str::limit(strip_tags(data_get($profile, 'description')), 180) }}</p>
    @endif
    @if($footerAddress || $footerPhone || $footerEmail)
        <ul class="space-y-2.5">
            @if($footerAddress)
                <li class="flex gap-2.5">
                    @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'mt-0.5 size-4'])
                    <span class="break-words">{{ $footerAddress }}</span>
                </li>
            @endif
            @if($footerPhone)
                <li class="flex gap-2.5">
                    @include('themes.dlhk.components.icon', ['name' => 'phone', 'class' => 'mt-0.5 size-4'])
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $footerPhone) }}" class="break-words hover:underline">{{ $footerPhone }}</a>
                </li>
            @endif
            @if($footerEmail)
                <li class="flex gap-2.5">
                    @include('themes.dlhk.components.icon', ['name' => 'mail', 'class' => 'mt-0.5 size-4'])
                    <a href="mailto:{{ $footerEmail }}" class="break-all hover:underline">{{ $footerEmail }}</a>
                </li>
            @endif
        </ul>
    @endif
    @include('themes.dlhk.components.social-links', ['socialExtra' => [], 'socialDark' => true])
    @if($footerContactUrl)
        <a href="{{ $footerContactUrl }}" class="btn btn-primary btn-sm min-h-10">Hubungi Kami</a>
    @endif
</div>
