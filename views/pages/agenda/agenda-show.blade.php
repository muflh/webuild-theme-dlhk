{{--
    Detail agenda. Variabel: $agenda (title, description, location, start_at, end_at, organizer, official_name, official_position).
--}}
@extends('themes.dlhk.layouts.public')

@php
    $showStart = data_get($agenda, 'start_at') ? \Illuminate\Support\Carbon::parse(data_get($agenda, 'start_at'))->locale('id') : null;
    $showEnd = data_get($agenda, 'end_at') ? \Illuminate\Support\Carbon::parse(data_get($agenda, 'end_at'))->locale('id') : null;
    $showDescription = data_get($agenda, 'description');
    $showOfficial = implode(' – ', array_filter([data_get($agenda, 'official_name'), data_get($agenda, 'official_position')], fn ($part) => filled($part)));
    $showTime = $showStart
        ? $showStart->format('H:i') . ($showEnd ? ' – ' . $showEnd->format('H:i') : '') . ' WIB'
        : null;
    $calendarUrl = $showStart ? 'https://calendar.google.com/calendar/render?' . http_build_query([
        'action' => 'TEMPLATE',
        'text' => data_get($agenda, 'title'),
        'dates' => $showStart->copy()->utc()->format('Ymd\THis\Z') . '/' . ($showEnd ?? $showStart->copy()->addHour())->copy()->utc()->format('Ymd\THis\Z'),
        'location' => data_get($agenda, 'location'),
    ]) : null;
@endphp

@section('content')
    @include('themes.dlhk.components.page-header', [
        'title' => data_get($agenda, 'title'),
        'subtitle' => null,
        'breadcrumbs' => [['label' => 'Agenda', 'url' => route('public.agenda.index')], ['label' => 'Detail']],
    ])

    <div class="container-page grid gap-10 py-10 lg:grid-cols-3">
        <div class="min-w-0 lg:col-span-2">
            @if(filled($showDescription))
                <div class="prose-content break-words">{!! $showDescription !!}</div>
            @else
                @include('themes.dlhk.components.empty-state', ['emptyMessage' => 'Belum ada deskripsi agenda.', 'emptyIcon' => 'calendar'])
            @endif
        </div>
        <aside class="card h-fit space-y-4 p-5 text-sm sm:p-6">
            @foreach([
                ['calendar', 'Tanggal', $showStart?->translatedFormat('l, d F Y')],
                ['clock', 'Waktu', $showTime],
                ['map-pin', 'Lokasi', data_get($agenda, 'location')],
                ['building', 'Penyelenggara', data_get($agenda, 'organizer')],
                ['user', 'Pejabat', $showOfficial],
            ] as [$metaIcon, $metaLabel, $metaValue])
                @if(filled($metaValue))
                    <div class="flex gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-primary/10 text-primary-ink">
                            @include('themes.dlhk.components.icon', ['name' => $metaIcon, 'class' => 'size-4'])
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs text-slate-500">{{ $metaLabel }}</p>
                            <p class="break-words font-medium text-slate-900">{{ $metaValue }}</p>
                        </div>
                    </div>
                @endif
            @endforeach
            @if($calendarUrl)
                <a href="{{ $calendarUrl }}" target="_blank" rel="noopener" class="btn btn-outline w-full">
                    @include('themes.dlhk.components.icon', ['name' => 'calendar', 'class' => 'size-4'])
                    Tambah ke Google Calendar
                </a>
            @endif
        </aside>
    </div>
@endsection
