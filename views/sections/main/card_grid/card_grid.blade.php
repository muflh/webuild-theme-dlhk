{{--
    Grid kartu layanan/fitur.
    Pengaturan: title, subtitle, columns (2-6), cards (array of ['label'|'title', 'description', 'icon', 'link_url'|'url', 'action_label', 'open_in_new_tab']).
--}}
@php
    $gridCards = collect($config['cards'] ?? []);
    if ($gridCards->isEmpty()) {
        $gridCards = collect([
            ['label' => 'Layanan Informasi', 'description' => 'Ajukan permohonan informasi publik secara daring.', 'icon' => 'info', 'url' => route('public.faqs.index')],
            ['label' => 'Dokumen Publik', 'description' => 'Unduh regulasi, laporan, dan dokumen resmi.', 'icon' => 'file', 'url' => route('public.documents.index')],
            ['label' => 'Agenda Kegiatan', 'description' => 'Pantau jadwal kegiatan dan acara instansi.', 'icon' => 'calendar', 'url' => route('public.agenda.index')],
            ['label' => 'Buku Tamu', 'description' => 'Catat kunjungan Anda ke kantor kami.', 'icon' => 'users', 'url' => route('public.guestbook.index')],
        ]);
    }
    $gridColumns = match ((string) ($config['columns'] ?? 'auto')) {
        '2' => 'sm:grid-cols-2',
        '3' => 'sm:grid-cols-2 lg:grid-cols-3',
        '4' => 'sm:grid-cols-2 lg:grid-cols-4',
        '5' => 'sm:grid-cols-2 lg:grid-cols-5',
        '6' => 'sm:grid-cols-3 lg:grid-cols-6',
        default => 'sm:grid-cols-2 lg:grid-cols-4',
    };
    $gridTitle = $config['title'] ?? 'Layanan Kami';
    $gridNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($config['title'] ?? null))
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $config['title'] }}</h2>
        @endif
        <ul class="space-y-1">
            @foreach($gridCards as $gridCard)
                @php($gridFooterUrl = data_get($gridCard, 'link_url') ?: data_get($gridCard, 'url'))
                <li>
                    @if($gridFooterUrl)
                        <a href="{{ $gridFooterUrl }}" @if(data_get($gridCard, 'open_in_new_tab')) target="_blank" rel="noopener" @endif class="inline-flex min-h-10 items-center gap-2 text-on-secondary hover:underline">
                            @include('themes.dlhk.components.icon', ['name' => 'chevron-right', 'class' => 'size-4 shrink-0'])
                            {{ data_get($gridCard, 'label') ?? data_get($gridCard, 'title') }}
                        </a>
                    @else
                        <span class="inline-flex min-h-10 items-center gap-2 text-on-secondary">{{ data_get($gridCard, 'label') ?? data_get($gridCard, 'title') }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
@else
    <section class="section section-muted" data-section-type="card_grid" id="layanan">
        <div class="container-page">
            @include('themes.dlhk.components.section-heading', [
                'title' => $gridTitle,
                'subtitle' => $config['subtitle'] ?? 'Akses cepat ke layanan publik yang tersedia.',
                'headingAlign' => 'center',
            ])
            <div class="grid gap-5 {{ $gridNarrow ? '' : $gridColumns }}">
                @foreach($gridCards as $gridCard)
                    @php
                        $gridCardUrl = data_get($gridCard, 'link_url') ?: data_get($gridCard, 'url');
                        $gridCardTag = $gridCardUrl ? 'a' : 'div';
                    @endphp
                    <{{ $gridCardTag }} @if($gridCardUrl) href="{{ $gridCardUrl }}" @if(data_get($gridCard, 'open_in_new_tab')) target="_blank" rel="noopener" @endif data-tilt-card @endif class="card group flex flex-col p-5 sm:p-6 {{ $gridCardUrl ? 'card-hover' : '' }}">
                        <span class="mb-4 flex size-12 items-center justify-center rounded-xl bg-primary/10 text-primary-ink transition group-hover:bg-primary group-hover:text-on-primary">
                            @include('themes.dlhk.components.icon', ['name' => data_get($gridCard, 'icon') ?: 'grid', 'class' => 'size-6'])
                        </span>
                        <h3 class="text-base font-semibold leading-snug text-slate-900 {{ $gridCardUrl ? 'group-hover:text-primary-ink' : '' }}">{{ data_get($gridCard, 'label') ?? data_get($gridCard, 'title') }}</h3>
                        @if(data_get($gridCard, 'description'))
                            <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ data_get($gridCard, 'description') }}</p>
                        @endif
                        @if($gridCardUrl)
                            <span class="mt-auto inline-flex items-center gap-1.5 self-start pt-4 text-sm font-medium text-primary-ink">
                                {{ data_get($gridCard, 'action_label') ?: 'Selengkapnya' }}
                                @include('themes.dlhk.components.icon', ['name' => 'arrow-right', 'class' => 'size-4'])
                            </span>
                        @endif
                    </{{ $gridCardTag }}>
                @endforeach
            </div>
        </div>
    </section>
@endif
