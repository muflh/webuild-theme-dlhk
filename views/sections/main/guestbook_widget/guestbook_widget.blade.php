{{--
    Ajakan mengisi buku tamu digital.
    Pengaturan: title, subtitle, button_text, button_url, show_qr (tampilkan kode QR menuju formulir).
    Saat ditempatkan di footer ($inFooter) tampil ringkas dengan warna on-secondary.
--}}
@php
    $guestbookUrl = filled($config['button_url'] ?? null) ? $config['button_url'] : route('public.guestbook.index');
    $guestbookAbsoluteUrl = str_starts_with($guestbookUrl, 'http') ? $guestbookUrl : url($guestbookUrl);
    $guestbookTitle = filled($config['title'] ?? null) ? $config['title'] : 'Buku Tamu Digital';
    $guestbookSubtitle = filled($config['subtitle'] ?? null) ? $config['subtitle'] : 'Berkunjung ke kantor kami? Catat kunjungan Anda secara daring agar pelayanan lebih cepat.';
    $guestbookButton = filled($config['button_text'] ?? null) ? $config['button_text'] : 'Isi Buku Tamu';
    $guestbookQrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=160x160&data=' . urlencode($guestbookAbsoluteUrl);
@endphp
@if($inFooter ?? false)
    <div>
        <h2 class="text-sm font-semibold uppercase tracking-wider text-on-secondary">{{ $guestbookTitle }}</h2>
        <p class="mt-1 text-sm leading-relaxed text-on-secondary/80">{{ $guestbookSubtitle }}</p>
        <a href="{{ $guestbookUrl }}" class="btn btn-light btn-sm mt-4">{{ $guestbookButton }}</a>
        @if($config['show_qr'] ?? false)
            <img src="{{ $guestbookQrUrl }}" alt="Kode QR buku tamu" class="mt-4 size-24 max-w-full rounded-lg bg-white p-2" loading="lazy">
            <p class="mt-1 text-xs text-on-secondary/75">Pindai untuk mengisi</p>
        @endif
    </div>
@else
    <section class="section" data-section-type="guestbook_widget">
        <div class="container-page">
            <div class="surface-secondary flex flex-col items-start gap-8 rounded-2xl p-6 sm:p-10 md:flex-row md:items-center">
                <div class="min-w-0 flex-1">
                    <span class="mb-4 inline-flex size-12 items-center justify-center rounded-xl bg-on-secondary/10 text-on-secondary">
                        @include('themes.dlhk.components.icon', ['name' => 'users', 'class' => 'size-6'])
                    </span>
                    <h2 class="break-words text-2xl font-bold leading-tight tracking-tight sm:text-3xl">{{ $guestbookTitle }}</h2>
                    <p class="mt-3 max-w-xl break-words text-base leading-relaxed text-on-secondary/85">{{ $guestbookSubtitle }}</p>
                    <a href="{{ $guestbookUrl }}" class="btn btn-light mt-6">{{ $guestbookButton }}</a>
                </div>
                @if($config['show_qr'] ?? false)
                    <div class="shrink-0 self-center rounded-xl bg-white p-4 text-center">
                        <img src="{{ $guestbookQrUrl }}" alt="Kode QR buku tamu" class="size-36 max-w-full sm:size-40" loading="lazy">
                        <p class="mt-2 text-xs text-slate-600">Pindai untuk mengisi</p>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif
