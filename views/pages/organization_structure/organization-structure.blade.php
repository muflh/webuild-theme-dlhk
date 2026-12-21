{{--
    Struktur organisasi (/f/organisasi).
    Variabel: $tree (node bertingkat dengan children), $structures (daftar datar), $search, $pageSettings.
--}}
@extends('themes.dlhk.layouts.public')

@php
    $orgTitle = $pageSettings['title'] ?? 'Struktur Organisasi';
    $orgTree = collect($tree ?? []);
    $orgFlat = collect($structures ?? []);
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', ['title' => $orgTitle, 'subtitle' => $pageSettings['subtitle'] ?? null, 'breadcrumbs' => [['label' => $orgTitle]]])

    <div class="container-page py-10">
        @if($orgTree->isNotEmpty())
            <h2 class="sr-only">Bagan struktur organisasi</h2>
            <ul class="mx-auto max-w-4xl space-y-4">
                @foreach($orgTree as $orgRoot)
                    @include('themes.dlhk.components.org-tree-node', ['orgNode' => $orgRoot, 'orgDepth' => 0])
                @endforeach
            </ul>
        @elseif($orgFlat->isNotEmpty())
            <h2 class="sr-only">Daftar pejabat</h2>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($orgFlat as $orgItem)
                    @include('themes.dlhk.components.person-card', ['orgNode' => $orgItem, 'orgShowHolder' => true, 'orgShowContact' => false])
                @endforeach
            </div>
        @else
            @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Struktur organisasi belum diisi.', 'emptyIcon' => 'users'])
        @endif
    </div>
@endsection
