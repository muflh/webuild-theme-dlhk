{{--
    Maklumat pelayanan instansi.
    Pengaturan: custom_title, custom_description, document_id (dokumen maklumat), thumbnail_url, button_text,
    background_style (primary|light).
--}}
@php
    $maklumatDoc = ! empty($config['document_id']) ? collect(($documents ?? null) instanceof \Illuminate\Contracts\Pagination\Paginator ? $documents->items() : ($documents ?? []))->firstWhere('id', $config['document_id']) : null;
    $maklumatTitle = $config['custom_title'] ?? data_get($maklumatDoc, 'title') ?? 'Maklumat Pelayanan';
    $maklumatText = $config['custom_description'] ?? 'Dengan ini, kami menyatakan sanggup menyelenggarakan pelayanan sesuai standar pelayanan yang telah ditetapkan dan apabila tidak menepati janji ini, kami siap menerima sanksi sesuai peraturan perundang-undangan yang berlaku.';
    $maklumatPrimary = ($config['background_style'] ?? 'primary') === 'primary';
    $maklumatNarrow = (int) data_get($col ?? [], 'col_span', 12) < 8;
@endphp
<section class="section {{ $maklumatPrimary ? 'bg-primary text-on-primary' : 'section-muted' }}" data-section-type="maklumat_pelayanan">
    <div class="container-page">
        <div class="grid items-center gap-8 {{ $maklumatNarrow ? '' : 'lg:grid-cols-5 lg:gap-10' }}">
            <div class="{{ $maklumatNarrow ? '' : 'lg:col-span-3' }}">
                <span class="mb-4 inline-flex size-12 items-center justify-center rounded-xl {{ $maklumatPrimary ? 'bg-on-primary/15 text-on-primary' : 'bg-primary/10 text-primary-ink' }}">
                    @include('themes.dlhk.components.icon', ['name' => 'quote', 'class' => 'size-6'])
                </span>
                <h2 class="text-2xl font-bold leading-tight tracking-tight sm:text-3xl {{ $maklumatPrimary ? '' : 'text-slate-900' }}">{{ $maklumatTitle }}</h2>
                <blockquote class="mt-4 max-w-3xl text-base leading-relaxed sm:mt-5 sm:text-lg {{ $maklumatPrimary ? 'text-on-primary/90' : 'text-slate-600' }}">“{{ $maklumatText }}”</blockquote>
                @if($maklumatDoc)
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('public.documents.show', data_get($maklumatDoc, 'slug')) }}" class="btn {{ $maklumatPrimary ? 'btn-light' : 'btn-primary' }}">{{ $config['button_text'] ?? 'Lihat Dokumen' }}</a>
                        <a href="{{ route('public.documents.download', data_get($maklumatDoc, 'id')) }}" class="btn {{ $maklumatPrimary ? 'border border-on-primary/40 text-on-primary hover:bg-on-primary/10' : 'btn-outline' }}">
                            @include('themes.dlhk.components.icon', ['name' => 'download', 'class' => 'size-4']) Unduh
                        </a>
                    </div>
                @endif
            </div>
            @if(! empty($config['thumbnail_url']))
                <div class="{{ $maklumatNarrow ? '' : 'lg:col-span-2' }}">
                    <img src="{{ $config['thumbnail_url'] }}" alt="{{ $maklumatTitle }}" class="w-full rounded-xl border border-slate-200 bg-white object-contain shadow-sm" loading="lazy">
                </div>
            @endif
        </div>
    </div>
</section>
