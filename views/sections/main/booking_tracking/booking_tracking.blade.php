{{--
    Formulir lacak status booking.
    Pengaturan: title, subtitle, placeholder, button_text, layout_orientation (horizontal|vertical).
    Saat ditempatkan di footer ($inFooter) tampil ringkas dengan warna on-secondary.
--}}
@php
    $bookingTrackingOrientation = ($config['layout_orientation'] ?? 'horizontal') === 'vertical' ? 'vertical' : 'horizontal';
    $bookingTrackingInputId = 'booking-tracking-code-' . \Illuminate\Support\Str::random(8);
    $bookingTrackingPlaceholder = filled($config['placeholder'] ?? null) ? $config['placeholder'] : 'Contoh: BK-2026-0001';
    $bookingTrackingTitle = filled($config['title'] ?? null) ? $config['title'] : 'Lacak Status Booking';
    $bookingTrackingSubtitle = filled($config['subtitle'] ?? null) ? $config['subtitle'] : 'Masukkan kode booking untuk melihat status reservasi Anda.';
    $bookingTrackingButton = filled($config['button_text'] ?? null) ? $config['button_text'] : 'Lacak';
@endphp
@if($inFooter ?? false)
    <div>
        <h2 class="text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $bookingTrackingTitle }}</h2>
        <p class="mt-1 text-sm leading-relaxed text-on-secondary/80">{{ $bookingTrackingSubtitle }}</p>
        <form action="{{ route('public.booking.track') }}" method="GET" class="mt-3 flex flex-col gap-2">
            <label for="{{ $bookingTrackingInputId }}" class="sr-only">Kode booking</label>
            <input id="{{ $bookingTrackingInputId }}" type="text" name="code" required placeholder="{{ $bookingTrackingPlaceholder }}" class="form-input min-w-0 uppercase" autocomplete="off">
            <button type="submit" class="btn btn-primary btn-sm w-full sm:w-auto">{{ $bookingTrackingButton }}</button>
        </form>
    </div>
@else
    <section class="section" data-section-type="booking_tracking">
        <div class="container-page">
            <div class="card mx-auto flex max-w-3xl flex-col gap-6 p-5 sm:p-6 {{ $bookingTrackingOrientation === 'horizontal' ? 'md:flex-row md:items-center' : '' }}">
                <div class="min-w-0 flex-1">
                    <h2 class="break-words text-2xl font-bold leading-tight tracking-tight text-slate-900">{{ $bookingTrackingTitle }}</h2>
                    <p class="mt-1 break-words text-sm leading-relaxed text-slate-600 sm:text-base">{{ $bookingTrackingSubtitle }}</p>
                </div>
                <form action="{{ route('public.booking.track') }}" method="GET" class="flex min-w-0 flex-1 flex-col gap-2 sm:flex-row">
                    <label for="{{ $bookingTrackingInputId }}" class="sr-only">Kode booking</label>
                    <input id="{{ $bookingTrackingInputId }}" type="text" name="code" required placeholder="{{ $bookingTrackingPlaceholder }}" class="form-input min-w-0 uppercase" autocomplete="off">
                    <button type="submit" class="btn btn-primary shrink-0">{{ $bookingTrackingButton }}</button>
                </form>
            </div>
        </div>
    </section>
@endif
