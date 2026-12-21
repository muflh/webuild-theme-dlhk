{{-- Daftar peta tematik (/f/map). Variabel: $maps, $search, $totalCount, $pageSettings. --}}
@extends('themes.dlhk.layouts.public')

@php
    $mapsTitle = $pageSettings['title'] ?? 'Peta Tematik';
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', ['title' => $mapsTitle, 'subtitle' => $pageSettings['subtitle'] ?? null, 'breadcrumbs' => [['label' => $mapsTitle]]])

    <div class="container-page py-10">
        <form method="GET" class="mb-8 flex gap-2 sm:max-w-md">
            <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari peta..." class="form-input min-w-0 flex-1" aria-label="Cari peta">
            <button type="submit" class="btn btn-primary shrink-0">Cari</button>
        </form>
        <div class="section-col">
            @include('themes.dlhk.sections.main.geo_map.geo_map', ['config' => ['title' => null, 'subtitle' => null, 'show_view_all' => false, 'limit' => 100], 'geoMaps' => $maps ?? collect()])
        </div>
        @if(isset($maps) && method_exists($maps, 'links'))
            {{ $maps->links('themes.dlhk.components.pagination') }}
        @endif
    </div>
@endsection
