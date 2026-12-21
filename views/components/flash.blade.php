{{-- Pesan sukses/galat setelah mengirim formulir. --}}
@if(session('success') || session('status'))
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-primary/20 bg-primary/5 p-4 text-sm leading-relaxed text-primary-ink" role="status">
        @include('themes.dlhk.components.icon', ['name' => 'check-circle', 'class' => 'size-5 shrink-0'])
        <p class="min-w-0 break-words">{{ session('success') ?? session('status') }}</p>
    </div>
@endif
@if(isset($errors) && $errors->any())
    <div class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm leading-relaxed text-red-800" role="alert">
        @include('themes.dlhk.components.icon', ['name' => 'alert', 'class' => 'size-5 shrink-0'])
        <ul class="min-w-0 space-y-1 break-words">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
