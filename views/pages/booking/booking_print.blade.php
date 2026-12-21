{{-- Bukti reservasi siap cetak. Variabel: $booking, $profile, $application. --}}
@extends('themes.dlhk.layouts.public')

@php
    $printBooking = $booking ?? null;
    $printCode = trim((string) data_get($printBooking, 'booking_code'));
    $printSiteName = data_get($profile ?? null, 'website_name') ?? data_get($application ?? null, 'name');
    $printDate = data_get($printBooking, 'booking_date')
        ? \Illuminate\Support\Carbon::parse(data_get($printBooking, 'booking_date'))->locale('id')->translatedFormat('d F Y')
        : '-';
@endphp

@section('content')
    <div class="container-page max-w-2xl py-10 print:max-w-none print:py-0">
        <div class="no-print mb-6 flex justify-end">
            <button type="button" onclick="window.print()" class="btn btn-primary">@include('themes.dlhk.components.icon', ['name' => 'printer', 'class' => 'size-4']) Cetak</button>
        </div>
        <div class="card p-6 print:border-0 print:bg-transparent print:p-0 print:shadow-none sm:p-8">
            <div class="flex items-start justify-between gap-4 border-b border-dashed border-slate-300 pb-6">
                <div class="min-w-0">
                    <p class="text-xs font-medium uppercase tracking-wider text-slate-500">Bukti Reservasi</p>
                    <h1 class="mt-1 break-words text-lg font-bold leading-snug text-slate-900">{{ $printSiteName }}</h1>
                </div>
                @if($printCode !== '')
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ urlencode($printCode) }}" alt="QR kode booking {{ $printCode }}" loading="lazy" class="size-24 shrink-0">
                @endif
            </div>
            <dl class="mt-6 grid gap-4 break-words text-sm sm:grid-cols-2">
                <div><dt class="text-slate-500">Kode booking</dt><dd class="font-mono text-lg font-bold">{{ $printCode !== '' ? $printCode : '-' }}</dd></div>
                <div><dt class="text-slate-500">Nama</dt><dd class="font-medium">{{ data_get($printBooking, 'visitor_name') ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Layanan</dt><dd class="font-medium">{{ data_get($printBooking, 'schedule.name') ?? '-' }}</dd></div>
                <div><dt class="text-slate-500">Tanggal</dt><dd class="font-medium">{{ $printDate }}</dd></div>
                <div><dt class="text-slate-500">Jumlah pengunjung</dt><dd class="font-medium">{{ data_get($printBooking, 'party_size') ?? '-' }} orang</dd></div>
                <div><dt class="text-slate-500">Telepon</dt><dd class="font-medium">{{ data_get($printBooking, 'visitor_phone') ?? '-' }}</dd></div>
            </dl>
            <p class="mt-8 text-xs leading-relaxed text-slate-500">Tunjukkan bukti ini kepada petugas saat kedatangan.</p>
        </div>
    </div>
@endsection
