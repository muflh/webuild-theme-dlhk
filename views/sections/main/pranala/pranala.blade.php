{{--
    Pranala / tautan terkait dari $links (title, url, logo_url, description).
    Pengaturan: title, subtitle, variant (strip|grid|card|list), limit, columns, text_align (left|center|right).
--}}
@php
    $pranalaItems = collect(($links ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $links->items() : ($links ?? []))->take((int) ($config['limit'] ?? (($inFooter ?? false) ? 6 : 12)))->values();
    $pranalaTitle = array_key_exists('title', $config) ? $config['title'] : 'Tautan Terkait';
    $pranalaVariant = $config['variant'] ?? 'strip';
    $pranalaVariant = in_array($pranalaVariant, ['strip', 'card', 'grid', 'list'], true) ? $pranalaVariant : 'strip';
    $pranalaAlign = match ($config['text_align'] ?? 'center') {
        'left' => 'justify-start',
        'right' => 'justify-end',
        default => 'justify-center',
    };
    $pranalaColumns = match ((string) ($config['columns'] ?? 'auto')) {
        '2' => 'sm:grid-cols-2',
        '3' => 'sm:grid-cols-2 lg:grid-cols-3',
        default => 'sm:grid-cols-2 lg:grid-cols-4',
    };
    $pranalaNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
@endphp
@if($inFooter ?? false)
    <div>
        @if(filled($pranalaTitle))
            <h2 class="mb-4 text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $pranalaTitle }}</h2>
        @endif
        @if($pranalaItems->isEmpty())
            <p class="text-sm text-on-secondary/80">Belum ada tautan terkait.</p>
        @else
            <ul class="space-y-1">
                @foreach($pranalaItems as $pranalaItem)
                    <li>
                        <a href="{{ data_get($pranalaItem, 'url') }}" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-1.5 text-on-secondary hover:underline">{{ data_get($pranalaItem, 'title') }}</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@else
    <section class="section" data-section-type="pranala">
        <div class="container-page">
            @include('themes.dlhk.components.section-heading', [
                'title' => $pranalaTitle,
                'subtitle' => array_key_exists('subtitle', $config) ? $config['subtitle'] : 'Akses cepat ke portal dan layanan mitra.',
                'headingActionText' => 'Semua tautan',
                'headingActionUrl' => route('public.pranala.index'),
            ])
            @if($pranalaItems->isEmpty())
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada tautan terkait.', 'emptyIcon' => 'link'])
            @elseif($pranalaVariant === 'strip')
                <div class="flex flex-wrap items-center gap-4 {{ $pranalaAlign }}">
                    @foreach($pranalaItems as $pranalaItem)
                        <a href="{{ data_get($pranalaItem, 'url') }}" target="_blank" rel="noopener" title="{{ data_get($pranalaItem, 'title') }}" data-tilt-card class="card card-hover flex h-20 min-w-40 items-center justify-center gap-3 px-5">
                            @if(data_get($pranalaItem, 'logo_url'))
                                <img src="{{ data_get($pranalaItem, 'logo_url') }}" alt="{{ data_get($pranalaItem, 'title') }}" class="max-h-12 max-w-32 object-contain" loading="lazy">
                            @else
                                @include('themes.dlhk.components.icon', ['name' => 'link', 'class' => 'size-5 shrink-0 text-primary-ink'])
                                <span class="line-clamp-2 text-sm font-medium leading-snug text-slate-700">{{ data_get($pranalaItem, 'title') }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @else
                <div class="grid gap-4 {{ $pranalaVariant === 'list' || $pranalaNarrow ? '' : $pranalaColumns }}">
                    @foreach($pranalaItems as $pranalaItem)
                        @include('themes.dlhk.components.link-card', ['linkItem' => $pranalaItem])
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
