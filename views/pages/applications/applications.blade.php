{{-- Daftar aplikasi terdaftar (/f/aplikasi). Variabel: $applications, $search, $totalCount, $pageSettings. --}}
@extends('themes.dlhk.layouts.public')

@php
    $appsTitle = $pageSettings['title'] ?? 'Aplikasi & Layanan Digital';
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', ['title' => $appsTitle, 'subtitle' => $pageSettings['subtitle'] ?? null, 'breadcrumbs' => [['label' => $appsTitle]]])

    <div class="container-page py-10">
        <form method="GET" class="mb-8 flex gap-2 sm:max-w-md">
            <input type="search" name="search" value="{{ $search ?? '' }}" placeholder="Cari aplikasi..." class="form-input min-w-0 flex-1" aria-label="Cari aplikasi">
            <button type="submit" class="btn btn-primary shrink-0">Cari</button>
        </form>
        @if(count($applications ?? []) === 0)
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Aplikasi tidak ditemukan.', 'emptyIcon' => 'apps'])
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($applications as $applicationItem)
                    @include('themes.dlhk.components.app-card', ['appItem' => $applicationItem])
                @endforeach
            </div>
            @if(method_exists($applications, 'links'))
                {{ $applications->links('themes.dlhk.components.pagination') }}
            @endif
        @endif
    </div>
@endsection
