{{--
    Detail dokumen.
    Variabel: $document (title, description, file_name, file_type, file_size, download_count, view_count, category, created_at),
    $relatedDocuments, $previewFileSize.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $documentExt = strtolower(data_get($document, 'file_type') ?: pathinfo((string) data_get($document, 'file_name'), PATHINFO_EXTENSION));
    $documentCanPreview = $documentExt === 'pdf' && (($previewFileSize ?? 0) <= 20 * 1024 * 1024);
    $documentSize = data_get($document, 'file_size');
    $documentDescription = data_get($document, 'description');
    $documentTitle = data_get($document, 'title');
    $documentMeta = [
        'Kategori' => data_get($document, 'category.name'),
        'Format' => $documentExt ? strtoupper($documentExt) : null,
        'Ukuran' => is_numeric($documentSize) ? \Illuminate\Support\Number::fileSize((int) $documentSize, 1) : $documentSize,
        'Diunggah' => data_get($document, 'created_at') ? \Illuminate\Support\Carbon::parse(data_get($document, 'created_at'))->locale('id')->translatedFormat('d F Y') : null,
        'Dilihat' => ! is_null(data_get($document, 'view_count')) ? number_format((int) data_get($document, 'view_count'), 0, ',', '.') : null,
        'Diunduh' => ! is_null(data_get($document, 'download_count')) ? number_format((int) data_get($document, 'download_count'), 0, ',', '.') : null,
    ];
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => $documentTitle,
        'subtitle' => null,
        'breadcrumbs' => [['label' => 'Dokumen', 'url' => route('public.documents.index')], ['label' => \Illuminate\Support\Str::limit($documentTitle, 40)]],
    ])

    <div class="container-page grid gap-10 py-10 lg:grid-cols-3">
        <div class="min-w-0 space-y-6 lg:col-span-2">
            @if(filled($documentDescription))
                <div class="prose-content break-words">{!! nl2br(e($documentDescription)) !!}</div>
            @endif
            @if($documentCanPreview)
                <iframe src="{{ route('public.documents.preview', data_get($document, 'id')) }}" title="Pratinjau {{ $documentTitle }}" loading="lazy" class="aspect-[3/4] w-full rounded-xl border border-slate-200 sm:aspect-[4/3]"></iframe>
            @endif
            @if(blank($documentDescription) && ! $documentCanPreview)
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Tidak ada deskripsi atau pratinjau untuk dokumen ini.', 'emptyIcon' => 'file'])
            @endif
        </div>

        <aside class="min-w-0 space-y-6">
            <div class="card p-5 sm:p-6">
                <dl class="space-y-3 text-sm">
                    @foreach($documentMeta as $metaLabel => $metaValue)
                        @if(! is_null($metaValue) && $metaValue !== '')
                            <div class="flex justify-between gap-4">
                                <dt class="shrink-0 text-slate-500">{{ $metaLabel }}</dt>
                                <dd class="min-w-0 break-words text-right font-medium text-slate-900">{{ $metaValue }}</dd>
                            </div>
                        @endif
                    @endforeach
                </dl>
                <a href="{{ route('public.documents.download', data_get($document, 'id')) }}" class="btn btn-primary mt-6 w-full">
                    @include('themes.dlhk.components.icon', ['name' => 'download', 'class' => 'size-4']) Unduh Dokumen
                </a>
            </div>

            @if(collect($relatedDocuments ?? [])->isNotEmpty())
                <div>
                    <h2 class="mb-3 text-lg font-semibold text-slate-900">Dokumen Terkait</h2>
                    <div class="space-y-4">
                        @foreach($relatedDocuments as $relatedDocument)
                            @include('themes.dlhk.components.document-item', ['document' => $relatedDocument, 'docVariant' => 'list'])
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
@endsection
