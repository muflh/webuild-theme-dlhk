{{--
    Item dokumen (unduhan/regulasi).
    Parameter: $document, opsional $docVariant ('list'|'grid')
--}}
@php
    $docSlug = data_get($document, 'slug');
    $docId = data_get($document, 'id');
    $docUrl = $docSlug ? route('public.documents.show', $docSlug) : '#';
    $docDownloadUrl = $docId ? route('public.documents.download', $docId) : null;
    $docExt = strtoupper(data_get($document, 'file_type') ?: pathinfo((string) (data_get($document, 'file_name') ?? data_get($document, 'file_path')), PATHINFO_EXTENSION) ?: 'FILE');
    $docSize = data_get($document, 'file_size');
    $docSizeLabel = is_numeric($docSize) ? \Illuminate\Support\Number::fileSize((int) $docSize, 1) : $docSize;
    $docDateRaw = data_get($document, 'published_at') ?? data_get($document, 'created_at');
    $docDate = $docDateRaw ? \Illuminate\Support\Carbon::parse($docDateRaw)->locale('id') : null;
    $docLayout = in_array($docVariant ?? 'list', ['list', 'grid'], true) ? ($docVariant ?? 'list') : 'list';
@endphp

<article data-tilt-card class="card card-hover flex gap-4 p-4 sm:p-5 {{ $docLayout === 'grid' ? 'flex-col' : 'flex-wrap sm:flex-nowrap sm:items-center' }}">
    <span class="flex size-12 shrink-0 flex-col items-center justify-center rounded-xl bg-primary/10 text-primary-ink">
        @include('themes.dlhk.components.icon', ['name' => 'file', 'class' => 'size-5'])
        <span class="mt-0.5 text-xs font-semibold leading-none">{{ \Illuminate\Support\Str::limit($docExt, 4, '') }}</span>
    </span>
    <div class="min-w-0 flex-1">
        <h3 class="line-clamp-2 text-base font-semibold leading-snug text-slate-900">
            <a href="{{ $docUrl }}" class="hover:text-primary-ink">{{ data_get($document, 'title') }}</a>
        </h3>
        <p class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1 text-sm text-slate-500">
            @if(data_get($document, 'category.name'))
                <span>{{ data_get($document, 'category.name') }}</span>
            @endif
            @if($docDate)
                <span>{{ $docDate->translatedFormat('d M Y') }}</span>
            @endif
            @if($docSizeLabel)
                <span>{{ $docSizeLabel }}</span>
            @endif
            @if(! is_null(data_get($document, 'download_count')))
                <span>{{ number_format((int) data_get($document, 'download_count'), 0, ',', '.') }} unduhan</span>
            @endif
        </p>
    </div>
    @if($docDownloadUrl)
        <a href="{{ $docDownloadUrl }}" class="btn btn-outline btn-sm shrink-0 {{ $docLayout === 'grid' ? 'w-full' : 'w-full sm:w-auto' }}">
            @include('themes.dlhk.components.icon', ['name' => 'download', 'class' => 'size-4'])
            Unduh
        </a>
    @endif
</article>
