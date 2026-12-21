{{--
    Satu dokumen pilihan dari page builder (data $referencedDocuments dari core, di-key per id).
    Pengaturan: title, single_document_id.
--}}
@php
    $refDocument = collect($referencedDocuments ?? [])->get($config['single_document_id'] ?? null);
@endphp

<section class="section" data-section-type="document_reference">
    <div class="container-page">
        @if(filled($config['title'] ?? null))
            @include('themes.dlhk.components.section-heading', ['title' => $config['title'], 'subtitle' => null])
        @endif
        @if($refDocument)
            @include('themes.dlhk.components.document-item', ['document' => $refDocument, 'docVariant' => 'list'])
            @if(filled(data_get($refDocument, 'description')))
                <p class="mt-3 break-words text-sm leading-relaxed text-slate-600">{{ strip_tags((string) data_get($refDocument, 'description')) }}</p>
            @endif
            @if(data_get($refDocument, 'id'))
                <a href="{{ route('public.documents.preview', data_get($refDocument, 'id')) }}" target="_blank" rel="noopener noreferrer" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-primary-ink hover:underline">
                    Pratinjau dokumen
                    @include('themes.dlhk.components.icon', ['name' => 'external-link', 'class' => 'size-4'])
                </a>
            @endif
        @else
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada dokumen yang dipilih.', 'emptyIcon' => 'file'])
        @endif
    </div>
</section>
