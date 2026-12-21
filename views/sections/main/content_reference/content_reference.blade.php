{{--
    Konten pilihan dari page builder (data $referencedContents dari core, di-key per id).
    Pengaturan: title, subtitle, mode (individual|majemuk), single_content_id, content_ids,
    display_mode (card|list), layout_direction (vertical|horizontal), columns (auto|1..4).
    - individual : satu konten tampil utuh (judul, gambar, isi)
    - majemuk    : kartu (card) atau daftar ringkas (list) sesuai urutan pilihan admin
--}}
@php
    $refPool = collect($referencedContents ?? []);
    $refMode = ($config['mode'] ?? 'majemuk') === 'individual' ? 'individual' : 'majemuk';
    $refIds = (array) ($config['content_ids'] ?? []);
    $refSingle = $refPool->get($config['single_content_id'] ?? ($refIds[0] ?? null));
    $refItems = collect($refIds)->map(fn ($id) => $refPool->get($id))->filter()->values();
    $refColSpan = (int) data_get($col ?? [], 'col_span', 12);
    $refNarrow = $refColSpan < 8;
    $refColumns = (string) ($config['columns'] ?? 'auto');
    if ($refColumns === 'auto') {
        // Vertikal = ditumpuk; horizontal = menyesuaikan lebar kolom page builder
        $refColumns = ($config['layout_direction'] ?? 'vertical') === 'vertical' || $refColSpan <= 5 ? '1' : ($refColSpan <= 8 ? '2' : '3');
    }
    $refGridCols = match ($refColumns) {
        '2' => 'sm:grid-cols-2',
        '3' => 'sm:grid-cols-2 lg:grid-cols-3',
        '4' => 'sm:grid-cols-2 lg:grid-cols-4',
        default => '',
    };
    $refHasContent = $refMode === 'individual' ? (bool) $refSingle : $refItems->isNotEmpty();
    $refHeading = [
        'title' => filled($config['title'] ?? null) ? $config['title'] : 'Konten Pilihan',
        'subtitle' => $config['subtitle'] ?? null,
    ];
@endphp

<section class="section" data-section-type="content_reference">
    <div class="container-page">
        @include('themes.dlhk.components.section-heading', $refHeading)

        @if(! $refHasContent)
            @include('themes.dlhk.components.empty-state', [
                'emptyMessage' => $refMode === 'individual' ? 'Konten yang dipilih belum tersedia.' : 'Belum ada konten yang dipilih.',
                'emptyIcon' => 'megaphone',
            ])
        @elseif($refMode === 'individual')
            @php
                $refDateRaw = data_get($refSingle, 'published_at') ?? data_get($refSingle, 'created_at');
                $refImage = data_get($refSingle, 'featured_image_url');
                $refTitle = data_get($refSingle, 'title');
                $refContent = data_get($refSingle, 'content');
            @endphp
            <article class="card p-5 sm:p-6 md:p-8 {{ $refColSpan >= 12 ? 'mx-auto max-w-3xl' : '' }}">
                <h3 class="break-words text-xl font-bold leading-tight tracking-tight text-slate-900 sm:text-2xl">{{ $refTitle }}</h3>
                @if($refDateRaw)
                    <p class="mt-2 text-sm text-slate-500">{{ \Illuminate\Support\Carbon::parse($refDateRaw)->locale('id')->translatedFormat('d F Y') }}</p>
                @endif
                @if($refImage)
                    <div class="mt-6 overflow-hidden rounded-xl bg-slate-100">
                        <img src="{{ $refImage }}" alt="{{ $refTitle }}" loading="lazy" class="aspect-video w-full object-cover">
                    </div>
                @endif
                @if(filled($refContent))
                    <div class="prose-content mt-6 break-words">{!! $refContent !!}</div>
                @endif
            </article>
        @elseif(($config['display_mode'] ?? 'card') === 'list' || $refColumns === '1')
            <div class="space-y-4">
                @foreach($refItems as $refItem)
                    @include('themes.dlhk.components.content-card', ['item' => $refItem, 'cardVariant' => $refColSpan <= 5 ? 'compact' : 'list'])
                @endforeach
            </div>
        @else
            <div class="grid gap-6 {{ $refNarrow ? '' : $refGridCols }}">
                @foreach($refItems as $refItem)
                    @include('themes.dlhk.components.content-card', ['item' => $refItem, 'cardVariant' => 'grid'])
                @endforeach
            </div>
        @endif
    </div>
</section>
