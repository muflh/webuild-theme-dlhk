{{-- Simpul pohon struktur organisasi (rekursif). Parameter: $orgNode, $orgDepth --}}
@php
    $treeHolder = collect(data_get($orgNode, 'activeHolders') ?? data_get($orgNode, 'holders') ?? [])->first();
    $treeChildren = collect(data_get($orgNode, 'children') ?? []);
    $treeName = trim((string) (data_get($treeHolder, 'name') ?? ''));
    $treeRole = trim((string) (data_get($orgNode, 'position_name') ?? ''));
    $treeUrl = data_get($orgNode, 'slug') ? route('public.organization-structures.show', data_get($orgNode, 'slug')) : null;
@endphp
<li>
    <div class="card flex items-center gap-4 p-4 {{ ($orgDepth ?? 0) === 0 ? 'border-primary/40 bg-primary/5' : '' }}">
        @if(data_get($treeHolder, 'photo_url'))
            <img src="{{ data_get($treeHolder, 'photo_url') }}" alt="{{ $treeName !== '' ? 'Foto ' . $treeName : 'Foto ' . $treeRole }}" class="size-12 shrink-0 rounded-full object-cover" loading="lazy">
        @else
            <span class="flex size-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                @include('themes.dlhk.components.icon', ['name' => 'user', 'class' => 'size-5'])
            </span>
        @endif
        <div class="min-w-0 flex-1">
            @if($treeUrl)
                <a href="{{ $treeUrl }}" class="break-words font-semibold leading-snug text-slate-900 hover:text-primary-ink">{{ $treeRole }}</a>
            @else
                <span class="block break-words font-semibold leading-snug text-slate-900">{{ $treeRole }}</span>
            @endif
            @if($treeName !== '')
                <p class="break-words text-sm text-slate-600">{{ $treeName }}</p>
            @endif
        </div>
    </div>
    @if($treeChildren->isNotEmpty())
        <ul class="ml-3 mt-3 space-y-3 border-l-2 border-slate-200 pl-3 sm:ml-6 sm:pl-6">
            @foreach($treeChildren as $treeChild)
                @include('themes.dlhk.components.org-tree-node', ['orgNode' => $treeChild, 'orgDepth' => ($orgDepth ?? 0) + 1])
            @endforeach
        </ul>
    @endif
</li>
