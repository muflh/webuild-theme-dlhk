{{--
    Agenda kegiatan dari $todayAgendas (disiapkan aplikasi sesuai rentang waktu) atau $agendas.
    Varian (config.timeframe): today | this_week | this_month.
    Pengaturan: title, subtitle, badge, limit, button_text, button_url, columns.
--}}
@php
    $agendaTimeframe = $config['timeframe'] ?? $variant ?? 'today';
    $agendaTimeframe = in_array($agendaTimeframe, ['today', 'this_week', 'this_month'], true) ? $agendaTimeframe : 'today';
    $agendaLabel = ['today' => 'Hari Ini', 'this_week' => 'Minggu Ini', 'this_month' => 'Bulan Ini'][$agendaTimeframe] ?? 'Terdekat';
    $agendaSource = $todayAgendas ?? $agendas ?? [];
    $agendaItems = collect($agendaSource instanceof \Illuminate\Contracts\Pagination\Paginator ? $agendaSource->items() : $agendaSource)
        ->take((int) ($config['limit'] ?? 4))
        ->values();
    $agendaTitle = $config['title'] ?? 'Agenda Kegiatan';
    $agendaNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
    $agendaGridClass = match ((string) ($config['columns'] ?? '2')) {
        '1' => '',
        '3' => 'md:grid-cols-2 lg:grid-cols-3',
        default => 'md:grid-cols-2',
    };
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($agendaTitle))
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $agendaTitle }}</h2>
        @endif
        @if($agendaItems->isEmpty())
            <p class="text-sm text-on-secondary/80">Tidak ada agenda {{ strtolower($agendaLabel) }}.</p>
        @else
            <ul class="space-y-2">
                @foreach($agendaItems as $agendaItem)
                    @php($agendaFooterStart = data_get($agendaItem, 'start_at') ? \Illuminate\Support\Carbon::parse(data_get($agendaItem, 'start_at'))->locale('id') : null)
                    <li>
                        <a href="{{ data_get($agendaItem, 'slug') ? route('public.agenda.show', data_get($agendaItem, 'slug')) : '#' }}" class="inline-flex min-h-10 items-start gap-2 text-on-secondary hover:underline">
                            @include('themes.dlhk.components.icon', ['name' => 'calendar', 'class' => 'mt-0.5 size-4 shrink-0'])
                            <span class="min-w-0">
                                <span class="line-clamp-2 block">{{ data_get($agendaItem, 'title') }}</span>
                                @if($agendaFooterStart)
                                    <span class="block text-xs text-on-secondary/75">{{ $agendaFooterStart->translatedFormat('d M Y') }} · {{ $agendaFooterStart->format('H:i') }} WIB</span>
                                @endif
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@else
    <section class="section" data-section-type="agenda" id="agenda">
        <div class="container-page">
            @include('themes.dlhk.components.section-heading', [
                'title' => $agendaTitle,
                'subtitle' => $config['subtitle'] ?? 'Jadwal kegiatan dan acara resmi instansi.',
                'headingBadge' => $config['badge'] ?? $agendaLabel,
                'headingBadgeInline' => true,
                'headingActionText' => $config['button_text'] ?? 'Semua agenda',
                'headingActionUrl' => $config['button_url'] ?? route('public.agenda.index'),
            ])
            @if($agendaItems->isEmpty())
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => "Tidak ada agenda {$agendaLabel}.", 'emptyIcon' => 'calendar'])
            @else
                <div class="grid gap-4 sm:gap-6 {{ $agendaNarrow ? '' : $agendaGridClass }}">
                    @foreach($agendaItems as $agendaItem)
                        @include('themes.dlhk.components.agenda-item', ['agenda' => $agendaItem])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
