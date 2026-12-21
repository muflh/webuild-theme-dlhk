{{-- Pratinjau model 3D/AR. Variabel: $arPreview (title, description, file_url). --}}
@extends('themes.dlhk.layouts.public')

@push('head')
    @vite('resources/js/vendor/model-viewer.ts')
@endpush

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => data_get($arPreview ?? null, 'title', 'Pratinjau 3D & AR'),
        'subtitle' => data_get($arPreview ?? null, 'description'),
        'breadcrumbs' => [['label' => 'Pratinjau 3D']],
    ])

    <div class="container-page py-10">
        @if(data_get($arPreview ?? null, 'file_url'))
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                <model-viewer src="{{ data_get($arPreview, 'file_url') }}" alt="{{ data_get($arPreview, 'title') }}" ar camera-controls auto-rotate shadow-intensity="1"
                    class="block h-[60vh] min-h-80 w-full"></model-viewer>
            </div>
            <p class="mt-3 text-center text-sm leading-relaxed text-slate-500">Seret untuk memutar, cubit untuk memperbesar, atau ketuk ikon AR di perangkat seluler.</p>
        @else
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Model 3D tidak tersedia.', 'emptyIcon' => 'layers'])
        @endif
    </div>
@endsection
