{{--
    Aplikasi/portal yang terdaftar di Webuild dari $registeredApplications (name, description, logo_url, activeHostname).
    Pengaturan: title, subtitle, limit, button_text, button_url.
--}}
@php
    $registeredItems = collect(($registeredApplications ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $registeredApplications->items() : ($registeredApplications ?? []))->take((int) ($config['limit'] ?? 8))->values();
    $registeredNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $registeredButtonUrl = filled($config['button_url'] ?? null) ? $config['button_url'] : route('public.applications.index');
@endphp
<section class="section" data-section-type="registered_applications">
    <div class="container-page">
        @include('themes.dlhk.components.section-heading', [
            'title' => $config['title'] ?? 'Aplikasi & Portal Terkait',
            'subtitle' => $config['subtitle'] ?? 'Layanan digital lain di lingkungan pemerintah daerah.',
            'headingActionText' => $config['button_text'] ?? 'Semua aplikasi',
            'headingActionUrl' => $registeredButtonUrl,
        ])
        @if($registeredItems->isEmpty())
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada aplikasi terdaftar.', 'emptyIcon' => 'apps'])
        @else
            <div class="grid gap-4 sm:gap-5 {{ $registeredNarrow ? '' : 'sm:grid-cols-2 lg:grid-cols-4' }}">
                @foreach($registeredItems as $registeredItem)
                    @include('themes.dlhk.components.app-card', ['appItem' => $registeredItem])
                @endforeach
            </div>
        @endif
    </div>
</section>
