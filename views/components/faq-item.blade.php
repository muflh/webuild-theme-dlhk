{{-- Satu butir FAQ (akordeon <details>). Parameter: $faqItem (question, answer), opsional $faqOpen --}}
@php
    $faqAnswer = data_get($faqItem, 'answer');
@endphp
<details class="card group p-0" @if($faqOpen ?? false) open @endif>
    <summary class="flex items-start justify-between gap-4 p-5 text-base font-medium leading-snug text-slate-900">
        <span class="min-w-0 break-words">{{ data_get($faqItem, 'question') }}</span>
        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-500 transition group-open:rotate-180 group-open:bg-primary group-open:text-on-primary">
            @include('themes.dlhk.components.icon', ['name' => 'chevron-down', 'class' => 'size-4'])
        </span>
    </summary>
    @if(filled($faqAnswer))
        <div class="prose-content break-words border-t border-slate-100 px-5 pb-5 pt-4 text-sm sm:text-base">{!! $faqAnswer !!}</div>
    @endif
</details>
