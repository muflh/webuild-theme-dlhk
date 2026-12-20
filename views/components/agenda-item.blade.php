{{--
    Item agenda dengan kotak tanggal.
    Parameter: $agenda
--}}
@php
    $agendaStart = data_get($agenda, 'start_at') ? \Illuminate\Support\Carbon::parse(data_get($agenda, 'start_at'))->locale('id') : null;
    $agendaEnd = data_get($agenda, 'end_at') ? \Illuminate\Support\Carbon::parse(data_get($agenda, 'end_at'))->locale('id') : null;
    $agendaUrl = data_get($agenda, 'slug') ? route('public.agenda.show', data_get($agenda, 'slug')) : '#';
@endphp

<article data-tilt-card class="card card-hover flex gap-4 p-4 sm:p-5">
    <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-xl bg-primary py-2 text-on-primary">
        @if($agendaStart)
            <span class="text-2xl font-bold leading-none">{{ $agendaStart->format('d') }}</span>
            <span class="mt-1 text-xs font-medium uppercase tracking-wide">{{ $agendaStart->translatedFormat('M') }}</span>
        @else
            @include('themes.dlhk.components.icon', ['name' => 'calendar', 'class' => 'size-6'])
        @endif
    </div>
    <div class="min-w-0 flex-1">
        <h3 class="line-clamp-2 text-base font-semibold leading-snug text-slate-900">
            <a href="{{ $agendaUrl }}" class="hover:text-primary-ink">{{ data_get($agenda, 'title') }}</a>
        </h3>
        <div class="mt-2 space-y-1.5 text-sm text-slate-600">
            @if($agendaStart)
                <p class="flex items-start gap-1.5">
                    @include('themes.dlhk.components.icon', ['name' => 'clock', 'class' => 'mt-0.5 size-4 shrink-0 text-slate-500'])
                    <span>{{ $agendaStart->format('H:i') }}@if($agendaEnd) – {{ $agendaEnd->format('H:i') }}@endif WIB</span>
                </p>
            @endif
            @if(data_get($agenda, 'location'))
                <p class="flex items-start gap-1.5">
                    @include('themes.dlhk.components.icon', ['name' => 'map-pin', 'class' => 'mt-0.5 size-4 shrink-0 text-slate-500'])
                    <span class="min-w-0 break-words">{{ data_get($agenda, 'location') }}</span>
                </p>
            @endif
        </div>
    </div>
</article>
